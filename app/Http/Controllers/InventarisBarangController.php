<?php

namespace App\Http\Controllers;

use App\Models\InventarisBarang;
use App\Models\InventarisRuangan;
use App\Models\Lab;
use App\Models\LabManager;
use App\Support\ExcelSecurity;
use App\Support\SecurityAudit;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Shuchkin\SimpleXLSX;
use Yajra\DataTables\DataTables;

class InventarisBarangController extends Controller
{
    /**
     * Display a listing of the master inventory.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        // Labs available for assignment dropdown
        if ($user && strtolower((string) ($user->role?->slug ?? '')) === 'admin') {
            $labs = Lab::orderBy('nama_lab')->get();
        } else {
            $managedLabIds = LabManager::where('plp_id', $user->id)
                ->orWhere('kalab_id', $user->id)
                ->pluck('lab_id');
            $labs = Lab::whereIn('id', $managedLabIds)->orderBy('nama_lab')->get();
        }

        // Query matcher untuk barang yang sudah ada di DIR
        $subQueryAssigned = function ($sub) {
            $sub->selectRaw(1)
                ->from('inventaris_ruangans as ir')
                ->where(function ($w) {
                    $w->whereColumn('ir.inventaris_barang_id', 'inventaris_barangs.id')
                      ->orWhere(function ($match) {
                          $match->whereColumn('ir.kode_barang', 'inventaris_barangs.kode_barang')
                                ->whereColumn('ir.nama_barang', 'inventaris_barangs.nama_barang')
                                ->where(function ($nq) {
                                    $nq->whereColumn('ir.nup', 'inventaris_barangs.nup')
                                       ->orWhereRaw("ir.nup LIKE CONCAT(inventaris_barangs.nup, ',%')")
                                       ->orWhereRaw("ir.nup LIKE CONCAT(inventaris_barangs.nup, ' ,%')")
                                       ->orWhereRaw("ir.nup LIKE CONCAT('%, ', inventaris_barangs.nup, ',%')")
                                       ->orWhereRaw("ir.nup LIKE CONCAT('%,', inventaris_barangs.nup, ',%')")
                                       ->orWhereRaw("ir.nup LIKE CONCAT('%, ', inventaris_barangs.nup, ' ,%')")
                                       ->orWhereRaw("ir.nup LIKE CONCAT('%, ', inventaris_barangs.nup)")
                                       ->orWhereRaw("ir.nup LIKE CONCAT('%,', inventaris_barangs.nup)");
                                });
                      });
                });
        };

        // Ambil info batch import terakhir untuk user ini (maks 12 jam)
        $lastImport = $this->resolveActiveLastImport((int) $user->id);
        $lastImportIds = $lastImport['all_ids'] ?? [];

        // Handle AJAX DataTables request
        if ($request->ajax()) {
            $query = InventarisBarang::with('inventarisRuangan.lab');

            // Filter status penempatan (unassigned / assigned / last_import)
            if ($request->filled('status') && $request->status !== '') {
                if ($request->status === 'unassigned') {
                    $query->whereNotExists($subQueryAssigned);
                } elseif ($request->status === 'assigned') {
                    $query->whereExists($subQueryAssigned);
                } elseif ($request->status === 'last_import') {
                    if (empty($lastImportIds)) {
                        $query->whereRaw('1 = 0');
                    } else {
                        $query->whereIn('id', $lastImportIds);
                    }
                }
            }

            // Pencarian umum
            if ($request->filled('search_global') && $request->search_global !== '') {
                $search = $request->search_global;
                $query->where(function ($q) use ($search) {
                    $q->where('nama_barang', 'like', "%{$search}%")
                        ->orWhere('kode_barang', 'like', "%{$search}%")
                        ->orWhere('nup', 'like', "%{$search}%")
                        ->orWhere('merk', 'like', "%{$search}%")
                        ->orWhere('tipe', 'like', "%{$search}%");
                });
            }

            // Filter kolom spesifik
            foreach (['kode_barang', 'nup', 'nama_barang', 'merk', 'tipe'] as $column) {
                if ($request->filled('filter_' . $column) && $request->input('filter_' . $column) !== '') {
                    $query->where($column, 'like', '%' . $request->input('filter_' . $column) . '%');
                }
            }

            foreach (['tgl_buku_pertama', 'tgl_perolehan'] as $column) {
                if ($request->filled('filter_' . $column) && $request->input('filter_' . $column) !== '') {
                    $query->whereDate($column, $request->input('filter_' . $column));
                }
            }

            // Ringkasan Statistik
            $totalItems = InventarisBarang::count();
            $assignedCount = InventarisBarang::whereExists($subQueryAssigned)->count();
            $stats = [
                'total_item' => $totalItems,
                'unassigned' => $totalItems - $assignedCount,
                'assigned' => $assignedCount,
                'last_import_count' => $lastImport['active_count'] ?? 0,
            ];

            if (!$request->filled('order')) {
                $query->orderByDesc('created_at')->orderByDesc('id');
            }

            return DataTables::of($query)
                ->addColumn('checkbox_select', function (InventarisBarang $item) {
                    $hasDir = $item->assigned_dir ? '1' : '0';
                    return '<input type="checkbox" class="form-check-input inv-row-check" value="' . (int) $item->id . '" data-id="' . (int) $item->id . '" data-dir="' . $hasDir . '" aria-label="Pilih ' . e($item->nama_barang) . '">';
                })
                ->addColumn('kode_nup_display', function (InventarisBarang $item) {
                    $kode = $item->kode_barang
                        ? '<span class="font-monospace fw-bold">' . e($item->kode_barang) . '</span>'
                        : '<span class="text-muted">-</span>';
                    $nup = '<small class="text-muted d-block mt-1">NUP: <strong class="text-body">' . e($item->nup ?? '-') . '</strong></small>';

                    return '<div class="inv-cell-val">' . $kode . $nup . '</div>';
                })
                ->addColumn('barang_display', function (InventarisBarang $item) {
                    $hasDir = $item->assigned_dir ? '1' : '0';
                    $nama = '<div class="fw-bold text-wrap lh-sm">' . e($item->nama_barang) . '</div>';
                    $merkTipe = $item->merk_tipe && $item->merk_tipe !== '-'
                        ? '<small class="text-muted d-block mt-1">' . e($item->merk_tipe) . '</small>'
                        : '';

                    $mobileCheckbox = '<input type="checkbox" class="form-check-input inv-row-check d-md-none mt-1 flex-shrink-0" value="' . (int) $item->id . '" data-id="' . (int) $item->id . '" data-dir="' . $hasDir . '" aria-label="Pilih ' . e($item->nama_barang) . '">';

                    return '<div class="d-flex align-items-start gap-2 min-w-0">' .
                        $mobileCheckbox .
                        '<div class="inv-cell-val flex-grow-1">' . $nama . $merkTipe . '</div>' .
                    '</div>';
                })
                ->addColumn('jenis_dana_display', function (InventarisBarang $item) {
                    $jenis = $item->jenis_barang === 'barang_habis_pakai'
                        ? '<span class="loan-badge is-warning" style="font-size: 0.7rem;">Habis Pakai</span>'
                        : '<span class="loan-badge is-info" style="font-size: 0.7rem;">Aset Tetap</span>';
                    $sumber = $item->sumber_dana
                        ? '<small class="text-muted d-block mt-1">Dana: <strong>' . e(strtoupper($item->sumber_dana)) . '</strong></small>'
                        : '<small class="text-muted d-block mt-1">Dana: -</small>';

                    return '<div class="inv-cell-val">' . $jenis . $sumber . '</div>';
                })
                ->addColumn('tanggal_display', function (InventarisBarang $item) {
                    $buku = $item->tgl_buku_pertama ? $item->tgl_buku_pertama->format('d/m/Y') : '-';
                    $perolehan = $item->tgl_perolehan ? $item->tgl_perolehan->format('d/m/Y') : '-';

                    return '<div class="inv-cell-val">' .
                        '<div class="small"><span class="text-muted">Perolehan:</span> <strong>' . e($perolehan) . '</strong></div>' .
                        '<small class="text-muted d-block mt-1">Buku: ' . e($buku) . '</small>' .
                    '</div>';
                })
                ->addColumn('status_dir', function (InventarisBarang $item) {
                    $assignedDir = $item->assigned_dir;
                    if ($assignedDir) {
                        $labName = $assignedDir->lab?->nama_lab ?? 'DIR';
                        $kondisi = $assignedDir->kondisi_label ?? '';
                        $kondisiHtml = $kondisi !== ''
                            ? '<small class="text-muted d-block mt-1">Kondisi: ' . e($kondisi) . '</small>'
                            : '';

                        return '<div class="inv-cell-val">' .
                            '<span class="loan-badge is-success"><i class="bi bi-check-circle-fill"></i>' . e($labName) . '</span>' .
                            $kondisiHtml .
                        '</div>';
                    }

                    return '<div class="inv-cell-val">' .
                        '<span class="loan-badge is-warning"><i class="bi bi-clock-history"></i>Belum Masuk DIR</span>' .
                    '</div>';
                })
                ->addColumn('action', function (InventarisBarang $item) {
                    $itemId = (int) $item->id;
                    $safeName = e($item->nama_barang);
                    $assignedLab = e($item->assigned_dir?->lab?->nama_lab ?? '');

                    $buttons = [];
                    $buttons[] = '<button type="button" class="btn btn-sm btn-outline-info loan-action-btn btnFoto" data-id="' . $itemId . '" title="Lihat Foto Barang"><i class="bi bi-image"></i></button>';

                    if (!$item->assigned_dir) {
                        $buttons[] = '<button type="button" class="btn btn-sm btn-outline-success loan-action-btn btnAssign" data-id="' . $itemId . '" title="Tempatkan ke Ruangan (DIR)"><i class="bi bi-door-open-fill"></i><span>DIR</span></button>';
                    }

                    $buttons[] = '<button type="button" class="btn btn-sm btn-outline-warning loan-action-btn btnEdit" data-id="' . $itemId . '" title="Edit Master"><i class="bi bi-pencil-square"></i></button>';
                    $buttons[] = '<button type="button" class="btn btn-sm btn-outline-danger loan-action-btn btnDelete" data-id="' . $itemId . '" data-name="' . $safeName . '" data-dir="' . $assignedLab . '" title="Hapus Master"><i class="bi bi-trash"></i></button>';

                    return '<div class="loan-action-group">' . implode('', $buttons) . '</div>';
                })
                ->rawColumns(['checkbox_select', 'kode_nup_display', 'barang_display', 'jenis_dana_display', 'tanggal_display', 'status_dir', 'action'])
                ->with(['stats' => $stats])
                ->make(true);
        }

        // Ringkasan Statistik
        $totalItems = InventarisBarang::count();
        $assignedCount = InventarisBarang::whereExists($subQueryAssigned)->count();
        $stats = [
            'total_item' => $totalItems,
            'unassigned' => $totalItems - $assignedCount,
            'assigned' => $assignedCount,
            'last_import_count' => $lastImport['active_count'] ?? 0,
        ];

        $title = 'Master Data Inventaris';
        return view('pages.inventaris_barang.index', compact('title', 'labs', 'stats', 'lastImport'));
    }

    /**
     * Get single item detail for AJAX modals (edit, assign, foto).
     */
    public function show($id)
    {
        $item = InventarisBarang::with('inventarisRuangan.lab')->findOrFail($id);

        return response()->json([
            'data' => [
                'id' => $item->id,
                'kode_barang' => $item->kode_barang,
                'nup' => $item->nup,
                'nama_barang' => $item->nama_barang,
                'jenis_barang' => $item->jenis_barang,
                'sumber_dana' => $item->sumber_dana,
                'merk' => $item->merk,
                'tipe' => $item->tipe,
                'merk_tipe' => $item->merk_tipe,
                'foto_barang' => $item->foto_barang ? asset('storage/' . ltrim($item->foto_barang, '/')) : null,
                'tgl_buku_pertama' => $item->tgl_buku_pertama ? $item->tgl_buku_pertama->format('Y-m-d') : '',
                'tgl_perolehan' => $item->tgl_perolehan ? $item->tgl_perolehan->format('Y-m-d') : '',
                'spesifikasi' => $item->spesifikasi,
                'keterangan' => $item->keterangan,
                'has_dir' => $item->assigned_dir ? true : false,
                'assigned_lab_name' => $item->assigned_dir?->lab?->nama_lab,
            ]
        ]);
    }

