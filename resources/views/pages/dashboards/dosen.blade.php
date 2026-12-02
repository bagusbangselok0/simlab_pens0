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
            border: 1px solid rgba(0, 0, 0, 0.06);
            border-radius: 14px;
            background: var(--bs-card-bg, #ffffff);
        }

        .quick-action-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.08);
        }

        .quick-action-card>.text-truncate {
            min-width: 0;
        }

        .dashboard-section-card {
            border: 0;
            border-radius: 18px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
        }

        .dashboard-section-card .card-header {
            border-bottom: 1px solid rgba(15, 23, 42, 0.05);
            background: transparent;
        }

        .dashboard-stat-card {
            border: 0;
            border-radius: 18px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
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

        .dashboard-section-card .card-header>div,
        .dashboard-section-card .card-header>h5 {
            min-width: 0;
        }

        .dashboard-section-card .table {
            min-width: 620px;
        }

        #chart-tren-peminjaman-kalab,
        #chart-status-peminjaman-kalab {
            min-width: 0;
        }

        .icon-bg-purple {
            background-color: #f0edff;
            color: #6f42c1;
        }

        .icon-bg-blue {
            background-color: #e7f1ff;
            color: #0d6efd;
        }

        .icon-bg-teal {
            background-color: #e0fbf6;
            color: #0d9488;
        }

        .icon-bg-red {
            background-color: #ffeef0;
            color: #dc3545;
        }

        .icon-bg-amber {
            background-color: #fff8e6;
            color: #d97706;
        }

        .icon-bg-green {
            background-color: #e8f8ee;
            color: #198754;
        }

        .icon-bg-gray {
            background-color: #f1f3f5;
            color: #6c757d;
        }

        .icon-bg-indigo {
            background-color: #eef2ff;
            color: #4f46e5;
        }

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

        .today-day-badge {
            width: auto !important;
            display: inline-flex;
            align-items: center;
        }

        @media (max-width: 1199.98px) {
            .dashboard-stat-card .card-body {
                padding: 1rem !important;
            }

            .dashboard-stat-card .d-flex {
                gap: 0.75rem !important;
            }

            .dashboard-stat-card .dashboard-stat-icon {
                width: 42px;
                height: 42px;
                font-size: 1.1rem;
                border-radius: 12px;
            }

            .dashboard-section-card .card-header {
                gap: 0.75rem;
            }
        }

        @media (max-width: 767.98px) {
            .dashboard-section-card .card-header {
                align-items: flex-start !important;
                flex-wrap: wrap;
            }

            .dashboard-section-card .card-header .badge,
            .dashboard-section-card .card-header>a {
                margin-left: auto;
            }

            .dashboard-section-card .card-header h5 {
                font-size: 0.95rem;
            }

            .dashboard-section-card .card-header small {
                display: block;
                line-height: 1.4;
            }

            .dashboard-stat-number {
                font-size: 1.25rem;
            }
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

            .dashboard-section-card .card-body {
                padding: 0.85rem 0.75rem !important;
            }

            .dashboard-section-card .card-header {
                padding-left: 0.75rem !important;
                padding-right: 0.75rem !important;
            }

            .dashboard-section-card .card-header .badge,
            .dashboard-section-card .card-header>a {
                margin-left: 0;
                width: 100%;
                text-align: center;
            }

            .quick-action-card {
                min-height: 64px;
            }

            .quick-action-card h6 {
                font-size: 0.85rem;
            }

            .quick-action-card small {
                font-size: 0.72rem;
            }

            .dashboard-section-card .table {
                min-width: 680px;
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
                        Kepala Lab: <strong>{{ $my_lab_managers->pluck('lab.nama_lab')->filter()->join(', ') }} ({{ $my_lab_managers->pluck('lab.kode_lab')->filter()->join(', ') }})</strong>
                    @elseif ($is_kalab_dosen)
                        Pantau pengajuan laboratorium, persetujuan Kalab, dan jadwal mengajar Anda.
                    @else
                        Kelola pengesahan logbook praktikum dan pantau jadwal mengajar Anda.
                    @endif
                </p>
            </div>

            @if ($is_kalab_dosen)
                <div class="dropdown hero-cta-wrap">
                    <button class="btn btn-primary hero-cta-btn dropdown-toggle"
                        type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-check2-square"></i>
                        <span>Tinjau Persetujuan</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-4 p-2">
                        <li>
                            <a class="dropdown-item py-2 px-3 rounded-3 d-flex align-items-center justify-content-between gap-3" href="{{ route('approval.index') }}">
                                <span class="d-flex align-items-center gap-2">
                                    <span class="icon-box-shape icon-bg-amber" style="width: 34px; height: 34px; font-size: 1rem;">
                                        <i class="bi bi-check2-square"></i>
                                    </span>
                                    <span class="fw-semibold">Approval Peminjaman</span>
                                </span>
                                @if ($pending_kalab > 0)
                                    <span class="badge bg-warning text-dark rounded-pill">{{ $pending_kalab }}</span>
                                @endif
                            </a>
                        </li>
                        <li><hr class="dropdown-divider my-1"></li>
                        <li>
                            <a class="dropdown-item py-2 px-3 rounded-3 d-flex align-items-center justify-content-between gap-3" href="{{ route('logbook.approval.index') }}">
                                <span class="d-flex align-items-center gap-2">
                                    <span class="icon-box-shape icon-bg-blue" style="width: 34px; height: 34px; font-size: 1rem;">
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
        <div class="card border-warning shadow-sm mb-4">
            <div
                class="card-body d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3">
                <div>
                    <h6 class="mb-2 text-warning"><i class="bi bi-exclamation-triangle-fill me-2"></i>TTD Digital Belum
                        Diunggah</h6>
                    <p class="mb-0 text-muted">Anda belum mengunggah tanda tangan digital. Silakan unggah terlebih dahulu
                        agar proses persetujuan peminjaman maupun logbook praktikum dapat berjalan dengan lancar.</p>
                </div>
                <a href="{{ route('profile.index') }}#ttd" class="btn btn-warning btn-sm">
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
                    <h5 class="card-title d-flex align-items-center mb-0 fs-6 fs-sm-5">
                        <i class="bi bi-lightning-charge-fill text-warning me-2"></i>Aksi Cepat
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-2 g-sm-3">
                        @if ($is_kalab_dosen)
                            <div class="col-12 col-sm-6 col-md-4">
                                <a href="{{ route('approval.index') }}"
                                    class="btn btn-outline-warning w-100 text-start py-2.5 px-2 px-sm-3 d-flex align-items-center quick-action-card">
                                    <div class="icon-box-shape icon-bg-amber me-2 me-sm-3">
                                        <i class="bi bi-check2-square"></i>
                                    </div>
                                    <div class="text-truncate">
                                        <h6 class="mb-0 fw-bold text-truncate">Approval Peminjaman</h6>
                                        <small class="text-muted text-truncate d-none d-sm-block">Persetujuan Kalab</small>
                                    </div>
                                </a>
                            </div>
                            <div class="col-12 col-sm-6 col-md-4">
                                <a href="{{ route('presensi.monitoring') }}"
                                    class="btn btn-outline-success w-100 text-start py-2.5 px-2 px-sm-3 d-flex align-items-center quick-action-card">
                                    <div class="icon-box-shape icon-bg-green me-2 me-sm-3">
                                        <i class="bi bi-display-fill"></i>
                                    </div>
                                    <div class="text-truncate">
                                        <h6 class="mb-0 fw-bold text-truncate">Monitoring Presensi</h6>
                                        <small class="text-muted text-truncate d-none d-sm-block">Pantau Presensi
                                            Lab</small>
                                    </div>
                                </a>
                            </div>
                            <div class="col-12 col-sm-6 col-md-4">
                                <a href="{{ route('inventaris-ruangan.index') }}"
                                    class="btn btn-outline-primary w-100 text-start py-2.5 px-2 px-sm-3 d-flex align-items-center quick-action-card">
                                    <div class="icon-box-shape icon-bg-indigo me-2 me-sm-3">
                                        <i class="bi bi-box-seam-fill"></i>
                                    </div>
                                    <div class="text-truncate">
                                        <h6 class="mb-0 fw-bold text-truncate">Daftar Inventaris (DIR)</h6>
                                        <small class="text-muted text-truncate d-none d-sm-block">Inventaris Ruang Lab</small>
                                    </div>
                                </a>
                            </div>
                        @endif
                        <div class="col-12 col-sm-6 col-md-4">
                            <a href="{{ route('logbook.approval.index') }}"
                                class="btn btn-outline-info w-100 text-start py-2.5 px-2 px-sm-3 d-flex align-items-center quick-action-card">
                                <div class="icon-box-shape icon-bg-blue me-2 me-sm-3">
                                    <i class="bi bi-pen-fill"></i>
                                </div>
                                <div class="text-truncate">
                                    <h6 class="mb-0 fw-bold text-truncate">Approval Logbook</h6>
                                    <small class="text-muted text-truncate d-none d-sm-block">{{ $logbook_pending_dosen }}
                                        menunggu TTD</small>
                                </div>
                            </a>
                        </div>
                        <div class="col-12 col-sm-6 col-md-4">
                            <a href="{{ route('jadwal-lab.index') }}"
                                class="btn btn-outline-success w-100 text-start py-2.5 px-2 px-sm-3 d-flex align-items-center quick-action-card">
                                <div class="icon-box-shape icon-bg-teal me-2 me-sm-3">
                                    <i class="bi bi-calendar-week"></i>
                                </div>
                                <div class="text-truncate">
                                    <h6 class="mb-0 fw-bold text-truncate">Jadwal Lab</h6>
                                    <small class="text-muted text-truncate d-none d-sm-block">Jadwal Penggunaan
                                        Ruang</small>
                                </div>
                            </a>
                        </div>
                        <div class="col-12 col-sm-6 col-md-4">
                            <a href="{{ route('profile.index') }}"
                                class="btn btn-outline-primary w-100 text-start py-2.5 px-2 px-sm-3 d-flex align-items-center quick-action-card">
                                <div class="icon-box-shape icon-bg-purple me-2 me-sm-3">
                                    <i class="bi bi-person-gear"></i>
                                </div>
                                <div class="text-truncate">
                                    <h6 class="mb-0 fw-bold text-truncate">Profil & TTD</h6>
                                    <small class="text-muted text-truncate d-none d-sm-block">Tanda Tangan Digital</small>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== JADWAL MENGAJAR HARI INI ===== --}}
    <section class="row mb-4">
        <div class="col-12">
            <div class="card dashboard-section-card mb-0">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2 pt-3 pb-2 px-3 px-sm-4">
                    <div>
                        <h5 class="card-title fs-6 fs-sm-5 mb-0 d-flex align-items-center flex-wrap gap-2">
                            <span><i class="bi bi-calendar-day-fill text-primary me-2"></i>Jadwal Mengajar Hari Ini</span>
                            <span class="badge today-day-badge {{ $today_hari_name ? 'bg-primary' : 'bg-secondary' }}">
                                {{ $today_hari_name ?? 'Akhir Pekan' }}
                            </span>
                        </h5>
                        <small class="text-muted">
                            @if ($active_periode_jadwal)
                                {{ $active_periode_jadwal->nama_periode }}
                            @else
                                Belum ada periode jadwal aktif
                            @endif
                        </small>
                    </div>
                    <a href="{{ route('jadwal-lab.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                        <i class="bi bi-calendar-week me-1"></i>Lihat Jadwal Saya
                    </a>
                </div>
                <div class="card-body pt-2">
                    @if ($jadwal_hari_ini_dosen->isNotEmpty())
                        <div class="row g-2 g-sm-3">
                            @foreach ($jadwal_hari_ini_dosen as $jadwalItem)
                                <div class="col-12 col-md-6 col-xl-4">
                                    <div class="today-widget-item h-100 d-flex flex-column justify-content-between">
                                        <div>
                                            <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                                <span class="today-time-pill text-nowrap">
                                                    <i class="bi bi-clock me-1"></i>{{ $jadwalItem->waktu_mulai }} – {{ $jadwalItem->waktu_berakhir }}
                                                </span>
                                                <span class="badge today-room-pill">
                                                    {{ $jadwalItem->nama_ruangan }}
                                                </span>
                                            </div>
                                            <h6 class="fw-bold mb-2">{{ $jadwalItem->mata_kuliah }}</h6>
                                            <div class="d-flex flex-wrap gap-1">
                                                @if ($jadwalItem->jenis)
                                                    <span class="badge bg-primary" style="font-size: 0.72rem;">{{ $jadwalItem->jenis }}</span>
                                                @endif
                                                @if ($jadwalItem->kelas)
                                                    <span class="badge today-meta-chip">{{ $jadwalItem->kelas }}</span>
                                                @endif
                                                @if ($jadwalItem->program_studi)
                                                    <span class="badge today-meta-chip">{{ $jadwalItem->program_studi }}</span>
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
                            <i class="bi bi-calendar2-check fs-3 text-muted d-block mb-1"></i>
                            <div class="fw-semibold">
                                @if (!$today_hari_name)
                                    Tidak ada jadwal perkuliahan laboratorium di hari libur.
                                @elseif (!$active_periode_jadwal)
                                    Periode jadwal perkuliahan aktif belum dipublikasikan.
                                @else
                                    Tidak ada jadwal mengajar Anda pada hari {{ $today_hari_name }}.
                                @endif
                            </div>
                            <small class="today-subtext">Buka halaman Jadwal Lab untuk melihat jadwal mingguan lengkap Anda.</small>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    @if ($has_dosen_logbook_section)
        @if ($is_kalab_dosen)
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h6 class="mb-0 text-muted fw-bold d-flex align-items-center">
                    <i class="bi bi-journal-check me-2 text-primary"></i>Logbook Praktikum yang Anda Ampu
                </h6>
                <small class="text-muted fst-italic">Praktikum terhubung dengan Anda sebagai dosen pengampu</small>
            </div>
        @endif
        {{-- ===== STATISTIK & ANTRIAN LOGBOOK DOSEN PENGAMPU ===== --}}
        <section class="row mb-4">
            <div class="col-12 col-sm-6 col-lg-3 mb-3">
                <div
                    class="card mb-0 h-100 dashboard-stat-card {{ $logbook_pending_dosen > 0 ? 'highlight-pending-card' : '' }}">
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-3">
                            <div class="dashboard-stat-icon icon-bg-amber">
                                <i class="bi bi-hourglass-split"></i>
                            </div>
                            <div>
                                <h6 class="text-muted font-semibold stat-title mb-1">Menunggu TTD Logbook</h6>
                                <h4 class="font-extrabold stat-val mb-0 dashboard-stat-number">{{ $logbook_pending_dosen }}
                                </h4>
                                <small class="text-muted" style="font-size: 0.72rem;">Perlu pengesahan Anda</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3 mb-3">
                <div class="card mb-0 h-100 dashboard-stat-card">
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-3">
                            <div class="dashboard-stat-icon icon-bg-green">
                                <i class="bi bi-check-circle-fill"></i>
                            </div>
                            <div>
                                <h6 class="text-muted font-semibold stat-title mb-1">Logbook Disetujui</h6>
                                <h4 class="font-extrabold stat-val mb-0 dashboard-stat-number">
                                    {{ $logbook_approved_dosen }}</h4>
                                <small class="text-muted" style="font-size: 0.72rem;">Pertemuan bertanda tangan</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3 mb-3">
                <div class="card mb-0 h-100 dashboard-stat-card">
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-3">
                            <div class="dashboard-stat-icon icon-bg-indigo">
                                <i class="bi bi-journal-bookmark-fill"></i>
                            </div>
                            <div>
                                <h6 class="text-muted font-semibold stat-title mb-1">MK Praktikum Diampu</h6>
                                <h4 class="font-extrabold stat-val mb-0 dashboard-stat-number">{{ $logbook_books_dosen }}
                                </h4>
                                <small class="text-muted" style="font-size: 0.72rem;">Buku logbook terhubung</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3 mb-3">
                <div class="card mb-0 h-100 dashboard-stat-card">
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-3">
                            <div class="dashboard-stat-icon icon-bg-blue">
                                <i class="bi bi-lightning-charge-fill"></i>
                            </div>
                            <div>
                                <h6 class="text-muted font-semibold stat-title mb-1">Auto-Approve Logbook</h6>
                                <h4 class="font-extrabold stat-val mb-0 dashboard-stat-number">
                                    {{ $logbook_auto_approve_active ? 'Aktif' : 'Manual' }}
                                </h4>
                                <small class="text-muted" style="font-size: 0.72rem;">Pengaturan izin Anda</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="row">
            <div class="col-12">
                <div class="card dashboard-section-card">
                    <div class="card-header d-flex justify-content-between align-items-center pt-3 pb-2">
                        <div>
                            <h5 class="card-title fs-6 fs-sm-5 mb-0 d-flex align-items-center">
                                <i class="bi bi-journal-check text-primary me-2"></i>Logbook Menunggu Tanda Tangan Anda
                            </h5>
                            <small class="text-muted">Pengajuan terbaru dari PLP untuk praktikum yang Anda ampu</small>
                        </div>
                        <a href="{{ route('logbook.approval.index') }}"
                            class="btn btn-sm btn-primary rounded-pill px-3">Kelola Semua</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                                <thead class="table-light">
                                    <tr>
                                        <th>Mata Kuliah & Kelas</th>
                                        <th>Pertemuan</th>
                                        <th>Laboratorium</th>
                                        <th>PLP</th>
                                        <th>Tanggal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($logbook_pending_list_dosen as $lbItem)
                                        <tr>
                                            <td class="fw-semibold">{{ $lbItem->logbook->nama_mk ?? '-' }}
                                                ({{ $lbItem->logbook->kelas ?? '-' }})
                                            </td>
                                            <td>Minggu ke-{{ $lbItem->minggu_ke }}: {{ $lbItem->judul_praktikum }}</td>
                                            <td>{{ $lbItem->logbook->lab->kode_lab ?? '-' }}</td>
                                            <td>{{ $lbItem->logbook->plp->nama_asli ?? '-' }}</td>
                                            <td>{{ $lbItem->tanggal_pelaksanaan ? $lbItem->tanggal_pelaksanaan->format('d/m/Y') : '-' }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-4">
                                                <i
                                                    class="bi bi-check2-circle fs-3 d-block text-success opacity-75 mb-2"></i>
                                                Tidak ada logbook praktikum yang menunggu tanda tangan Anda.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    @if ($is_kalab_dosen)
        {{-- ===== KARTU STATISTIK LAB KALAB ===== --}}
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h6 class="mb-0 text-muted fw-bold d-flex align-items-center">
                <i class="bi bi-speedometer2 me-2 text-primary"></i>Statistik Laboratorium Anda
            </h6>
            <small class="text-muted fst-italic">Data otomatis difilter sesuai lab tanggung jawab Anda</small>
        </div>

        {{-- Baris 1: Ringkasan Utama --}}
        <section class="row">
            <div class="col-12 col-sm-6 col-lg-3 col-md-6 mb-3">
                <div class="card mb-0 h-100 dashboard-stat-card">
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-3">
                            <div class="dashboard-stat-icon icon-bg-teal">
                                <i class="bi bi-building-check"></i>
                            </div>
                            <div>
                                <h6 class="text-muted font-semibold stat-title mb-1">Lab Dikelola</h6>
                                <h4 class="font-extrabold stat-val mb-0 dashboard-stat-number">{{ $total_lab_kalab }}</h4>
                                <small class="text-muted" style="font-size: 0.72rem;">Unit Laboratorium</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3 col-md-6 mb-3">
                <div class="card mb-0 h-100 dashboard-stat-card">
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-3">
                            <div class="dashboard-stat-icon icon-bg-purple">
                                <i class="bi bi-mortarboard-fill"></i>
                            </div>
                            <div>
                                <h6 class="text-muted font-semibold stat-title mb-1">Peminjam Lab</h6>
                                <h4 class="font-extrabold stat-val mb-0 dashboard-stat-number">
                                    {{ $total_mahasiswa_kalab }}
                                </h4>
                                <small class="text-muted" style="font-size: 0.72rem;">Mahasiswa unik</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3 col-md-6 mb-3">
                <div class="card mb-0 h-100 dashboard-stat-card">
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-3">
                            <div class="dashboard-stat-icon icon-bg-indigo">
                                <i class="bi bi-file-earmark-text-fill"></i>
                            </div>
                            <div>
                                <h6 class="text-muted font-semibold stat-title mb-1">Total Peminjaman</h6>
                                <h4 class="font-extrabold stat-val mb-0 dashboard-stat-number">
                                    {{ $total_peminjaman_by_kalab }}
                                </h4>
                                <small class="text-muted" style="font-size: 0.72rem;">Semua riwayat pengajuan</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3 col-md-6 mb-3">
                <div class="card mb-0 h-100 dashboard-stat-card"
                    title="Mahasiswa dengan peminjaman aktif hari ini di lab Anda namun belum melakukan presensi masuk">
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-3">
                            <div class="dashboard-stat-icon icon-bg-blue">
                                <i class="bi bi-person-exclamation"></i>
                            </div>
                            <div>
                                <h6 class="text-muted font-semibold stat-title mb-1">Belum Presensi Hari Ini</h6>
                                <h4 class="font-extrabold stat-val mb-0 dashboard-stat-number text-primary">
                                    {{ $belum_presensi_hari_ini_kalab }}</h4>
                                <small class="text-muted" style="font-size: 0.72rem;">Jadwal aktif belum hadir</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Baris 2: Status Persetujuan & Aktivitas Lab --}}
        <section class="row mb-3">
            <div class="col-12 col-sm-6 col-lg-3 col-md-6 mb-3">
                <div class="card mb-0 h-100 dashboard-stat-card {{ $pending_kalab > 0 ? 'highlight-pending-card' : '' }}">
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-3">
                            <div class="dashboard-stat-icon icon-bg-amber">
                                <i class="bi bi-hourglass-split"></i>
                            </div>
                            <div>
                                <h6 class="text-muted font-semibold stat-title mb-1">Menunggu Approval</h6>
                                <h4 class="font-extrabold stat-val mb-0 dashboard-stat-number">{{ $pending_kalab }}</h4>
                                <small class="text-muted" style="font-size: 0.72rem;">Perlu ditinjau Kalab</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3 col-md-6 mb-3">
                <div class="card mb-0 h-100 dashboard-stat-card">
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-3">
                            <div class="dashboard-stat-icon icon-bg-teal">
                                <i class="bi bi-person-workspace"></i>
                            </div>
                            <div>
                                <h6 class="text-muted font-semibold stat-title mb-1">Sedang di Lab</h6>
                                <h4 class="font-extrabold stat-val mb-0 dashboard-stat-number text-success">
                                    {{ $sedang_di_lab_kalab }}</h4>
                                <small class="text-muted" style="font-size: 0.72rem;">Sedang beraktivitas</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3 col-md-6 mb-3">
                <div class="card mb-0 h-100 dashboard-stat-card">
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-3">
                            <div class="dashboard-stat-icon icon-bg-green">
                                <i class="bi bi-check-circle-fill"></i>
                            </div>
                            <div>
                                <h6 class="text-muted font-semibold stat-title mb-1">Peminjaman Selesai</h6>
                                <h4 class="font-extrabold stat-val mb-0 dashboard-stat-number">{{ $selesai_kalab }}</h4>
                                <small class="text-muted" style="font-size: 0.72rem;">Selesai digunakan</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3 col-md-6 mb-3">
                <div class="card mb-0 h-100 dashboard-stat-card">
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-3">
                            <div class="dashboard-stat-icon icon-bg-red">
                                <i class="bi bi-x-circle-fill"></i>
                            </div>
                            <div>
                                <h6 class="text-muted font-semibold stat-title mb-1">Peminjaman Ditolak</h6>
                                <h4 class="font-extrabold stat-val mb-0 dashboard-stat-number">{{ $tolak_kalab }}</h4>
                                <small class="text-muted" style="font-size: 0.72rem;">Permohonan tidak lolos</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ===== BARIS GRAFIK & VISUALISASI LAB ===== --}}
        <section class="row mb-4">
            {{-- Grafik 1: Tren Peminjaman Lab (6 Bulan Terakhir) --}}
            <div class="col-12 col-lg-8 mb-3 mb-lg-0">
                <div class="card mb-0 h-100 dashboard-section-card">
                    <div class="card-header d-flex align-items-center justify-content-between pt-3 pb-2">
                        <div>
                            <h5 class="card-title fs-6 fs-sm-5 mb-0 d-flex align-items-center">
                                <i class="bi bi-graph-up-arrow text-primary me-2"></i>Tren Peminjaman Lab Anda
                            </h5>
                            <small class="text-muted">Aktivitas peminjaman selama 6 bulan terakhir</small>
                        </div>
                        <span class="badge bg-light-primary text-primary fw-semibold px-2 py-1">
                            Total: {{ $total_peminjaman_by_kalab }} Pengajuan
                        </span>
                    </div>
                    <div class="card-body pt-2">
                        <div id="chart-tren-peminjaman-kalab"></div>
                    </div>
                </div>
            </div>

            {{-- Grafik 2: Komposisi Status Peminjaman (Donut Chart) --}}
            <div class="col-12 col-lg-4">
                <div class="card mb-0 h-100 dashboard-section-card">
                    <div class="card-header pt-3 pb-2">
                        <h5 class="card-title fs-6 fs-sm-5 mb-0 d-flex align-items-center">
                            <i class="bi bi-pie-chart-fill text-info me-2"></i>Status Peminjaman Lab
                        </h5>
                        <small class="text-muted">Distribusi status permohonan</small>
                    </div>
                    <div class="card-body d-flex flex-column justify-content-center pt-2">
                        @if ($total_peminjaman_by_kalab > 0)
                            <div id="chart-status-peminjaman-kalab"></div>
                        @else
                            <div class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary opacity-50"></i>
                                <p class="mb-0 small">Belum ada data peminjaman di lab Anda</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        {{-- ===== BARIS 2: DETAIL LAB ANDA + PENGAJUAN TERBARU ===== --}}
        <section class="row">
            {{-- Informasi Detail Laboratorium yang Dikelola --}}
            <div class="col-12 col-lg-5 mb-3">
                <div class="card mb-0 h-100 dashboard-section-card">
                    <div class="card-header pt-3 pb-2">
                        <h5 class="card-title fs-6 fs-sm-5 mb-0 d-flex align-items-center">
                            <i class="bi bi-building text-teal me-2"></i>Laboratorium yang Anda Kelola
                        </h5>
                        <small class="text-muted">Informasi teknis & pendamping lab</small>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                                <thead class="table-light">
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
                                            // Hitung mahasiswa yang sedang ada di dalam lab ini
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
                                                <span class="badge bg-light-secondary text-secondary"
                                                    style="font-size: 0.7rem;">{{ $lm->lab->kode_lab ?? '-' }}</span>
                                            </td>
                                            <td><small class="text-muted">{{ $lm->lab->lokasi ?? '-' }}</small></td>
                                            <td>
                                                <small
                                                    class="fw-medium text-dark">{{ $lm->plp->full_name ?? '-' }}</small>
                                                @if (!empty($lm->plp->nip))
                                                    <br><small class="text-muted" style="font-size: 0.72rem;">NIP.
                                                        {{ $lm->plp->nip }}</small>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($mhs_di_lab_ini > 0)
                                                    <span class="badge bg-info text-white">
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
                                                <i class="bi bi-exclamation-circle fs-3 d-block text-warning mb-2"></i>
                                                Akun Anda belum terdaftar sebagai Kepala Lab pada data laboratorium.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Pengajuan Terbaru di Lab Kalab --}}
            <div class="col-12 col-lg-7 mb-3">
                <div class="card mb-0 h-100 dashboard-section-card">
                    <div class="card-header d-flex justify-content-between align-items-center pt-3 pb-2">
                        <div>
                            <h5 class="card-title fs-6 fs-sm-5 mb-0 d-flex align-items-center">
                                <i class="bi bi-clock-history text-primary me-2"></i>Pengajuan Terbaru di Lab Anda
                            </h5>
                            <small class="text-muted">Daftar permohonan terkini untuk lab tanggung jawab Anda</small>
                        </div>
                        <a href="{{ route('approval.index') }}" class="btn btn-sm btn-primary rounded-pill px-3">Kelola
                            Semua</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                                <thead class="table-light">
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
                                            <td>
                                                <small class="fw-medium">{{ $item->lab->nama_lab ?? '-' }}</small>
                                            </td>
                                            <td>
                                                <small>{{ $item->waktu_mulai ? $item->waktu_mulai->format('d/m/Y') : '-' }}</small><br>
                                                <small
                                                    class="text-muted">{{ $item->waktu_mulai ? $item->waktu_mulai->format('H:i') : '' }}
                                                    - {{ $item->waktu_selesai ? $item->waktu_selesai->format('H:i') : '' }}
                                                    WIB</small>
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
                                                <i class="bi bi-inbox fs-3 d-block text-secondary opacity-50 mb-2"></i>
                                                Belum ada pengajuan peminjaman untuk lab Anda.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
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
            // ==========================================
            // 1. Grafik Tren Peminjaman Lab (Area Chart)
            // ==========================================
            const trenLabels = @json($tren_kalab_labels ?? []);
            const trenData = @json($tren_kalab_data ?? []);

            const optionsTren = {
                series: [{
                    name: 'Pengajuan Peminjaman',
                    data: trenData
                }],
                chart: {
                    type: 'area',
                    height: 270,
                    toolbar: {
                        show: false
                    },
                    fontFamily: 'inherit'
                },
                colors: ['#435ebe'],
                stroke: {
                    curve: 'smooth',
                    width: 3
                },
                fill: {
                    type: 'gradient',
                    gradient: {
                        shadeIntensity: 1,
                        opacityFrom: 0.45,
                        opacityTo: 0.05,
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
                            colors: '#6c757d',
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
                            colors: '#6c757d',
                            fontSize: '11px'
                        }
                    }
                },
                tooltip: {
                    y: {
                        formatter: val => val + ' Pengajuan'
                    }
                },
                grid: {
                    borderColor: '#eef2f6',
                    strokeDashArray: 4
                }
            };

            const chartTren = new ApexCharts(document.querySelector('#chart-tren-peminjaman-kalab'), optionsTren);
            chartTren.render();

            // ==========================================
            // 2. Grafik Komposisi Status (Donut Chart)
            // ==========================================
            @if ($total_peminjaman_by_kalab > 0)
                const statusLabels = @json($status_kalab_chart['labels'] ?? []);
                const statusSeries = @json($status_kalab_chart['series'] ?? []);

                const optionsStatus = {
                    series: statusSeries,
                    labels: statusLabels,
                    chart: {
                        type: 'donut',
                        height: 250,
                        toolbar: {
                            show: false
                        },
                        fontFamily: 'inherit'
                    },
                    colors: ['#198754', '#ff9f43', '#dc3545', '#6c757d'],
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
                                        formatter: val => val
                                    },
                                    total: {
                                        show: true,
                                        showAlways: false,
                                        label: 'Total',
                                        fontSize: '12px',
                                        fontWeight: 600,
                                        formatter: w => {
                                            return w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                                        }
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
                        markers: {
                            radius: 12
                        }
                    },
                    tooltip: {
                        y: {
                            formatter: val => val + ' Pengajuan'
                        }
                    }
                };

                const chartStatus = new ApexCharts(document.querySelector('#chart-status-peminjaman-kalab'), optionsStatus);
                chartStatus.render();
            @endif
        @endif
    </script>
@endsection
