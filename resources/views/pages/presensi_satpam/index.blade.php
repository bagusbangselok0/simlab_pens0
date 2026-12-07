{{-- Halaman untuk satpam konfirmasi presensi mahasiswa --}}
@extends('layouts.app')

@section('title', 'Konfirmasi Presensi Lab')

@section('styles')
    @include('pages.partials.mahasiswa-loan-styles')
    <style>
        .satpam-queue-cell-val {
            min-width: 0;
            max-width: 100%;
            overflow-wrap: anywhere;
        }

        .satpam-tujuan-clamp {
            max-width: 230px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .satpam-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.5rem;
        }

        .satpam-meta-group,
        .satpam-btn-group {
            display: flex;
            align-items: center;
            gap: 0.45rem;
        }

        .satpam-auto-pill {
            font-size: 0.78rem;
            padding: 0.24rem 0.65rem;
            border-radius: 999px;
            border: 1px solid rgba(148, 163, 184, 0.35);
            background-color: rgba(148, 163, 184, 0.07);
            white-space: nowrap;
        }

        .satpam-overdue-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.28rem;
            margin-top: 0.25rem;
            padding: 0.18rem 0.5rem;
            border-radius: 999px;
            font-size: 0.7rem;
            font-weight: 600;
            background-color: rgba(239, 68, 68, 0.12);
            color: #dc2626;
        }

        html[data-bs-theme="dark"] .satpam-overdue-chip {
            background-color: rgba(239, 68, 68, 0.2);
            color: #fca5a5;
        }

        .satpam-my-task-tag {
            display: inline-flex;
            align-items: center;
            gap: 0.22rem;
            margin-top: 0.22rem;
            padding: 0.16rem 0.48rem;
            border-radius: 999px;
            font-size: 0.68rem;
            font-weight: 700;
            background-color: rgba(var(--bs-primary-rgb), 0.12);
            color: var(--bs-primary, #435ebe);
        }

        html[data-bs-theme="dark"] .satpam-my-task-tag {
            background-color: rgba(99, 102, 241, 0.22);
            color: #a5b4fc;
        }

        .satpam-subtle-notice {
            border-radius: 12px;
            padding: 0.75rem 0.95rem;
            font-size: 0.82rem;
            background-color: rgba(var(--bs-primary-rgb), 0.06);
            border: 1px solid rgba(var(--bs-primary-rgb), 0.2);
            color: #475569;
        }

        html[data-bs-theme="dark"] .satpam-subtle-notice {
            background-color: rgba(var(--bs-primary-rgb), 0.12);
            border-color: rgba(var(--bs-primary-rgb), 0.3);
            color: #cbd5e1;
        }

        .satpam-warn-notice {
            border-radius: 12px;
            padding: 0.75rem 0.95rem;
            font-size: 0.82rem;
            background-color: rgba(245, 158, 11, 0.1);
            border: 1px solid rgba(245, 158, 11, 0.28);
            color: #92400e;
        }

        html[data-bs-theme="dark"] .satpam-warn-notice {
            background-color: rgba(245, 158, 11, 0.15);
            border-color: rgba(251, 191, 36, 0.3);
            color: #fde68a;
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

        .loan-panel .dataTables_wrapper .pagination {
            flex-wrap: wrap;
            row-gap: 0.35rem;
            margin-bottom: 0;
        }

        @media (max-width: 767.98px) {
            .loan-panel .table-responsive {
                overflow-x: visible;
            }

            .satpam-toolbar {
                width: 100%;
                flex-direction: column;
                align-items: stretch;
                gap: 0.5rem;
            }

            .satpam-meta-group {
                width: 100%;
                justify-content: space-between;
            }

            .satpam-btn-group {
                width: 100%;
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 0.45rem;
            }

            .satpam-btn-group .btn {
                width: 100%;
                justify-content: center;
                display: inline-flex;
                align-items: center;
            }

            .loan-panel .dataTables_wrapper .row > div {
                text-align: center;
            }

            .loan-panel .dataTables_wrapper .dataTables_info {
                font-size: 0.78rem;
                padding-top: 0.25rem !important;
            }

            .loan-panel .dataTables_wrapper .pagination {
                justify-content: center;
                margin-top: 0.35rem;
            }

            #presensiTable.loan-mobile-cards tbody td.satpam-col-primary {
                display: block !important;
                text-align: left !important;
                padding: 0.1rem 0 0.65rem 0 !important;
                margin-bottom: 0.2rem !important;
                border-bottom: 1px solid rgba(148, 163, 184, 0.25) !important;
            }

            #presensiTable.loan-mobile-cards tbody td.satpam-col-primary::before {
                display: none !important;
            }

            #presensiTable.loan-mobile-cards tbody td:not(.dataTables_empty):not(.satpam-col-primary):not(.loan-col-action) {
                align-items: flex-start;
                padding: 0.45rem 0 !important;
            }

            #presensiTable.loan-mobile-cards tbody td:not(.dataTables_empty):not(.satpam-col-primary):not(.loan-col-action)::before {
                max-width: 36%;
                padding-top: 0.12rem;
            }

            #presensiTable.loan-mobile-cards tbody td .satpam-queue-cell-val {
                flex: 1 1 0;
                text-align: right;
            }

            #presensiTable.loan-mobile-cards tbody td .loan-badge {
                white-space: normal;
                text-align: right;
                line-height: 1.3;
            }

            .satpam-tujuan-clamp {
                max-width: 100%;
            }

            #presensiTable.loan-mobile-cards tbody td.loan-col-action {
                padding-top: 0.7rem !important;
            }

            #presensiTable.loan-mobile-cards tbody td.loan-col-action .loan-action-group {
                display: flex;
                width: 100%;
                gap: 0.45rem;
                flex-wrap: wrap;
                justify-content: flex-end;
            }

            #presensiTable.loan-mobile-cards tbody td.loan-col-action .loan-action-btn {
                flex: 1 1 auto;
                min-height: 38px;
                justify-content: center;
                display: inline-flex;
                align-items: center;
            }
        }
    </style>
