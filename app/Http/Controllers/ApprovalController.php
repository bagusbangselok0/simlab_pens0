<?php

namespace App\Http\Controllers;

use App\Models\PeminjamanLab;
use App\Models\Setting;
use App\Models\User;
use App\Notifications\PeminjamanNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\DataTables;

class ApprovalController extends Controller
{
    private function ensureKalabOrNonDosen(): void
    {
        $user = Auth::user();
        if ($user && $user->role?->slug === 'dosen' && !$user->isKalab()) {
            abort(403, 'Halaman ini khusus untuk Kepala Laboratorium, PLP, atau Admin.');
        }
    }

    private function formatStatusBadge(?string $status): string
    {
        return match ($status) {
            'pending_plp' => '<span class="loan-badge is-warning"><i class="bi bi-hourglass-split"></i> Menunggu PLP</span>',
            'pending_kalab' => '<span class="loan-badge is-info"><i class="bi bi-clock-history"></i> Menunggu Kalab</span>',
            'disetujui' => '<span class="loan-badge is-success"><i class="bi bi-check-circle-fill"></i> Disetujui</span>',
            'ditolak' => '<span class="loan-badge is-danger"><i class="bi bi-x-circle-fill"></i> Ditolak</span>',
            'kadaluarsa' => '<span class="loan-badge is-secondary"><i class="bi bi-calendar-x"></i> Kadaluarsa</span>',
            default => '<span class="loan-badge is-secondary">' . e((string) $status) . '</span>',
        };
    }

    private function canBuildPrintUrl(PeminjamanLab $row): ?string
    {
        if (
            in_array($row->status, ['disetujui', 'kadaluarsa'], true)
            && !empty($row->ttd_mahasiswa_file)
            && !empty($row->ttd_plp_file)
            && !empty($row->ttd_kalab_file)
        ) {
            return route('presensi.monitoring.cetak', (int) $row->id);
        }

        return null;
    }