    /**
     * Store a newly created master item in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_barang' => 'nullable|string|max:50',
            'nup' => 'nullable|string|max:50',
            'nama_barang' => 'required|string|max:255',
            'merk' => 'nullable|string|max:100',
            'tipe' => 'nullable|string|max:100',
            'jenis_barang' => 'required|in:barang_habis_pakai,barang_tidak_habis_pakai',
            'sumber_dana' => 'nullable|in:apbn,apbd,prodi,lainnya',
            'foto_barang' => 'nullable|image|max:5120',
            'tgl_buku_pertama' => 'nullable|date',
            'tgl_perolehan' => 'nullable|date',
            'spesifikasi' => 'nullable|string',
            'keterangan' => 'nullable|string',
        ]);

        if ($request->hasFile('foto_barang')) {
            $validated['foto_barang'] = $request->file('foto_barang')->store('inventaris_barang', 'public');
        }

        InventarisBarang::create($validated);

        return redirect()->route('inventaris.index')
            ->with('success', 'Data master inventaris berhasil ditambahkan.');
    }

    /**
     * Update the specified master item in storage.
     */
    public function update(Request $request, $id)
    {
        $item = InventarisBarang::findOrFail($id);

        $validated = $request->validate([
            'kode_barang' => 'nullable|string|max:50',
            'nup' => 'nullable|string|max:50',
            'nama_barang' => 'required|string|max:255',
            'merk' => 'nullable|string|max:100',
            'tipe' => 'nullable|string|max:100',
            'jenis_barang' => 'required|in:barang_habis_pakai,barang_tidak_habis_pakai',
            'sumber_dana' => 'nullable|in:apbn,apbd,prodi,lainnya',
            'foto_barang' => 'nullable|image|max:5120',
            'tgl_buku_pertama' => 'nullable|date',
            'tgl_perolehan' => 'nullable|date',
            'spesifikasi' => 'nullable|string',
            'keterangan' => 'nullable|string',
        ]);

        if ($request->hasFile('foto_barang')) {
            if ($item->foto_barang) {
                Storage::disk('public')->delete($item->foto_barang);
            }

            $validated['foto_barang'] = $request->file('foto_barang')->store('inventaris_barang', 'public');
        }

        $item->update($validated);

        // Jika barang sudah ditempatkan di DIR, perbarui juga nama & kode di DIR
        if ($item->inventarisRuangan) {
            $item->inventarisRuangan->update([
                'kode_barang' => $item->kode_barang,
                'nup' => $item->nup,
                'nama_barang' => $item->nama_barang,
                'spesifikasi_merk_tipe' => $item->merk_tipe != '-' ? $item->merk_tipe : $item->spesifikasi,
            ]);
        }

        return redirect()->route('inventaris.index')
            ->with('success', 'Data master inventaris berhasil diperbarui.');
    }

