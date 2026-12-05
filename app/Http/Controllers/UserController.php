<?php

namespace App\Http\Controllers;

use App\Models\Jabatan;
use App\Models\Prodi;
use App\Models\Role;
use App\Models\User;
use App\Support\SecurityAudit;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $title = 'Manajemen Pengguna';
        $roles = Role::orderBy('id')->get();
        $prodis = Prodi::orderBy('nama_prodi')->get();
        $jabatans = Jabatan::orderBy('nama_jabatan')->get();

        $stats = $this->buildUserStats();

        if ($request->ajax()) {
            $roleId = $request->input('role_id');
            $accountStatus = (string) $request->input('account_status', 'all');

            $query = User::with(['role', 'prodi', 'jabatan']);

            if (!empty($roleId)) {
                $query->where('role_id', (int) $roleId);
            }

            if ($accountStatus === 'unverified') {
                $query->where('is_verified', false);
            } elseif ($accountStatus === 'active') {
                $query->where('is_verified', true)->where('is_active', true);
            } elseif ($accountStatus === 'inactive') {
                $query->where('is_active', false);
            }

            // Default urutan jika client belum mengklik sort kolom
            if (!$request->filled('order')) {
                $query->orderBy('is_verified', 'asc')->orderByDesc('id');
            }

            $authId = (int) Auth::id();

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
                            ->orWhere('no_hp', 'like', $like)
                            ->orWhere('gelar_depan', 'like', $like)
                            ->orWhere('gelar_belakang', 'like', $like)
                            ->orWhereHas('role', fn ($rq) => $rq->where('nama_role', 'like', $like))
                            ->orWhereHas('prodi', fn ($pq) => $pq->where('nama_prodi', 'like', $like))
                            ->orWhereHas('jabatan', fn ($jq) => $jq->where('nama_jabatan', 'like', $like));
                    });
                })
                ->addColumn('pengguna', function (User $row) use ($authId) {
                    $displayName = $this->formatFormalName($row);
                    $selfBadge = (int) $row->id === $authId
                        ? ' <span class="loan-badge is-primary ms-1" style="font-size: 0.68rem; padding: 0.12rem 0.45rem;">Anda</span>'
                        : '';

                    $avatarHtml = $this->renderAvatarHtml($row);

                    return '<div class="user-primary-wrap d-flex align-items-center gap-2 min-w-0 w-100">' .
                        $avatarHtml .
                        '<div class="min-w-0 flex-grow-1">' .
                            '<div class="fw-bold text-wrap lh-sm">' . e($displayName) . $selfBadge . '</div>' .
                            '<small class="text-muted d-block text-break mt-1">' . e($row->email) . '</small>' .
                        '</div>' .
                    '</div>';
                })
                ->addColumn('role_unit', function (User $row) {
                    $roleSlug = strtolower((string) ($row->role?->slug ?? ''));
                    $roleLabel = $row->role?->nama_role ?? '-';

                    $badgeClass = match ($roleSlug) {
                        'admin' => 'is-danger',
                        'dosen' => 'is-primary',
                        'plp' => 'is-info',
                        'satpam' => 'is-warning',
                        'mahasiswa' => 'is-success',
                        default => 'is-secondary',
                    };

                    $kalabTag = ($roleSlug === 'dosen' && $row->jabatan?->slug === 'kalab')
                        ? ' <span class="loan-badge is-warning" style="font-size: 0.68rem; padding: 0.12rem 0.45rem;">Kalab</span>'
                        : '';

                    $metaParts = array_values(array_filter([
                        $row->jabatan?->nama_jabatan,
                        $row->prodi?->nama_prodi,
                    ]));
                    $metaHtml = !empty($metaParts)
                        ? '<small class="text-muted d-block mt-1 text-wrap">' . e(implode(' • ', $metaParts)) . '</small>'
                        : '';

                    return '<div class="user-cell-value">' .
                        '<div class="d-inline-flex flex-wrap gap-1 align-items-center justify-content-end justify-content-md-start">' .
                            '<span class="loan-badge ' . $badgeClass . '">' . e($roleLabel) . '</span>' . $kalabTag .
                        '</div>' .
                        $metaHtml .
                    '</div>';
                })
                ->addColumn('identitas', function (User $row) {
                    $lines = [];
                    if (!empty($row->nip)) {
                        $lines[] = '<div><span class="text-muted small">NIP:</span> <span class="fw-semibold small text-break">' . e($row->nip) . '</span></div>';
                    }
                    if (!empty($row->nrp)) {
                        $lines[] = '<div><span class="text-muted small">NRP:</span> <span class="fw-semibold small text-break">' . e($row->nrp) . '</span></div>';
                    }
                    if (!empty($row->no_hp)) {
                        $lines[] = '<div class="small text-muted text-break"><i class="bi bi-whatsapp text-success me-1"></i>' . e($row->no_hp) . '</div>';
                    }

                    return !empty($lines)
                        ? '<div class="user-cell-value">' . implode('', $lines) . '</div>'
                        : '<span class="text-muted">-</span>';
                })
                ->addColumn('status_akun', function (User $row) {
                    $verifyBadge = $row->is_verified
                        ? '<span class="loan-badge is-success"><i class="bi bi-patch-check-fill"></i>Terverifikasi</span>'
                        : '<span class="loan-badge is-warning"><i class="bi bi-hourglass-split"></i>Menunggu Verifikasi</span>';

                    $activeBadge = $row->is_active
                        ? '<span class="loan-badge is-info"><i class="bi bi-check-circle"></i>Aktif</span>'
                        : '<span class="loan-badge is-danger"><i class="bi bi-slash-circle"></i>Nonaktif</span>';

                    $ttdPending = (!empty($row->signature_path) && $row->signature_status === 'pending')
                        ? '<small class="text-warning fw-semibold d-block mt-1"><i class="bi bi-pen me-1"></i>TTD Menunggu ACC</small>'
                        : '';

                    return '<div class="user-cell-value">' .
                        '<div class="d-flex flex-wrap gap-1 align-items-center justify-content-end justify-content-md-start">' .
                            $verifyBadge . $activeBadge .
                        '</div>' .
                        $ttdPending .
                    '</div>';
                })
                ->addColumn('last_login_at', function (User $row) {
                    if (!$row->last_login_at) {
                        return '<span class="loan-badge is-secondary"><i class="bi bi-clock-history"></i>Belum login</span>';
                    }

                    $loginWib = $row->last_login_at->copy()->setTimezone('Asia/Jakarta');
                    $time = $loginWib->locale('id')->translatedFormat('d M Y H:i') . ' WIB';
                    $platform = strtolower((string) ($row->last_login_platform ?? 'web'));

                    $platformIcon = $platform === 'mobile' ? 'bi-phone' : 'bi-laptop';
                    $platformLabel = $platform === 'mobile' ? 'Mobile' : 'Web';

                    $ipHtml = $row->last_login_ip
                        ? '<small class="text-muted d-block text-break"><i class="bi bi-hdd-network me-1"></i>' . e($row->last_login_ip) . ' (' . $platformLabel . ')</small>'
                        : '<small class="text-muted d-block"><i class="bi ' . $platformIcon . ' me-1"></i>' . $platformLabel . '</small>';

                    return '<div class="user-cell-value">' .
                        '<div class="fw-semibold small">' . e($time) . '</div>' .
                        $ipHtml .
                    '</div>';
                })
                ->addColumn('action', function (User $user) use ($authId) {
                    $userId = (int) $user->id;
                    $isSelf = $userId === $authId;
                    $safeName = e($user->nama_asli ?: $user->email);
                    $buttons = [];

                    if (!$user->is_verified) {
                        $buttons[] = '<button type="button" data-id="' . $userId . '" data-name="' . $safeName . '" class="btn btn-sm btn-success loan-action-btn verifyUserBtn" title="Verifikasi Pengguna"><i class="bi bi-check-circle-fill"></i><span>Verifikasi</span></button>';
                    }

                    $buttons[] = '<button type="button" data-id="' . $userId . '" class="btn btn-sm btn-outline-primary loan-action-btn editUserBtn" title="Edit Pengguna"><i class="bi bi-pencil-square"></i></button>';

                    $buttons[] = '<button type="button" data-id="' . $userId . '" data-email="' . e($user->email) . '" class="btn btn-sm btn-outline-warning loan-action-btn generateResetBtn" title="Buat Link Reset Password"><i class="bi bi-key-fill"></i></button>';

                    if (!$isSelf) {
                        if ($user->is_active) {
                            $buttons[] = '<button type="button" data-id="' . $userId . '" data-name="' . $safeName . '" data-active="1" class="btn btn-sm btn-outline-secondary loan-action-btn toggleActiveBtn" title="Nonaktifkan Akun"><i class="bi bi-person-slash"></i></button>';
                        } else {
                            $buttons[] = '<button type="button" data-id="' . $userId . '" data-name="' . $safeName . '" data-active="0" class="btn btn-sm btn-outline-success loan-action-btn toggleActiveBtn" title="Aktifkan Akun"><i class="bi bi-person-check"></i></button>';
                        }

                        $buttons[] = '<button type="button" data-id="' . $userId . '" data-name="' . $safeName . '" class="btn btn-sm btn-outline-danger loan-action-btn deleteUserBtn" title="Hapus Pengguna"><i class="bi bi-trash"></i></button>';
                    }

                    return '<div class="loan-action-group">' . implode('', $buttons) . '</div>';
                })
                ->rawColumns(['pengguna', 'role_unit', 'identitas', 'status_akun', 'last_login_at', 'action'])
                ->with(['stats' => $stats])
                ->make(true);
        }

        return view('pages.users.index', compact('title', 'roles', 'prodis', 'jabatans', 'stats'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $role = Role::find($request->input('role_id'));
        $roleSlug = strtolower((string) ($role?->slug ?? ''));

        $validator = Validator::make(
            $request->all(),
            $this->buildValidationRules($roleSlug, null, true),
            $this->validationMessages()
        );

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $userData = $this->sanitizeRoleAttributes($request, $roleSlug);
            $userData['password'] = Hash::make($request->input('password'));
            $userData['is_verified'] = true;
            $userData['is_active'] = true;

            $created = User::create($userData);

            SecurityAudit::log('admin_created_user', [
                'target_user_id' => $created->id,
                'target_email' => $created->email,
                'target_role' => $roleSlug,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Pengguna baru berhasil ditambahkan!',
            ]);
        } catch (\Throwable $e) {
            Log::error('Gagal menambahkan pengguna baru', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan data pengguna. Silakan periksa kembali isian Anda.',
            ], 500);
        }
    }

    public function edit($id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Data pengguna tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $user->id,
                'role_id' => $user->role_id,
                'nama_asli' => $user->nama_asli,
                'email' => $user->email,
                'no_hp' => $user->no_hp,
                'nip' => $user->nip,
                'nrp' => $user->nrp,
                'gelar_depan' => $user->gelar_depan,
                'gelar_belakang' => $user->gelar_belakang,
                'prodi_id' => $user->prodi_id,
                'jabatan_id' => $user->jabatan_id,
            ],
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $user = User::with('role')->findOrFail($id);
        $role = Role::find($request->input('role_id'));
        $roleSlug = strtolower((string) ($role?->slug ?? ''));
        $previousRoleSlug = strtolower((string) ($user->role?->slug ?? ''));

        if ((int) $user->id === (int) Auth::id() && $roleSlug !== 'admin') {
            return response()->json([
                'success' => false,
                'errors' => [
                    'role_id' => ['Anda tidak dapat mengubah role akun Admin Anda sendiri.'],
                ],
            ], 422);
        }

        if ($previousRoleSlug === 'admin' && $roleSlug !== 'admin' && !$this->hasAnotherActiveAdmin($user->id)) {
            return response()->json([
                'success' => false,
                'errors' => [
                    'role_id' => ['Tidak dapat mengubah role satu-satunya Admin aktif di sistem.'],
                ],
            ], 422);
        }

        $validator = Validator::make(
            $request->all(),
            $this->buildValidationRules($roleSlug, (int) $user->id, false),
            $this->validationMessages()
        );

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $userData = $this->sanitizeRoleAttributes($request, $roleSlug);

            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->input('password'));
            }

            $user->update($userData);

            SecurityAudit::log('admin_updated_user', [
                'target_user_id' => $user->id,
                'target_email' => $user->email,
                'previous_role' => $previousRoleSlug,
                'new_role' => $roleSlug,
                'password_changed' => $request->filled('password'),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Data pengguna berhasil diperbarui!',
            ]);
        } catch (\Throwable $e) {
            Log::error('Gagal memperbarui data pengguna', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui data pengguna. Silakan coba lagi.',
            ], 500);
        }
    }

    /**
     * Toggle status aktif / nonaktif akun pengguna.
     */
    public function toggleActive($id)
    {
        $user = User::with('role')->findOrFail($id);

        if ((int) $user->id === (int) Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak dapat menonaktifkan akun Anda sendiri.',
            ], 422);
        }

        if ($user->is_active && strtolower((string) ($user->role?->slug ?? '')) === 'admin' && !$this->hasAnotherActiveAdmin($user->id)) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak dapat menonaktifkan satu-satunya Admin aktif di sistem.',
            ], 422);
        }

        try {
            $user->is_active = !$user->is_active;
            $user->save();

            SecurityAudit::log($user->is_active ? 'admin_activated_user' : 'admin_deactivated_user', [
                'target_user_id' => $user->id,
                'target_email' => $user->email,
            ]);

            return response()->json([
                'success' => true,
                'is_active' => $user->is_active,
                'message' => $user->is_active
                    ? 'Akun pengguna berhasil diaktifkan kembali.'
                    : 'Akun pengguna berhasil dinonaktifkan.',
            ]);
        } catch (\Throwable $e) {
            Log::error('Gagal mengubah status aktif pengguna', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengubah status keaktifan akun pengguna.',
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $user = User::with('role')->findOrFail($id);

        if ((int) $user->id === (int) Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak dapat menghapus akun Anda sendiri yang sedang digunakan.',
            ], 422);
        }

        if (strtolower((string) ($user->role?->slug ?? '')) === 'admin' && !$this->hasAnotherActiveAdmin($user->id)) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak dapat menghapus satu-satunya akun Admin aktif di sistem.',
            ], 422);
        }

        try {
            $deletedId = $user->id;
            $deletedEmail = $user->email;

            $user->delete();

            SecurityAudit::log('admin_deleted_user', [
                'target_user_id' => $deletedId,
                'target_email' => $deletedEmail,
            ], 'warning');

            return response()->json([
                'success' => true,
                'message' => 'Pengguna berhasil dihapus permanen!',
            ]);
        } catch (QueryException $e) {
            Log::warning('Penghapusan user ditolak karena relasi data', [
                'user_id' => $user->id,
                'sql_state' => $e->getCode(),
            ]);

            return response()->json([
                'success' => false,
                'can_deactivate' => (bool) $user->is_active,
                'message' => 'Pengguna ini tidak dapat dihapus permanen karena memiliki riwayat data (peminjaman, presensi, logbook, atau penanggung jawab lab). Silakan nonaktifkan akun sebagai gantinya.',
            ], 409);
        } catch (\Throwable $e) {
            Log::error('Gagal menghapus pengguna', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghapus pengguna.',
            ], 500);
        }
    }

    /**
     * Verifikasi user (mengubah is_verified menjadi true).
     */
    public function verifyUser($id)
    {
        try {
            $user = User::findOrFail($id);
            $user->is_verified = true;
            $user->save();

            SecurityAudit::log('admin_verified_user', [
                'target_user_id' => $user->id,
                'target_email' => $user->email,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Akun pengguna berhasil diverifikasi!',
            ]);
        } catch (\Throwable $e) {
            Log::error('Gagal memverifikasi pengguna', [
                'user_id' => $id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal memverifikasi pengguna.',
            ], 500);
        }
    }

    /**
     * Generate link reset password untuk dikirim via WA oleh Admin.
     */
    public function generateResetLink($id)
    {
        $user = User::findOrFail($id);

        $token = Password::createToken($user);

        $resetUrl = route('password.reset', [
            'token' => $token,
            'email' => $user->email,
        ]);

        SecurityAudit::log('admin_generated_reset_link', [
            'target_user_id' => $user->id,
            'target_email' => $user->email,
        ]);

        return response()->json([
            'success' => true,
            'email' => $user->email,
            'nama' => $user->nama_asli,
            'wa_phone' => $this->normalizeWhatsappPhone($user->no_hp),
            'reset_url' => $resetUrl,
            'message' => 'Tautan reset password berhasil dibuat!',
        ]);
    }

    private function buildUserStats(): array
    {
        return [
            'total' => User::count(),
            'unverified' => User::where('is_verified', false)->count(),
            'active' => User::where('is_verified', true)->where('is_active', true)->count(),
            'inactive' => User::where('is_active', false)->count(),
        ];
    }

    private function buildValidationRules(string $roleSlug, ?int $ignoreUserId, bool $isCreate): array
    {
        $emailUnique = 'unique:users,email' . ($ignoreUserId ? ',' . $ignoreUserId : '');
        $nipUnique = 'unique:users,nip' . ($ignoreUserId ? ',' . $ignoreUserId : '');
        $nrpUnique = 'unique:users,nrp' . ($ignoreUserId ? ',' . $ignoreUserId : '');

        $rules = [
            'nama_asli' => 'required|string|max:255',
            'email' => 'required|email|max:255|' . $emailUnique,
            'role_id' => 'required|exists:roles,id',
            'no_hp' => ['nullable', 'string', 'max:25', 'regex:/^[0-9+\-\s()]+$/'],
            'password' => $isCreate ? 'required|string|min:8' : 'nullable|string|min:8',
        ];

        if ($roleSlug === 'mahasiswa') {
            $rules['nrp'] = 'required|string|max:20|' . $nrpUnique;
            $rules['prodi_id'] = 'required|exists:prodi,id';
        } elseif (in_array($roleSlug, ['dosen', 'plp'], true)) {
            $rules['nip'] = 'required|string|max:20|' . $nipUnique;
            $rules['prodi_id'] = 'required|exists:prodi,id';
            $rules['jabatan_id'] = 'required|exists:jabatans,id';
            $rules['gelar_depan'] = 'nullable|string|max:50';
            $rules['gelar_belakang'] = 'nullable|string|max:100';
        } elseif ($roleSlug === 'satpam') {
            $rules['jabatan_id'] = 'required|exists:jabatans,id';
        }

        return $rules;
    }

    private function validationMessages(): array
    {
        return [
            'nama_asli.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar pada akun lain.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'role_id.required' => 'Role wajib dipilih.',
            'role_id.exists' => 'Role yang dipilih tidak valid.',
            'no_hp.regex' => 'Nomor HP/WA hanya boleh berisi angka, spasi, atau tanda + / -.',
            'nip.required' => 'NIP wajib diisi untuk role ini.',
            'nip.unique' => 'NIP sudah terdaftar pada akun lain.',
            'nrp.required' => 'NRP wajib diisi untuk Mahasiswa.',
            'nrp.unique' => 'NRP sudah terdaftar pada akun lain.',
            'prodi_id.required' => 'Program Studi wajib dipilih.',
            'prodi_id.exists' => 'Program Studi tidak valid.',
            'jabatan_id.required' => 'Jabatan wajib dipilih.',
            'jabatan_id.exists' => 'Jabatan tidak valid.',
        ];
    }

    private function sanitizeRoleAttributes(Request $request, string $roleSlug): array
    {
        $userData = $request->only([
            'nama_asli',
            'email',
            'no_hp',
            'gelar_depan',
            'gelar_belakang',
            'nip',
            'nrp',
            'jabatan_id',
            'role_id',
            'prodi_id',
        ]);

        if ($roleSlug === 'mahasiswa') {
            $userData['nip'] = null;
            $userData['gelar_depan'] = null;
            $userData['gelar_belakang'] = null;
            $userData['jabatan_id'] = null;
        } elseif ($roleSlug === 'satpam') {
            $userData['nip'] = null;
            $userData['nrp'] = null;
            $userData['gelar_depan'] = null;
            $userData['gelar_belakang'] = null;
            $userData['prodi_id'] = null;
        } elseif (in_array($roleSlug, ['dosen', 'plp'], true)) {
            $userData['nrp'] = null;
        } elseif ($roleSlug === 'admin') {
            $userData['nip'] = null;
            $userData['nrp'] = null;
            $userData['gelar_depan'] = null;
            $userData['gelar_belakang'] = null;
            $userData['prodi_id'] = null;
            $userData['jabatan_id'] = null;
        }

        foreach ($userData as $key => $value) {
            if (is_string($value)) {
                $value = trim($value);
            }
            $userData[$key] = ($value === '') ? null : $value;
        }

        return $userData;
    }

    private function hasAnotherActiveAdmin(int $excludeUserId): bool
    {
        return User::whereHas('role', fn ($q) => $q->where('slug', 'admin'))
            ->where('is_active', true)
            ->where('is_verified', true)
            ->where('id', '!=', $excludeUserId)
            ->exists();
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

    private function renderAvatarHtml(User $user): string
    {
        if (!empty($user->photo) && file_exists(public_path('storage/photo_profile/' . $user->photo))) {
            $src = e(asset('storage/photo_profile/' . $user->photo));
            return '<img src="' . $src . '" alt="" class="user-mgmt-avatar flex-shrink-0">';
        }

        $name = trim((string) ($user->nama_asli ?: $user->email ?: 'U'));
        $words = preg_split('/\s+/', $name) ?: [];
        $initials = mb_strtoupper(mb_substr($words[0] ?? 'U', 0, 1));
        if (count($words) > 1) {
            $initials .= mb_strtoupper(mb_substr($words[1], 0, 1));
        }

        return '<span class="user-mgmt-avatar user-mgmt-avatar-initials flex-shrink-0" aria-hidden="true">' . e($initials) . '</span>';
    }

    private function normalizeWhatsappPhone(?string $rawPhone): ?string
    {
        if (empty($rawPhone)) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $rawPhone);
        if (empty($digits) || strlen($digits) < 9) {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '62' . $digits;
        }

        return $digits;
    }
}