@endsection

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 mb-3" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-3" role="alert">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    {{-- 4 Compact KPI Stat Cards --}}
    <div class="row row-cols-2 row-cols-lg-4 g-2 g-sm-3 mb-3">
        <div class="col">
            <div class="loan-stat-card d-flex align-items-center justify-content-between gap-2">
                <div class="loan-stat-body min-w-0">
                    <div class="loan-stat-value" id="statTugasSaya">{{ $stats['tugas_saya'] ?? 0 }}</div>
                    <div class="loan-stat-label text-truncate">{{ $isAdmin ? 'Perlu Konfirmasi' : 'Tugas Konfirmasi Saya' }}</div>
                </div>
                <div class="loan-stat-icon icon-bg-indigo">
                    <i class="bi bi-person-check-fill"></i>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="loan-stat-card d-flex align-items-center justify-content-between gap-2">
                <div class="loan-stat-body min-w-0">
                    <div class="loan-stat-value text-warning" id="statMenungguMasuk">{{ $stats['menunggu_masuk'] ?? 0 }}</div>
                    <div class="loan-stat-label text-truncate">Menunggu Masuk</div>
                </div>
                <div class="loan-stat-icon icon-bg-amber">
                    <i class="bi bi-box-arrow-in-right"></i>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="loan-stat-card d-flex align-items-center justify-content-between gap-2">
                <div class="loan-stat-body min-w-0">
                    <div class="loan-stat-value text-primary" id="statMenungguKeluar">{{ $stats['menunggu_keluar'] ?? 0 }}</div>
                    <div class="loan-stat-label text-truncate">Menunggu Keluar</div>
                </div>
                <div class="loan-stat-icon icon-bg-purple">
                    <i class="bi bi-box-arrow-right"></i>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="loan-stat-card d-flex align-items-center justify-content-between gap-2">
                <div class="loan-stat-body min-w-0">
                    <div class="loan-stat-value text-success" id="statDidalam">{{ $stats['didalam'] ?? 0 }}</div>
                    <div class="loan-stat-label text-truncate">Sedang di Dalam Lab</div>
                </div>
                <div class="loan-stat-icon icon-bg-green">
                    <i class="bi bi-door-open-fill"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Workspace Panel --}}
    <section class="section">
        <div class="card loan-panel">
            <div class="card-header px-3 px-sm-4 py-3">
                <div class="d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-center gap-3">
                    <div class="d-flex align-items-center gap-2 gap-sm-3 min-w-0">
                        <div class="loan-icon-box icon-bg-indigo">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <div class="min-w-0">
                            <h5 class="loan-section-title">Konfirmasi Presensi Laboratorium</h5>
                            <p class="loan-section-sub">
                                Verifikasi kehadiran masuk, keluar, dan catat keluar mahasiswa yang berada di dalam laboratorium.
                            </p>
                        </div>
                    </div>

                    <div class="satpam-toolbar flex-shrink-0">
                        <div class="satpam-meta-group">
                            <span class="loan-badge is-secondary" id="lastUpdatedBadge" title="Waktu pembaruan antrean terakhir">
                                <i class="bi bi-clock"></i><span id="lastUpdatedText">Memuat...</span>
                            </span>

                            <div class="form-check form-switch mb-0 d-inline-flex align-items-center gap-1 satpam-auto-pill">
                                <input class="form-check-input m-0" type="checkbox" id="autoRefreshToggle" style="cursor: pointer;">
                                <label class="form-check-label fw-semibold" for="autoRefreshToggle" style="cursor: pointer;">
                                    Auto 30d
                                </label>
                            </div>
                        </div>

                        <div class="satpam-btn-group">
                            <button type="button"
                                class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold d-md-none"
                                data-bs-toggle="collapse"
                                data-bs-target="#satpamFilterCollapse"
                                aria-expanded="false"
                                aria-controls="satpamFilterCollapse">
                                <i class="bi bi-funnel me-1"></i>Filter
                            </button>

                            <button type="button" id="btnRefreshQueue"
                                class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold">
                                <i class="bi bi-arrow-clockwise me-1"></i>Refresh
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Scrollable Quick Queue Filter Pills --}}
                <div class="scroll-cue-wrapper mt-3">
                    <div class="scroll-cue-list loan-filter-pills" id="queueFilterPills" role="tablist" aria-label="Filter Antrean Presensi">
                        <button type="button" class="loan-filter-pill active" data-queue="">
                            <i class="bi bi-grid-fill me-1"></i>Semua Antrean
                            <span class="badge bg-primary rounded-pill ms-1" id="pillCountSemua">{{ $stats['semua'] ?? 0 }}</span>
                        </button>
                        <button type="button" class="loan-filter-pill" data-queue="{{ $isAdmin ? 'menunggu' : 'tugas_saya' }}">
                            <i class="bi bi-person-check-fill me-1"></i>{{ $isAdmin ? 'Perlu Konfirmasi' : 'Tugas Saya' }}
                            <span class="badge bg-info text-dark rounded-pill ms-1" id="pillCountTugas">{{ $stats['tugas_saya'] ?? 0 }}</span>
                        </button>
                        <button type="button" class="loan-filter-pill" data-queue="menunggu_masuk">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Menunggu Masuk
                            <span class="badge bg-warning text-dark rounded-pill ms-1" id="pillCountMasuk">{{ $stats['menunggu_masuk'] ?? 0 }}</span>
                        </button>
                        <button type="button" class="loan-filter-pill" data-queue="menunggu_keluar">
                            <i class="bi bi-box-arrow-right me-1"></i>Menunggu Keluar
                            <span class="badge bg-secondary rounded-pill ms-1" id="pillCountKeluar">{{ $stats['menunggu_keluar'] ?? 0 }}</span>
                        </button>
                        <button type="button" class="loan-filter-pill" data-queue="didalam">
                            <i class="bi bi-door-open-fill me-1"></i>Di Dalam Lab
                            <span class="badge bg-success rounded-pill ms-1" id="pillCountDidalam">{{ $stats['didalam'] ?? 0 }}</span>
                        </button>
                    </div>
                    <span class="scroll-cue-chevron" aria-hidden="true"><i class="bi bi-chevron-right"></i></span>
                </div>

                {{-- Collapsible Filter Bar --}}
                <div class="collapse d-md-block mt-3" id="satpamFilterCollapse">
                    <div class="presensi-filter-panel">
                        <div class="row g-2 align-items-end">
                            <div class="col-12 col-md-4">
                                <label for="filterLab" class="form-label small fw-semibold mb-1">Laboratorium</label>
                                <select id="filterLab" class="form-select form-select-sm">
                                    <option value="">Semua Laboratorium</option>
                                    @foreach ($labList as $lab)
                                        <option value="{{ $lab->id }}">{{ $lab->nama_lab }} ({{ $lab->kode_lab }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="filterSearch" class="form-label small fw-semibold mb-1">Pencarian Cepat</label>
                                <input type="text" id="filterSearch" class="form-control form-control-sm"
                                    placeholder="Cari nama mahasiswa, NRP, laboratorium, tujuan, atau petugas...">
                            </div>
                            <div class="col-12 col-md-2 d-grid">
                                <button type="button" id="btnResetFilter" class="btn btn-sm btn-outline-secondary fw-semibold">
                                    <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-body px-3 px-sm-4 py-3">
                <div class="table-responsive">
                    <table class="table table-hover loan-table loan-mobile-cards align-middle w-100" id="presensiTable">
                        <thead>
                            <tr>
                                <th>Mahasiswa</th>
                                <th>Lab &amp; Tujuan</th>
                                <th>Jadwal &amp; Waktu</th>
                                <th class="text-center">Status</th>
                                <th>Petugas Satpam</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    {{-- Modal Konfirmasi --}}
    <div class="modal fade loan-modal" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content loan-modal-content">
                <div class="modal-header px-3 px-sm-4 py-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="loan-icon-box icon-bg-indigo" id="confirmModalIconBox" style="width: 36px; height: 36px; font-size: 1rem; border-radius: 10px;">
                            <i class="bi bi-shield-check"></i>
                        </span>
                        <div>
                            <h5 class="modal-title fw-bold mb-0" id="confirmModalLabel">Konfirmasi Presensi</h5>
                            <small class="text-muted">Periksa identitas mahasiswa sebelum menyimpan status.</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body px-3 px-sm-4 py-3">
                    <div class="loan-lab-context mb-3" id="confirmSummaryBox"></div>

                    <p class="mb-3 small" id="confirmMessage"></p>

                    <div class="mb-3 d-none" id="confirmPdfWrapper">
                        <a id="btnCetakPdf" href="#" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold">
                            <i class="bi bi-file-earmark-pdf-fill me-1"></i>Cek Surat Peminjaman (PDF)
                        </a>
                    </div>

                    <div class="satpam-subtle-notice mb-0">
                        <div class="fw-semibold mb-1"><i class="bi bi-info-circle me-1 text-primary"></i>Pastikan sebelum konfirmasi:</div>
                        <ul class="mb-0 ps-3">
                            <li>Mahasiswa benar-benar hadir / keluar di lokasi pos lab.</li>
                            <li>Identitas mahasiswa sesuai dengan data peminjaman.</li>
                            <li>Waktu kunjungan sesuai dengan jadwal atau ketentuan lab.</li>
                        </ul>
                    </div>
                </div>
                <div class="modal-footer px-3 px-sm-4 py-3">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-semibold" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-success rounded-pill px-4 fw-semibold" id="confirmBtn">
                        <span class="spinner-border spinner-border-sm d-none me-1" role="status"></span>
                        <span id="confirmBtnText">Konfirmasi</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Klaim Satpam --}}
    <div class="modal fade loan-modal" id="assignModal" tabindex="-1" aria-labelledby="assignModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content loan-modal-content">
                <div class="modal-header px-3 px-sm-4 py-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="loan-icon-box icon-bg-amber" style="width: 36px; height: 36px; font-size: 1rem; border-radius: 10px;">
                            <i class="bi bi-person-check-fill"></i>
                        </span>
                        <div>
                            <h5 class="modal-title fw-bold mb-0" id="assignModalLabel">Klaim Tugas Satpam</h5>
                            <small class="text-muted">Ambil alih verifikasi antrean presensi ini.</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body px-3 px-sm-4 py-3">
                    <div class="loan-lab-context mb-3" id="assignSummaryBox"></div>

                    <p class="mb-3 small" id="assignMessage"></p>

                    <div class="satpam-warn-notice mb-0">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i>
                        <strong>Catatan:</strong> Setelah diklaim, tugas konfirmasi presensi ini berpindah ke akun Anda sehingga Anda dapat langsung menyetujui atau menolaknya.
                    </div>
                </div>
                <div class="modal-footer px-3 px-sm-4 py-3">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-semibold" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary rounded-pill px-4 fw-semibold" id="assignBtn">
                        <span class="spinner-border spinner-border-sm d-none me-1" role="status"></span>
                        <span id="assignBtnText">Ya, Klaim Tugas</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
            const indexUrl = "{{ route('satpam.presensi') }}";
            const confirmUrlTemplate = "{{ route('satpam.confirm', ':id') }}";
            const assignUrlTemplate = "{{ route('satpam.assign', ':id') }}";

            let table = null;
            let activeQueue = '';
            let currentPresensiId = null;
            let currentAction = null;
            let currentAssignId = null;
            let autoRefreshTimer = null;
            const rowLookup = new Map();

            function escapeHtml(str) {
                if (str === null || str === undefined) return '';
                return String(str)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            function notify(title, text, icon) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: title,
                        text: text,
                        icon: icon,
                        timer: icon === 'success' ? 2200 : undefined,
                        showConfirmButton: icon !== 'success'
                    });
                } else {
                    alert(text);
                }
            }

            function updateStatsUi(stats) {
                if (!stats) return;
                $('#statTugasSaya').text(stats.tugas_saya ?? 0);
                $('#statMenungguMasuk').text(stats.menunggu_masuk ?? 0);
                $('#statMenungguKeluar').text(stats.menunggu_keluar ?? 0);
                $('#statDidalam').text(stats.didalam ?? 0);

                $('#pillCountSemua').text(stats.semua ?? 0);
                $('#pillCountTugas').text(stats.tugas_saya ?? 0);
                $('#pillCountMasuk').text(stats.menunggu_masuk ?? 0);
                $('#pillCountKeluar').text(stats.menunggu_keluar ?? 0);
                $('#pillCountDidalam').text(stats.didalam ?? 0);
            }

            function renderStatusBadge(status) {
                if (status === 'menunggu_konfirmasi_masuk') {
                    return '<span class="loan-badge is-primary"><i class="bi bi-box-arrow-in-right"></i>Menunggu Masuk</span>';
                }
                if (status === 'menunggu_konfirmasi_keluar') {
                    return '<span class="loan-badge is-warning"><i class="bi bi-box-arrow-right"></i>Menunggu Keluar</span>';
                }
                if (status === 'didalam') {
                    return '<span class="loan-badge is-success"><i class="bi bi-door-open-fill"></i>Di Dalam Lab</span>';
                }
                return '<span class="loan-badge is-secondary">' + escapeHtml(status) + '</span>';
            }

            function initDataTable() {
                table = $('#presensiTable').DataTable({
                    data: [],
                    searching: true,
                    pageLength: 25,
                    lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
                    dom: "<'row mb-2'<'col-12 col-sm-6'l><'col-12 col-sm-6'>>t<'row mt-3 align-items-center'<'col-12 col-md-5'i><'col-12 col-md-7'p>>",
                    order: [[2, 'desc']],
                    language: {
                        emptyTable: 'Tidak ada antrean presensi atau mahasiswa di dalam lab saat ini.',
                        zeroRecords: 'Tidak ditemukan data yang sesuai filter.',
                        lengthMenu: 'Tampilkan _MENU_ data',
                        info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                        infoEmpty: 'Menampilkan 0 sampai 0 dari 0 data',
                        infoFiltered: '(disaring dari _MAX_ total data)',
                        paginate: {
                            first: 'Awal',
                            previous: 'Sebelumnya',
                            next: 'Selanjutnya',
                            last: 'Akhir'
                        }
                    },
                    columns: [
                        {
                            data: null,
                            className: 'satpam-col-primary',
                            render: function (row, type) {
                                if (type === 'filter' || type === 'sort') {
                                    return (row.mahasiswa_name || '') + ' ' + (row.mahasiswa_nrp || '') + ' ' + (row.mahasiswa_email || '');
                                }
                                const nrpBadge = row.mahasiswa_nrp
                                    ? '<span class="badge bg-light-secondary text-secondary ms-1">' + escapeHtml(row.mahasiswa_nrp) + '</span>'
                                    : '';
                                return '<div class="fw-bold text-body">' + escapeHtml(row.mahasiswa_name) + nrpBadge + '</div>' +
                                    '<div class="small text-muted">' + escapeHtml(row.mahasiswa_email) + '</div>';
                            }
                        },
                        {
                            data: null,
                            createdCell: function (td) { $(td).attr('data-label', 'Lab & Tujuan'); },
                            render: function (row, type) {
                                if (type === 'filter' || type === 'sort') {
                                    return (row.lab_name || '') + ' ' + (row.lab_code || '') + ' ' + (row.tujuan || '');
                                }
                                return '<div class="satpam-queue-cell-val">' +
                                    '<div class="fw-semibold text-body">' + escapeHtml(row.lab_name) +
                                    ' <span class="text-muted small">(' + escapeHtml(row.lab_code) + ')</span></div>' +
                                    '<div class="small text-muted satpam-tujuan-clamp" title="' + escapeHtml(row.tujuan) + '">' + escapeHtml(row.tujuan) + '</div>' +
                                    '</div>';
                            }
                        },
                        {
                            data: null,
                            createdCell: function (td) { $(td).attr('data-label', 'Jadwal & Waktu'); },
                            render: function (row, type) {
                                if (type === 'sort') {
                                    return row.waktu_sort || '';
                                }
                                if (type === 'filter') {
                                    return (row.tanggal_presensi || '') + ' ' + (row.jadwal_range || '') + ' ' + (row.waktu_request || '');
                                }
                                let extra = '';
                                if (row.jam_masuk && row.status_presensi !== 'menunggu_konfirmasi_masuk') {
                                    extra += '<div class="small text-success fw-semibold mt-1"><i class="bi bi-box-arrow-in-right me-1"></i>Masuk: ' + escapeHtml(row.jam_masuk) + '</div>';
                                }
                                extra += '<div class="small text-muted mt-1"><i class="bi bi-clock-history me-1"></i>Update: ' + escapeHtml(row.waktu_request) + '</div>';
                                if (row.is_overdue && row.overdue_label) {
                                    extra += '<div class="satpam-overdue-chip"><i class="bi bi-exclamation-circle-fill"></i>' + escapeHtml(row.overdue_label) + '</div>';
                                }

                                return '<div class="satpam-queue-cell-val">' +
                                    '<div class="fw-semibold text-body">' + escapeHtml(row.tanggal_presensi) + '</div>' +
                                    '<div class="small text-muted">' + escapeHtml(row.jadwal_range) + '</div>' +
                                    extra +
                                    '</div>';
                            }
                        },
                        {
                            data: null,
                            className: 'text-center',
                            createdCell: function (td) { $(td).attr('data-label', 'Status'); },
                            render: function (row, type) {
                                if (type === 'filter' || type === 'sort') {
                                    return row.status_presensi || '';
                                }
                                return '<div class="satpam-queue-cell-val">' + renderStatusBadge(row.status_presensi) + '</div>';
                            }
                        },
                        {
                            data: null,
                            createdCell: function (td) { $(td).attr('data-label', 'Petugas Satpam'); },
                            render: function (row, type) {
                                if (type === 'filter' || type === 'sort') {
                                    return row.satpam_name || '';
                                }
                                const roleNote = row.status_presensi === 'didalam'
                                    ? '<div class="small text-muted">Masuk via petugas ini</div>'
                                    : '';
                                const myTaskBadge = row.is_my_task
                                    ? '<div class="satpam-my-task-tag"><i class="bi bi-star-fill"></i>Tugas Anda</div>'
                                    : '';
                                return '<div class="satpam-queue-cell-val">' +
                                    '<div class="fw-semibold text-body">' + escapeHtml(row.satpam_name || '-') + '</div>' +
                                    roleNote + myTaskBadge +
                                    '</div>';
                            }
                        },
                        {
                            data: null,
                            orderable: false,
                            searchable: false,
                            className: 'text-end text-nowrap loan-col-action',
                            render: function (row) {
                                let buttons = '';
                                if (row.can_mark_exited) {
                                    buttons += '<button type="button" class="btn btn-sm btn-danger rounded-pill px-3 fw-semibold loan-action-btn btnConfirmAction" data-id="' + row.id + '" data-action="mark_exited"><i class="bi bi-box-arrow-right me-1"></i>Telah Keluar</button>';
                                }
                                if (row.can_approve_reject) {
                                    buttons += '<button type="button" class="btn btn-sm btn-success rounded-pill px-3 fw-semibold loan-action-btn btnConfirmAction" data-id="' + row.id + '" data-action="approve"><i class="bi bi-check-circle me-1"></i>Setuju</button>';
                                    buttons += '<button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-semibold loan-action-btn btnConfirmAction" data-id="' + row.id + '" data-action="reject"><i class="bi bi-x-circle me-1"></i>Tolak</button>';
                                }
                                if (row.can_claim) {
                                    buttons += '<button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold loan-action-btn btnClaimAction" data-id="' + row.id + '"><i class="bi bi-person-check me-1"></i>Klaim Tugas</button>';
                                }
                                if (row.can_cetak_pdf && row.pdf_url) {
                                    buttons += '<a href="' + escapeHtml(row.pdf_url) + '" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-secondary rounded-pill px-2 fw-semibold loan-action-btn" title="Cek Surat Peminjaman (PDF)"><i class="bi bi-file-earmark-pdf-fill"></i></a>';
                                }

                                return '<div class="loan-action-group">' + buttons + '</div>';
                            }
                        }
                    ]
                });
            }

            function loadQueueData(showSpinner) {
                const refreshBtn = $('#btnRefreshQueue');
                if (showSpinner) {
                    refreshBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Muat...');
                }

                $.ajax({
                    url: indexUrl,
                    type: 'GET',
                    dataType: 'json',
                    data: {
                        queue: activeQueue,
                        lab_id: $('#filterLab').val()
                    },
                    success: function (response) {
                        const rows = response.data || [];
                        rowLookup.clear();
                        rows.forEach(function (r) {
                            rowLookup.set(String(r.id), r);
                        });

                        table.clear().rows.add(rows).draw(false);
                        updateStatsUi(response.stats);
                        if (response.updated_at) {
                            $('#lastUpdatedText').text(response.updated_at);
                        }
                    },
                    error: function () {
                        $('#lastUpdatedText').text('Gagal memuat');
                    },
                    complete: function () {
                        if (showSpinner) {
                            refreshBtn.prop('disabled', false).html('<i class="bi bi-arrow-clockwise me-1"></i>Refresh');
                        }
                    }
                });
            }

            // Initialize & Load First Data
            initDataTable();
            loadQueueData(true);

            // Quick Filter Pills
            $('#queueFilterPills').on('click', '.loan-filter-pill', function () {
                activeQueue = $(this).data('queue') || '';
                $('#queueFilterPills .loan-filter-pill').removeClass('active');
                $(this).addClass('active');
                loadQueueData(true);
            });

            // Lab Dropdown & Instant Search
            $('#filterLab').on('change', function () {
                loadQueueData(true);
            });

            $('#filterSearch').on('input', function () {
                if (table) {
                    table.search($(this).val()).draw();
                }
            });

            $('#btnResetFilter').on('click', function () {
                activeQueue = '';
                $('#queueFilterPills .loan-filter-pill').removeClass('active');
                $('#queueFilterPills .loan-filter-pill[data-queue=""]').addClass('active');
                $('#filterLab').val('');
                $('#filterSearch').val('');
                if (table) table.search('').draw();
                loadQueueData(true);
            });

            $('#btnRefreshQueue').on('click', function () {
                loadQueueData(true);
            });

            $('#autoRefreshToggle').on('change', function () {
                if (autoRefreshTimer) {
                    clearInterval(autoRefreshTimer);
                    autoRefreshTimer = null;
                }
                if ($(this).is(':checked')) {
                    autoRefreshTimer = setInterval(function () {
                        loadQueueData(false);
                    }, 30000);
                }
            });

            // Open Confirm Modal
            $(document).on('click', '.btnConfirmAction', function () {
                const id = String($(this).data('id'));
                const action = String($(this).data('action'));
                const row = rowLookup.get(id);
                if (!row) return;

                currentPresensiId = row.id;
                currentAction = action;

                const nrpText = row.mahasiswa_nrp ? ` (${escapeHtml(row.mahasiswa_nrp)})` : '';
                $('#confirmSummaryBox').html(
                    '<strong>' + escapeHtml(row.mahasiswa_name) + '</strong>' + nrpText +
                    '<br><small class="text-muted"><i class="bi bi-building me-1"></i>' + escapeHtml(row.lab_name) + ' (' + escapeHtml(row.lab_code) + ')' +
                    ' &bull; ' + escapeHtml(row.tanggal_presensi) + ' (' + escapeHtml(row.jadwal_range) + ')</small>'
                );

                const jenisText = row.jenis_key === 'masuk' ? 'presensi masuk' : (row.jenis_key === 'keluar' ? 'presensi keluar' : 'kunjungan');
                let msgHtml = '';
                if (action === 'mark_exited') {
                    msgHtml = 'Catat mahasiswa ini <strong>telah keluar</strong> dari laboratorium sekarang? Status kunjungan akan berubah menjadi <strong>Selesai</strong>.';
                    $('#confirmBtn').removeClass('btn-success').addClass('btn-danger');
                    $('#confirmBtnText').text('Ya, Telah Keluar');
                    $('#confirmModalIconBox').attr('class', 'loan-icon-box icon-bg-red');
                } else if (action === 'approve') {
                    msgHtml = `Setujui permintaan <strong>${jenisText}</strong> dari mahasiswa ini?`;
                    $('#confirmBtn').removeClass('btn-danger').addClass('btn-success');
                    $('#confirmBtnText').text('Ya, Setujui');
                    $('#confirmModalIconBox').attr('class', 'loan-icon-box icon-bg-green');
                } else {
                    msgHtml = `Tolak permintaan <strong>${jenisText}</strong> dari mahasiswa ini?`;
                    $('#confirmBtn').removeClass('btn-success').addClass('btn-danger');
                    $('#confirmBtnText').text('Ya, Tolak');
                    $('#confirmModalIconBox').attr('class', 'loan-icon-box icon-bg-red');
                }
                $('#confirmMessage').html(msgHtml);

                if (row.can_cetak_pdf && row.pdf_url) {
                    $('#btnCetakPdf').attr('href', row.pdf_url);
                    $('#confirmPdfWrapper').removeClass('d-none');
                } else {
                    $('#btnCetakPdf').attr('href', '#');
                    $('#confirmPdfWrapper').addClass('d-none');
                }

                $('#confirmBtn').prop('disabled', false);
                $('#confirmBtn .spinner-border').addClass('d-none');
                bootstrap.Modal.getOrCreateInstance(document.getElementById('confirmModal')).show();
            });

            // Execute Confirm
            $('#confirmBtn').on('click', function () {
                if (!currentPresensiId || !currentAction) return;

                const btn = $('#confirmBtn');
                btn.prop('disabled', true);
                btn.find('.spinner-border').removeClass('d-none');

                $.ajax({
                    url: confirmUrlTemplate.replace(':id', encodeURIComponent(currentPresensiId)),
                    method: 'PATCH',
                    headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                    data: { action: currentAction },
                    success: function (response) {
                        bootstrap.Modal.getOrCreateInstance(document.getElementById('confirmModal')).hide();
                        notify('Berhasil', response.message || 'Konfirmasi presensi berhasil disimpan.', 'success');
                        loadQueueData(false);
                    },
                    error: function (xhr) {
                        const message = xhr.responseJSON?.message || 'Terjadi kesalahan saat memproses konfirmasi.';
                        notify('Gagal', message, 'error');
                    },
                    complete: function () {
                        btn.prop('disabled', false);
                        btn.find('.spinner-border').addClass('d-none');
                    }
                });
            });

            // Open Claim Guard Modal
            $(document).on('click', '.btnClaimAction', function () {
                const id = String($(this).data('id'));
                const row = rowLookup.get(id);
                if (!row) return;

                currentAssignId = row.id;
                const jenisText = row.jenis_key === 'masuk' ? 'presensi masuk' : 'presensi keluar';
                const nrpText = row.mahasiswa_nrp ? ` (${escapeHtml(row.mahasiswa_nrp)})` : '';

                $('#assignSummaryBox').html(
                    '<strong>' + escapeHtml(row.mahasiswa_name) + '</strong>' + nrpText +
                    '<br><small class="text-muted"><i class="bi bi-building me-1"></i>' + escapeHtml(row.lab_name) + ' (' + escapeHtml(row.lab_code) + ')' +
                    ' &bull; Petugas sebelumnya: ' + escapeHtml(row.satpam_name || '-') + '</small>'
                );
                $('#assignMessage').html(`Anda akan mengambil alih verifikasi <strong>${jenisText}</strong> atas nama mahasiswa tersebut ke akun petugas Anda.`);

                $('#assignBtn').prop('disabled', false);
                $('#assignBtn .spinner-border').addClass('d-none');
                bootstrap.Modal.getOrCreateInstance(document.getElementById('assignModal')).show();
            });

            // Execute Claim Guard
            $('#assignBtn').on('click', function () {
                if (!currentAssignId) return;

                const btn = $('#assignBtn');
                btn.prop('disabled', true);
                btn.find('.spinner-border').removeClass('d-none');

                $.ajax({
                    url: assignUrlTemplate.replace(':id', encodeURIComponent(currentAssignId)),
                    method: 'PATCH',
                    headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                    success: function (response) {
                        bootstrap.Modal.getOrCreateInstance(document.getElementById('assignModal')).hide();
                        notify('Berhasil', response.message || 'Tugas satpam berhasil diklaim.', 'success');
                        loadQueueData(false);
                    },
                    error: function (xhr) {
                        const message = xhr.responseJSON?.message || 'Terjadi kesalahan saat mengklaim tugas satpam.';
                        notify('Gagal', message, 'error');
                    },
                    complete: function () {
                        btn.prop('disabled', false);
                        btn.find('.spinner-border').addClass('d-none');
                    }
                });
            });
        });
    </script>
@endpush