    public function index()
    {
        $this->ensureKalabOrNonDosen();
        $title = 'Daftar Persetujuan Peminjaman Lab';
        $user = Auth::user();

        $isAdmin = $user->role?->slug === 'admin';
        $isPlp = $user->role?->slug === 'plp' || (int) $user->jabatan_id === 4;
        $isKalab = $user->isKalab();

        if (!$isAdmin && !$isPlp && !$isKalab) {
            abort(403, 'Anda tidak memiliki hak akses untuk persetujuan ruangan.');
        }

        $scopedQuery = PeminjamanLab::with(['lab', 'mahasiswa.prodi', 'labManager.plp', 'labManager.kalab'])
            ->whereIn('status', ['pending_plp', 'pending_kalab', 'disetujui', 'kadaluarsa', 'ditolak']);

        if ($isAdmin) {
            // Admin melihat seluruh lab
        } elseif ($isPlp) {
            $scopedQuery->whereHas('labManager', function ($q) use ($user) {
                $q->where('plp_id', $user->id);
            });
        } elseif ($isKalab) {
            $scopedQuery->whereHas('labManager', function ($q) use ($user) {
                $q->where('kalab_id', $user->id);
            });
        }

        if (request()->ajax()) {
            $query = clone $scopedQuery;

            // Filter berdasarkan status yang dipilih
            $statusFilter = request('status');
            if ($statusFilter && $statusFilter !== 'all') {
                if ($statusFilter === 'needs_action') {
                    if ($isPlp && !$isAdmin) {
                        $query->where('status', 'pending_plp');
                    } elseif ($isKalab && !$isAdmin) {
                        $query->where('status', 'pending_kalab');
                    } else {
                        $query->whereIn('status', ['pending_plp', 'pending_kalab']);
                    }
                } elseif ($statusFilter === 'pending') {
                    $query->whereIn('status', ['pending_plp', 'pending_kalab']);
                } elseif ($statusFilter === 'approved') {
                    $query->where('status', 'disetujui');
                } elseif ($statusFilter === 'rejected') {
                    $query->where('status', 'ditolak');
                } elseif ($statusFilter === 'kadaluarsa') {
                    $query->where('status', 'kadaluarsa');
                }
            }

            if ($isPlp && !$isAdmin) {
                $query->orderByRaw("CASE WHEN status = 'pending_plp' THEN 1 WHEN status = 'pending_kalab' THEN 2 WHEN status = 'disetujui' THEN 3 ELSE 4 END");
            } elseif ($isKalab && !$isAdmin) {
                $query->orderByRaw("CASE WHEN status = 'pending_kalab' THEN 1 WHEN status = 'pending_plp' THEN 2 WHEN status = 'disetujui' THEN 3 ELSE 4 END");
            } else {
                $query->orderByRaw("CASE WHEN status IN ('pending_plp', 'pending_kalab') THEN 1 WHEN status = 'disetujui' THEN 2 ELSE 3 END");
            }

            $peminjaman = $query->orderByDesc('created_at')->get();

            return DataTables::of($peminjaman)
                ->addIndexColumn()
                ->addColumn('peminjam', function ($row) {
                    return $row->mahasiswa?->full_name ?: ($row->mahasiswa?->nama_asli ?? '-');
                })
                ->addColumn('nrp', function ($row) {
                    return $row->mahasiswa?->nrp ?? '-';
                })
                ->addColumn('prodi', function ($row) {
                    return $row->mahasiswa?->prodi?->nama_prodi ?? '-';
                })
                ->addColumn('lab', function ($row) {
                    if (!$row->lab) {
                        return '-';
                    }
                    return $row->lab->nama_lab . ' (' . $row->lab->kode_lab . ')';
                })
                ->addColumn('lokasi_lab', function ($row) {
                    return $row->lab?->lokasi ?? '-';
                })
                ->addColumn('tujuan', function ($row) {
                    return $row->tujuan ?? '-';
                })
                ->addColumn('waktu_mulai', function ($row) {
                    return $row->waktu_mulai ? $row->waktu_mulai->format('d M Y, H:i') : '-';
                })
                ->addColumn('waktu_selesai', function ($row) {
                    return $row->waktu_selesai ? $row->waktu_selesai->format('d M Y, H:i') : '-';
                })
                ->addColumn('plp_nama', function ($row) {
                    return $row->labManager?->plp?->full_name ?: ($row->labManager?->plp?->nama_asli ?? '-');
                })
                ->addColumn('tgl_ttd_plp', function ($row) {
                    return $row->tgl_ttd_plp ? $row->tgl_ttd_plp->format('d M Y, H:i') : '-';
                })
                ->addColumn('kalab_nama', function ($row) {
                    return $row->labManager?->kalab?->full_name ?: ($row->labManager?->kalab?->nama_asli ?? '-');
                })
                ->addColumn('tgl_ttd_kalab', function ($row) {
                    return $row->tgl_ttd_kalab ? $row->tgl_ttd_kalab->format('d M Y, H:i') : '-';
                })
                ->addColumn('catatan_tolak', function ($row) {
                    return $row->catatan_tolak ?? '';
                })
                ->addColumn('penolak', function ($row) {
                    if ($row->status !== 'ditolak') {
                        return '';
                    }
                    if (!$row->tgl_ttd_plp) {
                        return 'Ditolak oleh PLP';
                    }
                    if (!$row->tgl_ttd_kalab) {
                        return 'Ditolak oleh Kalab';
                    }
                    return 'Ditolak';
                })
                ->addColumn('created_at_fmt', function ($row) {
                    return $row->created_at ? $row->created_at->format('d M Y, H:i') : '-';
                })
                ->addColumn('raw_status', function ($row) {
                    return (string) $row->status;
                })
                ->addColumn('cetak_url', function ($row) {
                    return $this->canBuildPrintUrl($row);
                })
                ->addColumn('status', function ($row) {
                    return $this->formatStatusBadge($row->status);
                })
                ->addColumn('action', function ($peminjaman) use ($user, $isAdmin, $isPlp, $isKalab) {
                    $peminjamanId = (int) $peminjaman->id;
                    $cetakUrl = $this->canBuildPrintUrl($peminjaman);
                    $canAct = ($isPlp && $peminjaman->status === 'pending_plp' && (int) $peminjaman->labManager?->plp_id === (int) $user->id)
                        || ($isKalab && $peminjaman->status === 'pending_kalab' && (int) $peminjaman->labManager?->kalab_id === (int) $user->id)
                        || ($isAdmin && in_array($peminjaman->status, ['pending_plp', 'pending_kalab'], true));

                    $button = '<div class="loan-action-group">';
                    $button .= '<button type="button" class="btn btn-sm btn-outline-info loan-action-btn btn-detail-approval" data-id="' . $peminjamanId . '" title="Lihat Detail"><i class="bi bi-eye"></i><span>Detail</span></button>';

                    if ($canAct) {
                        $button .= '<button type="button" class="btn btn-sm btn-success loan-action-btn approve-btn" data-id="' . $peminjamanId . '" title="Setujui Pengajuan"><i class="bi bi-check-lg"></i><span>Setuju</span></button>';
                        $button .= '<button type="button" class="btn btn-sm btn-outline-danger loan-action-btn reject-btn" data-id="' . $peminjamanId . '" title="Tolak Pengajuan"><i class="bi bi-x-lg"></i><span>Tolak</span></button>';
                    }

                    if ($cetakUrl) {
                        $button .= '<a href="' . e($cetakUrl) . '" target="_blank" class="btn btn-sm btn-outline-secondary loan-action-btn" title="Cetak PDF"><i class="bi bi-printer"></i><span>Cetak</span></a>';
                    }

                    $button .= '</div>';
                    return $button;
                })
                ->rawColumns(['status', 'action'])
                ->make(true);
        }

        if ($isPlp && !$isAdmin) {
            $perluTindakan = (clone $scopedQuery)->where('status', 'pending_plp')->count();
            $menungguTahapLain = (clone $scopedQuery)->where('status', 'pending_kalab')->count();
        } elseif ($isKalab && !$isAdmin) {
            $perluTindakan = (clone $scopedQuery)->where('status', 'pending_kalab')->count();
            $menungguTahapLain = (clone $scopedQuery)->where('status', 'pending_plp')->count();
        } else {
            $perluTindakan = (clone $scopedQuery)->whereIn('status', ['pending_plp', 'pending_kalab'])->count();
            $menungguTahapLain = 0;
        }

        $stats = [
            'perlu_tindakan' => $perluTindakan,
            'menunggu_tahap_lain' => $menungguTahapLain,
            'disetujui' => (clone $scopedQuery)->where('status', 'disetujui')->count(),
            'riwayat_lain' => (clone $scopedQuery)->whereIn('status', ['ditolak', 'kadaluarsa'])->count(),
        ];

        return view('pages.approval.index', compact('title', 'stats', 'isAdmin'));
    }

