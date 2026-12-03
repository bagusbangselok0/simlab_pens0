@php
    $authUser = Auth::user();
    $roleSlug = strtolower((string) ($authUser?->role?->slug ?? ''));
    $roleId = (int) ($authUser?->role_id ?? 0);

    $isAdmin = $roleSlug !== '' ? $roleSlug === 'admin' : $roleId === 1;
    $isDosen = $roleSlug !== '' ? $roleSlug === 'dosen' : $roleId === 2;
    $isPlp = $roleSlug !== '' ? $roleSlug === 'plp' : $roleId === 3;
    $isSatpam = $roleSlug !== '' ? $roleSlug === 'satpam' : $roleId === 4;
    $isMahasiswa = $roleSlug !== '' ? $roleSlug === 'mahasiswa' : $roleId === 5;
    $isKalab = $authUser ? $authUser->isKalab() : false;

    $roleLabel = ($isKalab && !$isAdmin)
        ? 'Kepala Laboratorium'
        : ($authUser?->role?->nama_role ?? 'Pengguna');

    $needsSignature = $isMahasiswa || $isPlp || $isDosen;
    $hasSignature = $authUser ? $authUser->hasApprovedSignature() : false;

    $badges = array_merge([
        'approval_lab' => 0,
        'approval_alat' => 0,
        'approval_logbook' => 0,
        'konfirmasi_presensi' => 0,
        'verifikasi_ttd' => 0,
    ], $sidebarBadges ?? []);
