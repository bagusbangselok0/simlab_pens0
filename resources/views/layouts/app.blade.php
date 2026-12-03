<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title }}</title>
    <link rel="shortcut icon" href="{{ asset('images/logo/SIMLAB_logo1.png') }}" type="image/x-icon" />
    <link rel="shortcut icon" href="{{ asset('images/logo/SIMLAB_logo1.png') }}" type="image/png" />
    @include('layouts.styles')
    @yield('styles')

    @php
        $globalDefaultMode = \App\Models\Setting::get(\App\Models\Setting::THEME_DEFAULT_MODE, 'global', 'light');
        $globalAccentColor = \App\Models\Setting::get(\App\Models\Setting::THEME_ACCENT_COLOR, 'global', '#435ebe');
        $globalSidebarDefault = \App\Models\Setting::get(
            \App\Models\Setting::THEME_SIDEBAR_DEFAULT,
            'global',
            'expanded',
        );
        $vapidPublicKey = (string) \App\Models\Setting::get(
            \App\Models\Setting::VAPID_PUBLIC_KEY,
            'global',
            (string) config('services.vapid.public_key', ''),
        );

        if (!in_array($globalDefaultMode, ['light', 'dark', 'system'], true)) {
            $globalDefaultMode = 'light';
        }
        if (!is_string($globalAccentColor) || !preg_match('/^#[0-9a-fA-F]{6}$/', $globalAccentColor)) {
            $globalAccentColor = '#435ebe';
        }

        $cleanHex = ltrim($globalAccentColor, '#');
        if (strlen($cleanHex) === 6) {
            $r = hexdec(substr($cleanHex, 0, 2));
            $g = hexdec(substr($cleanHex, 2, 2));
            $b = hexdec(substr($cleanHex, 4, 2));
        } else {
            $r = 67;
            $g = 94;
            $b = 190;
        }
    @endphp

    <style id="dynamic-accent-style">
        :root,
        :root[data-bs-theme="light"],
        :root[data-bs-theme="dark"],
        html,
        html[data-bs-theme="light"],
        html[data-bs-theme="dark"],
        body {
            --bs-primary: {{ $globalAccentColor }};
            --bs-primary-rgb: {{ $r }}, {{ $g }}, {{ $b }};
            --bs-link-color: {{ $globalAccentColor }};
            --bs-link-hover-color: {{ $globalAccentColor }};
        }

        .btn-primary {
            --bs-btn-bg: {{ $globalAccentColor }} !important;
            --bs-btn-border-color: {{ $globalAccentColor }} !important;
            --bs-btn-hover-bg: {{ $globalAccentColor }} !important;
            --bs-btn-hover-border-color: {{ $globalAccentColor }} !important;
            --bs-btn-active-bg: {{ $globalAccentColor }} !important;
            --bs-btn-active-border-color: {{ $globalAccentColor }} !important;
            --bs-btn-disabled-bg: {{ $globalAccentColor }} !important;
            --bs-btn-disabled-border-color: {{ $globalAccentColor }} !important;
            background-color: {{ $globalAccentColor }} !important;
            border-color: {{ $globalAccentColor }} !important;
            color: #ffffff !important;
        }

        .btn-primary:hover,
        .btn-primary:focus,
        .btn-primary:active {
            filter: brightness(0.92);
        }

        .btn-outline-primary {
            --bs-btn-color: {{ $globalAccentColor }} !important;
            --bs-btn-border-color: {{ $globalAccentColor }} !important;
            --bs-btn-hover-bg: {{ $globalAccentColor }} !important;
            --bs-btn-hover-border-color: {{ $globalAccentColor }} !important;
            --bs-btn-active-bg: {{ $globalAccentColor }} !important;
            --bs-btn-active-border-color: {{ $globalAccentColor }} !important;
            color: {{ $globalAccentColor }} !important;
            border-color: {{ $globalAccentColor }} !important;
        }

        .btn-outline-primary:hover,
        .btn-outline-primary:active,
        .btn-check:checked+.btn-outline-primary {
            background-color: {{ $globalAccentColor }} !important;
            border-color: {{ $globalAccentColor }} !important;
            color: #ffffff !important;
        }

        .sidebar-wrapper .menu .sidebar-item.active>.sidebar-link {
            background-color: {{ $globalAccentColor }} !important;
            color: #ffffff !important;
        }

        .sidebar-wrapper .menu .sidebar-item.active>.sidebar-link i,
        .sidebar-wrapper .menu .sidebar-item.active>.sidebar-link svg {
            color: #ffffff !important;
            fill: #ffffff !important;
        }

        .sidebar-wrapper .menu .submenu .submenu-item.active>a,
        .sidebar-wrapper .menu .submenu .submenu-item.active>.submenu-link,
        .submenu-item.active>a,
        .submenu-item.active>.submenu-link,
        html[data-bs-theme=dark] .sidebar-wrapper .menu .submenu .submenu-item.active>a,
        html[data-bs-theme=dark] .sidebar-wrapper .menu .submenu .submenu-item.active>.submenu-link {
            color: {{ $globalAccentColor }} !important;
            font-weight: 700 !important;
        }

        .sidebar-wrapper .menu .submenu .submenu-item a:hover,
        .sidebar-wrapper .menu .submenu .submenu-item .submenu-link:hover {
            color: {{ $globalAccentColor }} !important;
        }

        .nav-pills .nav-link.active,
        .nav-pills .show>.nav-link {
            background-color: {{ $globalAccentColor }} !important;
            color: #ffffff !important;
        }

        .badge.bg-primary,
        .bg-primary {
            background-color: {{ $globalAccentColor }} !important;
            color: #ffffff !important;
        }

        .text-primary,
        a.text-primary {
            color: {{ $globalAccentColor }} !important;
        }

        .border-primary {
            border-color: {{ $globalAccentColor }} !important;
        }

        .form-check-input:checked,
        .form-switch .form-check-input:checked,
        .sidebar-wrapper .sidebar-header .theme-toggle .form-check-input:checked {
            background-color: {{ $globalAccentColor }} !important;
            border-color: {{ $globalAccentColor }} !important;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: {{ $globalAccentColor }} !important;
            box-shadow: 0 0 0 0.25rem rgba({{ $r }}, {{ $g }}, {{ $b }}, 0.25) !important;
        }

        .page-item.active .page-link {
            background-color: {{ $globalAccentColor }} !important;
            border-color: {{ $globalAccentColor }} !important;
            color: #ffffff !important;
        }
    </style>
    <style id="simlab-layout-style">
        .app-header-title {
            line-height: 1.25;
        }

        .burger-btn {
            flex-shrink: 0;
        }

        .app-notif-dropdown {
            width: 360px;
            max-width: calc(100vw - 24px);
            max-height: 420px;
            overflow-y: auto;
            border-radius: 12px;
        }

        .scroll-cue-wrapper {
            position: relative;
        }

        .scroll-cue-chevron {
            display: none;
        }

        /* Compact Modern Auto-Breadcrumb */
        .simlab-breadcrumb-nav {
            min-width: 0;
        }

        .simlab-breadcrumb {
            display: inline-flex;
            align-items: center;
            flex-wrap: nowrap;
            max-width: 100%;
            list-style: none;
            padding: 0.28rem 0.65rem;
            margin: 0;
            gap: 0.35rem;
            font-size: 0.79rem;
            line-height: 1.3;
            background-color: rgba(255, 255, 255, 0.72);
            border: 1px solid rgba(148, 163, 184, 0.24);
            border-radius: 999px;
            overflow-x: auto;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        .simlab-breadcrumb::-webkit-scrollbar {
            display: none;
        }

        .scroll-cue-chevron .bi,
        .simlab-breadcrumb .bi {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 1em;
            height: 1em;
            line-height: 1;
        }

        .scroll-cue-chevron .bi::before,
        .simlab-breadcrumb .bi::before {
            display: block;
            line-height: 1;
            vertical-align: 0 !important;
        }

        .simlab-bc-item {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            min-width: 0;
            flex-shrink: 0;
        }

        .simlab-bc-item.is-current {
            flex-shrink: 1;
        }

        .simlab-bc-sep {
            font-size: 0.65rem;
            color: #94a3b8;
            flex-shrink: 0;
        }

        .simlab-bc-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.32rem;
            color: #64748b;
            text-decoration: none;
            padding: 0.14rem 0.38rem;
            border-radius: 999px;
            font-weight: 500;
            line-height: 1.2;
            transition: color 0.15s ease, background-color 0.15s ease;
            white-space: nowrap;
        }

        .simlab-bc-link:hover {
            color: var(--bs-primary, #435ebe);
            background-color: rgba(var(--bs-primary-rgb), 0.1);
        }

        .simlab-bc-home i {
            font-size: 0.84rem;
            color: var(--bs-primary, #435ebe);
        }

        .simlab-bc-group {
            display: inline-flex;
            align-items: center;
            color: #64748b;
            font-weight: 500;
            line-height: 1.2;
            padding: 0.14rem 0.2rem;
            white-space: nowrap;
        }

        .simlab-bc-current {
            display: inline-block;
            vertical-align: middle;
            color: #1e293b;
            font-weight: 600;
            line-height: 1.2;
            padding: 0.14rem 0.25rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 340px;
        }

        html[data-bs-theme="dark"] .simlab-breadcrumb {
            background-color: rgba(30, 30, 45, 0.85);
            border-color: rgba(255, 255, 255, 0.09);
        }

        html[data-bs-theme="dark"] .simlab-bc-sep {
            color: #64748b;
        }

        html[data-bs-theme="dark"] .simlab-bc-link {
            color: #94a3b8;
        }

        html[data-bs-theme="dark"] .simlab-bc-link:hover {
            color: #f1f5f9;
            background-color: rgba(255, 255, 255, 0.08);
        }

        html[data-bs-theme="dark"] .simlab-bc-home i {
            color: #93c5fd;
        }

        html[data-bs-theme="dark"] .simlab-bc-group {
            color: #94a3b8;
        }

        html[data-bs-theme="dark"] .simlab-bc-current {
            color: #f1f5f9;
        }

        /* Refined Unified Sidebar & Avatar Styling */
        .avatar img {
            object-fit: cover;
        }

        .sidebar-backdrop {
            background-color: rgba(15, 23, 42, 0.48) !important;
            backdrop-filter: blur(2px);
        }

        .sidebar-wrapper {
            background-color: #ffffff;
            border-right: 1px solid rgba(15, 23, 42, 0.08);
            box-shadow: 2px 0 14px rgba(15, 23, 42, 0.03);
        }

        html[data-bs-theme="dark"] .sidebar-wrapper {
            background-color: #1b1e2c !important;
            border-right: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: none;
        }

        .sidebar-wrapper .sidebar-header {
            padding: 1.15rem 1rem 0.75rem !important;
            font-size: 1rem;
        }

        .sidebar-wrapper .sidebar-header img.simlab-sidebar-logo {
            height: 48px !important;
            width: auto !important;
            max-width: 172px !important;
            object-fit: contain;
            object-position: left center;
            display: block;
            transition: filter 0.2s ease;
        }

        @media (max-width: 1199.98px) {
            .sidebar-wrapper .sidebar-header img.simlab-sidebar-logo {
                height: 39px !important;
                max-width: 138px !important;
            }
        }

        html[data-bs-theme="dark"] .sidebar-wrapper .sidebar-header img.simlab-sidebar-logo {
            filter: brightness(1.28) contrast(1.05);
        }

        .sidebar-wrapper .sidebar-header .sidebar-toggler.x {
            position: static !important;
            top: auto !important;
            right: auto !important;
        }

        .simlab-sidebar-close {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            border: 1px solid rgba(15, 23, 42, 0.1);
            background-color: #f8fafc;
            color: #475569;
            font-size: 0.95rem;
            text-decoration: none;
            transition: background-color 0.18s ease, color 0.18s ease, border-color 0.18s ease;
        }

        .simlab-sidebar-close:hover {
            background-color: #fee2e2;
            border-color: rgba(220, 38, 38, 0.25);
            color: #dc2626;
        }

        .simlab-sidebar-close .bi::before {
            vertical-align: 0 !important;
            line-height: 1;
        }

        html[data-bs-theme="dark"] .simlab-sidebar-close {
            background-color: rgba(255, 255, 255, 0.05);
            border-color: rgba(255, 255, 255, 0.12);
            color: #cbd5e1;
        }

        html[data-bs-theme="dark"] .simlab-sidebar-close:hover {
            background-color: rgba(239, 68, 68, 0.18);
            border-color: rgba(248, 113, 113, 0.35);
            color: #fca5a5;
        }

        .simlab-sidebar-profile {
            display: flex;
            align-items: center;
            gap: 0.7rem;
            margin: 0.15rem 1rem 0.45rem;
            padding: 0.65rem 0.78rem;
            border-radius: 12px;
            background-color: #f8fafc;
            border: 1px solid rgba(15, 23, 42, 0.08);
            text-decoration: none;
            color: inherit;
            transition: background-color 0.18s ease, border-color 0.18s ease, transform 0.18s ease;
        }

        .simlab-sidebar-profile:hover {
            background-color: #f1f5f9;
            border-color: rgba(var(--bs-primary-rgb), 0.35);
            color: inherit;
        }

        .simlab-sidebar-profile.is-active {
            border-color: rgba(var(--bs-primary-rgb), 0.5);
            background-color: rgba(var(--bs-primary-rgb), 0.07);
        }

        html[data-bs-theme="dark"] .simlab-sidebar-profile {
            background-color: rgba(255, 255, 255, 0.03);
            border-color: rgba(255, 255, 255, 0.08);
        }

        html[data-bs-theme="dark"] .simlab-sidebar-profile:hover {
            background-color: rgba(255, 255, 255, 0.06);
            border-color: rgba(129, 140, 248, 0.38);
        }

        html[data-bs-theme="dark"] .simlab-sidebar-profile.is-active {
            background-color: rgba(var(--bs-primary-rgb), 0.16);
            border-color: rgba(129, 140, 248, 0.48);
        }

        .simlab-sidebar-avatar {
            width: 38px;
            height: 38px;
            min-width: 38px;
            border-radius: 50%;
            object-fit: cover;
            border: 1.5px solid rgba(var(--bs-primary-rgb), 0.25);
        }

        .simlab-sidebar-name {
            font-size: 0.85rem;
            font-weight: 700;
            color: #1e293b;
            line-height: 1.25;
        }

        .simlab-sidebar-role {
            font-size: 0.72rem;
            color: #64748b;
            line-height: 1.25;
        }

        .simlab-sidebar-chevron {
            font-size: 0.75rem;
            color: #94a3b8;
            flex-shrink: 0;
        }

        html[data-bs-theme="dark"] .simlab-sidebar-name {
            color: #f1f5f9;
        }

        html[data-bs-theme="dark"] .simlab-sidebar-role {
            color: #94a3b8;
        }

        .sidebar-wrapper .menu {
            margin-top: 0.5rem !important;
            padding: 0 1rem 1.75rem !important;
        }

        .sidebar-wrapper .menu .sidebar-title {
            font-size: 0.68rem !important;
            font-weight: 700 !important;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            color: #94a3b8 !important;
            margin: 1.1rem 0 0.38rem !important;
            padding: 0 0.85rem !important;
        }

        .sidebar-wrapper .menu .sidebar-title:first-child {
            margin-top: 0.45rem !important;
        }

        .sidebar-wrapper .menu .sidebar-item {
            margin-top: 0.22rem !important;
        }

        .sidebar-wrapper .menu .sidebar-link {
            padding: 0.62rem 0.85rem !important;
            border-radius: 10px !important;
            font-size: 0.88rem !important;
            font-weight: 600;
            gap: 0.72rem;
            transition: background-color 0.18s ease, color 0.18s ease !important;
        }

        .sidebar-wrapper .menu .sidebar-link span {
            margin-left: 0 !important;
        }

        .sidebar-wrapper .menu .sidebar-link i {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 1.15rem;
            height: 1.15rem;
            font-size: 1.02rem;
            line-height: 1;
            flex-shrink: 0;
        }

        .sidebar-wrapper .menu .sidebar-link i::before {
            vertical-align: 0 !important;
            line-height: 1;
        }

        html[data-bs-theme="dark"] .sidebar-wrapper .menu .sidebar-link {
            color: #cbd5e1;
        }

        html[data-bs-theme="dark"] .sidebar-wrapper .menu .sidebar-link i {
            color: #94a3b8;
        }

        html[data-bs-theme="dark"] .sidebar-wrapper .menu .sidebar-link:hover {
            background-color: rgba(255, 255, 255, 0.055) !important;
            color: #f8fafc;
        }

        html[data-bs-theme="dark"] .sidebar-wrapper .menu .sidebar-link:hover i {
            color: #e2e8f0;
        }

        .sidebar-wrapper .menu .sidebar-link .simlab-nav-badge {
            margin-left: auto !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 20px;
            height: 20px;
            padding: 0 0.42rem;
            border-radius: 999px;
            font-size: 0.68rem;
            font-weight: 700;
            line-height: 1;
            flex-shrink: 0;
        }

        .sidebar-wrapper .menu .sidebar-link .simlab-nav-badge.is-sub {
            margin-right: 1.3rem;
        }

        .simlab-nav-badge.is-warning {
            background-color: #fef3c7;
            color: #b45309;
            border: 1px solid rgba(217, 119, 6, 0.25);
        }

        .simlab-nav-badge.is-danger {
            background-color: #fee2e2;
            color: #dc2626;
            border: 1px solid rgba(220, 38, 38, 0.25);
        }

        html[data-bs-theme="dark"] .simlab-nav-badge.is-warning {
            background-color: rgba(245, 158, 11, 0.18);
            color: #fbbf24;
            border-color: rgba(251, 191, 36, 0.32);
        }

        html[data-bs-theme="dark"] .simlab-nav-badge.is-danger {
            background-color: rgba(239, 68, 68, 0.2);
            color: #f87171;
            border-color: rgba(248, 113, 113, 0.34);
        }

        .sidebar-wrapper .menu .sidebar-item.active>.sidebar-link .simlab-nav-badge {
            background-color: rgba(255, 255, 255, 0.22) !important;
            color: #ffffff !important;
            border-color: rgba(255, 255, 255, 0.35) !important;
        }

        .simlab-sub-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 18px;
            height: 18px;
            padding: 0 0.38rem;
            border-radius: 999px;
            font-size: 0.66rem;
            font-weight: 700;
            background-color: rgba(245, 158, 11, 0.16);
            color: #d97706;
        }

        html[data-bs-theme="dark"] .simlab-sub-badge {
            background-color: rgba(245, 158, 11, 0.2);
            color: #fbbf24;
        }

        .simlab-header-user {
            text-decoration: none;
            color: inherit;
            padding: 0.25rem 0.5rem;
            border-radius: 10px;
            transition: background-color 0.15s ease;
        }

        .simlab-header-user:hover {
            background-color: rgba(var(--bs-primary-rgb), 0.08);
            color: inherit;
        }

        html[data-bs-theme="dark"] .simlab-header-user:hover {
            background-color: rgba(255, 255, 255, 0.06);
        }

        @media (max-width: 767.98px) {
            .app-header-title {
                font-size: 1.15rem;
            }

            .scroll-cue-wrapper.has-scroll-right:not(.has-scroll-left) .scroll-cue-list {
                -webkit-mask-image: linear-gradient(to right, #000 calc(100% - 32px), transparent 100%);
                mask-image: linear-gradient(to right, #000 calc(100% - 32px), transparent 100%);
            }

            .scroll-cue-wrapper.has-scroll-left:not(.has-scroll-right) .scroll-cue-list {
                -webkit-mask-image: linear-gradient(to right, transparent 0, #000 24px);
                mask-image: linear-gradient(to right, transparent 0, #000 24px);
            }

            .scroll-cue-wrapper.has-scroll-left.has-scroll-right .scroll-cue-list {
                -webkit-mask-image: linear-gradient(to right, transparent 0, #000 24px, #000 calc(100% - 32px), transparent 100%);
                mask-image: linear-gradient(to right, transparent 0, #000 24px, #000 calc(100% - 32px), transparent 100%);
            }

            .scroll-cue-wrapper.has-scroll-right .scroll-cue-chevron {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                position: absolute;
                right: 0;
                top: calc(50% - 2px);
                transform: translateY(-50%);
                width: 24px;
                height: 24px;
                border-radius: 999px;
                background-color: var(--bs-body-bg, #ffffff);
                color: var(--bs-primary, #435ebe);
                border: 1px solid var(--bs-border-color, #dee2e6);
                box-shadow: 0 2px 6px rgba(0, 0, 0, 0.12);
                font-size: 0.75rem;
                z-index: 2;
                cursor: pointer;
            }
        }

        @media (max-width: 575.98px) {
            .app-header-title {
                font-size: 1.05rem;
            }

            .simlab-breadcrumb {
                font-size: 0.74rem;
                padding: 0.22rem 0.55rem;
                gap: 0.28rem;
            }

            .simlab-bc-item {
                gap: 0.28rem;
            }

            .simlab-bc-current {
                max-width: 190px;
            }

            #notificationRecommendationPrompt {
                left: 12px !important;
                right: 12px !important;
                bottom: 12px !important;
                max-width: none !important;
            }
        }
    </style>
</head>

<body>
    <script>
        (function() {
            const defaultMode = "{{ $globalDefaultMode }}";
            let storedTheme = localStorage.getItem('theme');
            let activeTheme = storedTheme;

            if (!activeTheme) {
                if (defaultMode === 'system') {
                    activeTheme = (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) ?
                        'dark' : 'light';
                } else {
                    activeTheme = defaultMode;
                }
            }

            document.documentElement.setAttribute('data-bs-theme', activeTheme);
            if (document.body) {
                document.body.classList.remove('dark', 'light', 'theme-dark', 'theme-light');
                document.body.classList.add(activeTheme);
            }
        })();
    </script>
    <script src="{{ asset('mazer/static/js/initTheme.js') }}"></script>
    @include('layouts.loading')

    <div id="app">
        @include('layouts.sidebar')
        <div id="main">
            <header class="mb-3">
                <div class="d-flex justify-content-between align-items-center gap-2">
                    <div class="d-flex align-items-center" style="min-width: 0;">
                        <a href="#"
                            class="burger-btn d-block {{ ($globalSidebarDefault ?? 'expanded') === 'collapsed' ? '' : 'd-xl-none' }}">
                            <i class="bi bi-justify fs-3"></i>
                        </a>
                        <h3 class="mb-0 ms-2 ms-sm-3 app-header-title text-truncate" title="{{ $title }}">
                            {{ $title }}</h3>
                    </div>

                    <div class="d-flex align-items-center gap-2 gap-sm-3 flex-shrink-0">
                        {{-- Notification Bell --}}
                        <div class="dropdown" id="notificationDropdown">
                            <a href="#" class="position-relative" data-bs-toggle="dropdown" aria-expanded="false"
                                id="notificationBell">
                                <i class="bi bi-bell fs-4"></i>
                                <span
                                    class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger d-none"
                                    id="notificationBadge" style="font-size: 0.65rem;">
                                    0
                                </span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end shadow-lg p-0 app-notif-dropdown">
                                <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom">
                                    <h6 class="mb-0 fw-bold">Notifikasi</h6>
                                    <button class="btn btn-sm btn-link text-decoration-none p-0" id="markAllReadBtn"
                                        style="font-size: 0.8rem;">
                                        Tandai semua dibaca
                                    </button>
                                </div>
                                <div id="notificationList">
                                    <div
                                        class="d-flex flex-column align-items-center justify-content-center text-center py-4 px-3">
                                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-2"
                                            style="width:56px; height:56px; background: rgba(79,70,229,0.06); color:#4f46e5;">
                                            <i class="bi bi-bell-slash fs-4"></i>
                                        </div>
                                        <h6 class="mb-1 fw-semibold">Belum ada notifikasi terbaru</h6>
                                        <p class="mb-0 small text-muted">Notifikasi terbaru akan muncul di sini.</p>
                                    </div>
                                </div>
                                <div class="border-top text-center py-2">
                                    <a href="{{ route('notifications.index') }}"
                                        class="text-decoration-none small fw-semibold">
                                        Lihat Semua Notifikasi
                                    </a>
                                </div>
                            </div>
                        </div>

                        {{-- Push Notification Toggle --}}
                        <button id="pushToggleBtn" class="btn btn-sm d-flex align-items-center gap-1"
                            title="Toggle Notifikasi Push"
                            style="font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; border: 1.5px solid #ccc; background: transparent; transition: all 0.2s;">
                            <i class="bi bi-bell-slash" id="pushToggleIcon"
                                style="font-size: 1rem; display: inline-flex; align-items: center; justify-content: center; line-height: 1;"></i>
                            <span id="pushToggleLabel" class="d-none d-md-inline">Push</span>
                        </button>

                        {{-- Desktop User Profile Link --}}
                        <a href="{{ route('profile.index') }}"
                            class="d-none d-xl-flex align-items-center gap-2 simlab-header-user"
                            title="Buka Profil & TTD">
                            <div class="user-img d-flex align-items-center">
                                <div class="avatar avatar-md">
                                    <img src="{{ Auth::user()->photo_url }}" alt="Profile Photo">
                                </div>
                            </div>
                            <div class="profile-text">
                                <h6 class="mb-0" style="font-size: 0.88rem;">
                                    {{ Auth::user()->nama_asli ?? 'User' }}</h6>
                                <small class="text-muted" style="font-size: 0.74rem;">
                                    {{ Auth::user()->isKalab() && Auth::user()->role_id !== 1 ? 'Kepala Laboratorium' : (Auth::user()->role->nama_role ?? 'Role') }}
                                </small>
                            </div>
                        </a>

                        {{-- Mobile User Profile Dropdown --}}
                        <div class="dropdown d-xl-none">
                            <a href="#" class="d-flex align-items-center" id="mobileProfileToggle"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="avatar avatar-md">
                                    <img src="{{ Auth::user()->photo_url }}" alt="Profile Photo">
                                </div>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end shadow border-0 rounded-4 p-2"
                                style="min-width: 235px;">
                                <div class="d-flex align-items-center gap-2 px-2 py-2 mb-1">
                                    <div class="avatar avatar-md flex-shrink-0">
                                        <img src="{{ Auth::user()->photo_url }}" alt="Profile Photo">
                                    </div>
                                    <div class="min-w-0">
                                        <h6 class="mb-0 text-truncate" style="font-size: 0.88rem;">
                                            {{ Auth::user()->nama_asli ?? 'User' }}</h6>
                                        <small class="text-muted d-block text-truncate"
                                            style="font-size: 0.74rem;">
                                            {{ Auth::user()->isKalab() && Auth::user()->role_id !== 1 ? 'Kepala Laboratorium' : (Auth::user()->role->nama_role ?? 'Role') }}
                                        </small>
                                    </div>
                                </div>
                                <hr class="dropdown-divider my-1">
                                <a href="{{ route('profile.index') }}"
                                    class="dropdown-item rounded-3 py-2 px-3 d-flex align-items-center gap-2 small fw-semibold">
                                    <i class="bi bi-person-gear text-primary"></i>
                                    <span>Profil &amp; TTD Digital</span>
                                </a>
                                <a href="{{ route('notifications.index') }}"
                                    class="dropdown-item rounded-3 py-2 px-3 d-flex align-items-center gap-2 small fw-semibold">
                                    <i class="bi bi-bell text-primary"></i>
                                    <span>Semua Notifikasi</span>
                                </a>
                                <hr class="dropdown-divider my-1">
                                <form method="POST" action="{{ route('logout') }}" class="px-1 pt-1">
                                    @csrf
                                    <button type="submit"
                                        class="btn btn-outline-danger btn-sm w-100 rounded-3 fw-semibold">
                                        <i class="bi bi-box-arrow-right me-1"></i>Logout
                                    </button>
                                </form>
                            </div>
                        </div>

                        {{-- Desktop Logout Button --}}
                        <form method="POST" action="{{ route('logout') }}" class="d-none d-xl-block mb-0">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-sm">Logout</button>
                        </form>
                    </div>
                </div>
                @include('layouts.breadcrumb')
            </header>
            <div class="page-content">
                @yield('content')
            </div>
            @include('layouts.footer')
        </div>
    </div>

    @include('layouts.scripts')
    <script>
        (function() {
            const sidebar = document.getElementById('sidebar');
            if (!sidebar) return;

            function enforceInitialSidebarState() {
                if (window.innerWidth < 1200) {
                    sidebar.classList.remove('active', 'sidebar-desktop');
                    return;
                }
                if (sidebar.dataset.desktopDefault === 'collapsed') {
                    sidebar.classList.remove('active');
                    sidebar.classList.add('inactive');
                }
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', enforceInitialSidebarState);
            } else {
                enforceInitialSidebarState();
            }

            function initScrollCueWrappers() {
                document.querySelectorAll('.scroll-cue-wrapper').forEach(function(wrapper) {
                    const list = wrapper.querySelector('.scroll-cue-list');
                    if (!list) return;

                    function updateCue() {
                        if (window.innerWidth >= 768) {
                            wrapper.classList.remove('has-scroll-left', 'has-scroll-right');
                            return;
                        }
                        const maxScroll = list.scrollWidth - list.clientWidth;
                        wrapper.classList.toggle('has-scroll-left', list.scrollLeft > 6);
                        wrapper.classList.toggle('has-scroll-right', maxScroll - list.scrollLeft > 6);
                    }

                    list.addEventListener('scroll', updateCue, {
                        passive: true
                    });
                    window.addEventListener('resize', updateCue);

                    const chevron = wrapper.querySelector('.scroll-cue-chevron');
                    if (chevron) {
                        chevron.addEventListener('click', function() {
                            list.scrollBy({
                                left: 150,
                                behavior: 'smooth'
                            });
                        });
                    }

                    updateCue();
                    setTimeout(updateCue, 150);
                });
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initScrollCueWrappers);
            } else {
                initScrollCueWrappers();
            }
        })();
    </script>
    @yield('scripts')
    @stack('scripts')

    {{-- Notification AJAX Script --}}
    <script>
        $(document).ready(function() {
            function escapeHtml(str) {
                return String(str ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            function loadNotifications() {
                $.ajax({
                    url: '{{ route('notifications.unread') }}',
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            let badge = $('#notificationBadge');
                            let list = $('#notificationList');

                            // Update badge
                            if (response.count > 0) {
                                badge.text(response.count > 99 ? '99+' : response.count);
                                badge.removeClass('d-none');
                            } else {
                                badge.addClass('d-none');
                            }

                            // Update notification list
                            if (response.notifications.length > 0) {
                                let html = '';
                                response.notifications.forEach(function(notif) {
                                    const safeId = encodeURIComponent(notif.id ?? '');
                                    const safeIconColor = escapeHtml(notif.icon_color ??
                                        'primary');
                                    const safeIcon = escapeHtml(notif.icon ?? 'bi-bell');
                                    const safeTitle = escapeHtml(notif.title ?? '');
                                    const rawMessage = String(notif.message ?? '');
                                    const shortMessage = rawMessage.length > 80 ? rawMessage
                                        .substring(0, 80) + '...' : rawMessage;
                                    const safeMessage = escapeHtml(shortMessage);
                                    const safeTimeAgo = escapeHtml(notif.time_ago ?? '');

                                    html += `
                                        <form action="/notifications/${safeId}/read" method="POST" class="notification-item-form">
                                            @csrf
                                            <button type="submit" class="dropdown-item d-flex align-items-start gap-3 px-3 py-3 border-bottom" style="white-space: normal;">
                                                <div class="flex-shrink-0">
                                                    <div class="rounded-circle d-flex align-items-center justify-content-center bg-light-${safeIconColor}" style="width: 40px; height: 40px; min-width: 40px; line-height: 1; padding: 0;">
                                                        <i class="bi ${safeIcon} text-${safeIconColor}" style="font-size: 1rem; display: inline-flex; align-items: center; justify-content: center;"></i>
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <p class="mb-0 fw-semibold" style="font-size: 0.85rem;">${safeTitle}</p>
                                                    <p class="mb-0 text-muted" style="font-size: 0.78rem;">${safeMessage}</p>
                                                    <small class="text-muted">${safeTimeAgo}</small>
                                                </div>
                                            </button>
                                        </form>
                                    `;
                                });
                                list.html(html);
                            } else {
                                list.html(`
                                    <div class="d-flex flex-column align-items-center justify-content-center text-center py-4 px-3">
                                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-2"
                                            style="width:56px; height:56px; background: rgba(79,70,229,0.06); color:#4f46e5;">
                                            <i class="bi bi-bell-slash fs-4"></i>
                                        </div>
                                        <h6 class="mb-1 fw-semibold">Belum ada notifikasi terbaru</h6>
                                        <p class="mb-0 small text-muted">Notifikasi terbaru akan muncul di sini.</p>
                                    </div>
                                `);
                            }
                        }
                    }
                });
            }

            // Load on page ready
            loadNotifications();

            // Polling setiap 30 detik
            setInterval(loadNotifications, 30000);

            // Refresh saat dropdown dibuka
            $('#notificationBell').on('click', function() {
                loadNotifications();
            });

            // Mark all as read
            $('#markAllReadBtn').on('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                $.ajax({
                    url: '{{ route('notifications.read_all') }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            loadNotifications();
                            Toastify({
                                text: response.message,
                                duration: 3000,
                                gravity: "top",
                                position: "right",
                                style: {
                                    background: "linear-gradient(to right, #00b09b, #96c93d)"
                                }
                            }).showToast();
                        }
                    }
                });
            });
        });
    </script>
    {{-- Push Notification & Browser Recommendation Prompt --}}
    <!-- Floating Notification Recommendation Card -->
    <div id="notificationRecommendationPrompt"
        class="card shadow-lg border-0 border-start border-4 border-primary position-fixed d-none"
        style="bottom: 24px; right: 24px; z-index: 9999; max-width: 380px; border-radius: 14px; box-shadow: 0 10px 30px rgba(0,0,0,0.18) !important; transition: all 0.3s ease;">
        <div class="card-body p-3">
            <div class="d-flex align-items-start gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center bg-primary text-white flex-shrink-0"
                    style="width: 44px; height: 44px;">
                    <i class="bi bi-bell-fill fs-5"></i>
                </div>
                <div class="flex-grow-1">
                    <h6 class="mb-1 fw-bold text-dark">Aktifkan Notifikasi Browser</h6>
                    <p class="mb-2 small text-muted">Dapatkan pembaruan langsung terkait status persetujuan peminjaman
                        lab & presensi harian di browser Anda.</p>
                    <div class="d-flex gap-2">
                        <button id="btnAllowNotificationNow" class="btn btn-primary btn-sm px-3 fw-semibold">
                            <i class="bi bi-bell me-1"></i> Izinkan
                        </button>
                        <button id="btnDismissNotificationPrompt" class="btn btn-light btn-sm text-muted">
                            Nanti Saja
                        </button>
                    </div>
                </div>
                <button type="button" class="btn-close ms-1 flex-shrink-0" style="font-size: 0.7rem;"
                    id="btnCloseNotificationPrompt"></button>
            </div>
        </div>
    </div>

    <script>
        (function() {
            const VAPID_PUBLIC_KEY = @json($vapidPublicKey);
            const SUBSCRIBE_URL = '{{ route('notifications.push.subscribe') }}';
            const UNSUBSCRIBE_URL = '{{ route('notifications.push.unsubscribe') }}';
            const CSRF_TOKEN = '{{ csrf_token() }}';

            const btnToggle = document.getElementById('pushToggleBtn');
            const iconToggle = document.getElementById('pushToggleIcon');
            const labelToggle = document.getElementById('pushToggleLabel');
            const promptCard = document.getElementById('notificationRecommendationPrompt');
            const btnAllow = document.getElementById('btnAllowNotificationNow');
            const btnDismiss = document.getElementById('btnDismissNotificationPrompt');
            const btnClose = document.getElementById('btnCloseNotificationPrompt');

            // ─── Helpers ──────────────────────────────────────────────────────────
            function urlBase64ToUint8Array(base64String) {
                const padding = '='.repeat((4 - base64String.length % 4) % 4);
                const base64 = (base64String + padding).replace(/-/g, '+').replace(/_/g, '/');
                const raw = window.atob(base64);
                return Uint8Array.from([...raw].map(c => c.charCodeAt(0)));
            }

            function setButtonActive(active) {
                if (!btnToggle) return;
                if (active) {
                    iconToggle.className = 'bi bi-bell-fill text-primary';
                    labelToggle.textContent = 'Push ON';
                    btnToggle.style.borderColor = '#0d6efd';
                    btnToggle.style.color = '#0d6efd';
                } else {
                    iconToggle.className = 'bi bi-bell-slash';
                    labelToggle.textContent = 'Push';
                    btnToggle.style.borderColor = '#ccc';
                    btnToggle.style.color = '';
                }
            }

            function showToast(text, bg) {
                if (typeof Toastify !== 'undefined') {
                    Toastify({
                        text: text,
                        duration: 3500,
                        gravity: "top",
                        position: "right",
                        style: {
                            background: bg
                        }
                    }).showToast();
                }
            }

            function hidePrompt() {
                if (promptCard) {
                    promptCard.classList.add('d-none');
                }
            }

            function dismissPromptFor24Hours() {
                hidePrompt();
                const expireTime = Date.now() + (24 * 60 * 60 * 1000); // 24 jam
                localStorage.setItem('notif_prompt_dismissed_until', expireTime);
            }

            async function postJson(url, data) {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    body: JSON.stringify(data),
                });
                return res.json();
            }

            // ─── Subscribe Web Push ───────────────────────────────────────────────
            async function subscribe(reg) {
                try {
                    if (VAPID_PUBLIC_KEY && VAPID_PUBLIC_KEY.length > 0) {
                        const sub = await reg.pushManager.subscribe({
                            userVisibleOnly: true,
                            applicationServerKey: urlBase64ToUint8Array(VAPID_PUBLIC_KEY),
                        });

                        const json = sub.toJSON();
                        await postJson(SUBSCRIBE_URL, {
                            endpoint: json.endpoint,
                            keys: json.keys,
                            contentEncoding: (PushManager.supportedContentEncodings || ['aesgcm'])[0],
                        });
                    }

                    setButtonActive(true);
                    hidePrompt();
                    showToast('Notifikasi browser berhasil diaktifkan!',
                        'linear-gradient(to right, #00b09b, #96c93d)');

                    // Test desktop notification feedback
                    if (Notification.permission === 'granted') {
                        new Notification('SIMLAB — Notifikasi Aktif', {
                            body: 'Anda akan menerima pemberitahuan otomatis seputar peminjaman dan presensi lab.',
                            icon: '/images/logo/SIMLAB_logo1.png'
                        });
                    }
                } catch (err) {
                    console.error('Subscription error:', err);
                    showToast('Notifikasi diaktifkan (mode standar browser).', '#0d6efd');
                    setButtonActive(true);
                    hidePrompt();
                }
            }

            // ─── Unsubscribe Web Push ─────────────────────────────────────────────
            async function unsubscribe(sub) {
                const endpoint = sub.endpoint;
                await sub.unsubscribe();
                await postJson(UNSUBSCRIBE_URL, {
                    endpoint
                });
                setButtonActive(false);
                showToast('Notifikasi push dinonaktifkan.', '#6c757d');
            }

            // ─── Request Permission & Activate ────────────────────────────────────
            async function requestAndActivateNotification(reg) {
                try {
                    const permission = await Notification.requestPermission();
                    if (permission === 'granted') {
                        await subscribe(reg);
                    } else if (permission === 'denied') {
                        hidePrompt();
                        showToast(
                            'Izin notifikasi diblokir oleh browser. Anda dapat mengaktifkannya via ikon gembok di URL.',
                            '#dc3545');
                    } else {
                        hidePrompt();
                    }
                } catch (err) {
                    console.error('Permission request error:', err);
                }
            }

            // ─── Main Init ────────────────────────────────────────────────────────
            async function init() {
                if (!('Notification' in window)) {
                    if (btnToggle) btnToggle.style.display = 'none';
                    return;
                }

                let reg = null;
                if ('serviceWorker' in navigator) {
                    try {
                        reg = await navigator.serviceWorker.register('/sw.js');
                    } catch (e) {
                        console.warn('Service Worker registration skipped:', e);
                    }
                }

                // Cek status subscription saat ini
                if (reg && 'PushManager' in window) {
                    try {
                        const currentSub = await reg.pushManager.getSubscription();
                        setButtonActive(!!currentSub || Notification.permission === 'granted');
                    } catch (e) {
                        setButtonActive(Notification.permission === 'granted');
                    }
                } else {
                    setButtonActive(Notification.permission === 'granted');
                }

                // ─── Tampilkan Rekomendasi jika Belum Diaktifkan ──────────────────
                if (Notification.permission === 'default') {
                    const dismissedUntil = localStorage.getItem('notif_prompt_dismissed_until');
                    const isDismissed = dismissedUntil && Date.now() < parseInt(dismissedUntil, 10);

                    if (!isDismissed && promptCard) {
                        // Tampilkan rekomendasi setelah delay singkat 1.5 detik
                        setTimeout(() => {
                            promptCard.classList.remove('d-none');
                        }, 1500);
                    }
                }

                // ─── Event Listener Tombol Rekomendasi ─────────────────────────────
                if (btnAllow) {
                    btnAllow.addEventListener('click', () => {
                        requestAndActivateNotification(reg);
                    });
                }

                if (btnDismiss) {
                    btnDismiss.addEventListener('click', () => {
                        dismissPromptFor24Hours();
                    });
                }

                if (btnClose) {
                    btnClose.addEventListener('click', () => {
                        dismissPromptFor24Hours();
                    });
                }

                // ─── Event Listener Tombol Navbar Toggle ──────────────────────────
                if (btnToggle) {
                    btnToggle.addEventListener('click', async () => {
                        btnToggle.disabled = true;
                        try {
                            if (reg && 'PushManager' in window) {
                                const currentSub = await reg.pushManager.getSubscription();
                                if (currentSub) {
                                    await unsubscribe(currentSub);
                                } else {
                                    await requestAndActivateNotification(reg);
                                }
                            } else {
                                await requestAndActivateNotification(reg);
                            }
                        } catch (err) {
                            console.error('Push toggle error:', err);
                        } finally {
                            btnToggle.disabled = false;
                        }
                    });
                }
            }

            // Jalankan saat DOM siap
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', init);
            } else {
                init();
            }
        })();
    </script>
</body>

</html>
