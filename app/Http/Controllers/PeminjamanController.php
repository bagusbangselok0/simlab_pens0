<?php

namespace App\Http\Controllers;

use App\Models\PeminjamanLab;
use App\Models\Lab;
use App\Models\User;
use App\Notifications\PeminjamanNotification;
use App\Support\ExcelSecurity;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Shuchkin\SimpleXLSXGen;
use Yajra\DataTables\DataTables;

class PeminjamanController extends Controller
{
    // Menampilkan daftar semua pinjaman (Untuk Admin)
    public function indexAdmin(Request $request)
    {
        $title = 'Semua Peminjaman Lab';
        $students = User::where('role_id', 5)->orderBy('nama_asli')->get();

        if ($request->ajax()) {
            $query = PeminjamanLab::with(['mahasiswa', 'lab'])
                ->orderBy('created_at', 'desc');

            if ($request->mahasiswa_id) {
                $query->where('mahasiswa_id', $request->mahasiswa_id);
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('mahasiswa', function ($row) {
                    return e($row->mahasiswa?->nama_asli ?? '-') . '<br><small class="text-muted">' . e($row->mahasiswa?->nrp ?? '-') . '</small>';
                })
                ->addColumn('nama_lab', function ($row) {
                    return $row->lab->nama_lab . ' (' . $row->lab->kode_lab . ')';
                })
                ->addColumn('keperluan', function ($row) {
                    return $row->tujuan;
                })
                ->addColumn('waktu_mulai', function ($row) {
                    return $row->waktu_mulai->format('d-m-Y H:i');
                })
                ->addColumn('waktu_selesai', function ($row) {
                    return $row->waktu_selesai->format('d-m-Y H:i');
                })
                ->addColumn('status', function ($row) {
                    if ($row->status == 'pending_plp') {
                        return '<span class="badge bg-warning">Menunggu PLP</span>';
                    } elseif ($row->status == 'pending_kalab') {
                        return '<span class="badge bg-info">Menunggu Kalab</span>';
                    } elseif ($row->status == 'disetujui') {
                        return '<span class="badge bg-success">Disetujui</span>';
                    } elseif ($row->status == 'ditolak') {
                        return '<span class="badge bg-danger">Ditolak</span>';
                    } elseif ($row->status == 'kadaluarsa') {
                        return '<span class="badge bg-secondary">Kadaluarsa</span>';
                    } elseif ($row->status == 'dibatalkan') {
                        return '<span class="badge bg-danger">Dibatalkan Sistem</span>';
                    } elseif ($row->status == 'dibatalkan_mahasiswa') {
                        return '<span class="badge bg-danger">Dibatalkan Mahasiswa</span>';
                    }

                    return '<span class="badge bg-secondary">' . e((string) $row->status) . '</span>';
                })
                ->addColumn('action', function ($pinjam) {
                    return '<a href="javascript:void(0)" class="btn btn-sm btn-info detailData" data-id="' . (int) $pinjam->id . '">Detail</a>';
                })
                ->rawColumns(['mahasiswa', 'status', 'action'])
                ->make(true);
        }

        return view('pages.peminjaman.admin_index', compact('title', 'students'));
    }

    // Export PDF Semua Peminjaman (Admin)
    public function exportAdminPdf(Request $request)
    {
        $query = PeminjamanLab::with(['mahasiswa', 'lab'])
            ->whereIn('status', ['disetujui', 'kadaluarsa'])
            ->orderBy('created_at', 'desc');

        $selectedStudent = null;
        if ($request->filled('mahasiswa_id')) {
            $query->where('mahasiswa_id', $request->mahasiswa_id);
            $selectedStudent = User::find($request->mahasiswa_id);
        }

        $peminjamans = $query->get();

        $pdf = Pdf::loadView('pages.peminjaman.export_pdf_admin', compact('peminjamans', 'selectedStudent'))
            ->setOption('isRemoteEnabled', false)
            ->setPaper('a4', 'landscape');

        $cleanName = $selectedStudent ? '_' . str_replace(' ', '_', $selectedStudent->nama_asli) : '_Semua';
        $namaFile = ExcelSecurity::safeFileName('Rekap_Peminjaman_Lab' . $cleanName . '_' . date('Ymd_His'), 'pdf');

        return $pdf->stream($namaFile);
    }

    // Export Excel Semua Peminjaman (Admin)
    public function exportAdminExcel(Request $request)
    {
        $query = PeminjamanLab::with(['mahasiswa', 'lab'])
            ->whereIn('status', ['disetujui', 'kadaluarsa'])
            ->orderBy('created_at', 'desc');

        $selectedStudent = null;
        if ($request->filled('mahasiswa_id')) {
            $query->where('mahasiswa_id', $request->mahasiswa_id);
            $selectedStudent = User::find($request->mahasiswa_id);
        }

        $peminjamans = $query->get();

        $rows = [];

        // Header KOP Surat (sesuai format resmi cetak PDF peminjaman)
        $rows[] = ['<center><b>KEMENTERIAN PENDIDIKAN, KEBUDAYAAN, RISET DAN TEKNOLOGI</b></center>'];
        $rows[] = ['<center><b>POLITEKNIK ELEKTRONIKA NEGERI SURABAYA</b></center>'];
        $rows[] = ['<center><b>KAMPUS SUMENEP</b></center>'];
        $rows[] = ['<center>Jl. Raya Lenteng KM.2 Batuan Kabupaten Sumenep | Telepon: 032867419, WA: 081394646263 | Laman: https://www.pens.ac.id</center>'];
        $rows[] = [''];
        $rows[] = ['<center><b>DAFTAR PEMINJAMAN LABORATORIUM</b></center>'];
        $rows[] = ['<center>Status: Disetujui & Kadaluarsa</center>'];

        if ($selectedStudent) {
            $filterLabel = 'Filter Mahasiswa: '
                . ExcelSecurity::sanitizeFormula($selectedStudent->nama_asli ?? '-')
                . ' (NRP: '
                . ExcelSecurity::sanitizeFormula($selectedStudent->nrp ?? '-')
                . ')';
            $rows[] = ['<center><b>' . ExcelSecurity::rawCell($filterLabel) . '</b></center>'];
        } else {
            $rows[] = ['<center><b>Filter: Semua Mahasiswa</b></center>'];
        }

        $rows[] = ['<center>Waktu Cetak: ' . Carbon::now()->locale('id')->translatedFormat('d F Y, H:i') . ' WIB</center>'];
        $rows[] = [''];

        // Table Header (Kolom status ditiadakan sesuai instruksi user)
        $rows[] = [
            '<style bgcolor="#E2EFDA" border="thin"><center><b>NO</b></center></style>',
            '<style bgcolor="#E2EFDA" border="thin"><center><b>NAMA MAHASISWA</b></center></style>',
            '<style bgcolor="#E2EFDA" border="thin"><center><b>NRP</b></center></style>',
            '<style bgcolor="#E2EFDA" border="thin"><center><b>LABORATORIUM</b></center></style>',
            '<style bgcolor="#E2EFDA" border="thin"><center><b>KEPERLUAN</b></center></style>',
            '<style bgcolor="#E2EFDA" border="thin"><center><b>WAKTU MULAI</b></center></style>',
            '<style bgcolor="#E2EFDA" border="thin"><center><b>WAKTU SELESAI</b></center></style>',
        ];

        if ($peminjamans->isEmpty()) {
            $rows[] = [
                '<style border="thin"><center>Tidak ada data peminjaman (Disetujui & Kadaluarsa)</center></style>',
                '<style border="thin"></style>',
                '<style border="thin"></style>',
                '<style border="thin"></style>',
                '<style border="thin"></style>',
                '<style border="thin"></style>',
                '<style border="thin"></style>',
            ];
        } else {
            foreach ($peminjamans as $index => $row) {
                $waktuMulai = $row->waktu_mulai ? Carbon::parse($row->waktu_mulai)->format('d-m-Y H:i') : '-';
                $waktuSelesai = $row->waktu_selesai ? Carbon::parse($row->waktu_selesai)->format('d-m-Y H:i') : '-';
                $labText = ($row->lab?->nama_lab ?? '-') . ' (' . ($row->lab?->kode_lab ?? '-') . ')';

                $rows[] = [
                    '<style border="thin"><center>' . ($index + 1) . '</center></style>',
                    '<style border="thin">' . ExcelSecurity::rawCell($row->mahasiswa?->nama_asli, '-') . '</style>',
                    '<style border="thin"><center>' . ExcelSecurity::rawCell($row->mahasiswa?->nrp, '-') . '</center></style>',
                    '<style border="thin">' . ExcelSecurity::rawCell($labText, '-') . '</style>',
                    '<style border="thin">' . ExcelSecurity::rawCell($row->tujuan, '-') . '</style>',
                    '<style border="thin"><center>' . ExcelSecurity::rawCell($waktuMulai, '-') . '</center></style>',
                    '<style border="thin"><center>' . ExcelSecurity::rawCell($waktuSelesai, '-') . '</center></style>',
                ];
            }
        }

        $xlsx = SimpleXLSXGen::fromArray($rows)
            ->mergeCells('A1:G1')
            ->mergeCells('A2:G2')
            ->mergeCells('A3:G3')
            ->mergeCells('A4:G4')
            ->mergeCells('A6:G6')
            ->mergeCells('A7:G7')
            ->mergeCells('A8:G8')
            ->mergeCells('A9:G9');

        if ($peminjamans->isEmpty()) {
            $xlsx->mergeCells('A11:G11');
        }

        $xlsx->setColWidth(1, 6)
            ->setColWidth(2, 28)
            ->setColWidth(3, 18)
            ->setColWidth(4, 30)
            ->setColWidth(5, 45)
            ->setColWidth(6, 20)
            ->setColWidth(7, 20);

        $cleanName = $selectedStudent ? '_' . str_replace(' ', '_', $selectedStudent->nama_asli) : '_Semua';
        $fileName = ExcelSecurity::safeFileName('Rekap_Peminjaman_Lab' . $cleanName . '_' . date('Ymd_His'), 'xlsx');

        return response((string) $xlsx, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
            'Cache-Control' => 'max-age=0',
        ]);
    }

