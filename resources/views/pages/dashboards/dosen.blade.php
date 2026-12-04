@extends('layouts.app')

@section('styles')
    @include('pages.dashboards.partials.compact-hero-styles')
    <style>
        /* Refined Dosen Panels & Surfaces */
        .dash-panel {
            background: var(--bs-card-bg, #ffffff);
            border: 1px solid rgba(15, 23, 42, 0.08);
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }

        .dash-panel .card-header {
            background: transparent;
            border-bottom: 0;
        }

        [data-bs-theme="dark"] .dash-panel {
            background-color: #1b1e2c;
            border-color: rgba(255, 255, 255, 0.08);
            box-shadow: none;
        }

        /* Compact Signature Alert Strip */
        .dash-signature-alert {
            background-color: #fffbeb;
            border: 1px solid rgba(245, 158, 11, 0.42);
            border-radius: 14px;
            padding: 0.78rem 1.15rem;
        }

        .dash-sig-title {
            color: #b45309;
            font-weight: 700;
        }

        .dash-sig-desc {
            color: #78716c;
        }

        [data-bs-theme="dark"] .dash-signature-alert {
            background-color: rgba(245, 158, 11, 0.07);
            border-color: rgba(245, 158, 11, 0.34);
        }

        [data-bs-theme="dark"] .dash-sig-title {
            color: #fbbf24;
        }

        [data-bs-theme="dark"] .dash-sig-desc {
            color: #cbd5e1;
        }

        /* Centered Icon Boxes & Color Tokens */
        .dash-icon-box,
        .dash-stat-icon,
        .dash-heading-icon,
        .dash-dropdown-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            line-height: 1;
        }

        .dash-icon-box {
            width: 42px;
            height: 42px;
            border-radius: 11px;
            font-size: 1.15rem;
        }

        .dash-stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            font-size: 1.15rem;
        }

        .dash-heading-icon {
            width: 24px;
            height: 24px;
            border-radius: 7px;
            font-size: 0.8rem;
        }

        .dash-dropdown-icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            font-size: 0.95rem;
        }

        .dash-icon-box .bi,
        .dash-stat-icon .bi,
        .dash-heading-icon .bi,
        .dash-dropdown-icon .bi,
        .today-empty-box .bi {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            line-height: 1;
        }

        .dash-icon-box .bi::before,
        .dash-stat-icon .bi::before,
        .dash-heading-icon .bi::before,
        .dash-dropdown-icon .bi::before,
        .today-empty-box .bi::before {
            vertical-align: 0 !important;
            line-height: 1;
        }

        .icon-bg-amber {
            background-color: #fef3c7;
            color: #d97706;
            border: 1px solid rgba(217, 119, 6, 0.18);
        }

        .icon-bg-purple {
            background-color: #f3e8ff;
            color: #7c3aed;
            border: 1px solid rgba(124, 58, 237, 0.18);
        }

        .icon-bg-blue {
            background-color: #e0f2fe;
            color: #0284c7;
            border: 1px solid rgba(2, 132, 199, 0.18);
        }

        .icon-bg-teal {
            background-color: #ccfbf1;
            color: #0d9488;
            border: 1px solid rgba(13, 148, 136, 0.18);
        }

        .icon-bg-indigo {
            background-color: #e0e7ff;
            color: #435ebe;
            border: 1px solid rgba(67, 94, 190, 0.18);
        }

        .icon-bg-green {
            background-color: #dcfce7;
            color: #16a34a;
            border: 1px solid rgba(22, 163, 74, 0.18);
        }

        .icon-bg-red {
            background-color: #fee2e2;
            color: #dc2626;
            border: 1px solid rgba(220, 38, 38, 0.18);
        }

        .icon-bg-gray {
            background-color: #f1f5f9;
            color: #475569;
            border: 1px solid rgba(71, 85, 105, 0.16);
        }

        [data-bs-theme="dark"] .icon-bg-amber {
            background-color: rgba(245, 158, 11, 0.14);
            color: #fbbf24;
            border-color: rgba(251, 191, 36, 0.26);
        }

        [data-bs-theme="dark"] .icon-bg-purple {
            background-color: rgba(139, 92, 246, 0.15);
            color: #a78bfa;
            border-color: rgba(167, 139, 250, 0.26);
        }

        [data-bs-theme="dark"] .icon-bg-blue {
            background-color: rgba(14, 165, 233, 0.14);
            color: #38bdf8;
            border-color: rgba(56, 189, 248, 0.25);
        }

        [data-bs-theme="dark"] .icon-bg-teal {
            background-color: rgba(20, 184, 166, 0.14);
            color: #2dd4bf;
            border-color: rgba(45, 212, 191, 0.25);
        }

        [data-bs-theme="dark"] .icon-bg-indigo {
            background-color: rgba(99, 102, 241, 0.16);
            color: #818cf8;
            border-color: rgba(129, 140, 248, 0.28);
        }

        [data-bs-theme="dark"] .icon-bg-green {
            background-color: rgba(16, 185, 129, 0.14);
            color: #34d399;
            border-color: rgba(52, 211, 153, 0.25);
        }

        [data-bs-theme="dark"] .icon-bg-red {
            background-color: rgba(239, 68, 68, 0.15);
            color: #f87171;
            border-color: rgba(248, 113, 113, 0.28);
        }

        [data-bs-theme="dark"] .icon-bg-gray {
            background-color: rgba(148, 163, 184, 0.13);
            color: #94a3b8;
            border-color: rgba(148, 163, 184, 0.22);
        }

        /* Quick Action Tiles */
        .dash-action-tile {
            background-color: #f8fafc;
            border: 1px solid rgba(15, 23, 42, 0.08);
            border-radius: 12px;
            padding: 0.85rem 0.95rem;
            color: inherit;
            text-decoration: none;
            gap: 0.82rem;
            transition: transform 0.2s ease, border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
        }

        .dash-action-tile:hover {
            transform: translateY(-2px);
            border-color: rgba(var(--bs-primary-rgb), 0.38);
            background-color: #ffffff;
            box-shadow: 0 6px 16px rgba(15, 23, 42, 0.06);
            color: inherit;
        }

        [data-bs-theme="dark"] .dash-action-tile {
            background-color: rgba(255, 255, 255, 0.025);
            border-color: rgba(255, 255, 255, 0.07);
        }

        [data-bs-theme="dark"] .dash-action-tile:hover {
            background-color: rgba(255, 255, 255, 0.055);
            border-color: rgba(129, 140, 248, 0.38);
            box-shadow: none;
        }

        .dash-action-title {
            font-size: 0.87rem;
            font-weight: 700;
            color: var(--bs-body-color);
            line-height: 1.25;
        }

        .dash-action-sub {
            font-size: 0.74rem;
            color: var(--bs-secondary-color, #64748b);
            line-height: 1.3;
        }

        [data-bs-theme="dark"] .dash-action-title {
            color: #f1f5f9;
        }

        [data-bs-theme="dark"] .dash-action-sub {
            color: #94a3b8;
        }

        /* Section Headings */
        .dash-section-heading {
            font-size: 0.92rem;
            font-weight: 700;
            color: var(--bs-body-color);
            margin-bottom: 0;
        }

        [data-bs-theme="dark"] .dash-section-heading {
            color: #e2e8f0;
        }

        /* Compact Stat Cards */
        .dash-stat-card {
            background: var(--bs-card-bg, #ffffff);
            border: 1px solid rgba(15, 23, 42, 0.08);
            border-radius: 14px;
            padding: 0.95rem 1.05rem;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
            transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .dash-stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
        }

        [data-bs-theme="dark"] .dash-stat-card {
            background-color: #1b1e2c;
            border-color: rgba(255, 255, 255, 0.08);
            box-shadow: none;
        }

        [data-bs-theme="dark"] .dash-stat-card:hover {
            border-color: rgba(255, 255, 255, 0.16);
            box-shadow: none;
        }

        .dash-stat-card.is-danger {
            border-color: rgba(220, 38, 38, 0.42);
            background-color: #fff8f8;
        }

        .dash-stat-card.is-danger .dash-stat-value {
            color: #dc2626 !important;
        }

        [data-bs-theme="dark"] .dash-stat-card.is-danger {
            border-color: rgba(248, 113, 113, 0.42);
            background-color: rgba(239, 68, 68, 0.06);
        }

        [data-bs-theme="dark"] .dash-stat-card.is-danger .dash-stat-value {
            color: #f87171 !important;
        }

        .dash-stat-card.is-warning {
            border-color: rgba(217, 119, 6, 0.45);
            background-color: #fffdf5;
        }

        .dash-stat-card.is-warning .dash-stat-value {
            color: #d97706 !important;
        }

        [data-bs-theme="dark"] .dash-stat-card.is-warning {
            border-color: rgba(251, 191, 36, 0.42);
            background-color: rgba(245, 158, 11, 0.06);
        }

        [data-bs-theme="dark"] .dash-stat-card.is-warning .dash-stat-value {
            color: #fbbf24 !important;
        }

        .dash-stat-body {
            min-width: 0;
            flex: 1 1 auto;
        }

        .dash-stat-label {
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--bs-secondary-color, #64748b);
            line-height: 1.25;
        }

        .dash-stat-value {
            font-size: 1.4rem;
            font-weight: 800;
            line-height: 1.15;
            color: var(--bs-body-color);
        }

        .dash-stat-sub {
            font-size: 0.71rem;
            color: var(--bs-secondary-color, #64748b);
            line-height: 1.25;
        }

        [data-bs-theme="dark"] .dash-stat-label,
        [data-bs-theme="dark"] .dash-stat-sub {
            color: #94a3b8;
        }

        [data-bs-theme="dark"] .dash-stat-value {
            color: #f8fafc;
        }

        /* Jadwal Mengajar Hari Ini Widgets */
        .today-widget-item {
            border: 1px solid #e2e8f0;
            border-radius: 13px;
            padding: 0.9rem 1rem;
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
            border-radius: 12px;
            background-color: #f8fafc;
        }

        .today-day-badge {
            width: auto !important;
            display: inline-flex;
            align-items: center;
        }

        [data-bs-theme="dark"] .today-widget-item {
            background-color: rgba(255, 255, 255, 0.025);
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
            background-color: rgba(255, 255, 255, 0.018);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        /* Chart Empty Ruled Band */
        .dash-chart-empty {
            min-height: 170px;
            border-top: 1px solid rgba(15, 23, 42, 0.08);
            border-bottom: 1px solid rgba(15, 23, 42, 0.08);
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 1.5rem 1rem;
        }

        [data-bs-theme="dark"] .dash-chart-empty {
            border-top-color: rgba(255, 255, 255, 0.08);
            border-bottom-color: rgba(255, 255, 255, 0.08);
        }

        #chart-tren-peminjaman-kalab,
        #chart-status-peminjaman-kalab {
            min-width: 0;
        }

        /* Sub-bar & Clean Tables */
        .dash-subbar {
            min-height: 44px;
            padding: 0.5rem 1.25rem;
            border-top: 1px solid rgba(15, 23, 42, 0.06);
            border-bottom: 1px solid rgba(15, 23, 42, 0.06);
            background-color: rgba(15, 23, 42, 0.02);
        }

        [data-bs-theme="dark"] .dash-subbar {
            border-top-color: rgba(255, 255, 255, 0.06);
            border-bottom-color: rgba(255, 255, 255, 0.06);
            background-color: rgba(255, 255, 255, 0.015);
        }

        .dash-table {
            font-size: 0.85rem;
        }

        .dash-table thead th {
            background: transparent !important;
            color: var(--bs-secondary-color, #64748b) !important;
            font-size: 0.78rem;
            font-weight: 600;
            padding: 0.7rem 1.15rem;
            border-bottom: 1px solid rgba(15, 23, 42, 0.07) !important;
            white-space: nowrap;
        }

        .dash-table tbody td {
            padding: 0.78rem 1.15rem;
            border-color: rgba(15, 23, 42, 0.06);
        }

        [data-bs-theme="dark"] .dash-table {
            color: #e2e8f0;
            border-color: rgba(255, 255, 255, 0.06);
        }

        [data-bs-theme="dark"] .dash-table thead th {
            color: #94a3b8 !important;
            border-bottom-color: rgba(255, 255, 255, 0.08) !important;
        }

        [data-bs-theme="dark"] .dash-table tbody td {
            border-color: rgba(255, 255, 255, 0.06);
        }

        /* Mobile Card Lists for Data Tables (< 768px) */
        .dash-mobile-item {
            padding: 0.85rem 1rem;
            border-bottom: 1px solid rgba(15, 23, 42, 0.07);
        }

        .dash-mobile-item:last-child {
            border-bottom: 0;
        }

        [data-bs-theme="dark"] .dash-mobile-item {
            border-bottom-color: rgba(255, 255, 255, 0.07);
        }

        .dash-mobile-title {
            font-size: 0.86rem;
            font-weight: 700;
            color: var(--bs-body-color);
            line-height: 1.3;
        }

        [data-bs-theme="dark"] .dash-mobile-title {
            color: #f1f5f9;
        }

        .dash-mobile-meta {
            font-size: 0.76rem;
            color: var(--bs-secondary-color, #64748b);
            line-height: 1.35;
        }

        [data-bs-theme="dark"] .dash-mobile-meta {
            color: #94a3b8;
        }

        @media (min-width: 992px) {
            .dash-bottom-header {
                min-height: 54px;
            }
        }

        @media (max-width: 575.98px) {
            .dash-section {
                margin-bottom: 1rem !important;
            }

            .dash-panel {
                border-radius: 14px;
            }

            .dash-signature-alert {
                padding: 0.82rem 0.95rem;
                border-radius: 13px;
            }

            .dash-signature-alert .btn {
                width: 100%;
                padding: 0.52rem 0.9rem;
            }

            .dash-panel-cta {
                width: 100%;
                justify-content: center;
                padding-top: 0.45rem;
                padding-bottom: 0.45rem;
            }

            .dash-section-heading {
                font-size: 0.86rem;
            }

            .dash-icon-box {
                width: 36px;
                height: 36px;
                font-size: 1rem;
                border-radius: 10px;
            }

            .dash-action-tile {
                flex-direction: column;
                align-items: flex-start !important;
                gap: 0.55rem;
                padding: 0.82rem 0.85rem;
            }

            .dash-action-text {
                width: 100%;
            }

            .dash-action-title {
                font-size: 0.81rem;
                white-space: normal !important;
                overflow: visible !important;
                text-overflow: clip !important;
            }

            .dash-action-sub {
                font-size: 0.71rem;
                margin-top: 0.12rem;
                white-space: normal !important;
                overflow: visible !important;
                text-overflow: clip !important;
            }

            .dash-stat-card {
                display: grid !important;
                grid-template-columns: auto minmax(0, 1fr);
                column-gap: 0.65rem;
                row-gap: 0.14rem;
                align-items: center;
                padding: 0.85rem 0.88rem;
                border-radius: 13px;
            }

            .dash-stat-body {
                display: contents;
            }

            .dash-stat-icon {
                grid-column: 1;
                grid-row: 1;
                width: 36px;
                height: 36px;
                font-size: 1rem;
                border-radius: 10px;
            }

            .dash-stat-value {
                grid-column: 2;
                grid-row: 1;
                font-size: 1.38rem;
                line-height: 1.1;
            }

            .dash-stat-label {
                grid-column: 1 / -1;
                grid-row: 2;
                margin-top: 0.35rem;
                font-size: 0.77rem;
                white-space: normal !important;
                overflow: visible !important;
                text-overflow: clip !important;
            }

            .dash-stat-sub {
                grid-column: 1 / -1;
                grid-row: 3;
                font-size: 0.7rem;
                white-space: normal !important;
                overflow: visible !important;
                text-overflow: clip !important;
            }

            .today-empty-box {
                padding: 1.25rem 0.95rem !important;
            }

            .dash-chart-empty {
                min-height: 112px;
                padding: 1.1rem 0.85rem;
            }

            .dash-subbar {
                flex-wrap: wrap;
                row-gap: 0.45rem;
                padding: 0.6rem 0.95rem;
            }

            .dash-table thead th,
            .dash-table tbody td {
                padding: 0.65rem 0.9rem;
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
                    <span id="hero-date-month"
                        class="hero-date-month">{{ strtoupper($nowHero->translatedFormat('M')) }}</span>
                    <span id="hero-date-day" class="hero-date-day">{{ $nowHero->format('d') }}</span>
                </div>
                <div class="hero-header-stack">
                    <div class="hero-meta-row">
                        <span id="dashboard-day-time" class="hero-meta-time">
                            {{ $nowHero->translatedFormat('l') }} &middot; {{ $nowHero->format('H.i') }} WIB
                        </span>
                        <span class="hero-role-badge">
                            {{ $is_kalab_dosen ? 'Kepala Laboratorium' : 'Dosen Pengampu' }}
                        </span>
                    </div>
                    <h4 class="hero-greeting">
                        Halo, {{ $user->nama_asli ?? $user->full_name }}
                    </h4>
                </div>
                <p class="hero-subtitle">
                    @if ($is_kalab_dosen && $my_lab_managers->isNotEmpty())
                        Kepala Lab: <strong>{{ $my_lab_managers->pluck('lab.nama_lab')->filter()->join(', ') }}
                            ({{ $my_lab_managers->pluck('lab.kode_lab')->filter()->join(', ') }})</strong>
                    @elseif ($is_kalab_dosen)
                        Pantau pengajuan laboratorium, persetujuan Kalab, dan jadwal mengajar Anda.
                    @else
                        Kelola pengesahan logbook praktikum dan pantau jadwal mengajar Anda.
                    @endif
                </p>
            </div>

            @if ($is_kalab_dosen)
                <div class="dropdown hero-cta-wrap">
                    <button class="btn btn-primary hero-cta-btn dropdown-toggle" type="button" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <i class="bi bi-check2-square"></i>
                        <span>Tinjau Persetujuan</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-4 p-2">
                        <li>
                            <a class="dropdown-item py-2 px-3 rounded-3 d-flex align-items-center justify-content-between gap-3"
                                href="{{ route('approval.index') }}">
                                <span class="d-flex align-items-center gap-2">
                                    <span class="dash-dropdown-icon icon-bg-amber">
                                        <i class="bi bi-check2-square"></i>
                                    </span>
                                    <span class="fw-semibold">Approval Peminjaman</span>
                                </span>
                                @if ($pending_kalab > 0)
                                    <span class="badge bg-warning text-dark rounded-pill">{{ $pending_kalab }}</span>
                                @endif
                            </a>
                        </li>
                        <li>
                            <hr class="dropdown-divider my-1">
                        </li>
                        <li>
                            <a class="dropdown-item py-2 px-3 rounded-3 d-flex align-items-center justify-content-between gap-3"
                                href="{{ route('logbook.approval.index') }}">
                                <span class="d-flex align-items-center gap-2">
                                    <span class="dash-dropdown-icon icon-bg-blue">
                                        <i class="bi bi-pen-fill"></i>
                                    </span>
                                    <span class="fw-semibold">Approval Logbook</span>
                                </span>
                                @if ($logbook_pending_dosen > 0)
                                    <span class="badge bg-primary rounded-pill">{{ $logbook_pending_dosen }}</span>
                                @endif
                            </a>
                        </li>
                    </ul>
                </div>
            @else
                <div class="hero-cta-wrap">
                    <a href="{{ route('logbook.approval.index') }}" class="btn btn-primary hero-cta-btn">
                        <i class="bi bi-pen-fill"></i>
                        <span>Approval Logbook</span>
                        @if ($logbook_pending_dosen > 0)
                            <span class="badge bg-warning text-dark rounded-pill">{{ $logbook_pending_dosen }}</span>
                        @endif
                    </a>
                </div>
            @endif
        </div>
    </div>

    @if ($show_signature_alert)
        <div
            class="dash-signature-alert dash-section mb-4 d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-2 gap-md-3">
            <div class="d-flex align-items-start align-items-sm-center gap-2 small">
                <i class="bi bi-exclamation-triangle-fill text-warning flex-shrink-0 mt-1 mt-sm-0"></i>
                <div>
                    <strong class="dash-sig-title">TTD digital belum diunggah.</strong>
                    <span class="dash-sig-desc ms-sm-1">Unggah agar proses persetujuan peminjaman maupun logbook praktikum
                        dapat berjalan lancar.</span>
                </div>
            </div>
            <a href="{{ route('profile.index') }}#ttd"
                class="btn btn-warning btn-sm fw-semibold rounded-3 text-nowrap px-3">
                <i class="bi bi-pen-fill me-1"></i>Upload TTD Digital
            </a>
        </div>
    @endif

    {{-- ===== QUICK ACTIONS ===== --}}
    <section class="row dash-section mb-4">
        <div class="col-12">
            <div class="card dash-panel mb-0">
                <div class="card-header pt-3 pb-2 px-3 px-sm-4">
                    <h5 class="dash-section-heading d-flex align-items-center gap-2">
                        <span class="dash-heading-icon icon-bg-amber">
                            <i class="bi bi-lightning-charge-fill"></i>
                        </span>
                        <span>{{ $is_kalab_dosen ? 'Aksi Cepat — Area Kepala Laboratorium (Kalab)' : 'Aksi Cepat — Area Dosen Pengampu Praktikum' }}</span>
                    </h5>
                </div>
                <div class="card-body px-3 px-sm-4 pt-2 pb-3 pb-sm-4">
                    <div class="row g-2 g-sm-3">
                        @if ($is_kalab_dosen)
                            <div class="col-6 col-md-4">
                                <a href="{{ route('approval.index') }}"
                                    class="dash-action-tile d-flex align-items-center h-100">
                                    <div class="dash-icon-box icon-bg-amber">
                                        <i class="bi bi-check2-square"></i>
                                    </div>
                                    <div class="dash-action-text min-w-0 flex-grow-1">
                                        <div class="dash-action-title text-truncate">Approval Peminjaman</div>
                                        <div class="dash-action-sub text-truncate">
                                            @if ($pending_kalab > 0)
                                                <span
                                                    class="badge bg-warning text-dark px-2 py-0 rounded-pill">{{ $pending_kalab }}
                                                    Menunggu</span>
                                            @else
                                                Persetujuan Kalab
                                            @endif
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-6 col-md-4">
                                <a href="{{ route('presensi.monitoring') }}"
                                    class="dash-action-tile d-flex align-items-center h-100">
                                    <div class="dash-icon-box icon-bg-green">
                                        <i class="bi bi-display-fill"></i>
                                    </div>
                                    <div class="dash-action-text min-w-0 flex-grow-1">
                                        <div class="dash-action-title text-truncate">Monitoring Presensi</div>
                                        <div class="dash-action-sub text-truncate">Pantau Presensi Lab</div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-6 col-md-4">
                                <a href="{{ route('inventaris-ruangan.index') }}"
                                    class="dash-action-tile d-flex align-items-center h-100">
                                    <div class="dash-icon-box icon-bg-indigo">
                                        <i class="bi bi-box-seam-fill"></i>
                                    </div>
                                    <div class="dash-action-text min-w-0 flex-grow-1">
                                        <div class="dash-action-title text-truncate">Daftar Inventaris (DIR)</div>
                                        <div class="dash-action-sub text-truncate">Inventaris Ruang Lab</div>
                                    </div>
                                </a>
                            </div>
                        @endif

                        <div class="col-6 col-md-4">
                            <a href="{{ route('logbook.approval.index') }}"
                                class="dash-action-tile d-flex align-items-center h-100">
                                <div class="dash-icon-box icon-bg-blue">
                                    <i class="bi bi-pen-fill"></i>
                                </div>
                                <div class="dash-action-text min-w-0 flex-grow-1">
                                    <div class="dash-action-title text-truncate">Approval Logbook</div>
                                    <div class="dash-action-sub text-truncate">
                                        @if ($logbook_pending_dosen > 0)
                                            <span
                                                class="badge bg-primary px-2 py-0 rounded-pill">{{ $logbook_pending_dosen }}
                                                menunggu TTD</span>
                                        @else
                                            {{ $logbook_pending_dosen }} menunggu TTD
                                        @endif
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-6 col-md-4">
                            <a href="{{ route('jadwal-lab.index') }}"
                                class="dash-action-tile d-flex align-items-center h-100">
                                <div class="dash-icon-box icon-bg-teal">
                                    <i class="bi bi-calendar-week"></i>
                                </div>
                                <div class="dash-action-text min-w-0 flex-grow-1">
                                    <div class="dash-action-title text-truncate">Jadwal Lab</div>
                                    <div class="dash-action-sub text-truncate">Jadwal Penggunaan Ruang</div>
                                </div>
                            </a>
                        </div>
                        <div class="{{ $is_kalab_dosen ? 'col-6' : 'col-12' }} col-md-4">
                            <a href="{{ route('profile.index') }}"
                                class="dash-action-tile d-flex align-items-center h-100">
                                <div class="dash-icon-box icon-bg-purple">
                                    <i class="bi bi-person-gear"></i>
                                </div>
                                <div class="dash-action-text min-w-0 flex-grow-1">
                                    <div class="dash-action-title text-truncate">Profil &amp; TTD</div>
                                    <div class="dash-action-sub text-truncate">Tanda Tangan Digital</div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== JADWAL MENGAJAR HARI INI ===== --}}
    <section class="row dash-section mb-4">
        <div class="col-12">
            <div class="card dash-panel mb-0">
                <div
                    class="card-header d-flex flex-wrap justify-content-between align-items-start align-items-sm-center gap-2 pt-3 pb-2 px-3 px-sm-4">
                    <div>
                        <h5 class="dash-section-heading d-flex align-items-center flex-wrap gap-2">
                            <span class="dash-heading-icon icon-bg-indigo">
                                <i class="bi bi-calendar-day-fill"></i>
                            </span>
                            <span>Jadwal Mengajar Hari Ini</span>
                            <span
                                class="badge rounded-pill today-day-badge {{ $today_hari_name ? 'bg-primary' : 'bg-secondary' }}">
                                {{ $today_hari_name ?? 'Akhir Pekan' }}
                            </span>
                        </h5>
                        <p class="mb-0 mt-1 small text-muted">
                            @if ($active_periode_jadwal)
                                {{ $active_periode_jadwal->nama_periode }}
                            @else
                                Belum ada periode jadwal aktif.
                            @endif
                        </p>
                    </div>
                    <a href="{{ route('jadwal-lab.index') }}"
                        class="btn btn-sm btn-outline-primary rounded-pill px-3 text-nowrap dash-panel-cta d-inline-flex align-items-center justify-content-center">
                        <i class="bi bi-calendar-week me-1"></i>Lihat Jadwal Saya
                    </a>
                </div>
                <div class="card-body px-3 px-sm-4 pt-2 pb-3 pb-sm-4">
                    @if ($jadwal_hari_ini_dosen->isNotEmpty())
                        <div class="row g-2 g-sm-3">
                            @foreach ($jadwal_hari_ini_dosen as $jadwalItem)
                                <div class="col-12 col-md-6 col-xl-4">
                                    <div class="today-widget-item h-100 d-flex flex-column justify-content-between">
                                        <div>
                                            <div
                                                class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                                                <span class="today-time-pill text-nowrap">
                                                    <i class="bi bi-clock me-1"></i>{{ $jadwalItem->waktu_mulai }} –
                                                    {{ $jadwalItem->waktu_berakhir }}
                                                </span>
                                                <span class="badge today-room-pill">
                                                    {{ $jadwalItem->nama_ruangan }}
                                                </span>
                                            </div>
                                            <h6 class="fw-bold mb-2">{{ $jadwalItem->mata_kuliah }}</h6>
                                            <div class="d-flex flex-wrap gap-1">
                                                @if ($jadwalItem->jenis)
                                                    <span class="badge bg-primary"
                                                        style="font-size: 0.72rem;">{{ $jadwalItem->jenis }}</span>
                                                @endif
                                                @if ($jadwalItem->kelas)
                                                    <span class="badge today-meta-chip">{{ $jadwalItem->kelas }}</span>
                                                @endif
                                                @if ($jadwalItem->program_studi)
                                                    <span
                                                        class="badge today-meta-chip">{{ $jadwalItem->program_studi }}</span>
                                                @endif
                                            </div>
                                        </div>
                                        @if (trim((string) $jadwalItem->catatan) !== '')
                                            <div class="small today-subtext mt-2 pt-2 border-top">
                                                <i class="bi bi-sticky me-1"></i>{{ $jadwalItem->catatan }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="today-empty-box text-center py-4 px-3">
                            <span class="dash-icon-box icon-bg-indigo mx-auto mb-2"
                                style="width: 36px; height: 36px; font-size: 1rem;">
                                <i class="bi bi-calendar2-check"></i>
                            </span>
                            <div class="fw-semibold mb-1">
                                @if (!$today_hari_name)
                                    Tidak ada jadwal perkuliahan laboratorium di hari libur.
                                @elseif (!$active_periode_jadwal)
                                    Periode jadwal perkuliahan aktif belum dipublikasikan.
                                @else
                                    Tidak ada jadwal mengajar Anda pada hari {{ $today_hari_name }}.
                                @endif
                            </div>
                            <small class="today-subtext d-block">Buka halaman Jadwal Lab untuk melihat jadwal mingguan
                                lengkap Anda.</small>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    @if ($has_dosen_logbook_section)
        @if ($is_kalab_dosen)
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                <h6 class="dash-section-heading d-flex align-items-center gap-2">
                    <span class="dash-heading-icon icon-bg-indigo">
                        <i class="bi bi-journal-check"></i>
                    </span>
                    <span>Logbook Praktikum yang Anda Ampu</span>
                </h6>
                <small class="text-muted">Praktikum terhubung dengan Anda sebagai dosen pengampu</small>
            </div>
        @endif

        {{-- ===== STATISTIK & ANTRIAN LOGBOOK DOSEN PENGAMPU ===== --}}
        <section class="row g-2 g-sm-3 dash-section mb-4">
            <div class="col-6 col-lg-3">
                <div
                    class="dash-stat-card h-100 d-flex align-items-center gap-2 gap-sm-3 {{ $logbook_pending_dosen > 0 ? 'is-warning' : '' }}">
                    <div class="dash-stat-icon icon-bg-amber">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                    <div class="dash-stat-body min-w-0">
                        <div class="dash-stat-label text-truncate">Menunggu TTD Logbook</div>
                        <div class="dash-stat-value">{{ $logbook_pending_dosen }}</div>
                        <div class="dash-stat-sub text-truncate">Perlu pengesahan Anda</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="dash-stat-card h-100 d-flex align-items-center gap-2 gap-sm-3">
                    <div class="dash-stat-icon icon-bg-green">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                    <div class="dash-stat-body min-w-0">
                        <div class="dash-stat-label text-truncate">Logbook Disetujui</div>
                        <div class="dash-stat-value">{{ $logbook_approved_dosen }}</div>
                        <div class="dash-stat-sub text-truncate">Pertemuan bertanda tangan</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="dash-stat-card h-100 d-flex align-items-center gap-2 gap-sm-3">
                    <div class="dash-stat-icon icon-bg-indigo">
                        <i class="bi bi-journal-bookmark-fill"></i>
                    </div>
                    <div class="dash-stat-body min-w-0">
                        <div class="dash-stat-label text-truncate">MK Praktikum Diampu</div>
                        <div class="dash-stat-value">{{ $logbook_books_dosen }}</div>
                        <div class="dash-stat-sub text-truncate">Buku logbook terhubung</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="dash-stat-card h-100 d-flex align-items-center gap-2 gap-sm-3">
                    <div class="dash-stat-icon icon-bg-blue">
                        <i class="bi bi-lightning-charge-fill"></i>
                    </div>
                    <div class="dash-stat-body min-w-0">
                        <div class="dash-stat-label text-truncate">Auto-Approve Logbook</div>
                        <div class="dash-stat-value">{{ $logbook_auto_approve_active ? 'Aktif' : 'Manual' }}</div>
                        <div class="dash-stat-sub text-truncate">Pengaturan izin Anda</div>
                    </div>
                </div>
            </div>
        </section>

        <section class="row dash-section mb-4">
            <div class="col-12">
                <div class="card dash-panel mb-0">
                    <div
                        class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2 pt-3 pb-2 px-3 px-sm-4">
                        <h5 class="dash-section-heading d-flex align-items-center gap-2">
                            <span class="dash-heading-icon icon-bg-indigo">
                                <i class="bi bi-journal-check"></i>
                            </span>
                            <span>Logbook Menunggu Tanda Tangan Anda</span>
                        </h5>
                    </div>
                    <div class="dash-subbar d-flex justify-content-between align-items-center gap-2">
                        <small class="text-muted fw-semibold">Pengajuan terbaru dari PLP untuk praktikum yang Anda
                            ampu</small>
                        <a href="{{ route('logbook.approval.index') }}"
                            class="btn btn-sm btn-primary rounded-pill px-3 py-1 text-nowrap" style="font-size: 0.78rem;">
                            Kelola Semua <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                    <div class="card-body p-0">
                        <div class="d-none d-md-block">
                            <div class="table-responsive">
                                <table class="table dash-table table-hover align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>Mata Kuliah &amp; Kelas</th>
                                            <th>Pertemuan</th>
                                            <th>Laboratorium</th>
                                            <th>PLP</th>
                                            <th>Tanggal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($logbook_pending_list_dosen as $lbItem)
                                            <tr>
                                                <td class="fw-semibold">
                                                    {{ $lbItem->logbook->nama_mk ?? '-' }}
                                                    ({{ $lbItem->logbook->kelas ?? '-' }})
                                                </td>
                                                <td>Minggu ke-{{ $lbItem->minggu_ke }}: {{ $lbItem->judul_praktikum }}
                                                </td>
                                                <td>{{ $lbItem->logbook->lab->kode_lab ?? '-' }}</td>
                                                <td>{{ $lbItem->logbook->plp->nama_asli ?? '-' }}</td>
                                                <td>{{ $lbItem->tanggal_pelaksanaan ? $lbItem->tanggal_pelaksanaan->format('d/m/Y') : '-' }}
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center text-muted py-4">
                                                    Tidak ada logbook praktikum yang menunggu tanda tangan Anda.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="d-md-none dash-mobile-list">
                            @forelse ($logbook_pending_list_dosen as $lbItem)
                                <div class="dash-mobile-item">
                                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                        <div class="dash-mobile-title">
                                            {{ $lbItem->logbook->nama_mk ?? '-' }} ({{ $lbItem->logbook->kelas ?? '-' }})
                                        </div>
                                        <span
                                            class="badge today-room-pill flex-shrink-0">{{ $lbItem->logbook->lab->kode_lab ?? '-' }}</span>
                                    </div>
                                    <div class="small mb-1">Minggu ke-{{ $lbItem->minggu_ke }}:
                                        {{ $lbItem->judul_praktikum }}</div>
                                    <div class="d-flex flex-wrap justify-content-between gap-1 dash-mobile-meta">
                                        <span><i
                                                class="bi bi-person-workspace me-1"></i>{{ $lbItem->logbook->plp->nama_asli ?? '-' }}</span>
                                        <span><i
                                                class="bi bi-calendar3 me-1"></i>{{ $lbItem->tanggal_pelaksanaan ? $lbItem->tanggal_pelaksanaan->format('d/m/Y') : '-' }}</span>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center text-muted small py-4 px-3">
                                    Tidak ada logbook praktikum yang menunggu tanda tangan Anda.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    @if ($is_kalab_dosen)
        {{-- ===== KARTU STATISTIK LAB KALAB ===== --}}
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <h6 class="dash-section-heading d-flex align-items-center gap-2">
                <span class="dash-heading-icon icon-bg-teal">
                    <i class="bi bi-speedometer2"></i>
                </span>
                <span>Statistik Laboratorium Anda</span>
            </h6>
            <small class="text-muted">Data difilter sesuai lab tanggung jawab Anda</small>
        </div>

        <section class="row g-2 g-sm-3 dash-section mb-4">
            <div class="col-6 col-lg-3">
                <div class="dash-stat-card h-100 d-flex align-items-center gap-2 gap-sm-3">
                    <div class="dash-stat-icon icon-bg-teal">
                        <i class="bi bi-building-check"></i>
                    </div>
                    <div class="dash-stat-body min-w-0">
                        <div class="dash-stat-label text-truncate">Lab Dikelola</div>
                        <div class="dash-stat-value">{{ $total_lab_kalab }}</div>
                        <div class="dash-stat-sub text-truncate">Unit Laboratorium</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="dash-stat-card h-100 d-flex align-items-center gap-2 gap-sm-3">
                    <div class="dash-stat-icon icon-bg-purple">
                        <i class="bi bi-mortarboard-fill"></i>
                    </div>
                    <div class="dash-stat-body min-w-0">
                        <div class="dash-stat-label text-truncate">Peminjam Lab</div>
                        <div class="dash-stat-value">{{ $total_mahasiswa_kalab }}</div>
                        <div class="dash-stat-sub text-truncate">Mahasiswa unik</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="dash-stat-card h-100 d-flex align-items-center gap-2 gap-sm-3">
                    <div class="dash-stat-icon icon-bg-indigo">
                        <i class="bi bi-file-earmark-text-fill"></i>
                    </div>
                    <div class="dash-stat-body min-w-0">
                        <div class="dash-stat-label text-truncate">Total Peminjaman</div>
                        <div class="dash-stat-value">{{ $total_peminjaman_by_kalab }}</div>
                        <div class="dash-stat-sub text-truncate">Semua riwayat pengajuan</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="dash-stat-card h-100 d-flex align-items-center gap-2 gap-sm-3"
                    title="Mahasiswa dengan peminjaman aktif hari ini di lab Anda namun belum melakukan presensi masuk">
                    <div class="dash-stat-icon icon-bg-blue">
                        <i class="bi bi-person-exclamation"></i>
                    </div>
                    <div class="dash-stat-body min-w-0">
                        <div class="dash-stat-label text-truncate">Belum Presensi Hari Ini</div>
                        <div class="dash-stat-value">{{ $belum_presensi_hari_ini_kalab }}</div>
                        <div class="dash-stat-sub text-truncate">Jadwal aktif belum hadir</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div
                    class="dash-stat-card h-100 d-flex align-items-center gap-2 gap-sm-3 {{ $pending_kalab > 0 ? 'is-warning' : '' }}">
                    <div class="dash-stat-icon icon-bg-amber">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                    <div class="dash-stat-body min-w-0">
                        <div class="dash-stat-label text-truncate">Menunggu Approval</div>
                        <div class="dash-stat-value">{{ $pending_kalab }}</div>
                        <div class="dash-stat-sub text-truncate">Perlu ditinjau Kalab</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="dash-stat-card h-100 d-flex align-items-center gap-2 gap-sm-3">
                    <div class="dash-stat-icon icon-bg-teal">
                        <i class="bi bi-person-workspace"></i>
                    </div>
                    <div class="dash-stat-body min-w-0">
                        <div class="dash-stat-label text-truncate">Sedang di Lab</div>
                        <div class="dash-stat-value">{{ $sedang_di_lab_kalab }}</div>
                        <div class="dash-stat-sub text-truncate">Sedang beraktivitas</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="dash-stat-card h-100 d-flex align-items-center gap-2 gap-sm-3">
                    <div class="dash-stat-icon icon-bg-green">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                    <div class="dash-stat-body min-w-0">
                        <div class="dash-stat-label text-truncate">Peminjaman Selesai</div>
                        <div class="dash-stat-value">{{ $selesai_kalab }}</div>
                        <div class="dash-stat-sub text-truncate">Selesai digunakan</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="dash-stat-card h-100 d-flex align-items-center gap-2 gap-sm-3">
                    <div class="dash-stat-icon icon-bg-red">
                        <i class="bi bi-x-circle-fill"></i>
                    </div>
                    <div class="dash-stat-body min-w-0">
                        <div class="dash-stat-label text-truncate">Peminjaman Ditolak</div>
                        <div class="dash-stat-value">{{ $tolak_kalab }}</div>
                        <div class="dash-stat-sub text-truncate">Permohonan tidak lolos</div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ===== BARIS GRAFIK & VISUALISASI LAB ===== --}}
        <section class="row g-3 dash-section mb-4">
            {{-- Grafik 1: Tren Peminjaman Lab (6 Bulan Terakhir) --}}
            <div class="col-12 col-lg-8">
                <div class="card dash-panel mb-0 h-100">
                    <div
                        class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2 pt-3 pb-2 px-3 px-sm-4">
                        <div>
                            <h5 class="dash-section-heading d-flex align-items-center gap-2">
                                <span class="dash-heading-icon icon-bg-indigo">
                                    <i class="bi bi-graph-up-arrow"></i>
                                </span>
                                <span>Tren Peminjaman Lab Anda</span>
                            </h5>
                            <small class="text-muted d-block mt-1">Aktivitas peminjaman selama 6 bulan terakhir</small>
                        </div>
                        <span class="badge today-room-pill rounded-pill px-3 py-1">
                            Total: {{ $total_peminjaman_by_kalab }} Pengajuan
                        </span>
                    </div>
                    <div class="card-body px-3 px-sm-4 pt-2 pb-3 pb-sm-4">
                        @if ($total_peminjaman_by_kalab > 0)
                            <div id="chart-tren-peminjaman-kalab"></div>
                        @else
                            <div class="dash-chart-empty">
                                <p class="mb-0 small text-muted">Belum ada data peminjaman. Grafik tren muncul setelah ada
                                    pengajuan.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Grafik 2: Komposisi Status Peminjaman (Donut Chart) --}}
            <div class="col-12 col-lg-4">
                <div class="card dash-panel mb-0 h-100">
                    <div class="card-header pt-3 pb-2 px-3 px-sm-4">
                        <h5 class="dash-section-heading d-flex align-items-center gap-2">
                            <span class="dash-heading-icon icon-bg-blue">
                                <i class="bi bi-pie-chart-fill"></i>
                            </span>
                            <span>Status Peminjaman Lab</span>
                        </h5>
                        <small class="text-muted d-block mt-1">Distribusi status permohonan</small>
                    </div>
                    <div class="card-body px-3 px-sm-4 pt-2 pb-3 pb-sm-4 d-flex flex-column justify-content-center">
                        @if ($total_peminjaman_by_kalab > 0)
                            <div id="chart-status-peminjaman-kalab"></div>
                        @else
                            <div class="dash-chart-empty">
                                <p class="mb-0 small text-muted">Belum ada data peminjaman di lab Anda.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        {{-- ===== BARIS 2: DETAIL LAB ANDA + PENGAJUAN TERBARU ===== --}}
        <section class="row g-3">
            {{-- Informasi Detail Laboratorium yang Dikelola --}}
            <div class="col-12 col-lg-5">
                <div class="card dash-panel mb-0 h-100">
                    <div class="card-header pt-3 pb-2 px-3 px-sm-4 d-flex align-items-center dash-bottom-header">
                        <h5 class="dash-section-heading d-flex align-items-center gap-2">
                            <span class="dash-heading-icon icon-bg-teal">
                                <i class="bi bi-building"></i>
                            </span>
                            <span>Laboratorium yang Anda Kelola</span>
                        </h5>
                    </div>
                    <div class="dash-subbar d-flex align-items-center">
                        <small class="text-muted fw-semibold">{{ $my_lab_managers->count() }} Laboratorium
                            dikelola</small>
                    </div>
                    <div class="card-body p-0">
                        <div class="d-none d-md-block">
                            <div class="table-responsive">
                                <table class="table dash-table table-hover align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>Nama Lab</th>
                                            <th>Lokasi</th>
                                            <th>Teknisi / PLP</th>
                                            <th>Status Saat Ini</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($my_lab_managers as $lm)
                                            @php
                                                $mhs_di_lab_ini = \App\Models\PresensiLab::whereHas(
                                                    'peminjamanLab',
                                                    function ($q) use ($lm) {
                                                        $q->where('lab_id', $lm->lab_id);
                                                    },
                                                )
                                                    ->where('status_presensi', 'didalam')
                                                    ->count();
                                            @endphp
                                            <tr>
                                                <td>
                                                    <span class="fw-semibold">{{ $lm->lab->nama_lab ?? '-' }}</span><br>
                                                    <small class="text-muted">{{ $lm->lab->kode_lab ?? '-' }}</small>
                                                </td>
                                                <td><small class="text-muted">{{ $lm->lab->lokasi ?? '-' }}</small></td>
                                                <td>
                                                    <small class="fw-medium">{{ $lm->plp->full_name ?? '-' }}</small>
                                                    @if (!empty($lm->plp->nip))
                                                        <br><small class="text-muted" style="font-size: 0.72rem;">NIP.
                                                            {{ $lm->plp->nip }}</small>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($mhs_di_lab_ini > 0)
                                                        <span class="badge bg-info text-dark">
                                                            <i class="bi bi-person-fill me-1"></i>Digunakan
                                                            ({{ $mhs_di_lab_ini }})
                                                        </span>
                                                    @else
                                                        <span class="badge bg-success">
                                                            <i class="bi bi-check2 me-1"></i>Tersedia / Kosong
                                                        </span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center text-muted py-4">
                                                    Akun Anda belum terdaftar sebagai Kepala Lab pada data laboratorium.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="d-md-none dash-mobile-list">
                            @forelse ($my_lab_managers as $lm)
                                @php
                                    $mhs_di_lab_ini = \App\Models\PresensiLab::whereHas('peminjamanLab', function (
                                        $q,
                                    ) use ($lm) {
                                        $q->where('lab_id', $lm->lab_id);
                                    })
                                        ->where('status_presensi', 'didalam')
                                        ->count();
                                @endphp
                                <div class="dash-mobile-item">
                                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                        <div class="min-w-0">
                                            <div class="d-flex flex-wrap align-items-center gap-1">
                                                <span class="dash-mobile-title">{{ $lm->lab->nama_lab ?? '-' }}</span>
                                                @if (!empty($lm->lab->kode_lab))
                                                    <span class="badge today-meta-chip">{{ $lm->lab->kode_lab }}</span>
                                                @endif
                                            </div>
                                            <div class="dash-mobile-meta mt-1">
                                                <i class="bi bi-geo-alt me-1"></i>{{ $lm->lab->lokasi ?? '-' }}
                                            </div>
                                        </div>
                                        <div class="flex-shrink-0">
                                            @if ($mhs_di_lab_ini > 0)
                                                <span class="badge bg-info text-dark">
                                                    <i class="bi bi-person-fill me-1"></i>Digunakan
                                                    ({{ $mhs_di_lab_ini }})
                                                </span>
                                            @else
                                                <span class="badge bg-success">
                                                    <i class="bi bi-check2 me-1"></i>Kosong
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="dash-mobile-meta mt-1">
                                        <strong>PLP:</strong> {{ $lm->plp->full_name ?? '-' }}
                                        @if (!empty($lm->plp->nip))
                                            &middot; NIP. {{ $lm->plp->nip }}
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="text-center text-muted small py-4 px-3">
                                    Akun Anda belum terdaftar sebagai Kepala Lab pada data laboratorium.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            {{-- Pengajuan Terbaru di Lab Kalab --}}
            <div class="col-12 col-lg-7">
                <div class="card dash-panel mb-0 h-100">
                    <div
                        class="card-header d-flex flex-wrap justify-content-between align-items-center pt-3 pb-2 px-3 px-sm-4 gap-2 dash-bottom-header">
                        <h5 class="dash-section-heading d-flex align-items-center gap-2">
                            <span class="dash-heading-icon icon-bg-indigo">
                                <i class="bi bi-clock-history"></i>
                            </span>
                            <span>Pengajuan Terbaru di Lab Anda</span>
                        </h5>
                    </div>
                    <div class="dash-subbar d-flex justify-content-between align-items-center gap-2">
                        <small class="text-muted fw-semibold">Daftar permohonan terkini untuk lab Anda</small>
                        <a href="{{ route('approval.index') }}"
                            class="btn btn-sm btn-primary rounded-pill px-3 py-1 text-nowrap" style="font-size: 0.78rem;">
                            Kelola Semua <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                    <div class="card-body p-0">
                        <div class="d-none d-md-block">
                            <div class="table-responsive">
                                <table class="table dash-table table-hover align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>Mahasiswa</th>
                                            <th>Laboratorium</th>
                                            <th>Waktu Penggunaan</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($pengajuan_terbaru_kalab as $item)
                                            <tr>
                                                <td>
                                                    <span class="fw-semibold text-truncate d-inline-block"
                                                        style="max-width: 140px;">
                                                        {{ $item->mahasiswa->full_name ?? ($item->mahasiswa->nama_asli ?? '-') }}
                                                    </span><br>
                                                    <small class="text-muted">{{ $item->mahasiswa->nrp ?? '-' }}</small>
                                                </td>
                                                <td><small class="fw-medium">{{ $item->lab->nama_lab ?? '-' }}</small>
                                                </td>
                                                <td>
                                                    <small>{{ $item->waktu_mulai ? $item->waktu_mulai->format('d/m/Y') : '-' }}</small><br>
                                                    <small class="text-muted">
                                                        {{ $item->waktu_mulai ? $item->waktu_mulai->format('H:i') : '' }}
                                                        -
                                                        {{ $item->waktu_selesai ? $item->waktu_selesai->format('H:i') : '' }}
                                                        WIB
                                                    </small>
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
                                                <td colspan="4" class="text-center text-muted py-4">
                                                    Belum ada pengajuan peminjaman untuk lab Anda.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="d-md-none dash-mobile-list">
                            @forelse ($pengajuan_terbaru_kalab as $item)
                                <div class="dash-mobile-item">
                                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                        <div class="min-w-0">
                                            <div class="dash-mobile-title">
                                                {{ $item->mahasiswa->full_name ?? ($item->mahasiswa->nama_asli ?? '-') }}
                                            </div>
                                            <div class="dash-mobile-meta">{{ $item->mahasiswa->nrp ?? '-' }}</div>
                                        </div>
                                        <div class="flex-shrink-0">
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
                                        </div>
                                    </div>
                                    <div class="d-flex flex-wrap justify-content-between gap-1 dash-mobile-meta">
                                        <span><i class="bi bi-building me-1"></i>{{ $item->lab->nama_lab ?? '-' }}</span>
                                        <span>
                                            <i
                                                class="bi bi-calendar-event me-1"></i>{{ $item->waktu_mulai ? $item->waktu_mulai->format('d/m/Y') : '-' }}
                                            @if ($item->waktu_mulai && $item->waktu_selesai)
                                                &middot; {{ $item->waktu_mulai->format('H:i') }} -
                                                {{ $item->waktu_selesai->format('H:i') }} WIB
                                            @endif
                                        </span>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center text-muted small py-4 px-3">
                                    Belum ada pengajuan peminjaman untuk lab Anda.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif
@endsection

@section('scripts')
    @include('pages.dashboards.partials.compact-hero-clock-script')
    <script>
        @if ($is_kalab_dosen)
            const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
            const primaryColor = getComputedStyle(document.documentElement).getPropertyValue('--bs-primary').trim() ||
                '#435ebe';
            const foreColor = isDark ? '#94a3b8' : '#64748b';

            // 1. Grafik Tren Peminjaman Lab (Area Chart)
            const trenLabels = @json($tren_kalab_labels ?? []);
            const trenData = @json($tren_kalab_data ?? []);
            const trenEl = document.querySelector('#chart-tren-peminjaman-kalab');

            if (trenEl && {{ (int) $total_peminjaman_by_kalab }} > 0) {
                const chartTren = new ApexCharts(trenEl, {
                    series: [{
                        name: 'Pengajuan Peminjaman',
                        data: trenData
                    }],
                    chart: {
                        type: 'area',
                        height: 270,
                        foreColor: foreColor,
                        toolbar: {
                            show: false
                        },
                        fontFamily: 'inherit'
                    },
                    colors: [primaryColor],
                    stroke: {
                        curve: 'smooth',
                        width: 3
                    },
                    fill: {
                        type: 'gradient',
                        gradient: {
                            shadeIntensity: 1,
                            opacityFrom: 0.42,
                            opacityTo: 0.04,
                            stops: [20, 100]
                        }
                    },
                    dataLabels: {
                        enabled: false
                    },
                    xaxis: {
                        categories: trenLabels,
                        labels: {
                            style: {
                                fontSize: '11px'
                            }
                        },
                        axisBorder: {
                            show: false
                        },
                        axisTicks: {
                            show: false
                        }
                    },
                    yaxis: {
                        min: 0,
                        forceNiceScale: true,
                        labels: {
                            formatter: val => Math.round(val),
                            style: {
                                fontSize: '11px'
                            }
                        }
                    },
                    tooltip: {
                        theme: isDark ? 'dark' : 'light',
                        y: {
                            formatter: val => val + ' Pengajuan'
                        }
                    },
                    grid: {
                        borderColor: isDark ? 'rgba(255, 255, 255, 0.07)' : '#e2e8f0',
                        strokeDashArray: 4
                    },
                    responsive: [{
                        breakpoint: 576,
                        options: {
                            chart: {
                                height: 225
                            },
                            xaxis: {
                                labels: {
                                    style: {
                                        fontSize: '10px'
                                    }
                                }
                            }
                        }
                    }]
                });
                chartTren.render();
            }

            // 2. Grafik Komposisi Status (Donut Chart)
            const statusLabels = @json($status_kalab_chart['labels'] ?? []);
            const statusSeries = @json($status_kalab_chart['series'] ?? []);
            const statusEl = document.querySelector('#chart-status-peminjaman-kalab');

            if (statusEl && {{ (int) $total_peminjaman_by_kalab }} > 0) {
                const chartStatus = new ApexCharts(statusEl, {
                    series: statusSeries,
                    labels: statusLabels,
                    chart: {
                        type: 'donut',
                        height: 250,
                        foreColor: foreColor,
                        toolbar: {
                            show: false
                        },
                        fontFamily: 'inherit'
                    },
                    colors: ['#10b981', '#f59e0b', '#ef4444', '#64748b'],
                    stroke: {
                        show: false
                    },
                    plotOptions: {
                        pie: {
                            donut: {
                                size: '68%',
                                labels: {
                                    show: true,
                                    name: {
                                        show: true,
                                        fontSize: '12px',
                                        fontWeight: 600
                                    },
                                    value: {
                                        show: true,
                                        fontSize: '18px',
                                        fontWeight: 700,
                                        color: isDark ? '#f8fafc' : '#0f172a',
                                        formatter: val => val
                                    },
                                    total: {
                                        show: true,
                                        showAlways: false,
                                        label: 'Total',
                                        fontSize: '12px',
                                        fontWeight: 600,
                                        color: foreColor,
                                        formatter: w => w.globals.seriesTotals.reduce((a, b) => a + b, 0)
                                    }
                                }
                            }
                        }
                    },
                    dataLabels: {
                        enabled: false
                    },
                    legend: {
                        position: 'bottom',
                        fontSize: '11px',
                        labels: {
                            colors: foreColor
                        },
                        markers: {
                            radius: 12
                        }
                    },
                    tooltip: {
                        theme: isDark ? 'dark' : 'light',
                        y: {
                            formatter: val => val + ' Pengajuan'
                        }
                    },
                    responsive: [{
                        breakpoint: 576,
                        options: {
                            chart: {
                                height: 230
                            }
                        }
                    }]
                });
                chartStatus.render();
            }
        @endif
    </script>
@endsection
