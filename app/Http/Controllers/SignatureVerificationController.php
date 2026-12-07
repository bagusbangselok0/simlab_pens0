<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use App\Services\SignatureStorageService;
use App\Support\SecurityAudit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;

class SignatureVerificationController extends Controller
{
    /**
     * Display a listing of user signatures for admin review.
     */
    public function index(Request $request, SignatureStorageService $storage)
    {
        $title = 'Verifikasi Tanda Tangan Digital';
        $stats = $this->buildStats();

        if ($request->ajax()) {
            $query = User::with(['role', 'jabatan', 'verifier'])
                ->where(function ($q) {
                    $q->whereNotNull('signature_path')
                        ->orWhereIn('signature_status', ['pending', 'approved', 'rejected']);
                });

            if ($request->filled('status') && $request->input('status') !== 'all') {
                $query->where('signature_status', $request->input('status'));
            }

            if ($request->filled('role_id')) {
                $query->where('role_id', (int) $request->input('role_id'));
            }

            if (!$request->filled('order')) {
                $query->orderByRaw("CASE WHEN signature_status = 'pending' THEN 1 WHEN signature_status = 'rejected' THEN 2 ELSE 3 END")
                    ->orderByDesc('updated_at');
            }

            return DataTables::of($query)
                ->filter(function ($builder) use ($request) {
                    $keyword = trim((string) data_get($request->input('search'), 'value', ''));
                    if ($keyword === '') {
                        return;
                    }

                    $like = '%' . $keyword . '%';
                    $builder->where(function ($sub) use ($like) {
                        $sub->where('nama_asli', 'like', $like)
                            ->orWhere('email', 'like', $like)
                            ->orWhere('nip', 'like', $like)
                            ->orWhere('nrp', 'like', $like)
                            ->orWhere('gelar_depan', 'like', $like)
                            ->orWhere('gelar_belakang', 'like', $like)
                            ->orWhereHas('role', fn ($rq) => $rq->where('nama_role', 'like', $like));
                    });
                })
                ->addColumn('user_info', function (User $row) {
                    $displayName = $this->formatFormalName($row);
                    $identifier = $row->nrp
                        ? 'NRP: ' . e($row->nrp)
                        : ($row->nip ? 'NIP: ' . e($row->nip) : e($row->email));

                    $roleSlug = strtolower((string) ($row->role?->slug ?? ''));
                    $roleBadgeClass = match ($roleSlug) {
                        'admin' => 'is-danger',
                        'dosen' => 'is-primary',
                        'plp' => 'is-info',
                        'satpam' => 'is-warning',
                        'mahasiswa' => 'is-success',
                        default => 'is-secondary',
                    };

                    $roleBadge = $row->role
                        ? '<span class="loan-badge ' . $roleBadgeClass . ' mt-1" style="font-size: 0.7rem;">' . e($row->role->nama_role) . '</span>'
                        : '';

                    $avatarHtml = $this->renderInitialsAvatar($row);

                    return '<div class="d-flex align-items-center gap-2 min-w-0 w-100">' .
                        $avatarHtml .
                        '<div class="min-w-0 flex-grow-1">' .
                            '<div class="fw-bold text-wrap lh-sm">' . e($displayName) . '</div>' .
                            '<small class="text-muted d-block text-break mt-1">' . $identifier . '</small>' .
                            $roleBadge .
                        '</div>' .
                    '</div>';
                })
                ->addColumn('signature_preview', function (User $row) use ($storage) {
                    $hasFile = !empty($row->signature_path) && $storage->userSignatureExists($row->signature_path);
                    if (!$hasFile) {
                        return '<div class="sig-cell-val">' .
                            '<span class="loan-badge is-secondary"><i class="bi bi-image-alt"></i>Tidak ada file</span>' .
                        '</div>';
                    }

                    $url = e($row->signature_url);
                    $displayName = e($this->formatFormalName($row));
                    $roleLabel = e($row->role?->nama_role ?? '-');
                    $canApprove = in_array($row->signature_status, ['pending', 'rejected'], true) ? '1' : '0';
                    $canReject = in_array($row->signature_status, ['pending', 'approved'], true) ? '1' : '0';

                    return '<div class="sig-cell-val">' .
                        '<button type="button" class="sig-thumb-btn" ' .
                            'data-id="' . (int) $row->id . '" ' .
                            'data-url="' . $url . '" ' .
                            'data-name="' . $displayName . '" ' .
                            'data-role="' . $roleLabel . '" ' .
                            'data-status="' . e($row->signature_status ?? 'none') . '" ' .
                            'data-can-approve="' . $canApprove . '" ' .
                            'data-can-reject="' . $canReject . '" ' .
                            'title="Klik untuk memperbesar tanda tangan">' .
                            '<img src="' . $url . '" alt="TTD ' . $displayName . '" class="sig-thumb-img">' .
                            '<span class="sig-thumb-zoom"><i class="bi bi-zoom-in"></i></span>' .
                        '</button>' .
                    '</div>';
                })
                ->addColumn('status_badge', function (User $row) {
                    $status = $row->signature_status ?? 'none';

                    $badge = match ($status) {
                        'pending' => '<span class="loan-badge is-warning"><i class="bi bi-hourglass-split"></i>Menunggu Review</span>',
                        'approved' => '<span class="loan-badge is-success"><i class="bi bi-patch-check-fill"></i>Disetujui</span>',
                        'rejected' => '<span class="loan-badge is-danger"><i class="bi bi-x-circle-fill"></i>Ditolak</span>',
                        default => '<span class="loan-badge is-secondary"><i class="bi bi-dash-circle"></i>Belum Upload</span>',
                    };

                    $metaHtml = '';
                    if ($status === 'rejected' && !empty($row->signature_rejection_note)) {
                        $metaHtml = '<div class="text-danger small mt-1 sig-meta-note"><strong>Alasan:</strong> ' . e($row->signature_rejection_note) . '</div>';
                    } elseif ($status === 'approved' && $row->signature_verified_at) {
                        $verifiedWib = $row->signature_verified_at->copy()->setTimezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB';
                        $verifierName = $row->verifier?->nama_asli ? ' oleh ' . e($row->verifier->nama_asli) : '';
                        $metaHtml = '<small class="text-muted d-block mt-1">Disetujui ' . e($verifiedWib) . $verifierName . '</small>';
                    } elseif ($status === 'pending' && $row->updated_at) {
                        $uploadedWib = $row->updated_at->copy()->setTimezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB';
                        $metaHtml = '<small class="text-muted d-block mt-1">Diunggah: ' . e($uploadedWib) . '</small>';
                    }

                    return '<div class="sig-cell-val">' . $badge . $metaHtml . '</div>';
                })
                ->addColumn('action', function (User $row) use ($storage) {
                    $rowId = (int) $row->id;
                    $safeName = e($row->nama_asli ?: $row->email);
                    $hasFile = !empty($row->signature_path) && $storage->userSignatureExists($row->signature_path);
                    $buttons = [];

                    if ($hasFile && in_array($row->signature_status, ['pending', 'rejected'], true)) {
                        $buttons[] = '<button type="button" class="btn btn-sm btn-success loan-action-btn btn-approve-sign" data-id="' . $rowId . '" data-name="' . $safeName . '" title="Setujui TTD"><i class="bi bi-check-circle-fill"></i><span>Setujui</span></button>';
                    }

                    if (in_array($row->signature_status, ['pending', 'approved'], true)) {
                        $buttons[] = '<button type="button" class="btn btn-sm btn-outline-danger loan-action-btn btn-reject-sign" data-id="' . $rowId . '" data-name="' . $safeName . '" title="Tolak TTD"><i class="bi bi-x-circle"></i><span>Tolak</span></button>';
                    }

                    if ($hasFile && $row->signature_status === 'approved') {
                        $url = e($row->signature_url);
                        $displayName = e($this->formatFormalName($row));
                        $roleLabel = e($row->role?->nama_role ?? '-');

                        $buttons[] = '<button type="button" class="btn btn-sm btn-outline-primary loan-action-btn sig-thumb-btn-trigger" ' .
                            'data-id="' . $rowId . '" ' .
                            'data-url="' . $url . '" ' .
                            'data-name="' . $displayName . '" ' .
                            'data-role="' . $roleLabel . '" ' .
                            'data-status="approved" ' .
                            'data-can-approve="0" ' .
                            'data-can-reject="1" ' .
                            'title="Perbesar TTD"><i class="bi bi-zoom-in"></i><span>Lihat</span></button>';
                    }

                    if (empty($buttons)) {
                        return '<span class="text-muted">-</span>';
                    }

                    return '<div class="loan-action-group">' . implode('', $buttons) . '</div>';
                })
                ->rawColumns(['user_info', 'signature_preview', 'status_badge', 'action'])
                ->with(['stats' => $stats])
                ->make(true);
        }

        $roles = Role::orderBy('id')->get();

        return view('pages.admin.signature_verification.index', compact('title', 'stats', 'roles'));
    }