    private function formatStatusBadge(?string $status): string
    {
        return match ($status) {
            'pending_plp' => '<span class="loan-badge is-warning"><i class="bi bi-hourglass-split"></i> Menunggu PLP</span>',
            'pending_kalab' => '<span class="loan-badge is-info"><i class="bi bi-clock-history"></i> Menunggu Kalab</span>',
            'disetujui' => '<span class="loan-badge is-success"><i class="bi bi-check-circle-fill"></i> Disetujui</span>',
            'ditolak' => '<span class="loan-badge is-danger"><i class="bi bi-x-circle-fill"></i> Ditolak</span>',
            'kadaluarsa' => '<span class="loan-badge is-secondary"><i class="bi bi-calendar-x"></i> Kadaluarsa</span>',
            'dibatalkan' => '<span class="loan-badge is-danger"><i class="bi bi-slash-circle"></i> Dibatalkan Sistem</span>',
            'dibatalkan_mahasiswa' => '<span class="loan-badge is-secondary"><i class="bi bi-dash-circle"></i> Dibatalkan Anda</span>',
            default => '<span class="loan-badge is-secondary">' . e((string) $status) . '</span>',
        };
    }

    // Menampilkan daftar pinjaman milik mahasiswa yang sedang login
    public function index()
    {
        $title = 'Peminjaman Ruang Lab';
        $userId = Auth::id();
        $labs = Lab::with(['labManager.plp', 'labManager.kalab'])
            ->where('bisa_dipinjam_ruangan', true)
            ->orderBy('nama_lab')
            ->get();

        if (request()->ajax()) {
            $query = PeminjamanLab::where('mahasiswa_id', $userId)
                ->with('lab')
                ->orderBy('created_at', 'desc');

            $statusGroup = request('status_group');
            if ($statusGroup === 'pending') {
                $query->whereIn('status', ['pending_plp', 'pending_kalab']);
            } elseif ($statusGroup === 'approved') {
                $query->where('status', 'disetujui');
            } elseif ($statusGroup === 'history') {
                $query->whereIn('status', ['kadaluarsa', 'ditolak', 'dibatalkan', 'dibatalkan_mahasiswa']);
            }

            return DataTables::of($query->get())
                ->addIndexColumn()
                ->addColumn('nama_lab', function ($row) {
                    if (!$row->lab) {
                        return '-';
                    }
                    return $row->lab->nama_lab . ' (' . $row->lab->kode_lab . ')';
                })
                ->addColumn('keperluan', function ($row) {
                    return $row->tujuan;
                })
                ->addColumn('waktu_mulai', function ($row) {
                    return $row->waktu_mulai ? $row->waktu_mulai->format('d M Y, H:i') : '-';
                })
                ->addColumn('waktu_selesai', function ($row) {
                    return $row->waktu_selesai ? $row->waktu_selesai->format('d M Y, H:i') : '-';
                })
                ->addColumn('status', function ($row) {
                    return $this->formatStatusBadge($row->status);
                })
                ->addColumn('action', function ($pinjam) {
                    $pinjamId = (int) $pinjam->id;
                    $btn = '<div class="loan-action-group">';
                    $btn .= '<button type="button" class="btn btn-sm btn-outline-info loan-action-btn detailData" data-id="' . $pinjamId . '" data-bs-toggle="modal" data-bs-target="#detailModal" title="Lihat Detail"><i class="bi bi-eye"></i><span>Detail</span></button>';

                    if (in_array($pinjam->status, ['pending_plp', 'pending_kalab'], true)) {
                        $btn .= '<button type="button" class="btn btn-sm btn-outline-danger loan-action-btn cancelData" data-id="' . $pinjamId . '" title="Batalkan Pengajuan"><i class="bi bi-x-circle"></i><span>Batal</span></button>';
                    }

                    if (
                        in_array($pinjam->status, ['disetujui', 'kadaluarsa'], true)
                        && !empty($pinjam->ttd_mahasiswa_file)
                        && !empty($pinjam->ttd_plp_file)
                        && !empty($pinjam->ttd_kalab_file)
                    ) {
                        $btn .= '<a href="' . e(route('peminjaman.cetak', $pinjamId)) . '" target="_blank" class="btn btn-sm btn-outline-secondary loan-action-btn" title="Cetak Surat PDF"><i class="bi bi-printer"></i><span>Cetak</span></a>';
                    }

                    $btn .= '</div>';
                    return $btn;
                })
                ->rawColumns(['status', 'action'])
                ->make(true);
        }

        $baseQuery = PeminjamanLab::where('mahasiswa_id', $userId);
        $stats = [
            'total' => (clone $baseQuery)->count(),
            'pending' => (clone $baseQuery)->whereIn('status', ['pending_plp', 'pending_kalab'])->count(),
            'approved' => (clone $baseQuery)->where('status', 'disetujui')->count(),
            'rejected_or_other' => (clone $baseQuery)->whereIn('status', ['kadaluarsa', 'ditolak', 'dibatalkan', 'dibatalkan_mahasiswa'])->count(),
        ];
        $todayCount = (clone $baseQuery)
            ->whereDate('created_at', Carbon::today('Asia/Jakarta'))
            ->count();

        return view('pages.peminjaman.index', compact('title', 'labs', 'stats', 'todayCount'));
    }

