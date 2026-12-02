<style>
    /* Compact Hero Banner Styling */
    .hero-banner {
        background-color: var(--bs-card-bg, #ffffff);
        background-image:
            radial-gradient(ellipse 52% 135% at 88% 28%, rgba(16, 185, 129, 0.11) 0%, rgba(20, 184, 166, 0.05) 48%, rgba(16, 185, 129, 0) 78%),
            linear-gradient(100deg, #ffffff 0%, #fbfdff 48%, #f1fbf7 80%, #e7f7f0 100%);
        border: 1px solid rgba(15, 23, 42, 0.08);
        border-radius: 16px;
        padding: 1.2rem 1.45rem;
        color: var(--bs-body-color);
        position: relative;
        z-index: 5;
        overflow: visible;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
    }

    .hero-banner::before {
        content: '';
        position: absolute;
        inset: 0;
        border-radius: inherit;
        pointer-events: none;
        z-index: 0;
        background: linear-gradient(135deg, rgba(15, 23, 42, 0.055) 0%, rgba(13, 148, 136, 0.09) 100%);
        -webkit-mask-image: url("{{ asset('images/logo/SIMLAB_icon.png') }}");
        mask-image: url("{{ asset('images/logo/SIMLAB_icon.png') }}");
        -webkit-mask-repeat: no-repeat;
        mask-repeat: no-repeat;
        -webkit-mask-size: 330px auto;
        mask-size: 330px auto;
        -webkit-mask-position: 84% 48%;
        mask-position: 84% 48%;
    }

    .hero-banner-inner {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.25rem;
    }

    .hero-identity {
        display: grid;
        grid-template-columns: auto minmax(0, 1fr);
        column-gap: 1rem;
        row-gap: 0.2rem;
        align-items: center;
        min-width: 0;
        flex: 1 1 auto;
    }

    .hero-date-tile {
        grid-column: 1;
        grid-row: 1 / 3;
        align-self: center;
        width: 58px;
        height: 58px;
        min-width: 58px;
        border-radius: 14px;
        background-color: rgba(16, 185, 129, 0.1);
        border: 1px solid rgba(16, 185, 129, 0.24);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        line-height: 1;
    }

    .hero-date-month {
        font-size: 0.66rem;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #059669;
        margin-bottom: 0.2rem;
    }

    .hero-date-day {
        font-size: 1.4rem;
        font-weight: 800;
        color: var(--bs-body-color);
        line-height: 1;
    }

    .hero-header-stack {
        grid-column: 2;
        grid-row: 1;
        min-width: 0;
    }

    .hero-meta-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.35rem 0.55rem;
        margin-bottom: 0.25rem;
    }

    .hero-meta-time {
        font-size: 0.78rem;
        font-weight: 500;
        color: var(--bs-secondary-color, #64748b);
    }

    .hero-role-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.16rem 0.55rem;
        border-radius: 999px;
        font-size: 0.7rem;
        font-weight: 600;
        background-color: rgba(var(--bs-primary-rgb), 0.12);
        color: var(--bs-primary, #435ebe);
        border: 1px solid rgba(var(--bs-primary-rgb), 0.24);
    }

    .hero-greeting {
        font-size: 1.32rem;
        font-weight: 700;
        color: var(--bs-body-color);
        line-height: 1.25;
        margin-bottom: 0;
    }

    .hero-subtitle {
        grid-column: 2;
        grid-row: 2;
        font-size: 0.85rem;
        line-height: 1.4;
        color: var(--bs-secondary-color, #64748b);
        min-width: 0;
        margin-bottom: 0;
    }

    .hero-cta-wrap {
        flex-shrink: 0;
    }

    .hero-cta-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        border-radius: 11px;
        padding: 0.62rem 1.15rem;
        font-size: 0.88rem;
        font-weight: 600;
        box-shadow: 0 4px 12px rgba(var(--bs-primary-rgb), 0.22);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .hero-cta-btn .bi {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        line-height: 1;
    }

    .hero-cta-btn .bi::before {
        vertical-align: 0 !important;
        line-height: 1;
    }

    .hero-cta-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(var(--bs-primary-rgb), 0.28);
    }

    [data-bs-theme="dark"] .hero-banner {
        background-color: #1b1e2c;
        background-image:
            radial-gradient(ellipse 54% 135% at 88% 28%, rgba(16, 185, 129, 0.18) 0%, rgba(20, 184, 166, 0.08) 48%, rgba(16, 185, 129, 0) 78%),
            linear-gradient(100deg, #1b1e2c 0%, #1c2130 48%, #162933 80%, #132f37 100%);
        border-color: rgba(255, 255, 255, 0.09);
        box-shadow: none;
    }

    [data-bs-theme="dark"] .hero-banner::before {
        background: linear-gradient(135deg, rgba(226, 232, 240, 0.095) 0%, rgba(148, 163, 184, 0.075) 55%, rgba(94, 234, 212, 0.095) 100%);
    }

    [data-bs-theme="dark"] .hero-date-tile {
        background-color: rgba(16, 185, 129, 0.12);
        border-color: rgba(52, 211, 153, 0.22);
    }

    [data-bs-theme="dark"] .hero-date-month {
        color: #34d399;
    }

    [data-bs-theme="dark"] .hero-date-day,
    [data-bs-theme="dark"] .hero-greeting {
        color: #f8fafc;
    }

    [data-bs-theme="dark"] .hero-meta-time,
    [data-bs-theme="dark"] .hero-subtitle {
        color: #94a3b8;
    }

    [data-bs-theme="dark"] .hero-role-badge {
        background-color: rgba(99, 102, 241, 0.22);
        color: #bfdbfe !important;
        border-color: rgba(147, 197, 253, 0.34);
    }

    @media (max-width: 991.98px) {
        .hero-banner::before {
            -webkit-mask-size: 265px auto;
            mask-size: 265px auto;
            -webkit-mask-position: 86% 48%;
            mask-position: 86% 48%;
        }
    }

    @media (max-width: 767.98px) {
        .hero-banner::before {
            -webkit-mask-size: 230px auto;
            mask-size: 230px auto;
            -webkit-mask-position: right -24px top -18px;
            mask-position: right -24px top -18px;
        }

        .hero-banner-inner {
            flex-direction: column;
            align-items: stretch;
            gap: 0.9rem;
        }

        .hero-cta-wrap,
        .hero-cta-btn {
            width: 100%;
        }

        .hero-cta-wrap .dropdown-menu {
            width: 100%;
            min-width: 100%;
        }

        .hero-cta-wrap .dropdown-item {
            white-space: normal;
        }
    }

    @media (max-width: 575.98px) {
        .hero-banner {
            padding: 0.95rem 1rem !important;
            border-radius: 14px;
        }

        .hero-banner::before {
            -webkit-mask-size: 195px auto;
            mask-size: 195px auto;
            -webkit-mask-position: right -34px top -24px;
            mask-position: right -34px top -24px;
            opacity: 0.85;
        }

        .hero-banner-inner {
            gap: 0.75rem;
        }

        .hero-identity {
            column-gap: 0.75rem;
            row-gap: 0.5rem;
        }

        .hero-date-tile {
            grid-row: 1;
            width: 46px;
            height: 46px;
            min-width: 46px;
            border-radius: 12px;
        }

        .hero-date-month {
            font-size: 0.6rem;
            margin-bottom: 0.14rem;
        }

        .hero-date-day {
            font-size: 1.18rem;
        }

        .hero-meta-time {
            font-size: 0.73rem;
        }

        .hero-role-badge {
            font-size: 0.66rem;
            padding: 0.12rem 0.45rem;
        }

        .hero-greeting {
            font-size: 1.08rem;
            overflow-wrap: anywhere;
        }

        .hero-subtitle {
            grid-column: 1 / -1;
            grid-row: 2;
            font-size: 0.81rem;
            line-height: 1.45;
        }

        .hero-cta-wrap {
            padding-top: 0.7rem;
            border-top: 1px solid rgba(15, 23, 42, 0.07);
        }

        [data-bs-theme="dark"] .hero-cta-wrap {
            border-top-color: rgba(255, 255, 255, 0.08);
        }

        .hero-cta-btn {
            padding: 0.56rem 0.95rem;
            font-size: 0.85rem;
        }
    }
</style>
