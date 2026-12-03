@extends('layouts.app')

@section('styles')
    @include('pages.dashboards.partials.compact-hero-styles')
    <style>
        /* Refined Satpam Panels & Surfaces */
        .satpam-panel {
            background: var(--bs-card-bg, #ffffff);
            border: 1px solid rgba(15, 23, 42, 0.08);
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }

        .satpam-panel .card-header {
            background: transparent;
            border-bottom: 0;
        }

        [data-bs-theme="dark"] .satpam-panel {
            background-color: #1b1e2c;
            border-color: rgba(255, 255, 255, 0.08);
            box-shadow: none;
        }

        /* Centered Icon Boxes & Color Tokens */
        .satpam-stat-icon,
        .satpam-heading-icon,
        .satpam-avatar-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            line-height: 1;
        }

        .satpam-stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            font-size: 1.15rem;
        }

        .satpam-heading-icon {
            width: 24px;
            height: 24px;
            border-radius: 7px;
            font-size: 0.8rem;
        }

        .satpam-avatar-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            font-size: 1.05rem;
        }

        .satpam-stat-icon .bi,
        .satpam-heading-icon .bi,
        .satpam-avatar-icon .bi,
        .satpam-empty-box .bi {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            line-height: 1;
        }

        .satpam-stat-icon .bi::before,
        .satpam-heading-icon .bi::before,
        .satpam-avatar-icon .bi::before,
        .satpam-empty-box .bi::before {
            vertical-align: 0 !important;
            line-height: 1;
        }

        .icon-bg-amber  { background-color: #fef3c7; color: #d97706; border: 1px solid rgba(217, 119, 6, 0.18); }
        .icon-bg-purple { background-color: #f3e8ff; color: #7c3aed; border: 1px solid rgba(124, 58, 237, 0.18); }
        .icon-bg-blue   { background-color: #e0f2fe; color: #0284c7; border: 1px solid rgba(2, 132, 199, 0.18); }
        .icon-bg-teal   { background-color: #ccfbf1; color: #0d9488; border: 1px solid rgba(13, 148, 136, 0.18); }
        .icon-bg-indigo { background-color: #e0e7ff; color: #435ebe; border: 1px solid rgba(67, 94, 190, 0.18); }
        .icon-bg-green  { background-color: #dcfce7; color: #16a34a; border: 1px solid rgba(22, 163, 74, 0.18); }
        .icon-bg-red    { background-color: #fee2e2; color: #dc2626; border: 1px solid rgba(220, 38, 38, 0.18); }
        .icon-bg-gray   { background-color: #f1f5f9; color: #475569; border: 1px solid rgba(71, 85, 105, 0.16); }

        [data-bs-theme="dark"] .icon-bg-amber  { background-color: rgba(245, 158, 11, 0.14); color: #fbbf24; border-color: rgba(251, 191, 36, 0.26); }
        [data-bs-theme="dark"] .icon-bg-purple { background-color: rgba(139, 92, 246, 0.15); color: #a78bfa; border-color: rgba(167, 139, 250, 0.26); }
        [data-bs-theme="dark"] .icon-bg-blue   { background-color: rgba(14, 165, 233, 0.14); color: #38bdf8; border-color: rgba(56, 189, 248, 0.25); }
        [data-bs-theme="dark"] .icon-bg-teal   { background-color: rgba(20, 184, 166, 0.14); color: #2dd4bf; border-color: rgba(45, 212, 191, 0.25); }
        [data-bs-theme="dark"] .icon-bg-indigo { background-color: rgba(99, 102, 241, 0.16); color: #818cf8; border-color: rgba(129, 140, 248, 0.28); }
        [data-bs-theme="dark"] .icon-bg-green  { background-color: rgba(16, 185, 129, 0.14); color: #34d399; border-color: rgba(52, 211, 153, 0.25); }
        [data-bs-theme="dark"] .icon-bg-red    { background-color: rgba(239, 68, 68, 0.15); color: #f87171; border-color: rgba(248, 113, 113, 0.28); }
        [data-bs-theme="dark"] .icon-bg-gray   { background-color: rgba(148, 163, 184, 0.13); color: #94a3b8; border-color: rgba(148, 163, 184, 0.22); }

        /* Section Headings */
        .satpam-section-heading {
            font-size: 0.92rem;
            font-weight: 700;
            color: var(--bs-body-color);
            margin-bottom: 0;
        }

        [data-bs-theme="dark"] .satpam-section-heading {
            color: #e2e8f0;
        }

        /* Compact Stat Cards */
        .satpam-stat-card {
            background: var(--bs-card-bg, #ffffff);
            border: 1px solid rgba(15, 23, 42, 0.08);
            border-radius: 14px;
            padding: 0.95rem 1.05rem;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
            transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .satpam-stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
        }

        [data-bs-theme="dark"] .satpam-stat-card {
            background-color: #1b1e2c;
            border-color: rgba(255, 255, 255, 0.08);
            box-shadow: none;
        }

        [data-bs-theme="dark"] .satpam-stat-card:hover {
            border-color: rgba(255, 255, 255, 0.16);
            box-shadow: none;
        }

        .satpam-stat-card.is-warning {
            border-color: rgba(217, 119, 6, 0.45);
            background-color: #fffdf5;
        }

        .satpam-stat-card.is-warning .satpam-stat-value {
            color: #d97706 !important;
        }

        [data-bs-theme="dark"] .satpam-stat-card.is-warning {
            border-color: rgba(251, 191, 36, 0.42);
            background-color: rgba(245, 158, 11, 0.06);
        }

        [data-bs-theme="dark"] .satpam-stat-card.is-warning .satpam-stat-value {
            color: #fbbf24 !important;
        }

        .satpam-stat-body {
            min-width: 0;
            flex: 1 1 auto;
        }

        .satpam-stat-label {
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--bs-secondary-color, #64748b);
            line-height: 1.25;
        }

        .satpam-stat-value {
            font-size: 1.4rem;
            font-weight: 800;
            line-height: 1.15;
            color: var(--bs-body-color);
        }

        .satpam-stat-sub {
            font-size: 0.71rem;
            color: var(--bs-secondary-color, #64748b);
            line-height: 1.25;
        }

        [data-bs-theme="dark"] .satpam-stat-label,
        [data-bs-theme="dark"] .satpam-stat-sub {
            color: #94a3b8;
        }

        [data-bs-theme="dark"] .satpam-stat-value {
            color: #f8fafc;
        }

        /* Sub-bar & Clean Tables */
        .satpam-subbar {
            min-height: 44px;
            padding: 0.5rem 1.25rem;
            border-top: 1px solid rgba(15, 23, 42, 0.06);
            border-bottom: 1px solid rgba(15, 23, 42, 0.06);
            background-color: rgba(15, 23, 42, 0.02);
        }

        [data-bs-theme="dark"] .satpam-subbar {
            border-top-color: rgba(255, 255, 255, 0.06);
            border-bottom-color: rgba(255, 255, 255, 0.06);
            background-color: rgba(255, 255, 255, 0.015);
        }

        .satpam-table {
            font-size: 0.85rem;
        }

        .satpam-table thead th {
            background: transparent !important;
            color: var(--bs-secondary-color, #64748b) !important;
            font-size: 0.78rem;
            font-weight: 600;
            padding: 0.7rem 1.15rem;
            border-bottom: 1px solid rgba(15, 23, 42, 0.07) !important;
            white-space: nowrap;
        }

        .satpam-table tbody td {
            padding: 0.78rem 1.15rem;
            border-color: rgba(15, 23, 42, 0.06);
        }

        [data-bs-theme="dark"] .satpam-table {
            color: #e2e8f0;
            border-color: rgba(255, 255, 255, 0.06);
        }

        [data-bs-theme="dark"] .satpam-table thead th {
            color: #94a3b8 !important;
            border-bottom-color: rgba(255, 255, 255, 0.08) !important;
        }

        [data-bs-theme="dark"] .satpam-table tbody td {
            border-color: rgba(255, 255, 255, 0.06);
        }

        /* Nested List Item Cards */
        .satpam-list-item {
            background-color: #f8fafc;
            border: 1px solid rgba(15, 23, 42, 0.07);
            border-radius: 12px;
            padding: 0.8rem 0.9rem;
            margin-bottom: 0.6rem;
        }

        .satpam-list-item:last-child {
            margin-bottom: 0;
        }

        [data-bs-theme="dark"] .satpam-list-item {
            background-color: rgba(255, 255, 255, 0.025);
            border-color: rgba(255, 255, 255, 0.08);
        }

        /* Empty States & Charts */
        .satpam-empty-box {
            border: 1px dashed #cbd5e1;
            border-radius: 12px;
            background-color: #f8fafc;
        }

        [data-bs-theme="dark"] .satpam-empty-box {
            background-color: rgba(255, 255, 255, 0.018);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .satpam-chart-empty {
            min-height: 170px;
            width: 100%;
            border-top: 1px solid rgba(15, 23, 42, 0.08);
            border-bottom: 1px solid rgba(15, 23, 42, 0.08);
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 1.5rem 1rem;
        }

        [data-bs-theme="dark"] .satpam-chart-empty {
            border-top-color: rgba(255, 255, 255, 0.08);
            border-bottom-color: rgba(255, 255, 255, 0.08);
        }

        #chart-tren-satpam,
        #chart-status-satpam,
        #chart-presensi-per-lab {
            min-width: 0;
        }

        .satpam-pill-badge {
            background-color: rgba(var(--bs-primary-rgb), 0.12);
            color: var(--bs-primary, #435ebe);
            border: 1px solid rgba(var(--bs-primary-rgb), 0.25);
            font-weight: 600;
            font-size: 0.74rem;
        }

        [data-bs-theme="dark"] .satpam-pill-badge {
            background-color: rgba(99, 102, 241, 0.22);
            color: #bfdbfe !important;
            border-color: rgba(147, 197, 253, 0.34);
        }

        /* Mobile Card Lists for Data Tables (< 768px) */
        .satpam-mobile-item {
            padding: 0.85rem 1rem;
            border-bottom: 1px solid rgba(15, 23, 42, 0.07);
        }

        .satpam-mobile-item:last-child {
            border-bottom: 0;
        }

        [data-bs-theme="dark"] .satpam-mobile-item {
            border-bottom-color: rgba(255, 255, 255, 0.07);
        }

        .satpam-mobile-num {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 24px;
            height: 24px;
            padding: 0 0.4rem;
            border-radius: 7px;
            font-size: 0.72rem;
            font-weight: 700;
            background-color: rgba(var(--bs-primary-rgb), 0.12);
            color: var(--bs-primary, #435ebe);
            flex-shrink: 0;
        }

        [data-bs-theme="dark"] .satpam-mobile-num {
            background-color: rgba(99, 102, 241, 0.22);
            color: #c7d2fe;
        }

        .satpam-mobile-title {
            font-size: 0.86rem;
            font-weight: 700;
            color: var(--bs-body-color);
            line-height: 1.3;
        }

        [data-bs-theme="dark"] .satpam-mobile-title {
            color: #f1f5f9;
        }

        .satpam-mobile-meta {
            font-size: 0.76rem;
            color: var(--bs-secondary-color, #64748b);
            line-height: 1.35;
        }

        [data-bs-theme="dark"] .satpam-mobile-meta {
            color: #94a3b8;
        }

        @media (min-width: 1200px) {
            .satpam-pair-header {
                min-height: 54px;
            }
        }

        @media (max-width: 575.98px) {
            .satpam-section {
                margin-bottom: 1rem !important;
            }

            .satpam-panel {
                border-radius: 14px;
            }

            .satpam-section-heading {
                font-size: 0.86rem;
            }

            .satpam-stat-card {
                display: grid !important;
                grid-template-columns: auto minmax(0, 1fr);
                column-gap: 0.65rem;
                row-gap: 0.14rem;
                align-items: center;
                padding: 0.85rem 0.88rem;
                border-radius: 13px;
            }

            .satpam-stat-body {
                display: contents;
            }

            .satpam-stat-icon {
                grid-column: 1;
                grid-row: 1;
                width: 36px;
                height: 36px;
                font-size: 1rem;
                border-radius: 10px;
            }

            .satpam-stat-value {
                grid-column: 2;
                grid-row: 1;
                font-size: 1.38rem;
                line-height: 1.1;
            }

            .satpam-stat-label {
                grid-column: 1 / -1;
                grid-row: 2;
                margin-top: 0.35rem;
                font-size: 0.77rem;
                white-space: normal !important;
                overflow: visible !important;
                text-overflow: clip !important;
            }

            .satpam-stat-sub {
                grid-column: 1 / -1;
                grid-row: 3;
                font-size: 0.7rem;
                white-space: normal !important;
                overflow: visible !important;
                text-overflow: clip !important;
            }

            .satpam-subbar {
                flex-wrap: wrap;
                row-gap: 0.45rem;
                padding: 0.6rem 0.95rem;
            }

            .satpam-table thead th,
            .satpam-table tbody td {
                padding: 0.65rem 0.9rem;
            }

            .satpam-chart-empty {
                min-height: 115px;
                padding: 1.1rem 0.85rem;
            }
        }
    </style>
@endsection

@section('content')
    @php
        $nowHero = \Carbon\Carbon::now('Asia/Jakarta')->locale('id');
        $hasTrenSatpamData = collect($tren_satpam_masuk ?? [])->sum() + collect($tren_satpam_keluar ?? [])->sum() > 0;
        $statusSatpamTotal = ($status_satpam_chart['didalam'] ?? 0)
            + ($status_satpam_chart['selesai'] ?? 0)
            + ($status_satpam_chart['menunggu'] ?? 0)
            + ($status_satpam_chart['belum_hadir'] ?? 0);
        $hasPresensiPerLabData = $presensi_per_lab->sum('presensi_count') > 0;
    @endphp

    {{-- ===== HEADER SELAMAT DATANG ===== --}}
    <div class="hero-banner satpam-section mb-4">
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
                        <span class="hero-role-badge">Petugas Keamanan</span>
                    </div>
                    <h4 class="hero-greeting">
                        Halo, {{ $user->nama_asli ?? $user->full_name }}
                    </h4>
                </div>
                <p class="hero-subtitle">
                    Pantau kehadiran lab dan konfirmasi presensi masuk/keluar mahasiswa secara real-time.
                </p>
            </div>

            <div class="hero-cta-wrap">
                <a href="{{ route('satpam.presensi') }}" class="btn btn-primary hero-cta-btn">
                    <i class="bi bi-person-check-fill"></i>
                    <span>Konfirmasi Presensi</span>
                    @if ($presensi_menunggu > 0)
                        <span class="badge bg-warning text-dark rounded-pill">{{ $presensi_menunggu }}</span>
                    @endif
                </a>
            </div>
        </div>
    </div>

    {{-- ===== BARIS 1: KARTU STATISTIK OPERASIONAL PRESENSI ===== --}}
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <h6 class="satpam-section-heading d-flex align-items-center gap-2">
            <span class="satpam-heading-icon icon-bg-indigo">
                <i class="bi bi-shield-check"></i>
            </span>
            <span>Ringkasan Operasional Presensi</span>
        </h6>
    </div>

    <section class="row g-2 g-sm-3 satpam-section mb-4">
        {{-- Presensi Masuk Hari Ini --}}
        <div class="col-6 col-lg-3">
            <div class="satpam-stat-card h-100 d-flex align-items-center gap-2 gap-sm-3">
                <div class="satpam-stat-icon icon-bg-blue">
                    <i class="bi bi-person-check"></i>
                </div>
                <div class="satpam-stat-body min-w-0">
                    <div class="satpam-stat-label text-truncate">Presensi Masuk Hari Ini</div>
                    <div class="satpam-stat-value">{{ $presensi_hari_ini }}</div>
                    <div class="satpam-stat-sub text-truncate">Dari {{ $total_jadwal_hari_ini }} jadwal hari ini</div>
                </div>
            </div>
        </div>

        {{-- Menunggu Konfirmasi --}}
        <div class="col-6 col-lg-3">
            <div class="satpam-stat-card h-100 d-flex align-items-center gap-2 gap-sm-3 {{ $presensi_menunggu > 0 ? 'is-warning' : '' }}">
                <div class="satpam-stat-icon icon-bg-amber">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <div class="satpam-stat-body min-w-0">
                    <div class="satpam-stat-label text-truncate">Menunggu Konfirmasi</div>
                    <div class="satpam-stat-value">{{ $presensi_menunggu }}</div>
                    <div class="satpam-stat-sub text-truncate">
                        @if ($presensi_menunggu > 0)
                            <span class="text-warning fw-semibold">Perlu tindakan segera</span>
                        @else
                            <span class="text-success fw-medium">Semua terverifikasi</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Mahasiswa di Dalam Lab --}}
        <div class="col-6 col-lg-3">
            <div class="satpam-stat-card h-100 d-flex align-items-center gap-2 gap-sm-3">
                <div class="satpam-stat-icon icon-bg-green">
                    <i class="bi bi-door-open"></i>
                </div>
                <div class="satpam-stat-body min-w-0">
                    <div class="satpam-stat-label text-truncate">Mahasiswa di Dalam Lab</div>
                    <div class="satpam-stat-value">{{ $mahasiswa_didalam }}</div>
                    <div class="satpam-stat-sub text-truncate">Aktif di ruangan saat ini</div>
                </div>
            </div>
        </div>

        {{-- Lab Sedang Digunakan --}}
        <div class="col-6 col-lg-3">
            <div class="satpam-stat-card h-100 d-flex align-items-center gap-2 gap-sm-3">
                <div class="satpam-stat-icon icon-bg-purple">
                    <i class="bi bi-building-check"></i>
                </div>
                <div class="satpam-stat-body min-w-0">
                    <div class="satpam-stat-label text-truncate">Lab Sedang Digunakan</div>
                    <div class="satpam-stat-value">{{ $lab_digunakan_count }}</div>
                    <div class="satpam-stat-sub text-truncate">Dari {{ $labs->count() }} lab terdaftar</div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== BARIS 2: STATISTIK KONFIRMASI SAYA ===== --}}
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <h6 class="satpam-section-heading d-flex align-items-center gap-2">
            <span class="satpam-heading-icon icon-bg-teal">
                <i class="bi bi-person-badge"></i>
            </span>
            <span>Statistik Konfirmasi Saya</span>
        </h6>
    </div>

    <section class="row g-2 g-sm-3 satpam-section mb-4">
        <div class="col-6 col-lg-3">
            <div class="satpam-stat-card h-100 d-flex align-items-center gap-2 gap-sm-3">
                <div class="satpam-stat-icon icon-bg-indigo">
                    <i class="bi bi-check2-circle"></i>
                </div>
                <div class="satpam-stat-body min-w-0">
                    <div class="satpam-stat-label text-truncate">Total Konfirmasi Saya</div>
                    <div class="satpam-stat-value">{{ $total_konfirmasi_saya }}</div>
                    <div class="satpam-stat-sub text-truncate">Akumulasi seluruh verifikasi</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="satpam-stat-card h-100 d-flex align-items-center gap-2 gap-sm-3">
                <div class="satpam-stat-icon icon-bg-blue">
                    <i class="bi bi-box-arrow-in-right"></i>
                </div>
                <div class="satpam-stat-body min-w-0">
                    <div class="satpam-stat-label text-truncate">Konfirmasi Masuk</div>
                    <div class="satpam-stat-value">{{ $konfirmasi_masuk_saya }}</div>
                    <div class="satpam-stat-sub text-truncate">Izin masuk diverifikasi</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="satpam-stat-card h-100 d-flex align-items-center gap-2 gap-sm-3">
                <div class="satpam-stat-icon icon-bg-red">
                    <i class="bi bi-box-arrow-left"></i>
                </div>
                <div class="satpam-stat-body min-w-0">
                    <div class="satpam-stat-label text-truncate">Konfirmasi Keluar</div>
                    <div class="satpam-stat-value">{{ $konfirmasi_keluar_saya }}</div>
                    <div class="satpam-stat-sub text-truncate">Izin keluar diverifikasi</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="satpam-stat-card h-100 d-flex align-items-center gap-2 gap-sm-3">
                <div class="satpam-stat-icon icon-bg-green">
                    <i class="bi bi-calendar2-day"></i>
                </div>
                <div class="satpam-stat-body min-w-0">
                    <div class="satpam-stat-label text-truncate">Konfirmasi Hari Ini</div>
                    <div class="satpam-stat-value">{{ $konfirmasi_saya_hari_ini }}</div>
                    <div class="satpam-stat-sub text-truncate">Aktivitas shift hari ini</div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== BARIS 3: PRESENSI MENUNGGU + MAHASISWA DI DALAM ===== --}}
    <section class="row g-3 satpam-section mb-4">
        {{-- Presensi Menunggu Konfirmasi --}}
        <div class="col-12 col-xl-7">
            <div class="card satpam-panel mb-0 h-100">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2 pt-3 pb-2 px-3 px-sm-4 satpam-pair-header">
                    <h5 class="satpam-section-heading d-flex align-items-center flex-wrap gap-2">
                        <span class="satpam-heading-icon icon-bg-amber">
                            <i class="bi bi-hourglass-split"></i>
                        </span>
                        <span>Presensi Menunggu Konfirmasi</span>
                        @if ($presensi_menunggu > 0)
                            <span class="badge bg-warning text-dark rounded-pill">{{ $presensi_menunggu }} Menunggu</span>
                        @endif
                    </h5>
                </div>
                <div class="satpam-subbar d-flex justify-content-between align-items-center gap-2">
                    <small class="text-muted fw-semibold">Antrean verifikasi masuk &amp; keluar</small>
                    <a href="{{ route('satpam.presensi') }}" class="btn btn-sm btn-primary rounded-pill px-3 py-1 text-nowrap" style="font-size: 0.78rem;">
                        Kelola Semua <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="card-body p-0">
                    @if ($presensi_list_menunggu->count() > 0)
                        <div class="d-none d-md-block">
                            <div class="table-responsive">
                                <table class="table satpam-table table-hover align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>Mahasiswa</th>
                                            <th>Laboratorium</th>
                                            <th>Jenis</th>
                                            <th>Waktu</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($presensi_list_menunggu as $presensi)
                                            @php
                                                $labNama = $presensi->peminjamanLab?->lab?->nama_lab ?? '-';
                                                $labKode = $presensi->peminjamanLab?->lab?->kode_lab;
                                                $labDisplay = $labKode ? "{$labNama} ({$labKode})" : $labNama;
                                                $canConfirm = (auth()->user()->id === $presensi->satpamMasuk?->id &&
                                                    $presensi->status_presensi === 'menunggu_konfirmasi_masuk') ||
                                                    (auth()->user()->id === $presensi->satpamKeluar?->id &&
                                                        $presensi->status_presensi === 'menunggu_konfirmasi_keluar');
                                            @endphp
                                            <tr>
                                                <td>
                                                    <span class="fw-semibold">{{ $presensi->mahasiswa->full_name ?? '-' }}</span><br>
                                                    <small class="text-muted">{{ $presensi->mahasiswa->email ?? '' }}</small>
                                                </td>
                                                <td><small class="fw-medium">{{ $labDisplay }}</small></td>
                                                <td>
                                                    @if ($presensi->status_presensi === 'menunggu_konfirmasi_masuk')
                                                        <span class="badge bg-primary">Masuk</span>
                                                    @else
                                                        <span class="badge bg-warning text-dark">Keluar</span>
                                                    @endif
                                                </td>
                                                <td><small>{{ $presensi->created_at?->format('H:i') ?? '-' }} WIB</small></td>
                                                <td>
                                                    @if ($canConfirm)
                                                        <a href="{{ route('satpam.presensi') }}"
                                                            class="btn btn-sm btn-success rounded-pill px-3 text-nowrap">
                                                            <i class="bi bi-check-circle me-1"></i>Konfirmasi
                                                        </a>
                                                    @else
                                                        <span class="text-muted small">Bukan giliran Anda</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="d-md-none satpam-mobile-list">
                            @foreach ($presensi_list_menunggu as $presensi)
                                @php
                                    $labNama = $presensi->peminjamanLab?->lab?->nama_lab ?? '-';
                                    $labKode = $presensi->peminjamanLab?->lab?->kode_lab;
                                    $labDisplay = $labKode ? "{$labNama} ({$labKode})" : $labNama;
                                    $canConfirm = (auth()->user()->id === $presensi->satpamMasuk?->id &&
                                        $presensi->status_presensi === 'menunggu_konfirmasi_masuk') ||
                                        (auth()->user()->id === $presensi->satpamKeluar?->id &&
                                            $presensi->status_presensi === 'menunggu_konfirmasi_keluar');
                                @endphp
                                <div class="satpam-mobile-item">
                                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                        <div class="min-w-0">
                                            <div class="satpam-mobile-title">{{ $presensi->mahasiswa->full_name ?? '-' }}</div>
                                            @if (!empty($presensi->mahasiswa?->email))
                                                <div class="satpam-mobile-meta">{{ $presensi->mahasiswa->email }}</div>
                                            @endif
                                        </div>
                                        <div class="flex-shrink-0">
                                            @if ($presensi->status_presensi === 'menunggu_konfirmasi_masuk')
                                                <span class="badge bg-primary">Masuk</span>
                                            @else
                                                <span class="badge bg-warning text-dark">Keluar</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-1 satpam-mobile-meta mb-2">
                                        <span><i class="bi bi-building me-1"></i>{{ $labDisplay }}</span>
                                        <span><i class="bi bi-clock me-1"></i>{{ $presensi->created_at?->format('H:i') ?? '-' }} WIB</span>
                                    </div>
                                    <div class="pt-1">
                                        @if ($canConfirm)
                                            <a href="{{ route('satpam.presensi') }}"
                                                class="btn btn-sm btn-success rounded-pill w-100 fw-semibold">
                                                <i class="bi bi-check-circle me-1"></i>Konfirmasi
                                            </a>
                                        @else
                                            <div class="satpam-mobile-meta fst-italic">Bukan giliran Anda</div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="p-3 p-sm-4">
                            <div class="satpam-empty-box text-center py-4 px-3">
                                <span class="satpam-stat-icon icon-bg-green mx-auto mb-2" style="width: 38px; height: 38px; font-size: 1.05rem;">
                                    <i class="bi bi-check-circle-fill"></i>
                                </span>
                                <div class="fw-semibold small mb-1">Tidak ada presensi menunggu konfirmasi saat ini</div>
                                <small class="text-muted">Seluruh antrean verifikasi masuk &amp; keluar sudah tertangani.</small>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Mahasiswa Sedang di Dalam Lab --}}
        <div class="col-12 col-xl-5">
            <div class="card satpam-panel mb-0 h-100">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2 pt-3 pb-2 px-3 px-sm-4 satpam-pair-header">
                    <h5 class="satpam-section-heading d-flex align-items-center gap-2">
                        <span class="satpam-heading-icon icon-bg-green">
                            <i class="bi bi-door-open"></i>
                        </span>
                        <span>Mahasiswa di Dalam Lab</span>
                    </h5>
                    <span class="badge bg-success rounded-pill px-2 py-1">{{ $mahasiswa_didalam }} Aktif</span>
                </div>
                <div class="satpam-subbar d-flex align-items-center">
                    <small class="text-muted fw-semibold">Sedang beraktivitas di ruangan lab</small>
                </div>
                <div class="card-body p-3">
                    @forelse ($mahasiswa_didalam_list as $presensi)
                        @php
                            $labNama = $presensi->peminjamanLab?->lab?->nama_lab ?? '-';
                            $labKode = $presensi->peminjamanLab?->lab?->kode_lab;
                            $labDisplay = $labKode ? "{$labNama} ({$labKode})" : $labNama;
                        @endphp
                        <div class="satpam-list-item d-flex align-items-start gap-3">
                            <div class="satpam-avatar-icon icon-bg-green rounded-circle">
                                <i class="bi bi-person-fill"></i>
                            </div>
                            <div class="min-w-0 flex-grow-1">
                                <div class="satpam-mobile-title">{{ $presensi->mahasiswa->full_name ?? '-' }}</div>
                                <div class="satpam-mobile-meta mt-1">
                                    <i class="bi bi-building me-1"></i>{{ $labDisplay }}
                                </div>
                                <div class="small text-success fw-semibold mt-1" style="font-size: 0.75rem;">
                                    <i class="bi bi-clock me-1"></i>Masuk: {{ $presensi->jam_masuk ? $presensi->jam_masuk->format('H:i') : '-' }} WIB
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="satpam-empty-box text-center py-4 px-3">
                            <span class="satpam-stat-icon icon-bg-gray mx-auto mb-2" style="width: 38px; height: 38px; font-size: 1.05rem;">
                                <i class="bi bi-door-closed"></i>
                            </span>
                            <div class="fw-semibold small mb-0">Tidak ada mahasiswa yang sedang berada di lab.</div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    {{-- ===== BARIS 4: GRAFIK ANALISA OPERASIONAL SATPAM ===== --}}
    <section class="row g-3 satpam-section mb-4">
        {{-- Grafik Tren Presensi 7 Hari Terakhir --}}
        <div class="col-12 col-xl-8">
            <div class="card satpam-panel mb-0 h-100">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2 pt-3 pb-2 px-3 px-sm-4">
                    <div>
                        <h5 class="satpam-section-heading d-flex align-items-center gap-2">
                            <span class="satpam-heading-icon icon-bg-indigo">
                                <i class="bi bi-activity"></i>
                            </span>
                            <span>Tren Lalu Lintas Presensi (7 Hari Terakhir)</span>
                        </h5>
                        <small class="text-muted d-block mt-1">Perbandingan frekuensi mahasiswa masuk vs keluar lab per hari</small>
                    </div>
                    <span class="badge satpam-pill-badge rounded-pill px-3 py-1">
                        Aktivitas Mingguan
                    </span>
                </div>
                <div class="card-body px-3 px-sm-4 pt-2 pb-3 pb-sm-4">
                    @if ($hasTrenSatpamData)
                        <div id="chart-tren-satpam"></div>
                    @else
                        <div class="satpam-chart-empty">
                            <p class="mb-0 small text-muted">Belum ada data lalu lintas presensi dalam 7 hari terakhir.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Grafik Distribusi Status Presensi Hari Ini --}}
        <div class="col-12 col-xl-4">
            <div class="card satpam-panel mb-0 h-100">
                <div class="card-header pt-3 pb-2 px-3 px-sm-4">
                    <h5 class="satpam-section-heading d-flex align-items-center gap-2">
                        <span class="satpam-heading-icon icon-bg-blue">
                            <i class="bi bi-pie-chart-fill"></i>
                        </span>
                        <span>Status Kehadiran Hari Ini</span>
                    </h5>
                    <small class="text-muted d-block mt-1">Proporsi aktivitas presensi hari ini</small>
                </div>
                <div class="card-body px-3 px-sm-4 pt-2 pb-3 pb-sm-4 d-flex flex-column justify-content-center">
                    @if ($statusSatpamTotal > 0)
                        <div id="chart-status-satpam"></div>
                    @else
                        <div class="satpam-chart-empty">
                            <p class="mb-0 small text-muted">Tidak ada data presensi hari ini.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- ===== BARIS 5: GRAFIK LAB & DAFTAR LAB ===== --}}
    <section class="row g-3 satpam-section mb-4">
        {{-- Grafik Presensi per Lab --}}
        <div class="col-12 col-xl-8">
            <div class="card satpam-panel mb-0 h-100">
                <div class="card-header pt-3 pb-2 px-3 px-sm-4">
                    <h5 class="satpam-section-heading d-flex align-items-center gap-2">
                        <span class="satpam-heading-icon icon-bg-indigo">
                            <i class="bi bi-bar-chart-fill"></i>
                        </span>
                        <span>Akumulasi Presensi per Laboratorium</span>
                    </h5>
                    <small class="text-muted d-block mt-1">Laboratorium dengan frekuensi kunjungan tertinggi</small>
                </div>
                <div class="card-body px-3 px-sm-4 pt-2 pb-3 pb-sm-4">
                    @if ($hasPresensiPerLabData)
                        <div id="chart-presensi-per-lab"></div>
                    @else
                        <div class="satpam-chart-empty">
                            <p class="mb-0 small text-muted">Belum ada data akumulasi presensi per laboratorium.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Daftar Laboratorium --}}
        <div class="col-12 col-xl-4">
            <div class="card satpam-panel mb-0 h-100">
                <div class="card-header pt-3 pb-2 px-3 px-sm-4">
                    <h5 class="satpam-section-heading d-flex align-items-center gap-2">
                        <span class="satpam-heading-icon icon-bg-teal">
                            <i class="bi bi-building"></i>
                        </span>
                        <span>Daftar Laboratorium</span>
                    </h5>
                </div>
                <div class="satpam-subbar d-flex align-items-center">
                    <small class="text-muted fw-semibold">{{ $lab_managers->count() }} Laboratorium terdaftar</small>
                </div>
                <div class="card-body p-3" style="max-height: 360px; overflow-y: auto;">
                    @forelse ($lab_managers as $lm)
                        @php
                            $lmNama = $lm->lab?->nama_lab ?? '-';
                            $lmKode = $lm->lab?->kode_lab;
                            $lmDisplay = $lmKode ? "{$lmNama} ({$lmKode})" : $lmNama;
                        @endphp
                        <div class="satpam-list-item d-flex align-items-start gap-3">
                            <div class="satpam-avatar-icon icon-bg-indigo">
                                <i class="bi bi-building"></i>
                            </div>
                            <div class="min-w-0 flex-grow-1">
                                <div class="satpam-mobile-title">{{ $lmDisplay }}</div>
                                <div class="satpam-mobile-meta mt-1">
                                    <i class="bi bi-geo-alt me-1"></i>{{ $lm->lab->lokasi ?? '-' }}
                                </div>
                                <div class="satpam-mobile-meta mt-1">
                                    <strong>Kalab:</strong> {{ $lm->kalab->full_name ?? '-' }}
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="satpam-empty-box text-center py-4 px-3">
                            <span class="satpam-stat-icon icon-bg-gray mx-auto mb-2" style="width: 36px; height: 36px; font-size: 1rem;">
                                <i class="bi bi-building-x"></i>
                            </span>
                            <div class="small text-muted mb-0">Belum ada data laboratorium.</div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    {{-- ===== BARIS 6: RIWAYAT KONFIRMASI TERAKHIR ===== --}}
    <section class="row g-3">
        <div class="col-12">
            <div class="card satpam-panel mb-0">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2 pt-3 pb-2 px-3 px-sm-4">
                    <h5 class="satpam-section-heading d-flex align-items-center gap-2">
                        <span class="satpam-heading-icon icon-bg-indigo">
                            <i class="bi bi-clock-history"></i>
                        </span>
                        <span>Riwayat Konfirmasi Presensi Terbaru</span>
                    </h5>
                </div>
                <div class="satpam-subbar d-flex justify-content-between align-items-center gap-2">
                    <small class="text-muted fw-semibold">Log 5 verifikasi presensi terakhir di sistem</small>
                    <a href="{{ route('presensi.monitoring') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1 text-nowrap" style="font-size: 0.78rem;">
                        Monitoring Lengkap <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="d-none d-md-block">
                        <div class="table-responsive">
                            <table class="table satpam-table table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Mahasiswa</th>
                                        <th>Laboratorium</th>
                                        <th>Jam Masuk</th>
                                        <th>Jam Keluar</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($riwayat_konfirmasi as $item)
                                        @php
                                            $itemLabNama = $item->peminjamanLab?->lab?->nama_lab ?? '-';
                                            $itemLabKode = $item->peminjamanLab?->lab?->kode_lab;
                                            $itemLabDisplay = $itemLabKode ? "{$itemLabNama} ({$itemLabKode})" : $itemLabNama;
                                        @endphp
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td><span class="fw-semibold">{{ $item->mahasiswa->full_name ?? '-' }}</span></td>
                                            <td><small>{{ $itemLabDisplay }}</small></td>
                                            <td>
                                                @if ($item->jam_masuk)
                                                    <span class="text-success fw-semibold">{{ $item->jam_masuk->format('d/m H:i') }}</span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($item->jam_keluar)
                                                    <span class="text-danger fw-semibold">{{ $item->jam_keluar->format('d/m H:i') }}</span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($item->status_presensi === 'didalam')
                                                    <span class="badge bg-success">Di Dalam</span>
                                                @elseif ($item->status_presensi === 'selesai')
                                                    <span class="badge bg-secondary">Selesai</span>
                                                @elseif ($item->status_presensi === 'menunggu_konfirmasi_masuk')
                                                    <span class="badge bg-primary">Menunggu Masuk</span>
                                                @elseif ($item->status_presensi === 'menunggu_konfirmasi_keluar')
                                                    <span class="badge bg-warning text-dark">Menunggu Keluar</span>
                                                @else
                                                    <span class="badge bg-secondary">{{ $item->status_presensi }}</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-4">Belum ada riwayat konfirmasi presensi.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="d-md-none satpam-mobile-list">
                        @forelse ($riwayat_konfirmasi as $item)
                            @php
                                $itemLabNama = $item->peminjamanLab?->lab?->nama_lab ?? '-';
                                $itemLabKode = $item->peminjamanLab?->lab?->kode_lab;
                                $itemLabDisplay = $itemLabKode ? "{$itemLabNama} ({$itemLabKode})" : $itemLabNama;
                            @endphp
                            <div class="satpam-mobile-item">
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                    <div class="d-flex align-items-center gap-2 min-w-0">
                                        <span class="satpam-mobile-num">{{ $loop->iteration }}</span>
                                        <div class="satpam-mobile-title text-truncate">{{ $item->mahasiswa->full_name ?? '-' }}</div>
                                    </div>
                                    <div class="flex-shrink-0">
                                        @if ($item->status_presensi === 'didalam')
                                            <span class="badge bg-success">Di Dalam</span>
                                        @elseif ($item->status_presensi === 'selesai')
                                            <span class="badge bg-secondary">Selesai</span>
                                        @elseif ($item->status_presensi === 'menunggu_konfirmasi_masuk')
                                            <span class="badge bg-primary">Menunggu Masuk</span>
                                        @elseif ($item->status_presensi === 'menunggu_konfirmasi_keluar')
                                            <span class="badge bg-warning text-dark">Menunggu Keluar</span>
                                        @else
                                            <span class="badge bg-secondary">{{ $item->status_presensi }}</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="satpam-mobile-meta mb-1">
                                    <i class="bi bi-building me-1"></i>{{ $itemLabDisplay }}
                                </div>
                                <div class="d-flex flex-wrap justify-content-between gap-2 satpam-mobile-meta">
                                    <span>
                                        Masuk:
                                        <strong class="{{ $item->jam_masuk ? 'text-success' : 'text-muted' }}">
                                            {{ $item->jam_masuk ? $item->jam_masuk->format('d/m H:i') : '-' }}
                                        </strong>
                                    </span>
                                    <span>
                                        Keluar:
                                        <strong class="{{ $item->jam_keluar ? 'text-danger' : 'text-muted' }}">
                                            {{ $item->jam_keluar ? $item->jam_keluar->format('d/m H:i') : '-' }}
                                        </strong>
                                    </span>
                                </div>
                            </div>
                        @empty
                            <div class="text-center text-muted small py-4 px-3">Belum ada riwayat konfirmasi presensi.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
    @include('pages.dashboards.partials.compact-hero-clock-script')
    <script>
        const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
        const primaryColor = getComputedStyle(document.documentElement).getPropertyValue('--bs-primary').trim() || '#435ebe';
        const foreColor = isDark ? '#94a3b8' : '#64748b';
        const gridColor = isDark ? 'rgba(255, 255, 255, 0.07)' : '#e2e8f0';

        // 1. Grafik Tren Lalu Lintas Presensi (7 Hari Terakhir)
        const trenEl = document.querySelector('#chart-tren-satpam');
        const trenMasuk = @json($tren_satpam_masuk);
        const trenKeluar = @json($tren_satpam_keluar);

        if (trenEl && (trenMasuk.some(v => Number(v) > 0) || trenKeluar.some(v => Number(v) > 0))) {
            const chartTren = new ApexCharts(trenEl, {
                series: [
                    { name: 'Presensi Masuk', data: trenMasuk },
                    { name: 'Presensi Keluar', data: trenKeluar }
                ],
                chart: {
                    type: 'area',
                    height: 280,
                    foreColor: foreColor,
                    toolbar: { show: false },
                    fontFamily: 'inherit'
                },
                colors: [primaryColor, '#10b981'],
                dataLabels: { enabled: false },
                stroke: { curve: 'smooth', width: 2.5 },
                fill: {
                    type: 'gradient',
                    gradient: {
                        shadeIntensity: 1,
                        opacityFrom: 0.42,
                        opacityTo: 0.04,
                        stops: [0, 90, 100]
                    }
                },
                xaxis: {
                    categories: @json($tren_satpam_labels),
                    labels: { style: { fontSize: '11px' } },
                    axisBorder: { show: false },
                    axisTicks: { show: false }
                },
                yaxis: {
                    title: {
                        text: 'Jumlah Mahasiswa',
                        style: { fontSize: '11px', fontWeight: 500 }
                    },
                    min: 0,
                    forceNiceScale: true
                },
                markers: {
                    size: 4,
                    strokeColors: isDark ? '#1b1e2c' : '#ffffff',
                    strokeWidth: 2,
                    hover: { size: 6 }
                },
                tooltip: {
                    theme: isDark ? 'dark' : 'light',
                    y: { formatter: val => val + ' mahasiswa' }
                },
                grid: { borderColor: gridColor, strokeDashArray: 4 },
                legend: {
                    position: 'top',
                    horizontalAlign: 'right',
                    labels: { colors: foreColor }
                },
                responsive: [{
                    breakpoint: 576,
                    options: {
                        chart: { height: 225 },
                        legend: { position: 'bottom', horizontalAlign: 'center' },
                        xaxis: { labels: { style: { fontSize: '10px' } } }
                    }
                }]
            });
            chartTren.render();
        }

        // 2. Grafik Status Kehadiran Hari Ini (Donut Chart)
        const statusData = [
            {{ $status_satpam_chart['didalam'] }},
            {{ $status_satpam_chart['selesai'] }},
            {{ $status_satpam_chart['menunggu'] }},
            {{ $status_satpam_chart['belum_hadir'] }}
        ];
        const statusTotal = statusData.reduce((a, b) => a + b, 0);
        const statusEl = document.querySelector('#chart-status-satpam');

        if (statusEl && statusTotal > 0) {
            const chartStatus = new ApexCharts(statusEl, {
                series: statusData,
                labels: ['Di Dalam Lab', 'Selesai / Keluar', 'Menunggu Verifikasi', 'Belum Hadir'],
                chart: {
                    type: 'donut',
                    height: 280,
                    foreColor: foreColor,
                    fontFamily: 'inherit'
                },
                colors: ['#10b981', '#64748b', '#f59e0b', '#ef4444'],
                dataLabels: { enabled: false },
                stroke: { show: false },
                plotOptions: {
                    pie: {
                        donut: {
                            size: '70%',
                            labels: {
                                show: true,
                                name: { show: true, fontSize: '12px' },
                                value: {
                                    show: true,
                                    fontSize: '19px',
                                    fontWeight: 700,
                                    color: isDark ? '#f8fafc' : '#0f172a',
                                    formatter: val => val
                                },
                                total: {
                                    show: true,
                                    label: 'Total Jadwal',
                                    fontSize: '12px',
                                    fontWeight: 600,
                                    color: foreColor,
                                    formatter: () => statusTotal
                                }
                            }
                        }
                    }
                },
                legend: {
                    position: 'bottom',
                    fontSize: '11px',
                    labels: { colors: foreColor }
                },
                tooltip: {
                    theme: isDark ? 'dark' : 'light',
                    y: { formatter: val => val + ' mahasiswa' }
                },
                responsive: [{
                    breakpoint: 576,
                    options: {
                        chart: { height: 240 }
                    }
                }]
            });
            chartStatus.render();
        }

        // 3. Grafik Presensi per Laboratorium (Bar Chart)
        const labNames = @json($presensi_per_lab->pluck('nama_lab'));
        const labCodes = @json($presensi_per_lab->pluck('kode_lab'));
        const labCounts = @json($presensi_per_lab->pluck('presensi_count'));
        const barEl = document.querySelector('#chart-presensi-per-lab');

        if (barEl && labCounts.some(count => Number(count) > 0)) {
            const chartBar = new ApexCharts(barEl, {
                series: [{
                    name: 'Jumlah Presensi',
                    data: labCounts
                }],
                chart: {
                    type: 'bar',
                    height: 270,
                    foreColor: foreColor,
                    toolbar: { show: false },
                    fontFamily: 'inherit'
                },
                colors: [primaryColor],
                plotOptions: {
                    bar: {
                        borderRadius: 6,
                        columnWidth: '46%',
                        distributed: true
                    }
                },
                xaxis: {
                    categories: labNames.map((name, index) => `${name} (${labCodes[index]})`),
                    labels: { style: { fontSize: '11px' } }
                },
                yaxis: {
                    title: {
                        text: 'Jumlah Kunjungan',
                        style: { fontSize: '11px', fontWeight: 500 }
                    },
                    min: 0,
                    forceNiceScale: true
                },
                dataLabels: { enabled: false },
                tooltip: {
                    theme: isDark ? 'dark' : 'light',
                    y: { formatter: val => val + ' presensi' }
                },
                grid: { borderColor: gridColor, strokeDashArray: 4 },
                legend: { show: false },
                responsive: [{
                    breakpoint: 576,
                    options: {
                        chart: { height: 225 },
                        plotOptions: { bar: { columnWidth: '62%' } },
                        xaxis: {
                            labels: {
                                rotate: -35,
                                rotateAlways: false,
                                trim: true,
                                maxHeight: 72,
                                style: { fontSize: '10px' }
                            }
                        }
                    }
                }]
            });
            chartBar.render();
        }
    </script>
@endsection