    public function detailModal($id)
    {
        $penolak = null;
        $peminjaman = PeminjamanLab::with(['lab', 'labManager.plp', 'labManager.kalab', 'mahasiswa'])
            ->findOrFail($id);

        Gate::authorize('view', $peminjaman);

        // Jika tgl_ttd_plp kosong berarti di tolak oleh PLP, jika tgl_ttd_kalab kosong berarti di tolak oleh Kalab
        if ($peminjaman->status == 'ditolak') {
            if (!$peminjaman->tgl_ttd_plp) {
                $penolak = 'PLP';
            } elseif (!$peminjaman->tgl_ttd_kalab) {
                $penolak = 'Kalab';
            }
        }

        $plpName = optional($peminjaman->labManager?->plp)->full_name ?: optional($peminjaman->labManager?->plp)->nama_asli ?: '-';
        $kalabName = optional($peminjaman->labManager?->kalab)->full_name ?: optional($peminjaman->labManager?->kalab)->nama_asli ?: '-';
        $tglTtdPlp = $peminjaman->tgl_ttd_plp ? $peminjaman->tgl_ttd_plp->format('d M Y, H:i') : '-';
        $tglTtdKalab = $peminjaman->tgl_ttd_kalab ? $peminjaman->tgl_ttd_kalab->format('d M Y, H:i') : '-';
        $canPrint = in_array($peminjaman->status, ['disetujui', 'kadaluarsa'], true)
            && !empty($peminjaman->ttd_mahasiswa_file)
            && !empty($peminjaman->ttd_plp_file)
            && !empty($peminjaman->ttd_kalab_file);

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $peminjaman->id,
                'nama_lab' => $peminjaman->lab?->nama_lab ?? '-',
                'kode_lab' => $peminjaman->lab?->kode_lab ?? '-',
                'lokasi_lab' => $peminjaman->lab?->lokasi ?? '-',
                'tujuan' => $peminjaman->tujuan ?? '-',
                'waktu_mulai' => $peminjaman->waktu_mulai ? $peminjaman->waktu_mulai->format('d M Y, H:i') : '-',
                'waktu_selesai' => $peminjaman->waktu_selesai ? $peminjaman->waktu_selesai->format('d M Y, H:i') : '-',
                'plp' => $plpName,
                'tgl_ttd_plp' => $tglTtdPlp,
                'tg_ttd_plp' => $tglTtdPlp,
                'kalab' => $kalabName,
                'tgl_ttd_kalab' => $tglTtdKalab,
                'tg_ttd_kalab' => $tglTtdKalab,
                'catatan_tolak' => $peminjaman->catatan_tolak ?? '',
                'penolak' => $penolak ? 'Ditolak oleh ' . $penolak : '',
                'status' => $peminjaman->status,
                'status_badge' => $this->formatStatusBadge($peminjaman->status),
                'can_print' => $canPrint,
                'ttd_mahasiswa_file' => $peminjaman->ttd_mahasiswa_file,
                'ttd_plp_file' => $peminjaman->ttd_plp_file,
                'ttd_kalab_file' => $peminjaman->ttd_kalab_file,
                'created_at' => $peminjaman->created_at ? $peminjaman->created_at->format('d M Y, H:i') : '-',
            ],
        ], 200);
    }

    public function cetak($id)
    {
        $peminjaman = PeminjamanLab::with(['lab', 'labManager.plp', 'labManager.kalab', 'mahasiswa'])
            ->findOrFail($id);

        Gate::authorize('downloadPdf', $peminjaman);

        // 1. Render HTML ke PDF biasa via DomPDF
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pages.peminjaman.cetak', compact('peminjaman'))
            ->setOption('isRemoteEnabled', false);
        $pdfContent = $pdf->output();

        // 2. Convert PDF ke image menggunakan Imagick (flatten) dengan batas halaman & cleanup aman
        $pageImages = [];
        $imagick = new \Imagick();
        try {
            $imagick->setResolution(200, 200); // 200 DPI untuk kualitas cetak yang baik
            $imagick->readImageBlob($pdfContent);

            $pageCount = min($imagick->getNumberImages(), 20);

            for ($i = 0; $i < $pageCount; $i++) {
                $imagick->setIteratorIndex($i);
                $img = clone $imagick;
                $flattened = null;
                try {
                    $img->setImageFormat('png');
                    $img->setImageAlphaChannel(\Imagick::ALPHACHANNEL_REMOVE);
                    $img->setImageBackgroundColor('white');
                    $flattened = $img->mergeImageLayers(\Imagick::LAYERMETHOD_FLATTEN);
                    $pageImages[] = $flattened->getImageBlob();
                } finally {
                    if ($flattened instanceof \Imagick && $flattened !== $img) {
                        $flattened->clear();
                        $flattened->destroy();
                    }
                    $img->clear();
                    $img->destroy();
                }
            }
        } finally {
            $imagick->clear();
            $imagick->destroy();
        }

        // 3. Buat PDF baru yang isinya hanya gambar (flat/tidak bisa select teks)
        $htmlPages = '<html><head><style>';
        $htmlPages .= '@page { margin: 0; } ';
        $htmlPages .= 'body { margin: 0; padding: 0; } ';
        $htmlPages .= '.page { width: 100%; page-break-after: always; } ';
        $htmlPages .= '.page:last-child { page-break-after: auto; } ';
        $htmlPages .= 'img { width: 100%; height: auto; display: block; }';
        $htmlPages .= '</style></head><body>';

        foreach ($pageImages as $imageBlob) {
            $base64 = base64_encode($imageBlob);
            $htmlPages .= '<div class="page">';
            $htmlPages .= '<img src="data:image/png;base64,' . $base64 . '">';
            $htmlPages .= '</div>';
        }

        $htmlPages .= '</body></html>';

        $flatPdfObj = \Barryvdh\DomPDF\Facade\Pdf::loadHTML($htmlPages)
            ->setOption('isRemoteEnabled', false)
            ->setPaper('a4', 'portrait');

        $nama_file = ExcelSecurity::safeFileName(
            'Peminjaman_Lab_' . ($peminjaman->lab?->nama_lab ?? 'Lab') . '_' . date('YmdHis'),
            'pdf'
        );
        return $flatPdfObj->stream($nama_file);
    }

    public function cancel($id)
    {
        $peminjaman = PeminjamanLab::findOrFail($id);

        Gate::authorize('cancel', $peminjaman);

        if (!in_array($peminjaman->status, ['pending_plp', 'pending_kalab'])) {
            return response()->json([
                'success' => false,
                'message' => 'Hanya pengajuan yang sedang menunggu persetujuan yang dapat dibatalkan.'
            ], 422);
        }

        $peminjaman->status = 'dibatalkan_mahasiswa';
        $peminjaman->save();

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan berhasil dibatalkan.'
        ]);
    }

    // Menyimpan data pengajuan ke database
    public function store(Request $request)
    {
        $messages = [
            'lab_id.required' => 'Lab wajib dipilih.',
            'tujuan.required' => 'Tujuan penggunaan lab wajib diisi.',
            'waktu_mulai.required' => 'Waktu mulai wajib diisi.',
            'waktu_mulai.after' => 'Waktu mulai harus setelah waktu sekarang.',
            'waktu_selesai.required' => 'Waktu selesai wajib diisi.',
            'waktu_selesai.after' => 'Waktu selesai harus setelah waktu mulai.',
        ];

        // 1. Validasi (Pesan error dikirim ke sini)
        $request->validate([
            'lab_id' => 'required|exists:labs,id',
            'tujuan' => 'required|string|max:255',
            'waktu_mulai' => 'required|date|after:now',
            'waktu_selesai' => 'required|date|after:waktu_mulai',
        ], $messages);

        // Batas pengajuan 3 kali per hari
        $todayCount = PeminjamanLab::where('mahasiswa_id', Auth::id())
            ->whereDate('created_at', \Carbon\Carbon::today('Asia/Jakarta'))
            ->count();

        if ($todayCount >= 3) {
            return response()->json([
                'success' => false,
                'message' => 'Anda telah mencapai batas maksimal pengajuan (3 kali) untuk hari ini. Silakan coba lagi besok.',
            ], 422);
        }


        $lab_manager_id = Lab::find($request->lab_id)->labManager->id ?? null;

        // jika lab belum memiliki penanggung jawab, maka tidak bisa mengajukan peminjaman
        if (!$lab_manager_id) {
            return response()->json([
                'success' => false,
                'message' => 'Laboratorium belum memiliki penanggung jawab. Silakan hubungi admin untuk informasi lebih lanjut.',
            ], 422);
        }

        // Maksimal 7 hari peminjaman
        $waktu_selesai = \Carbon\Carbon::parse($request->waktu_selesai);
        $waktu_mulai = \Carbon\Carbon::parse($request->waktu_mulai);
        $diff = $waktu_mulai->diffInDays($waktu_selesai);
        if ($diff > 7) {
            return response()->json([
                'success' => false,
                'message' => 'Maksimal peminjaman adalah 7 hari.',
            ], 422);
        }

        // Cek konflik waktu peminjaman aktif atau menunggu persetujuan
        $waktu_mulai = Carbon::parse($request->waktu_mulai);
        $waktu_selesai = Carbon::parse($request->waktu_selesai);

        $conflictingPeminjaman = PeminjamanLab::where('mahasiswa_id', Auth::id())
            ->whereIn('status', ['pending_plp', 'pending_kalab', 'disetujui'])
            ->where('waktu_mulai', '<', $waktu_selesai)
            ->where('waktu_selesai', '>', $waktu_mulai)
            ->exists();

        if ($conflictingPeminjaman) {
            $blockedUntil = $waktu_selesai->copy()->addDay();
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak dapat mengajukan peminjaman baru karena sudah ada peminjaman aktif atau menunggu persetujuan yang waktunya bersinggungan dengan rentang yang diajukan. Silakan ajukan setelah ' . $blockedUntil->format('d M Y H:i') . '.',
            ], 422);
        }

        // Cek apakah mahasiswa sudah memiliki tanda tangan yang disetujui Admin
        $userAuth = Auth::user();
        if ($userAuth->signature_path == null || $userAuth->signature_status !== 'approved') {
            if ($userAuth->signature_status === 'pending') {
                $msg = 'Tanda tangan digital Anda masih menunggu persetujuan Admin. Silakan tunggu verifikasi sebelum mengajukan peminjaman.';
            } elseif ($userAuth->signature_status === 'rejected') {
                $msg = 'Tanda tangan digital Anda ditolak oleh Admin. Silakan upload ulang tanda tangan sesuai petunjuk di halaman profil.';
            } else {
                $msg = 'Anda belum memiliki tanda tangan digital yang disetujui Admin. Silakan upload tanda tangan terlebih dahulu di menu profil.';
            }

            return response()->json([
                'success' => false,
                'message' => $msg,
            ], 422);
        }

        $user = User::find(Auth::id());

        // 2. Simpan ke Database
        $peminjaman = PeminjamanLab::create([
            'mahasiswa_id'  => Auth::id(),
            'lab_id'        => $request->lab_id,
            'lab_manager_id' => $lab_manager_id,
            'tujuan'        => $request->tujuan,
            'waktu_mulai'   => $request->waktu_mulai,
            'waktu_selesai' => $request->waktu_selesai,
            'ttd_mahasiswa_file' => $user->signature_path,
            'status'        => 'pending_plp',
            'created_at'    => now(date_default_timezone_set('Asia/Jakarta')),
            'updated_at'    => now(date_default_timezone_set('Asia/Jakarta')),
        ]);

        if ($peminjaman) {
            // Kirim notifikasi ke PLP penanggung jawab lab
            $labManager = $peminjaman->labManager;
            if ($labManager && $labManager->plp) {
                $labManager->plp->notify(new PeminjamanNotification($peminjaman, 'create', Auth::user()));
            }

            return response()->json([
                'success' => true,
                'message' => 'Pengajuan berhasil dikirim!',
            ], 200);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengajukan peminjaman. Silakan coba lagi.',
            ], 500);
        }
    }
}
