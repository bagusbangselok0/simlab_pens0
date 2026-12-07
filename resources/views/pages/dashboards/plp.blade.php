@extends('layouts.app')

@section('styles')
    @include('pages.dashboards.partials.compact-hero-styles')
    <style>
        /* Refined PLP Panels & Surfaces */
        .plp-panel {
            background: var(--bs-card-bg, #ffffff);
            border: 1px solid rgba(15, 23, 42, 0.08);
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }

        .plp-panel .card-header {
            background: transparent;
            border-bottom: 0;
        }

        .plp-panel-danger {
            border-color: rgba(220, 38, 38, 0.35);
        }

        [data-bs-theme="dark"] .plp-panel {
            background-color: #1b1e2c;
            border-color: rgba(255, 255, 255, 0.08);
            box-shadow: none;
        }

        [data-bs-theme="dark"] .plp-panel-danger {
            border-color: rgba(248, 113, 113, 0.38);
        }

        /* Compact Signature Alert Strip */
        .plp-signature-alert {
            background-color: #fffbeb;
            border: 1px solid rgba(245, 158, 11, 0.42);
            border-radius: 14px;
            padding: 0.78rem 1.15rem;
        }

        .plp-sig-title {
            color: #b45309;
            font-weight: 700;
        }

        .plp-sig-desc {
            color: #78716c;
        }

        [data-bs-theme="dark"] .plp-signature-alert {
            background-color: rgba(245, 158, 11, 0.07);
            border-color: rgba(245, 158, 11, 0.34);
        }

        [data-bs-theme="dark"] .plp-sig-title {
            color: #fbbf24;
        }

        [data-bs-theme="dark"] .plp-sig-desc {
            color: #cbd5e1;
        }

        /* Centered Icon Boxes & Color Tokens */
        .plp-icon-box,
        .plp-stat-icon,
        .plp-heading-icon,
        .plp-dropdown-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            line-height: 1;
        }

        .plp-icon-box {
            width: 42px;
            height: 42px;
            border-radius: 11px;
            font-size: 1.15rem;
        }

        .plp-stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            font-size: 1.15rem;
        }

        .plp-heading-icon {
            width: 24px;
            height: 24px;
            border-radius: 7px;
            font-size: 0.8rem;
        }

        .plp-dropdown-icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            font-size: 0.95rem;
        }

        .plp-icon-box .bi,
        .plp-stat-icon .bi,
        .plp-heading-icon .bi,
        .plp-dropdown-icon .bi,
        .plp-tabs .nav-link .bi,
        .today-empty-box .bi {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            line-height: 1;
        }

        .plp-icon-box .bi::before,
        .plp-stat-icon .bi::before,
        .plp-heading-icon .bi::before,
        .plp-dropdown-icon .bi::before,
        .plp-tabs .nav-link .bi::before,
        .today-empty-box .bi::before {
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

        /* Quick Action Tiles */
        .plp-action-tile {
            background-color: #f8fafc;
            border: 1px solid rgba(15, 23, 42, 0.08);
            border-radius: 12px;
            padding: 0.8rem 0.9rem;
            color: inherit;
            text-decoration: none;
            gap: 0.78rem;
            transition: transform 0.2s ease, border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
        }

        .plp-action-tile:hover {
            transform: translateY(-2px);
            border-color: rgba(var(--bs-primary-rgb), 0.38);
            background-color: #ffffff;
            box-shadow: 0 6px 16px rgba(15, 23, 42, 0.06);
            color: inherit;
        }

        [data-bs-theme="dark"] .plp-action-tile {
            background-color: rgba(255, 255, 255, 0.025);
            border-color: rgba(255, 255, 255, 0.07);
        }

        [data-bs-theme="dark"] .plp-action-tile:hover {
            background-color: rgba(255, 255, 255, 0.055);
            border-color: rgba(129, 140, 248, 0.38);
            box-shadow: none;
        }

        .plp-action-title {
            font-size: 0.86rem;
            font-weight: 700;
            color: var(--bs-body-color);
            line-height: 1.25;
        }

        .plp-action-sub {
            font-size: 0.74rem;
            color: var(--bs-secondary-color, #64748b);
            line-height: 1.3;
        }

        [data-bs-theme="dark"] .plp-action-title {
            color: #f1f5f9;
        }

        [data-bs-theme="dark"] .plp-action-sub {
            color: #94a3b8;
        }

        /* Section Headings */
        .plp-section-heading {
            font-size: 0.92rem;
            font-weight: 700;
            color: var(--bs-body-color);
            margin-bottom: 0;
        }

        [data-bs-theme="dark"] .plp-section-heading {
            color: #e2e8f0;
        }

        /* Compact Stat Cards */
        .plp-stat-card {
            background: var(--bs-card-bg, #ffffff);
            border: 1px solid rgba(15, 23, 42, 0.08);
            border-radius: 14px;
            padding: 0.95rem 1.05rem;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
            transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .plp-stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
        }

        [data-bs-theme="dark"] .plp-stat-card {
            background-color: #1b1e2c;
            border-color: rgba(255, 255, 255, 0.08);
            box-shadow: none;
        }

        [data-bs-theme="dark"] .plp-stat-card:hover {
            border-color: rgba(255, 255, 255, 0.16);
            box-shadow: none;
        }

        .plp-stat-card.is-danger {
            border-color: rgba(220, 38, 38, 0.42);
            background-color: #fff8f8;
        }

        .plp-stat-card.is-danger .plp-stat-value {
            color: #dc2626 !important;
        }

        [data-bs-theme="dark"] .plp-stat-card.is-danger {
            border-color: rgba(248, 113, 113, 0.42);
            background-color: rgba(239, 68, 68, 0.06);
        }

        [data-bs-theme="dark"] .plp-stat-card.is-danger .plp-stat-value {
            color: #f87171 !important;
        }

        .plp-stat-card.is-warning {
            border-color: rgba(217, 119, 6, 0.45);
            background-color: #fffdf5;
        }

        .plp-stat-card.is-warning .plp-stat-value {
            color: #d97706 !important;
        }

        [data-bs-theme="dark"] .plp-stat-card.is-warning {
            border-color: rgba(251, 191, 36, 0.42);
            background-color: rgba(245, 158, 11, 0.06);
        }

        [data-bs-theme="dark"] .plp-stat-card.is-warning .plp-stat-value {
            color: #fbbf24 !important;
        }

        .plp-stat-label {
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--bs-secondary-color, #64748b);
            line-height: 1.25;
        }

        .plp-stat-body {
            min-width: 0;
            flex: 1 1 auto;
        }

        .plp-stat-value {
            font-size: 1.4rem;
            font-weight: 800;
            line-height: 1.15;
            color: var(--bs-body-color);
        }

        .plp-stat-sub {
            font-size: 0.71rem;
            color: var(--bs-secondary-color, #64748b);
            line-height: 1.25;
        }

        [data-bs-theme="dark"] .plp-stat-label,
        [data-bs-theme="dark"] .plp-stat-sub {
            color: #94a3b8;
        }

        [data-bs-theme="dark"] .plp-stat-value {
            color: #f8fafc;
        }

        /* Praktikum Hari Ini Widgets */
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
        .plp-chart-empty {
            min-height: 150px;
            border-top: 1px solid rgba(15, 23, 42, 0.08);
            border-bottom: 1px solid rgba(15, 23, 42, 0.08);
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 1.5rem 1rem;
        }

        [data-bs-theme="dark"] .plp-chart-empty {
            border-top-color: rgba(255, 255, 255, 0.08);
            border-bottom-color: rgba(255, 255, 255, 0.08);
        }

        /* Bottom Panels Sub-bar, Tabs & Tables */
        html .nav-pills.plp-tabs {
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

        html[data-bs-theme="dark"] .nav-pills.plp-tabs {
            background-color: rgba(255, 255, 255, 0.05);
            border-color: rgba(255, 255, 255, 0.08);
        }

        html .nav-pills.plp-tabs .nav-item {
            margin-left: 0 !important;
        }

        html .nav-pills.plp-tabs .nav-link,
        html[data-bs-theme="dark"] .nav-pills.plp-tabs .nav-link {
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

        html .nav-pills.plp-tabs .nav-link i,
        html[data-bs-theme="dark"] .nav-pills.plp-tabs .nav-link i {
            margin-right: 0 !important;
            font-size: 0.82rem;
            width: auto;
            height: auto;
            line-height: 1;
        }

        html .nav-pills.plp-tabs .nav-link:hover {
            color: var(--bs-primary, #435ebe);
            background-color: rgba(var(--bs-primary-rgb), 0.08);
        }

        html .nav-pills.plp-tabs .nav-link.active,
        html[data-bs-theme="dark"] .nav-pills.plp-tabs .nav-link.active {
            color: #ffffff !important;
            background-color: var(--bs-primary, #435ebe) !important;
            border-color: var(--bs-primary, #435ebe) !important;
            box-shadow: 0 2px 6px rgba(var(--bs-primary-rgb), 0.28) !important;
        }

        html[data-bs-theme="dark"] .nav-pills.plp-tabs .nav-link {
            color: #94a3b8;
        }

        html[data-bs-theme="dark"] .nav-pills.plp-tabs .nav-link:hover {
            color: #e2e8f0;
            background-color: rgba(255, 255, 255, 0.06);
        }

        .plp-subbar {
            min-height: 44px;
            padding: 0.5rem 1.25rem;
            border-top: 1px solid rgba(15, 23, 42, 0.06);
            border-bottom: 1px solid rgba(15, 23, 42, 0.06);
            background-color: rgba(15, 23, 42, 0.02);
        }

        [data-bs-theme="dark"] .plp-subbar {
            border-top-color: rgba(255, 255, 255, 0.06);
            border-bottom-color: rgba(255, 255, 255, 0.06);
            background-color: rgba(255, 255, 255, 0.015);
        }

        .plp-table {
            font-size: 0.85rem;
        }

        .plp-table thead th {
            background: transparent !important;
            color: var(--bs-secondary-color, #64748b) !important;
            font-size: 0.78rem;
            font-weight: 600;
            padding: 0.7rem 1.15rem;
            border-bottom: 1px solid rgba(15, 23, 42, 0.07) !important;
            white-space: nowrap;
        }

        .plp-table tbody td {
            padding: 0.78rem 1.15rem;
            border-color: rgba(15, 23, 42, 0.06);
        }

        [data-bs-theme="dark"] .plp-table {
            color: #e2e8f0;
            border-color: rgba(255, 255, 255, 0.06);
        }

        [data-bs-theme="dark"] .plp-table thead th {
            color: #94a3b8 !important;
            border-bottom-color: rgba(255, 255, 255, 0.08) !important;
        }

        [data-bs-theme="dark"] .plp-table tbody td {
            border-color: rgba(255, 255, 255, 0.06);
        }

        /* Mobile Card Lists for Data Tables (< 768px) */
        .plp-mobile-item {
            padding: 0.85rem 1rem;
            border-bottom: 1px solid rgba(15, 23, 42, 0.07);
        }

        .plp-mobile-item:last-child {
            border-bottom: 0;
        }

        [data-bs-theme="dark"] .plp-mobile-item {
            border-bottom-color: rgba(255, 255, 255, 0.07);
        }

        .plp-mobile-num {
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

        [data-bs-theme="dark"] .plp-mobile-num {
            background-color: rgba(99, 102, 241, 0.22);
            color: #c7d2fe;
        }

        .plp-mobile-title {
            font-size: 0.86rem;
            font-weight: 700;
            color: var(--bs-body-color);
            line-height: 1.3;
        }

        [data-bs-theme="dark"] .plp-mobile-title {
            color: #f1f5f9;
        }

        .plp-mobile-meta {
            font-size: 0.76rem;
            color: var(--bs-secondary-color, #64748b);
            line-height: 1.35;
        }

        [data-bs-theme="dark"] .plp-mobile-meta {
            color: #94a3b8;
        }

        @media (min-width: 992px) {
            .plp-bottom-header {
                min-height: 54px;
            }
        }

        @media (max-width: 575.98px) {
            .plp-section {
                margin-bottom: 1rem !important;
            }

            .plp-panel {
                border-radius: 14px;
            }

            .plp-signature-alert {
                padding: 0.82rem 0.95rem;
                border-radius: 13px;
            }

            .plp-signature-alert .btn {
                width: 100%;
                padding: 0.52rem 0.9rem;
            }

            .plp-panel-cta {
                width: 100%;
                justify-content: center;
                padding-top: 0.45rem;
                padding-bottom: 0.45rem;
            }

            .plp-section-heading {
                font-size: 0.86rem;
            }

            .plp-icon-box {
                width: 36px;
                height: 36px;
                font-size: 1rem;
                border-radius: 10px;
            }

            .plp-action-tile {
                flex-direction: column;
                align-items: flex-start !important;
                gap: 0.55rem;
                padding: 0.82rem 0.85rem;
            }

            .plp-action-text {
                width: 100%;
            }

            .plp-action-title {
                font-size: 0.81rem;
                white-space: normal !important;
                overflow: visible !important;
                text-overflow: clip !important;
            }

            .plp-action-sub {
                font-size: 0.71rem;
                margin-top: 0.12rem;
                white-space: normal !important;
                overflow: visible !important;
                text-overflow: clip !important;
            }

            .plp-stat-card {
                display: grid !important;
                grid-template-columns: auto minmax(0, 1fr);
                column-gap: 0.65rem;
                row-gap: 0.14rem;
                align-items: center;
                padding: 0.85rem 0.88rem;
                border-radius: 13px;
            }

            .plp-stat-body {
                display: contents;
            }

            .plp-stat-icon {
                grid-column: 1;
                grid-row: 1;
                width: 36px;
                height: 36px;
                font-size: 1rem;
                border-radius: 10px;
            }

            .plp-stat-value {
                grid-column: 2;
                grid-row: 1;
                font-size: 1.38rem;
                line-height: 1.1;
            }

            .plp-stat-label {
                grid-column: 1 / -1;
                grid-row: 2;
                margin-top: 0.35rem;
                font-size: 0.77rem;
                white-space: normal !important;
                overflow: visible !important;
                text-overflow: clip !important;
            }

            .plp-stat-sub {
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

            .plp-chart-empty {
                min-height: 112px;
                padding: 1.1rem 0.85rem;
            }

            html .nav-pills.plp-tabs,
            html[data-bs-theme="dark"] .nav-pills.plp-tabs {
                width: 100%;
                display: flex;
                flex-wrap: nowrap;
                gap: 3px;
                padding: 3px;
                border-radius: 999px;
            }

            html .nav-pills.plp-tabs .nav-item {
                flex: 1 1 0;
                min-width: 0;
                margin-left: 0 !important;
            }

            html .nav-pills.plp-tabs .nav-link,
            html[data-bs-theme="dark"] .nav-pills.plp-tabs .nav-link {
                width: 100%;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: 0.32rem 0.55rem;
                font-size: 0.74rem;
                min-height: 30px;
                border-radius: 999px !important;
            }

            .plp-subbar {
                flex-wrap: wrap;
                row-gap: 0.45rem;
                padding: 0.6rem 0.95rem;
            }

            .plp-table thead th,
            .plp-table tbody td {
                padding: 0.65rem 0.9rem;
            }
        }
    </style>
@endsection

@section('content')
    @php
        $nowHero = \Carbon\Carbon::now('Asia/Jakarta')->locale('id');
        $hasPeminjamanChartData = $peminjaman_per_lab->sum('peminjaman_labs_count') > 0;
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
                                <span class="plp-dropdown-icon icon-bg-amber">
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
                                <span class="plp-dropdown-icon icon-bg-purple">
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
                            <span class="plp-dropdown-icon icon-bg-blue">
                                <i class="bi bi-journal-text"></i>
                            </span>
                            <span class="fw-semibold">Logbook Praktikum</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    @if ($show_signature_alert)
        <div class="plp-signature-alert plp-section mb-4 d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-2 gap-md-3">
            <div class="d-flex align-items-start align-items-sm-center gap-2 small">
                <i class="bi bi-exclamation-triangle-fill text-warning flex-shrink-0 mt-1 mt-sm-0"></i>
                <div>
                    <strong class="plp-sig-title">TTD digital belum diunggah.</strong>
                    <span class="plp-sig-desc ms-sm-1">Unggah agar persetujuan peminjaman dapat berjalan.</span>
                </div>
            </div>
            <a href="{{ route('profile.index') }}" class="btn btn-warning btn-sm fw-semibold rounded-3 text-nowrap px-3">
                <i class="bi bi-pen-fill me-1"></i>Upload TTD Digital
            </a>
        </div>
    @endif

    {{-- ===== QUICK ACTIONS ===== --}}
    <section class="row plp-section mb-4">
        <div class="col-12">
            <div class="card plp-panel mb-0">
                <div class="card-header pt-3 pb-2 px-3 px-sm-4">
                    <h5 class="plp-section-heading d-flex align-items-center gap-2">
                        <span class="plp-heading-icon icon-bg-amber">
                            <i class="bi bi-lightning-charge-fill"></i>
                        </span>
                        <span>Aksi Cepat PLP</span>
                    </h5>
                </div>
                <div class="card-body px-3 px-sm-4 pt-2 pb-3 pb-sm-4">
                    <div class="row row-cols-2 row-cols-lg-4 g-2 g-sm-3">
                        {{-- 1. Persetujuan Ruang Lab --}}
                        <div class="col">
                            <a href="{{ route('approval.index') }}" class="plp-action-tile d-flex align-items-center h-100">
                                <div class="plp-icon-box icon-bg-amber">
                                    <i class="bi bi-door-open-fill"></i>
                                </div>
                                <div class="plp-action-text min-w-0 flex-grow-1">
                                    <div class="plp-action-title text-truncate">Approval Lab</div>
                                    <div class="plp-action-sub text-truncate">
                                        @if ($pending_plp > 0)
                                            <span class="badge bg-warning text-dark px-2 py-0 rounded-pill">{{ $pending_plp }} Menunggu</span>
                                        @else
                                            Persetujuan Ruang
                                        @endif
                                    </div>
                                </div>
                            </a>
                        </div>

                        {{-- 2. Persetujuan Alat Lab --}}
                        <div class="col">
                            <a href="{{ route('peminjaman-alat.approval') }}" class="plp-action-tile d-flex align-items-center h-100">
                                <div class="plp-icon-box icon-bg-purple">
                                    <i class="bi bi-tools"></i>
                                </div>
                                <div class="plp-action-text min-w-0 flex-grow-1">
                                    <div class="plp-action-title text-truncate">Approval Alat</div>
                                    <div class="plp-action-sub text-truncate">
                                        @if ($pending_alat_plp > 0)
                                            <span class="badge bg-danger text-white px-2 py-0 rounded-pill">{{ $pending_alat_plp }} Menunggu</span>
                                        @else
                                            Persetujuan Alat
                                        @endif
                                    </div>
                                </div>
                            </a>
                        </div>

                        {{-- 3. Logbook Praktikum --}}
                        <div class="col">
                            <a href="{{ route('logbook.index') }}" class="plp-action-tile d-flex align-items-center h-100">
                                <div class="plp-icon-box icon-bg-blue">
                                    <i class="bi bi-journal-text"></i>
                                </div>
                                <div class="plp-action-text min-w-0 flex-grow-1">
                                    <div class="plp-action-title text-truncate">Logbook Praktikum</div>
                                    <div class="plp-action-sub text-truncate">{{ $logbook_total_plp }} Buku Logbook</div>
                                </div>
                            </a>
                        </div>

                        {{-- 4. Jadwal Lab --}}
                        <div class="col">
                            <a href="{{ route('jadwal-lab.index') }}" class="plp-action-tile d-flex align-items-center h-100">
                                <div class="plp-icon-box icon-bg-teal">
                                    <i class="bi bi-calendar-week"></i>
                                </div>
                                <div class="plp-action-text min-w-0 flex-grow-1">
                                    <div class="plp-action-title text-truncate">Jadwal Lab</div>
                                    <div class="plp-action-sub text-truncate">Kelola Jadwal Ruang</div>
                                </div>
                            </a>
                        </div>

                        {{-- 5. Daftar Inventaris (DIR) --}}
                        <div class="col">
                            <a href="{{ route('inventaris-ruangan.index') }}" class="plp-action-tile d-flex align-items-center h-100">
                                <div class="plp-icon-box icon-bg-indigo">
                                    <i class="bi bi-box-seam-fill"></i>
                                </div>
                                <div class="plp-action-text min-w-0 flex-grow-1">
                                    <div class="plp-action-title text-truncate">Daftar Inventaris</div>
                                    <div class="plp-action-sub text-truncate d-none d-sm-block">DIR Ruang Lab</div>
                                    <div class="plp-action-sub text-truncate d-sm-none d-block">DIR Ruangan</div>
                                </div>
                            </a>
                        </div>

                        {{-- 6. Master Inventaris --}}
                        <div class="col">
                            <a href="{{ route('inventaris.index') }}" class="plp-action-tile d-flex align-items-center h-100">
                                <div class="plp-icon-box icon-bg-purple">
                                    <i class="bi bi-boxes"></i>
                                </div>
                                <div class="plp-action-text min-w-0 flex-grow-1">
                                    <div class="plp-action-title text-truncate">Master Inventaris</div>
                                    <div class="plp-action-sub text-truncate">Master Aset Barang</div>
                                </div>
                            </a>
                        </div>

                        {{-- 7. Monitoring Presensi --}}
                        <div class="col">
                            <a href="{{ route('presensi.monitoring') }}" class="plp-action-tile d-flex align-items-center h-100">
                                <div class="plp-icon-box icon-bg-green">
                                    <i class="bi bi-display-fill"></i>
                                </div>
                                <div class="plp-action-text min-w-0 flex-grow-1">
                                    <div class="plp-action-title text-truncate">Monitoring</div>
                                    <div class="plp-action-sub text-truncate">Presensi Lab</div>
                                </div>
                            </a>
                        </div>

                        {{-- 8. Profil & TTD Digital --}}
                        <div class="col">
                            <a href="{{ route('profile.index') }}" class="plp-action-tile d-flex align-items-center h-100">
                                <div class="plp-icon-box icon-bg-amber">
                                    <i class="bi bi-pen-fill"></i>
                                </div>
                                <div class="plp-action-text min-w-0 flex-grow-1">
                                    <div class="plp-action-title text-truncate">Profil &amp; TTD</div>
                                    <div class="plp-action-sub text-truncate">Tanda Tangan Digital</div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== PRAKTIKUM HARI INI (LOGBOOK PLP) ===== --}}
    <section class="row plp-section mb-4">
        <div class="col-12">
            <div class="card plp-panel mb-0">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-start align-items-sm-center gap-2 pt-3 pb-2 px-3 px-sm-4">
                    <div>
                        <h5 class="plp-section-heading d-flex align-items-center flex-wrap gap-2">
                            <span class="plp-heading-icon icon-bg-indigo">
                                <i class="bi bi-journal-bookmark-fill"></i>
                            </span>
                            <span>Praktikum Hari Ini</span>
                            <span class="badge rounded-pill today-day-badge {{ $today_hari_name ? 'bg-primary' : 'bg-secondary' }}">
                                {{ $today_hari_name ?? 'Akhir Pekan' }}
                            </span>
                        </h5>
                        <p class="mb-0 mt-1 small text-muted">Daftar buku logbook praktikum terjadwal hari ini pada laboratorium kelolaan Anda.</p>
                    </div>
                    <a href="{{ route('logbook.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 text-nowrap plp-panel-cta d-inline-flex align-items-center justify-content-center">
                        <i class="bi bi-journal-text me-1"></i>Kelola Logbook
                    </a>
                </div>
                <div class="card-body px-3 px-sm-4 pt-2 pb-3 pb-sm-4">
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
                                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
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
                            <span class="plp-icon-box icon-bg-indigo mx-auto mb-2" style="width: 36px; height: 36px; font-size: 1rem;">
                                <i class="bi bi-journal-check"></i>
                            </span>
                            <div class="fw-semibold mb-1">
                                @if (!$today_hari_name)
                                    Tidak ada jadwal praktikum di hari libur.
                                @else
                                    Tidak ada buku logbook praktikum terjadwal hari {{ $today_hari_name }}.
                                @endif
                            </div>
                            <small class="today-subtext d-block">Gunakan halaman Logbook Praktikum untuk menyinkronkan jadwal aktif atau membuat buku baru.</small>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- ===== RINGKASAN LOGBOOK PRAKTIKUM PLP ===== --}}
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <h6 class="plp-section-heading d-flex align-items-center gap-2">
            <span class="plp-heading-icon icon-bg-indigo">
                <i class="bi bi-journal-text"></i>
            </span>
            <span>Ringkasan Logbook Praktikum Anda</span>
        </h6>
        <a href="{{ route('logbook.index') }}" class="small fw-semibold text-decoration-none text-nowrap">
            Buka Logbook <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>

    <section class="row g-2 g-sm-3 plp-section mb-4">
        <div class="col-6 col-lg-3">
            <div class="plp-stat-card h-100 d-flex align-items-center gap-2 gap-sm-3">
                <div class="plp-stat-icon icon-bg-gray">
                    <i class="bi bi-file-earmark-text"></i>
                </div>
                <div class="plp-stat-body min-w-0">
                    <div class="plp-stat-label text-truncate">Draft Logbook</div>
                    <div class="plp-stat-value">{{ $logbook_draft_plp }}</div>
                    <div class="plp-stat-sub text-truncate">Belum diajukan</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="plp-stat-card h-100 d-flex align-items-center gap-2 gap-sm-3 {{ $logbook_rejected_plp > 0 ? 'is-danger' : '' }}">
                <div class="plp-stat-icon icon-bg-red">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                </div>
                <div class="plp-stat-body min-w-0">
                    <div class="plp-stat-label text-truncate">Perlu Revisi</div>
                    <div class="plp-stat-value">{{ $logbook_rejected_plp }}</div>
                    <div class="plp-stat-sub text-truncate">Ditolak dosen</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="plp-stat-card h-100 d-flex align-items-center gap-2 gap-sm-3">
                <div class="plp-stat-icon icon-bg-amber">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <div class="plp-stat-body min-w-0">
                    <div class="plp-stat-label text-truncate">Menunggu TTD</div>
                    <div class="plp-stat-value">{{ $logbook_pending_plp }}</div>
                    <div class="plp-stat-sub text-truncate">Diajukan ke dosen</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="plp-stat-card h-100 d-flex align-items-center gap-2 gap-sm-3">
                <div class="plp-stat-icon icon-bg-green">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <div class="plp-stat-body min-w-0">
                    <div class="plp-stat-label text-truncate">Disetujui Dosen</div>
                    <div class="plp-stat-value">{{ $logbook_approved_plp }}</div>
                    <div class="plp-stat-sub text-truncate">Pertemuan sah</div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== RINGKASAN STATISTIK LABORATORIUM & PERALATAN ===== --}}
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <h6 class="plp-section-heading d-flex align-items-center gap-2">
            <span class="plp-heading-icon icon-bg-teal">
                <i class="bi bi-speedometer2"></i>
            </span>
            <span>Ringkasan Statistik Laboratorium &amp; Peralatan</span>
        </h6>
    </div>

    <section class="row g-2 g-sm-3 plp-section mb-4">
        <div class="col-6 col-lg-3">
            <div class="plp-stat-card h-100 d-flex align-items-center gap-2 gap-sm-3">
                <div class="plp-stat-icon icon-bg-teal">
                    <i class="bi bi-building-gear"></i>
                </div>
                <div class="plp-stat-body min-w-0">
                    <div class="plp-stat-label text-truncate">Lab Kelolaan Saya</div>
                    <div class="plp-stat-value">{{ $total_lab_plp }}</div>
                    <div class="plp-stat-sub text-truncate">Tanggung Jawab Anda</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="plp-stat-card h-100 d-flex align-items-center gap-2 gap-sm-3 {{ $alat_terlambat_plp > 0 ? 'is-danger' : '' }}">
                <div class="plp-stat-icon icon-bg-red">
                    <i class="bi bi-alarm-fill"></i>
                </div>
                <div class="plp-stat-body min-w-0">
                    <div class="plp-stat-label text-truncate">Alat Terlambat</div>
                    <div class="plp-stat-value">{{ $alat_terlambat_plp }}</div>
                    <div class="plp-stat-sub text-truncate">Lewat Rencana Kembali</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="plp-stat-card h-100 d-flex align-items-center gap-2 gap-sm-3">
                <div class="plp-stat-icon icon-bg-indigo">
                    <i class="bi bi-door-open-fill"></i>
                </div>
                <div class="plp-stat-body min-w-0">
                    <div class="plp-stat-label text-truncate">Peminjaman Ruang</div>
                    <div class="plp-stat-value">{{ $total_peminjaman_by_plp }}</div>
                    <div class="plp-stat-sub text-truncate">Lab Kelolaan Anda</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="plp-stat-card h-100 d-flex align-items-center gap-2 gap-sm-3">
                <div class="plp-stat-icon icon-bg-purple">
                    <i class="bi bi-tools"></i>
                </div>
                <div class="plp-stat-body min-w-0">
                    <div class="plp-stat-label text-truncate">Peminjaman Alat</div>
                    <div class="plp-stat-value">{{ $total_alat_plp }}</div>
                    <div class="plp-stat-sub text-truncate">Inventaris &amp; DIR</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="plp-stat-card h-100 d-flex align-items-center gap-2 gap-sm-3 {{ $pending_plp > 0 ? 'is-warning' : '' }}">
                <div class="plp-stat-icon icon-bg-amber">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <div class="plp-stat-body min-w-0">
                    <div class="plp-stat-label text-truncate">Pending Lab</div>
                    <div class="plp-stat-value">{{ $pending_plp }}</div>
                    <div class="plp-stat-sub text-truncate">Menunggu Approval</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="plp-stat-card h-100 d-flex align-items-center gap-2 gap-sm-3 {{ $pending_alat_plp > 0 ? 'is-warning' : '' }}">
                <div class="plp-stat-icon icon-bg-amber">
                    <i class="bi bi-wrench-adjustable-circle"></i>
                </div>
                <div class="plp-stat-body min-w-0">
                    <div class="plp-stat-label text-truncate">Pending Alat</div>
                    <div class="plp-stat-value">{{ $pending_alat_plp }}</div>
                    <div class="plp-stat-sub text-truncate">Menunggu Approval</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="plp-stat-card h-100 d-flex align-items-center gap-2 gap-sm-3">
                <div class="plp-stat-icon icon-bg-blue">
                    <i class="bi bi-box-seam"></i>
                </div>
                <div class="plp-stat-body min-w-0">
                    <div class="plp-stat-label text-truncate">Alat Dipinjam</div>
                    <div class="plp-stat-value">{{ $dipinjam_alat_plp }}</div>
                    <div class="plp-stat-sub text-truncate">Sedang Digunakan</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="plp-stat-card h-100 d-flex align-items-center gap-2 gap-sm-3">
                <div class="plp-stat-icon icon-bg-green">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <div class="plp-stat-body min-w-0">
                    <div class="plp-stat-label text-truncate">Total Selesai</div>
                    <div class="plp-stat-value">{{ $selesai_plp + $selesai_alat_plp }}</div>
                    <div class="plp-stat-sub text-truncate">{{ $selesai_plp }} Lab &bull; {{ $selesai_alat_plp }} Alat</div>
                </div>
            </div>
        </div>
    </section>

    @if ($alat_terlambat_plp > 0)
        {{-- ===== DAFTAR ALAT TERLAMBAT DIKEMBALIKAN ===== --}}
        <section class="row plp-section mb-4">
            <div class="col-12">
                <div class="card plp-panel plp-panel-danger mb-0">
                    <div class="card-header d-flex flex-wrap justify-content-between align-items-start align-items-sm-center gap-2 pt-3 pb-2 px-3 px-sm-4">
                        <div>
                            <h5 class="plp-section-heading text-danger d-flex align-items-center flex-wrap gap-2">
                                <span class="plp-heading-icon icon-bg-red">
                                    <i class="bi bi-alarm-fill"></i>
                                </span>
                                <span>Alat Terlambat Dikembalikan</span>
                                <span class="badge bg-danger rounded-pill today-day-badge">{{ $alat_terlambat_plp }} Peminjaman</span>
                            </h5>
                            <small class="text-muted">Peminjaman berstatus sedang dipinjam yang melewati batas rencana pengembalian</small>
                        </div>
                        <a href="{{ route('peminjaman-alat.approval') }}" class="btn btn-sm btn-danger rounded-pill px-3 text-nowrap plp-panel-cta d-inline-flex align-items-center justify-content-center">
                            <i class="bi bi-arrow-right me-1"></i>Tindak Lanjut
                        </a>
                    </div>
                    <div class="card-body p-0">
                        <div class="d-none d-md-block">
                            <div class="table-responsive">
                                <table class="table plp-table table-hover align-middle mb-0">
                                    <thead>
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

                        <div class="d-md-none plp-mobile-list">
                            @foreach ($alat_terlambat_list_plp as $lateLoan)
                                <div class="plp-mobile-item">
                                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                        <div class="fw-bold font-monospace small">{{ $lateLoan->kode_peminjaman }}</div>
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill">{{ $lateLoan->details->count() }} item</span>
                                    </div>
                                    <div class="plp-mobile-title">{{ $lateLoan->mahasiswa->nama_asli ?? '-' }}</div>
                                    <div class="plp-mobile-meta mb-2">
                                        {{ $lateLoan->mahasiswa->nrp ?? '-' }} &middot; {{ $lateLoan->lab->nama_lab ?? '-' }}
                                    </div>
                                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-1 small">
                                        <span class="fw-semibold text-danger">
                                            <i class="bi bi-clock-history me-1"></i>{{ $lateLoan->rencana_kembali?->format('d/m/Y H:i') ?? '-' }} WIB
                                        </span>
                                        <span class="plp-mobile-meta">{{ $lateLoan->rencana_kembali?->locale('id')->diffForHumans() }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- ===== BARIS GRAFIK ===== --}}
    <section class="row plp-section mb-4">
        <div class="col-12">
            <div class="card plp-panel mb-0">
                <div class="card-header pt-3 pb-2 px-3 px-sm-4">
                    <h5 class="plp-section-heading">Peminjaman per Laboratorium</h5>
                </div>
                <div class="card-body px-3 px-sm-4 pt-2 pb-3 pb-sm-4">
                    @if ($hasPeminjamanChartData)
                        <div id="chart-peminjaman-dosen"></div>
                    @else
                        <div class="plp-chart-empty">
                            <p class="mb-0 small text-muted">Belum ada data peminjaman. Grafik muncul setelah ada pengajuan.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- ===== BARIS 2: DAFTAR LAB + PENGAJUAN TERBARU ===== --}}
    <section class="row g-3">
        {{-- Daftar Laboratorium --}}
        <div class="col-12 col-lg-5">
            <div class="card plp-panel mb-0 h-100">
                <div class="card-header pt-3 pb-2 px-3 px-sm-4 d-flex align-items-center plp-bottom-header">
                    <h5 class="plp-section-heading">Informasi Laboratorium</h5>
                </div>
                <div class="plp-subbar d-flex align-items-center">
                    <small class="text-muted fw-semibold">{{ $lab_managers->count() }} Laboratorium terdaftar</small>
                </div>
                <div class="card-body p-0">
                    <div class="d-none d-md-block">
                        <div class="table-responsive">
                            <table class="table plp-table table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Lab</th>
                                        <th>Lokasi</th>
                                        <th>Kalab</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($lab_managers as $lm)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                <span class="fw-semibold">{{ $lm->lab->nama_lab ?? '-' }}</span>
                                                @if ($lm->lab?->kode_lab)
                                                    <br><small class="text-muted">{{ $lm->lab->kode_lab }}</small>
                                                @endif
                                            </td>
                                            <td><small class="text-muted">{{ $lm->lab->lokasi ?? '-' }}</small></td>
                                            <td>
                                                <div class="small fw-medium">{{ $lm->kalab->full_name ?? '-' }}</div>
                                                <div class="text-muted" style="font-size: 0.72rem;">PLP: {{ $lm->plp->full_name ?? '-' }}</div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-4">Belum ada data laboratorium.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="d-md-none plp-mobile-list">
                        @forelse ($lab_managers as $lm)
                            <div class="plp-mobile-item">
                                <div class="d-flex align-items-start gap-2 mb-1">
                                    <span class="plp-mobile-num">{{ $loop->iteration }}</span>
                                    <div class="min-w-0 flex-grow-1">
                                        <div class="d-flex flex-wrap align-items-center gap-1">
                                            <span class="plp-mobile-title">{{ $lm->lab->nama_lab ?? '-' }}</span>
                                            @if ($lm->lab?->kode_lab)
                                                <span class="badge today-meta-chip">{{ $lm->lab->kode_lab }}</span>
                                            @endif
                                        </div>
                                        <div class="plp-mobile-meta mt-1">
                                            <i class="bi bi-geo-alt me-1"></i>{{ $lm->lab->lokasi ?? '-' }}
                                        </div>
                                    </div>
                                </div>
                                <div class="plp-mobile-meta ps-4 ms-1 mt-1">
                                    <div><strong>Kalab:</strong> {{ $lm->kalab->full_name ?? '-' }}</div>
                                    <div><strong>PLP:</strong> {{ $lm->plp->full_name ?? '-' }}</div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center text-muted small py-4 px-3">Belum ada data laboratorium.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- Pengajuan Terbaru dengan Dual Tabs (Ruang Lab vs Alat Lab) --}}
        <div class="col-12 col-lg-7">
            <div class="card plp-panel mb-0 h-100">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center pt-3 pb-2 px-3 px-sm-4 gap-2 plp-bottom-header">
                    <h5 class="plp-section-heading">Pengajuan Terbaru di Lab Anda</h5>
                    <ul class="nav nav-pills plp-tabs" id="recentLoanTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active fw-semibold"
                                id="tab-recent-lab-btn" data-bs-toggle="pill" data-bs-target="#tab-recent-lab" type="button" role="tab"
                                aria-controls="tab-recent-lab" aria-selected="true">
                                <i class="bi bi-door-open me-1"></i> Ruang Lab
                            </button>
                        </li>
                        <li class="nav-item ms-1" role="presentation">
                            <button class="nav-link fw-semibold"
                                id="tab-recent-alat-btn" data-bs-toggle="pill" data-bs-target="#tab-recent-alat" type="button" role="tab"
                                aria-controls="tab-recent-alat" aria-selected="false">
                                <i class="bi bi-tools me-1"></i> Alat Lab
                                @if ($pending_alat_plp > 0)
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
                            <div class="plp-subbar d-flex justify-content-between align-items-center gap-2">
                                <small class="text-muted fw-semibold">5 Pengajuan Ruang Lab Terakhir</small>
                                <a href="{{ route('approval.index') }}" class="btn btn-sm btn-primary rounded-pill px-3 py-1 text-nowrap" style="font-size: 0.78rem;">
                                    Kelola Semua <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                            <div class="d-none d-md-block">
                                <div class="table-responsive">
                                    <table class="table plp-table table-hover align-middle mb-0">
                                        <thead>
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
                                                    <td colspan="4" class="text-center text-muted py-4">Belum ada pengajuan peminjaman ruang lab.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="d-md-none plp-mobile-list">
                                @forelse ($pengajuan_terbaru_plp as $item)
                                    <div class="plp-mobile-item">
                                        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                            <div class="plp-mobile-title">{{ $item->mahasiswa->full_name ?? '-' }}</div>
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
                                        <div class="d-flex flex-wrap justify-content-between gap-1 plp-mobile-meta">
                                            <span><i class="bi bi-building me-1"></i>{{ $item->lab->nama_lab ?? '-' }}</span>
                                            <span>
                                                <i class="bi bi-calendar-event me-1"></i>{{ $item->waktu_mulai ? $item->waktu_mulai->format('d/m/Y') . ' · ' . $item->waktu_mulai->format('H:i') . ' WIB' : '-' }}
                                            </span>
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center text-muted small py-4 px-3">Belum ada pengajuan peminjaman ruang lab.</div>
                                @endforelse
                            </div>
                        </div>

                        {{-- TAB: TERBARU ALAT LAB --}}
                        <div class="tab-pane fade" id="tab-recent-alat" role="tabpanel" aria-labelledby="tab-recent-alat-btn">
                            <div class="plp-subbar d-flex justify-content-between align-items-center gap-2">
                                <small class="text-muted fw-semibold">5 Pengajuan Alat Lab Terakhir</small>
                                <a href="{{ route('peminjaman-alat.approval') }}" class="btn btn-sm btn-primary rounded-pill px-3 py-1 text-nowrap" style="font-size: 0.78rem;">
                                    Kelola Semua <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                            <div class="d-none d-md-block">
                                <div class="table-responsive">
                                    <table class="table plp-table table-hover align-middle mb-0">
                                        <thead>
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
                                                    <td colspan="5" class="text-center text-muted py-4">Belum ada pengajuan peminjaman alat lab.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="d-md-none plp-mobile-list">
                                @forelse ($pengajuan_alat_terbaru_plp as $alatItem)
                                    <div class="plp-mobile-item">
                                        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                            <div class="min-w-0">
                                                <div class="plp-mobile-title">
                                                    {{ $alatItem->mahasiswa->nama_asli ?? ($alatItem->mahasiswa->full_name ?? '-') }}
                                                </div>
                                                <div class="plp-mobile-meta font-monospace">{{ $alatItem->kode_peminjaman }}</div>
                                            </div>
                                            <div class="flex-shrink-0">
                                                {!! $alatItem->status_badge !!}
                                            </div>
                                        </div>
                                        <div class="d-flex flex-wrap justify-content-between gap-1 plp-mobile-meta mb-2">
                                            <span><i class="bi bi-building me-1"></i>{{ $alatItem->lab->nama_lab ?? '-' }}</span>
                                            <span>
                                                Pinjam: {{ $alatItem->waktu_pinjam ? $alatItem->waktu_pinjam->format('d/m/Y') : '-' }}
                                                &middot; Kembali: {{ $alatItem->rencana_kembali ? $alatItem->rencana_kembali->format('d/m/Y') : '-' }}
                                            </span>
                                        </div>
                                        <ul class="list-unstyled mb-0 plp-mobile-meta">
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
    </section>
@endsection

@section('scripts')
    @include('pages.dashboards.partials.compact-hero-clock-script')
    <script>
        const labNames = @json($peminjaman_per_lab->pluck('nama_lab'));
        const labCounts = @json($peminjaman_per_lab->pluck('peminjaman_labs_count'));
        const chartEl = document.querySelector('#chart-peminjaman-dosen');

        if (chartEl && labCounts.some(count => Number(count) > 0)) {
            const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
            const primaryColor = getComputedStyle(document.documentElement).getPropertyValue('--bs-primary').trim() || '#435ebe';

            const chartBar = new ApexCharts(chartEl, {
                series: [{
                    name: 'Jumlah Peminjaman Ruang',
                    data: labCounts,
                }],
                chart: {
                    type: 'bar',
                    height: 250,
                    foreColor: isDark ? '#94a3b8' : '#64748b',
                    toolbar: {
                        show: false
                    },
                },
                colors: [primaryColor],
                plotOptions: {
                    bar: {
                        borderRadius: 6,
                        columnWidth: '48%',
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
                    theme: isDark ? 'dark' : 'light',
                    y: {
                        formatter: val => val + ' pengajuan'
                    }
                },
                grid: {
                    borderColor: isDark ? 'rgba(255, 255, 255, 0.07)' : '#e2e8f0',
                    strokeDashArray: 4,
                },
                responsive: [{
                    breakpoint: 576,
                    options: {
                        chart: {
                            height: 220,
                        },
                        plotOptions: {
                            bar: {
                                columnWidth: '62%',
                            },
                        },
                        xaxis: {
                            labels: {
                                rotate: -35,
                                rotateAlways: false,
                                trim: true,
                                maxHeight: 72,
                                style: {
                                    fontSize: '10px',
                                },
                            },
                        },
                    },
                }],
            });
            chartBar.render();
        }
    </script>
@endsection