    /**
     * Remove the specified master item from storage.
     */
    public function destroy($id)
    {
        $item = InventarisBarang::findOrFail($id);

        if ($item->foto_barang) {
            Storage::disk('public')->delete($item->foto_barang);
        }

        $item->delete();

        return redirect()->route('inventaris.index')
            ->with('success', 'Data master inventaris berhasil dihapus.');
    }

    /**
     * Assign / Tempatkan master item ke Ruangan (DIR).
     */
    public function assignToRuangan(Request $request, $id)
    {
        $barang = InventarisBarang::findOrFail($id);

        $validated = $request->validate([
            'lab_id' => 'required|exists:labs,id',
            'jumlah' => 'nullable|integer|min:1',
            'satuan' => 'required|string|max:20',
            'kondisi' => 'required|in:baik,rusak_ringan,rusak_berat',
            'is_bisa_dipinjam' => 'nullable|boolean',
            'keterangan' => 'nullable|string',
        ]);

        $validated['jumlah'] = $validated['jumlah'] ?? 1;

        $tahunPerolehan = $barang->tgl_perolehan ? (int) date('Y', strtotime($barang->tgl_perolehan)) : null;
        $spesifikasi = $barang->merk_tipe != '-' ? $barang->merk_tipe : ($barang->spesifikasi ?? null);
        $nupList = $this->normalizeNupList((string) $barang->nup);

        $existingDirItem = InventarisRuangan::where('lab_id', $validated['lab_id'])
            ->where('kode_barang', $barang->kode_barang)
            ->where('nama_barang', $barang->nama_barang)
            ->where('spesifikasi_merk_tipe', $spesifikasi)
            ->where('tahun_perolehan', $tahunPerolehan)
            ->where('kondisi', $validated['kondisi'])
            ->first();

        if ($existingDirItem) {
            $existingNups = $this->normalizeNupList((string) $existingDirItem->nup);
            $mergedNups = array_values(array_unique(array_merge($existingNups, $nupList)));

            $existingDirItem->update([
                'inventaris_barang_id' => $barang->id,
                'kode_barang' => $barang->kode_barang,
                'nup' => implode(', ', $mergedNups),
                'nama_barang' => $barang->nama_barang,
                'spesifikasi_merk_tipe' => $spesifikasi,
                'tahun_perolehan' => $tahunPerolehan,
                'jumlah' => count($mergedNups),
                'satuan' => $validated['satuan'],
                'kondisi' => $validated['kondisi'],
                'is_bisa_dipinjam' => $request->has('is_bisa_dipinjam'),
                'keterangan' => $validated['keterangan'] ?? $existingDirItem->keterangan,
            ]);

            return redirect()->route('inventaris.index')
                ->with('success', 'NUP barang berhasil digabungkan ke data DIR yang sudah ada.');
        }

        $alreadyAssigned = $barang->inventarisRuangan;
        if ($alreadyAssigned && (int) $alreadyAssigned->lab_id !== (int) $validated['lab_id']) {
            return redirect()->route('inventaris.index')
                ->with('error', 'Barang ini sudah ditempatkan di ruangan ' . ($alreadyAssigned->lab?->nama_lab ?? 'lain'));
        }

        if ($alreadyAssigned && (int) $alreadyAssigned->lab_id === (int) $validated['lab_id']) {
            $mergedNups = array_values(array_unique(array_merge(
                $this->normalizeNupList((string) $alreadyAssigned->nup),
                $nupList
            )));

            $alreadyAssigned->update([
                'inventaris_barang_id' => $barang->id,
                'kode_barang' => $barang->kode_barang,
                'nup' => implode(', ', $mergedNups),
                'nama_barang' => $barang->nama_barang,
                'spesifikasi_merk_tipe' => $spesifikasi,
                'tahun_perolehan' => $tahunPerolehan,
                'jumlah' => count($mergedNups),
                'satuan' => $validated['satuan'],
                'kondisi' => $validated['kondisi'],
                'is_bisa_dipinjam' => $request->has('is_bisa_dipinjam'),
                'keterangan' => $validated['keterangan'] ?? $alreadyAssigned->keterangan,
            ]);

            return redirect()->route('inventaris.index')
                ->with('success', 'NUP barang berhasil diperbarui pada ruangan yang dipilih.');
        }

        InventarisRuangan::create([
            'inventaris_barang_id' => $barang->id,
            'lab_id' => $validated['lab_id'],
            'kode_barang' => $barang->kode_barang,
            'nup' => $barang->nup,
            'nama_barang' => $barang->nama_barang,
            'spesifikasi_merk_tipe' => $spesifikasi,
            'tahun_perolehan' => $tahunPerolehan,
            'jumlah' => $validated['jumlah'],
            'satuan' => $validated['satuan'],
            'kondisi' => $validated['kondisi'],
            'is_bisa_dipinjam' => $request->has('is_bisa_dipinjam'),
            'keterangan' => $validated['keterangan'] ?? $barang->keterangan,
        ]);

        return redirect()->route('inventaris.index')
            ->with('success', 'Barang berhasil ditempatkan ke ruangan.');
    }

