@extends('layouts.app')

@section('styles')
    <link rel="stylesheet" href="{{ asset('select2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('select2/css/select2-bootstrap-5-theme.min.css') }}">
    @include('pages.partials.mahasiswa-loan-styles')
    <style>
        .admin-loan-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 0.02em;
            background-color: rgba(var(--bs-primary-rgb), 0.14);
            color: var(--bs-primary, #435ebe);
            border: 1px solid rgba(var(--bs-primary-rgb), 0.24);
        }

        html[data-bs-theme="dark"] .admin-loan-avatar {
            background-color: rgba(var(--bs-primary-rgb), 0.24);
            color: #c7d2fe;
            border-color: rgba(255, 255, 255, 0.12);
        }

        .admin-loan-cell-val {
            min-width: 0;
            max-width: 100%;
            overflow-wrap: anywhere;
        }

        .admin-tujuan-text {
            max-width: 240px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .admin-loan-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.5rem;
        }

        /* Select2 Alignment inside Compact Filter Panel */
        .presensi-filter-panel .select2-container {
            width: 100% !important;
        }

        .presensi-filter-panel .select2-container--bootstrap-5 .select2-selection {
            min-height: 31px;
            padding: 0.22rem 0.65rem;
            font-size: 0.85rem;
            border-radius: 0.375rem;
            display: flex;
            align-items: center;
        }

        .presensi-filter-panel .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
            line-height: 1.35;
            padding-left: 0;
        }

        [data-bs-theme="dark"] .select2-container--bootstrap-5 .select2-selection {
            background-color: #1b1e2c;
            border-color: rgba(255, 255, 255, 0.14);
            color: #e2e8f0;
        }

        [data-bs-theme="dark"] .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered,
        [data-bs-theme="dark"] .select2-container--bootstrap-5 .select2-selection--single .select2-selection__placeholder {
            color: #e2e8f0;
        }

        [data-bs-theme="dark"] .select2-dropdown {
            background-color: #1b1e2c;
            border-color: rgba(255, 255, 255, 0.14);
            color: #e2e8f0;
        }

        [data-bs-theme="dark"] .select2-container--bootstrap-5 .select2-search__field {
            background-color: #111420;
            border-color: rgba(255, 255, 255, 0.16);
            color: #f8fafc;
        }

        [data-bs-theme="dark"] .select2-container--bootstrap-5 .select2-results__option--highlighted[aria-selected] {
            background-color: var(--bs-primary, #435ebe);
            color: #ffffff;
        }

        /* DataTables Top/Bottom Controls */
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

        /* Detail Modal Clean Cards */
        .admin-detail-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.75rem;
        }

        .admin-detail-item {
            background-color: #f8fafc;
            border: 1px solid rgba(15, 23, 42, 0.07);
            border-radius: 12px;
            padding: 0.72rem 0.9rem;
        }

        .admin-detail-item.is-full {
            grid-column: 1 / -1;
        }

        .admin-detail-label {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            margin-bottom: 0.25rem;
        }

        .admin-detail-value {
            font-size: 0.88rem;
            font-weight: 600;
            color: #0f172a;
            overflow-wrap: anywhere;
        }

        html[data-bs-theme="dark"] .admin-detail-item {
            background-color: rgba(255, 255, 255, 0.03);
            border-color: rgba(255, 255, 255, 0.08);
        }

        html[data-bs-theme="dark"] .admin-detail-label {
            color: #94a3b8;
        }

        html[data-bs-theme="dark"] .admin-detail-value {
            color: #f1f5f9;
        }

        /* Perfected Mobile Card & Controls (< 768px) */
        @media (max-width: 767.98px) {
            .admin-loan-toolbar {
                width: 100%;
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 0.45rem;
            }

            .admin-loan-toolbar .btn-filter-mobile {
                grid-column: 1 / -1;
            }

            .admin-loan-toolbar .btn {
                width: 100%;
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

            #adminPeminjamanTable.loan-mobile-cards tbody td.admin-loan-col-primary {
                display: block !important;
                text-align: left !important;
                padding: 0.1rem 0 0.65rem 0 !important;
                margin-bottom: 0.2rem !important;
                border-bottom: 1px solid rgba(148, 163, 184, 0.25) !important;
            }

            #adminPeminjamanTable.loan-mobile-cards tbody td.admin-loan-col-primary::before {
                display: none !important;
            }

            #adminPeminjamanTable.loan-mobile-cards tbody td:not(.dataTables_empty):not(.admin-loan-col-primary):not(.loan-col-action) {
                align-items: flex-start;
                padding: 0.45rem 0 !important;
            }

            #adminPeminjamanTable.loan-mobile-cards tbody td:not(.dataTables_empty):not(.admin-loan-col-primary):not(.loan-col-action)::before {
                max-width: 36%;
                padding-top: 0.12rem;
            }

            #adminPeminjamanTable.loan-mobile-cards tbody td .admin-loan-cell-val {
                flex: 1 1 0;
                text-align: right;
            }

            #adminPeminjamanTable.loan-mobile-cards tbody td .loan-badge {
                white-space: normal;
                text-align: right;
                line-height: 1.3;
            }

            .admin-tujuan-text {
                max-width: 100%;
                white-space: normal;
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }

            #adminPeminjamanTable.loan-mobile-cards tbody td.loan-col-action {
                padding-top: 0.7rem !important;
            }

            #adminPeminjamanTable.loan-mobile-cards tbody td.loan-col-action .loan-action-group {
                display: flex;
                width: 100%;
                gap: 0.45rem;
            }

            #adminPeminjamanTable.loan-mobile-cards tbody td.loan-col-action .loan-action-btn {
                flex: 1 1 0;
                min-height: 36px;
                justify-content: center;
            }

            .admin-detail-grid {
                grid-template-columns: 1fr;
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
                    <div class="loan-stat-value" id="statAdminTotal">{{ $stats['total'] ?? 0 }}</div>
                    <div class="loan-stat-label text-truncate">Total Pengajuan</div>
                </div>
                <div class="loan-stat-icon icon-bg-indigo">
                    <i class="bi bi-collection-fill"></i>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="loan-stat-card d-flex align-items-center justify-content-between gap-2">
                <div class="loan-stat-body min-w-0">
                    <div class="loan-stat-value" id="statAdminPending">{{ $stats['pending'] ?? 0 }}</div>
                    <div class="loan-stat-label text-truncate">Menunggu Persetujuan</div>
                </div>
                <div class="loan-stat-icon icon-bg-amber">
                    <i class="bi bi-hourglass-split"></i>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="loan-stat-card d-flex align-items-center justify-content-between gap-2">
                <div class="loan-stat-body min-w-0">
                    <div class="loan-stat-value" id="statAdminApproved">{{ $stats['approved'] ?? 0 }}</div>
                    <div class="loan-stat-label text-truncate">Disetujui &amp; Selesai</div>
                </div>
                <div class="loan-stat-icon icon-bg-green">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="loan-stat-card d-flex align-items-center justify-content-between gap-2">
                <div class="loan-stat-body min-w-0">
                    <div class="loan-stat-value" id="statAdminHistory">{{ $stats['history'] ?? 0 }}</div>
                    <div class="loan-stat-label text-truncate">Ditolak / Batal / Exp</div>
                </div>
                <div class="loan-stat-icon icon-bg-red">
                    <i class="bi bi-x-circle-fill"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Cohesive Panel --}}
    <section class="section">
        <div class="card loan-panel">
            <div class="card-header px-3 px-sm-4 py-3">
                <div class="d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-center gap-3">
                    <div class="d-flex align-items-center gap-2 gap-sm-3">
                        <div class="loan-icon-box icon-bg-indigo">
                            <i class="bi bi-list-stars"></i>
                        </div>
                        <div>
                            <h5 class="loan-section-title">Rekap Semua Peminjaman Lab</h5>
                            <p class="loan-section-sub">Pantau seluruh transaksi peminjaman ruang laboratorium, tinjau status persetujuan, dan ekspor laporan resmi.</p>
                        </div>
                    </div>

                    <div class="admin-loan-toolbar flex-shrink-0">
                        <button type="button"
                            class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold d-md-none btn-filter-mobile"
                            data-bs-toggle="collapse"
                            data-bs-target="#adminLoanFilterCollapse"
                            aria-expanded="false"
                            aria-controls="adminLoanFilterCollapse">
                            <i class="bi bi-funnel me-1"></i>Filter &amp; Pencarian
                        </button>

                        <a href="{{ route('peminjaman.admin.export-excel') }}" id="btnExportExcel"
                            class="btn btn-success btn-sm rounded-pill px-3 fw-semibold">
                            <i class="bi bi-file-earmark-excel-fill me-1"></i>Export Excel
                        </a>

                        <a href="{{ route('peminjaman.admin.export-pdf') }}" id="btnExportPdf" target="_blank"
                            class="btn btn-danger btn-sm rounded-pill px-3 fw-semibold">
                            <i class="bi bi-file-earmark-pdf-fill me-1"></i>Export PDF
                        </a>
                    </div>
                </div>

                {{-- Scrollable Status Filter Pills --}}
                <div class="scroll-cue-wrapper mt-3">
                    <div class="scroll-cue-list loan-filter-pills" id="adminStatusPills" role="tablist" aria-label="Filter Status Peminjaman">
                        <button type="button" class="loan-filter-pill active" data-status="">
                            <i class="bi bi-grid-fill me-1"></i>Semua
                        </button>
                        <button type="button" class="loan-filter-pill" data-status="pending">
                            <i class="bi bi-hourglass-split me-1"></i>Menunggu Persetujuan
                            <span class="badge bg-warning text-dark rounded-pill ms-1" id="pillAdminPending">{{ $stats['pending'] ?? 0 }}</span>
                        </button>
                        <button type="button" class="loan-filter-pill" data-status="approved">
                            <i class="bi bi-check-circle me-1"></i>Disetujui &amp; Selesai
                        </button>
                        <button type="button" class="loan-filter-pill" data-status="history">
                            <i class="bi bi-clock-history me-1"></i>Ditolak / Batal / Exp
                        </button>
                    </div>
                    <span class="scroll-cue-chevron" aria-hidden="true"><i class="bi bi-chevron-right"></i></span>
                </div>

                {{-- Collapsible Multi-Filter Panel (Always visible >= 768px) --}}
                <div class="collapse d-md-block mt-3" id="adminLoanFilterCollapse">
                    <div class="presensi-filter-panel">
                        <div class="row g-2 g-sm-3 align-items-end">
                            <div class="col-12 col-md-3">
                                <label for="mahasiswa_filter" class="form-label small fw-semibold mb-1">Mahasiswa</label>
                                <select id="mahasiswa_filter" class="form-select form-select-sm select2">
                                    <option value="">Semua Mahasiswa</option>
                                    @foreach ($students as $student)
                                        <option value="{{ $student->id }}">{{ $student->nama_asli }} ({{ $student->nrp ?? '-' }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-sm-6 col-md-2">
                                <label for="lab_filter" class="form-label small fw-semibold mb-1">Laboratorium</label>
                                <select id="lab_filter" class="form-select form-select-sm">
                                    <option value="">Semua Lab</option>
                                    @foreach ($labs as $lab)
                                        <option value="{{ $lab->id }}">
                                            {{ $lab->nama_lab }}{{ $lab->kode_lab ? ' (' . $lab->kode_lab . ')' : '' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-sm-6 col-md-2">
                                <label for="status_filter" class="form-label small fw-semibold mb-1">Status</label>
                                <select id="status_filter" class="form-select form-select-sm">
                                    <option value="">Semua Status</option>
                                    <option value="pending">Menunggu (Semua)</option>
                                    <option value="pending_plp">Menunggu PLP</option>
                                    <option value="pending_kalab">Menunggu Kalab</option>
                                    <option value="approved">Disetujui &amp; Selesai</option>
                                    <option value="disetujui">Disetujui</option>
                                    <option value="selesai">Selesai</option>
                                    <option value="ditolak">Ditolak</option>
                                    <option value="kadaluarsa">Kadaluarsa</option>
                                    <option value="dibatalkan_mahasiswa">Dibatalkan Mahasiswa</option>
                                    <option value="dibatalkan">Dibatalkan Sistem</option>
                                </select>
                            </div>
                            <div class="col-12 col-sm-6 col-md-2">
                                <label for="tanggal_mulai_filter" class="form-label small fw-semibold mb-1">Dari Tanggal</label>
                                <input type="date" id="tanggal_mulai_filter" class="form-control form-control-sm">
                            </div>
                            <div class="col-12 col-sm-6 col-md-2">
                                <label for="tanggal_selesai_filter" class="form-label small fw-semibold mb-1">Sampai Tanggal</label>
                                <input type="date" id="tanggal_selesai_filter" class="form-control form-control-sm">
                            </div>
                            <div class="col-12 col-md-1">
                                <button type="button" id="btnResetAdminFilter"
                                    class="btn btn-outline-secondary btn-sm rounded-3 fw-semibold w-100"
                                    title="Reset semua filter">
                                    <i class="bi bi-arrow-counterclockwise"></i>
                                    <span class="d-md-none ms-1">Reset Filter</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-body px-3 px-sm-4 py-3">
                <div class="table-responsive">
                    <table id="adminPeminjamanTable" class="table table-hover loan-table loan-mobile-cards align-middle w-100">
                        <thead>
                            <tr>
                                <th>Mahasiswa</th>
                                <th>Lab &amp; Keperluan</th>
                                <th>Jadwal Pinjam</th>
                                <th class="text-center">Status</th>
                                <th>Diajukan</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <!-- Modal Detail Peminjaman -->
    <div class="modal fade loan-modal" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content loan-modal-content">
                <div class="modal-header px-3 px-sm-4 py-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="loan-icon-box icon-bg-indigo" style="width: 36px; height: 36px; font-size: 1rem; border-radius: 10px;">
                            <i class="bi bi-file-earmark-text-fill"></i>
                        </span>
                        <div>
                            <h5 class="modal-title fw-bold mb-0" id="detailModalLabel">Detail Peminjaman Lab</h5>
                            <small class="text-muted">Rincian pemohon, jadwal penggunaan, dan progres tanda tangan.</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body px-3 px-sm-4 py-3">
                    <div id="detailLoadingBox" class="text-center py-4 d-none">
                        <div class="spinner-border text-primary spinner-border-sm me-2" role="status"></div>
                        <span class="small text-muted">Memuat detail peminjaman...</span>
                    </div>

                    <div id="detailContentBox">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 pb-2 border-bottom">
                            <div>
                                <div class="fw-bold" id="detailMahasiswaNama">-</div>
                                <small class="text-muted" id="detailMahasiswaNrp">-</small>
                            </div>
                            <div id="detailStatus">-</div>
                        </div>

                        <div class="admin-detail-grid">
                            <div class="admin-detail-item">
                                <div class="admin-detail-label">Laboratorium</div>
                                <div class="admin-detail-value" id="detailNamaLab">-</div>
                                <small class="text-muted" id="detailLokasiLab"></small>
                            </div>
                            <div class="admin-detail-item">
                                <div class="admin-detail-label">Waktu Pengajuan</div>
                                <div class="admin-detail-value" id="detailCreatedAt">-</div>
                            </div>
                            <div class="admin-detail-item">
                                <div class="admin-detail-label">Waktu Mulai</div>
                                <div class="admin-detail-value text-success" id="detailWaktuMulai">-</div>
                            </div>
                            <div class="admin-detail-item">
                                <div class="admin-detail-label">Waktu Selesai</div>
                                <div class="admin-detail-value text-danger" id="detailWaktuSelesai">-</div>
                            </div>
                            <div class="admin-detail-item is-full">
                                <div class="admin-detail-label">Keperluan / Tujuan</div>
                                <div class="admin-detail-value fw-normal" id="detailTujuan">-</div>
                            </div>
                            <div class="admin-detail-item">
                                <div class="admin-detail-label">Penanggung Jawab PLP</div>
                                <div class="admin-detail-value" id="detailPLP">-</div>
                                <small class="text-muted d-block mt-1">TTD: <span id="detailWaktuDisetujuiPLP">-</span></small>
                            </div>
                            <div class="admin-detail-item">
                                <div class="admin-detail-label">Kepala Lab (Kalab)</div>
                                <div class="admin-detail-value" id="detailKalab">-</div>
                                <small class="text-muted d-block mt-1">TTD: <span id="detailWaktuDisetujuiKalab">-</span></small>
                            </div>
                            <div class="admin-detail-item is-full border-danger bg-danger bg-opacity-10 d-none" id="rowAdminRejectNote">
                                <div class="admin-detail-label text-danger">Catatan Penolakan <span id="detailPenolak"></span></div>
                                <div class="admin-detail-value text-danger fw-normal" id="detailCatatanTolak">-</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer px-3 px-sm-4 py-3">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-semibold" data-bs-dismiss="modal">
                        Tutup
                    </button>
                    <a href="#" id="btnAdminDetailCetak" target="_blank"
                        class="btn btn-danger rounded-pill px-4 fw-semibold d-none">
                        <i class="bi bi-file-earmark-pdf me-1"></i>Cetak Surat PDF
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('select2/js/select2.min.js') }}"></script>
    <script>
        $(document).ready(function () {
            $('.select2').select2({
                theme: 'bootstrap-5',
                width: '100%'
            });

            function updateStatsFromResponse(stats) {
                if (!stats) return;
                $('#statAdminTotal').text(stats.total ?? 0);
                $('#statAdminPending').text(stats.pending ?? 0);
                $('#statAdminApproved').text(stats.approved ?? 0);
                $('#statAdminHistory').text(stats.history ?? 0);
                $('#pillAdminPending').text(stats.pending ?? 0);
            }

            const table = $('#adminPeminjamanTable').DataTable({
                processing: true,
                serverSide: true,
                responsive: false,
                autoWidth: false,
                pagingType: 'simple_numbers',
                pageLength: 25,
                order: [],
                dom: "<'row g-2 align-items-center mb-3'<'col-12 col-md-5'l><'col-12 col-md-7'f>>" +
                     "<'row'<'col-12'tr>>" +
                     "<'row g-2 align-items-center mt-2'<'col-12 col-md-5'i><'col-12 col-md-7'p>>",
                language: {
                    sEmptyTable: 'Tidak ada data peminjaman',
                    sProcessing: 'Memuat data peminjaman...',
                    sLengthMenu: 'Tampilkan _MENU_ data',
                    sZeroRecords: 'Tidak ditemukan peminjaman yang cocok',
                    sInfo: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
                    sInfoEmpty: 'Menampilkan 0 data',
                    sInfoFiltered: '(disaring dari _MAX_ total data)',
                    sSearch: 'Cari:',
                    searchPlaceholder: 'Mahasiswa, NRP, lab, keperluan...',
                    oPaginate: {
                        sFirst: '«',
                        sPrevious: '‹',
                        sNext: '›',
                        sLast: '»'
                    }
                },
                ajax: {
                    url: "{{ route('peminjaman.admin') }}",
                    data: function (d) {
                        d.mahasiswa_id = $('#mahasiswa_filter').val();
                        d.lab_id = $('#lab_filter').val();
                        d.status_filter = $('#status_filter').val();
                        d.tanggal_mulai = $('#tanggal_mulai_filter').val();
                        d.tanggal_selesai = $('#tanggal_selesai_filter').val();
                    },
                    dataSrc: function (json) {
                        updateStatsFromResponse(json.stats);
                        return json.data || [];
                    }
                },
                columns: [
                    { data: 'mahasiswa', name: 'id', orderable: false, searchable: true, className: 'admin-loan-col-primary' },
                    { data: 'lab_keperluan', name: 'tujuan', orderable: true, searchable: true, className: 'loan-col-list' },
                    { data: 'jadwal', name: 'waktu_mulai', orderable: true, searchable: false },
                    { data: 'status', name: 'status', orderable: true, searchable: false, className: 'text-md-center' },
                    { data: 'diajukan', name: 'created_at', orderable: true, searchable: false },
                    { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-end loan-col-action' }
                ],
                createdRow: function (row) {
                    const labels = ['Mahasiswa', 'Lab & Keperluan', 'Jadwal Pinjam', 'Status', 'Diajukan', 'Aksi'];
                    $('td', row).each(function (idx) {
                        if (labels[idx]) {
                            $(this).attr('data-label', labels[idx]);
                        }
                    });
                }
            });

            const setTableColor = () => {
                document.querySelectorAll('.dataTables_paginate .pagination').forEach(dt => {
                    dt.classList.add('pagination-primary');
                });
            };
            setTableColor();
            table.on('draw', setTableColor);

            function updateExportUrls() {
                const params = new URLSearchParams();
                const mId = $('#mahasiswa_filter').val();
                const lId = $('#lab_filter').val();
                const tMulai = $('#tanggal_mulai_filter').val();
                const tSelesai = $('#tanggal_selesai_filter').val();

                if (mId) params.set('mahasiswa_id', mId);
                if (lId) params.set('lab_id', lId);
                if (tMulai) params.set('tanggal_mulai', tMulai);
                if (tSelesai) params.set('tanggal_selesai', tSelesai);

                const qs = params.toString() ? '?' + params.toString() : '';
                $('#btnExportExcel').attr('href', "{{ route('peminjaman.admin.export-excel') }}" + qs);
                $('#btnExportPdf').attr('href', "{{ route('peminjaman.admin.export-pdf') }}" + qs);
            }

            function syncStatusPills(val) {
                const current = val || '';
                $('#adminStatusPills .loan-filter-pill').removeClass('active');
                const targetPill = $('#adminStatusPills .loan-filter-pill[data-status="' + current + '"]');
                if (targetPill.length) {
                    targetPill.addClass('active');
                }
            }

            $('#adminStatusPills .loan-filter-pill').on('click', function () {
                const statusVal = String($(this).data('status') ?? '');
                $('#status_filter').val(statusVal);
                syncStatusPills(statusVal);
                table.ajax.reload();
            });

            $('#mahasiswa_filter, #lab_filter, #status_filter, #tanggal_mulai_filter, #tanggal_selesai_filter').on('change', function () {
                syncStatusPills($('#status_filter').val());
                updateExportUrls();
                table.ajax.reload();
            });

            $('#btnResetAdminFilter').on('click', function () {
                $('#mahasiswa_filter').val('').trigger('change.select2');
                $('#lab_filter').val('');
                $('#status_filter').val('');
                $('#tanggal_mulai_filter').val('');
                $('#tanggal_selesai_filter').val('');
                syncStatusPills('');
                updateExportUrls();
                table.search('').draw();
            });

            // Handle Detail Button Click
            $('body').on('click', '.detailData', function () {
                const id = $(this).data('id');
                $('#detailLoadingBox').removeClass('d-none');
                $('#detailContentBox').addClass('d-none');
                $('#btnAdminDetailCetak').addClass('d-none').attr('href', '#');
                $('#rowAdminRejectNote').addClass('d-none');
                bootstrap.Modal.getOrCreateInstance(document.getElementById('detailModal')).show();

                $.ajax({
                    url: '/peminjaman/detail/' + encodeURIComponent(id),
                    method: 'GET',
                    success: function (response) {
                        const detail = response.data || {};
                        $('#detailMahasiswaNama').text(detail.mahasiswa_nama || '-');
                        $('#detailMahasiswaNrp').text('NRP: ' + (detail.mahasiswa_nrp || '-'));
                        $('#detailStatus').html(detail.status_badge || '-');

                        const labCode = detail.kode_lab && detail.kode_lab !== '-' ? ` (${detail.kode_lab})` : '';
                        $('#detailNamaLab').text((detail.nama_lab || '-') + labCode);
                        $('#detailLokasiLab').text(detail.lokasi_lab && detail.lokasi_lab !== '-' ? detail.lokasi_lab : '');
                        $('#detailCreatedAt').text(detail.created_at || '-');
                        $('#detailWaktuMulai').text(detail.waktu_mulai || '-');
                        $('#detailWaktuSelesai').text(detail.waktu_selesai || '-');
                        $('#detailTujuan').text(detail.tujuan || '-');
                        $('#detailPLP').text(detail.plp || '-');
                        $('#detailWaktuDisetujuiPLP').text(detail.tgl_ttd_plp || detail.tg_ttd_plp || '-');
                        $('#detailKalab').text(detail.kalab || '-');
                        $('#detailWaktuDisetujuiKalab').text(detail.tgl_ttd_kalab || detail.tg_ttd_kalab || '-');

                        if (detail.status === 'ditolak' || detail.catatan_tolak) {
                            $('#detailPenolak').text(detail.penolak ? `(${detail.penolak})` : '');
                            $('#detailCatatanTolak').text(detail.catatan_tolak || 'Tidak ada catatan.');
                            $('#rowAdminRejectNote').removeClass('d-none');
                        }

                        if (detail.can_print && detail.cetak_url) {
                            $('#btnAdminDetailCetak').attr('href', detail.cetak_url).removeClass('d-none');
                        }

                        $('#detailLoadingBox').addClass('d-none');
                        $('#detailContentBox').removeClass('d-none');
                    },
                    error: function () {
                        bootstrap.Modal.getOrCreateInstance(document.getElementById('detailModal')).hide();
                        Toastify({
                            text: 'Gagal mengambil detail peminjaman.',
                            backgroundColor: '#ef4444',
                            position: 'right',
                            duration: 3000
                        }).showToast();
                    }
                });
            });
        });
    </script>
@endsection