@endphp
<div id="sidebar" class="{{ ($globalSidebarDefault ?? 'expanded') === 'collapsed' ? 'inactive' : '' }}" data-desktop-default="{{ ($globalSidebarDefault ?? 'expanded') === 'collapsed' ? 'collapsed' : 'expanded' }}">
    <div class="sidebar-wrapper active">
        <div class="sidebar-header position-relative">
            <div class="d-flex justify-content-between align-items-center gap-2">
                <div class="logo min-w-0">
                    <a href="{{ route('dashboard') }}" class="d-inline-block">
                        <img src="{{ asset('images/logo/SIMLAB_logo.png') }}" alt="SIMLAB Logo"
                            class="simlab-sidebar-logo" />
                    </a>
                </div>
                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                    <div class="theme-toggle d-flex gap-1 align-items-center" title="Mode Terang / Gelap">
                        <svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" role="img"
                            class="iconify iconify--system-uicons" width="18" height="18"
                            preserveAspectRatio="xMidYMid meet" viewBox="0 0 21 21">
                            <g fill="none" fill-rule="evenodd" stroke="currentColor" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path
                                    d="M10.5 14.5c2.219 0 4-1.763 4-3.982a4.003 4.003 0 0 0-4-4.018c-2.219 0-4 1.781-4 4c0 2.219 1.781 4 4 4zM4.136 4.136L5.55 5.55m9.9 9.9l1.414 1.414M1.5 10.5h2m14 0h2M4.135 16.863L5.55 15.45m9.899-9.9l1.414-1.415M10.5 19.5v-2m0-14v-2"
                                    opacity=".3"></path>
                                <g transform="translate(-210 -1)">
                                    <path d="M220.5 2.5v2m6.5.5l-1.5 1.5"></path>
                                    <circle cx="220.5" cy="11.5" r="4"></circle>
                                    <path d="m214 5l1.5 1.5m5 14v-2m6.5-.5l-1.5-1.5M214 18l1.5-1.5m-4-5h2m14 0h2"></path>
                                </g>
                            </g>
                        </svg>
                        <div class="form-check form-switch fs-6 mb-0">
                            <input class="form-check-input me-0" type="checkbox" id="toggle-dark" style="cursor: pointer" />
                            <label class="form-check-label" for="toggle-dark"></label>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" role="img"
                            class="iconify iconify--mdi" width="18" height="18"
                            preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24">
                            <path fill="currentColor"
                                d="m17.75 4.09l-2.53 1.94l.91 3.06l-2.63-1.81l-2.63 1.81l.91-3.06l-2.53-1.94L12.44 4l1.06-3l1.06 3l3.19.09m3.5 6.91l-1.64 1.25l.59 1.98l-1.7-1.17l-1.7 1.17l.59-1.98L15.75 11l2.06-.05L18.5 9l.69 1.95l2.06.05m-2.28 4.95c.83-.08 1.72 1.1 1.19 1.85c-.32.45-.66.87-1.08 1.27C15.17 23 8.84 23 4.94 19.07c-3.91-3.9-3.91-10.24 0-14.14c.4-.4.82-.76 1.27-1.08c.75-.53 1.93.36 1.85 1.19c-.27 2.86.69 5.83 2.89 8.02a9.96 9.96 0 0 0 8.02 2.89m-1.64 2.02a12.08 12.08 0 0 1-7.8-3.47c-2.17-2.19-3.33-5-3.49-7.82c-2.81 3.14-2.7 7.96.31 10.98c3.02 3.01 7.84 3.12 10.98.31Z">
                            </path>
                        </svg>
                    </div>
                    <div class="sidebar-toggler x d-xl-none">
                        <a href="#" class="sidebar-hide simlab-sidebar-close d-inline-flex align-items-center justify-content-center" aria-label="Tutup menu">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kartu Profil Interaktif --}}
        @if ($authUser)
            <a href="{{ route('profile.index') }}"
                class="simlab-sidebar-profile {{ request()->routeIs('profile.*') ? 'is-active' : '' }}"
                title="Buka Profil & Tanda Tangan Digital">
                <img src="{{ $authUser->photo_url }}" alt="Foto Profil" class="simlab-sidebar-avatar">
                <div class="min-w-0 flex-grow-1">
                    <div class="simlab-sidebar-name text-truncate">{{ $authUser->nama_asli ?? 'Pengguna' }}</div>
                    <div class="simlab-sidebar-role text-truncate">{{ $roleLabel }}</div>
                </div>
                <i class="bi bi-chevron-right simlab-sidebar-chevron"></i>
            </a>
        @endif

        <div class="sidebar-menu">
            <ul class="menu">
                {{-- ==================== UTAMA ==================== --}}
                <li class="sidebar-title">Utama</li>

                <li class="sidebar-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <a href="{{ route('dashboard') }}" class="sidebar-link">
                        <i class="bi bi-grid-fill"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="sidebar-item {{ request()->routeIs('jadwal-lab.*') ? 'active' : '' }}">
                    <a href="{{ route('jadwal-lab.index') }}" class="sidebar-link">
                        <i class="bi bi-calendar-week"></i>
                        <span>Jadwal Lab</span>
                    </a>
                </li>

                {{-- ==================== ADMINISTRASI (ADMIN) ==================== --}}
                @if ($isAdmin)
                    <li class="sidebar-title">Administrasi</li>

                    <li class="sidebar-item has-sub {{ request()->routeIs('users.*', 'jabatan.*', 'lab.*', 'lab_manager.*', 'admin.signatures.*', 'settings.*') ? 'active' : '' }}">
                        <a href="#" class="sidebar-link">
                            <i class="bi bi-stack"></i>
                            <span>Data Master</span>
                            @if ($badges['verifikasi_ttd'] > 0)
                                <span class="simlab-nav-badge is-warning is-sub">{{ $badges['verifikasi_ttd'] }}</span>
                            @endif
                        </a>

                        <ul class="submenu">
                            <li class="submenu-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
                                <a href="{{ route('users.index') }}" class="submenu-link">Users</a>
                            </li>
                            <li class="submenu-item {{ request()->routeIs('jabatan.*') ? 'active' : '' }}">
                                <a href="{{ route('jabatan.index') }}" class="submenu-link">Jabatan</a>
                            </li>
                            <li class="submenu-item {{ request()->routeIs('lab.*') ? 'active' : '' }}">
                                <a href="{{ route('lab.index') }}" class="submenu-link">Laboratorium</a>
                            </li>
                            <li class="submenu-item {{ request()->routeIs('lab_manager.*') ? 'active' : '' }}">
                                <a href="{{ route('lab_manager.index') }}" class="submenu-link">Penanggung Jawab Lab</a>
                            </li>
                            <li class="submenu-item {{ request()->routeIs('admin.signatures.*') ? 'active' : '' }}">
                                <a href="{{ route('admin.signatures.index') }}" class="submenu-link d-flex align-items-center justify-content-between">
                                    <span>Verifikasi TTD</span>
                                    @if ($badges['verifikasi_ttd'] > 0)
                                        <span class="simlab-sub-badge">{{ $badges['verifikasi_ttd'] }}</span>
                                    @endif
                                </a>
                            </li>
                            <li class="submenu-item {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                                <a href="{{ route('settings.index') }}" class="submenu-link">Pengaturan Sistem</a>
                            </li>
                        </ul>
                    </li>

                    <li class="sidebar-item {{ request()->routeIs('peminjaman.admin*') ? 'active' : '' }}">
                        <a href="{{ route('peminjaman.admin') }}" class="sidebar-link">
                            <i class="bi bi-list-stars"></i>
                            <span>Semua Peminjaman</span>
                        </a>
                    </li>
                @endif

                {{-- ==================== PERSETUJUAN & OPERASIONAL ==================== --}}
                @if ($isAdmin || $isPlp || $isDosen || $isSatpam)
                    <li class="sidebar-title">Persetujuan &amp; Operasional</li>

                    @if ($isAdmin || $isPlp || $isKalab)
                        <li class="sidebar-item {{ request()->routeIs('approval.*') ? 'active' : '' }}">
                            <a href="{{ route('approval.index') }}" class="sidebar-link">
                                <i class="bi bi-check-circle"></i>
                                <span>Approval Lab</span>
                                @if ($badges['approval_lab'] > 0)
                                    <span class="simlab-nav-badge is-warning">{{ $badges['approval_lab'] }}</span>
                                @endif
                            </a>
                        </li>
                    @endif

                    @if ($isAdmin || $isPlp)
                        <li class="sidebar-item {{ request()->routeIs('peminjaman-alat.approval') ? 'active' : '' }}">
                            <a href="{{ route('peminjaman-alat.approval') }}" class="sidebar-link">
                                <i class="bi bi-check2-square"></i>
                                <span>Persetujuan Alat</span>
                                @if ($badges['approval_alat'] > 0)
                                    <span class="simlab-nav-badge is-danger">{{ $badges['approval_alat'] }}</span>
                                @endif
                            </a>
                        </li>
                    @endif

                    @if ($isAdmin || $isDosen)
                        <li class="sidebar-item {{ request()->routeIs('logbook.approval.*') ? 'active' : '' }}">
                            <a href="{{ route('logbook.approval.index') }}" class="sidebar-link">
                                <i class="bi bi-pen-fill"></i>
                                <span>Approval Logbook</span>
                                @if ($badges['approval_logbook'] > 0)
                                    <span class="simlab-nav-badge is-warning">{{ $badges['approval_logbook'] }}</span>
                                @endif
                            </a>
                        </li>
                    @endif

                    @if ($isAdmin || $isPlp)
                        <li class="sidebar-item {{ request()->routeIs('logbook.*') && !request()->routeIs('logbook.approval.*') ? 'active' : '' }}">
                            <a href="{{ route('logbook.index') }}" class="sidebar-link">
                                <i class="bi bi-journal-text"></i>
                                <span>Logbook Praktikum</span>
                            </a>
                        </li>
                    @endif

                    @if ($isAdmin || $isPlp || $isKalab)
                        <li class="sidebar-item has-sub {{ request()->routeIs('inventaris.*', 'inventaris-ruangan.*') ? 'active' : '' }}">
                            <a href="#" class="sidebar-link">
                                <i class="bi bi-box-seam-fill"></i>
                                <span>Inventaris Lab</span>
                            </a>

                            <ul class="submenu">
                                @if ($isAdmin || $isPlp)
                                    <li class="submenu-item {{ request()->routeIs('inventaris.*') ? 'active' : '' }}">
                                        <a href="{{ route('inventaris.index') }}" class="submenu-link">Master Inventaris</a>
                                    </li>
                                @endif
                                <li class="submenu-item {{ request()->routeIs('inventaris-ruangan.*') ? 'active' : '' }}">
                                    <a href="{{ route('inventaris-ruangan.index') }}" class="submenu-link">Daftar Inventaris (DIR)</a>
                                </li>
                            </ul>
                        </li>
                    @endif

                    @if ($isAdmin || $isSatpam)
                        <li class="sidebar-item {{ request()->routeIs('satpam.*') ? 'active' : '' }}">
                            <a href="{{ route('satpam.presensi') }}" class="sidebar-link">
                                <i class="bi bi-person-check"></i>
                                <span>Konfirmasi Presensi</span>
                                @if ($badges['konfirmasi_presensi'] > 0)
                                    <span class="simlab-nav-badge is-warning">{{ $badges['konfirmasi_presensi'] }}</span>
                                @endif
                            </a>
                        </li>
                    @endif

                    @if ($isAdmin || $isPlp || $isSatpam || $isKalab)
                        <li class="sidebar-item {{ request()->routeIs('presensi.monitoring*') ? 'active' : '' }}">
                            <a href="{{ route('presensi.monitoring') }}" class="sidebar-link">
                                <i class="bi bi-eye"></i>
                                <span>Monitoring Presensi</span>
                            </a>
                        </li>
                    @endif
                @endif

                {{-- ==================== LAYANAN MAHASISWA ==================== --}}
                @if ($isMahasiswa || $isAdmin)
                    <li class="sidebar-title">{{ $isAdmin ? 'Menu Mahasiswa' : 'Layanan Laboratorium' }}</li>

                    <li class="sidebar-item {{ request()->routeIs('peminjaman.index', 'peminjaman.detail', 'peminjaman.cetak') ? 'active' : '' }}">
                        <a href="{{ route('peminjaman.index') }}" class="sidebar-link">
                            <i class="bi bi-collection-fill"></i>
                            <span>Peminjaman Lab</span>
                        </a>
                    </li>

                    <li class="sidebar-item {{ request()->routeIs('peminjaman-alat.index', 'peminjaman-alat.show', 'peminjaman-alat.cetak') ? 'active' : '' }}">
                        <a href="{{ route('peminjaman-alat.index') }}" class="sidebar-link">
                            <i class="bi bi-tools"></i>
                            <span>Peminjaman Alat</span>
                        </a>
                    </li>

                    <li class="sidebar-item {{ request()->routeIs('presensi.index') ? 'active' : '' }}">
                        <a href="{{ route('presensi.index') }}" class="sidebar-link">
                            <i class="bi bi-calendar-check"></i>
                            <span>Presensi Lab</span>
                        </a>
                    </li>

                    <li class="sidebar-item {{ request()->routeIs('presensi.riwayat') ? 'active' : '' }}">
                        <a href="{{ route('presensi.riwayat') }}" class="sidebar-link">
                            <i class="bi bi-clock-history"></i>
                            <span>Riwayat Presensi</span>
                        </a>
                    </li>
                @endif

                {{-- ==================== AKUN & INFORMASI ==================== --}}
                <li class="sidebar-title">Akun &amp; Informasi</li>

                <li class="sidebar-item {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                    <a href="{{ route('profile.index') }}" class="sidebar-link">
                        <i class="bi bi-person-gear"></i>
                        <span>Profil &amp; TTD</span>
                        @if ($needsSignature && !$hasSignature)
                            <span class="simlab-nav-badge is-warning">TTD</span>
                        @endif
                    </a>
                </li>

                <li class="sidebar-item {{ request()->routeIs('about.*') ? 'active' : '' }}">
                    <a href="{{ route('about.index') }}" class="sidebar-link">
                        <i class="bi bi-info-circle-fill"></i>
                        <span>Tentang Aplikasi</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>
