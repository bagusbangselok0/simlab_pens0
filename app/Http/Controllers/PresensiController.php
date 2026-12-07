<?php

namespace App\Http\Controllers;

use App\Models\Lab;
use App\Models\LabManager;
use App\Models\PeminjamanLab;
use App\Models\PresensiLab;
use App\Models\User;
use App\Notifications\PresensiNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class PresensiController extends Controller
{
    public function index()
    {
        $title = 'Presensi Laboratorium';

        // Get peminjaman yang sudah disetujui untuk mahasiswa yang sedang login
        $peminjamanLabs = PeminjamanLab::where('mahasiswa_id', Auth::id())
            ->where('status', 'disetujui')
            ->with(['lab', 'presensiHariIni.satpamMasuk', 'presensiHariIni.satpamKeluar'])
            ->orderBy('waktu_mulai', 'desc')
            ->get();

        // Get daftar satpam yang aktif
        $satpamList = User::whereHas('role', function ($query) {
            $query->where('slug', 'satpam');
        })
            ->where('is_active', true)
            ->orderBy('nama_asli')
            ->get();

        return view('pages.presensi_lab.index', compact('title', 'peminjamanLabs', 'satpamList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'peminjaman_id' => 'required|exists:peminjaman_lab,id',
            'tipe_presensi' => 'required|in:masuk,keluar',
            'satpam_id' => 'required|exists:users,id',
        ], [
            'peminjaman_id.required' => 'Peminjaman lab harus dipilih',
            'peminjaman_id.exists' => 'Peminjaman lab tidak ditemukan',
            'tipe_presensi.required' => 'Tipe presensi harus dipilih',
            'tipe_presensi.in' => 'Tipe presensi tidak valid',
            'satpam_id.required' => 'Satpam harus dipilih',
            'satpam_id.exists' => 'Satpam tidak ditemukan',
        ]);

        $peminjaman = PeminjamanLab::findOrFail($request->peminjaman_id);

        // Pastikan peminjaman milik user yang sedang login
        if ($peminjaman->mahasiswa_id !== Auth::id()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki akses ke peminjaman ini.',
                ], 403);
            }
            return back()->withErrors(['peminjaman_id' => 'Anda tidak memiliki akses ke peminjaman ini.']);
        }

        // Pastikan peminjaman sudah disetujui
        if ($peminjaman->status !== 'disetujui') {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Peminjaman lab belum disetujui.',
                ], 400);
            }
            return back()->withErrors(['peminjaman_id' => 'Peminjaman lab belum disetujui.']);
        }

        // Pastikan petugas yang dipilih ber-role satpam dan aktif
        $satpam = User::with('role')->find($request->satpam_id);
        if (!$satpam || !$satpam->is_active || strtolower((string) ($satpam->role?->slug ?? '')) !== 'satpam') {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Petugas satpam yang dipilih tidak valid atau sedang tidak aktif.',
                ], 422);
            }
            return back()->withErrors(['satpam_id' => 'Petugas satpam yang dipilih tidak valid atau sedang tidak aktif.']);
        }

        $now = now('Asia/Jakarta'); // pastikan menggunakan zona waktu Indonesia
        $batasMalam = now('Asia/Jakarta')->setTime(21, 0, 0); // 21:00 malam
        $batasMalamKeluar = now('Asia/Jakarta')->setTime(22, 0, 0); // 22:00 malam
        $todayDate = $now->toDateString();

        // Ambil data presensi hari ini, jika belum ada (fallback) buat baru
        $presensiHariIni = $peminjaman->presensiHariIni;
        if (!$presensiHariIni) {
            $presensiHariIni = PresensiLab::firstOrCreate([
                'peminjaman_lab_id' => $peminjaman->id,
                'tanggal_presensi' => $todayDate,
            ], [
                'mahasiswa_id' => $peminjaman->mahasiswa_id,
                'status_presensi' => 'belum_hadir',
            ]);
        }

        $message = '';

        if ($request->tipe_presensi === 'masuk') {
            // Validasi waktu presensi masuk
            if ($now->lt($peminjaman->waktu_mulai)) {
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Presensi masuk belum bisa dilakukan. Waktu peminjaman dimulai pada ' . $peminjaman->waktu_mulai->format('d/m/Y H:i') . '.', // zonasi waktu Indonesia
                    ], 400);
                }
                return back()->withErrors(['tipe_presensi' => 'Presensi masuk belum bisa dilakukan. Waktu peminjaman dimulai pada ' . $peminjaman->waktu_mulai->format('d/m/Y H:i') . '.']);
            }

            if ($now->gt($peminjaman->waktu_selesai)) {
                $msg = 'Waktu peminjaman lab sudah berakhir pada ' . $peminjaman->waktu_selesai->format('d/m/Y H:i') . '.';
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => $msg,
                    ], 400);
                }
                return back()->withErrors(['tipe_presensi' => $msg]);
            }

            if ($now->gt($batasMalam)) {
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Presensi masuk tidak bisa dilakukan setelah jam 21:00.',
                    ], 400);
                }
                return back()->withErrors(['tipe_presensi' => 'Presensi masuk tidak bisa dilakukan setelah jam 21:00.']);
            }

            // Cek apakah sudah ada presensi masuk yang aktif hari ini
            if ($presensiHariIni->status_presensi === 'didalam') {
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Anda sudah melakukan presensi masuk dan sedang berada di dalam lab.',
                    ], 400);
                }
                return back()->withErrors(['tipe_presensi' => 'Anda sudah melakukan presensi masuk hari ini dan sedang berada di dalam lab.']);
            }

            // Cek jika presensi hari ini sudah selesai
            if (in_array($presensiHariIni->status_presensi, ['selesai', 'menunggu_konfirmasi_keluar'])) {
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Anda sudah menyelesaikan presensi untuk hari ini.',
                    ], 400);
                }
                return back()->withErrors(['tipe_presensi' => 'Anda sudah menyelesaikan presensi untuk hari ini.']);
            }

            // Cek jika presensi hari ini masih menunggu konfirmasi masuk
            if ($presensiHariIni->status_presensi === 'menunggu_konfirmasi_masuk') {
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Anda sedang menunggu konfirmasi presensi masuk dari satpam untuk hari ini.',
                    ], 400);
                }
                return back()->withErrors(['tipe_presensi' => 'Anda sedang menunggu konfirmasi presensi masuk dari satpam untuk hari ini.']);
            }

            // Update presensi masuk
            $presensiHariIni->update([
                'satpam_masuk_id' => $satpam->id,
                'status_presensi' => 'menunggu_konfirmasi_masuk',
            ]);

            $satpam->notify(new PresensiNotification($peminjaman, 'masuk', $peminjaman->mahasiswa, $presensiHariIni));

            $message = 'Presensi masuk berhasil diajukan. Menunggu konfirmasi dari satpam.';
        } elseif ($request->tipe_presensi === 'keluar') {
            // Validasi waktu presensi keluar
            if ($now->gt($batasMalamKeluar)) {
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Presensi keluar tidak bisa dilakukan setelah jam 22:00.',
                    ], 400);
                }
                return back()->withErrors(['tipe_presensi' => 'Presensi keluar tidak bisa dilakukan setelah jam 22:00.']);
            }

            // Cek apakah sudah ada presensi keluar yang aktif hari ini
            if ($presensiHariIni->status_presensi === 'menunggu_konfirmasi_keluar') {
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Anda sudah melakukan presensi keluar dan sedang menunggu konfirmasi dari satpam.',
                    ], 400);
                }
                return back()->withErrors(['tipe_presensi' => 'Anda sudah melakukan presensi keluar dan sedang menunggu konfirmasi dari satpam.']);
            }

            // Pastikan sudah ada presensi masuk yang aktif hari ini
            if ($presensiHariIni->status_presensi !== 'didalam') {
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Anda belum melakukan presensi masuk atau sudah keluar dari lab.',
                    ], 400);
                }
                return back()->withErrors(['tipe_presensi' => 'Anda belum melakukan presensi masuk hari ini atau sudah keluar dari lab.']);
            }

            // Update presensi hari ini untuk presensi keluar
            $presensiHariIni->update([
                'satpam_keluar_id' => $satpam->id,
                'status_presensi' => 'menunggu_konfirmasi_keluar',
            ]);

            $satpam->notify(new PresensiNotification($peminjaman, 'keluar', $peminjaman->mahasiswa, $presensiHariIni));

            $message = 'Presensi keluar berhasil diajukan. Menunggu konfirmasi dari satpam.';
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }

    public function cetak($id)
    {
        $peminjaman = PeminjamanLab::with(['lab', 'labManager.plp', 'labManager.kalab', 'mahasiswa'])
            ->where('id', $id)
            ->firstOrFail();

        \Illuminate\Support\Facades\Gate::authorize('downloadPdf', $peminjaman);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pages.peminjaman.cetak', compact('peminjaman'))
            ->setOption('isRemoteEnabled', false);

        $nama_file = \App\Support\ExcelSecurity::safeFileName(
            'Peminjaman_Lab_' . ($peminjaman->lab?->nama_lab ?? 'Lab') . '_' . date('YmdHis'),
            'pdf'
        );
        return $pdf->stream($nama_file);
    }

    private function isAdminRole($user): bool
    {
        return (bool) ($user && (strtolower((string) ($user->role?->slug ?? '')) === 'admin' || (int) $user->role_id === 1));
    }

    public function indexSatpam(Request $request)
    {
        $title = 'Konfirmasi Presensi Lab';
        $user = Auth::user();
        $isAdmin = $this->isAdminRole($user);
        $nowWib = now('Asia/Jakarta');
        $todayStr = $nowWib->toDateString();

        $baseQueueQuery = PresensiLab::query()
            ->whereIn('status_presensi', ['menunggu_konfirmasi_masuk', 'menunggu_konfirmasi_keluar', 'didalam']);

        $menungguMasukCount = (clone $baseQueueQuery)->where('status_presensi', 'menunggu_konfirmasi_masuk')->count();
        $menungguKeluarCount = (clone $baseQueueQuery)->where('status_presensi', 'menunggu_konfirmasi_keluar')->count();
        $didalamCount = (clone $baseQueueQuery)->where('status_presensi', 'didalam')->count();

        if ($isAdmin) {
            $tugasSayaCount = $menungguMasukCount + $menungguKeluarCount;
        } else {
            $userId = (int) ($user?->id ?? 0);
            $tugasSayaCount = (clone $baseQueueQuery)
                ->where(function ($q) use ($userId) {
                    $q->where(function ($sub) use ($userId) {
                        $sub->where('status_presensi', 'menunggu_konfirmasi_masuk')
                            ->where('satpam_masuk_id', $userId);
                    })->orWhere(function ($sub) use ($userId) {
                        $sub->where('status_presensi', 'menunggu_konfirmasi_keluar')
                            ->where('satpam_keluar_id', $userId);
                    });
                })
                ->count();
        }

        $stats = [
            'tugas_saya' => $tugasSayaCount,
            'menunggu_masuk' => $menungguMasukCount,
            'menunggu_keluar' => $menungguKeluarCount,
            'didalam' => $didalamCount,
            'semua' => $menungguMasukCount + $menungguKeluarCount + $didalamCount,
        ];

        if ($request->ajax() || $request->wantsJson()) {
            $queue = (string) $request->query('queue', '');
            $labId = $request->query('lab_id');
            $query = clone $baseQueueQuery;

            if ($queue === 'tugas_saya') {
                if ($isAdmin) {
                    $query->whereIn('status_presensi', ['menunggu_konfirmasi_masuk', 'menunggu_konfirmasi_keluar']);
                } else {
                    $userId = (int) ($user?->id ?? 0);
                    $query->where(function ($q) use ($userId) {
                        $q->where(function ($sub) use ($userId) {
                            $sub->where('status_presensi', 'menunggu_konfirmasi_masuk')
                                ->where('satpam_masuk_id', $userId);
                        })->orWhere(function ($sub) use ($userId) {
                            $sub->where('status_presensi', 'menunggu_konfirmasi_keluar')
                                ->where('satpam_keluar_id', $userId);
                        });
                    });
                }
            } elseif ($queue === 'menunggu') {
                $query->whereIn('status_presensi', ['menunggu_konfirmasi_masuk', 'menunggu_konfirmasi_keluar']);
            } elseif ($queue === 'menunggu_masuk') {
                $query->where('status_presensi', 'menunggu_konfirmasi_masuk');
            } elseif ($queue === 'menunggu_keluar') {
                $query->where('status_presensi', 'menunggu_konfirmasi_keluar');
            } elseif ($queue === 'didalam') {
                $query->where('status_presensi', 'didalam');
            }

            if (!empty($labId)) {
                $targetLabId = (int) $labId;
                $query->whereHas('peminjamanLab', function ($q) use ($targetLabId) {
                    $q->where('lab_id', $targetLabId);
                });
            }

            $items = $query
                ->with(['peminjamanLab.lab', 'peminjamanLab.labManager', 'mahasiswa', 'satpamMasuk', 'satpamKeluar'])
                ->orderByRaw("CASE WHEN status_presensi = 'didalam' THEN 1 ELSE 0 END ASC")
                ->orderByDesc('updated_at')
                ->orderByDesc('id')
                ->get();

            $data = $items->map(function (PresensiLab $presensi) use ($user, $isAdmin, $nowWib, $todayStr) {
                $peminjaman = $presensi->peminjamanLab;
                $lab = $peminjaman?->lab;
                $mahasiswa = $presensi->mahasiswa;

                $waktuMulai = $peminjaman?->waktu_mulai?->copy()->setTimezone('Asia/Jakarta');
                $waktuSelesai = $peminjaman?->waktu_selesai?->copy()->setTimezone('Asia/Jakarta');
                $jamMasuk = $presensi->jam_masuk?->copy()->setTimezone('Asia/Jakarta');
                $waktuRequest = $presensi->updated_at?->copy()->setTimezone('Asia/Jakarta');
                $tglPresensi = $presensi->tanggal_presensi?->copy();

                $jadwalRange = '-';
                if ($waktuMulai && $waktuSelesai) {
                    $jadwalRange = $waktuMulai->isSameDay($waktuSelesai)
                        ? $waktuMulai->format('H:i') . ' - ' . $waktuSelesai->format('H:i') . ' WIB'
                        : $waktuMulai->format('d/m H:i') . ' - ' . $waktuSelesai->format('d/m H:i');
                }

                $isOverdue = false;
                $overdueLabel = null;
                if ($tglPresensi && $tglPresensi->format('Y-m-d') < $todayStr) {
                    $isOverdue = true;
                    $overdueLabel = 'Hari Sebelumnya (' . $tglPresensi->locale('id')->translatedFormat('d M') . ')';
                } elseif ($waktuSelesai && $nowWib->gt($waktuSelesai)) {
                    $isOverdue = true;
                    $overdueLabel = 'Melewati Jam Jadwal';
                }

                $jenisKey = match ($presensi->status_presensi) {
                    'menunggu_konfirmasi_masuk' => 'masuk',
                    'menunggu_konfirmasi_keluar' => 'keluar',
                    default => 'didalam',
                };

                $satpamMasukName = $presensi->satpamMasuk?->full_name ?? $presensi->satpamMasuk?->nama_asli;
                $satpamKeluarName = $presensi->satpamKeluar?->full_name ?? $presensi->satpamKeluar?->nama_asli;
                $satpamName = $presensi->status_presensi === 'menunggu_konfirmasi_keluar'
                    ? ($satpamKeluarName ?: '-')
                    : ($satpamMasukName ?: '-');

                $isMyTask = false;
                if ($user && !$isAdmin) {
                    if ($presensi->status_presensi === 'menunggu_konfirmasi_masuk') {
                        $isMyTask = (int) $presensi->satpam_masuk_id === (int) $user->id;
                    } elseif ($presensi->status_presensi === 'menunggu_konfirmasi_keluar') {
                        $isMyTask = (int) $presensi->satpam_keluar_id === (int) $user->id;
                    }
                }

                $isPending = in_array($presensi->status_presensi, ['menunggu_konfirmasi_masuk', 'menunggu_konfirmasi_keluar'], true);
                $canCetakPdf = $peminjaman && $user
                    ? Gate::forUser($user)->allows('downloadPdf', $peminjaman)
                    : false;

                return [
                    'id' => $presensi->id,
                    'peminjaman_lab_id' => $peminjaman?->id,
                    'mahasiswa_name' => $mahasiswa?->full_name ?? $mahasiswa?->nama_asli ?? '-',
                    'mahasiswa_nrp' => $mahasiswa?->nrp ?? null,
                    'mahasiswa_email' => $mahasiswa?->email ?? '-',
                    'lab_name' => $lab?->nama_lab ?? '-',
                    'lab_code' => $lab?->kode_lab ?? '-',
                    'tujuan' => $peminjaman?->tujuan ?? '-',
                    'tanggal_presensi' => $tglPresensi ? $tglPresensi->locale('id')->translatedFormat('d M Y') : '-',
                    'jadwal_range' => $jadwalRange,
                    'jam_masuk' => $jamMasuk ? $jamMasuk->format('H:i') . ' WIB' : null,
                    'waktu_request' => $waktuRequest ? $waktuRequest->format('d/m/Y H:i') . ' WIB' : '-',
                    'waktu_sort' => ($presensi->status_presensi === 'didalam' ? '0_' : '1_') . ($waktuRequest?->format('Y-m-d H:i:s') ?? ''),
                    'is_overdue' => $isOverdue,
                    'overdue_label' => $overdueLabel,
                    'status_presensi' => $presensi->status_presensi,
                    'jenis_key' => $jenisKey,
                    'satpam_name' => $satpamName,
                    'is_my_task' => $isMyTask,
                    'can_cetak_pdf' => $canCetakPdf,
                    'pdf_url' => $canCetakPdf ? route('satpam.cetak', $peminjaman->id) : null,
                    'can_approve_reject' => $isPending && ($isAdmin || $isMyTask),
                    'can_claim' => $isPending && !$isAdmin && !$isMyTask,
                    'can_mark_exited' => $presensi->status_presensi === 'didalam',
                ];
            })->values();

            return response()->json([
                'data' => $data,
                'stats' => $stats,
                'updated_at' => $nowWib->format('H:i:s') . ' WIB',
            ]);
        }

        // Tetap kirim $presensiMenunggu dan $labList untuk render awal / backward compatibility
        $presensiMenunggu = (clone $baseQueueQuery)
            ->with(['peminjamanLab.lab', 'mahasiswa', 'satpamMasuk', 'satpamKeluar'])
            ->orderByRaw("CASE WHEN status_presensi = 'didalam' THEN 1 ELSE 0 END ASC")
            ->orderByDesc('updated_at')
            ->get();

        $labList = Lab::orderBy('nama_lab')->get();

        return view('pages.presensi_satpam.index', compact(
            'title',
            'presensiMenunggu',
            'stats',
            'labList',
            'isAdmin'
        ));
    }

    public function confirmPresence(Request $request, $id)
    {
        $request->validate([
            'action' => 'required|in:approve,reject,mark_exited',
        ]);

        $user = Auth::user();
        $isAdmin = $this->isAdminRole($user);
        $wantsJson = $request->ajax() || $request->wantsJson();
        $presensi = PresensiLab::findOrFail($id);
        $message = '';

        if ($request->action === 'mark_exited') {
            if ($presensi->status_presensi !== 'didalam') {
                $err = 'Presensi ini tidak sedang berstatus di dalam lab.';
                return $wantsJson
                    ? response()->json(['success' => false, 'message' => $err], 400)
                    : back()->withErrors(['action' => $err]);
            }

            $exitGuardId = !$isAdmin
                ? $user->id
                : ($presensi->satpam_keluar_id ?? $presensi->satpam_masuk_id);

            $presensi->update([
                'satpam_keluar_id' => $exitGuardId,
                'jam_keluar' => now('Asia/Jakarta'),
                'status_presensi' => 'selesai',
            ]);
            $message = 'Presensi keluar berhasil dicatat oleh satpam.';
        } else {
            if (!in_array($presensi->status_presensi, ['menunggu_konfirmasi_masuk', 'menunggu_konfirmasi_keluar'], true)) {
                $err = 'Presensi ini sudah dikonfirmasi atau tidak valid.';
                return $wantsJson
                    ? response()->json(['success' => false, 'message' => $err], 400)
                    : back()->withErrors(['action' => $err]);
            }

            $assignedGuardId = $presensi->status_presensi === 'menunggu_konfirmasi_masuk'
                ? $presensi->satpam_masuk_id
                : $presensi->satpam_keluar_id;

            if (!$isAdmin && $assignedGuardId !== null && (int) $assignedGuardId !== (int) $user->id) {
                $err = 'Presensi ini ditugaskan ke petugas satpam lain. Silakan klaim tugas terlebih dahulu.';
                return $wantsJson
                    ? response()->json(['success' => false, 'message' => $err], 403)
                    : back()->withErrors(['action' => $err]);
            }

            if ($request->action === 'approve') {
                if ($presensi->status_presensi === 'menunggu_konfirmasi_masuk') {
                    $presensi->update([
                        'satpam_masuk_id' => !$isAdmin ? $user->id : $presensi->satpam_masuk_id,
                        'jam_masuk' => now('Asia/Jakarta'),
                        'status_presensi' => 'didalam',
                    ]);
                    $message = 'Presensi masuk berhasil dikonfirmasi.';
                } elseif ($presensi->status_presensi === 'menunggu_konfirmasi_keluar') {
                    $presensi->update([
                        'satpam_keluar_id' => !$isAdmin ? $user->id : ($presensi->satpam_keluar_id ?? $presensi->satpam_masuk_id),
                        'jam_keluar' => now('Asia/Jakarta'),
                        'status_presensi' => 'selesai',
                    ]);
                    $message = 'Presensi keluar berhasil dikonfirmasi.';
                }
            } elseif ($request->action === 'reject') {
                if ($presensi->status_presensi === 'menunggu_konfirmasi_masuk') {
                    $presensi->update([
                        'satpam_masuk_id' => null,
                        'jam_masuk' => null,
                        'status_presensi' => 'belum_hadir',
                    ]);
                    $message = 'Presensi masuk ditolak.';
                } elseif ($presensi->status_presensi === 'menunggu_konfirmasi_keluar') {
                    $presensi->update([
                        'satpam_keluar_id' => null,
                        'status_presensi' => 'didalam',
                    ]);
                    $message = 'Presensi keluar ditolak.';
                }
            }
        }

        if ($wantsJson) {
            return response()->json([
                'success' => true,
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }

    public function assignSatpam(Request $request, $id)
    {
        $user = Auth::user();
        $wantsJson = $request->ajax() || $request->wantsJson();

        if ($this->isAdminRole($user)) {
            $err = 'Administrator dapat langsung mengonfirmasi presensi tanpa perlu klaim petugas satpam.';
            return $wantsJson
                ? response()->json(['success' => false, 'message' => $err], 422)
                : back()->withErrors(['presensi' => $err]);
        }

        $presensi = PresensiLab::findOrFail($id);

        if (!in_array($presensi->status_presensi, ['menunggu_konfirmasi_masuk', 'menunggu_konfirmasi_keluar'], true)) {
            $err = 'Presensi ini tidak berada dalam status menunggu konfirmasi.';
            return $wantsJson
                ? response()->json(['success' => false, 'message' => $err], 400)
                : back()->withErrors(['presensi' => $err]);
        }

        if ($presensi->status_presensi === 'menunggu_konfirmasi_masuk') {
            $presensi->update(['satpam_masuk_id' => $user->id]);
            $message = 'Satpam bertugas berhasil diperbarui untuk presensi masuk.';
        } else {
            $presensi->update(['satpam_keluar_id' => $user->id]);
            $message = 'Satpam bertugas berhasil diperbarui untuk presensi keluar.';
        }

        if ($wantsJson) {
            return response()->json([
                'success' => true,
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }

    public function riwayat(Request $request)
    {
        $title = 'Riwayat Presensi Lab';

        $query = PresensiLab::with(['peminjamanLab.lab', 'satpamMasuk', 'satpamKeluar'])
            ->where('mahasiswa_id', Auth::id())
            ->orderBy('tanggal_presensi', 'desc')
            ->orderBy('created_at', 'desc');

        // Filter berdasarkan status
        if ($request->filled('status') && $request->status !== 'semua') {
            if ($request->status === 'menunggu_konfirmasi') {
                $query->whereIn('status_presensi', ['menunggu_konfirmasi_masuk', 'menunggu_konfirmasi_keluar']);
            } else {
                $query->where('status_presensi', $request->status);
            }
        }

        // Filter berdasarkan tanggal mulai
        if ($request->filled('tanggal_mulai')) {
            $query->where('tanggal_presensi', '>=', $request->tanggal_mulai);
        }

        // Filter berdasarkan tanggal selesai
        if ($request->filled('tanggal_selesai')) {
            $query->where('tanggal_presensi', '<=', $request->tanggal_selesai);
        }

        // Filter berdasarkan lab
        if ($request->filled('lab')) {
            $query->whereHas('peminjamanLab.lab', function ($q) use ($request) {
                $q->where('id', $request->lab);
            });
        }

        $riwayatPresensi = $query->paginate(15)->withQueryString();

        // Ambil daftar lab yang pernah dipinjam oleh mahasiswa ini untuk dropdown filter
        $labList = \App\Models\Lab::whereHas('peminjamanLabs', function ($q) {
            $q->where('mahasiswa_id', Auth::id());
        })->orderBy('nama_lab')->get();

        // Statistik presensi
        $totalPresensi = PresensiLab::where('mahasiswa_id', Auth::id())->count();
        $totalSelesai = PresensiLab::where('mahasiswa_id', Auth::id())->where('status_presensi', 'selesai')->count();
        $totalDidalam = PresensiLab::where('mahasiswa_id', Auth::id())->where('status_presensi', 'didalam')->count();
        $totalTidakHadir = PresensiLab::where('mahasiswa_id', Auth::id())->where('status_presensi', 'tidak_hadir')->count();

        return view('pages.presensi_lab.riwayat', compact(
            'title',
            'riwayatPresensi',
            'labList',
            'totalPresensi',
            'totalSelesai',
            'totalDidalam',
            'totalTidakHadir'
        ));
    }

    public function indexMonitoring(Request $request)
    {
        $user = Auth::user();
        $roleSlug = strtolower((string) ($user?->role?->slug ?? ''));

        if ($user && $roleSlug === 'dosen' && !$user->isKalab()) {
            abort(403, 'Halaman ini khusus untuk Kepala Laboratorium, PLP, Satpam, atau Admin.');
        }

        $title = 'Monitoring Presensi Lab';

        // Batasi data sesuai laboratorium yang dikelola untuk PLP dan Kalab; Admin & Satpam melihat seluruh lab.
        $allowedLabIds = null;
        if ($user) {
            if ($roleSlug === 'plp' || (int) $user->jabatan_id === 4) {
                $allowedLabIds = LabManager::where('plp_id', $user->id)
                    ->pluck('lab_id')
                    ->map(fn ($id) => (int) $id)
                    ->toArray();
            } elseif ($roleSlug === 'dosen') {
                $allowedLabIds = LabManager::where('kalab_id', $user->id)
                    ->pluck('lab_id')
                    ->map(fn ($id) => (int) $id)
                    ->toArray();
            }
        }

        $isScopedRole = $allowedLabIds !== null;

        $baseScopedQuery = PresensiLab::query();
        if ($allowedLabIds !== null) {
            $baseScopedQuery->whereHas('peminjamanLab', function ($q) use ($allowedLabIds) {
                if (empty($allowedLabIds)) {
                    $q->whereRaw('1 = 0');
                } else {
                    $q->whereIn('lab_id', $allowedLabIds);
                }
            });
        }

        $nowWib = now('Asia/Jakarta');
        $todayStr = $nowWib->toDateString();

        $stats = [
            'didalam' => (clone $baseScopedQuery)->where('status_presensi', 'didalam')->count(),
            'menunggu' => (clone $baseScopedQuery)->whereIn('status_presensi', [
                'menunggu_konfirmasi_masuk',
                'menunggu_konfirmasi_keluar',
            ])->count(),
            'selesai_hari_ini' => (clone $baseScopedQuery)
                ->where('status_presensi', 'selesai')
                ->whereDate('tanggal_presensi', $todayStr)
                ->count(),
            'belum_hadir_hari_ini' => (clone $baseScopedQuery)
                ->where('status_presensi', 'belum_hadir')
                ->whereDate('tanggal_presensi', $todayStr)
                ->count(),
        ];

        if ($request->ajax() || $request->wantsJson()) {
            $status = (string) $request->query('status', '');
            $labId = $request->query('lab_id');
            $tanggalMulai = $request->query('tanggal_mulai');
            $tanggalSelesai = $request->query('tanggal_selesai');

            $query = (clone $baseScopedQuery)
                ->with(['peminjamanLab.lab', 'peminjamanLab.labManager', 'mahasiswa', 'satpamMasuk', 'satpamKeluar']);

            if ($status === 'menunggu_konfirmasi') {
                $query->whereIn('status_presensi', ['menunggu_konfirmasi_masuk', 'menunggu_konfirmasi_keluar']);
            } elseif (in_array($status, [
                'didalam',
                'menunggu_konfirmasi_masuk',
                'menunggu_konfirmasi_keluar',
                'selesai',
                'belum_hadir',
                'tidak_hadir',
            ], true)) {
                $query->where('status_presensi', $status);
            }

            if (!empty($labId)) {
                $targetLabId = (int) $labId;
                $query->whereHas('peminjamanLab', function ($q) use ($targetLabId) {
                    $q->where('lab_id', $targetLabId);
                });
            }

            if (!empty($tanggalMulai)) {
                $query->whereDate('tanggal_presensi', '>=', $tanggalMulai);
            }

            if (!empty($tanggalSelesai)) {
                $query->whereDate('tanggal_presensi', '<=', $tanggalSelesai);
            }

            $presensiAll = $query
                ->orderByDesc('tanggal_presensi')
                ->orderByDesc('updated_at')
                ->orderByDesc('id')
                ->limit(500)
                ->get();

            $data = $presensiAll->map(function (PresensiLab $presensi) use ($user) {
                $peminjaman = $presensi->peminjamanLab;
                $lab = $peminjaman?->lab;
                $mahasiswa = $presensi->mahasiswa;

                $waktuMulai = $peminjaman?->waktu_mulai?->copy()->setTimezone('Asia/Jakarta');
                $waktuSelesai = $peminjaman?->waktu_selesai?->copy()->setTimezone('Asia/Jakarta');
                $jamMasuk = $presensi->jam_masuk?->copy()->setTimezone('Asia/Jakarta');
                $jamKeluar = $presensi->jam_keluar?->copy()->setTimezone('Asia/Jakarta');
                $tglPresensi = $presensi->tanggal_presensi?->copy();

                $jadwalRange = '-';
                if ($waktuMulai && $waktuSelesai) {
                    $jadwalRange = $waktuMulai->isSameDay($waktuSelesai)
                        ? $waktuMulai->format('H:i') . ' - ' . $waktuSelesai->format('H:i') . ' WIB'
                        : $waktuMulai->format('d/m H:i') . ' - ' . $waktuSelesai->format('d/m H:i');
                }

                $durasi = null;
                if ($jamMasuk && $jamKeluar) {
                    $diffMinutes = $jamMasuk->diffInMinutes($jamKeluar);
                    $hours = intdiv($diffMinutes, 60);
                    $minutes = $diffMinutes % 60;
                    $durasi = ($hours > 0 ? $hours . ' jam ' : '') . $minutes . ' menit';
                }

                $canDownloadPdf = $peminjaman && $user
                    ? Gate::forUser($user)->allows('downloadPdf', $peminjaman)
                    : false;

                $sortTimestamp = $tglPresensi
                    ? $tglPresensi->format('Y-m-d') . ' ' . ($jamMasuk?->format('H:i:s') ?? ($waktuMulai?->format('H:i:s') ?? '00:00:00'))
                    : ($presensi->updated_at?->copy()->setTimezone('Asia/Jakarta')->format('Y-m-d H:i:s') ?? '');

                return [
                    'id' => $presensi->id,
                    'peminjaman_lab_id' => $peminjaman?->id,
                    'can_download_pdf' => $canDownloadPdf,
                    'pdf_url' => $canDownloadPdf ? route('presensi.monitoring.cetak', $peminjaman->id) : null,
                    'mahasiswa_name' => $mahasiswa->nama_asli ?? $mahasiswa->full_name ?? '-',
                    'mahasiswa_nrp' => $mahasiswa->nrp ?? null,
                    'mahasiswa_email' => $mahasiswa->email ?? '-',
                    'lab_name' => $lab->nama_lab ?? '-',
                    'lab_code' => $lab->kode_lab ?? '-',
                    'tujuan' => $peminjaman->tujuan ?? '-',
                    'tanggal_presensi' => $tglPresensi ? $tglPresensi->locale('id')->translatedFormat('d M Y') : '-',
                    'hari_presensi' => $tglPresensi ? $tglPresensi->locale('id')->dayName : '-',
                    'tanggal_sort' => $sortTimestamp,
                    'jadwal_range' => $jadwalRange,
                    'jam_masuk' => $jamMasuk ? $jamMasuk->format('H:i') . ' WIB' : null,
                    'satpam_masuk' => $presensi->satpamMasuk?->nama_asli ?? $presensi->satpamMasuk?->full_name ?? null,
                    'jam_keluar' => $jamKeluar ? $jamKeluar->format('H:i') . ' WIB' : null,
                    'satpam_keluar' => $presensi->satpamKeluar?->nama_asli ?? $presensi->satpamKeluar?->full_name ?? null,
                    'durasi' => $durasi,
                    'status_presensi' => $presensi->status_presensi,
                ];
            });

            return response()->json([
                'data' => $data,
                'stats' => $stats,
                'updated_at' => now('Asia/Jakarta')->format('H:i:s') . ' WIB',
            ]);
        }

        $labList = $allowedLabIds !== null
            ? (empty($allowedLabIds) ? collect() : Lab::whereIn('id', $allowedLabIds)->orderBy('nama_lab')->get())
            : Lab::orderBy('nama_lab')->get();

        return view('pages.presensi_monitoring.index', compact(
            'title',
            'stats',
            'labList',
            'isScopedRole',
            'todayStr'
        ));
    }
}