    /**
     * Approve user signature.
     */
    public function approve($id, SignatureStorageService $storage)
    {
        $user = User::findOrFail($id);

        if (!$user->signature_path || !$storage->userSignatureExists($user->signature_path)) {
            return response()->json([
                'success' => false,
                'message' => 'File tanda tangan fisik tidak ditemukan atau belum diupload.',
            ], 422);
        }

        $user->update([
            'signature_status' => 'approved',
            'signature_rejection_note' => null,
            'signature_verified_at' => now('Asia/Jakarta'),
            'signature_verified_by' => Auth::id(),
        ]);

        SecurityAudit::log('admin_signature_approved', [
            'target_user_id' => $user->id,
            'target_email' => $user->email,
        ]);

        return response()->json([
            'success' => true,
            'message' => "Tanda tangan {$user->nama_asli} berhasil disetujui.",
        ]);
    }

    /**
     * Reject user signature and delete physical file.
     */
    public function reject(Request $request, $id, SignatureStorageService $storage)
    {
        $request->validate([
            'rejection_note' => 'required|string|max:500',
        ], [
            'rejection_note.required' => 'Alasan penolakan wajib diisi.',
        ]);

        $user = User::findOrFail($id);

        // Hapus file fisik gambar tanda tangan dari storage jika ada
        $storage->deleteUserSignature($user->signature_path);

        $user->update([
            'signature_path' => null,
            'signature_status' => 'rejected',
            'signature_rejection_note' => trim((string) $request->rejection_note),
            'signature_verified_at' => now('Asia/Jakarta'),
            'signature_verified_by' => Auth::id(),
        ]);

        SecurityAudit::log('admin_signature_rejected', [
            'target_user_id' => $user->id,
            'target_email' => $user->email,
            'reason' => $request->rejection_note,
        ], 'warning');

        return response()->json([
            'success' => true,
            'message' => "Tanda tangan {$user->nama_asli} ditolak dan file fisik telah dihapus oleh sistem.",
        ]);
    }