    /**
     * Import Excel / CSV to Master Inventaris.
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => [
                'required',
                'file',
                'max:' . ExcelSecurity::MAX_IMPORT_KB,
                'mimes:xlsx,csv,txt',
                'mimetypes:application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/zip,text/csv,text/plain,application/csv,application/vnd.ms-excel,text/x-comma-separated-values',
            ],
        ], [
            'file.max' => 'Ukuran file maksimal 5 MB.',
            'file.mimes' => 'Format file harus berupa .xlsx, .csv, atau .txt.',
            'file.mimetypes' => 'Tipe MIME file tidak sesuai dengan format spreadsheet/CSV yang diizinkan.',
        ]);

        $file = $request->file('file');

        try {
            ExcelSecurity::validateImportFile($file, ['xlsx', 'csv', 'txt']);
        } catch (ValidationException $e) {
            SecurityAudit::log('inventaris_import_rejected', [
                'filename' => $file->getClientOriginalName(),
                'reason' => 'invalid_file_structure',
            ], 'warning');
            throw $e;
        }

        $extension = strtolower($file->getClientOriginalExtension());
        $rows = [];

        if ($extension === 'xlsx') {
            if ($xlsx = SimpleXLSX::parse($file->getRealPath())) {
                $rows = $xlsx->rows();
            } else {
                return redirect()->route('inventaris.index')
                    ->with('error', 'Gagal membaca file Excel: ' . SimpleXLSX::parseError());
            }
        } else {
            // CSV / TXT fallback
            if (($handle = fopen($file->getRealPath(), 'r')) !== false) {
                while (($data = fgetcsv($handle, 2000, ',')) !== false) {
                    // Check if semicolon separated
                    if (count($data) === 1 && str_contains($data[0], ';')) {
                        $data = str_getcsv($data[0], ';');
                    }
                    $rows[] = $data;
                }
                fclose($handle);
            }
        }

        if (empty($rows)) {
            return redirect()->route('inventaris.index')
                ->with('error', 'File Excel/CSV tidak memiliki data.');
        }

        // Cari baris header (Kolom: Kode Barang, NUP, Nama Barang, Merk, Tipe, Tanggal Buku Pertama, Tanggal Perolehan)
        $headerIndex = null;
        $colMap = [
            'kode_barang' => null,
            'nup' => null,
            'nama_barang' => null,
            'merk' => null,
            'tipe' => null,
            'tgl_buku_pertama' => null,
            'tgl_perolehan' => null,
        ];

        foreach ($rows as $index => $row) {
            $rowLower = array_map(fn($v) => $this->normalizeHeaderName($v), $row);

            foreach ($rowLower as $colIdx => $colName) {
                if ($colName === 'kode' || str_contains($colName, 'kode')) {
                    $colMap['kode_barang'] = $colIdx;
                } elseif ($colName === 'nup' || str_contains($colName, 'nup')) {
                    $colMap['nup'] = $colIdx;
                } elseif ($colName === 'nama' || str_contains($colName, 'nama')) {
                    $colMap['nama_barang'] = $colIdx;
                } elseif ($colName === 'merk' || str_contains($colName, 'merk')) {
                    $colMap['merk'] = $colIdx;
                } elseif ($colName === 'tipe' || str_contains($colName, 'tipe')) {
                    $colMap['tipe'] = $colIdx;
                } elseif (str_contains($colName, 'tanggal') && str_contains($colName, 'buku')) {
                    $colMap['tgl_buku_pertama'] = $colIdx;
                } elseif (str_contains($colName, 'tanggal') && str_contains($colName, 'perolehan')) {
                    $colMap['tgl_perolehan'] = $colIdx;
                }
            }

            // Jika minimal kolom nama_barang ditemukan
            if ($colMap['nama_barang'] !== null) {
                $headerIndex = $index;
                break;
            }
        }

        // Fallback default index 0 jika tidak terdeteksi nama kolom
        if ($headerIndex === null) {
            $headerIndex = 0;
            $colMap = [
                'kode_barang' => 0,
                'nup' => 1,
                'nama_barang' => 2,
                'merk' => 3,
                'tipe' => 4,
                'tgl_buku_pertama' => 5,
                'tgl_perolehan' => 6,
            ];
        }

        $importedCount = 0;
        $updatedCount = 0;
        $createdIds = [];
        $updatedSnapshots = [];

        for ($i = $headerIndex + 1; $i < count($rows); $i++) {
            $row = $rows[$i];

            $namaBarang = isset($colMap['nama_barang'], $row[$colMap['nama_barang']]) ? trim((string)$row[$colMap['nama_barang']]) : '';

            // Lewati baris kosong
            if (empty($namaBarang)) {
                continue;
            }

            $kodeBarang = isset($colMap['kode_barang'], $row[$colMap['kode_barang']]) ? trim((string)$row[$colMap['kode_barang']]) : null;
            $nup = isset($colMap['nup'], $row[$colMap['nup']]) ? trim((string)$row[$colMap['nup']]) : null;
            $merk = isset($colMap['merk'], $row[$colMap['merk']]) ? trim((string)$row[$colMap['merk']]) : null;
            $tipe = isset($colMap['tipe'], $row[$colMap['tipe']]) ? trim((string)$row[$colMap['tipe']]) : null;

            $rawTglBuku = isset($colMap['tgl_buku_pertama'], $row[$colMap['tgl_buku_pertama']]) ? trim((string)$row[$colMap['tgl_buku_pertama']]) : null;
            $rawTglPerolehan = isset($colMap['tgl_perolehan'], $row[$colMap['tgl_perolehan']]) ? trim((string)$row[$colMap['tgl_perolehan']]) : null;

            $tglBuku = $this->parseDate($rawTglBuku);
            $tglPerolehan = $this->parseDate($rawTglPerolehan);

            // Simpan / update ke database
            if (!empty($kodeBarang) && !empty($nup)) {
                $existing = InventarisBarang::where('kode_barang', $kodeBarang)->where('nup', $nup)->first();
                if ($existing) {
                    if (!isset($updatedSnapshots[$existing->id])) {
                        $updatedSnapshots[$existing->id] = [
                            'nama_barang' => $existing->nama_barang,
                            'merk' => $existing->merk,
                            'tipe' => $existing->tipe,
                            'tgl_buku_pertama' => $existing->tgl_buku_pertama?->format('Y-m-d'),
                            'tgl_perolehan' => $existing->tgl_perolehan?->format('Y-m-d'),
                        ];
                    }

                    $existing->update([
                        'nama_barang' => $namaBarang,
                        'merk' => $merk,
                        'tipe' => $tipe,
                        'tgl_buku_pertama' => $tglBuku,
                        'tgl_perolehan' => $tglPerolehan,
                    ]);
                    $updatedCount++;
                    continue;
                }
            }

            $created = InventarisBarang::create([
                'kode_barang' => $kodeBarang,
                'nup' => $nup,
                'nama_barang' => $namaBarang,
                'merk' => $merk,
                'tipe' => $tipe,
                'tgl_buku_pertama' => $tglBuku,
                'tgl_perolehan' => $tglPerolehan,
            ]);
            $createdIds[] = $created->id;
            $importedCount++;
        }

        if ($importedCount > 0 || $updatedCount > 0) {
            Cache::put($this->lastImportCacheKey((int) Auth::id()), [
                'filename' => $file->getClientOriginalName(),
                'imported_at' => now('Asia/Jakarta')->format('d M Y, H:i') . ' WIB',
                'imported_count' => $importedCount,
                'updated_count' => $updatedCount,
                'created_ids' => $createdIds,
                'updated_snapshots' => $updatedSnapshots,
            ], now()->addHours(12));
        }

        SecurityAudit::log('inventaris_imported', [
            'imported' => $importedCount,
            'updated' => $updatedCount,
            'extension' => $extension,
        ]);

        return redirect()->route('inventaris.index')
            ->with('success', "Proses import selesai. {$importedCount} data baru ditambahkan, {$updatedCount} data diperbarui.");
    }

    /**
     * Batalkan (Undo) batch import terakhir oleh pengguna yang sedang login.
     */
    public function undoLastImport(Request $request)
    {
        $userId = (int) Auth::id();
        $cacheKey = $this->lastImportCacheKey($userId);
        $lastImport = Cache::get($cacheKey);

        if (!$lastImport) {
            $msg = 'Data riwayat import terakhir tidak ditemukan atau sudah dibatalkan.';
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 404);
            }
            return redirect()->route('inventaris.index')->with('error', $msg);
        }

        $createdIds = array_map('intval', $lastImport['created_ids'] ?? []);
        $updatedSnapshots = $lastImport['updated_snapshots'] ?? [];

        $deletedCount = 0;
        $restoredCount = 0;
        $skippedAssigned = 0;

        DB::transaction(function () use ($createdIds, $updatedSnapshots, &$deletedCount, &$restoredCount, &$skippedAssigned) {
            if (!empty($createdIds)) {
                $createdItems = InventarisBarang::with('inventarisRuangan')
                    ->whereIn('id', $createdIds)
                    ->get();

                foreach ($createdItems as $item) {
                    if ($item->assigned_dir) {
                        $skippedAssigned++;
                        continue;
                    }

                    if ($item->foto_barang) {
                        Storage::disk('public')->delete($item->foto_barang);
                    }
                    $item->delete();
                    $deletedCount++;
                }
            }

            if (!empty($updatedSnapshots)) {
                $updatedItems = InventarisBarang::whereIn('id', array_keys($updatedSnapshots))->get();
                foreach ($updatedItems as $item) {
                    $snap = $updatedSnapshots[$item->id] ?? null;
                    if (!$snap) {
                        continue;
                    }
                    $item->update([
                        'nama_barang' => $snap['nama_barang'],
                        'merk' => $snap['merk'],
                        'tipe' => $snap['tipe'],
                        'tgl_buku_pertama' => $snap['tgl_buku_pertama'],
                        'tgl_perolehan' => $snap['tgl_perolehan'],
                    ]);
                    $restoredCount++;
                }
            }
        });

        Cache::forget($cacheKey);

        SecurityAudit::log('inventaris_import_undone', [
            'filename' => $lastImport['filename'] ?? null,
            'deleted_count' => $deletedCount,
            'restored_count' => $restoredCount,
            'skipped_assigned' => $skippedAssigned,
        ], 'warning');

        $parts = [];
        if ($deletedCount > 0) {
            $parts[] = "{$deletedCount} data baru dihapus";
        }
        if ($restoredCount > 0) {
            $parts[] = "{$restoredCount} data lama dipulihkan";
        }
        if ($skippedAssigned > 0) {
            $parts[] = "{$skippedAssigned} data dilewati karena sudah masuk DIR";
        }
        $summary = !empty($parts)
            ? 'Import terakhir dibatalkan: ' . implode(', ', $parts) . '.'
            : 'Tidak ada data yang diubah atau dihapus dari batch import terakhir.';

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $summary,
                'deleted_count' => $deletedCount,
                'restored_count' => $restoredCount,
                'skipped_assigned' => $skippedAssigned,
            ]);
        }

        return redirect()->route('inventaris.index')->with('success', $summary);
    }

    /**
     * Sembunyikan banner import terakhir tanpa membatalkan datanya.
     */
    public function dismissLastImport()
    {
        Cache::forget($this->lastImportCacheKey((int) Auth::id()));

        return response()->json(['success' => true]);
    }

    /**
     * Hapus massal data master inventaris terpilih.
     */
    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer',
            'skip_assigned' => 'nullable|boolean',
        ], [
            'ids.required' => 'Pilih minimal satu barang untuk dihapus.',
            'ids.min' => 'Pilih minimal satu barang untuk dihapus.',
        ]);

        $ids = array_values(array_unique(array_map('intval', $validated['ids'])));
        $skipAssigned = $request->boolean('skip_assigned', false);

        $items = InventarisBarang::with('inventarisRuangan.lab')
            ->whereIn('id', $ids)
            ->get();

        if ($items->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Data inventaris yang dipilih tidak ditemukan.',
            ], 404);
        }

        $deletedCount = 0;
        $skippedCount = 0;

        DB::transaction(function () use ($items, $skipAssigned, &$deletedCount, &$skippedCount) {
            foreach ($items as $item) {
                if ($skipAssigned && $item->assigned_dir) {
                    $skippedCount++;
                    continue;
                }

                if ($item->foto_barang) {
                    Storage::disk('public')->delete($item->foto_barang);
                }
                $item->delete();
                $deletedCount++;
            }
        });

        SecurityAudit::log('inventaris_bulk_deleted', [
            'deleted_count' => $deletedCount,
            'skipped_count' => $skippedCount,
            'skip_assigned' => $skipAssigned,
        ], 'warning');

        $message = "{$deletedCount} data master inventaris berhasil dihapus permanen.";
        if ($skippedCount > 0) {
            $message .= " ({$skippedCount} data dilewati karena sudah ditempatkan di DIR).";
        }

        return response()->json([
            'success' => true,
            'deleted_count' => $deletedCount,
            'skipped_count' => $skippedCount,
            'message' => $message,
        ]);
    }

    private function lastImportCacheKey(int $userId): string
    {
        return 'inventaris_last_import_' . $userId;
    }

    private function resolveActiveLastImport(int $userId): ?array
    {
        $cacheKey = $this->lastImportCacheKey($userId);
        $lastImport = Cache::get($cacheKey);
        if (!$lastImport || !is_array($lastImport)) {
            return null;
        }

        $createdIds = array_map('intval', $lastImport['created_ids'] ?? []);
        $updatedIds = array_map('intval', array_keys($lastImport['updated_snapshots'] ?? []));
        $allIds = array_values(array_unique(array_merge($createdIds, $updatedIds)));

        if (empty($allIds)) {
            Cache::forget($cacheKey);
            return null;
        }

        $activeCount = InventarisBarang::whereIn('id', $allIds)->count();
        if ($activeCount === 0) {
            Cache::forget($cacheKey);
            return null;
        }

        $lastImport['all_ids'] = $allIds;
        $lastImport['active_count'] = $activeCount;

        return $lastImport;
    }

    /**
     * Download Excel template for import.
     */
    public function downloadTemplate()
    {
        $filename = 'template_master_inventaris.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ];

        $callback = function () {
            $file = fopen('php://output', 'w');
            if ($file === false) {
                return;
            }

            // Tambahkan BOM agar Excel mengenali file UTF-8 dengan benar.
            fwrite($file, "\xEF\xBB\xBF");

            $header = ['Kode Barang', 'NUP', 'Nama Barang', 'Merk', 'Tipe', 'Tanggal Buku Pertama', 'Tanggal Perolehan'];
            fputcsv($file, $header, ';', '"', '\\');

            $examples = [
                ['2010104002', '1', 'Tanah Bangunan Pendidikan Dan Latihan', '', '', '2021-12-31', '2004-03-03'],
                ['3030101033', '1', 'Mesin Laser Cutting', 'CUTTING STICKER JINKA PRO 1351', 'CUTTING STICKER JINKA PRO 1351', '2021-12-31', '2018-05-21'],
                ['3030205014', '1', 'Crimping Tools', 'DIGILINK', 'DIGILINK', '2021-12-31', '2012-12-12'],
            ];

            foreach ($examples as $row) {
                fputcsv($file, $row, ';', '"', '\\');
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Normalisasi nama header file agar cocok dengan template Excel yang ditampilkan user.
     */
    private function normalizeHeaderName(mixed $value): string
    {
        if ($value === null) {
            return '';
        }

        $normalized = trim((string) $value);
        $normalized = preg_replace('/[^\pL\pN]+/u', ' ', $normalized);
        $normalized = strtolower(trim((string) $normalized));

        return $normalized;
    }

    /**
     * Helper to parse dates from various formats (string or Excel serial).
     */
    private function parseDate(?string $value): ?string
    {
        if (empty($value)) {
            return null;
        }

        // If numeric Excel timestamp
        if (is_numeric($value) && (float)$value > 20000) {
            try {
                return Carbon::createFromTimestamp(((float)$value - 25569) * 86400)->format('Y-m-d');
            } catch (\Exception $e) {
                // Ignore
            }
        }

        try {
            return Carbon::parse($value)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }

    private function normalizeNupList(?string $nup): array
    {
        if (empty($nup)) {
            return [];
        }

        return array_values(array_unique(array_filter(array_map(function ($value) {
            return trim((string) $value);
        }, preg_split('/\s*,\s*/', $nup, -1, PREG_SPLIT_NO_EMPTY)), fn ($value) => $value !== '')));
    }
}
