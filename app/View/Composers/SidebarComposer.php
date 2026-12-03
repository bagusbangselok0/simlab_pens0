<?php

namespace App\View\Composers;

use App\Models\LabManager;
use App\Models\LogbookPertemuan;
use App\Models\PeminjamanAlat;
use App\Models\PeminjamanLab;
use App\Models\PresensiLab;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SidebarComposer
{
    /**
     * Bind role-specific pending counter badges to the sidebar view.
     */
    public function compose(View $view): void
    {
        $badges = [
            'approval_lab' => 0,
            'approval_alat' => 0,
            'approval_logbook' => 0,
            'konfirmasi_presensi' => 0,
            'verifikasi_ttd' => 0,
        ];

        $user = Auth::user();
        if (!$user) {
            $view->with('sidebarBadges', $badges);
            return;
        }

        try {
            $roleSlug = strtolower((string) ($user->role?->slug ?? ''));
            $roleId = (int) ($user->role_id ?? 0);
            $isAdmin = $roleSlug !== '' ? $roleSlug === 'admin' : $roleId === 1;
            $isDosen = $roleSlug !== '' ? $roleSlug === 'dosen' : $roleId === 2;
            $isPlp = $roleSlug !== '' ? $roleSlug === 'plp' : $roleId === 3;
            $isSatpam = $roleSlug !== '' ? $roleSlug === 'satpam' : $roleId === 4;
            $isKalab = $user->isKalab();

            if ($isAdmin) {
                $badges['approval_lab'] = PeminjamanLab::whereIn('status', ['pending_plp', 'pending_kalab'])->count();
                $badges['approval_alat'] = PeminjamanAlat::where('status', 'pending_plp')->count();
                $badges['approval_logbook'] = LogbookPertemuan::where('status', LogbookPertemuan::STATUS_PENDING_DOSEN)->count();
                $badges['konfirmasi_presensi'] = PresensiLab::whereIn('status_presensi', [
                    'menunggu_konfirmasi_masuk',
                    'menunggu_konfirmasi_keluar',
                ])->count();
                $badges['verifikasi_ttd'] = User::where('signature_status', 'pending')->count();
            } else {
                if ($isPlp) {
                    $badges['approval_lab'] = PeminjamanLab::whereHas('labManager', function ($query) use ($user) {
                        $query->where('plp_id', $user->id);
                    })->where('status', 'pending_plp')->count();

                    $managedLabIdsPlp = LabManager::where('plp_id', $user->id)->pluck('lab_id')->toArray();
                    $badges['approval_alat'] = PeminjamanAlat::where(function ($q) use ($user, $managedLabIdsPlp) {
                        $q->where('plp_id', $user->id)
                            ->orWhereIn('lab_id', $managedLabIdsPlp)
                            ->orWhereHas('details.inventarisRuangan', function ($sub) use ($managedLabIdsPlp) {
                                $sub->whereIn('lab_id', $managedLabIdsPlp);
                            })
                            ->orWhereNull('plp_id');
                    })->where('status', 'pending_plp')->count();
                } elseif ($isKalab) {
                    $kalabLabIds = LabManager::where('kalab_id', $user->id)->pluck('lab_id');
                    $badges['approval_lab'] = PeminjamanLab::whereIn('lab_id', $kalabLabIds)
                        ->where('status', 'pending_kalab')
                        ->count();
                }

                if ($isDosen) {
                    $badges['approval_logbook'] = LogbookPertemuan::whereHas('logbook', function ($q) use ($user) {
                        $q->where('dosen_id', $user->id);
                    })->where('status', LogbookPertemuan::STATUS_PENDING_DOSEN)->count();
                }

                if ($isSatpam) {
                    $badges['konfirmasi_presensi'] = PresensiLab::whereIn('status_presensi', [
                        'menunggu_konfirmasi_masuk',
                        'menunggu_konfirmasi_keluar',
                    ])->count();
                }
            }
        } catch (\Throwable) {
            // Biarkan badge bernilai 0 jika tabel belum siap pada konteks pengujian parsial.
        }

        $view->with('sidebarBadges', $badges);
    }
}
