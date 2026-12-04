<style>
    /* =========================================================
       SIMLAB Unified Mahasiswa Loan UI Styles (Light & Dark)
       ========================================================= */
    .loan-panel,
    .loan-stat-card {
        background-color: var(--bs-card-bg, #ffffff);
        border: 1px solid rgba(15, 23, 42, 0.08);
        border-radius: 16px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
    }

    .loan-stat-card {
        padding: 0.95rem 1.05rem;
        height: 100%;
        transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .loan-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
        border-color: rgba(var(--bs-primary-rgb), 0.3);
    }

    html[data-bs-theme="dark"] .loan-panel,
    html[data-bs-theme="dark"] .loan-stat-card {
        background-color: #1b1e2c;
        border-color: rgba(255, 255, 255, 0.08);
        box-shadow: none;
    }

    html[data-bs-theme="dark"] .loan-stat-card:hover {
        border-color: rgba(var(--bs-primary-rgb), 0.45);
        box-shadow: 0 8px 22px rgba(0, 0, 0, 0.24);
    }

    .loan-panel .card-header {
        background-color: transparent;
        border-bottom: 1px solid rgba(15, 23, 42, 0.07);
    }

    html[data-bs-theme="dark"] .loan-panel .card-header {
        border-bottom-color: rgba(255, 255, 255, 0.08);
    }

    .loan-section-title {
        font-size: 1rem;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
        line-height: 1.3;
    }

    .loan-section-sub {
        font-size: 0.8rem;
        color: #64748b;
        margin: 0.15rem 0 0;
        line-height: 1.35;
    }

    html[data-bs-theme="dark"] .loan-section-title {
        color: #f1f5f9;
    }

    html[data-bs-theme="dark"] .loan-section-sub {
        color: #94a3b8;
    }

    .loan-stat-value {
        font-size: 1.4rem;
        font-weight: 800;
        line-height: 1.1;
        color: #0f172a;
    }

    .loan-stat-label {
        font-size: 0.76rem;
        font-weight: 600;
        color: #64748b;
        margin-top: 0.2rem;
    }

    html[data-bs-theme="dark"] .loan-stat-value {
        color: #f8fafc;
    }

    html[data-bs-theme="dark"] .loan-stat-label {
        color: #94a3b8;
    }

    /* Centered Icon Boxes */
    .loan-icon-box,
    .loan-stat-icon,
    .loan-heading-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        line-height: 1;
    }

    .loan-icon-box {
        width: 42px;
        height: 42px;
        border-radius: 11px;
        font-size: 1.15rem;
    }

    .loan-stat-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        font-size: 1.1rem;
    }

    .loan-heading-icon {
        width: 26px;
        height: 26px;
        border-radius: 8px;
        font-size: 0.84rem;
    }

    .loan-icon-box .bi,
    .loan-stat-icon .bi,
    .loan-heading-icon .bi,
    .loan-badge .bi,
    .loan-action-btn .bi {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        line-height: 1;
    }

    .loan-icon-box .bi::before,
    .loan-stat-icon .bi::before,
    .loan-heading-icon .bi::before,
    .loan-badge .bi::before,
    .loan-action-btn .bi::before {
        vertical-align: 0 !important;
        line-height: 1;
    }

    /* Soft Color Tokens */
    .icon-bg-indigo {
        background-color: #eef2ff;
        color: #4f46e5;
        border: 1px solid rgba(79, 70, 229, 0.16);
    }

    .icon-bg-amber {
        background-color: #fef3c7;
        color: #d97706;
        border: 1px solid rgba(217, 119, 6, 0.2);
    }

    .icon-bg-green {
        background-color: #d1fae5;
        color: #059669;
        border: 1px solid rgba(5, 150, 105, 0.18);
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

    .icon-bg-purple {
        background-color: #f3e8ff;
        color: #7c3aed;
        border: 1px solid rgba(124, 58, 237, 0.18);
    }

    html[data-bs-theme="dark"] .icon-bg-indigo {
        background-color: rgba(99, 102, 241, 0.16);
        color: #a5b4fc;
        border-color: rgba(129, 140, 248, 0.28);
    }

    html[data-bs-theme="dark"] .icon-bg-amber {
        background-color: rgba(245, 158, 11, 0.16);
        color: #fbbf24;
        border-color: rgba(251, 191, 36, 0.28);
    }

    html[data-bs-theme="dark"] .icon-bg-green {
        background-color: rgba(16, 185, 129, 0.15);
        color: #34d399;
        border-color: rgba(52, 211, 153, 0.28);
    }

    html[data-bs-theme="dark"] .icon-bg-red {
        background-color: rgba(239, 68, 68, 0.16);
        color: #f87171;
        border-color: rgba(248, 113, 113, 0.28);
    }

    html[data-bs-theme="dark"] .icon-bg-teal {
        background-color: rgba(20, 184, 166, 0.15);
        color: #2dd4bf;
        border-color: rgba(45, 212, 191, 0.28);
    }

    html[data-bs-theme="dark"] .icon-bg-purple {
        background-color: rgba(168, 85, 247, 0.16);
        color: #c084fc;
        border-color: rgba(192, 132, 252, 0.28);
    }

    /* Upfront Guardrail Banner */
    .loan-guardrail {
        border-radius: 14px;
        padding: 0.9rem 1.15rem;
        border: 1px solid rgba(217, 119, 6, 0.28);
        background-color: #fffbeb;
        color: #78350f;
    }

    .loan-guardrail.is-danger {
        border-color: rgba(220, 38, 38, 0.28);
        background-color: #fef2f2;
        color: #7f1d1d;
    }

    .loan-guardrail-title {
        font-weight: 700;
        font-size: 0.88rem;
        line-height: 1.3;
    }

    .loan-guardrail-desc {
        font-size: 0.8rem;
        opacity: 0.92;
        line-height: 1.4;
    }

    html[data-bs-theme="dark"] .loan-guardrail {
        background-color: rgba(245, 158, 11, 0.09);
        border-color: rgba(251, 191, 36, 0.34);
        color: #fde68a;
    }

    html[data-bs-theme="dark"] .loan-guardrail.is-danger {
        background-color: rgba(239, 68, 68, 0.1);
        border-color: rgba(248, 113, 113, 0.34);
        color: #fecaca;
    }

    html[data-bs-theme="dark"] .loan-guardrail-desc {
        color: #cbd5e1;
        opacity: 1;
    }

    /* Status Filter Pills */
    .loan-filter-pills {
        display: flex;
        align-items: center;
        flex-wrap: nowrap;
        gap: 0.45rem;
        overflow-x: auto;
        scrollbar-width: none;
        padding-bottom: 0.15rem;
    }

    .loan-filter-pills::-webkit-scrollbar {
        display: none;
    }

    .loan-filter-pill {
        border-radius: 999px;
        padding: 0.36rem 0.9rem;
        font-size: 0.79rem;
        font-weight: 600;
        border: 1px solid rgba(15, 23, 42, 0.12);
        background-color: #f8fafc;
        color: #475569;
        white-space: nowrap;
        flex-shrink: 0;
        transition: all 0.18s ease;
        cursor: pointer;
    }

    .loan-filter-pill:hover {
        border-color: rgba(var(--bs-primary-rgb), 0.4);
        color: var(--bs-primary, #435ebe);
        background-color: rgba(var(--bs-primary-rgb), 0.06);
    }

    .loan-filter-pill.active {
        background-color: var(--bs-primary, #435ebe);
        border-color: var(--bs-primary, #435ebe);
        color: #ffffff;
        box-shadow: 0 2px 8px rgba(var(--bs-primary-rgb), 0.28);
    }

    html[data-bs-theme="dark"] .loan-filter-pill {
        background-color: rgba(255, 255, 255, 0.04);
        border-color: rgba(255, 255, 255, 0.1);
        color: #94a3b8;
    }

    html[data-bs-theme="dark"] .loan-filter-pill:hover {
        color: #f8fafc;
        background-color: rgba(255, 255, 255, 0.08);
    }

    html[data-bs-theme="dark"] .loan-filter-pill.active {
        background-color: var(--bs-primary, #435ebe);
        border-color: var(--bs-primary, #435ebe);
        color: #ffffff;
    }

    /* Soft Status Badges */
    .loan-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        padding: 0.32rem 0.72rem;
        border-radius: 999px;
        font-size: 0.74rem;
        font-weight: 600;
        line-height: 1.1;
        white-space: nowrap;
    }

    .loan-badge.is-warning {
        background-color: #fef3c7;
        color: #b45309;
        border: 1px solid rgba(217, 119, 6, 0.22);
    }

    .loan-badge.is-info {
        background-color: #e0f2fe;
        color: #0369a1;
        border: 1px solid rgba(2, 132, 199, 0.22);
    }

    .loan-badge.is-primary {
        background-color: #eef2ff;
        color: #4338ca;
        border: 1px solid rgba(79, 70, 229, 0.22);
    }

    .loan-badge.is-success {
        background-color: #d1fae5;
        color: #047857;
        border: 1px solid rgba(5, 150, 105, 0.22);
    }

    .loan-badge.is-danger {
        background-color: #fee2e2;
        color: #b91c1c;
        border: 1px solid rgba(220, 38, 38, 0.22);
    }

    .loan-badge.is-secondary {
        background-color: #f1f5f9;
        color: #475569;
        border: 1px solid rgba(100, 116, 139, 0.22);
    }

    html[data-bs-theme="dark"] .loan-badge.is-warning {
        background-color: rgba(245, 158, 11, 0.18);
        color: #fbbf24;
        border-color: rgba(251, 191, 36, 0.3);
    }

    html[data-bs-theme="dark"] .loan-badge.is-info {
        background-color: rgba(14, 165, 233, 0.18);
        color: #38bdf8;
        border-color: rgba(56, 189, 248, 0.3);
    }

    html[data-bs-theme="dark"] .loan-badge.is-primary {
        background-color: rgba(99, 102, 241, 0.2);
        color: #a5b4fc;
        border-color: rgba(129, 140, 248, 0.34);
    }

    html[data-bs-theme="dark"] .loan-badge.is-success {
        background-color: rgba(16, 185, 129, 0.18);
        color: #34d399;
        border-color: rgba(52, 211, 153, 0.3);
    }

    html[data-bs-theme="dark"] .loan-badge.is-danger {
        background-color: rgba(239, 68, 68, 0.18);
        color: #f87171;
        border-color: rgba(248, 113, 113, 0.3);
    }

    html[data-bs-theme="dark"] .loan-badge.is-secondary {
        background-color: rgba(148, 163, 184, 0.16);
        color: #cbd5e1;
        border-color: rgba(148, 163, 184, 0.28);
    }

    /* Compact Action Buttons inside Tables */
    .loan-action-group {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        flex-wrap: nowrap;
    }

    .loan-action-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        border-radius: 8px !important;
        padding: 0.3rem 0.62rem !important;
        font-size: 0.76rem !important;
        font-weight: 600 !important;
        white-space: nowrap;
    }

    /* DataTable Refinements */
    .loan-table thead th {
        font-size: 0.74rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #64748b;
        border-bottom-width: 1px !important;
        background-color: #f8fafc;
        white-space: nowrap;
    }

    .loan-table tbody td {
        vertical-align: middle;
        font-size: 0.85rem;
    }

    html[data-bs-theme="dark"] .loan-table thead th {
        background-color: rgba(255, 255, 255, 0.03);
        color: #94a3b8;
        border-color: rgba(255, 255, 255, 0.08) !important;
    }

    html[data-bs-theme="dark"] .loan-table tbody td {
        border-color: rgba(255, 255, 255, 0.06);
    }

    /* Modern Neutral Modal Styling + Reliable Scroll */
    .loan-modal .modal-dialog-scrollable {
        max-height: calc(100vh - 2rem);
        max-height: calc(100dvh - 2rem);
    }

    .loan-modal .modal-dialog-scrollable .modal-content {
        max-height: calc(100vh - 2rem);
        max-height: calc(100dvh - 2rem);
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }

    .loan-modal .modal-dialog-scrollable .modal-header,
    .loan-modal .modal-dialog-scrollable .modal-footer {
        flex-shrink: 0;
    }

    .loan-modal .modal-dialog-scrollable .modal-body {
        flex: 1 1 auto;
        min-height: 0;
        overflow-y: auto !important;
        overflow-x: hidden;
        -webkit-overflow-scrolling: touch;
        overscroll-behavior: contain;
    }

    .loan-modal .modal-content {
        border-radius: 18px;
        border: 1px solid rgba(15, 23, 42, 0.1);
        overflow: hidden;
        box-shadow: 0 20px 45px rgba(15, 23, 42, 0.16);
    }

    .loan-inv-search {
        max-width: 250px;
    }

    .loan-modal .modal-header {
        background-color: #ffffff;
        border-bottom: 1px solid rgba(15, 23, 42, 0.08);
        padding: 1rem 1.35rem;
    }

    .loan-modal .modal-footer {
        background-color: #f8fafc;
        border-top: 1px solid rgba(15, 23, 42, 0.08);
        padding: 0.85rem 1.35rem;
    }

    html[data-bs-theme="dark"] .loan-modal .modal-content {
        background-color: #1b1e2c;
        border-color: rgba(255, 255, 255, 0.1);
        box-shadow: 0 24px 50px rgba(0, 0, 0, 0.5);
    }

    html[data-bs-theme="dark"] .loan-modal .modal-header {
        background-color: #1b1e2c;
        border-bottom-color: rgba(255, 255, 255, 0.08);
    }

    html[data-bs-theme="dark"] .loan-modal .modal-footer {
        background-color: rgba(255, 255, 255, 0.025);
        border-top-color: rgba(255, 255, 255, 0.08);
    }

    /* Lab Context Strip inside Form Modal */
    .loan-lab-context {
        border-radius: 12px;
        padding: 0.72rem 0.95rem;
        background-color: #f8fafc;
        border: 1px solid rgba(15, 23, 42, 0.08);
        font-size: 0.8rem;
    }

    html[data-bs-theme="dark"] .loan-lab-context {
        background-color: rgba(255, 255, 255, 0.035);
        border-color: rgba(255, 255, 255, 0.08);
    }

    /* Live Duration Indicator Chip */
    .loan-duration-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.35rem 0.78rem;
        border-radius: 999px;
        font-size: 0.77rem;
        font-weight: 600;
        background-color: #f1f5f9;
        color: #475569;
        border: 1px solid rgba(100, 116, 139, 0.22);
    }

    .loan-duration-pill.is-valid {
        background-color: #d1fae5;
        color: #047857;
        border-color: rgba(5, 150, 105, 0.24);
    }

    .loan-duration-pill.is-warn {
        background-color: #fef3c7;
        color: #b45309;
        border-color: rgba(217, 119, 6, 0.26);
    }

    .loan-duration-pill.is-invalid {
        background-color: #fee2e2;
        color: #b91c1c;
        border-color: rgba(220, 38, 38, 0.26);
    }

    html[data-bs-theme="dark"] .loan-duration-pill {
        background-color: rgba(255, 255, 255, 0.05);
        color: #cbd5e1;
        border-color: rgba(255, 255, 255, 0.12);
    }

    html[data-bs-theme="dark"] .loan-duration-pill.is-valid {
        background-color: rgba(16, 185, 129, 0.18);
        color: #34d399;
        border-color: rgba(52, 211, 153, 0.32);
    }

    html[data-bs-theme="dark"] .loan-duration-pill.is-warn {
        background-color: rgba(245, 158, 11, 0.18);
        color: #fbbf24;
        border-color: rgba(251, 191, 36, 0.32);
    }

    html[data-bs-theme="dark"] .loan-duration-pill.is-invalid {
        background-color: rgba(239, 68, 68, 0.18);
        color: #f87171;
        border-color: rgba(248, 113, 113, 0.32);
    }

    /* Key Rule Chips & Collapsible Details */
    .loan-rules-box {
        border-radius: 12px;
        padding: 0.85rem 1rem;
        background-color: rgba(var(--bs-primary-rgb), 0.05);
        border: 1px solid rgba(var(--bs-primary-rgb), 0.16);
    }

    html[data-bs-theme="dark"] .loan-rules-box {
        background-color: rgba(var(--bs-primary-rgb), 0.11);
        border-color: rgba(var(--bs-primary-rgb), 0.28);
    }

    .loan-rule-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 0.4rem;
    }

    .loan-rule-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.32rem;
        padding: 0.25rem 0.62rem;
        border-radius: 999px;
        font-size: 0.74rem;
        font-weight: 600;
        background-color: #ffffff;
        color: #334155;
        border: 1px solid rgba(15, 23, 42, 0.09);
    }

    html[data-bs-theme="dark"] .loan-rule-chip {
        background-color: rgba(255, 255, 255, 0.06);
        color: #e2e8f0;
        border-color: rgba(255, 255, 255, 0.12);
    }

    .loan-rules-details summary {
        cursor: pointer;
        font-size: 0.78rem;
        font-weight: 600;
        color: var(--bs-primary, #435ebe);
        list-style: none;
        user-select: none;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
    }

    .loan-rules-details summary::-webkit-details-marker {
        display: none;
    }

    .loan-rules-details[open] .loan-rules-chevron {
        transform: rotate(180deg);
    }

    .loan-rules-chevron {
        transition: transform 0.2s ease;
    }

    /* Detail Modal Metadata Grid & Approval Timeline */
    .loan-detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.7rem;
    }

    @media (max-width: 575.98px) {
        .loan-detail-grid {
            grid-template-columns: 1fr;
        }
    }

    .loan-detail-cell {
        border-radius: 12px;
        padding: 0.68rem 0.85rem;
        background-color: #f8fafc;
        border: 1px solid rgba(15, 23, 42, 0.07);
    }

    .loan-detail-cell.is-full {
        grid-column: 1 / -1;
    }

    .loan-detail-key {
        font-size: 0.71rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #64748b;
        margin-bottom: 0.18rem;
    }

    .loan-detail-val {
        font-size: 0.86rem;
        font-weight: 600;
        color: #0f172a;
        word-break: break-word;
    }

    html[data-bs-theme="dark"] .loan-detail-cell {
        background-color: rgba(255, 255, 255, 0.035);
        border-color: rgba(255, 255, 255, 0.08);
    }

    html[data-bs-theme="dark"] .loan-detail-key {
        color: #94a3b8;
    }

    html[data-bs-theme="dark"] .loan-detail-val {
        color: #f1f5f9;
    }

    .loan-approval-step {
        border-radius: 12px;
        padding: 0.75rem 0.9rem;
        background-color: #f8fafc;
        border: 1px solid rgba(15, 23, 42, 0.08);
        height: 100%;
    }

    html[data-bs-theme="dark"] .loan-approval-step {
        background-color: rgba(255, 255, 255, 0.035);
        border-color: rgba(255, 255, 255, 0.08);
    }

    /* =========================================================
       Tool Loan Repeater (#tableItems) Light / Dark / Mobile
       ========================================================= */
    @media (max-width: 767.98px) {
        #addPeminjamanAlatModal .modal-dialog {
            margin: 0.5rem auto;
            max-width: calc(100% - 1rem);
        }

        #addPeminjamanAlatModal .modal-body {
            padding: 1rem 0.8rem;
        }

        #addPeminjamanAlatModal .table-responsive {
            overflow: visible !important;
            margin-bottom: 0.5rem !important;
        }

        #tableItems,
        #tableItems tbody {
            display: block;
            width: 100% !important;
        }

        #tableItems thead {
            display: none !important;
        }

        #tableItems tr.alat-item-row {
            display: flex;
            flex-wrap: wrap;
            border-radius: 14px;
            padding: 0.85rem;
            margin-bottom: 0.85rem;
            position: relative;
            transition: background-color 0.2s ease, border-color 0.2s ease;
        }

        #tableItems tr.alat-item-row > td {
            display: block;
            padding: 0.25rem 0;
            border: none;
        }

        .alat-col-header,
        .alat-col-sumber,
        .alat-col-nama,
        .alat-col-keterangan {
            width: 100% !important;
            margin-bottom: 0.5rem;
        }

        .alat-col-keterangan {
            margin-bottom: 0.15rem;
        }

        .alat-col-jumlah {
            width: calc(50% - 0.35rem) !important;
            margin-right: 0.7rem;
            margin-bottom: 0.5rem;
        }

        .alat-col-satuan {
            width: calc(50% - 0.35rem) !important;
            margin-bottom: 0.5rem;
        }

        #addPeminjamanAlatModal .form-control,
        #addPeminjamanAlatModal .form-select {
            font-size: 14.5px;
            min-height: 40px;
        }
    }

    #tableItems tr.alat-item-row {
        background-color: #ffffff;
        border: 1px solid rgba(15, 23, 42, 0.09);
    }

    @media (max-width: 767.98px) {
        #tableItems tr.alat-item-row {
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
        }
    }

    .alat-card-header {
        background-color: #f8fafc;
        border: 1px solid rgba(15, 23, 42, 0.08);
    }

    .alat-card-label {
        color: #475569;
    }

    .alat-input-readonly {
        background-color: #f1f5f9 !important;
        color: #334155 !important;
        border: 1px solid #cbd5e1 !important;
    }

    #btnTambahBarisBawah {
        border: 1px dashed var(--bs-primary, #435ebe);
        color: var(--bs-primary, #435ebe);
        background-color: rgba(var(--bs-primary-rgb), 0.04);
        border-radius: 10px;
    }

    #btnTambahBarisBawah:hover {
        background-color: var(--bs-primary, #435ebe);
        color: #ffffff;
    }

    html[data-bs-theme="dark"] #tableItems tr.alat-item-row {
        background-color: #1b1e2c;
        border-color: rgba(255, 255, 255, 0.09);
    }

    html[data-bs-theme="dark"] .alat-card-header {
        background-color: rgba(255, 255, 255, 0.04);
        border-color: rgba(255, 255, 255, 0.09);
    }

    html[data-bs-theme="dark"] .alat-card-label {
        color: #94a3b8;
    }

    html[data-bs-theme="dark"] .alat-input-readonly {
        background-color: rgba(255, 255, 255, 0.04) !important;
        color: #94a3b8 !important;
        border-color: rgba(255, 255, 255, 0.1) !important;
    }

    html[data-bs-theme="dark"] #tableItems thead.table-light th {
        background-color: rgba(255, 255, 255, 0.04) !important;
        color: #cbd5e1 !important;
        border-color: rgba(255, 255, 255, 0.09) !important;
    }

    html[data-bs-theme="dark"] #btnTambahBarisBawah {
        background-color: rgba(var(--bs-primary-rgb), 0.12);
        color: #c7d2fe;
    }

    html[data-bs-theme="dark"] #btnTambahBarisBawah:hover {
        background-color: var(--bs-primary, #435ebe);
        color: #ffffff;
    }

    /* =========================================================
       Mobile DataTables Cards & Modal Ergonomics (< 768px / < 576px)
       ========================================================= */
    @media (max-width: 767.98px) {
        .loan-inv-search {
            max-width: none !important;
            width: 100% !important;
        }

        .loan-panel .dataTables_wrapper .row:first-child {
            row-gap: 0.6rem;
            margin-bottom: 0.5rem;
        }

        .loan-panel .dataTables_wrapper .dataTables_length {
            text-align: left !important;
        }

        .loan-panel .dataTables_wrapper .dataTables_filter {
            text-align: left !important;
            width: 100%;
        }

        .loan-panel .dataTables_wrapper .dataTables_filter label {
            display: flex;
            flex-direction: column;
            align-items: stretch;
            gap: 0.25rem;
            width: 100%;
            margin-bottom: 0;
            font-size: 0.78rem;
            font-weight: 600;
            color: #64748b;
        }

        .loan-panel .dataTables_wrapper .dataTables_filter input {
            width: 100% !important;
            margin-left: 0 !important;
            min-height: 38px;
            border-radius: 10px;
            font-size: 0.88rem;
        }

        .loan-panel .dataTables_wrapper .dataTables_info,
        .loan-panel .dataTables_wrapper .dataTables_paginate {
            text-align: center !important;
            justify-content: center;
        }

        .loan-panel .dataTables_wrapper .pagination {
            justify-content: center;
            margin-top: 0.4rem;
        }

        .loan-panel .table-responsive,
        .loan-modal .table-responsive {
            overflow-x: visible !important;
        }

        table.loan-mobile-cards {
            border-collapse: separate !important;
            border-spacing: 0 !important;
        }

        table.loan-mobile-cards thead {
            display: none !important;
        }

        table.loan-mobile-cards tbody {
            display: block;
            width: 100%;
        }

        table.loan-mobile-cards tbody tr {
            display: block;
            width: 100%;
            border-radius: 13px;
            padding: 0.75rem 0.9rem;
            margin-bottom: 0.75rem;
            border: 1px solid rgba(15, 23, 42, 0.09);
            background-color: #ffffff;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
        }

        html[data-bs-theme="dark"] table.loan-mobile-cards tbody tr {
            background-color: rgba(255, 255, 255, 0.03);
            border-color: rgba(255, 255, 255, 0.09);
            box-shadow: none;
        }

        table.loan-mobile-cards tbody td:not(.dataTables_empty) {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 0.75rem;
            width: 100% !important;
            padding: 0.4rem 0 !important;
            border: 0 !important;
            border-bottom: 1px dashed rgba(148, 163, 184, 0.24) !important;
            text-align: right !important;
            white-space: normal !important;
            font-size: 0.83rem;
        }

        table.loan-mobile-cards tbody td:not(.dataTables_empty)::before {
            content: attr(data-label);
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            color: #64748b;
            text-align: left;
            flex-shrink: 0;
            max-width: 42%;
            padding-top: 0.1rem;
        }

        html[data-bs-theme="dark"] table.loan-mobile-cards tbody td:not(.dataTables_empty)::before {
            color: #94a3b8;
        }

        table.loan-mobile-cards tbody td.loan-col-list {
            word-break: break-word;
        }

        table.loan-mobile-cards tbody td.loan-col-list ul {
            text-align: right;
        }

        table.loan-mobile-cards tbody td.loan-col-action {
            border-bottom: 0 !important;
            padding-top: 0.65rem !important;
            padding-bottom: 0.1rem !important;
            justify-content: flex-end;
        }

        table.loan-mobile-cards tbody td.loan-col-action::before {
            display: none !important;
        }

        table.loan-mobile-cards tbody td.loan-col-action .loan-action-group {
            width: 100%;
            justify-content: flex-end;
            flex-wrap: wrap;
        }

        table.loan-mobile-cards tbody td:last-child:not(.dataTables_empty):not(.loan-col-action) {
            border-bottom: 0 !important;
        }

        table.loan-mobile-cards tbody td.dataTables_empty {
            display: block;
            width: 100% !important;
            text-align: center !important;
            padding: 1.5rem 0.75rem !important;
            border: 0 !important;
        }
    }

    @media (max-width: 575.98px) {
        .loan-stat-card {
            display: grid !important;
            grid-template-columns: auto minmax(0, 1fr);
            column-gap: 0.6rem;
            row-gap: 0.25rem;
            align-items: center;
            padding: 0.8rem 0.85rem;
            border-radius: 13px;
        }

        .loan-stat-body {
            display: contents;
        }

        .loan-stat-icon {
            grid-column: 1;
            grid-row: 1;
            width: 34px;
            height: 34px;
            font-size: 0.96rem;
            border-radius: 9px;
        }

        .loan-stat-value {
            grid-column: 2;
            grid-row: 1;
            font-size: 1.25rem;
        }

        .loan-stat-label {
            grid-column: 1 / -1;
            grid-row: 2;
            margin-top: 0.1rem;
            font-size: 0.74rem;
            white-space: normal !important;
            overflow: visible !important;
            text-overflow: clip !important;
        }

        .loan-guardrail {
            padding: 0.8rem 0.9rem;
        }

        .loan-guardrail .btn {
            width: 100%;
        }

        .loan-header-actions {
            width: 100%;
            display: flex;
            gap: 0.5rem;
        }

        .loan-header-actions .btn {
            flex: 1 1 auto;
            justify-content: center;
            display: inline-flex;
            align-items: center;
        }

        .loan-duration-pill {
            border-radius: 10px;
            line-height: 1.35;
            text-align: left;
            display: flex;
            width: 100%;
        }

        .loan-modal .modal-dialog {
            margin: 0.5rem;
            max-width: calc(100% - 1rem);
        }

        .loan-modal .modal-dialog-scrollable {
            max-height: calc(100vh - 1rem);
            max-height: calc(100dvh - 1rem);
        }

        .loan-modal .modal-dialog-scrollable .modal-content {
            max-height: calc(100vh - 1rem);
            max-height: calc(100dvh - 1rem);
        }

        .loan-modal .modal-header {
            padding: 0.8rem 1rem;
        }

        .loan-modal .modal-body {
            padding: 0.9rem 1rem !important;
        }

        .loan-modal .modal-footer {
            padding: 0.75rem 1rem;
            gap: 0.5rem;
        }

        .loan-modal .modal-footer > .btn,
        .loan-modal .modal-footer > div {
            flex: 1 1 0;
        }

        .loan-modal .modal-footer > div > .btn,
        .loan-modal .modal-footer > .btn {
            width: 100%;
            display: inline-flex;
            justify-content: center;
            align-items: center;
        }
    }

    /* =========================================================
       Presensi Lab & Riwayat Presensi Components
       ========================================================= */
    .presensi-visit-card {
        position: relative;
        background-color: var(--bs-card-bg, #ffffff);
        border: 1px solid rgba(15, 23, 42, 0.08);
        border-left: 4px solid #cbd5e1;
        border-radius: 16px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
        height: 100%;
    }

    .presensi-visit-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 22px rgba(15, 23, 42, 0.07);
    }

    .presensi-visit-card.is-inside {
        border-left-color: #10b981;
    }

    .presensi-visit-card.is-waiting {
        border-left-color: #f59e0b;
    }

    .presensi-visit-card.is-ready {
        border-left-color: var(--bs-primary, #435ebe);
    }

    .presensi-visit-card.is-done {
        border-left-color: #64748b;
    }

    .presensi-visit-card.is-upcoming {
        border-left-color: #94a3b8;
    }

    html[data-bs-theme="dark"] .presensi-visit-card {
        background-color: #1b1e2c;
        border-color: rgba(255, 255, 255, 0.08);
        box-shadow: none;
    }

    html[data-bs-theme="dark"] .presensi-visit-card.is-inside {
        border-left-color: #34d399;
    }

    html[data-bs-theme="dark"] .presensi-visit-card.is-waiting {
        border-left-color: #fbbf24;
    }

    html[data-bs-theme="dark"] .presensi-visit-card.is-ready {
        border-left-color: var(--bs-primary, #435ebe);
    }

    html[data-bs-theme="dark"] .presensi-visit-card.is-done,
    html[data-bs-theme="dark"] .presensi-visit-card.is-upcoming {
        border-left-color: #475569;
    }

    /* 4-Segment Compact Mini Stepper */
    .presensi-mini-stepper {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 0.4rem;
    }

    .presensi-step-seg {
        display: flex;
        flex-direction: column;
        gap: 0.28rem;
        min-width: 0;
    }

    .presensi-step-bar {
        height: 4px;
        border-radius: 999px;
        background-color: #e2e8f0;
        transition: background-color 0.2s ease;
    }

    .presensi-step-label {
        font-size: 0.67rem;
        font-weight: 600;
        color: #94a3b8;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .presensi-step-seg.is-done .presensi-step-bar {
        background-color: #10b981;
    }

    .presensi-step-seg.is-done .presensi-step-label {
        color: #059669;
    }

    .presensi-step-seg.is-current .presensi-step-bar {
        background-color: var(--bs-primary, #435ebe);
    }

    .presensi-step-seg.is-current .presensi-step-label {
        color: var(--bs-primary, #435ebe);
        font-weight: 700;
    }

    .presensi-step-seg.is-warn .presensi-step-bar {
        background-color: #f59e0b;
    }

    .presensi-step-seg.is-warn .presensi-step-label {
        color: #d97706;
        font-weight: 700;
    }

    html[data-bs-theme="dark"] .presensi-step-bar {
        background-color: rgba(255, 255, 255, 0.1);
    }

    html[data-bs-theme="dark"] .presensi-step-label {
        color: #64748b;
    }

    html[data-bs-theme="dark"] .presensi-step-seg.is-done .presensi-step-label {
        color: #34d399;
    }

    html[data-bs-theme="dark"] .presensi-step-seg.is-current .presensi-step-label {
        color: #a5b4fc;
    }

    html[data-bs-theme="dark"] .presensi-step-seg.is-warn .presensi-step-label {
        color: #fbbf24;
    }

    /* Presensi Metadata Box inside Visit Card */
    .presensi-meta-box {
        border-radius: 12px;
        padding: 0.72rem 0.85rem;
        background-color: #f8fafc;
        border: 1px solid rgba(15, 23, 42, 0.06);
        font-size: 0.8rem;
    }

    html[data-bs-theme="dark"] .presensi-meta-box {
        background-color: rgba(255, 255, 255, 0.03);
        border-color: rgba(255, 255, 255, 0.07);
    }

    /* Filter Bar inside Riwayat Presensi Panel */
    .presensi-filter-panel {
        border-radius: 12px;
        padding: 0.85rem 1rem;
        background-color: #f8fafc;
        border: 1px solid rgba(15, 23, 42, 0.07);
    }

    html[data-bs-theme="dark"] .presensi-filter-panel {
        background-color: rgba(255, 255, 255, 0.03);
        border-color: rgba(255, 255, 255, 0.08);
    }

    /* =========================================================
       Logbook Review & Shared Card Components
       ========================================================= */
    .logbook-bulk-bar {
        border-radius: 12px;
        padding: 0.78rem 1rem;
        background-color: #f8fafc;
        border: 1px solid rgba(15, 23, 42, 0.08);
    }

    html[data-bs-theme="dark"] .logbook-bulk-bar {
        background-color: rgba(255, 255, 255, 0.035);
        border-color: rgba(255, 255, 255, 0.08);
    }

    .logbook-review-card {
        border-radius: 14px;
        padding: 1rem 1.1rem;
        background-color: var(--bs-card-bg, #ffffff);
        border: 1px solid rgba(15, 23, 42, 0.08);
        border-left: 4px solid #f59e0b;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.035);
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .logbook-review-card:hover {
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.06);
        border-color: rgba(var(--bs-primary-rgb), 0.3);
        border-left-color: var(--bs-primary, #435ebe);
    }

    html[data-bs-theme="dark"] .logbook-review-card {
        background-color: rgba(255, 255, 255, 0.025);
        border-color: rgba(255, 255, 255, 0.08);
        border-left-color: #fbbf24;
        box-shadow: none;
    }

    html[data-bs-theme="dark"] .logbook-review-card:hover {
        border-color: rgba(var(--bs-primary-rgb), 0.4);
        border-left-color: var(--bs-primary, #435ebe);
    }

    .logbook-section-box {
        border-radius: 10px;
        padding: 0.72rem 0.85rem;
        background-color: #f8fafc;
        border: 1px solid rgba(15, 23, 42, 0.06);
        height: 100%;
    }

    html[data-bs-theme="dark"] .logbook-section-box {
        background-color: rgba(255, 255, 255, 0.03);
        border-color: rgba(255, 255, 255, 0.07);
    }

    .logbook-auto-card {
        border-radius: 14px;
        padding: 1.05rem 1.15rem;
        background-color: #f8fafc;
        border: 1px solid rgba(15, 23, 42, 0.08);
        height: 100%;
    }

    html[data-bs-theme="dark"] .logbook-auto-card {
        background-color: rgba(255, 255, 255, 0.03);
        border-color: rgba(255, 255, 255, 0.08);
    }

    @media (max-width: 575.98px) {
        .logbook-bulk-bar {
            flex-direction: column;
            align-items: stretch !important;
            gap: 0.65rem;
        }

        .logbook-bulk-bar .btn {
            width: 100%;
        }

        .logbook-card-actions {
            width: 100%;
            display: flex;
            flex-wrap: wrap;
            gap: 0.45rem !important;
        }

        .logbook-card-actions .btn,
        .logbook-card-actions a {
            flex: 1 1 auto;
            justify-content: center;
            display: inline-flex;
            align-items: center;
        }
    }
</style>