    public function approve($id)
    {
        $this->ensureKalabOrNonDosen();
        $peminjaman = PeminjamanLab::with(['labManager.plp', 'labManager.kalab', 'mahasiswa'])->findOrFail($id);
        Gate::authorize('approve', $peminjaman);

        $user = Auth::user();
        $jabatanId = $user->jabatan_id;
        $isAdmin = $user->role?->slug === 'admin';

        if (!$isAdmin && ($user->signature_path == null || $user->signature_status !== 'approved')) {
            if ($user->signature_status === 'pending') {
                $msg = 'Tanda tangan digital Anda masih menunggu persetujuan Admin. Anda belum dapat menyetujui peminjaman.';
            } elseif ($user->signature_status === 'rejected') {
                $msg = 'Tanda tangan digital Anda ditolak oleh Admin. Silakan upload ulang tanda tangan di halaman profil.';
            } else {
                $msg = 'Anda belum memiliki tanda tangan digital yang disetujui Admin. Silakan upload tanda tangan terlebih dahulu pada halaman profil.';
            }

            return response()->json([
                'success' => false,
                'message' => $msg
            ], 422);
        }

        $actionType = null;
        $recipient = null;

        // Logic approval berdasarkan role / jabatan
        if ($user->role?->slug === 'plp' || (int) $jabatanId === 4) { // PLP
            if ($peminjaman->status == 'pending_plp') {
                $peminjaman->tgl_ttd_plp = now('Asia/Jakarta');
                $peminjaman->ttd_plp_file = $user->signature_path;

                $kalab = $peminjaman->labManager->kalab ?? null;
                $autoApprove = Setting::boolean(
                    Setting::AUTO_APPROVE_KALAB,
                    Setting::labScope($peminjaman->lab_id)
                );

                if ($autoApprove && $kalab && $kalab->signature_path && $kalab->signature_status === 'approved') {
                    $peminjaman->status = 'disetujui';
                    $peminjaman->tgl_ttd_kalab = now('Asia/Jakarta');
                    $peminjaman->ttd_kalab_file = $kalab->signature_path;
                    $message = 'Peminjaman disetujui PLP dan otomatis disetujui Kalab';
                    $actionType = 'approve_final';
                    $recipient = $peminjaman->mahasiswa ?? null;
                } else {
                    $peminjaman->status = 'pending_kalab';
                    $message = 'Peminjaman disetujui PLP, menunggu approval Kalab';
                    $actionType = 'approve_plp';
                    $recipient = $kalab;
                }

                if ($recipient && $actionType !== 'approve_final') {
                    $recipient->notify(new PeminjamanNotification($peminjaman, $actionType, Auth::user()));
                }
            } else {
                return response()->json(['success' => false, 'message' => 'Status tidak valid untuk approval PLP'], 400);
            }
        } elseif ($user->isKalab()) { // Kalab
            if ($peminjaman->status == 'pending_kalab') {
                $peminjaman->status = 'disetujui';
                $peminjaman->tgl_ttd_kalab = now('Asia/Jakarta');
                $peminjaman->ttd_kalab_file = $user->signature_path;

                $message = 'Peminjaman disetujui Kalab';

                $actionType = 'approve_final';
                $recipient = $peminjaman->mahasiswa ?? null;
            } else {
                return response()->json(['success' => false, 'message' => 'Status tidak valid untuk approval Kalab'], 400);
            }
        } elseif ($isAdmin) {
            $nowJakarta = now('Asia/Jakarta');
            $plp = $peminjaman->labManager?->plp;
            $kalab = $peminjaman->labManager?->kalab;

            if (empty($peminjaman->ttd_plp_file) && $plp && $plp->hasApprovedSignature()) {
                $peminjaman->ttd_plp_file = $plp->signature_path;
                $peminjaman->tgl_ttd_plp = $peminjaman->tgl_ttd_plp ?: $nowJakarta;
            }
            if (empty($peminjaman->ttd_kalab_file) && $kalab && $kalab->hasApprovedSignature()) {
                $peminjaman->ttd_kalab_file = $kalab->signature_path;
                $peminjaman->tgl_ttd_kalab = $peminjaman->tgl_ttd_kalab ?: $nowJakarta;
            }

            $peminjaman->status = 'disetujui';
            $message = 'Peminjaman disetujui';

            $actionType = 'approve_final';
            $recipient = $peminjaman->mahasiswa ?? null;
        } else {
            abort(403, 'Anda tidak memiliki hak akses untuk menyetujui peminjaman ini.');
        }

        DB::transaction(function () use ($peminjaman) {
            $peminjaman->save();

            if ($peminjaman->status === 'disetujui') {
                $period = \Carbon\CarbonPeriod::create(
                    $peminjaman->waktu_mulai->format('Y-m-d'),
                    $peminjaman->waktu_selesai->format('Y-m-d')
                );

                foreach ($period as $date) {
                    \App\Models\PresensiLab::firstOrCreate([
                        'peminjaman_lab_id' => $peminjaman->id,
                        'tanggal_presensi' => $date->format('Y-m-d'),
                    ], [
                        'mahasiswa_id' => $peminjaman->mahasiswa_id,
                        'status_presensi' => 'belum_hadir',
                    ]);
                }
            }
        });

        if ($peminjaman->status === 'disetujui') {
            // Persetujuan final, kirim notifikasi ke Mahasiswa
            $peminjaman->mahasiswa->notify(new PeminjamanNotification($peminjaman, 'approve_final', Auth::user()));
        }

        return response()->json(['success' => true, 'message' => $message]);
    }

