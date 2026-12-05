{{-- Halaman untuk monitoring presensi mahasiswa oleh Kalab, PLP, Satpam, dan Admin --}}
@extends('layouts.app')

@section('styles')
    @include('pages.partials.mahasiswa-loan-styles')
    <style>
        /* DataTables Controls & Pagination Alignment */
        .loan-panel .dataTables_wrapper .dataTables_length label {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            font-size: 0.82rem;
            font-weight: 500;
            color: #64748b;
            margin-bottom: 0;
        }

        .loan-panel .dataTables_wrapper .dataTables_length select {
            width: auto !important;
            display: inline-block !important;
            min-width: 68px;
            border-radius: 8px;
        }

        .loan-panel .dataTables_wrapper .dataTables_filter {
            text-align: right;
        }

        .loan-panel .dataTables_wrapper .dataTables_filter label {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 0;
            font-size: 0.82rem;
            font-weight: 600;
            color: #64748b;
        }

        .loan-panel .dataTables_wrapper .dataTables_filter input {
            border-radius: 10px;
            min-width: 230px;
        }

        .loan-panel .dataTables_wrapper .pagination {
            flex-wrap: wrap;
            row-gap: 0.35rem;
            margin-bottom: 0;
        }

        .monitoring-cell-val {
            min-width: 0;
            max-width: 100%;
            overflow-wrap: anywhere;
        }

        .monitoring-tujuan-text {
            max-width: 240px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .monitoring-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.5rem;
        }

        .monitoring-meta-group,
        .monitoring-btn-group {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .monitoring-auto-pill {
            font-size: 0.78rem;
            padding: 0.25rem 0.65rem;
            border-radius: 999px;
            border: 1px solid rgba(148, 163, 184, 0.35);
            background-color: rgba(148, 163, 184, 0.06);
            white-space: nowrap;
        }

        /* Mobile Card & Toolbar Ergonomics (< 768px) */
        @media (max-width: 767.98px) {
            .monitoring-toolbar {
                width: 100%;
                flex-direction: column;
                align-items: stretch;
                gap: 0.55rem;
            }

            .monitoring-meta-group {
                width: 100%;
                justify-content: space-between;
            }

            .monitoring-btn-group {
                width: 100%;
            }

            .monitoring-btn-group .btn {
                flex: 1 1 0;
                justify-content: center;
                display: inline-flex;
                align-items: center;
            }

            .loan-panel .dataTables_wrapper .dataTables_filter {
                text-align: left !important;
                width: 100%;
            }

            .loan-panel .dataTables_wrapper .dataTables_filter label {
                display: flex !important;
                flex-direction: column;
                align-items: stretch;
                gap: 0.3rem;
                width: 100%;
            }

            .loan-panel .dataTables_wrapper .dataTables_filter input {
                min-width: 0 !important;
                width: 100% !important;
                margin-left: 0 !important;
            }

            .loan-panel .dataTables_wrapper .dataTables_info {
                font-size: 0.78rem;
                padding-top: 0.25rem !important;
            }

            /* Primary Mahasiswa Cell as Full-Width Card Header */
            #presensiTable.loan-mobile-cards tbody td.monitoring-col-primary {
                display: block !important;
                text-align: left !important;
                padding: 0.1rem 0 0.6rem 0 !important;
                margin-bottom: 0.2rem !important;
                border-bottom: 1px solid rgba(148, 163, 184, 0.25) !important;
            }

            #presensiTable.loan-mobile-cards tbody td.monitoring-col-primary::before {
                display: none !important;
            }

            /* Clean Key-Value Rows Without Horizontal Crushing */
            #presensiTable.loan-mobile-cards tbody td:not(.dataTables_empty):not(.monitoring-col-primary):not(.loan-col-action) {
                align-items: flex-start;
                padding: 0.45rem 0 !important;
            }

            #presensiTable.loan-mobile-cards tbody td:not(.dataTables_empty):not(.monitoring-col-primary):not(.loan-col-action)::before {
                max-width: 36%;
                padding-top: 0.12rem;
            }

            #presensiTable.loan-mobile-cards tbody td .monitoring-cell-val {
                flex: 1 1 0;
                text-align: right;
            }

            #presensiTable.loan-mobile-cards tbody td .loan-badge {
                white-space: normal;
                text-align: right;
                line-height: 1.3;
            }

            .monitoring-tujuan-text {
                max-width: 100%;
                white-space: normal;
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }

            /* Hide Empty Action Row on Mobile; Full-Width Button When PDF Exists */
            #presensiTable.loan-mobile-cards tbody td.loan-col-action.is-empty-action {
                display: none !important;
            }

            #presensiTable.loan-mobile-cards tbody td.loan-col-action {
                padding-top: 0.65rem !important;
            }

            #presensiTable.loan-mobile-cards tbody td.loan-col-action .loan-action-group,
            #presensiTable.loan-mobile-cards tbody td.loan-col-action .loan-action-btn {
                width: 100%;
                justify-content: center;
            }

            #presensiTable.loan-mobile-cards tbody tr.has-no-pdf td[data-label="Status"] {
                border-bottom: 0 !important;
                padding-bottom: 0.1rem !important;
            }
        }
    </style>
