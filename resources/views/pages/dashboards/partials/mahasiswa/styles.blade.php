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

        /* Quick Action Card */
        .quick-action-card {
            border: 1px solid rgba(15, 23, 42, 0.08);
            border-radius: 14px;
            padding: 1.05rem 1.2rem;
            transition: all 0.22s ease;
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
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.07);
            border-color: rgba(var(--bs-primary-rgb), 0.45);
            color: inherit;
        }

        .quick-action-icon {
            width: 40px;
            height: 40px;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            margin-bottom: 0.85rem;
            transition: transform 0.22s ease;
        }

        .quick-action-icon .bi {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            line-height: 1;
        }

        .quick-action-icon .bi::before {
            vertical-align: 0 !important;
            line-height: 1;
        }

        .quick-action-card:hover .quick-action-icon {
            transform: scale(1.06);
        }

        /* Nav Pills Custom Tabs (Stepper & Spotlight) */
        .nav-pills-custom .nav-link {
            color: var(--bs-secondary-color, #64748b);
            background: transparent;
            border: 1px solid var(--bs-border-color, rgba(0, 0, 0, 0.12));
            transition: all 0.2s ease;
        }

        .nav-pills-custom .nav-link:hover {
            color: #6366f1;
            background-color: rgba(99, 102, 241, 0.08);
        }

        .nav-pills-custom .nav-link.active {
            color: #ffffff !important;
            background-color: #6366f1 !important;
            border-color: #6366f1 !important;
            box-shadow: 0 2px 8px rgba(99, 102, 241, 0.35);
        }

        [data-bs-theme="dark"] .nav-pills-custom .nav-link {
            border-color: rgba(255, 255, 255, 0.12);
            color: #a5b4fc;
        }

        [data-bs-theme="dark"] .nav-pills-custom .nav-link.active {
            background-color: #6366f1 !important;
            color: #ffffff !important;
        }

        /* Stepper Card & Wrapper */
        .stepper-card {
            border: 1px solid rgba(0, 0, 0, 0.06);
            border-radius: 18px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            background: var(--bs-card-bg, #ffffff);
            margin-bottom: 25px;
        }

        .stepper-container {
            overflow-x: auto;
            padding: 20px 10px 10px 10px;
            -webkit-overflow-scrolling: touch;
        }

        .stepper-wrapper {
            display: flex;
            justify-content: space-between;
            min-width: 750px;
            position: relative;
        }

        .stepper-wrapper.stepper-5 {
            min-width: 620px;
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
            box-shadow: 0 0 12px rgba(16, 185, 129, 0.25);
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
            box-shadow: 0 0 15px rgba(59, 130, 246, 0.35);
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
            box-shadow: 0 0 15px rgba(239, 68, 68, 0.2);
        }

        .stepper-item.rejected::after,
        .stepper-item.rejected+.stepper-item::before {
            background: #ef4444;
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
                box-shadow: 0 0 0 0 rgba(59, 130, 246, 0.5);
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
            border: 1px solid rgba(0, 0, 0, 0.06);
            border-radius: 16px;
            background: var(--bs-card-bg, #ffffff);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
        }

        .icon-box-shape {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            flex-shrink: 0;
        }

        .icon-bg-indigo {
            background-color: rgba(99, 102, 241, 0.12);
            color: #6366f1;
        }

        .icon-bg-purple {
            background-color: rgba(139, 92, 246, 0.12);
            color: #8b5cf6;
        }

        .icon-bg-amber {
            background-color: rgba(245, 158, 11, 0.12);
            color: #d97706;
        }

        .icon-bg-green {
            background-color: rgba(16, 185, 129, 0.12);
            color: #10b981;
        }

        .icon-bg-red {
            background-color: rgba(239, 68, 68, 0.12);
            color: #ef4444;
        }

        .icon-bg-teal {
            background-color: rgba(20, 184, 166, 0.12);
            color: #14b8a6;
        }

        /* Spotlight & Lab Cards */
        .spotlight-card {
            border-radius: 18px;
            border: 1px solid rgba(0, 0, 0, 0.06);
            background: var(--bs-card-bg, #ffffff);
            overflow: hidden;
        }

        .lab-card {
            border: 1px solid rgba(0, 0, 0, 0.06);
            border-radius: 16px;
            background: var(--bs-card-bg, #ffffff);
            transition: all 0.3s ease;
        }

        .lab-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.07);
            border-color: rgba(99, 102, 241, 0.3);
        }

        /* Dark Mode Adjustments */
        [data-bs-theme="dark"] .quick-action-card .quick-action-title {
            color: #f8fafc;
        }

        [data-bs-theme="dark"] .quick-action-card .quick-action-desc {
            color: #94a3b8;
        }

        [data-bs-theme="dark"] .quick-action-card,
        [data-bs-theme="dark"] .stepper-card,
        [data-bs-theme="dark"] .stat-card,
        [data-bs-theme="dark"] .spotlight-card,
        [data-bs-theme="dark"] .lab-card,
        [data-bs-theme="dark"] .chart-card {
            border-color: rgba(255, 255, 255, 0.08);
            background-color: #1e1e2d;
        }

        [data-bs-theme="dark"] .stat-card small {
            color: var(--bs-secondary-color);
        }

        [data-bs-theme="dark"] .step-circle {
            background-color: #1e1e2d;
            border-color: #323248;
            color: #6c757d;
        }

        [data-bs-theme="dark"] .stepper-item::before,
        [data-bs-theme="dark"] .stepper-item::after {
            background: repeating-linear-gradient(to right, #323248, #323248 5px, transparent 5px, transparent 10px);
        }

        .detail-box {
            background-color: var(--bs-secondary-bg, #f1f5f9);
            border-color: var(--bs-border-color, rgba(0, 0, 0, 0.06));
        }

        [data-bs-theme="dark"] .detail-box {
            background-color: #1b1b2b;
            border-color: #35354f;
        }

        .chart-card {
            background-color: var(--bs-card-bg, #ffffff);
            border-color: rgba(0, 0, 0, 0.06);
        }

        [data-bs-theme="dark"] .chart-card {
            background-color: #1e1e2d;
            border-color: rgba(255, 255, 255, 0.08);
        }

        .action-box {
            background-color: var(--bs-tertiary-bg);
            border-color: var(--bs-border-color);
        }

        .action-box .action-title {
            color: var(--bs-body-color);
        }

        .action-box .action-desc {
            color: var(--bs-secondary-color);
        }

        .spotlight-value {
            color: var(--bs-body-color);
        }

        .spotlight-label {
            color: var(--bs-secondary-color);
        }

        .lab-card .lab-name,
        .lab-card .lab-person {
            color: var(--bs-body-color);
        }

        .lab-card .lab-loc {
            color: var(--bs-secondary-color);
        }

        [data-bs-theme="dark"] .bg-indigo-subtle {
            background-color: rgba(99, 102, 241, 0.25) !important;
        }

        [data-bs-theme="dark"] .badge.bg-indigo-subtle {
            color: #a5b4fc !important;
        }

        .stat-card .stat-number {
            color: var(--bs-body-color);
        }

        [data-bs-theme="dark"] .hero-glass-pill {
            background: rgba(255, 255, 255, 0.12);
        }

        [data-bs-theme="dark"] .step-label {
            color: #a5b4fc;
        }

        [data-bs-theme="dark"] .step-desc {
            color: #7b7f9e;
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

        [data-bs-theme="dark"] .apexcharts-donut-label,
        [data-bs-theme="dark"] .apexcharts-datalabel,
        [data-bs-theme="dark"] .apexcharts-datalabel-label,
        [data-bs-theme="dark"] .apexcharts-datalabel-value {
            fill: #e0e0e0 !important;
            color: #e0e0e0 !important;
        }

        [data-bs-theme="dark"] .apexcharts-legend-text {
            color: #e0e0e0 !important;
        }

        [data-bs-theme="dark"] .apexcharts-tooltip {
            background: #1e1e2d !important;
            color: #fff !important;
            border: 1px solid #323248 !important;
        }

        [data-bs-theme="dark"] .apexcharts-tooltip-title {
            background: #2a2a3d !important;
            color: #fff !important;
        }

        [data-bs-theme="dark"] .badge.bg-primary.bg-opacity-10 {
            color: #a5b4fc !important;
        }

        @media (max-width: 575.98px) {
            .quick-action-card {
                padding: 0.9rem;
                border-radius: 12px;
            }

            .quick-action-icon {
                width: 36px;
                height: 36px;
                border-radius: 10px;
                font-size: 1.05rem;
                margin-bottom: 0.7rem;
            }

            .quick-action-card .quick-action-title {
                font-size: 0.88rem;
            }

            .quick-action-card .quick-action-desc {
                font-size: 0.75rem;
            }

            .icon-box-shape {
                width: 40px;
                height: 40px;
                font-size: 1.1rem;
                border-radius: 10px;
            }
        }
    </style>
