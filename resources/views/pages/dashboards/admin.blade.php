@extends('layouts.app')

@section('styles')
    @include('pages.dashboards.partials.compact-hero-styles')
    <style>
        /* Refined Admin Panels & Surfaces */
        .admin-panel {
            background: var(--bs-card-bg, #ffffff);
            border: 1px solid rgba(15, 23, 42, 0.08);
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }

        .admin-panel .card-header {
            background: transparent;
            border-bottom: 0;
        }

        [data-bs-theme="dark"] .admin-panel {
            background-color: #1b1e2c;
            border-color: rgba(255, 255, 255, 0.08);
            box-shadow: none;
        }

        /* Centered Icon Boxes & Color Tokens */
        .admin-icon-box,
        .admin-stat-icon,
        .admin-heading-icon,
        .admin-dropdown-icon,
        .admin-avatar-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            line-height: 1;
        }

        .admin-icon-box {
            width: 42px;
            height: 42px;
            border-radius: 11px;
            font-size: 1.15rem;
        }

        .admin-stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            font-size: 1.15rem;
        }

        .admin-heading-icon {
            width: 24px;
            height: 24px;
            border-radius: 7px;
            font-size: 0.8rem;
        }

        .admin-dropdown-icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            font-size: 0.95rem;
        }

        .admin-avatar-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            font-size: 1.05rem;
        }

        .admin-icon-box .bi,
        .admin-stat-icon .bi,
        .admin-heading-icon .bi,
        .admin-dropdown-icon .bi,
        .admin-avatar-icon .bi,
        .admin-tabs .nav-link .bi,
        .admin-empty-box .bi {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            line-height: 1;
        }

        .admin-icon-box .bi::before,
        .admin-stat-icon .bi::before,
        .admin-heading-icon .bi::before,
        .admin-dropdown-icon .bi::before,
        .admin-avatar-icon .bi::before,
        .admin-tabs .nav-link .bi::before,
        .admin-empty-box .bi::before {
            vertical-align: 0 !important;
            line-height: 1;
        }

        .icon-bg-purple { background-color: #f3e8ff; color: #7c3aed; border: 1px solid rgba(124, 58, 237, 0.18); }
        .icon-bg-blue   { background-color: #e0f2fe; color: #0284c7; border: 1px solid rgba(2, 132, 199, 0.18); }
        .icon-bg-teal   { background-color: #ccfbf1; color: #0d9488; border: 1px solid rgba(13, 148, 136, 0.18); }
        .icon-bg-red    { background-color: #fee2e2; color: #dc2626; border: 1px solid rgba(220, 38, 38, 0.18); }
        .icon-bg-amber  { background-color: #fef3c7; color: #d97706; border: 1px solid rgba(217, 119, 6, 0.18); }
        .icon-bg-green  { background-color: #dcfce7; color: #16a34a; border: 1px solid rgba(22, 163, 74, 0.18); }
        .icon-bg-gray   { background-color: #f1f5f9; color: #475569; border: 1px solid rgba(71, 85, 105, 0.16); }
        .icon-bg-indigo { background-color: #e0e7ff; color: #435ebe; border: 1px solid rgba(67, 94, 190, 0.18); }

        [data-bs-theme="dark"] .icon-bg-purple { background-color: rgba(139, 92, 246, 0.15); color: #a78bfa; border-color: rgba(167, 139, 250, 0.26); }
        [data-bs-theme="dark"] .icon-bg-blue   { background-color: rgba(14, 165, 233, 0.14); color: #38bdf8; border-color: rgba(56, 189, 248, 0.25); }
        [data-bs-theme="dark"] .icon-bg-teal   { background-color: rgba(20, 184, 166, 0.14); color: #2dd4bf; border-color: rgba(45, 212, 191, 0.25); }
        [data-bs-theme="dark"] .icon-bg-red    { background-color: rgba(239, 68, 68, 0.15); color: #f87171; border-color: rgba(248, 113, 113, 0.28); }
        [data-bs-theme="dark"] .icon-bg-amber  { background-color: rgba(245, 158, 11, 0.14); color: #fbbf24; border-color: rgba(251, 191, 36, 0.26); }
        [data-bs-theme="dark"] .icon-bg-green  { background-color: rgba(16, 185, 129, 0.14); color: #34d399; border-color: rgba(52, 211, 153, 0.25); }
        [data-bs-theme="dark"] .icon-bg-gray   { background-color: rgba(148, 163, 184, 0.13); color: #94a3b8; border-color: rgba(148, 163, 184, 0.22); }
        [data-bs-theme="dark"] .icon-bg-indigo { background-color: rgba(99, 102, 241, 0.16); color: #818cf8; border-color: rgba(129, 140, 248, 0.28); }

        /* Quick Action Tiles */
        .admin-action-tile {
            background-color: #f8fafc;
            border: 1px solid rgba(15, 23, 42, 0.08);
            border-radius: 12px;
            padding: 0.85rem 0.95rem;
            color: inherit;
            text-decoration: none;
            gap: 0.82rem;
            transition: transform 0.2s ease, border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
        }

        .admin-action-tile:hover {
            transform: translateY(-2px);
            border-color: rgba(var(--bs-primary-rgb), 0.38);
            background-color: #ffffff;
            box-shadow: 0 6px 16px rgba(15, 23, 42, 0.06);
            color: inherit;
        }

        [data-bs-theme="dark"] .admin-action-tile {
            background-color: rgba(255, 255, 255, 0.025);
            border-color: rgba(255, 255, 255, 0.07);
        }

        [data-bs-theme="dark"] .admin-action-tile:hover {
            background-color: rgba(255, 255, 255, 0.055);
            border-color: rgba(129, 140, 248, 0.38);
            box-shadow: none;
        }

        .admin-action-title {
            font-size: 0.87rem;
            font-weight: 700;
            color: var(--bs-body-color);
            line-height: 1.25;
        }

        .admin-action-sub {
            font-size: 0.74rem;
            color: var(--bs-secondary-color, #64748b);
            line-height: 1.3;
        }

        [data-bs-theme="dark"] .admin-action-title {
            color: #f1f5f9;
        }

        [data-bs-theme="dark"] .admin-action-sub {
            color: #94a3b8;
        }

        /* Section Headings */
        .admin-section-heading {
            font-size: 0.92rem;
            font-weight: 700;
            color: var(--bs-body-color);
            margin-bottom: 0;
        }

        [data-bs-theme="dark"] .admin-section-heading {
            color: #e2e8f0;
        }

        /* Compact Stat Cards */
        .admin-stat-card {
            background: var(--bs-card-bg, #ffffff);
            border: 1px solid rgba(15, 23, 42, 0.08);
            border-radius: 14px;
            padding: 0.95rem 1.05rem;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
            transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .admin-stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
        }

        [data-bs-theme="dark"] .admin-stat-card {
            background-color: #1b1e2c;
            border-color: rgba(255, 255, 255, 0.08);
            box-shadow: none;
        }

        [data-bs-theme="dark"] .admin-stat-card:hover {
            border-color: rgba(255, 255, 255, 0.16);
            box-shadow: none;
        }

        .admin-stat-card.is-warning {
            border-color: rgba(217, 119, 6, 0.45);
            background-color: #fffdf5;
        }

        .admin-stat-card.is-warning .admin-stat-value {
            color: #d97706 !important;
        }

        [data-bs-theme="dark"] .admin-stat-card.is-warning {
            border-color: rgba(251, 191, 36, 0.42);
            background-color: rgba(245, 158, 11, 0.06);
        }

        [data-bs-theme="dark"] .admin-stat-card.is-warning .admin-stat-value {
            color: #fbbf24 !important;
        }

        .admin-stat-body {
            min-width: 0;
            flex: 1 1 auto;
        }

        .admin-stat-label {
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--bs-secondary-color, #64748b);
            line-height: 1.25;
        }

        .admin-stat-value {
            font-size: 1.4rem;
            font-weight: 800;
            line-height: 1.15;
            color: var(--bs-body-color);
        }

        .admin-stat-sub {
            font-size: 0.71rem;
            color: var(--bs-secondary-color, #64748b);
            line-height: 1.25;
        }

        [data-bs-theme="dark"] .admin-stat-label,
        [data-bs-theme="dark"] .admin-stat-sub {
            color: #94a3b8;
        }

        [data-bs-theme="dark"] .admin-stat-value {
            color: #f8fafc;
        }

        /* Tabs, Sub-bar, Tables & List Items */
        html .nav-pills.admin-tabs {
            --bs-nav-pills-border-radius: 999px;
            display: inline-flex;
            align-items: center;
            flex-wrap: nowrap;
            gap: 3px;
            padding: 3px;
            border-radius: 999px;
            background-color: rgba(15, 23, 42, 0.05);
            border: 1px solid rgba(15, 23, 42, 0.07);
        }

        html[data-bs-theme="dark"] .nav-pills.admin-tabs {
            background-color: rgba(255, 255, 255, 0.05);
            border-color: rgba(255, 255, 255, 0.08);
        }

        html .nav-pills.admin-tabs .nav-item {
            margin-left: 0 !important;
        }

        html .nav-pills.admin-tabs .nav-link,
        html[data-bs-theme="dark"] .nav-pills.admin-tabs .nav-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.32rem;
            white-space: nowrap;
            line-height: 1.2;
            color: var(--bs-secondary-color, #64748b);
            background: transparent;
            border: 1px solid transparent;
            border-radius: 999px !important;
            font-size: 0.78rem;
            padding: 0.3rem 0.78rem;
            transition: all 0.2s ease;
        }

        html .nav-pills.admin-tabs .nav-link i,
        html[data-bs-theme="dark"] .nav-pills.admin-tabs .nav-link i {
            margin-right: 0 !important;
            font-size: 0.82rem;
            width: auto;
            height: auto;
            line-height: 1;
        }

        html .nav-pills.admin-tabs .nav-link:hover {
            color: var(--bs-primary, #435ebe);
            background-color: rgba(var(--bs-primary-rgb), 0.08);
        }

        html .nav-pills.admin-tabs .nav-link.active,
        html[data-bs-theme="dark"] .nav-pills.admin-tabs .nav-link.active {
            color: #ffffff !important;
            background-color: var(--bs-primary, #435ebe) !important;
            border-color: var(--bs-primary, #435ebe) !important;
            box-shadow: 0 2px 6px rgba(var(--bs-primary-rgb), 0.28) !important;
        }

        html[data-bs-theme="dark"] .nav-pills.admin-tabs .nav-link {
            color: #94a3b8;
        }

        html[data-bs-theme="dark"] .nav-pills.admin-tabs .nav-link:hover {
            color: #e2e8f0;
            background-color: rgba(255, 255, 255, 0.06);
        }

        .admin-subbar {
            min-height: 44px;
            padding: 0.5rem 1.25rem;
            border-top: 1px solid rgba(15, 23, 42, 0.06);
            border-bottom: 1px solid rgba(15, 23, 42, 0.06);
            background-color: rgba(15, 23, 42, 0.02);
        }

        [data-bs-theme="dark"] .admin-subbar {
            border-top-color: rgba(255, 255, 255, 0.06);
            border-bottom-color: rgba(255, 255, 255, 0.06);
            background-color: rgba(255, 255, 255, 0.015);
        }

        .admin-table {
            font-size: 0.85rem;
        }

        .admin-table thead th {
            background: transparent !important;
            color: var(--bs-secondary-color, #64748b) !important;
            font-size: 0.78rem;
            font-weight: 600;
            padding: 0.7rem 1.15rem;
            border-bottom: 1px solid rgba(15, 23, 42, 0.07) !important;
            white-space: nowrap;
        }

        .admin-table tbody td {
            padding: 0.78rem 1.15rem;
            border-color: rgba(15, 23, 42, 0.06);
        }

        [data-bs-theme="dark"] .admin-table {
            color: #e2e8f0;
            border-color: rgba(255, 255, 255, 0.06);
        }

        [data-bs-theme="dark"] .admin-table thead th {
            color: #94a3b8 !important;
            border-bottom-color: rgba(255, 255, 255, 0.08) !important;
        }

        [data-bs-theme="dark"] .admin-table tbody td {
            border-color: rgba(255, 255, 255, 0.06);
        }

        .admin-list-item {
            background-color: #f8fafc;
            border: 1px solid rgba(15, 23, 42, 0.07);
            border-radius: 12px;
            padding: 0.8rem 0.9rem;
            margin-bottom: 0.6rem;
        }

        .admin-list-item:last-child {
            margin-bottom: 0;
        }

        [data-bs-theme="dark"] .admin-list-item {
            background-color: rgba(255, 255, 255, 0.025);
            border-color: rgba(255, 255, 255, 0.08);
        }

        .admin-empty-box {
            border: 1px dashed #cbd5e1;
            border-radius: 12px;
            background-color: #f8fafc;
        }

        [data-bs-theme="dark"] .admin-empty-box {
            background-color: rgba(255, 255, 255, 0.018);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .admin-chart-empty {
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

        [data-bs-theme="dark"] .admin-chart-empty {
            border-top-color: rgba(255, 255, 255, 0.08);
            border-bottom-color: rgba(255, 255, 255, 0.08);
        }

        #chart-peminjaman-per-lab,
        #chart-status-peminjaman {
            min-width: 0;
        }

        /* Mobile Card Lists for Data Tables (< 768px) */
        .admin-mobile-item {
            padding: 0.85rem 1rem;
            border-bottom: 1px solid rgba(15, 23, 42, 0.07);
        }

        .admin-mobile-item:last-child {
            border-bottom: 0;
        }

        [data-bs-theme="dark"] .admin-mobile-item {
            border-bottom-color: rgba(255, 255, 255, 0.07);
        }

        .admin-mobile-num {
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

        [data-bs-theme="dark"] .admin-mobile-num {
            background-color: rgba(99, 102, 241, 0.22);
            color: #c7d2fe;
        }

        .admin-mobile-title {
            font-size: 0.86rem;
            font-weight: 700;
            color: var(--bs-body-color);
            line-height: 1.3;
        }

        [data-bs-theme="dark"] .admin-mobile-title {
            color: #f1f5f9;
        }

        .admin-mobile-meta {
            font-size: 0.76rem;
            color: var(--bs-secondary-color, #64748b);
            line-height: 1.35;
        }

        [data-bs-theme="dark"] .admin-mobile-meta {
            color: #94a3b8;
        }

        @media (min-width: 992px) {
            .admin-bottom-header {
                min-height: 54px;
            }
        }

        @media (max-width: 575.98px) {
            .admin-section {
                margin-bottom: 1rem !important;
            }

            .admin-panel {
                border-radius: 14px;
            }

            .admin-section-heading {
                font-size: 0.86rem;
            }

            .admin-icon-box {
                width: 36px;
                height: 36px;
                font-size: 1rem;
                border-radius: 10px;
            }

            .admin-action-tile {
                flex-direction: column;
                align-items: flex-start !important;
                gap: 0.55rem;
                padding: 0.82rem 0.85rem;
            }

            .admin-action-text {
                width: 100%;
            }

            .admin-action-title {
                font-size: 0.81rem;
                white-space: normal !important;
                overflow: visible !important;
                text-overflow: clip !important;
            }

            .admin-action-sub {
                font-size: 0.71rem;
                margin-top: 0.12rem;
                white-space: normal !important;
                overflow: visible !important;
                text-overflow: clip !important;
            }

            .admin-stat-card {
                display: grid !important;
                grid-template-columns: auto minmax(0, 1fr);
                column-gap: 0.65rem;
                row-gap: 0.14rem;
                align-items: center;
                padding: 0.85rem 0.88rem;
                border-radius: 13px;
            }

            .admin-stat-body {
                display: contents;
            }

            .admin-stat-icon {
                grid-column: 1;
                grid-row: 1;
                width: 36px;
                height: 36px;
                font-size: 1rem;
                border-radius: 10px;
            }

            .admin-stat-value {
                grid-column: 2;
                grid-row: 1;
                font-size: 1.38rem;
                line-height: 1.1;
            }

            .admin-stat-label {
                grid-column: 1 / -1;
                grid-row: 2;
                margin-top: 0.35rem;
                font-size: 0.77rem;
                white-space: normal !important;
                overflow: visible !important;
                text-overflow: clip !important;
            }

            .admin-stat-sub {
                grid-column: 1 / -1;
                grid-row: 3;
                font-size: 0.7rem;
                white-space: normal !important;
                overflow: visible !important;
                text-overflow: clip !important;
            }

            html .nav-pills.admin-tabs,
            html[data-bs-theme="dark"] .nav-pills.admin-tabs {
                width: 100%;
                display: flex;
                flex-wrap: nowrap;
                gap: 3px;
                padding: 3px;
                border-radius: 999px;
            }

            html .nav-pills.admin-tabs .nav-item {
                flex: 1 1 0;
                min-width: 0;
                margin-left: 0 !important;
            }

            html .nav-pills.admin-tabs .nav-link,
            html[data-bs-theme="dark"] .nav-pills.admin-tabs .nav-link {
                width: 100%;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: 0.32rem 0.55rem;
                font-size: 0.74rem;
                min-height: 30px;
                border-radius: 999px !important;
            }

            .admin-subbar {
                flex-wrap: wrap;
                row-gap: 0.45rem;
                padding: 0.6rem 0.95rem;
            }

            .admin-table thead th,
            .admin-table tbody td {
                padding: 0.65rem 0.9rem;
            }

            .admin-chart-empty {
                min-height: 115px;
                padding: 1.1rem 0.85rem;
            }
        }
    </style>
@endsection

@section('content')
    @php
        $nowHero = \Carbon\Carbon::now('Asia/Jakarta')->locale('id');
        $hasBarChartData = $peminjaman_per_lab->sum('peminjaman_labs_count') > 0;
        $donutTotal = ($approved_admin + $selesai_alat_admin)
            + ($pending_admin + $pending_alat_admin)
            + ($rejected_admin + $rejected_alat_admin)
            + $kadaluarsa_admin;
    @endphp

    {{-- ===== HEADER DASHBOARD ===== --}}
    <div class="hero-banner admin-section mb-4">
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
                        <span class="hero-role-badge">Administrator</span>
                    </div>
                    <h4 class="hero-greeting">
                        Halo, {{ $user->nama_asli ?? $user->full_name }}
                    </h4>
                </div>
                <p class="hero-subtitle">
                    Pusat kendali, pengawasan operasional, dan ringkasan sistem SIMLAB.
                </p>
            </div>

            <div class="dropdown hero-cta-wrap">
                <button class="btn btn-primary hero-cta-btn dropdown-toggle"
                    type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-sliders"></i>
                    <span>Kelola Sistem</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-4 p-2">
                    <li>
                        <a class="dropdown-item py-2 px-3 rounded-3 d-flex align-items-center gap-2" href="{{ route('settings.index') }}">
                            <span class="admin-dropdown-icon icon-bg-indigo">
                                <i class="bi bi-gear-fill"></i>
                            </span>
                            <span class="fw-semibold">Pengaturan Sistem</span>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item py-2 px-3 rounded-3 d-flex align-items-center gap-2" href="{{ route('admin.signatures.index') }}">
                            <span class="admin-dropdown-icon icon-bg-amber">
                                <i class="bi bi-patch-check-fill"></i>
                            </span>
                            <span class="fw-semibold">Verifikasi TTD</span>
                        </a>
                    </li>
                    <li><hr class="dropdown-divider my-1"></li>
                    <li>
                        <a class="dropdown-item py-2 px-3 rounded-3 d-flex align-items-center gap-2" href="{{ route('users.index') }}">
                            <span class="admin-dropdown-icon icon-bg-purple">
                                <i class="bi bi-people-fill"></i>
                            </span>
                            <span class="fw-semibold">Kelola Users</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    {{-- ===== QUICK ACTIONS ===== --}}
    <section class="row admin-section mb-4">
        <div class="col-12">
            <div class="card admin-panel mb-0">
                <div class="card-header pt-3 pb-2 px-3 px-sm-4">
                    <h5 class="admin-section-heading d-flex align-items-center gap-2">
                        <span class="admin-heading-icon icon-bg-amber">
                            <i class="bi bi-lightning-charge-fill"></i>
                        </span>
                        <span>Aksi Cepat &amp; Navigasi Utama</span>
                    </h5>
                </div>
                <div class="card-body px-3 px-sm-4 pt-2 pb-3 pb-sm-4">
                    <div class="row row-cols-2 row-cols-md-3 g-2 g-sm-3">
                        {{-- 1. Kelola User --}}
                        <div class="col">
                            <a href="{{ route('users.index') }}" class="admin-action-tile d-flex align-items-center h-100">
                                <div class="admin-icon-box icon-bg-purple">
                                    <i class="bi bi-people-fill"></i>
                                </div>
                                <div class="admin-action-text min-w-0 flex-grow-1">
                                    <div class="admin-action-title text-truncate">Kelola User</div>
                                    <div class="admin-action-sub text-truncate">Pengguna &amp; Role</div>
                                </div>
                            </a>
                        </div>

                        {{-- 2. Kelola Lab --}}
                        <div class="col">
                            <a href="{{ route('lab.index') }}" class="admin-action-tile d-flex align-items-center h-100">
                                <div class="admin-icon-box icon-bg-teal">
                                    <i class="bi bi-building-gear"></i>
                                </div>
                                <div class="admin-action-text min-w-0 flex-grow-1">
                                    <div class="admin-action-title text-truncate">Kelola Lab</div>
                                    <div class="admin-action-sub text-truncate">Fasilitas &amp; Kalab</div>
                                </div>
                            </a>
                        </div>

                        {{-- 3. Approval Ruang Lab --}}
                        <div class="col">
                            <a href="{{ route('approval.index') }}" class="admin-action-tile d-flex align-items-center h-100">
                                <div class="admin-icon-box icon-bg-amber">
                                    <i class="bi bi-door-open-fill"></i>
                                </div>
                                <div class="admin-action-text min-w-0 flex-grow-1">
                                    <div class="admin-action-title text-truncate">Approval Lab</div>
                                    <div class="admin-action-sub text-truncate">
                                        @if ($pending_admin > 0)
                                            <span class="badge bg-warning text-dark px-2 py-0 rounded-pill">{{ $pending_admin }} Pending</span>
                                        @else
                                            Peminjaman Lab
                                        @endif
                                    </div>
                                </div>
                            </a>
                        </div>

                        {{-- 4. Approval Alat Lab --}}
                        <div class="col">
                            <a href="{{ route('peminjaman-alat.approval') }}" class="admin-action-tile d-flex align-items-center h-100">
                                <div class="admin-icon-box icon-bg-indigo">
                                    <i class="bi bi-tools"></i>
                                </div>
                                <div class="admin-action-text min-w-0 flex-grow-1">
                                    <div class="admin-action-title text-truncate">Approval Alat</div>
                                    <div class="admin-action-sub text-truncate">
                                        @if ($pending_alat_admin > 0)
                                            <span class="badge bg-danger text-white px-2 py-0 rounded-pill">{{ $pending_alat_admin }} Pending</span>
                                        @else
                                            Peminjaman Alat
                                        @endif
                                    </div>
                                </div>
                            </a>
                        </div>

                        {{-- 5. Master Inventaris --}}
                        <div class="col">
                            <a href="{{ route('inventaris.index') }}" class="admin-action-tile d-flex align-items-center h-100">
                                <div class="admin-icon-box icon-bg-blue">
                                    <i class="bi bi-box-seam"></i>
                                </div>
                                <div class="admin-action-text min-w-0 flex-grow-1">
                                    <div class="admin-action-title text-truncate">Inventaris</div>
                                    <div class="admin-action-sub text-truncate">Data Barang &amp; DIR</div>
                                </div>
                            </a>
                        </div>

                        {{-- 6. Monitoring Presensi --}}
                        <div class="col">
                            <a href="{{ route('presensi.monitoring') }}" class="admin-action-tile d-flex align-items-center h-100">
                                <div class="admin-icon-box icon-bg-green">
                                    <i class="bi bi-display-fill"></i>
                                </div>
                                <div class="admin-action-text min-w-0 flex-grow-1">
                                    <div class="admin-action-title text-truncate">Monitoring</div>
                                    <div class="admin-action-sub text-truncate">Presensi Real-Time</div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== BARIS 1: STATISTIK PENGGUNA ===== --}}
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <h6 class="admin-section-heading d-flex align-items-center gap-2">
            <span class="admin-heading-icon icon-bg-indigo">
                <i class="bi bi-person-gear"></i>
            </span>
            <span>Pengguna Sistem SIMLAB</span>
        </h6>
    </div>

    <section class="row g-2 g-sm-3 admin-section mb-4">
        <div class="col-6 col-lg-3">
            <div class="admin-stat-card h-100 d-flex align-items-center gap-2 gap-sm-3">
                <div class="admin-stat-icon icon-bg-purple">
                    <i class="bi bi-mortarboard-fill"></i>
                </div>
                <div class="admin-stat-body min-w-0">
                    <div class="admin-stat-label text-truncate">Mahasiswa</div>
                    <div class="admin-stat-value">{{ $jml_mahasiswa }}</div>
                    <div class="admin-stat-sub text-truncate">Akun mahasiswa</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="admin-stat-card h-100 d-flex align-items-center gap-2 gap-sm-3">
                <div class="admin-stat-icon icon-bg-blue">
                    <i class="bi bi-person-badge-fill"></i>
                </div>
                <div class="admin-stat-body min-w-0">
                    <div class="admin-stat-label text-truncate">Dosen</div>
                    <div class="admin-stat-value">{{ $jml_dosen }}</div>
                    <div class="admin-stat-sub text-truncate">Dosen &amp; Kalab</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="admin-stat-card h-100 d-flex align-items-center gap-2 gap-sm-3">
                <div class="admin-stat-icon icon-bg-teal">
                    <i class="bi bi-tools"></i>
                </div>
                <div class="admin-stat-body min-w-0">
                    <div class="admin-stat-label text-truncate">PLP</div>
                    <div class="admin-stat-value">{{ $jml_plp }}</div>
                    <div class="admin-stat-sub text-truncate">Teknisi laboratorium</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="admin-stat-card h-100 d-flex align-items-center gap-2 gap-sm-3">
                <div class="admin-stat-icon icon-bg-red">
                    <i class="bi bi-shield-lock-fill"></i>
                </div>
                <div class="admin-stat-body min-w-0">
                    <div class="admin-stat-label text-truncate">Satpam</div>
                    <div class="admin-stat-value">{{ $jml_satpam }}</div>
                    <div class="admin-stat-sub text-truncate">Petugas keamanan</div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== BARIS 2: STATISTIK PEMINJAMAN SISTEM (RUANG LAB & ALAT) ===== --}}
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <h6 class="admin-section-heading d-flex align-items-center gap-2">
            <span class="admin-heading-icon icon-bg-teal">
                <i class="bi bi-journal-text"></i>
            </span>
            <span>Statistik Peminjaman Sistem (Ruang Lab &amp; Alat)</span>
        </h6>
    </div>

    <section class="row g-2 g-sm-3 admin-section mb-4">
        {{-- Total Pengajuan Ruang --}}
        <div class="col-6 col-md-4">
            <div class="admin-stat-card h-100 d-flex align-items-center gap-2 gap-sm-3">
                <div class="admin-stat-icon icon-bg-indigo">
                    <i class="bi bi-door-open-fill"></i>
                </div>
                <div class="admin-stat-body min-w-0">
                    <div class="admin-stat-label text-truncate">Peminjaman Lab</div>
                    <div class="admin-stat-value">{{ $total_peminjaman }}</div>
                    <div class="admin-stat-sub text-truncate">Total Pengajuan</div>
                </div>
            </div>
        </div>

        {{-- Total Pengajuan Alat --}}
        <div class="col-6 col-md-4">
            <div class="admin-stat-card h-100 d-flex align-items-center gap-2 gap-sm-3">
                <div class="admin-stat-icon icon-bg-blue">
                    <i class="bi bi-tools"></i>
                </div>
                <div class="admin-stat-body min-w-0">
                    <div class="admin-stat-label text-truncate">Peminjaman Alat</div>
                    <div class="admin-stat-value">{{ $total_alat_admin }}</div>
                    <div class="admin-stat-sub text-truncate">Total Pengajuan</div>
                </div>
            </div>
        </div>

        {{-- Pending Ruang Lab --}}
        <div class="col-6 col-md-4">
            <div class="admin-stat-card h-100 d-flex align-items-center gap-2 gap-sm-3 {{ $pending_admin > 0 ? 'is-warning' : '' }}">
                <div class="admin-stat-icon icon-bg-amber">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <div class="admin-stat-body min-w-0">
                    <div class="admin-stat-label text-truncate">Pending Lab</div>
                    <div class="admin-stat-value">{{ $pending_admin }}</div>
                    <div class="admin-stat-sub text-truncate">Menunggu Approval</div>
                </div>
            </div>
        </div>

        {{-- Pending Alat Lab --}}
        <div class="col-6 col-md-4">
            <div class="admin-stat-card h-100 d-flex align-items-center gap-2 gap-sm-3 {{ $pending_alat_admin > 0 ? 'is-warning' : '' }}">
                <div class="admin-stat-icon icon-bg-red">
                    <i class="bi bi-wrench-adjustable-circle"></i>
                </div>
                <div class="admin-stat-body min-w-0">
                    <div class="admin-stat-label text-truncate">Pending Alat</div>
                    <div class="admin-stat-value">{{ $pending_alat_admin }}</div>
                    <div class="admin-stat-sub text-truncate">Menunggu Approval</div>
                </div>
            </div>
        </div>

        {{-- Sedang Digunakan (Lab & Alat) --}}
        <div class="col-6 col-md-4">
            <div class="admin-stat-card h-100 d-flex align-items-center gap-2 gap-sm-3">
                <div class="admin-stat-icon icon-bg-green">
                    <i class="bi bi-calendar2-check-fill"></i>
                </div>
                <div class="admin-stat-body min-w-0">
                    <div class="admin-stat-label text-truncate">Sedang Digunakan</div>
                    <div class="admin-stat-value">{{ $peminjaman_hari_ini + $dipinjam_alat_admin }}</div>
                    <div class="admin-stat-sub text-truncate">{{ $peminjaman_hari_ini }} Lab &bull; {{ $dipinjam_alat_admin }} Alat</div>
                </div>
            </div>
        </div>

        {{-- Total Selesai --}}
        <div class="col-6 col-md-4">
            <div class="admin-stat-card h-100 d-flex align-items-center gap-2 gap-sm-3">
                <div class="admin-stat-icon icon-bg-teal">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <div class="admin-stat-body min-w-0">
                    <div class="admin-stat-label text-truncate">Total Selesai</div>
                    <div class="admin-stat-value">{{ $approved_admin + $selesai_alat_admin }}</div>
                    <div class="admin-stat-sub text-truncate">{{ $approved_admin }} Lab &bull; {{ $selesai_alat_admin }} Alat</div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== BARIS 3: RINGKASAN MONITORING PRESENSI ===== --}}
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <h6 class="admin-section-heading d-flex align-items-center gap-2">
            <span class="admin-heading-icon icon-bg-blue">
                <i class="bi bi-activity"></i>
            </span>
            <span>Ringkasan Presensi Real-Time</span>
        </h6>
    </div>

    <section class="row g-2 g-sm-3 admin-section mb-4">
        <div class="col-6 col-lg-3">
            <div class="admin-stat-card h-100 d-flex align-items-center gap-2 gap-sm-3">
                <div class="admin-stat-icon icon-bg-blue">
                    <i class="bi bi-qr-code-scan"></i>
                </div>
                <div class="admin-stat-body min-w-0">
                    <div class="admin-stat-label text-truncate">Presensi Hari Ini</div>
                    <div class="admin-stat-value">{{ $presensi_hari_ini }}</div>
                    <div class="admin-stat-sub text-truncate">Tercatat hari ini</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="admin-stat-card h-100 d-flex align-items-center gap-2 gap-sm-3 {{ $presensi_menunggu > 0 ? 'is-warning' : '' }}">
                <div class="admin-stat-icon icon-bg-amber">
                    <i class="bi bi-person-clock"></i>
                </div>
                <div class="admin-stat-body min-w-0">
                    <div class="admin-stat-label text-truncate">Menunggu Satpam</div>
                    <div class="admin-stat-value">{{ $presensi_menunggu }}</div>
                    <div class="admin-stat-sub text-truncate">Antrean verifikasi</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="admin-stat-card h-100 d-flex align-items-center gap-2 gap-sm-3">
                <div class="admin-stat-icon icon-bg-green">
                    <i class="bi bi-box-arrow-in-right"></i>
                </div>
                <div class="admin-stat-body min-w-0">
                    <div class="admin-stat-label text-truncate">Di Dalam Lab</div>
                    <div class="admin-stat-value">{{ $mahasiswa_didalam }}</div>
                    <div class="admin-stat-sub text-truncate">Sedang beraktivitas</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="admin-stat-card h-100 d-flex align-items-center gap-2 gap-sm-3">
                <div class="admin-stat-icon icon-bg-purple">
                    <i class="bi bi-building-fill"></i>
                </div>
                <div class="admin-stat-body min-w-0">
                    <div class="admin-stat-label text-truncate">Total Lab Terdaftar</div>
                    <div class="admin-stat-value">{{ $labs->count() }}</div>
                    <div class="admin-stat-sub text-truncate">Unit laboratorium</div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== BARIS 4: GRAFIK ===== --}}
    <section class="row g-3 admin-section mb-4">
        <div class="col-12 col-lg-8">
            {{-- Grafik Bar: Peminjaman per Lab --}}
            <div class="card admin-panel mb-0 h-100">
                <div class="card-header pt-3 pb-2 px-3 px-sm-4">
                    <h5 class="admin-section-heading d-flex align-items-center gap-2">
                        <span class="admin-heading-icon icon-bg-indigo">
                            <i class="bi bi-bar-chart-fill"></i>
                        </span>
                        <span>Peminjaman per Laboratorium</span>
                    </h5>
                    <small class="text-muted d-block mt-1">Akumulasi jumlah peminjaman ruang per laboratorium</small>
                </div>
                <div class="card-body px-3 px-sm-4 pt-2 pb-3 pb-sm-4">
                    @if ($hasBarChartData)
                        <div id="chart-peminjaman-per-lab"></div>
                    @else
                        <div class="admin-chart-empty">
                            <p class="mb-0 small text-muted">Belum ada data peminjaman. Grafik muncul setelah ada pengajuan.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            {{-- Grafik Donut: Status Semua Peminjaman --}}
            <div class="card admin-panel mb-0 h-100">
                <div class="card-header pt-3 pb-2 px-3 px-sm-4">
                    <h5 class="admin-section-heading d-flex align-items-center gap-2">
                        <span class="admin-heading-icon icon-bg-blue">
                            <i class="bi bi-pie-chart-fill"></i>
                        </span>
                        <span>Status Seluruh Peminjaman</span>
                    </h5>
                    <small class="text-muted d-block mt-1">Komposisi status peminjaman ruang &amp; alat di sistem.</small>
                </div>
                <div class="card-body px-3 px-sm-4 pt-2 pb-3 pb-sm-4 d-flex flex-column justify-content-center">
                    @if ($donutTotal > 0)
                        <div id="chart-status-peminjaman"></div>
                    @else
                        <div class="admin-chart-empty">
                            <p class="mb-0 small text-muted">Belum ada data status peminjaman di sistem.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- ===== BARIS 5: TABEL & DAFTAR LAB ===== --}}
    <section class="row g-3">
        {{-- Pengajuan Terbaru dengan Dual Tabs (Ruang Lab vs Alat Lab) --}}
        <div class="col-12 col-lg-8">
            <div class="card admin-panel mb-0 h-100">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center pt-3 pb-2 px-3 px-sm-4 gap-2 admin-bottom-header">
                    <h5 class="admin-section-heading d-flex align-items-center gap-2">
                        <span class="admin-heading-icon icon-bg-indigo">
                            <i class="bi bi-clock-history"></i>
                        </span>
                        <span>Pengajuan Terbaru di Sistem</span>
                    </h5>
                    <ul class="nav nav-pills admin-tabs" id="recentAdminTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active fw-semibold"
                                id="admin-tab-lab-btn" data-bs-toggle="pill" data-bs-target="#admin-tab-lab" type="button" role="tab"
                                aria-controls="admin-tab-lab" aria-selected="true">
                                <i class="bi bi-door-open me-1"></i> Ruang Lab
                            </button>
                        </li>
                        <li class="nav-item ms-1" role="presentation">
                            <button class="nav-link fw-semibold"
                                id="admin-tab-alat-btn" data-bs-toggle="pill" data-bs-target="#admin-tab-alat" type="button" role="tab"
                                aria-controls="admin-tab-alat" aria-selected="false">
                                <i class="bi bi-tools me-1"></i> Alat Lab
                                @if ($pending_alat_admin > 0)
                                    <span class="badge bg-danger ms-1 rounded-pill" style="font-size: 0.65rem;">{{ $pending_alat_admin }}</span>
                                @endif
                            </button>
                        </li>
                    </ul>
                </div>
                <div class="card-body p-0">
                    <div class="tab-content" id="recentAdminTabContent">
                        {{-- TAB: RUANG LAB --}}
                        <div class="tab-pane fade show active" id="admin-tab-lab" role="tabpanel" aria-labelledby="admin-tab-lab-btn">
                            <div class="admin-subbar d-flex justify-content-between align-items-center gap-2">
                                <small class="text-muted fw-semibold">5 Pengajuan Ruang Lab Terakhir</small>
                                <a href="{{ route('peminjaman.index') }}" class="btn btn-sm btn-primary rounded-pill px-3 py-1 text-nowrap" style="font-size: 0.78rem;">
                                    Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                            <div class="d-none d-md-block">
                                <div class="table-responsive">
                                    <table class="table admin-table table-hover align-middle mb-0">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Mahasiswa</th>
                                                <th>Laboratorium</th>
                                                <th>Waktu Mulai</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($pengajuan_terbaru as $item)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>
                                                        <span class="fw-semibold text-truncate d-inline-block" style="max-width: 150px;">{{ $item->mahasiswa->full_name ?? '-' }}</span>
                                                    </td>
                                                    <td><small>{{ $item->lab->nama_lab ?? '-' }}</small></td>
                                                    <td><small>{{ $item->waktu_mulai ? $item->waktu_mulai->format('d/m/Y H:i') : '-' }}</small></td>
                                                    <td>
                                                        @if ($item->status == 'pending_plp')
                                                            <span class="badge bg-warning text-dark">Menunggu PLP</span>
                                                        @elseif ($item->status == 'pending_kalab')
                                                            <span class="badge bg-info">Menunggu Kalab</span>
                                                        @elseif ($item->status == 'disetujui')
                                                            <span class="badge bg-success">Disetujui</span>
                                                        @elseif ($item->status == 'selesai')
                                                            <span class="badge bg-success">Selesai</span>
                                                        @elseif ($item->status == 'ditolak')
                                                            <span class="badge bg-danger">Ditolak</span>
                                                        @elseif ($item->status == 'kadaluarsa')
                                                            <span class="badge bg-secondary">Kadaluarsa</span>
                                                        @elseif ($item->status == 'dibatalkan')
                                                            <span class="badge bg-danger">Dibatalkan Sistem</span>
                                                        @elseif ($item->status == 'dibatalkan_mahasiswa')
                                                            <span class="badge bg-danger">Dibatalkan Mahasiswa</span>
                                                        @else
                                                            <span class="badge bg-secondary">{{ $item->status }}</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="5" class="text-center text-muted py-4">Belum ada pengajuan peminjaman ruang lab.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="d-md-none admin-mobile-list">
                                @forelse ($pengajuan_terbaru as $item)
                                    <div class="admin-mobile-item">
                                        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                            <div class="d-flex align-items-center gap-2 min-w-0">
                                                <span class="admin-mobile-num">{{ $loop->iteration }}</span>
                                                <div class="admin-mobile-title text-truncate">{{ $item->mahasiswa->full_name ?? '-' }}</div>
                                            </div>
                                            <div class="flex-shrink-0">
                                                @if ($item->status == 'pending_plp')
                                                    <span class="badge bg-warning text-dark">Menunggu PLP</span>
                                                @elseif ($item->status == 'pending_kalab')
                                                    <span class="badge bg-info">Menunggu Kalab</span>
                                                @elseif ($item->status == 'disetujui')
                                                    <span class="badge bg-success">Disetujui</span>
                                                @elseif ($item->status == 'selesai')
                                                    <span class="badge bg-success">Selesai</span>
                                                @elseif ($item->status == 'ditolak')
                                                    <span class="badge bg-danger">Ditolak</span>
                                                @elseif ($item->status == 'kadaluarsa')
                                                    <span class="badge bg-secondary">Kadaluarsa</span>
                                                @elseif ($item->status == 'dibatalkan')
                                                    <span class="badge bg-danger">Dibatalkan Sistem</span>
                                                @elseif ($item->status == 'dibatalkan_mahasiswa')
                                                    <span class="badge bg-danger">Dibatalkan Mahasiswa</span>
                                                @else
                                                    <span class="badge bg-secondary">{{ $item->status }}</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="d-flex flex-wrap justify-content-between gap-1 admin-mobile-meta">
                                            <span><i class="bi bi-building me-1"></i>{{ $item->lab->nama_lab ?? '-' }}</span>
                                            <span><i class="bi bi-calendar-event me-1"></i>{{ $item->waktu_mulai ? $item->waktu_mulai->format('d/m/Y H:i') : '-' }}</span>
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center text-muted small py-4 px-3">Belum ada pengajuan peminjaman ruang lab.</div>
                                @endforelse
                            </div>
                        </div>

                        {{-- TAB: ALAT LAB --}}
                        <div class="tab-pane fade" id="admin-tab-alat" role="tabpanel" aria-labelledby="admin-tab-alat-btn">
                            <div class="admin-subbar d-flex justify-content-between align-items-center gap-2">
                                <small class="text-muted fw-semibold">5 Pengajuan Alat Lab Terakhir</small>
                                <a href="{{ route('peminjaman-alat.approval') }}" class="btn btn-sm btn-primary rounded-pill px-3 py-1 text-nowrap" style="font-size: 0.78rem;">
                                    Kelola Semua <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                            <div class="d-none d-md-block">
                                <div class="table-responsive">
                                    <table class="table admin-table table-hover align-middle mb-0">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Mahasiswa</th>
                                                <th>Laboratorium</th>
                                                <th>Rincian Alat</th>
                                                <th>Jadwal Pinjam</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($pengajuan_alat_terbaru_admin as $alatItem)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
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
                                                    <td colspan="6" class="text-center text-muted py-4">Belum ada pengajuan peminjaman alat lab.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="d-md-none admin-mobile-list">
                                @forelse ($pengajuan_alat_terbaru_admin as $alatItem)
                                    <div class="admin-mobile-item">
                                        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                            <div class="d-flex align-items-start gap-2 min-w-0">
                                                <span class="admin-mobile-num">{{ $loop->iteration }}</span>
                                                <div class="min-w-0">
                                                    <div class="admin-mobile-title text-truncate">
                                                        {{ $alatItem->mahasiswa->nama_asli ?? ($alatItem->mahasiswa->full_name ?? '-') }}
                                                    </div>
                                                    <div class="admin-mobile-meta font-monospace">{{ $alatItem->kode_peminjaman }}</div>
                                                </div>
                                            </div>
                                            <div class="flex-shrink-0">
                                                {!! $alatItem->status_badge !!}
                                            </div>
                                        </div>
                                        <div class="d-flex flex-wrap justify-content-between gap-1 admin-mobile-meta mb-2">
                                            <span><i class="bi bi-building me-1"></i>{{ $alatItem->lab->nama_lab ?? '-' }}</span>
                                            <span>
                                                Pinjam: {{ $alatItem->waktu_pinjam ? $alatItem->waktu_pinjam->format('d/m/Y') : '-' }}
                                                &middot; Kembali: {{ $alatItem->rencana_kembali ? $alatItem->rencana_kembali->format('d/m/Y') : '-' }}
                                            </span>
                                        </div>
                                        <ul class="list-unstyled mb-0 admin-mobile-meta">
                                            @foreach ($alatItem->details->take(2) as $d)
                                                <li>• {{ $d->nama_alat }} (<strong>{{ $d->jumlah }} {{ $d->satuan }}</strong>)</li>
                                            @endforeach
                                            @if ($alatItem->details->count() > 2)
                                                <li class="fst-italic">+{{ $alatItem->details->count() - 2 }} alat lainnya</li>
                                            @endif
                                        </ul>
                                    </div>
                                @empty
                                    <div class="text-center text-muted small py-4 px-3">Belum ada pengajuan peminjaman alat lab.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Daftar Laboratorium --}}
        <div class="col-12 col-lg-4">
            <div class="card admin-panel mb-0 h-100">
                <div class="card-header d-flex justify-content-between align-items-center pt-3 pb-2 px-3 px-sm-4 admin-bottom-header">
                    <h5 class="admin-section-heading d-flex align-items-center gap-2">
                        <span class="admin-heading-icon icon-bg-teal">
                            <i class="bi bi-building"></i>
                        </span>
                        <span>Daftar Laboratorium</span>
                    </h5>
                </div>
                <div class="admin-subbar d-flex justify-content-between align-items-center gap-2">
                    <small class="text-muted fw-semibold">{{ $lab_managers->count() }} Laboratorium terdaftar</small>
                    <a href="{{ route('lab.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1 text-nowrap" style="font-size: 0.78rem;">
                        Kelola <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="card-body p-3" style="max-height: 390px; overflow-y: auto;">
                    @forelse ($lab_managers as $lm)
                        <div class="admin-list-item d-flex align-items-start gap-3">
                            <div class="admin-avatar-icon icon-bg-blue">
                                <i class="bi bi-building"></i>
                            </div>
                            <div class="min-w-0 flex-grow-1">
                                <div class="d-flex flex-wrap align-items-center gap-1 mb-1">
                                    <span class="admin-mobile-title">{{ $lm->lab->nama_lab ?? '-' }}</span>
                                    @if (!empty($lm->lab?->kode_lab))
                                        <span class="badge icon-bg-indigo">{{ $lm->lab->kode_lab }}</span>
                                    @endif
                                </div>
                                <div class="admin-mobile-meta">
                                    <i class="bi bi-geo-alt me-1"></i>{{ $lm->lab->lokasi ?? '-' }}
                                </div>
                                <div class="admin-mobile-meta mt-1">
                                    <div><strong>Kalab:</strong> {{ $lm->kalab->full_name ?? '-' }}</div>
                                    <div><strong>PLP:</strong> {{ $lm->plp->full_name ?? '-' }}</div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="admin-empty-box text-center py-4 px-3">
                            <span class="admin-stat-icon icon-bg-gray mx-auto mb-2" style="width: 36px; height: 36px; font-size: 1rem;">
                                <i class="bi bi-building-x"></i>
                            </span>
                            <div class="small text-muted mb-0">Belum ada data laboratorium.</div>
                        </div>
                    @endforelse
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

        // 1. Grafik Bar: Jumlah Peminjaman per Laboratorium
        const labNames = @json($peminjaman_per_lab->pluck('nama_lab'));
        const labCounts = @json($peminjaman_per_lab->pluck('peminjaman_labs_count'));
        const barEl = document.querySelector('#chart-peminjaman-per-lab');

        if (barEl && labCounts.some(count => Number(count) > 0)) {
            const chartBar = new ApexCharts(barEl, {
                series: [{
                    name: 'Jumlah Peminjaman Ruang',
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
                        columnWidth: '48%'
                    }
                },
                xaxis: {
                    categories: labNames,
                    labels: { style: { fontSize: '11px' } }
                },
                yaxis: {
                    title: {
                        text: 'Jumlah',
                        style: { fontSize: '11px', fontWeight: 500 }
                    },
                    min: 0,
                    tickAmount: 4
                },
                dataLabels: { enabled: false },
                tooltip: {
                    theme: isDark ? 'dark' : 'light',
                    y: { formatter: val => val + ' pengajuan' }
                },
                grid: { borderColor: gridColor, strokeDashArray: 4 },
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

        // 2. Grafik Donut: Status Seluruh Peminjaman di Sistem (Ruang Lab + Alat)
        const totalApproved = {{ $approved_admin + $selesai_alat_admin }};
        const totalPending = {{ $pending_admin + $pending_alat_admin }};
        const totalRejected = {{ $rejected_admin + $rejected_alat_admin }};
        const totalExpired = {{ $kadaluarsa_admin }};
        const donutTotal = totalApproved + totalPending + totalRejected + totalExpired;
        const donutEl = document.querySelector('#chart-status-peminjaman');

        if (donutEl && donutTotal > 0) {
            const chartDonut = new ApexCharts(donutEl, {
                series: [totalApproved, totalPending, totalRejected, totalExpired],
                labels: ['Disetujui / Selesai', 'Pending', 'Ditolak', 'Kadaluarsa'],
                colors: ['#10b981', '#f59e0b', '#ef4444', '#64748b'],
                chart: {
                    type: 'donut',
                    height: 270,
                    foreColor: foreColor,
                    fontFamily: 'inherit'
                },
                stroke: { show: false },
                legend: {
                    position: 'bottom',
                    fontSize: '11px',
                    labels: { colors: foreColor }
                },
                plotOptions: {
                    pie: {
                        donut: {
                            size: '68%',
                            labels: {
                                show: true,
                                value: {
                                    show: true,
                                    fontSize: '18px',
                                    fontWeight: 700,
                                    color: isDark ? '#f8fafc' : '#0f172a'
                                },
                                total: {
                                    show: true,
                                    label: 'Total',
                                    color: foreColor,
                                    formatter: () => donutTotal
                                }
                            }
                        }
                    }
                },
                tooltip: {
                    theme: isDark ? 'dark' : 'light',
                    y: { formatter: val => val + ' pengajuan' }
                },
                dataLabels: { enabled: false },
                responsive: [{
                    breakpoint: 576,
                    options: {
                        chart: { height: 240 }
                    }
                }]
            });
            chartDonut.render();
        }
    </script>
@endsection