@endsection

@section('content')
    {{-- 4 Summary KPI Cards --}}
    <div class="row row-cols-2 row-cols-lg-4 g-2 g-sm-3 mb-3">
        <div class="col">
            <div class="loan-stat-card d-flex align-items-center justify-content-between gap-2">
                <div class="loan-stat-body min-w-0">
                    <div class="loan-stat-value" id="statDidalam">{{ $stats['didalam'] ?? 0 }}</div>
                    <div class="loan-stat-label text-truncate">Sedang di Dalam Lab</div>
                </div>
                <div class="loan-stat-icon icon-bg-green">
                    <i class="bi bi-door-open-fill"></i>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="loan-stat-card d-flex align-items-center justify-content-between gap-2">
                <div class="loan-stat-body min-w-0">
                    <div class="loan-stat-value" id="statMenunggu">{{ $stats['menunggu'] ?? 0 }}</div>
                    <div class="loan-stat-label text-truncate">Menunggu Konfirmasi</div>
                </div>
                <div class="loan-stat-icon icon-bg-amber">
                    <i class="bi bi-hourglass-split"></i>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="loan-stat-card d-flex align-items-center justify-content-between gap-2">
                <div class="loan-stat-body min-w-0">
                    <div class="loan-stat-value" id="statSelesaiHariIni">{{ $stats['selesai_hari_ini'] ?? 0 }}</div>
                    <div class="loan-stat-label text-truncate">Selesai Hari Ini</div>
                </div>
                <div class="loan-stat-icon icon-bg-indigo">
                    <i class="bi bi-check-all"></i>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="loan-stat-card d-flex align-items-center justify-content-between gap-2">
                <div class="loan-stat-body min-w-0">
                    <div class="loan-stat-value" id="statBelumHadirHariIni">{{ $stats['belum_hadir_hari_ini'] ?? 0 }}</div>
                    <div class="loan-stat-label text-truncate">Belum Hadir Hari Ini</div>
                </div>
                <div class="loan-stat-icon icon-bg-teal">
                    <i class="bi bi-calendar-check"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Cohesive Monitoring Panel --}}
    <section class="section">
        <div class="card loan-panel">
            <div class="card-header px-3 px-sm-4 py-3">
                <div class="d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-center gap-3">
                    <div class="d-flex align-items-center gap-2 gap-sm-3">
                        <div class="loan-icon-box icon-bg-indigo">
                            <i class="bi bi-display-fill"></i>
                        </div>
                        <div>
                            <h5 class="loan-section-title">Monitoring Presensi Laboratorium</h5>
                            <p class="loan-section-sub">
                                @if ($isScopedRole)
                                    Pantau aktivitas masuk, keluar, dan kehadiran mahasiswa pada laboratorium yang Anda kelola.
                                @else
                                    Pantau aktivitas masuk, keluar, dan kehadiran mahasiswa secara real-time di seluruh laboratorium.
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="monitoring-toolbar flex-shrink-0">
                        <div class="monitoring-meta-group">
                            <span class="loan-badge is-secondary" id="lastUpdatedBadge" title="Waktu pembaruan data terakhir">
                                <i class="bi bi-clock"></i><span id="lastUpdatedText">Memuat...</span>
                            </span>

                            <div class="form-check form-switch mb-0 d-inline-flex align-items-center gap-1 monitoring-auto-pill">
                                <input class="form-check-input m-0" type="checkbox" id="autoRefreshToggle" style="cursor: pointer;">
                                <label class="form-check-label fw-semibold" for="autoRefreshToggle" style="cursor: pointer;">
                                    Auto 30d
                                </label>
                            </div>
                        </div>

                        <div class="monitoring-btn-group">
                            <button type="button"
                                class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold d-md-none"
                                data-bs-toggle="collapse"
                                data-bs-target="#monitoringFilterCollapse"
                                aria-expanded="false"
                                aria-controls="monitoringFilterCollapse">
                                <i class="bi bi-funnel me-1"></i>Filter
                            </button>

                            <button type="button" id="btnRefreshMonitoring"
                                class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold">
                                <i class="bi bi-arrow-clockwise me-1"></i>Refresh
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Scrollable Quick Status Filter Pills --}}
                <div class="scroll-cue-wrapper mt-3">
                    <div class="scroll-cue-list loan-filter-pills" id="statusFilterPills" role="tablist" aria-label="Filter Status Presensi">
                        <button type="button" class="loan-filter-pill active" data-status="didalam">
                            <i class="bi bi-door-open-fill me-1"></i>Di Dalam Lab
                            <span class="badge bg-light text-dark rounded-pill ms-1" id="pillCountDidalam">{{ $stats['didalam'] ?? 0 }}</span>
                        </button>
                        <button type="button" class="loan-filter-pill" data-status="menunggu_konfirmasi">
                            <i class="bi bi-hourglass-split me-1"></i>Menunggu Konfirmasi
                            <span class="badge bg-warning text-dark rounded-pill ms-1" id="pillCountMenunggu">{{ $stats['menunggu'] ?? 0 }}</span>
                        </button>
                        <button type="button" class="loan-filter-pill" data-status="selesai">
                            <i class="bi bi-check-all me-1"></i>Selesai
                        </button>
                        <button type="button" class="loan-filter-pill" data-status="belum_hadir">
                            <i class="bi bi-clock me-1"></i>Belum Hadir
                        </button>
                        <button type="button" class="loan-filter-pill" data-status="tidak_hadir">
                            <i class="bi bi-x-circle me-1"></i>Tidak Hadir
                        </button>
                        <button type="button" class="loan-filter-pill" data-status="">
                            <i class="bi bi-list-ul me-1"></i>Semua Status
                        </button>
                    </div>
                    <span class="scroll-cue-chevron" aria-hidden="true"><i class="bi bi-chevron-right"></i></span>
                </div>

                {{-- Collapsible Filter Bar (Always visible >= 768px) --}}
                <div class="collapse d-md-block mt-3" id="monitoringFilterCollapse">
                    <div class="presensi-filter-panel">
                        <div class="row g-2 g-sm-3 align-items-end">
                            <div class="col-12 col-sm-6 col-md-3">
                                <label for="filter_approval_with_status" class="form-label small fw-semibold mb-1">Status Presensi</label>
                                <select class="form-select form-select-sm" id="filter_approval_with_status">
                                    <option value="didalam" selected>Di Dalam Lab</option>
                                    <option value="menunggu_konfirmasi">Menunggu Konfirmasi (Semua)</option>
                                    <option value="menunggu_konfirmasi_masuk">Menunggu Konfirmasi Masuk</option>
                                    <option value="menunggu_konfirmasi_keluar">Menunggu Konfirmasi Keluar</option>
                                    <option value="selesai">Selesai</option>
                                    <option value="belum_hadir">Belum Hadir</option>
                                    <option value="tidak_hadir">Tidak Hadir</option>
                                    <option value="">Semua Status</option>
                                </select>
                            </div>
                            <div class="col-12 col-sm-6 col-md-3">
                                <label for="filter_lab" class="form-label small fw-semibold mb-1">Laboratorium</label>
                                <select class="form-select form-select-sm" id="filter_lab">
                                    <option value="">{{ $isScopedRole ? 'Semua Lab Kelolaan' : 'Semua Laboratorium' }}</option>
                                    @foreach ($labList as $lab)
                                        <option value="{{ $lab->id }}">
                                            {{ $lab->nama_lab }}{{ $lab->kode_lab ? ' (' . $lab->kode_lab . ')' : '' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-sm-6 col-md-2">
                                <label for="filter_tanggal_mulai" class="form-label small fw-semibold mb-1">Dari Tanggal</label>
                                <input type="date" class="form-control form-control-sm" id="filter_tanggal_mulai">
                            </div>
                            <div class="col-12 col-sm-6 col-md-2">
                                <label for="filter_tanggal_selesai" class="form-label small fw-semibold mb-1">Sampai Tanggal</label>
                                <input type="date" class="form-control form-control-sm" id="filter_tanggal_selesai">
                            </div>
                            <div class="col-12 col-md-2">
                                <div class="d-flex gap-2">
                                    <button type="button" id="btnQuickToday"
                                        class="btn btn-outline-primary btn-sm rounded-3 fw-semibold flex-grow-1"
                                        title="Filter tanggal hari ini">
                                        <i class="bi bi-calendar-event me-1"></i>Hari Ini
                                    </button>
                                    <button type="button" id="btnResetFilter"
                                        class="btn btn-outline-secondary btn-sm rounded-3 fw-semibold px-3"
                                        title="Reset semua filter">
                                        <i class="bi bi-arrow-counterclockwise"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-body px-3 px-sm-4 py-3">
                <div id="monitoringLoading" class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-3 text-muted small mb-0">Memuat data monitoring presensi...</p>
                </div>

                <div id="monitoringEmptyState" class="text-center py-5 px-3 d-none">
                    <div class="loan-icon-box icon-bg-indigo mx-auto mb-3"
                        style="width: 56px; height: 56px; font-size: 1.5rem; border-radius: 16px;">
                        <i class="bi bi-calendar-x" id="monitoringEmptyIcon"></i>
                    </div>
                    <h6 class="fw-bold mb-1" id="monitoringEmptyTitle">Belum Ada Data Presensi</h6>
                    <p class="text-muted small mb-3" id="monitoringEmptyDesc">
                        Tidak ditemukan data presensi yang sesuai dengan filter yang dipilih.
                    </p>
                    <div class="d-flex flex-column flex-sm-row justify-content-center gap-2 mx-auto" style="max-width: 340px;">
                        <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-4 fw-semibold" id="btnEmptyReset">
                            <i class="bi bi-arrow-counterclockwise me-1"></i>Lihat Semua Status
                        </button>
                        <button type="button" class="btn btn-primary btn-sm rounded-pill px-4 fw-semibold" id="btnEmptyRetry">
                            <i class="bi bi-arrow-clockwise me-1"></i>Muat Ulang
                        </button>
                    </div>
                </div>

                <div class="table-responsive d-none" id="monitoringTableWrapper">
                    <table class="table table-hover loan-table loan-mobile-cards align-middle w-100" id="presensiTable">
                        <thead>
                            <tr>
                                <th>Mahasiswa</th>
                                <th>Lab &amp; Tujuan</th>
                                <th>Tanggal &amp; Jadwal</th>
                                <th>Presensi Masuk</th>
                                <th>Presensi Keluar</th>
                                <th class="text-center">Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
    <script>
        $(document).ready(function () {
            const monitoringUrl = '{{ route('presensi.monitoring') }}';
            const todayIso = '{{ $todayStr }}';
            let dataTableInstance = null;
            let autoRefreshTimer = null;

            const indonesianDataTableLang = {
                sEmptyTable: 'Tidak ada data yang tersedia pada tabel ini',
                sProcessing: 'Sedang memproses...',
                sLengthMenu: 'Tampilkan _MENU_ data',
                sZeroRecords: 'Tidak ditemukan data yang sesuai',
                sInfo: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
                sInfoEmpty: 'Menampilkan 0 data',
                sInfoFiltered: '(disaring dari _MAX_ total data)',
                sSearch: 'Cari:',
                searchPlaceholder: 'Nama, NRP, lab, satpam...',
                oPaginate: {
                    sFirst: '«',
                    sPrevious: '‹',
                    sNext: '›',
                    sLast: '»'
                }
            };

            function escapeHtml(str) {
                return String(str ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            function getStatusBadge(status) {
                switch (status) {
                    case 'menunggu_konfirmasi_masuk':
                        return '<span class="loan-badge is-warning"><i class="bi bi-hourglass-split"></i>ACC Masuk</span>';
                    case 'menunggu_konfirmasi_keluar':
                        return '<span class="loan-badge is-warning"><i class="bi bi-hourglass-split"></i>ACC Keluar</span>';
                    case 'didalam':
                        return '<span class="loan-badge is-success"><i class="bi bi-door-open-fill"></i>Di Dalam Lab</span>';
                    case 'selesai':
                        return '<span class="loan-badge is-secondary"><i class="bi bi-check-all"></i>Selesai</span>';
                    case 'belum_hadir':
                        return '<span class="loan-badge is-info"><i class="bi bi-clock"></i>Belum Hadir</span>';
                    case 'tidak_hadir':
                        return '<span class="loan-badge is-danger"><i class="bi bi-x-circle-fill"></i>Tidak Hadir</span>';
                    default:
                        return '<span class="loan-badge is-secondary">' + escapeHtml(status) + '</span>';
                }
            }

            function renderMasukCell(item) {
                if (item.jam_masuk) {
                    const satpamLine = item.satpam_masuk
                        ? `<small class="text-muted d-block mt-1"><i class="bi bi-shield-check me-1"></i>${escapeHtml(item.satpam_masuk)}</small>`
                        : '';
                    return `
                        <div class="monitoring-cell-val">
                            <span class="text-success fw-semibold">
                                <i class="bi bi-box-arrow-in-right me-1"></i>${escapeHtml(item.jam_masuk)}
                            </span>
                            ${satpamLine}
                        </div>
                    `;
                }
                if (item.status_presensi === 'menunggu_konfirmasi_masuk') {
                    const targetSatpam = item.satpam_masuk ? ` (${escapeHtml(item.satpam_masuk)})` : '';
                    return `<div class="monitoring-cell-val"><span class="text-warning fw-semibold small"><i class="bi bi-hourglass-split me-1"></i>Menunggu ACC${targetSatpam}</span></div>`;
                }
                return '<div class="monitoring-cell-val"><span class="text-muted">-</span></div>';
            }

            function renderKeluarCell(item) {
                if (item.jam_keluar) {
                    const durasiBadge = item.durasi
                        ? `<small class="text-primary fw-semibold d-block mt-1"><i class="bi bi-stopwatch me-1"></i>${escapeHtml(item.durasi)}</small>`
                        : '';
                    const satpamLine = item.satpam_keluar
                        ? `<small class="text-muted d-block"><i class="bi bi-shield-check me-1"></i>${escapeHtml(item.satpam_keluar)}</small>`
                        : '';
                    return `
                        <div class="monitoring-cell-val">
                            <span class="text-danger fw-semibold">
                                <i class="bi bi-box-arrow-right me-1"></i>${escapeHtml(item.jam_keluar)}
                            </span>
                            ${durasiBadge}
                            ${satpamLine}
                        </div>
                    `;
                }
                if (item.status_presensi === 'menunggu_konfirmasi_keluar') {
                    const targetSatpam = item.satpam_keluar ? ` (${escapeHtml(item.satpam_keluar)})` : '';
                    return `<div class="monitoring-cell-val"><span class="text-warning fw-semibold small"><i class="bi bi-hourglass-split me-1"></i>Menunggu ACC${targetSatpam}</span></div>`;
                }
                if (item.status_presensi === 'didalam') {
                    return '<div class="monitoring-cell-val"><span class="text-success small fw-medium">Masih di dalam lab</span></div>';
                }
                return '<div class="monitoring-cell-val"><span class="text-muted">-</span></div>';
            }

            function updateStats(stats, updatedAt) {
                if (stats) {
                    $('#statDidalam').text(stats.didalam ?? 0);
                    $('#statMenunggu').text(stats.menunggu ?? 0);
                    $('#statSelesaiHariIni').text(stats.selesai_hari_ini ?? 0);
                    $('#statBelumHadirHariIni').text(stats.belum_hadir_hari_ini ?? 0);
                    $('#pillCountDidalam').text(stats.didalam ?? 0);
                    $('#pillCountMenunggu').text(stats.menunggu ?? 0);
                }
                if (updatedAt) {
                    $('#lastUpdatedText').text('Update ' + updatedAt);
                }
            }

            function syncStatusPills(selectedStatus) {
                const normalized = selectedStatus ?? '';
                const matchedPill = $('#statusFilterPills .loan-filter-pill').filter(function () {
                    return String($(this).data('status') ?? '') === normalized;
                });

                $('#statusFilterPills .loan-filter-pill').removeClass('active');
                if (matchedPill.length > 0) {
                    matchedPill.addClass('active');
                }
            }

            function renderTable(rows) {
                if (dataTableInstance) {
                    dataTableInstance.destroy();
                    dataTableInstance = null;
                }

                const tbody = $('#presensiTable tbody');
                tbody.empty();

                rows.forEach((item) => {
                    const nrpEmail = item.mahasiswa_nrp
                        ? `NRP: ${escapeHtml(item.mahasiswa_nrp)}`
                        : escapeHtml(item.mahasiswa_email || '-');

                    const labCodeText = item.lab_code && item.lab_code !== '-'
                        ? ` (${escapeHtml(item.lab_code)})`
                        : '';

                    const hasPdf = Boolean(item.can_download_pdf && item.pdf_url);
                    const pdfBtn = hasPdf
                        ? `<div class="loan-action-group">
                                <a href="${escapeHtml(item.pdf_url)}" target="_blank" class="btn btn-sm btn-outline-danger loan-action-btn" title="Cetak Surat Peminjaman PDF">
                                    <i class="bi bi-file-earmark-pdf"></i><span>Surat Peminjaman (PDF)</span>
                                </a>
                           </div>`
                        : '<span class="text-muted">-</span>';

                    const rowHtml = `
                        <tr data-status="${escapeHtml(item.status_presensi)}" class="${hasPdf ? '' : 'has-no-pdf'}">
                            <td data-label="Mahasiswa" class="monitoring-col-primary">
                                <div class="d-flex align-items-center justify-content-between gap-2">
                                    <div class="min-w-0">
                                        <div class="fw-bold text-wrap lh-sm">${escapeHtml(item.mahasiswa_name)}</div>
                                        <small class="text-muted d-block text-break mt-1">${nrpEmail}</small>
                                    </div>
                                </div>
                            </td>
                            <td data-label="Lab & Tujuan" class="loan-col-list">
                                <div class="monitoring-cell-val">
                                    <span class="loan-badge is-primary mb-1">${escapeHtml(item.lab_name)}${labCodeText}</span>
                                    <div class="small text-muted monitoring-tujuan-text" title="${escapeHtml(item.tujuan)}">
                                        ${escapeHtml(item.tujuan)}
                                    </div>
                                </div>
                            </td>
                            <td data-label="Tanggal & Jadwal" data-order="${escapeHtml(item.tanggal_sort || '')}">
                                <div class="monitoring-cell-val">
                                    <div class="fw-semibold">${escapeHtml(item.tanggal_presensi)}</div>
                                    <small class="text-muted d-block mt-1">${escapeHtml(item.hari_presensi)} &bull; ${escapeHtml(item.jadwal_range)}</small>
                                </div>
                            </td>
                            <td data-label="Presensi Masuk">
                                ${renderMasukCell(item)}
                            </td>
                            <td data-label="Presensi Keluar">
                                ${renderKeluarCell(item)}
                            </td>
                            <td data-label="Status" class="text-center">
                                <div class="monitoring-cell-val">
                                    ${getStatusBadge(item.status_presensi)}
                                </div>
                            </td>
                            <td data-label="Aksi" class="text-end loan-col-action ${hasPdf ? '' : 'is-empty-action'}">
                                ${pdfBtn}
                            </td>
                        </tr>
                    `;
                    tbody.append(rowHtml);
                });

                dataTableInstance = $('#presensiTable').DataTable({
                    responsive: false,
                    autoWidth: false,
                    pagingType: 'simple_numbers',
                    pageLength: 25,
                    order: [[2, 'desc']],
                    dom: "<'row g-2 align-items-center mb-3'<'col-12 col-md-5'l><'col-12 col-md-7'f>>" +
                         "<'row'<'col-12'tr>>" +
                         "<'row g-2 align-items-center mt-2'<'col-12 col-md-5'i><'col-12 col-md-7'p>>",
                    language: indonesianDataTableLang,
                    columnDefs: [
                        { orderable: false, targets: [6] }
                    ]
                });
            }

            function loadMonitoringData(options = {}) {
                const silent = Boolean(options.silent);
                const status = $('#filter_approval_with_status').val();
                const labId = $('#filter_lab').val();
                const tanggalMulai = $('#filter_tanggal_mulai').val();
                const tanggalSelesai = $('#filter_tanggal_selesai').val();

                syncStatusPills(status);

                if (!silent) {
                    $('#monitoringLoading').removeClass('d-none');
                    $('#monitoringEmptyState').addClass('d-none');
                    $('#monitoringTableWrapper').addClass('d-none');
                }

                $('#btnRefreshMonitoring').prop('disabled', true);

                $.ajax({
                    url: monitoringUrl,
                    method: 'GET',
                    data: {
                        status: status,
                        lab_id: labId,
                        tanggal_mulai: tanggalMulai,
                        tanggal_selesai: tanggalSelesai
                    },
                    success(response) {
                        $('#monitoringLoading').addClass('d-none');
                        $('#btnRefreshMonitoring').prop('disabled', false);
                        updateStats(response.stats, response.updated_at);

                        if (!response.data || response.data.length === 0) {
                            if (dataTableInstance) {
                                dataTableInstance.destroy();
                                dataTableInstance = null;
                            }
                            $('#presensiTable tbody').empty();
                            $('#monitoringTableWrapper').addClass('d-none');
                            $('#monitoringEmptyIcon').attr('class', 'bi bi-calendar-x');
                            $('#monitoringEmptyTitle').text('Belum Ada Data Presensi');
                            $('#monitoringEmptyDesc').text('Tidak ditemukan catatan presensi yang sesuai dengan filter yang dipilih.');
                            $('#monitoringEmptyState').removeClass('d-none');
                            return;
                        }

                        $('#monitoringEmptyState').addClass('d-none');
                        renderTable(response.data);
                        $('#monitoringTableWrapper').removeClass('d-none');
                    },
                    error() {
                        $('#monitoringLoading').addClass('d-none');
                        $('#btnRefreshMonitoring').prop('disabled', false);
                        $('#monitoringTableWrapper').addClass('d-none');
                        $('#monitoringEmptyIcon').attr('class', 'bi bi-exclamation-triangle-fill text-danger');
                        $('#monitoringEmptyTitle').text('Gagal Memuat Data');
                        $('#monitoringEmptyDesc').text('Terjadi gangguan saat mengambil data monitoring presensi. Silakan coba lagi.');
                        $('#monitoringEmptyState').removeClass('d-none');
                    }
                });
            }

            $('#statusFilterPills .loan-filter-pill').on('click', function () {
                const targetStatus = String($(this).data('status') ?? '');
                $('#filter_approval_with_status').val(targetStatus);
                loadMonitoringData();
            });

            $('#filter_approval_with_status, #filter_lab, #filter_tanggal_mulai, #filter_tanggal_selesai').on('change', function () {
                loadMonitoringData();
            });

            $('#btnQuickToday').on('click', function () {
                $('#filter_tanggal_mulai').val(todayIso);
                $('#filter_tanggal_selesai').val(todayIso);
                loadMonitoringData();
            });

            function resetAllFilters(targetStatus = '') {
                $('#filter_approval_with_status').val(targetStatus);
                $('#filter_lab').val('');
                $('#filter_tanggal_mulai').val('');
                $('#filter_tanggal_selesai').val('');
                loadMonitoringData();
            }

            $('#btnResetFilter').on('click', function () {
                resetAllFilters('didalam');
            });

            $('#btnEmptyReset').on('click', function () {
                resetAllFilters('');
            });

            $('#btnRefreshMonitoring, #btnEmptyRetry').on('click', function () {
                loadMonitoringData();
            });

            $('#autoRefreshToggle').on('change', function () {
                if (this.checked) {
                    if (autoRefreshTimer) {
                        clearInterval(autoRefreshTimer);
                    }
                    autoRefreshTimer = setInterval(function () {
                        loadMonitoringData({ silent: true });
                    }, 30000);
                } else if (autoRefreshTimer) {
                    clearInterval(autoRefreshTimer);
                    autoRefreshTimer = null;
                }
            });

            loadMonitoringData();
        });
    </script>
@endsection
