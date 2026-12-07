<?php

namespace App\Http\Controllers;

use App\Models\InventarisBarang;
use App\Models\InventarisRuangan;
use App\Models\Lab;
use App\Models\LabManager;
use App\Models\PeminjamanAlatDetail;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class InventarisRuanganController extends Controller
{
    private function isAdminUser($user): bool
    {
        return (bool) ($user && ($user->role?->slug === 'admin' || (int) $user->role_id === 1));
    }

    private function ensureKalabOrNonDosen(): void
    {
        $user = Auth::user();
        if ($user && $user->role?->slug === 'dosen' && !$user->isKalab()) {
            abort(403, 'Halaman ini khusus untuk Kepala Laboratorium, PLP, atau Admin.');
        }
    }

    private function authorizeLabAccess(int $labId): void
    {
        $user = Auth::user();
        if (!$user) {
            abort(403);
        }

        if ($this->isAdminUser($user)) {
            return;
        }

        $isAssigned = LabManager::where('lab_id', $labId)
            ->where(function ($q) use ($user) {
                $q->where('plp_id', $user->id);
                if ($user->isKalab()) {
                    $q->orWhere('kalab_id', $user->id);
                }
            })
            ->exists();

        if (!$isAssigned) {
            abort(403, 'Anda tidak ditugaskan sebagai penanggung jawab laboratorium ini.');
        }
    }

    private function getActiveLoanState(int $dirId): array
    {
        $activeDetails = PeminjamanAlatDetail::where('inventaris_ruangan_id', $dirId)
            ->whereHas('peminjamanAlat', function ($q) {
                $q->whereIn('status', ['pending_plp', 'disetujui', 'sedang_dipinjam']);
            })
            ->get(['nup']);

        if ($activeDetails->isEmpty()) {
            return [
                'has_active' => false,
                'all_locked' => false,
                'nups' => [],
            ];
        }

        $allLocked = false;
        $nups = [];

        foreach ($activeDetails as $detail) {
            $rawNup = trim((string) ($detail->nup ?? ''));
            if ($rawNup === '' || $rawNup === '-') {
                $allLocked = true;
                continue;
            }
            foreach ($this->normalizeNupList($rawNup) as $token) {
                if ($token === '-') {
                    $allLocked = true;
                } else {
                    $nups[] = $token;
                }
            }
        }

        return [
            'has_active' => true,
            'all_locked' => $allLocked,
            'nups' => array_values(array_unique($nups)),
        ];
    }

    private function hasActiveLoans(int $dirId): bool
    {
        return $this->getActiveLoanState($dirId)['has_active'];
    }

    private function getAssignedNupKeys(?int $excludeDirId = null): array
    {
        $query = InventarisRuangan::query()->whereNotNull('nup');
        if ($excludeDirId !== null) {
            $query->where('id', '!=', $excludeDirId);
        }

        return $query->get(['kode_barang', 'nama_barang', 'spesifikasi_merk_tipe', 'nup'])
            ->flatMap(function ($item) {
                return collect($this->normalizeNupList($item->nup))
                    ->map(fn ($nup) => implode('|', [$item->kode_barang, $item->nama_barang, $item->spesifikasi_merk_tipe, $nup]));
            })
            ->all();
    }

    private function calculateStats(?int $labId): array
    {
        if (!$labId) {
            return [
                'total_item' => 0,
                'total_unit' => 0,
                'baik' => 0,
                'rusak_ringan' => 0,
                'rusak_berat' => 0,
                'bisa_dipinjam' => 0,
            ];
        }

        return [
            'total_item' => InventarisRuangan::where('lab_id', $labId)->count(),
            'total_unit' => (int) InventarisRuangan::where('lab_id', $labId)->sum('jumlah'),
            'baik' => (int) InventarisRuangan::where('lab_id', $labId)->where('kondisi', 'baik')->sum('jumlah'),
            'rusak_ringan' => (int) InventarisRuangan::where('lab_id', $labId)->where('kondisi', 'rusak_ringan')->sum('jumlah'),
            'rusak_berat' => (int) InventarisRuangan::where('lab_id', $labId)->where('kondisi', 'rusak_berat')->sum('jumlah'),
            'bisa_dipinjam' => (int) InventarisRuangan::where('lab_id', $labId)->where('is_bisa_dipinjam', true)->sum('jumlah'),
        ];
    }

    private function formatNupSummary(?string $nup): string
    {
        $nups = $this->normalizeNupList($nup);
        if (count($nups) === 0) {
            return '<small class="text-muted d-block mt-1">NUP: -</small>';
        }

        $total = count($nups);
        $fullList = implode(', ', $nups);

        if ($total <= 6) {
            return '<small class="text-muted d-block mt-1">NUP: <strong class="text-body">' . e($fullList) . '</strong></small>';
        }

        $preview = implode(', ', array_slice($nups, 0, 5));
        $remaining = $total - 5;

        return '<small class="text-muted d-block mt-1">NUP: <strong class="text-body">' . e($preview) . '</strong> '
            . '<span class="loan-badge is-secondary dir-nup-more ms-1" data-bs-toggle="tooltip" title="Daftar lengkap NUP: ' . e($fullList) . '">+' . $remaining . ' NUP</span></small>';
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $this->ensureKalabOrNonDosen();
        if ($request->filled('lab_id')) {
            $this->authorizeLabAccess((int) $request->get('lab_id'));
        }
        $user = Auth::user();

        if ($this->isAdminUser($user)) {
            $labs = Lab::orderBy('nama_lab')->get();
        } else {
            $managedLabIds = LabManager::where('plp_id', $user->id)
                ->orWhere('kalab_id', $user->id)
                ->pluck('lab_id');
            $labs = Lab::whereIn('id', $managedLabIds)->orderBy('nama_lab')->get();
        }

        $selectedLabId = $request->get('lab_id') ?? ($labs->first()->id ?? null);
        $selectedLab = $selectedLabId ? Lab::with(['labManager.plp', 'labManager.kalab'])->find($selectedLabId) : null;

        // Handle AJAX DataTables request
        if ($request->ajax()) {
            $query = InventarisRuangan::query();

            if ($selectedLabId) {
                $query->where('lab_id', $selectedLabId);
            } else {
                $query->whereRaw('1 = 0');
            }

            if ($request->filled('kondisi') && $request->kondisi !== '') {
                $query->where('kondisi', $request->kondisi);
            }

            if ($request->filled('search_global') && $request->search_global !== '') {
                $search = trim((string) $request->search_global);
                $query->where(function ($q) use ($search) {
                    $q->where('nama_barang', 'like', "%{$search}%")
                        ->orWhere('kode_barang', 'like', "%{$search}%")
                        ->orWhere('spesifikasi_merk_tipe', 'like', "%{$search}%")
                        ->orWhere('nup', 'like', "%{$search}%")
                        ->orWhere('keterangan', 'like', "%{$search}%");
                });
            }

            foreach (['kode_barang', 'nama_barang', 'spesifikasi_merk_tipe', 'tahun_perolehan', 'jumlah'] as $column) {
                if ($request->filled('filter_' . $column) && $request->input('filter_' . $column) !== '') {
                    $query->where($column, 'like', '%' . trim((string) $request->input('filter_' . $column)) . '%');
                }
            }

            if ($request->filled('filter_nup') && trim((string) $request->input('filter_nup')) !== '') {
                $nupFilter = trim((string) $request->input('filter_nup'));
                $query->where(function ($q) use ($nupFilter) {
                    $q->where('nup', $nupFilter)
                        ->orWhere('nup', 'like', $nupFilter . ',%')
                        ->orWhere('nup', 'like', '%, ' . $nupFilter)
                        ->orWhere('nup', 'like', '%,' . $nupFilter)
                        ->orWhere('nup', 'like', '%, ' . $nupFilter . ',%')
                        ->orWhere('nup', 'like', '%,' . $nupFilter . ',%');
                });
            }

            if ($request->filled('filter_dapat_dipinjam') && $request->input('filter_dapat_dipinjam') !== '') {
                $query->where('is_bisa_dipinjam', $request->input('filter_dapat_dipinjam') === 'ya');
            }

            if (!$request->filled('order')) {
                $query->orderBy('nama_barang')->orderByDesc('id');
            }

            $stats = $this->calculateStats($selectedLabId ? (int) $selectedLabId : null);

            return DataTables::of($query)
                ->addColumn('checkbox_select', function ($item) {
                    return '<input type="checkbox" class="form-check-input dir-row-check" value="' . (int) $item->id . '" data-id="' . (int) $item->id . '" aria-label="Pilih ' . e($item->nama_barang) . '">';
                })
                ->addColumn('barang_display', function ($item) {
                    $mobileCheck = '<div class="d-md-none me-2 flex-shrink-0 pt-1">'
                        . '<input type="checkbox" class="form-check-input dir-row-check" value="' . (int) $item->id . '" data-id="' . (int) $item->id . '" aria-label="Pilih ' . e($item->nama_barang) . '">'
                        . '</div>';

                    $title = '<div class="fw-bold text-body">' . e($item->nama_barang) . '</div>';
                    $specText = $item->spesifikasi_merk_tipe ? e($item->spesifikasi_merk_tipe) : '<span class="text-muted">Tanpa spesifikasi</span>';
                    $tahunText = $item->tahun_perolehan ? '<span class="ms-2 badge bg-light-secondary text-secondary">' . e($item->tahun_perolehan) . '</span>' : '';
                    $meta = '<div class="small text-muted mt-1">' . $specText . $tahunText . '</div>';

                    $note = '';
                    if (!empty($item->keterangan)) {
                        $note = '<div class="dir-note-chip mt-1"><i class="bi bi-chat-left-text me-1"></i>' . e(\Illuminate\Support\Str::limit($item->keterangan, 90)) . '</div>';
                    }

                    return '<div class="d-flex align-items-start gap-1">' . $mobileCheck . '<div class="min-w-0 flex-grow-1">' . $title . $meta . $note . '</div></div>';
                })
                ->addColumn('kode_nup_display', function ($item) {
                    $kode = $item->kode_barang
                        ? '<span class="font-monospace fw-bold">' . e($item->kode_barang) . '</span>'
                        : '<span class="text-muted">-</span>';
                    $nupHtml = $this->formatNupSummary($item->nup);

                    return '<div class="dir-cell-val">' . $kode . $nupHtml . '</div>';
                })
                ->addColumn('jumlah_display', function ($item) {
                    return '<div class="dir-cell-val"><span class="fw-bold text-body">' . e($item->jumlah) . '</span> <span class="text-muted small">' . e($item->satuan) . '</span></div>';
                })
                ->addColumn('kondisi_badge', function ($item) {
                    $badge = match ($item->kondisi) {
                        'baik' => '<span class="loan-badge is-success"><i class="bi bi-check-circle-fill"></i>Baik</span>',
                        'rusak_ringan' => '<span class="loan-badge is-warning"><i class="bi bi-exclamation-triangle-fill"></i>Rusak Ringan</span>',
                        'rusak_berat' => '<span class="loan-badge is-danger"><i class="bi bi-x-octagon-fill"></i>Rusak Berat</span>',
                        default => '<span class="loan-badge is-secondary">' . e($item->kondisi_label) . '</span>',
                    };

                    return '<div class="dir-cell-val">' . $badge . '</div>';
                })
                ->addColumn('pinjam_badge', function ($item) {
                    if ($item->is_bisa_dipinjam) {
                        $badge = '<span class="loan-badge is-info"><i class="bi bi-check-circle"></i>Ya</span>';
                    } else {
                        $badge = '<span class="loan-badge is-secondary"><i class="bi bi-dash-circle"></i>Tidak</span>';
                    }

                    return '<div class="dir-cell-val">' . $badge . '</div>';
                })
                ->addColumn('action', function ($item) {
                    $nups = $this->normalizeNupList($item->nup);
                    $splitBtn = '';
                    if (count($nups) > 1) {
                        $splitBtn = '<button type="button" class="btn btn-sm btn-outline-info rounded-pill loan-action-btn btnSplitKondisi" data-id="' . $item->id . '" title="Pecah / Ubah Kondisi Sebagian NUP"><i class="bi bi-diagram-2-fill"></i></button>';
                    }

                    return '<div class="loan-action-group">'
                        . $splitBtn
                        . '<button type="button" class="btn btn-sm btn-outline-warning rounded-pill loan-action-btn btnEdit" data-id="' . $item->id . '" title="Edit Inventaris"><i class="bi bi-pencil-square"></i></button>'
                        . '<button type="button" class="btn btn-sm btn-outline-danger rounded-pill loan-action-btn btnDelete" data-id="' . $item->id . '" data-nama="' . e($item->nama_barang) . '" title="Hapus dari Ruangan"><i class="bi bi-trash"></i></button>'
                        . '</div>';
                })
                ->with(['stats' => $stats])
                ->rawColumns(['checkbox_select', 'barang_display', 'kode_nup_display', 'jumlah_display', 'kondisi_badge', 'pinjam_badge', 'action'])
                ->make(true);
        }

        $assignedNupKeys = $this->getAssignedNupKeys();
        $masterInventaris = InventarisBarang::orderBy('nama_barang')->get()
            ->filter(function ($master) use ($assignedNupKeys) {
                $identity = $master->merk_tipe !== '-' ? $master->merk_tipe : $master->spesifikasi;
                $key = implode('|', [$master->kode_barang, $master->nama_barang, $identity, trim((string) $master->nup)]);
                return !in_array($key, $assignedNupKeys, true);
            })->values();

        $groupedMasters = $masterInventaris->groupBy(
            fn ($master) => implode('|', [$master->kode_barang, $master->nama_barang, $master->merk, $master->tipe])
        )->map(function ($masters, $groupKey) {
            $first = $masters->first();
            $sortedMasters = $masters->sortBy('nup', SORT_NATURAL | SORT_FLAG_CASE)->values();

            return [
                'key' => md5($groupKey),
                'label' => ($first->kode_barang ?: 'Tanpa kode') . ' - ' . $first->nama_barang . ($first->merk_tipe !== '-' ? ' (' . $first->merk_tipe . ')' : ''),
                'kode_barang' => $first->kode_barang ?: '-',
                'nama_barang' => $first->nama_barang,
                'spesifikasi' => $first->merk_tipe !== '-' ? $first->merk_tipe : ($first->spesifikasi ?? '-'),
                'tahun' => $first->tgl_perolehan?->year,
                'nups' => $sortedMasters->map(fn ($m) => [
                    'id' => $m->id,
                    'nup' => $m->nup ?: '-',
                ])->values()->all(),
            ];
        })->values()->all();

        $stats = $this->calculateStats($selectedLabId ? (int) $selectedLabId : null);
        $title = 'Daftar Inventaris Ruangan (DIR)';

        return view('pages.inventaris_ruangan.index', compact(
            'title',
            'labs',
            'selectedLab',
            'stats',
            'masterInventaris',
            'groupedMasters'
        ));
    }

    /**
     * Get single item detail for AJAX modal edit / split condition.
     */
    public function show($id)
    {
        $this->ensureKalabOrNonDosen();
        $item = InventarisRuangan::findOrFail($id);
        $this->authorizeLabAccess((int) $item->lab_id);

        $assignedNupKeysOther = $this->getAssignedNupKeys((int) $item->id);
        $allMasters = InventarisBarang::orderBy('nama_barang')->get();
        $currentNups = $this->normalizeNupList($item->nup);
        $loanState = $this->getActiveLoanState((int) $item->id);

        $availableMasters = $allMasters->filter(function ($master) use ($assignedNupKeysOther) {
            $identity = $master->merk_tipe !== '-' ? $master->merk_tipe : $master->spesifikasi;
            $key = implode('|', [$master->kode_barang, $master->nama_barang, $identity, trim((string) $master->nup)]);
            return !in_array($key, $assignedNupKeysOther, true);
        })->values();

        $selectedGroupKey = null;
        $selectedMasterIds = [];

        if ($item->inventaris_barang_id) {
            $linkedMaster = $allMasters->firstWhere('id', $item->inventaris_barang_id);
            if ($linkedMaster) {
                $selectedGroupKey = md5(implode('|', [$linkedMaster->kode_barang, $linkedMaster->nama_barang, $linkedMaster->merk, $linkedMaster->tipe]));
            }
        }

        if (!$selectedGroupKey) {
            $itemIdentity = $item->spesifikasi_merk_tipe;
            foreach ($allMasters as $master) {
                $masterIdentity = $master->merk_tipe !== '-' ? $master->merk_tipe : $master->spesifikasi;
                $sameIdentity = ($master->kode_barang === $item->kode_barang
                    && $master->nama_barang === $item->nama_barang
                    && (empty($itemIdentity) || $masterIdentity === $itemIdentity || $master->merk_tipe === $itemIdentity));
                if ($sameIdentity) {
                    $selectedGroupKey = md5(implode('|', [$master->kode_barang, $master->nama_barang, $master->merk, $master->tipe]));
                    break;
                }
            }
        }

        foreach ($availableMasters as $master) {
            $gKey = md5(implode('|', [$master->kode_barang, $master->nama_barang, $master->merk, $master->tipe]));
            if ($selectedGroupKey && $gKey === $selectedGroupKey) {
                if (in_array(trim((string) $master->nup), $currentNups, true)) {
                    $selectedMasterIds[] = $master->id;
                }
            }
        }

        if ($item->inventaris_barang_id && !in_array($item->inventaris_barang_id, $selectedMasterIds, true)) {
            $selectedMasterIds[] = $item->inventaris_barang_id;
        }

        $groups = [];
        $nups = [];

        foreach ($availableMasters->sortBy('nup', SORT_NATURAL | SORT_FLAG_CASE) as $master) {
            $gKey = md5(implode('|', [$master->kode_barang, $master->nama_barang, $master->merk, $master->tipe]));
            if (!isset($groups[$gKey])) {
                $label = ($master->kode_barang ?: 'Tanpa kode') . ' - ' . $master->nama_barang . ($master->merk_tipe !== '-' ? ' (' . $master->merk_tipe . ')' : '');
                $groups[$gKey] = [
                    'key' => $gKey,
                    'label' => $label,
                ];
            }

            $masterNupTrimmed = trim((string) $master->nup);
            $isSelected = in_array($master->id, $selectedMasterIds, true);
            $isLocked = $isSelected && ($loanState['all_locked'] || in_array($masterNupTrimmed, $loanState['nups'], true));

            $nups[] = [
                'id' => $master->id,
                'group_key' => $gKey,
                'nup' => $master->nup ?: '-',
                'is_selected' => $isSelected,
                'is_locked' => $isLocked,
            ];
        }

        return response()->json([
            'data' => [
                'id' => $item->id,
                'lab_id' => $item->lab_id,
                'kode_barang' => $item->kode_barang,
                'nup' => $item->nup,
                'nama_barang' => $item->nama_barang,
                'spesifikasi_merk_tipe' => $item->spesifikasi_merk_tipe,
                'tahun_perolehan' => $item->tahun_perolehan,
                'jumlah' => $item->jumlah,
                'satuan' => $item->satuan,
                'kondisi' => $item->kondisi,
                'kondisi_label' => $item->kondisi_label,
                'is_bisa_dipinjam' => (bool) $item->is_bisa_dipinjam,
                'keterangan' => $item->keterangan,
                'is_master_linked' => $selectedGroupKey !== null && count($selectedMasterIds) > 0,
                'current_nups' => $currentNups,
                'has_active_loans' => $loanState['has_active'],
                'all_units_locked' => $loanState['all_locked'],
                'active_borrowed_nups' => $loanState['nups'],
                'selected_group_key' => $selectedGroupKey,
                'selected_master_ids' => $selectedMasterIds,
                'groups' => array_values($groups),
                'nups' => $nups,
            ],
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->ensureKalabOrNonDosen();
        $validated = $request->validate([
            'lab_id' => 'required|exists:labs,id',
            'inventaris_barang_ids' => 'required|array|min:1',
            'inventaris_barang_ids.*' => 'integer|distinct|exists:inventaris_barangs,id',
            'jumlah' => 'required|integer|min:1',
            'satuan' => 'required|string|max:20',
            'kondisi' => 'required|in:baik,rusak_ringan,rusak_berat',
            'nup' => 'nullable|string',
            'is_bisa_dipinjam' => 'nullable|boolean',
            'keterangan' => 'nullable|string',
        ]);

        $validated['is_bisa_dipinjam'] = $request->boolean('is_bisa_dipinjam');
        $this->authorizeLabAccess((int) $validated['lab_id']);

        $masters = InventarisBarang::whereIn('id', $validated['inventaris_barang_ids'])->get();
        $master = $masters->first();
        $sameIdentity = $masters->every(fn ($item) => $item->kode_barang === $master->kode_barang
            && $item->nama_barang === $master->nama_barang
            && $item->merk === $master->merk
            && $item->tipe === $master->tipe);

        if ($masters->count() !== count($validated['inventaris_barang_ids']) || !$sameIdentity) {
            return back()->withInput()->withErrors([
                'inventaris_barang_ids' => 'NUP yang dipilih harus berasal dari barang yang sama.',
            ]);
        }

        $identity = $master->merk_tipe !== '-' ? $master->merk_tipe : $master->spesifikasi;
        $selectedNups = $this->sortNupList($masters->pluck('nup')->map(fn ($nup) => trim((string) $nup))->filter()->all());

        // Cek duplikasi penempatan NUP di DIR SEBELUM auto-merge
        $assignedNupKeys = $this->getAssignedNupKeys();
        $selectedKeys = array_map(fn ($nup) => implode('|', [$master->kode_barang, $master->nama_barang, $identity, $nup]), $selectedNups);
        if (count(array_intersect($selectedKeys, $assignedNupKeys)) > 0) {
            return back()->withInput()->withErrors([
                'inventaris_barang_ids' => 'Salah satu NUP sudah ditempatkan di ruangan lain atau baris kondisi lain.',
            ]);
        }

        $existingDirItem = InventarisRuangan::where('lab_id', $validated['lab_id'])
            ->where('kode_barang', $master->kode_barang)
            ->where('nama_barang', $master->nama_barang)
            ->where('spesifikasi_merk_tipe', $identity)
            ->where('tahun_perolehan', $master->tgl_perolehan?->year)
            ->where('kondisi', $validated['kondisi'])
            ->first();

        if ($existingDirItem) {
            $existingNups = $this->normalizeNupList($existingDirItem->nup);
            $mergedNups = $this->sortNupList(array_merge($existingNups, $selectedNups));
            $existingDirItem->update([
                'nup' => implode(', ', $mergedNups),
                'jumlah' => count($mergedNups),
                'satuan' => $validated['satuan'],
                'kondisi' => $validated['kondisi'],
                'is_bisa_dipinjam' => $validated['is_bisa_dipinjam'],
                'keterangan' => $validated['keterangan'] ?? $existingDirItem->keterangan,
            ]);

            return redirect()->route('inventaris-ruangan.index', ['lab_id' => $validated['lab_id']])
                ->with('success', 'NUP barang berhasil digabungkan ke data yang sudah ada di laboratorium ini.');
        }

        $validated = array_merge($validated, [
            'inventaris_barang_id' => $master->id,
            'kode_barang' => $master->kode_barang,
            'nup' => implode(', ', $selectedNups),
            'nama_barang' => $master->nama_barang,
            'spesifikasi_merk_tipe' => $identity,
            'tahun_perolehan' => $master->tgl_perolehan?->year,
            'jumlah' => count($selectedNups),
        ]);

        InventarisRuangan::create($validated);

        return redirect()->route('inventaris-ruangan.index', ['lab_id' => $validated['lab_id']])
            ->with('success', 'Data inventaris berhasil ditambahkan ke Daftar Inventaris Ruangan.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $this->ensureKalabOrNonDosen();
        $inventaris = InventarisRuangan::findOrFail($id);
        $this->authorizeLabAccess((int) $inventaris->lab_id);
        $loanState = $this->getActiveLoanState((int) $inventaris->id);

        if ($request->has('inventaris_barang_ids')) {
            $validated = $request->validate([
                'inventaris_barang_ids' => 'required|array|min:1',
                'inventaris_barang_ids.*' => 'integer|distinct|exists:inventaris_barangs,id',
                'jumlah' => 'required|integer|min:1',
                'satuan' => 'required|string|max:20',
                'kondisi' => 'required|in:baik,rusak_ringan,rusak_berat',
                'is_bisa_dipinjam' => 'nullable|boolean',
                'keterangan' => 'nullable|string',
            ]);

            $validated['is_bisa_dipinjam'] = $request->boolean('is_bisa_dipinjam');

            $masters = InventarisBarang::whereIn('id', $validated['inventaris_barang_ids'])->get();
            $master = $masters->first();
            $sameIdentity = $masters->every(fn ($item) => $item->kode_barang === $master->kode_barang
                && $item->nama_barang === $master->nama_barang
                && $item->merk === $master->merk
                && $item->tipe === $master->tipe);

            if ($masters->count() !== count($validated['inventaris_barang_ids']) || !$sameIdentity) {
                return back()->withInput()->withErrors([
                    'inventaris_barang_ids' => 'NUP yang dipilih harus berasal dari barang yang sama.',
                ]);
            }

            $identity = $master->merk_tipe !== '-' ? $master->merk_tipe : $master->spesifikasi;
            $selectedNups = $this->sortNupList($masters->pluck('nup')->map(fn ($nup) => trim((string) $nup))->filter()->all());

            if ($loanState['has_active']) {
                $sameAsCurrentIdentity = $master->kode_barang === $inventaris->kode_barang
                    && $master->nama_barang === $inventaris->nama_barang;
                if (!$sameAsCurrentIdentity) {
                    return back()->withInput()->withErrors([
                        'inventaris_barang_ids' => 'Barang yang sedang dalam peminjaman aktif tidak dapat diganti ke jenis barang lain.',
                    ]);
                }

                $currentNups = $this->normalizeNupList($inventaris->nup);
                if ($loanState['all_locked']) {
                    if (count(array_diff($currentNups, $selectedNups)) > 0) {
                        return back()->withInput()->withErrors([
                            'inventaris_barang_ids' => 'Unit yang sedang dalam peminjaman aktif tidak dapat dilepas dari ruangan.',
                        ]);
                    }
                    if ($validated['kondisi'] === 'rusak_berat') {
                        return back()->withInput()->withErrors([
                            'kondisi' => 'Kondisi tidak dapat diubah menjadi Rusak Berat saat barang sedang dalam peminjaman aktif.',
                        ]);
                    }
                } else {
                    $removedBorrowedNups = array_intersect($loanState['nups'], array_diff($currentNups, $selectedNups));
                    if (count($removedBorrowedNups) > 0) {
                        return back()->withInput()->withErrors([
                            'inventaris_barang_ids' => 'NUP yang sedang dalam peminjaman aktif (' . implode(', ', $removedBorrowedNups) . ') tidak dapat dilepas.',
                        ]);
                    }
                    if ($validated['kondisi'] === 'rusak_berat' && count(array_intersect($loanState['nups'], $selectedNups)) > 0) {
                        return back()->withInput()->withErrors([
                            'kondisi' => 'Kondisi tidak dapat diubah menjadi Rusak Berat saat NUP sedang dalam peminjaman aktif.',
                        ]);
                    }
                }
            }

            $assignedNupKeys = $this->getAssignedNupKeys((int) $inventaris->id);
            $selectedKeys = array_map(fn ($nup) => implode('|', [$master->kode_barang, $master->nama_barang, $identity, $nup]), $selectedNups);
            if (count(array_intersect($selectedKeys, $assignedNupKeys)) > 0) {
                return back()->withInput()->withErrors([
                    'inventaris_barang_ids' => 'Salah satu NUP sudah ditempatkan di ruangan lain.',
                ]);
            }

            $duplicateTarget = InventarisRuangan::where('lab_id', $inventaris->lab_id)
                ->where('id', '!=', $inventaris->id)
                ->where('kode_barang', $master->kode_barang)
                ->where('nama_barang', $master->nama_barang)
                ->where('spesifikasi_merk_tipe', $identity)
                ->where('tahun_perolehan', $master->tgl_perolehan?->year)
                ->where('kondisi', $validated['kondisi'])
                ->first();

            if ($duplicateTarget) {
                DB::transaction(function () use ($inventaris, $duplicateTarget, $selectedNups, $validated, $master, $identity) {
                    $mergedNups = $this->sortNupList(array_merge(
                        $this->normalizeNupList($duplicateTarget->nup),
                        $selectedNups
                    ));

                    $duplicateTarget->update([
                        'inventaris_barang_id' => $master->id,
                        'kode_barang' => $master->kode_barang,
                        'nup' => implode(', ', $mergedNups),
                        'nama_barang' => $master->nama_barang,
                        'spesifikasi_merk_tipe' => $identity,
                        'tahun_perolehan' => $master->tgl_perolehan?->year,
                        'jumlah' => count($mergedNups),
                        'satuan' => $validated['satuan'],
                        'is_bisa_dipinjam' => $validated['is_bisa_dipinjam'],
                        'keterangan' => $validated['keterangan'] ?? $duplicateTarget->keterangan,
                    ]);

                    PeminjamanAlatDetail::where('inventaris_ruangan_id', $inventaris->id)
                        ->update(['inventaris_ruangan_id' => $duplicateTarget->id]);

                    $inventaris->delete();
                });

                return redirect()->route('inventaris-ruangan.index', ['lab_id' => $inventaris->lab_id])
                    ->with('success', 'Data inventaris diperbarui dan otomatis digabungkan ke baris berkondisi sama.');
            }

            $inventaris->update([
                'inventaris_barang_id' => $master->id,
                'kode_barang' => $master->kode_barang,
                'nup' => implode(', ', $selectedNups),
                'nama_barang' => $master->nama_barang,
                'spesifikasi_merk_tipe' => $identity,
                'tahun_perolehan' => $master->tgl_perolehan?->year,
                'jumlah' => count($selectedNups),
                'satuan' => $validated['satuan'],
                'kondisi' => $validated['kondisi'],
                'is_bisa_dipinjam' => $validated['is_bisa_dipinjam'],
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            return redirect()->route('inventaris-ruangan.index', ['lab_id' => $inventaris->lab_id])
                ->with('success', 'Data inventaris berhasil diperbarui.');
        }

        $validated = $request->validate([
            'kode_barang' => 'nullable|string|max:50',
            'nama_barang' => 'required|string|max:255',
            'spesifikasi_merk_tipe' => 'nullable|string',
            'tahun_perolehan' => 'nullable|integer|min:1900|max:2100',
            'jumlah' => 'required|integer|min:1',
            'satuan' => 'required|string|max:20',
            'kondisi' => 'required|in:baik,rusak_ringan,rusak_berat',
            'nup' => 'nullable|string|max:10000',
            'is_bisa_dipinjam' => 'nullable|boolean',
            'keterangan' => 'nullable|string',
        ]);

        if ($loanState['has_active'] && $validated['kondisi'] === 'rusak_berat') {
            return back()->withInput()->withErrors([
                'kondisi' => 'Kondisi tidak dapat diubah menjadi Rusak Berat saat barang sedang dalam peminjaman aktif.',
            ]);
        }

        $validated['is_bisa_dipinjam'] = $request->boolean('is_bisa_dipinjam');

        $inventaris->update($validated);

        return redirect()->route('inventaris-ruangan.index', ['lab_id' => $inventaris->lab_id])
            ->with('success', 'Data inventaris berhasil diperbarui.');
    }

    /**
     * Split / move selected NUPs from a grouped DIR row to another condition row.
     */
    public function splitKondisi(Request $request, $id)
    {
        $this->ensureKalabOrNonDosen();
        $inventaris = InventarisRuangan::findOrFail($id);
        $this->authorizeLabAccess((int) $inventaris->lab_id);

        $validated = $request->validate([
            'split_nups' => 'required|array|min:1',
            'split_nups.*' => 'required|string',
            'target_kondisi' => 'required|in:baik,rusak_ringan,rusak_berat',
            'is_bisa_dipinjam' => 'nullable|boolean',
            'keterangan' => 'nullable|string|max:1000',
        ]);

        $currentNups = $this->normalizeNupList($inventaris->nup);
        if (count($currentNups) === 0) {
            $message = 'Baris inventaris ini tidak memiliki daftar NUP untuk dipecah.';
            return $request->expectsJson()
                ? response()->json(['message' => $message], 422)
                : back()->with('error', $message);
        }

        if ($validated['target_kondisi'] === $inventaris->kondisi) {
            $message = 'Kondisi tujuan harus berbeda dari kondisi saat ini.';
            return $request->expectsJson()
                ? response()->json(['message' => $message], 422)
                : back()->with('error', $message);
        }

        $splitNups = $this->sortNupList(array_map(fn ($n) => trim((string) $n), $validated['split_nups']));
        $invalidNups = array_diff($splitNups, $currentNups);
        if (count($invalidNups) > 0) {
            $message = 'Terdapat NUP yang tidak termasuk dalam baris inventaris ini.';
            return $request->expectsJson()
                ? response()->json(['message' => $message], 422)
                : back()->with('error', $message);
        }

        $loanState = $this->getActiveLoanState((int) $inventaris->id);
        if ($validated['target_kondisi'] === 'rusak_berat' && $loanState['has_active']) {
            if ($loanState['all_locked'] || count(array_intersect($splitNups, $loanState['nups'])) > 0) {
                $message = 'NUP yang sedang dalam peminjaman aktif tidak dapat dipindahkan ke kondisi Rusak Berat.';
                return $request->expectsJson()
                    ? response()->json(['message' => $message], 422)
                    : back()->with('error', $message);
            }
        }

        $targetKondisi = $validated['target_kondisi'];
        $targetPinjam = $targetKondisi === 'rusak_berat' ? false : $request->boolean('is_bisa_dipinjam');
        $remainingNups = $this->sortNupList(array_values(array_diff($currentNups, $splitNups)));

        DB::transaction(function () use ($inventaris, $splitNups, $remainingNups, $targetKondisi, $targetPinjam, $validated) {
            $targetRow = InventarisRuangan::where('lab_id', $inventaris->lab_id)
                ->where('id', '!=', $inventaris->id)
                ->where('kode_barang', $inventaris->kode_barang)
                ->where('nama_barang', $inventaris->nama_barang)
                ->where('spesifikasi_merk_tipe', $inventaris->spesifikasi_merk_tipe)
                ->where('tahun_perolehan', $inventaris->tahun_perolehan)
                ->where('kondisi', $targetKondisi)
                ->first();

            $destinationId = $inventaris->id;

            if ($targetRow) {
                $mergedTargetNups = $this->sortNupList(array_merge(
                    $this->normalizeNupList($targetRow->nup),
                    $splitNups
                ));

                $targetRow->update([
                    'nup' => implode(', ', $mergedTargetNups),
                    'jumlah' => count($mergedTargetNups),
                    'is_bisa_dipinjam' => $targetKondisi === 'rusak_berat' ? false : $targetRow->is_bisa_dipinjam,
                    'keterangan' => filled($validated['keterangan'] ?? null) ? $validated['keterangan'] : $targetRow->keterangan,
                ]);

                $destinationId = $targetRow->id;

                if (count($remainingNups) > 0) {
                    $inventaris->update([
                        'nup' => implode(', ', $remainingNups),
                        'jumlah' => count($remainingNups),
                    ]);
                } else {
                    PeminjamanAlatDetail::where('inventaris_ruangan_id', $inventaris->id)
                        ->update(['inventaris_ruangan_id' => $destinationId]);
                    $inventaris->delete();
                    return;
                }
            } elseif (count($remainingNups) === 0) {
                $inventaris->update([
                    'kondisi' => $targetKondisi,
                    'is_bisa_dipinjam' => $targetPinjam,
                    'keterangan' => filled($validated['keterangan'] ?? null) ? $validated['keterangan'] : $inventaris->keterangan,
                ]);
                return;
            } else {
                $newRow = InventarisRuangan::create([
                    'inventaris_barang_id' => $inventaris->inventaris_barang_id,
                    'lab_id' => $inventaris->lab_id,
                    'kode_barang' => $inventaris->kode_barang,
                    'nama_barang' => $inventaris->nama_barang,
                    'spesifikasi_merk_tipe' => $inventaris->spesifikasi_merk_tipe,
                    'tahun_perolehan' => $inventaris->tahun_perolehan,
                    'jumlah' => count($splitNups),
                    'satuan' => $inventaris->satuan,
                    'kondisi' => $targetKondisi,
                    'nup' => implode(', ', $splitNups),
                    'is_bisa_dipinjam' => $targetPinjam,
                    'keterangan' => $validated['keterangan'] ?? null,
                ]);
                $destinationId = $newRow->id;

                $inventaris->update([
                    'nup' => implode(', ', $remainingNups),
                    'jumlah' => count($remainingNups),
                ]);
            }

            if ($destinationId !== $inventaris->id) {
                PeminjamanAlatDetail::where('inventaris_ruangan_id', $inventaris->id)
                    ->whereIn('nup', $splitNups)
                    ->update(['inventaris_ruangan_id' => $destinationId]);
            }
        });

        $msg = count($splitNups) . ' unit (NUP: ' . implode(', ', $splitNups) . ') berhasil dipindahkan ke kondisi ' . match ($targetKondisi) {
            'baik' => 'Baik',
            'rusak_ringan' => 'Rusak Ringan',
            'rusak_berat' => 'Rusak Berat',
            default => $targetKondisi,
        } . '.';

        if ($request->expectsJson()) {
            return response()->json(['message' => $msg]);
        }

        return redirect()->route('inventaris-ruangan.index', ['lab_id' => $inventaris->lab_id])
            ->with('success', $msg);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        $this->ensureKalabOrNonDosen();
        $inventaris = InventarisRuangan::findOrFail($id);
        $this->authorizeLabAccess((int) $inventaris->lab_id);
        $labId = $inventaris->lab_id;

        if ($this->hasActiveLoans((int) $inventaris->id)) {
            $message = 'Barang ini tidak dapat dihapus karena sedang dalam peminjaman aktif mahasiswa.';
            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 422);
            }

            return redirect()->route('inventaris-ruangan.index', ['lab_id' => $labId])
                ->with('error', $message);
        }

        $inventaris->delete();

        $successMessage = 'Data inventaris berhasil dihapus dari ruangan.';
        if ($request->expectsJson()) {
            return response()->json(['message' => $successMessage]);
        }

        return redirect()->route('inventaris-ruangan.index', ['lab_id' => $labId])
            ->with('success', $successMessage);
    }

    /**
     * Bulk delete multiple DIR items from room(s).
     */
    public function bulkDestroy(Request $request)
    {
        $this->ensureKalabOrNonDosen();
        $validated = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer|distinct|exists:inventaris_ruangans,id',
        ]);

        $items = InventarisRuangan::whereIn('id', $validated['ids'])->get();
        foreach ($items->pluck('lab_id')->unique() as $labId) {
            $this->authorizeLabAccess((int) $labId);
        }

        $deletedCount = 0;
        $skippedCount = 0;

        DB::transaction(function () use ($items, &$deletedCount, &$skippedCount) {
            foreach ($items as $item) {
                if ($this->hasActiveLoans((int) $item->id)) {
                    $skippedCount++;
                    continue;
                }
                $item->delete();
                $deletedCount++;
            }
        });

        if ($deletedCount === 0) {
            $message = 'Semua barang yang dipilih sedang dalam peminjaman aktif sehingga tidak dapat dihapus.';
            return $request->expectsJson()
                ? response()->json(['message' => $message, 'deleted_count' => 0, 'skipped_count' => $skippedCount], 422)
                : back()->with('error', $message);
        }

        $message = "{$deletedCount} data inventaris berhasil dihapus dari ruangan.";
        if ($skippedCount > 0) {
            $message .= " ({$skippedCount} item dilewati karena sedang dalam peminjaman aktif.)";
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
                'deleted_count' => $deletedCount,
                'skipped_count' => $skippedCount,
            ]);
        }

        return back()->with('success', $message);
    }

    /**
     * Bulk update is_bisa_dipinjam status on selected DIR items.
     */
    public function bulkTogglePinjam(Request $request)
    {
        $this->ensureKalabOrNonDosen();
        $validated = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer|distinct|exists:inventaris_ruangans,id',
            'is_bisa_dipinjam' => 'required|boolean',
        ]);

        $items = InventarisRuangan::whereIn('id', $validated['ids'])->get();
        foreach ($items->pluck('lab_id')->unique() as $labId) {
            $this->authorizeLabAccess((int) $labId);
        }

        $targetStatus = (bool) $validated['is_bisa_dipinjam'];
        $updatedCount = InventarisRuangan::whereIn('id', $items->pluck('id')->all())
            ->update(['is_bisa_dipinjam' => $targetStatus]);

        $statusLabel = $targetStatus ? 'Dapat Dipinjam' : 'Tidak Dipinjam';
        $message = "{$updatedCount} data inventaris berhasil diubah statusnya menjadi {$statusLabel}.";

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
                'updated_count' => $updatedCount,
            ]);
        }

        return back()->with('success', $message);
    }

    /**
     * Export Daftar Inventaris Ruangan (DIR) to PDF.
     */
    public function exportPdf(Request $request, $lab_id)
    {
        $this->ensureKalabOrNonDosen();
        $lab = Lab::with(['labManager.plp', 'labManager.kalab'])->findOrFail($lab_id);
        $this->authorizeLabAccess((int) $lab->id);
        $items = InventarisRuangan::where('lab_id', $lab_id)->orderBy('nama_barang')->get();

        $pdf = Pdf::loadView('pages.inventaris_ruangan.pdf_dir', compact('lab', 'items'))
            ->setOption('isRemoteEnabled', false)
            ->setPaper('a4', 'landscape');

        $fileName = \App\Support\ExcelSecurity::safeFileName('DIR_' . ($lab->kode_lab ?? 'LAB'), 'pdf');
        return $pdf->stream($fileName);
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

    private function sortNupList(array $nups): array
    {
        $unique = array_values(array_unique(array_filter(array_map(fn ($v) => trim((string) $v), $nups), fn ($v) => $v !== '')));
        natsort($unique);

        return array_values($unique);
    }
}