    private function buildStats(): array
    {
        return [
            'pending' => User::where('signature_status', 'pending')->count(),
            'approved' => User::where('signature_status', 'approved')->count(),
            'rejected' => User::where('signature_status', 'rejected')->count(),
            'total' => User::where(function ($query) {
                $query->whereNotNull('signature_path')
                    ->orWhereIn('signature_status', ['pending', 'approved', 'rejected']);
            })->count(),
        ];
    }

    private function formatFormalName(User $user): string
    {
        $front = trim((string) ($user->gelar_depan ?? ''));
        $base = trim((string) ($user->nama_asli ?? ''));
        $back = trim((string) ($user->gelar_belakang ?? ''));

        $full = trim(($front !== '' ? $front . ' ' : '') . $base);
        if ($back !== '') {
            $full .= ', ' . $back;
        }

        return $full !== '' ? $full : ($user->email ?: '-');
    }

    private function renderInitialsAvatar(User $user): string
    {
        $name = trim((string) ($user->nama_asli ?: $user->email ?: 'U'));
        $words = preg_split('/\s+/', $name) ?: [];
        $initials = mb_strtoupper(mb_substr($words[0] ?? 'U', 0, 1));
        if (count($words) > 1) {
            $initials .= mb_strtoupper(mb_substr($words[1], 0, 1));
        }

        return '<span class="sig-avatar flex-shrink-0" aria-hidden="true">' . e($initials) . '</span>';
    }
}
