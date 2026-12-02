@extends('layouts.app')

@section('styles')
    @include('pages.dashboards.partials.compact-hero-styles')
    <style>
        .highlight-pending-card {
            border: 2px solid #ff9f43 !important;
            background-color: #fffaf0 !important;
            position: relative;
            animation: pulse-border-warning 2s infinite;
        }

        .highlight-pending-card::after {
            content: "Perlu Tindakan";
            position: absolute;
            top: -10px;
            right: 12px;
            background-color: #ff9f43;
            color: #ffffff;
            font-size: 0.6rem;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 12px;
            box-shadow: 0 2px 5px rgba(255, 159, 67, 0.4);
            text-transform: uppercase;
        }

        @keyframes pulse-border-warning {
            0% {
                box-shadow: 0 0 0 0 rgba(255, 159, 67, 0.4);
            }
            70% {
                box-shadow: 0 0 0 10px rgba(255, 159, 67, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(255, 159, 67, 0);
            }
        }

        [data-bs-theme="dark"] .highlight-pending-card {
            background-color: #2b1d0c !important;
            border-color: #ff9f43 !important;
        }

        [data-bs-theme="dark"] .highlight-pending-card .text-muted {
            color: #ffd8a8 !important;
        }

        [data-bs-theme="dark"] .highlight-pending-card .font-extrabold {
            color: #ffffff !important;
        }

        .highlight-danger-card {
            border: 2px solid #dc3545 !important;
            background-color: #fff5f5 !important;
            position: relative;
        }

        .highlight-danger-card::after {
            content: "Terlambat";
            position: absolute;
            top: -10px;
            right: 12px;
            background-color: #dc3545;
            color: #ffffff;
            font-size: 0.6rem;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 12px;
            box-shadow: 0 2px 5px rgba(220, 53, 69, 0.35);
            text-transform: uppercase;
        }

        [data-bs-theme="dark"] .highlight-danger-card {
            background-color: #2c1015 !important;
            border-color: #ea868f !important;
        }

        [data-bs-theme="dark"] .highlight-danger-card .text-muted {
            color: #fecdd3 !important;
        }

        [data-bs-theme="dark"] .highlight-danger-card .font-extrabold {
            color: #ffffff !important;
        }

        .icon-box-shape {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            flex-shrink: 0;
        }

        .quick-action-card {
            transition: all 0.25s ease;
            border: 1px solid rgba(0,0,0,0.06);
            border-radius: 14px;
            background: var(--bs-card-bg, #ffffff);
            text-decoration: none;
            color: inherit;
        }

        .quick-action-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 24px rgba(0,0,0,0.08);
            color: inherit;
        }

        .dashboard-section-card {
            border: 0;
            border-radius: 18px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
            background: var(--bs-card-bg, #ffffff);
        }

        .dashboard-section-card .card-header {
            border-bottom: 1px solid rgba(15, 23, 42, 0.05);
            background: transparent;
        }

        .dashboard-stat-card {
            border: 0;
            border-radius: 18px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
            background: var(--bs-card-bg, #ffffff);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .dashboard-stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.09);
        }

        .dashboard-stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
        }

        .dashboard-stat-number {
            font-size: clamp(1.15rem, 1.7vw, 1.5rem);
            line-height: 1.1;
        }

        /* Nav Pills Custom Tabs */
        .nav-pills-custom .nav-link {
            color: var(--bs-secondary-color, #64748b);
            background: transparent;
            border: 1px solid var(--bs-border-color, rgba(0, 0, 0, 0.12));
            transition: all 0.2s ease;
        }

        .nav-pills-custom .nav-link:hover {
            color: #4f46e5;
            background-color: rgba(79, 70, 229, 0.08);
        }

        .nav-pills-custom .nav-link.active {
            color: #ffffff !important;
            background-color: #4f46e5 !important;
            border-color: #4f46e5 !important;
            box-shadow: 0 2px 8px rgba(79, 70, 229, 0.35);
        }

        [data-bs-theme="dark"] .nav-pills-custom .nav-link {
            border-color: rgba(255, 255, 255, 0.12);
            color: #a5b4fc;
        }

        [data-bs-theme="dark"] .nav-pills-custom .nav-link.active {
            background-color: #4f46e5 !important;
            color: #ffffff !important;
        }

        .icon-bg-purple { background-color: #f0edff; color: #6f42c1; }
        .icon-bg-blue   { background-color: #e7f1ff; color: #0d6efd; }
        .icon-bg-teal   { background-color: #e0fbf6; color: #0d9488; }
        .icon-bg-red    { background-color: #ffeef0; color: #dc3545; }
        .icon-bg-amber  { background-color: #fff8e6; color: #d97706; }
        .icon-bg-green  { background-color: #e8f8ee; color: #198754; }
        .icon-bg-gray   { background-color: #f1f3f5; color: #6c757d; }
        .icon-bg-indigo { background-color: #eef2ff; color: #4f46e5; }

        .today-widget-item {
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 0.85rem 1rem;
            background-color: #f8fafc;
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }

        .today-widget-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(15, 23, 42, 0.06);
        }

        .today-time-pill {
            color: var(--bs-primary, #435ebe);
            font-weight: 700;
            font-size: 0.82rem;
        }

        .today-room-pill {
            background-color: rgba(var(--bs-primary-rgb), 0.12);
            color: var(--bs-primary, #435ebe);
            border: 1px solid rgba(var(--bs-primary-rgb), 0.25);
            font-weight: 600;
            font-size: 0.74rem;
        }

        .today-meta-chip {
            background-color: #eef2ff;
            color: #3730a3;
            border: 1px solid #c7d2fe;
            font-size: 0.72rem;
        }

        .today-subtext {
            color: #475569;
        }

        .today-empty-box {
            border: 1px dashed #cbd5e1;
            border-radius: 14px;
            background-color: #f8fafc;
        }

        .today-day-badge {
            width: auto !important;
            display: inline-flex;
            align-items: center;
        }

        /* Dark Mode Fine-Tuning */
        [data-bs-theme="dark"] .quick-action-card,
        [data-bs-theme="dark"] .dashboard-section-card,
        [data-bs-theme="dark"] .dashboard-stat-card {
            background-color: #1e1e2d;
            border-color: rgba(255, 255, 255, 0.08);
        }

        [data-bs-theme="dark"] .today-widget-item {
            background-color: #232336;
            border-color: rgba(255, 255, 255, 0.09);
        }

        [data-bs-theme="dark"] .today-time-pill {
            color: #93c5fd !important;
        }

        [data-bs-theme="dark"] .today-room-pill {
            background-color: rgba(99, 102, 241, 0.22);
            color: #bfdbfe !important;
            border-color: rgba(147, 197, 253, 0.34);
        }

        [data-bs-theme="dark"] .today-meta-chip {
            background-color: rgba(129, 140, 248, 0.18);
            color: #e0e7ff;
            border-color: rgba(129, 140, 248, 0.34);
        }

        [data-bs-theme="dark"] .today-subtext {
            color: #94a3b8;
        }

        [data-bs-theme="dark"] .today-empty-box {
            background-color: #181826;
            border-color: rgba(255, 255, 255, 0.14);
        }

        [data-bs-theme="dark"] thead.table-light,
        [data-bs-theme="dark"] thead.table-light th {
            background-color: #151521 !important;
            color: #e2e8f0 !important;
            border-color: #35354f !important;
        }

        [data-bs-theme="dark"] .table {
            color: #e2e8f0;
            border-color: #35354f;
        }

        @media (max-width: 575.98px) {
            .icon-box-shape {
                width: 38px;
                height: 38px;
                font-size: 1.05rem;
                border-radius: 10px;
            }
            .card-body {
                padding: 0.85rem 0.75rem !important;
            }
            .stat-title {
                font-size: 0.75rem !important;
                line-height: 1.2;
            }
            .stat-val {
                font-size: 1.2rem !important;
            }
            .highlight-pending-card::after {
                font-size: 0.55rem;
                top: -8px;
                right: 8px;
                padding: 1px 5px;
            }
        }
    </style>
@endsection

@section('content')
    @php
        $nowHero = \Carbon\Carbon::now('Asia/Jakarta')->locale('id');
    @endphp

    {{-- ===== HEADER SELAMAT DATANG ===== --}}
    <div class="hero-banner mb-4">
        <div class="hero-banner-inner">
            <div class="hero-identity">
                <div class="hero-date-tile" aria-hidden="true">
                    <span id="hero-date-month" class="hero-date-month">{{ strtoupper($nowHero->translatedFormat('M')) }}</span>
                    <span id="hero-date-day" class="hero-date-day">{{ $nowHero->format('d') }}</span>
                </div>
                <div class="hero-header-stack">
                    <div class="hero-meta-row">
                        <span id="dashboard-day-time" class="hero-meta-time">
                            {{ $nowHero->translatedFormat('l') }} &middot; {{ $nowHero->format('H.i') }} WIB
                        </span>
                        <span class="hero-role-badge">PLP Laboratorium</span>
                    </div>
                    <h4 class="hero-greeting">
                        Halo, {{ $user->nama_asli ?? $user->full_name }}
                    </h4>
                </div>
                <p class="hero-subtitle">
                    Kelola persetujuan ruang &amp; alat, logbook praktikum, serta inventaris lab Anda.
                </p>
            </div>

            <div class="dropdown hero-cta-wrap">
                <button class="btn btn-primary hero-cta-btn dropdown-toggle"
                    type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-lightning-charge-fill"></i>
                    <span>Kelola Operasional</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-4 p-2">
                    <li>
                        <a class="dropdown-item py-2 px-3 rounded-3 d-flex align-items-center justify-content-between gap-3" href="{{ route('approval.index') }}">
                            <span class="d-flex align-items-center gap-2">
                                <span class="icon-box-shape icon-bg-amber" style="width: 34px; height: 34px; font-size: 1rem;">
                                    <i class="bi bi-door-open-fill"></i>
                                </span>
                                <span class="fw-semibold">Approval Ruang Lab</span>
                            </span>
                            @if ($pending_plp > 0)
                                <span class="badge bg-warning text-dark rounded-pill">{{ $pending_plp }}</span>
                            @endif
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item py-2 px-3 rounded-3 d-flex align-items-center justify-content-between gap-3" href="{{ route('peminjaman-alat.approval') }}">
                            <span class="d-flex align-items-center gap-2">
                                <span class="icon-box-shape icon-bg-purple" style="width: 34px; height: 34px; font-size: 1rem;">
                                    <i class="bi bi-tools"></i>
                                </span>
                                <span class="fw-semibold">Approval Alat Lab</span>
                            </span>
                            @if ($pending_alat_plp > 0)
                                <span class="badge bg-danger rounded-pill">{{ $pending_alat_plp }}</span>
                            @endif
                        </a>
                    </li>
                    <li><hr class="dropdown-divider my-1"></li>
                    <li>
                        <a class="dropdown-item py-2 px-3 rounded-3 d-flex align-items-center gap-2" href="{{ route('logbook.index') }}">
                            <span class="icon-box-shape icon-bg-blue" style="width: 34px; height: 34px; font-size: 1rem;">
                                <i class="bi bi-journal-text"></i>
                            </span>
                            <span class="fw-semibold">Logbook Praktikum</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    @if($show_signature_alert)
        <div class="card border-warning shadow-sm mb-4">
            <div class="card-body d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3">
                <div>
                    <h6 class="mb-2 text-warning"><i class="bi bi-exclamation-triangle-fill me-2"></i>TTD Digital Belum Diunggah</h6>
                    <p class="mb-0 text-muted">Anda belum mengunggah tanda tangan digital. Silakan unggah terlebih dahulu agar proses persetujuan peminjaman dapat berjalan dengan lancar.</p>
                </div>
                <a href="{{ route('profile.index') }}" class="btn btn-warning btn-sm">
                    <i class="bi bi-pen-fill me-1"></i>Upload TTD Digital
                </a>
            </div>
        </div>
    @endif

    {{-- ===== QUICK ACTIONS ===== --}}
    <section class="row mb-4">
        <div class="col-12">
            <div class="card dashboard-section-card">
                <div class="card-header pb-2 pt-3 px-3 px-sm-4">
                    <h5 class="card-title d-flex align-items-center mb-0 fs-6 fs-sm-5 fw-bold">
                        <i class="bi bi-lightning-charge-fill text-warning me-2"></i>Aksi Cepat PLP
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row row-cols-2 row-cols-lg-4 g-2 g-sm-3">
                        {{-- 1. Persetujuan Ruang Lab --}}
                        <div class="col">
                            <a href="{{ route('approval.index') }}" class="btn btn-outline-warning w-100 text-start py-2.5 px-2 px-sm-3 d-flex align-items-center quick-action-card h-100">
                                <div class="icon-box-shape icon-bg-amber me-2 me-sm-3 position-relative">
                                    <i class="bi bi-door-open-fill"></i>
                                </div>
                                <div class="text-truncate">
                                    <h6 class="mb-0 fw-bold text-truncate">Approval Lab</h6>
                                    <small class="text-muted text-truncate d-block">
                                        @if($pending_plp > 0)
                                            <span class="badge bg-warning text-dark px-1.5 py-0.5 rounded-pill">{{ $pending_plp }} Menunggu</span>
                                        @else
                                            Persetujuan Ruang
                                        @endif
                                    </small>
                                </div>
                            </a>
                        </div>

                        {{-- 2. Persetujuan Alat Lab --}}
                        <div class="col">
                            <a href="{{ route('peminjaman-alat.approval') }}" class="btn btn-outline-primary w-100 text-start py-2.5 px-2 px-sm-3 d-flex align-items-center quick-action-card h-100">
                                <div class="icon-box-shape icon-bg-purple me-2 me-sm-3 position-relative">
                                    <i class="bi bi-tools"></i>
                                </div>
                                <div class="text-truncate">
                                    <h6 class="mb-0 fw-bold text-truncate">Approval Alat</h6>
                                    <small class="text-muted text-truncate d-block">
                                        @if($pending_alat_plp > 0)
                                            <span class="badge bg-danger text-white px-1.5 py-0.5 rounded-pill">{{ $pending_alat_plp }} Menunggu</span>
                                        @else
                                            Persetujuan Alat
                                        @endif
                                    </small>
                                </div>
                            </a>
                        </div>

                        {{-- 3. Logbook Praktikum --}}
                        <div class="col">
                            <a href="{{ route('logbook.index') }}" class="btn btn-outline-info w-100 text-start py-2.5 px-2 px-sm-3 d-flex align-items-center quick-action-card h-100">
                                <div class="icon-box-shape icon-bg-blue me-2 me-sm-3">
                                    <i class="bi bi-journal-text"></i>
                                </div>
                                <div class="text-truncate">
                                    <h6 class="mb-0 fw-bold text-truncate">Logbook Praktikum</h6>
                                    <small class="text-muted text-truncate d-block">{{ $logbook_total_plp }} Buku Logbook</small>
                                </div>
                            </a>
                        </div>

                        {{-- 4. Jadwal Lab --}}
                        <div class="col">
                            <a href="{{ route('jadwal-lab.index') }}" class="btn btn-outline-success w-100 text-start py-2.5 px-2 px-sm-3 d-flex align-items-center quick-action-card h-100">
                                <div class="icon-box-shape icon-bg-teal me-2 me-sm-3">
                                    <i class="bi bi-calendar-week"></i>
                                </div>
                                <div class="text-truncate">
                                    <h6 class="mb-0 fw-bold text-truncate">Jadwal Lab</h6>
                                    <small class="text-muted text-truncate d-block">Kelola Jadwal Ruang</small>
                                </div>
                            </a>
                        </div>

                        {{-- 5. Daftar Inventaris (DIR) --}}
                        <div class="col">
                            <a href="{{ route('inventaris-ruangan.index') }}" class="btn btn-outline-primary w-100 text-start py-2.5 px-2 px-sm-3 d-flex align-items-center quick-action-card h-100">
                                <div class="icon-box-shape icon-bg-indigo me-2 me-sm-3">
                                    <i class="bi bi-box-seam-fill"></i>
                                </div>
                                <div class="text-truncate">
                                    <h6 class="mb-0 fw-bold text-truncate">Daftar Inventaris</h6>
                                    <small class="text-muted text-truncate d-none d-sm-block">DIR Ruang Lab</small>
                                    <small class="text-muted text-truncate d-sm-none d-block">DIR Ruangan</small>
                                </div>
                            </a>
                        </div>

                        {{-- 6. Master Inventaris --}}
                        <div class="col">
                            <a href="{{ route('inventaris.index') }}" class="btn btn-outline-secondary w-100 text-start py-2.5 px-2 px-sm-3 d-flex align-items-center quick-action-card h-100">
                                <div class="icon-box-shape icon-bg-purple me-2 me-sm-3">
                                    <i class="bi bi-boxes"></i>
                                </div>
                                <div class="text-truncate">
                                    <h6 class="mb-0 fw-bold text-truncate">Master Inventaris</h6>
                                    <small class="text-muted text-truncate d-block">Master Aset Barang</small>
                                </div>
                            </a>
                        </div>

                        {{-- 7. Monitoring Presensi --}}
                        <div class="col">
                            <a href="{{ route('presensi.monitoring') }}" class="btn btn-outline-success w-100 text-start py-2.5 px-2 px-sm-3 d-flex align-items-center quick-action-card h-100">
                                <div class="icon-box-shape icon-bg-green me-2 me-sm-3">
                                    <i class="bi bi-display-fill"></i>
                                </div>
                                <div class="text-truncate">
                                    <h6 class="mb-0 fw-bold text-truncate">Monitoring</h6>
                                    <small class="text-muted text-truncate d-block">Presensi Lab</small>
                                </div>
                            </a>
                        </div>

                        {{-- 8. Profil & TTD Digital --}}
                        <div class="col">
                            <a href="{{ route('profile.index') }}" class="btn btn-outline-secondary w-100 text-start py-2.5 px-2 px-sm-3 d-flex align-items-center quick-action-card h-100">
                                <div class="icon-box-shape icon-bg-amber me-2 me-sm-3">
                                    <i class="bi bi-pen-fill"></i>
                                </div>
                                <div class="text-truncate">
                                    <h6 class="mb-0 fw-bold text-truncate">Profil & TTD</h6>
                                    <small class="text-muted text-truncate d-block">Tanda Tangan Digital</small>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== PRAKTIKUM HARI INI (LOGBOOK PLP) ===== --}}
    <section class="row mb-4">
        <div class="col-12">
            <div class="card dashboard-section-card mb-0">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2 pt-3 pb-2 px-3 px-sm-4">
                    <div>
                        <h5 class="card-title fs-6 fs-sm-5 mb-0 fw-bold d-flex align-items-center flex-wrap gap-2">
                            <span><i class="bi bi-journal-bookmark-fill text-primary me-2"></i>Praktikum Hari Ini</span>
                            <span class="badge today-day-badge {{ $today_hari_name ? 'bg-primary' : 'bg-secondary' }}">
                                {{ $today_hari_name ?? 'Akhir Pekan' }}
                            </span>
                        </h5>
                        <small class="text-muted">Daftar buku logbook praktikum terjadwal hari ini pada laboratorium kelolaan Anda</small>
                    </div>
                    <a href="{{ route('logbook.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                        <i class="bi bi-journal-text me-1"></i>Kelola Logbook
                    </a>
                </div>
                <div class="card-body pt-2">
                    @if ($praktikum_hari_ini_plp->isNotEmpty())
                        <div class="row g-2 g-sm-3">
                            @foreach ($praktikum_hari_ini_plp as $book)
                                @php
                                    $entry = $book->today_entry;
                                    $statusBadgeClass = 'bg-secondary';
                                    $statusLabel = 'Belum Diisi (Minggu ke-' . $book->next_minggu_ke . ')';
                                    if ($entry) {
                                        [$statusBadgeClass, $statusLabel] = match ($entry->status) {
                                            \App\Models\LogbookPertemuan::STATUS_APPROVED => ['bg-success', 'Disetujui (Minggu ke-' . $entry->minggu_ke . ')'],
                                            \App\Models\LogbookPertemuan::STATUS_PENDING_DOSEN => ['bg-info text-dark', 'Menunggu TTD Dosen'],
                                            \App\Models\LogbookPertemuan::STATUS_REJECTED => ['bg-danger', 'Perlu Revisi'],
                                            default => ['bg-warning text-dark', 'Draft (Minggu ke-' . $entry->minggu_ke . ')'],
                                        };
                                    }
                                @endphp
                                <div class="col-12 col-md-6 col-xl-4">
                                    <div class="today-widget-item h-100 d-flex flex-column justify-content-between gap-2">
                                        <div>
                                            <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                                <span class="today-time-pill text-nowrap">
                                                    <i class="bi bi-clock me-1"></i>{{ $book->jam_default ?: 'Sesuai Jadwal' }}
                                                </span>
                                                <span class="badge today-room-pill">
                                                    {{ $book->lab->kode_lab ?? $book->lab->nama_lab ?? '-' }}
                                                </span>
                                            </div>
                                            <h6 class="fw-bold mb-1">{{ $book->nama_mk }}</h6>
                                            <div class="d-flex flex-wrap gap-1 mb-2">
                                                @if ($book->kelas)
                                                    <span class="badge today-meta-chip">{{ $book->kelas }}</span>
                                                @endif
                                                <span class="badge {{ $statusBadgeClass }}" style="font-size: 0.72rem;">{{ $statusLabel }}</span>
                                            </div>
                                            <div class="small today-subtext">
                                                <i class="bi bi-person-workspace me-1"></i>{{ $book->display_dosen_name }}
                                            </div>
                                        </div>
                                        <div class="pt-2 border-top">
                                            <a href="{{ route('logbook.show', $book->id) }}" class="btn btn-sm {{ $entry ? 'btn-outline-primary' : 'btn-primary' }} w-100">
                                                <i class="bi {{ $entry ? 'bi-eye' : 'bi-plus-circle' }} me-1"></i>
                                                {{ $entry ? 'Buka Pertemuan' : 'Isi Logbook Hari Ini' }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="today-empty-box text-center py-4 px-3">
                            <i class="bi bi-journal-check fs-3 text-muted d-block mb-1"></i>
                            <div class="fw-semibold">
                                @if (!$today_hari_name)
                                    Tidak ada jadwal praktikum di hari libur.
                                @else
                                    Tidak ada buku logbook praktikum terjadwal pada hari {{ $today_hari_name }}.
                                @endif
                            </div>
                            <small class="today-subtext">Gunakan halaman Logbook Praktikum untuk menyinkronkan jadwal aktif atau membuat buku baru.</small>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- ===== RINGKASAN LOGBOOK PRAKTIKUM PLP ===== --}}
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h6 class="mb-0 text-muted fw-bold d-flex align-items-center">
            <i class="bi bi-journal-text me-2 text-primary"></i>Ringkasan Logbook Praktikum Anda
        </h6>
        <a href="{{ route('logbook.index') }}" class="small fw-semibold text-decoration-none">
            Buka Logbook <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>

    <section class="row mb-3">
        <div class="col-6 col-lg-3 col-md-6 mb-3">
            <div class="card mb-0 h-100 dashboard-stat-card">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3">
                        <div class="dashboard-stat-icon icon-bg-gray">
                            <i class="bi bi-file-earmark-text"></i>
                        </div>
                        <div>
                            <h6 class="text-muted font-semibold stat-title mb-1">Draft Logbook</h6>
                            <h4 class="font-extrabold stat-val mb-0 dashboard-stat-number">{{ $logbook_draft_plp }}</h4>
                            <small class="text-muted" style="font-size: 0.7rem;">Belum diajukan</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3 col-md-6 mb-3">
            <div class="card mb-0 h-100 dashboard-stat-card {{ $logbook_rejected_plp > 0 ? 'highlight-pending-card' : '' }}">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3">
                        <div class="dashboard-stat-icon icon-bg-red">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                        </div>
                        <div>
                            <h6 class="text-muted font-semibold stat-title mb-1">Perlu Revisi</h6>
                            <h4 class="font-extrabold stat-val mb-0 dashboard-stat-number">{{ $logbook_rejected_plp }}</h4>
                            <small class="text-muted" style="font-size: 0.7rem;">Ditolak dosen</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3 col-md-6 mb-3">
            <div class="card mb-0 h-100 dashboard-stat-card">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3">
                        <div class="dashboard-stat-icon icon-bg-amber">
                            <i class="bi bi-hourglass-split"></i>
                        </div>
                        <div>
                            <h6 class="text-muted font-semibold stat-title mb-1">Menunggu TTD</h6>
                            <h4 class="font-extrabold stat-val mb-0 dashboard-stat-number">{{ $logbook_pending_plp }}</h4>
                            <small class="text-muted" style="font-size: 0.7rem;">Diajukan ke dosen</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3 col-md-6 mb-3">
            <div class="card mb-0 h-100 dashboard-stat-card">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3">
                        <div class="dashboard-stat-icon icon-bg-green">
                            <i class="bi bi-check-circle-fill"></i>
                        </div>
                        <div>
                            <h6 class="text-muted font-semibold stat-title mb-1">Disetujui Dosen</h6>
                            <h4 class="font-extrabold stat-val mb-0 dashboard-stat-number">{{ $logbook_approved_plp }}</h4>
                            <small class="text-muted" style="font-size: 0.7rem;">Pertemuan sah</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== KARTU STATISTIK SISTEM ===== --}}
    <h6 class="mb-3 text-muted fw-bold d-flex align-items-center">
        <i class="bi bi-speedometer2 me-2 text-primary"></i>Ringkasan Statistik Laboratorium & Peralatan
    </h6>

    {{-- BARIS 1: LAB KELOLAAN, ALAT TERLAMBAT & TOTAL PENGAJUAN --}}
    <section class="row mb-1">
        <div class="col-6 col-lg-3 col-md-6 mb-3">
            <div class="card mb-0 h-100 dashboard-stat-card">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3">
                        <div class="dashboard-stat-icon icon-bg-teal">
                            <i class="bi bi-building-gear"></i>
                        </div>
                        <div>
                            <h6 class="text-muted font-semibold stat-title mb-1">Lab Kelolaan Saya</h6>
                            <h4 class="font-extrabold stat-val mb-0 dashboard-stat-number">{{ $total_lab_plp }}</h4>
                            <small class="text-muted" style="font-size: 0.7rem;">Tanggung Jawab Anda</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3 col-md-6 mb-3">
            <div class="card mb-0 h-100 dashboard-stat-card {{ $alat_terlambat_plp > 0 ? 'highlight-danger-card' : '' }}">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3">
                        <div class="dashboard-stat-icon icon-bg-red">
                            <i class="bi bi-alarm-fill"></i>
                        </div>
                        <div>
                            <h6 class="text-muted font-semibold stat-title mb-1">Alat Terlambat</h6>
                            <h4 class="font-extrabold stat-val mb-0 dashboard-stat-number">{{ $alat_terlambat_plp }}</h4>
                            <small class="text-muted" style="font-size: 0.7rem;">Lewat Rencana Kembali</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3 col-md-6 mb-3">
            <div class="card mb-0 h-100 dashboard-stat-card">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3">
                        <div class="dashboard-stat-icon icon-bg-indigo">
                            <i class="bi bi-door-open-fill"></i>
                        </div>
                        <div>
                            <h6 class="text-muted font-semibold stat-title mb-1">Peminjaman Ruang</h6>
                            <h4 class="font-extrabold stat-val mb-0 dashboard-stat-number">{{ $total_peminjaman_by_plp }}</h4>
                            <small class="text-muted" style="font-size: 0.7rem;">Lab Kelolaan Anda</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3 col-md-6 mb-3">
            <div class="card mb-0 h-100 dashboard-stat-card">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3">
                        <div class="dashboard-stat-icon icon-bg-blue">
                            <i class="bi bi-tools"></i>
                        </div>
                        <div>
                            <h6 class="text-muted font-semibold stat-title mb-1">Peminjaman Alat</h6>
                            <h4 class="font-extrabold stat-val mb-0 dashboard-stat-number">{{ $total_alat_plp }}</h4>
                            <small class="text-muted" style="font-size: 0.7rem;">Inventaris & DIR</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- BARIS 2: ANTREAN PERSETUJUAN & STATUS OPERASIONAL --}}
    <section class="row mb-3">
        {{-- Pending Ruang Lab --}}
        <div class="col-6 col-lg-3 col-md-6 mb-3">
            <div class="card mb-0 h-100 dashboard-stat-card {{ $pending_plp > 0 ? 'highlight-pending-card' : '' }}">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3">
                        <div class="dashboard-stat-icon icon-bg-amber">
                            <i class="bi bi-hourglass-split"></i>
                        </div>
                        <div>
                            <h6 class="text-muted font-semibold stat-title mb-1">Pending Lab</h6>
                            <h4 class="font-extrabold stat-val mb-0 dashboard-stat-number">{{ $pending_plp }}</h4>
                            <small class="text-muted" style="font-size: 0.7rem;">Menunggu Approval</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Pending Alat Lab --}}
        <div class="col-6 col-lg-3 col-md-6 mb-3">
            <div class="card mb-0 h-100 dashboard-stat-card {{ $pending_alat_plp > 0 ? 'highlight-pending-card' : '' }}">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3">
                        <div class="dashboard-stat-icon icon-bg-red">
                            <i class="bi bi-wrench-adjustable-circle"></i>
                        </div>
                        <div>
                            <h6 class="text-muted font-semibold stat-title mb-1">Pending Alat</h6>
                            <h4 class="font-extrabold stat-val mb-0 dashboard-stat-number">{{ $pending_alat_plp }}</h4>
                            <small class="text-muted" style="font-size: 0.7rem;">Menunggu Approval</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Alat Sedang Dipinjam --}}
        <div class="col-6 col-lg-3 col-md-6 mb-3">
            <div class="card mb-0 h-100 dashboard-stat-card">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3">
                        <div class="dashboard-stat-icon icon-bg-blue">
                            <i class="bi bi-box-seam"></i>
                        </div>
                        <div>
                            <h6 class="text-muted font-semibold stat-title mb-1">Alat Dipinjam</h6>
                            <h4 class="font-extrabold stat-val mb-0 dashboard-stat-number">{{ $dipinjam_alat_plp }}</h4>
                            <small class="text-muted" style="font-size: 0.7rem;">Sedang Digunakan</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Total Selesai --}}
        <div class="col-6 col-lg-3 col-md-6 mb-3">
            <div class="card mb-0 h-100 dashboard-stat-card">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3">
                        <div class="dashboard-stat-icon icon-bg-green">
                            <i class="bi bi-check-circle-fill"></i>
                        </div>
                        <div>
                            <h6 class="text-muted font-semibold stat-title mb-1">Total Selesai</h6>
                            <h4 class="font-extrabold stat-val mb-0 dashboard-stat-number">{{ $selesai_plp + $selesai_alat_plp }}</h4>
                            <small class="text-muted" style="font-size: 0.7rem;">{{ $selesai_plp }} Lab &bull; {{ $selesai_alat_plp }} Alat</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if ($alat_terlambat_plp > 0)
        {{-- ===== DAFTAR ALAT TERLAMBAT DIKEMBALIKAN ===== --}}
        <section class="row mb-4">
            <div class="col-12">
                <div class="card mb-0 dashboard-section-card border border-danger">
                    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2 pt-3 pb-2">
                        <div>
                            <h5 class="card-title fs-6 fs-sm-5 mb-0 fw-bold text-danger d-flex align-items-center flex-wrap gap-2">
                                <span><i class="bi bi-alarm-fill me-2"></i>Alat Terlambat Dikembalikan</span>
                                <span class="badge bg-danger today-day-badge">{{ $alat_terlambat_plp }} Peminjaman</span>
                            </h5>
                            <small class="text-muted">Peminjaman berstatus sedang dipinjam yang melewati batas rencana pengembalian</small>
                        </div>
                        <a href="{{ route('peminjaman-alat.approval') }}" class="btn btn-sm btn-danger rounded-pill px-3">
                            <i class="bi bi-arrow-right me-1"></i>Tindak Lanjut
                        </a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                                <thead class="table-light">
                                    <tr>
                                        <th>Kode</th>
                                        <th>Mahasiswa</th>
                                        <th>Laboratorium</th>
                                        <th>Jumlah Item</th>
                                        <th>Batas Rencana Kembali</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($alat_terlambat_list_plp as $lateLoan)
                                        <tr>
                                            <td class="fw-bold font-monospace">{{ $lateLoan->kode_peminjaman }}</td>
                                            <td>
                                                <div class="fw-semibold">{{ $lateLoan->mahasiswa->nama_asli ?? '-' }}</div>
                                                <small class="text-muted">{{ $lateLoan->mahasiswa->nrp ?? '-' }}</small>
                                            </td>
                                            <td>{{ $lateLoan->lab->nama_lab ?? '-' }}</td>
                                            <td>{{ $lateLoan->details->count() }} item</td>
                                            <td>
                                                <div class="fw-semibold text-danger">
                                                    {{ $lateLoan->rencana_kembali?->format('d/m/Y H:i') ?? '-' }} WIB
                                                </div>
                                                <small class="text-muted">
                                                    {{ $lateLoan->rencana_kembali?->locale('id')->diffForHumans() }}
                                                </small>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- ===== BARIS GRAFIK ===== --}}
    <section class="row mb-3">
        <div class="col-12">
            <div class="card mb-0 dashboard-section-card">
                <div class="card-header pt-3 pb-0">
                    <h5 class="card-title fs-6 fs-sm-5 mb-0 fw-bold">Peminjaman per Laboratorium</h5>
                </div>
                <div class="card-body">
                    <div id="chart-peminjaman-dosen"></div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== BARIS 2: DAFTAR LAB + PENGAJUAN TERBARU ===== --}}
    <section class="row">
        {{-- Daftar Laboratorium --}}
        <div class="col-12 col-lg-5 mb-3">
            <div class="card mb-0 h-100 dashboard-section-card">
                <div class="card-header pt-3 pb-2">
                    <h5 class="card-title fs-6 fs-sm-5 mb-0 fw-bold">Informasi Laboratorium</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Lab</th>
                                    <th>Lokasi</th>
                                    <th>Kalab</th>
                                    <th>PLP</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($lab_managers as $lm)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <span class="fw-semibold">{{ $lm->lab->nama_lab ?? '-' }}</span><br>
                                            <small class="text-muted">{{ $lm->lab->kode_lab ?? '' }}</small>
                                        </td>
                                        <td><small class="text-muted">{{ $lm->lab->lokasi ?? '-' }}</small></td>
                                        <td><small>{{ $lm->kalab->full_name ?? '-' }}</small></td>
                                        <td><small>{{ $lm->plp->full_name ?? '-' }}</small></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-3">Belum ada data laboratorium.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Pengajuan Terbaru dengan Dual Tabs (Ruang Lab vs Alat Lab) --}}
        <div class="col-12 col-lg-7 mb-3">
            <div class="card mb-0 h-100 dashboard-section-card">
                <div class="card-header d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center pt-3 pb-2 gap-2">
                    <h5 class="card-title fs-6 fs-sm-5 mb-0 fw-bold">Pengajuan Terbaru di Lab Anda</h5>
                    <ul class="nav nav-pills nav-pills-custom" id="recentLoanTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active py-1 px-3 rounded-pill fw-semibold small"
                                id="tab-recent-lab-btn" data-bs-toggle="pill" data-bs-target="#tab-recent-lab" type="button" role="tab"
                                aria-controls="tab-recent-lab" aria-selected="true">
                                <i class="bi bi-door-open me-1"></i> Ruang Lab
                            </button>
                        </li>
                        <li class="nav-item ms-1" role="presentation">
                            <button class="nav-link py-1 px-3 rounded-pill fw-semibold small"
                                id="tab-recent-alat-btn" data-bs-toggle="pill" data-bs-target="#tab-recent-alat" type="button" role="tab"
                                aria-controls="tab-recent-alat" aria-selected="false">
                                <i class="bi bi-tools me-1"></i> Alat Lab
                                @if($pending_alat_plp > 0)
                                    <span class="badge bg-danger ms-1 rounded-pill" style="font-size: 0.65rem;">{{ $pending_alat_plp }}</span>
                                @endif
                            </button>
                        </li>
                    </ul>
                </div>
                <div class="card-body p-0">
                    <div class="tab-content" id="recentLoanTabContent">
                        {{-- TAB: TERBARU RUANG LAB --}}
                        <div class="tab-pane fade show active" id="tab-recent-lab" role="tabpanel" aria-labelledby="tab-recent-lab-btn">
                            <div class="p-2 px-3 border-bottom d-flex justify-content-between align-items-center bg-body-tertiary">
                                <small class="text-muted fw-semibold">5 Pengajuan Ruang Lab Terakhir</small>
                                <a href="{{ route('approval.index') }}" class="btn btn-sm btn-primary rounded-pill px-3 py-0" style="font-size: 0.8rem;">
                                    Kelola Semua <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0" style="font-size: 0.88rem;">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Mahasiswa</th>
                                            <th>Laboratorium</th>
                                            <th>Waktu Mulai</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($pengajuan_terbaru_plp as $item)
                                            <tr>
                                                <td>
                                                    <span class="fw-semibold text-truncate d-inline-block" style="max-width: 140px;">{{ $item->mahasiswa->full_name ?? '-' }}</span>
                                                </td>
                                                <td><small>{{ $item->lab->nama_lab ?? '-' }}</small></td>
                                                <td>
                                                    <small>{{ $item->waktu_mulai ? $item->waktu_mulai->format('d/m/Y') : '-' }}</small><br>
                                                    <small class="text-muted">{{ $item->waktu_mulai ? $item->waktu_mulai->format('H:i') : '' }}</small>
                                                </td>
                                                <td>
                                                    @if ($item->status == 'pending_plp')
                                                        <span class="badge bg-warning text-dark">Menunggu PLP</span>
                                                    @elseif ($item->status == 'pending_kalab')
                                                        <span class="badge bg-info">Menunggu Kalab</span>
                                                    @elseif ($item->status == 'disetujui')
                                                        <span class="badge bg-success">Disetujui</span>
                                                    @elseif ($item->status == 'ditolak')
                                                        <span class="badge bg-danger">Ditolak</span>
                                                    @elseif ($item->status == 'kadaluarsa')
                                                        <span class="badge bg-secondary">Kadaluarsa</span>
                                                    @elseif ($item->status == 'dibatalkan')
                                                        <span class="badge bg-danger">Dibatalkan Sistem</span>
                                                    @elseif ($item->status == 'selesai')
                                                        <span class="badge bg-success">Selesai</span>
                                                    @elseif ($item->status == 'dibatalkan_mahasiswa')
                                                        <span class="badge bg-danger">Dibatalkan Mahasiswa</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center text-muted py-3">Belum ada pengajuan peminjaman ruang lab.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- TAB: TERBARU ALAT LAB --}}
                        <div class="tab-pane fade" id="tab-recent-alat" role="tabpanel" aria-labelledby="tab-recent-alat-btn">
                            <div class="p-2 px-3 border-bottom d-flex justify-content-between align-items-center bg-body-tertiary">
                                <small class="text-muted fw-semibold">5 Pengajuan Alat Lab Terakhir</small>
                                <a href="{{ route('peminjaman-alat.approval') }}" class="btn btn-sm btn-primary rounded-pill px-3 py-0" style="font-size: 0.8rem;">
                                    Kelola Semua <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0" style="font-size: 0.88rem;">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Mahasiswa</th>
                                            <th>Laboratorium</th>
                                            <th>Rincian Alat</th>
                                            <th>Jadwal Pinjam</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($pengajuan_alat_terbaru_plp as $alatItem)
                                            <tr>
                                                <td>
                                                    <span class="fw-semibold text-truncate d-inline-block" style="max-width: 130px;">
                                                        {{ $alatItem->mahasiswa->nama_asli ?? ($alatItem->mahasiswa->full_name ?? '-') }}
                                                    </span><br>
                                                    <small class="text-muted">{{ $alatItem->kode_peminjaman }}</small>
                                                </td>
                                                <td><small>{{ $alatItem->lab->nama_lab ?? '-' }}</small></td>
                                                <td>
                                                    <ul class="list-unstyled mb-0" style="font-size: 0.8rem;">
                                                        @foreach ($alatItem->details->take(2) as $d)
                                                            <li>• {{ $d->nama_alat }} (<strong>{{ $d->jumlah }} {{ $d->satuan }}</strong>)</li>
                                                        @endforeach
                                                        @if ($alatItem->details->count() > 2)
                                                            <li class="text-muted fst-italic">+{{ $alatItem->details->count() - 2 }} alat lainnya</li>
                                                        @endif
                                                    </ul>
                                                </td>
                                                <td>
                                                    <small>{{ $alatItem->waktu_pinjam ? $alatItem->waktu_pinjam->format('d/m/Y') : '-' }}</small><br>
                                                    <small class="text-muted">Kembali: {{ $alatItem->rencana_kembali ? $alatItem->rencana_kembali->format('d/m/Y') : '-' }}</small>
                                                </td>
                                                <td>
                                                    {!! $alatItem->status_badge !!}
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center text-muted py-3">Belum ada pengajuan peminjaman alat lab.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
    @include('pages.dashboards.partials.compact-hero-clock-script')
    <script>
        // Grafik Bar: Jumlah Peminjaman per Laboratorium
        const labNames = @json($peminjaman_per_lab->pluck('nama_lab'));
        const labCounts = @json($peminjaman_per_lab->pluck('peminjaman_labs_count'));

        const chartBar = new ApexCharts(document.querySelector('#chart-peminjaman-dosen'), {
            series: [{
                name: 'Jumlah Peminjaman Ruang',
                data: labCounts,
            }],
            chart: {
                type: 'bar',
                height: 250,
                toolbar: {
                    show: false
                },
            },
            colors: ['#4f46e5'],
            plotOptions: {
                bar: {
                    borderRadius: 6,
                    columnWidth: '50%',
                },
            },
            xaxis: {
                categories: labNames,
                labels: {
                    style: {
                        fontSize: '11px'
                    }
                },
            },
            yaxis: {
                min: 0,
                tickAmount: 4,
            },
            dataLabels: {
                enabled: false
            },
            tooltip: {
                y: {
                    formatter: val => val + ' pengajuan'
                }
            },
            grid: {
                borderColor: '#f1f1f1'
            },
        });
        chartBar.render();
    </script>
@endsection
