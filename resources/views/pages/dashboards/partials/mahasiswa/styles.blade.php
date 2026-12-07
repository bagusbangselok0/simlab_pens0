    <style>
        /* Utility Colors */
        .text-indigo {
            color: #6366f1 !important;
        }

        .bg-indigo {
            background-color: #6366f1 !important;
        }

        .bg-indigo-subtle {
            background-color: rgba(99, 102, 241, 0.12) !important;
        }

        .text-purple {
            color: #8b5cf6 !important;
        }

        .text-amber {
            color: #d97706 !important;
        }

        .text-warning-light {
            color: #fde047 !important;
        }

        /* Centered Icon Boxes & Color Tokens */
        .mhs-heading-icon,
        .mhs-dropdown-icon,
        .quick-action-icon,
        .icon-box-shape {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            line-height: 1;
        }

        .mhs-heading-icon {
            width: 24px;
            height: 24px;
            border-radius: 7px;
            font-size: 0.8rem;
        }

        .mhs-dropdown-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            font-size: 1rem;
        }

        .mhs-heading-icon .bi,
        .mhs-dropdown-icon .bi,
        .quick-action-icon .bi,
        .icon-box-shape .bi,
        .nav-pills-custom .nav-link .bi,
        .mhs-empty-box .bi {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            line-height: 1;
        }

        .mhs-heading-icon .bi::before,
        .mhs-dropdown-icon .bi::before,
        .quick-action-icon .bi::before,
        .icon-box-shape .bi::before,
        .nav-pills-custom .nav-link .bi::before,
        .mhs-empty-box .bi::before {
            vertical-align: 0 !important;
            line-height: 1;
        }

        .icon-bg-indigo {
            background-color: #e0e7ff;
            color: #435ebe;
            border: 1px solid rgba(67, 94, 190, 0.18);
        }

        .icon-bg-purple {
            background-color: #f3e8ff;
            color: #7c3aed;
            border: 1px solid rgba(124, 58, 237, 0.18);
        }

        .icon-bg-amber {
            background-color: #fef3c7;
            color: #d97706;
            border: 1px solid rgba(217, 119, 6, 0.18);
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

        .icon-bg-teal {
            background-color: #ccfbf1;
            color: #0d9488;
            border: 1px solid rgba(13, 148, 136, 0.18);
        }

        .icon-bg-blue {
            background-color: #e0f2fe;
            color: #0284c7;
            border: 1px solid rgba(2, 132, 199, 0.18);
        }

        [data-bs-theme="dark"] .icon-bg-indigo {
            background-color: rgba(99, 102, 241, 0.16);
            color: #818cf8;
            border-color: rgba(129, 140, 248, 0.28);
        }

        [data-bs-theme="dark"] .icon-bg-purple {
            background-color: rgba(139, 92, 246, 0.15);
            color: #a78bfa;
            border-color: rgba(167, 139, 250, 0.26);
        }

        [data-bs-theme="dark"] .icon-bg-amber {
            background-color: rgba(245, 158, 11, 0.14);
            color: #fbbf24;
            border-color: rgba(251, 191, 36, 0.26);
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

        [data-bs-theme="dark"] .icon-bg-teal {
            background-color: rgba(20, 184, 166, 0.14);
            color: #2dd4bf;
            border-color: rgba(45, 212, 191, 0.25);
        }

        [data-bs-theme="dark"] .icon-bg-blue {
            background-color: rgba(14, 165, 233, 0.14);
            color: #38bdf8;
            border-color: rgba(56, 189, 248, 0.25);
        }

        /* Quick Action Card */
        .quick-action-card {
            border: 1px solid rgba(15, 23, 42, 0.08);
            border-radius: 16px;
            padding: 1.05rem 1.2rem;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
            transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
            background: var(--bs-card-bg, #ffffff);
            text-decoration: none;
            color: var(--bs-body-color);
            display: block;
            height: 100%;
        }

        .quick-action-card .quick-action-title {
            color: var(--bs-body-color);
            font-size: 0.94rem;
            line-height: 1.3;
        }

        .quick-action-card .quick-action-desc {
            color: var(--bs-secondary-color, #64748b);
            font-size: 0.8rem;
            line-height: 1.35;
        }

        .quick-action-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.07);
            border-color: rgba(var(--bs-primary-rgb), 0.38);
            color: inherit;
        }

        .quick-action-icon {
            width: 40px;
            height: 40px;
            border-radius: 11px;
            font-size: 1.15rem;
            margin-bottom: 0.85rem;
            transition: transform 0.2s ease;
        }

        .quick-action-card:hover .quick-action-icon {
            transform: scale(1.05);
        }

        /* Nav Pills Custom Tabs (Stepper & Spotlight) */
        html .nav-pills.nav-pills-custom {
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

        html[data-bs-theme="dark"] .nav-pills.nav-pills-custom {
            background-color: rgba(255, 255, 255, 0.05);
            border-color: rgba(255, 255, 255, 0.08);
        }

        html .nav-pills.nav-pills-custom .nav-item {
            margin-left: 0 !important;
        }

        html .nav-pills.nav-pills-custom .nav-link,
        html[data-bs-theme="dark"] .nav-pills.nav-pills-custom .nav-link {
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

        html .nav-pills.nav-pills-custom .nav-link i,
        html[data-bs-theme="dark"] .nav-pills.nav-pills-custom .nav-link i {
            margin-right: 0 !important;
            font-size: 0.82rem;
            width: auto;
            height: auto;
            line-height: 1;
        }

        html .nav-pills.nav-pills-custom .nav-link:hover {
            color: var(--bs-primary, #435ebe);
            background-color: rgba(var(--bs-primary-rgb), 0.08);
        }

        html .nav-pills.nav-pills-custom .nav-link.active,
        html[data-bs-theme="dark"] .nav-pills.nav-pills-custom .nav-link.active {
            color: #ffffff !important;
            background-color: var(--bs-primary, #435ebe) !important;
            border-color: var(--bs-primary, #435ebe) !important;
            box-shadow: 0 2px 6px rgba(var(--bs-primary-rgb), 0.28) !important;
        }

        html[data-bs-theme="dark"] .nav-pills.nav-pills-custom .nav-link {
            color: #94a3b8;
        }

        html[data-bs-theme="dark"] .nav-pills.nav-pills-custom .nav-link:hover {
            color: #e2e8f0;
            background-color: rgba(255, 255, 255, 0.06);
        }

        /* Section Headings */
        .mhs-section-heading {
            font-size: 0.92rem;
            font-weight: 700;
            color: var(--bs-body-color);
            margin-bottom: 0;
        }

        [data-bs-theme="dark"] .mhs-section-heading {
            color: #e2e8f0;
        }

        /* Stepper Card & Wrapper */
        .stepper-card {
            border: 1px solid rgba(15, 23, 42, 0.08);
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
            background: var(--bs-card-bg, #ffffff);
            margin-bottom: 1.5rem;
        }

        .stepper-container {
            overflow-x: auto;
            padding: 18px 8px 10px 8px;
            -webkit-overflow-scrolling: touch;
        }

        .stepper-wrapper {
            display: flex;
            justify-content: space-between;
            min-width: 720px;
            position: relative;
        }

        .stepper-wrapper.stepper-5 {
            min-width: 600px;
        }

        .stepper-item {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            flex: 1;
        }

        /* Connecting lines */
        .stepper-item::before,
        .stepper-item::after {
            position: absolute;
            content: "";
            height: 3px;
            width: 100%;
            top: 22px;
            z-index: 1;
            background: repeating-linear-gradient(to right, #e2e8f0, #e2e8f0 5px, transparent 5px, transparent 10px);
            transition: all 0.4s ease;
        }

        .stepper-item::before {
            left: -50%;
        }

        .stepper-item::after {
            left: 50%;
        }

        .stepper-item:first-child::before,
        .stepper-item:last-child::after {
            content: none;
        }

        /* Step Circle */
        .step-circle {
            position: relative;
            z-index: 3;
            display: flex;
            justify-content: center;
            align-items: center;
            width: 46px;
            height: 46px;
            border-radius: 50%;
            background-color: var(--bs-body-bg, #f8fafc);
            color: #94a3b8;
            border: 3px solid #e2e8f0;
            margin-left: auto;
            margin-right: auto;
            margin-bottom: 10px;
            font-size: 1.15rem;
            line-height: 1;
            text-align: center;
            transition: all 0.3s ease;
        }

        .step-circle i {
            display: flex;
            align-items: center;
            justify-content: center;
            line-height: 1;
            margin: 0;
            padding: 0;
        }

        /* Completed State */
        .stepper-item.completed .step-circle {
            background-color: #ecfdf5;
            color: #10b981;
            border-color: #10b981;
            box-shadow: 0 0 12px rgba(16, 185, 129, 0.22);
        }

        .stepper-item.completed::after,
        .stepper-item.completed+.stepper-item::before {
            background: #10b981;
        }

        /* Active State */
        .stepper-item.active .step-circle {
            background-color: #eff6ff;
            color: #3b82f6;
            border-color: #3b82f6;
            box-shadow: 0 0 14px rgba(59, 130, 246, 0.3);
            animation: pulse-blue 2s infinite;
        }

        .stepper-item.active::before {
            background: #10b981;
        }

        .stepper-item.active::after,
        .stepper-item.active+.stepper-item::before {
            background: repeating-linear-gradient(to right, #60a5fa, #60a5fa 5px, transparent 5px, transparent 10px);
        }

        /* Rejected / Cancelled / Expired State */
        .stepper-item.rejected .step-circle,
        .stepper-item.cancelled .step-circle,
        .stepper-item.expired .step-circle {
            background-color: #fef2f2;
            color: #ef4444;
            border-color: #ef4444;
            box-shadow: 0 0 12px rgba(239, 68, 68, 0.2);
        }

        /* Text labels */
        .step-label {
            font-size: 0.85rem;
            font-weight: 700;
            color: #64748b;
            margin-bottom: 2px;
            transition: all 0.3s ease;
        }

        .step-desc {
            font-size: 0.72rem;
            color: #94a3b8;
            font-weight: 500;
        }

        .stepper-item.completed .step-label {
            color: #059669;
        }

        .stepper-item.active .step-label {
            color: #2563eb;
        }

        .stepper-item.rejected .step-label,
        .stepper-item.cancelled .step-label,
        .stepper-item.expired .step-label {
            color: #dc2626;
        }

        @keyframes pulse-blue {
            0% {
                box-shadow: 0 0 0 0 rgba(59, 130, 246, 0.45);
            }

            70% {
                box-shadow: 0 0 0 10px rgba(59, 130, 246, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(59, 130, 246, 0);
            }
        }

        /* Stat Card */
        .stat-card {
            border: 1px solid rgba(15, 23, 42, 0.08);
            border-radius: 14px;
            background: var(--bs-card-bg, #ffffff);
            padding: 0.95rem 1.05rem;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
            transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
        }

        .stat-card.is-warning {
            border-color: rgba(217, 119, 6, 0.45);
            background-color: #fffdf5;
        }

        .stat-card.is-warning .stat-number {
            color: #d97706 !important;
        }

        [data-bs-theme="dark"] .stat-card.is-warning {
            border-color: rgba(251, 191, 36, 0.42);
            background-color: rgba(245, 158, 11, 0.06);
        }

        [data-bs-theme="dark"] .stat-card.is-warning .stat-number {
            color: #fbbf24 !important;
        }

        .mhs-stat-body {
            min-width: 0;
            flex: 1 1 auto;
        }

        .mhs-stat-label {
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--bs-secondary-color, #64748b);
            line-height: 1.25;
        }

        .stat-card .stat-number {
            font-size: 1.38rem;
            font-weight: 800;
            line-height: 1.15;
            color: var(--bs-body-color);
        }

        .mhs-stat-sub {
            font-size: 0.71rem;
            color: var(--bs-secondary-color, #64748b);
            line-height: 1.25;
        }

        .icon-box-shape {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            font-size: 1.18rem;
        }

        /* Spotlight, Chart & Lab Cards */
        .spotlight-card,
        .lab-card,
        .chart-card {
            border: 1px solid rgba(15, 23, 42, 0.08);
            border-radius: 16px;
            background: var(--bs-card-bg, #ffffff);
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        }

        .spotlight-card {
            overflow: hidden;
        }

        .lab-card {
            transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .lab-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.07);
            border-color: rgba(var(--bs-primary-rgb), 0.35);
        }

        .detail-box,
        .action-box {
            background-color: #f8fafc;
            border: 1px solid rgba(15, 23, 42, 0.08);
        }

        .action-box .action-title {
            color: var(--bs-body-color);
        }

        .action-box .action-desc {
            color: var(--bs-secondary-color, #64748b);
        }

        .spotlight-value {
            color: var(--bs-body-color);
        }

        .spotlight-label {
            color: var(--bs-secondary-color, #64748b);
        }

        .lab-card .lab-name,
        .lab-card .lab-person {
            color: var(--bs-body-color);
        }

        .lab-card .lab-loc {
            color: var(--bs-secondary-color, #64748b);
        }

        .mhs-empty-box {
            border: 1px dashed #cbd5e1;
            border-radius: 12px;
            background-color: #f8fafc;
        }

        .mhs-chart-empty {
            min-height: 190px;
            width: 100%;
            border-top: 1px solid rgba(15, 23, 42, 0.08);
            border-bottom: 1px solid rgba(15, 23, 42, 0.08);
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 1.5rem 1rem;
        }

        /* Dark Mode Unified Surface & Stepper Fixes */
        [data-bs-theme="dark"] .quick-action-card .quick-action-title,
        [data-bs-theme="dark"] .stat-card .stat-number,
        [data-bs-theme="dark"] .spotlight-value,
        [data-bs-theme="dark"] .lab-card .lab-name,
        [data-bs-theme="dark"] .lab-card .lab-person {
            color: #f8fafc;
        }

        [data-bs-theme="dark"] .quick-action-card .quick-action-desc,
        [data-bs-theme="dark"] .mhs-stat-label,
        [data-bs-theme="dark"] .mhs-stat-sub,
        [data-bs-theme="dark"] .spotlight-label,
        [data-bs-theme="dark"] .lab-card .lab-loc {
            color: #94a3b8;
        }

        [data-bs-theme="dark"] .quick-action-card,
        [data-bs-theme="dark"] .stepper-card,
        [data-bs-theme="dark"] .stat-card,
        [data-bs-theme="dark"] .spotlight-card,
        [data-bs-theme="dark"] .lab-card,
        [data-bs-theme="dark"] .chart-card {
            border-color: rgba(255, 255, 255, 0.08);
            background-color: #1b1e2c;
            box-shadow: none;
        }

        [data-bs-theme="dark"] .quick-action-card:hover {
            background-color: rgba(255, 255, 255, 0.045);
            border-color: rgba(129, 140, 248, 0.38);
            box-shadow: none;
        }

        [data-bs-theme="dark"] .stat-card:hover,
        [data-bs-theme="dark"] .lab-card:hover {
            border-color: rgba(255, 255, 255, 0.16);
            box-shadow: none;
        }

        [data-bs-theme="dark"] .detail-box,
        [data-bs-theme="dark"] .action-box {
            background-color: rgba(255, 255, 255, 0.025);
            border-color: rgba(255, 255, 255, 0.08);
        }

        [data-bs-theme="dark"] .mhs-empty-box {
            background-color: rgba(255, 255, 255, 0.018);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        [data-bs-theme="dark"] .mhs-chart-empty {
            border-top-color: rgba(255, 255, 255, 0.08);
            border-bottom-color: rgba(255, 255, 255, 0.08);
        }

        [data-bs-theme="dark"] .step-circle {
            background-color: #1b1e2c;
            border-color: rgba(255, 255, 255, 0.14);
            color: #64748b;
        }

        [data-bs-theme="dark"] .stepper-item::before,
        [data-bs-theme="dark"] .stepper-item::after {
            background: repeating-linear-gradient(to right, rgba(255, 255, 255, 0.14), rgba(255, 255, 255, 0.14) 5px, transparent 5px, transparent 10px);
        }

        [data-bs-theme="dark"] .stepper-item.completed .step-circle {
            background-color: rgba(16, 185, 129, 0.16);
            color: #34d399;
            border-color: #10b981;
            box-shadow: 0 0 12px rgba(16, 185, 129, 0.2);
        }

        [data-bs-theme="dark"] .stepper-item.active .step-circle {
            background-color: rgba(59, 130, 246, 0.18);
            color: #60a5fa;
            border-color: #3b82f6;
            box-shadow: 0 0 14px rgba(59, 130, 246, 0.28);
        }

        [data-bs-theme="dark"] .stepper-item.rejected .step-circle,
        [data-bs-theme="dark"] .stepper-item.cancelled .step-circle,
        [data-bs-theme="dark"] .stepper-item.expired .step-circle {
            background-color: rgba(239, 68, 68, 0.16);
            color: #f87171;
            border-color: #ef4444;
            box-shadow: 0 0 12px rgba(239, 68, 68, 0.2);
        }

        [data-bs-theme="dark"] .step-label {
            color: #cbd5e1;
        }

        [data-bs-theme="dark"] .step-desc {
            color: #94a3b8;
        }

        [data-bs-theme="dark"] .stepper-item.completed .step-label {
            color: #34d399;
        }

        [data-bs-theme="dark"] .stepper-item.active .step-label {
            color: #60a5fa;
        }

        [data-bs-theme="dark"] .stepper-item.rejected .step-label,
        [data-bs-theme="dark"] .stepper-item.cancelled .step-label,
        [data-bs-theme="dark"] .stepper-item.expired .step-label {
            color: #f87171;
        }

        [data-bs-theme="dark"] .bg-indigo-subtle {
            background-color: rgba(99, 102, 241, 0.22) !important;
        }

        [data-bs-theme="dark"] .badge.bg-indigo-subtle {
            color: #a5b4fc !important;
        }

        [data-bs-theme="dark"] .apexcharts-donut-label,
        [data-bs-theme="dark"] .apexcharts-datalabel,
        [data-bs-theme="dark"] .apexcharts-datalabel-label,
        [data-bs-theme="dark"] .apexcharts-datalabel-value {
            fill: #e2e8f0 !important;
            color: #e2e8f0 !important;
        }

        [data-bs-theme="dark"] .apexcharts-legend-text {
            color: #94a3b8 !important;
        }

        [data-bs-theme="dark"] .apexcharts-tooltip {
            background: #1b1e2c !important;
            color: #f8fafc !important;
            border: 1px solid rgba(255, 255, 255, 0.12) !important;
        }

        [data-bs-theme="dark"] .apexcharts-tooltip-title {
            background: #23273a !important;
            color: #f8fafc !important;
        }

        [data-bs-theme="dark"] .badge.bg-primary.bg-opacity-10 {
            color: #a5b4fc !important;
        }

        @media (max-width: 575.98px) {
            .mhs-section {
                margin-bottom: 1rem !important;
            }

            .quick-action-card,
            .stepper-card,
            .spotlight-card,
            .lab-card,
            .chart-card {
                border-radius: 14px;
            }

            .quick-action-card {
                padding: 0.85rem;
            }

            .quick-action-icon {
                width: 36px;
                height: 36px;
                border-radius: 10px;
                font-size: 1.02rem;
                margin-bottom: 0.62rem;
            }

            .quick-action-card .quick-action-title {
                font-size: 0.84rem;
            }

            .quick-action-card .quick-action-desc {
                font-size: 0.72rem;
            }

            .mhs-section-heading {
                font-size: 0.86rem;
            }

            html .nav-pills.nav-pills-custom,
            html[data-bs-theme="dark"] .nav-pills.nav-pills-custom {
                width: 100%;
                display: flex;
                flex-wrap: nowrap;
                gap: 3px;
                padding: 3px;
                border-radius: 999px;
            }

            html .nav-pills.nav-pills-custom .nav-item {
                flex: 1 1 0;
                min-width: 0;
                margin-left: 0 !important;
            }

            html .nav-pills.nav-pills-custom .nav-link,
            html[data-bs-theme="dark"] .nav-pills.nav-pills-custom .nav-link {
                width: 100%;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: 0.32rem 0.55rem;
                font-size: 0.74rem;
                min-height: 30px;
                border-radius: 999px !important;
            }

            .stepper-container {
                padding: 14px 4px 6px 4px;
            }

            .stepper-wrapper {
                min-width: 600px;
            }

            .stepper-wrapper.stepper-5 {
                min-width: 500px;
            }

            .step-circle {
                width: 40px;
                height: 40px;
                font-size: 1rem;
                border-width: 2.5px;
            }

            .stepper-item::before,
            .stepper-item::after {
                top: 19px;
            }

            .step-label {
                font-size: 0.78rem;
            }

            .step-desc {
                font-size: 0.68rem;
            }

            .action-box>.btn,
            .action-box-actions,
            .action-box-actions .btn,
            .spotlight-footer .btn {
                width: 100%;
                justify-content: center;
            }

            .action-box-actions {
                display: flex;
                flex-direction: column;
                gap: 0.5rem;
            }

            .spotlight-footer {
                flex-direction: column;
            }

            .stat-card {
                display: grid !important;
                grid-template-columns: auto minmax(0, 1fr);
                column-gap: 0.65rem;
                row-gap: 0.14rem;
                align-items: center;
                padding: 0.85rem 0.88rem;
                border-radius: 13px;
            }

            .mhs-stat-body {
                display: contents;
            }

            .stat-card .icon-box-shape {
                grid-column: 1;
                grid-row: 1;
                width: 36px;
                height: 36px;
                font-size: 1rem;
                border-radius: 10px;
                margin: 0 !important;
            }

            .stat-card .stat-number {
                grid-column: 2;
                grid-row: 1;
                font-size: 1.38rem;
                line-height: 1.1;
            }

            .mhs-stat-label {
                grid-column: 1 / -1;
                grid-row: 2;
                margin-top: 0.35rem;
                font-size: 0.77rem;
                white-space: normal !important;
            }

            .mhs-stat-sub {
                grid-column: 1 / -1;
                grid-row: 3;
                font-size: 0.7rem;
                white-space: normal !important;
            }

            .mhs-chart-empty {
                min-height: 120px;
                padding: 1.1rem 0.85rem;
            }
        }
    </style>