    public function reject($id)
    {
        $this->ensureKalabOrNonDosen();
        $peminjaman = PeminjamanLab::with(['labManager', 'mahasiswa'])->findOrFail($id);
        Gate::authorize('reject', $peminjaman);

        if (!$this->canRejectStatus($peminjaman, Auth::user())) {
            return response()->json(['success' => false, 'message' => 'Status peminjaman tidak valid untuk ditolak.'], 422);
        }

        $peminjaman->status = 'ditolak';
        $peminjaman->save();

        // Kirim notifikasi penolakan ke Mahasiswa
        $peminjaman->mahasiswa->notify(new PeminjamanNotification($peminjaman, 'reject', Auth::user()));

        return response()->json(['success' => true, 'message' => 'Peminjaman ditolak']);
    }

    public function rejectWithNote(Request $request, $id)
    {
        $this->ensureKalabOrNonDosen();
        $request->validate([
            'catatan_tolak' => 'required|string|max:1000',
        ]);

        $peminjaman = PeminjamanLab::with(['labManager', 'mahasiswa'])->findOrFail($id);
        Gate::authorize('reject', $peminjaman);

        if (!$this->canRejectStatus($peminjaman, Auth::user())) {
            return response()->json(['success' => false, 'message' => 'Status peminjaman tidak valid untuk ditolak.'], 422);
        }

        $peminjaman->status = 'ditolak';
        $peminjaman->catatan_tolak = $request->catatan_tolak;
        $peminjaman->save();

        // Kirim notifikasi penolakan dengan catatan ke Mahasiswa
        $peminjaman->mahasiswa->notify(new PeminjamanNotification($peminjaman, 'reject', Auth::user(), $peminjaman->catatan_tolak));

        return response()->json(['success' => true, 'message' => 'Peminjaman ditolak dengan catatan']);
    }

    private function canRejectStatus(PeminjamanLab $peminjaman, User $user): bool
    {
        if ($user->role?->slug === 'admin') {
            return in_array($peminjaman->status, ['pending_plp', 'pending_kalab'], true);
        }

        if ($user->role?->slug === 'plp' || (int) $user->jabatan_id === 4) {
            return $peminjaman->status === 'pending_plp';
        }

        if ($user->isKalab()) {
            return $peminjaman->status === 'pending_kalab';
        }

        return false;
    }
}
