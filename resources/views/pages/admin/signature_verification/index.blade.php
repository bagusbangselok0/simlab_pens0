@extends('layouts.app')

@section('title', 'Verifikasi Tanda Tangan Digital')

@section('styles')
    @include('pages.partials.mahasiswa-loan-styles')
    <style>
        .sig-avatar {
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

        html[data-bs-theme="dark"] .sig-avatar {
            background-color: rgba(var(--bs-primary-rgb), 0.24);
            color: #c7d2fe;
            border-color: rgba(255, 255, 255, 0.12);
        }

        .sig-cell-val {
            min-width: 0;
            max-width: 100%;
            overflow-wrap: anywhere;
        }

        /* Crisp White Paper Container so dark-ink transparent PNG signatures stay clear in Dark Mode */
        .sig-thumb-btn {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 128px;
            height: 58px;
            padding: 6px 10px;
            border-radius: 12px;
            background-color: #ffffff;
            border: 1px solid rgba(15, 23, 42, 0.14);
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.06);
            cursor: pointer;
            transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
        }

        .sig-thumb-btn:hover {
            transform: translateY(-1px);
            border-color: var(--bs-primary, #435ebe);
            box-shadow: 0 6px 16px rgba(15, 23, 42, 0.12);
        }

        .sig-thumb-img {
            max-width: 100%;
            max-height: 44px;
            object-fit: contain;
            display: block;
        }

        .sig-thumb-zoom {
            position: absolute;
            right: 5px;
            bottom: 4px;
            width: 20px;
            height: 20px;
            border-radius: 999px;
            background-color: rgba(15, 23, 42, 0.72);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.65rem;
            opacity: 0.85;
        }

        .sig-preview-stage {
            background-color: #ffffff;
            background-image: radial-gradient(#cbd5e1 0.8px, transparent 0.8px);
            background-size: 14px 14px;
            border: 1px solid rgba(15, 23, 42, 0.12);
            border-radius: 14px;
            padding: 1.5rem 1rem;
            min-height: 190px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sig-preview-stage img {
            max-width: 100%;
            max-height: 240px;
            object-fit: contain;
        }

        .sig-reason-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 0.4rem;
        }

        .sig-reason-chip {
            border-radius: 999px;
            padding: 0.25rem 0.7rem;
            font-size: 0.75rem;
            font-weight: 600;
            background-color: #f1f5f9;
            color: #334155;
            border: 1px solid rgba(15, 23, 42, 0.1);
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .sig-reason-chip:hover {
            background-color: rgba(220, 38, 38, 0.1);
            color: #b91c1c;
            border-color: rgba(220, 38, 38, 0.3);
        }

        html[data-bs-theme="dark"] .sig-reason-chip {
            background-color: rgba(255, 255, 255, 0.06);
            color: #cbd5e1;
            border-color: rgba(255, 255, 255, 0.12);
        }

        html[data-bs-theme="dark"] .sig-reason-chip:hover {
            background-color: rgba(239, 68, 68, 0.2);
            color: #fca5a5;
            border-color: rgba(248, 113, 113, 0.35);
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

        /* Mobile Card Ergonomics (< 768px) */
        @media (max-width: 767.98px) {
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

            #signatureTable.loan-mobile-cards tbody td.sig-col-primary {
                display: block !important;
                text-align: left !important;
                padding: 0.1rem 0 0.65rem 0 !important;
                margin-bottom: 0.2rem !important;
                border-bottom: 1px solid rgba(148, 163, 184, 0.25) !important;
            }

            #signatureTable.loan-mobile-cards tbody td.sig-col-primary::before {
                display: none !important;
            }

            #signatureTable.loan-mobile-cards tbody td:not(.dataTables_empty):not(.sig-col-primary):not(.loan-col-action) {
                align-items: center;
                padding: 0.5rem 0 !important;
            }

            #signatureTable.loan-mobile-cards tbody td:not(.dataTables_empty):not(.sig-col-primary):not(.loan-col-action)::before {
                max-width: 36%;
                padding-top: 0;
            }

            #signatureTable.loan-mobile-cards tbody td .sig-cell-val {
                flex: 1 1 0;
                text-align: right;
                display: flex;
                flex-direction: column;
                align-items: flex-end;
            }

            #signatureTable.loan-mobile-cards tbody td .loan-badge {
                white-space: normal;
                text-align: right;
                line-height: 1.3;
            }

            .sig-thumb-btn {
                width: 136px;
                height: 60px;
            }

            #signatureTable.loan-mobile-cards tbody td.loan-col-action {
                padding-top: 0.7rem !important;
            }

            #signatureTable.loan-mobile-cards tbody td.loan-col-action .loan-action-group {
                display: flex;
                width: 100%;
                gap: 0.45rem;
            }

            #signatureTable.loan-mobile-cards tbody td.loan-col-action .loan-action-btn {
                flex: 1 1 0;
                min-height: 36px;
                justify-content: center;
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
                    <div class="loan-stat-value" id="statSigPending">{{ $stats['pending'] ?? 0 }}</div>
                    <div class="loan-stat-label text-truncate">Menunggu Review</div>
                </div>
                <div class="loan-stat-icon icon-bg-amber">
                    <i class="bi bi-clock-history"></i>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="loan-stat-card d-flex align-items-center justify-content-between gap-2">
                <div class="loan-stat-body min-w-0">
                    <div class="loan-stat-value" id="statSigApproved">{{ $stats['approved'] ?? 0 }}</div>
                    <div class="loan-stat-label text-truncate">Disetujui</div>
                </div>
                <div class="loan-stat-icon icon-bg-green">
                    <i class="bi bi-patch-check-fill"></i>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="loan-stat-card d-flex align-items-center justify-content-between gap-2">
                <div class="loan-stat-body min-w-0">
                    <div class="loan-stat-value" id="statSigRejected">{{ $stats['rejected'] ?? 0 }}</div>
                    <div class="loan-stat-label text-truncate">Ditolak</div>
                </div>
                <div class="loan-stat-icon icon-bg-red">
                    <i class="bi bi-x-circle-fill"></i>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="loan-stat-card d-flex align-items-center justify-content-between gap-2">
                <div class="loan-stat-body min-w-0">
                    <div class="loan-stat-value" id="statSigTotal">{{ $stats['total'] ?? 0 }}</div>
                    <div class="loan-stat-label text-truncate">Total Pengunggah</div>
                </div>
                <div class="loan-stat-icon icon-bg-indigo">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Cohesive Verification Panel --}}
    <section class="section">
        <div class="card loan-panel">
            <div class="card-header px-3 px-sm-4 py-3">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
                    <div class="d-flex align-items-center gap-2 gap-sm-3">
                        <div class="loan-icon-box icon-bg-indigo">
                            <i class="bi bi-pen-fill"></i>
                        </div>
                        <div>
                            <h5 class="loan-section-title">Verifikasi Tanda Tangan Digital</h5>
                            <p class="loan-section-sub">Tinjau kualitas tanda tangan digital pengguna (background bersih &amp; terbaca) sebelum digunakan pada surat resmi.</p>
                        </div>
                    </div>

                    <div class="loan-header-actions d-flex flex-wrap align-items-center gap-2 flex-shrink-0">
                        <button type="button"
                            class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold d-md-none"
                            data-bs-toggle="collapse"
                            data-bs-target="#sigFilterCollapse"
                            aria-expanded="false"
                            aria-controls="sigFilterCollapse">
                            <i class="bi bi-funnel me-1"></i>Filter
                        </button>

                        <button type="button" id="btnRefreshSig"
                            class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold">
                            <i class="bi bi-arrow-clockwise me-1"></i>Refresh
                        </button>
                    </div>
                </div>

                {{-- Scrollable Status Filter Pills --}}
                <div class="scroll-cue-wrapper mt-3">
                    <div class="scroll-cue-list loan-filter-pills" id="sigStatusPills" role="tablist" aria-label="Filter Status Verifikasi TTD">
                        <button type="button" class="loan-filter-pill active" data-status="pending">
                            <i class="bi bi-hourglass-split me-1"></i>Menunggu Review
                            <span class="badge bg-warning text-dark rounded-pill ms-1" id="pillSigPending">{{ $stats['pending'] ?? 0 }}</span>
                        </button>
                        <button type="button" class="loan-filter-pill" data-status="approved">
                            <i class="bi bi-patch-check me-1"></i>Disetujui
                        </button>
                        <button type="button" class="loan-filter-pill" data-status="rejected">
                            <i class="bi bi-x-circle me-1"></i>Ditolak
                        </button>
                        <button type="button" class="loan-filter-pill" data-status="all">
                            <i class="bi bi-list-ul me-1"></i>Semua Status
                        </button>
                    </div>
                    <span class="scroll-cue-chevron" aria-hidden="true"><i class="bi bi-chevron-right"></i></span>
                </div>

                {{-- Collapsible Filter Bar (Always visible >= 768px) --}}
                <div class="collapse d-md-block mt-3" id="sigFilterCollapse">
                    <div class="presensi-filter-panel">
                        <div class="row g-2 g-sm-3 align-items-end">
                            <div class="col-12 col-sm-6 col-md-4">
                                <label for="filterStatus" class="form-label small fw-semibold mb-1">Status Verifikasi</label>
                                <select id="filterStatus" class="form-select form-select-sm">
                                    <option value="all">Semua Status</option>
                                    <option value="pending" selected>Menunggu Review (Pending)</option>
                                    <option value="approved">Disetujui (Approved)</option>
                                    <option value="rejected">Ditolak (Rejected)</option>
                                </select>
                            </div>
                            <div class="col-12 col-sm-6 col-md-4">
                                <label for="filterRole" class="form-label small fw-semibold mb-1">Filter Role</label>
                                <select id="filterRole" class="form-select form-select-sm">
                                    <option value="">Semua Role</option>
                                    @foreach ($roles as $role)
                                        <option value="{{ $role->id }}">{{ $role->nama_role }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-md-4">
                                <div class="d-flex justify-content-md-end">
                                    <button type="button" id="btnResetSigFilter"
                                        class="btn btn-outline-secondary btn-sm rounded-3 fw-semibold px-3 w-100 w-md-auto">
                                        <i class="bi bi-arrow-counterclockwise me-1"></i>Reset Filter
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-body px-3 px-sm-4 py-3">
                <div class="table-responsive">
                    <table class="table table-hover loan-table loan-mobile-cards align-middle w-100" id="signatureTable">
                        <thead>
                            <tr>
                                <th>Pengguna</th>
                                <th class="text-center">Pratinjau TTD</th>
                                <th class="text-center">Status Verifikasi</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    {{-- Modal Perbesar Pratinjau TTD (Light Paper Canvas) --}}
    <div class="modal fade loan-modal" id="modalPreviewSignature" tabindex="-1" aria-labelledby="modalPreviewSignatureLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content loan-modal-content">
                <div class="modal-header px-3 px-sm-4 py-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="loan-icon-box icon-bg-indigo" style="width: 36px; height: 36px; font-size: 1rem; border-radius: 10px;">
                            <i class="bi bi-zoom-in"></i>
                        </span>
                        <div>
                            <h5 class="modal-title fw-bold mb-0" id="modalPreviewSignatureLabel">Pratinjau Tanda Tangan</h5>
                            <small class="text-muted"><span id="previewUserName">-</span> &bull; <span id="previewUserRole">-</span></small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body px-3 px-sm-4 py-3">
                    <div class="sig-preview-stage mb-2">
                        <img src="" alt="Pratinjau Tanda Tangan" id="previewSigImage">
                    </div>
                    <div class="d-flex justify-content-between align-items-center small text-muted px-1">
                        <span><i class="bi bi-info-circle me-1"></i>Pastikan garis tanda tangan jelas &amp; latar bersih.</span>
                        <a href="#" target="_blank" rel="noopener noreferrer" id="previewOpenRawLink" class="fw-semibold text-decoration-none">
                            Buka Asli <i class="bi bi-box-arrow-up-right ms-1"></i>
                        </a>
                    </div>
                </div>

                <div class="modal-footer px-3 px-sm-4 py-3">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-semibold" data-bs-dismiss="modal">
                        Tutup
                    </button>
                    <button type="button" class="btn btn-outline-danger rounded-pill px-4 fw-semibold d-none" id="previewBtnReject">
                        <i class="bi bi-x-circle me-1"></i>Tolak
                    </button>
                    <button type="button" class="btn btn-success rounded-pill px-4 fw-semibold d-none" id="previewBtnApprove">
                        <i class="bi bi-check-circle-fill me-1"></i>Setujui
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Penolakan TTD --}}
    <div class="modal fade loan-modal" id="modalRejectSignature" tabindex="-1" aria-labelledby="modalRejectSignatureLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <form id="formRejectSignature" method="POST" class="modal-content loan-modal-content">
                @csrf
                <div class="modal-header px-3 px-sm-4 py-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="loan-icon-box icon-bg-red" style="width: 36px; height: 36px; font-size: 1rem; border-radius: 10px;">
                            <i class="bi bi-x-circle-fill"></i>
                        </span>
                        <div>
                            <h5 class="modal-title fw-bold mb-0" id="modalRejectSignatureLabel">Tolak Tanda Tangan Digital</h5>
                            <small class="text-muted">Pemilik: <strong class="text-body" id="rejectUserName">-</strong></small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body px-3 px-sm-4 py-3 text-start">
                    <div class="loan-guardrail is-danger mb-3">
                        <div class="d-flex align-items-start gap-2">
                            <i class="bi bi-exclamation-triangle-fill text-danger fs-5 flex-shrink-0"></i>
                            <div class="loan-guardrail-desc">
                                File gambar tanda tangan fisik pengguna akan <strong>dihapus permanen</strong> dari server. Pengguna wajib mengunggah ulang tanda tangan yang sesuai sebelum mengajukan peminjaman/persetujuan.
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small mb-1 d-block">Pilih Alasan Cepat (Opsional):</label>
                        <div class="sig-reason-chips">
                            <button type="button" class="sig-reason-chip" data-reason="Background tidak polos/transparan. Silakan hapus latar foto terlebih dahulu.">Background tidak polos</button>
                            <button type="button" class="sig-reason-chip" data-reason="Gambar tanda tangan buram/pecah dan sulit terbaca.">Gambar buram</button>
                            <button type="button" class="sig-reason-chip" data-reason="Pencahayaan terlalu gelap atau terdapat bayangan pada kertas.">Gelap / berbayang</button>
                            <button type="button" class="sig-reason-chip" data-reason="Gambar terpotong atau bukan merupakan tanda tangan digital yang valid.">Terpotong / tidak valid</button>
                        </div>
                    </div>

                    <div>
                        <label for="rejection_note" class="form-label fw-semibold small mb-1">
                            Alasan Penolakan <span class="text-danger">*</span>
                        </label>
                        <textarea name="rejection_note" id="rejection_note" class="form-control" rows="3"
                            placeholder="Tuliskan alasan penolakan yang jelas agar pengguna dapat memperbaikinya..." required></textarea>
                    </div>
                </div>

                <div class="modal-footer px-3 px-sm-4 py-3">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-semibold" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4 fw-semibold" id="btnSubmitRejectSig">
                        <i class="bi bi-trash me-1"></i>Tolak &amp; Hapus File
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            const csrfToken = '{{ csrf_token() }}';
            let currentRejectId = null;
            let previewData = null;

            function showToast(message, isError = false) {
                Toastify({
                    text: message,
                    duration: 3200,
                    close: true,
                    gravity: 'top',
                    position: 'right',
                    backgroundColor: isError
                        ? 'linear-gradient(to right, #ef4444, #dc2626)'
                        : 'linear-gradient(to right, #10b981, #059669)',
                }).showToast();
            }

            function updateStatsFromResponse(stats) {
                if (!stats) return;
                $('#statSigPending').text(stats.pending ?? 0);
                $('#statSigApproved').text(stats.approved ?? 0);
                $('#statSigRejected').text(stats.rejected ?? 0);
                $('#statSigTotal').text(stats.total ?? 0);
                $('#pillSigPending').text(stats.pending ?? 0);
            }

            const table = $('#signatureTable').DataTable({
                responsive: false,
                autoWidth: false,
                processing: true,
                serverSide: true,
                pagingType: 'simple_numbers',
                pageLength: 25,
                order: [],
                dom: "<'row g-2 align-items-center mb-3'<'col-12 col-md-5'l><'col-12 col-md-7'f>>" +
                     "<'row'<'col-12'tr>>" +
                     "<'row g-2 align-items-center mt-2'<'col-12 col-md-5'i><'col-12 col-md-7'p>>",
                language: {
                    sEmptyTable: 'Tidak ada data tanda tangan untuk filter ini',
                    sProcessing: 'Memuat data verifikasi...',
                    sLengthMenu: 'Tampilkan _MENU_ data',
                    sZeroRecords: 'Tidak ditemukan pengguna yang cocok',
                    sInfo: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
                    sInfoEmpty: 'Menampilkan 0 data',
                    sInfoFiltered: '(disaring dari _MAX_ total data)',
                    sSearch: 'Cari:',
                    searchPlaceholder: 'Nama, NRP, NIP, email...',
                    oPaginate: {
                        sFirst: '«',
                        sPrevious: '‹',
                        sNext: '›',
                        sLast: '»'
                    }
                },
                ajax: {
                    url: "{{ route('admin.signatures.index') }}",
                    data: function (d) {
                        d.status = $('#filterStatus').val();
                        d.role_id = $('#filterRole').val();
                    },
                    dataSrc: function (json) {
                        updateStatsFromResponse(json.stats);
                        return json.data || [];
                    }
                },
                columns: [
                    { data: 'user_info', name: 'nama_asli', orderable: true, searchable: true, className: 'sig-col-primary' },
                    { data: 'signature_preview', name: 'signature_path', orderable: false, searchable: false, className: 'text-md-center' },
                    { data: 'status_badge', name: 'signature_status', orderable: true, searchable: false, className: 'text-md-center' },
                    { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-end loan-col-action' }
                ],
                createdRow: function (row) {
                    const labels = ['Pengguna', 'Pratinjau TTD', 'Status Verifikasi', 'Aksi'];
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

            function syncStatusPills(statusVal) {
                const current = statusVal || 'all';
                $('#sigStatusPills .loan-filter-pill').removeClass('active');
                $('#sigStatusPills .loan-filter-pill[data-status="' + current + '"]').addClass('active');
            }

            $('#sigStatusPills .loan-filter-pill').on('click', function () {
                const statusVal = String($(this).data('status') || 'all');
                $('#filterStatus').val(statusVal);
                syncStatusPills(statusVal);
                table.ajax.reload();
            });

            $('#filterStatus, #filterRole').on('change', function () {
                syncStatusPills($('#filterStatus').val());
                table.ajax.reload();
            });

            $('#btnRefreshSig').on('click', function () {
                table.ajax.reload(null, false);
            });

            $('#btnResetSigFilter').on('click', function () {
                $('#filterStatus').val('pending');
                $('#filterRole').val('');
                syncStatusPills('pending');
                table.search('').draw();
            });

            // Open Preview Lightbox Modal
            $(document).on('click', '.sig-thumb-btn, .sig-thumb-btn-trigger', function () {
                const $el = $(this);
                previewData = {
                    id: $el.data('id'),
                    name: $el.data('name') || '-',
                    role: $el.data('role') || '-',
                    url: $el.data('url') || '',
                    canApprove: Number($el.data('can-approve')) === 1,
                    canReject: Number($el.data('can-reject')) === 1
                };

                $('#previewUserName').text(previewData.name);
                $('#previewUserRole').text(previewData.role);
                $('#previewSigImage').attr('src', previewData.url);
                $('#previewOpenRawLink').attr('href', previewData.url);
                $('#previewBtnApprove').toggleClass('d-none', !previewData.canApprove);
                $('#previewBtnReject').toggleClass('d-none', !previewData.canReject);

                bootstrap.Modal.getOrCreateInstance(document.getElementById('modalPreviewSignature')).show();
            });

            function triggerApprove(id, name) {
                Swal.fire({
                    title: 'Setujui Tanda Tangan?',
                    text: `Apakah Anda yakin menyetujui tanda tangan digital ${name}?`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#059669',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Setujui',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (!result.isConfirmed) return;

                    $.ajax({
                        url: `/admin/verifikasi-ttd/${encodeURIComponent(id)}/approve`,
                        type: 'POST',
                        data: { _token: csrfToken },
                        success: function (res) {
                            if (res.success) {
                                showToast(res.message);
                                table.ajax.reload(null, false);
                            } else {
                                Swal.fire('Gagal', res.message || 'Gagal menyetujui tanda tangan.', 'error');
                            }
                        },
                        error: function (xhr) {
                            Swal.fire('Gagal', xhr.responseJSON?.message || 'Terjadi kesalahan sistem.', 'error');
                        }
                    });
                });
            }

            function openRejectModal(id, name) {
                currentRejectId = id;
                $('#rejectUserName').text(name || '-');
                $('#rejection_note').val('');
                bootstrap.Modal.getOrCreateInstance(document.getElementById('modalRejectSignature')).show();
            }

            $(document).on('click', '.btn-approve-sign', function () {
                triggerApprove($(this).data('id'), $(this).data('name'));
            });

            $(document).on('click', '.btn-reject-sign', function () {
                openRejectModal($(this).data('id'), $(this).data('name'));
            });

            $('#previewBtnApprove').on('click', function () {
                if (!previewData) return;
                bootstrap.Modal.getOrCreateInstance(document.getElementById('modalPreviewSignature')).hide();
                triggerApprove(previewData.id, previewData.name);
            });

            $('#previewBtnReject').on('click', function () {
                if (!previewData) return;
                bootstrap.Modal.getOrCreateInstance(document.getElementById('modalPreviewSignature')).hide();
                openRejectModal(previewData.id, previewData.name);
            });

            // Quick Reject Reason Chips
            $('.sig-reason-chip').on('click', function () {
                $('#rejection_note').val($(this).data('reason')).focus();
            });

            // Submit Reject
            $('#formRejectSignature').on('submit', function (e) {
                e.preventDefault();
                if (!currentRejectId) return;

                const note = $('#rejection_note').val();
                const $btn = $('#btnSubmitRejectSig');
                const origHtml = '<i class="bi bi-trash me-1"></i>Tolak &amp; Hapus File';

                $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Memproses...');

                $.ajax({
                    url: `/admin/verifikasi-ttd/${encodeURIComponent(currentRejectId)}/reject`,
                    type: 'POST',
                    data: {
                        _token: csrfToken,
                        rejection_note: note
                    },
                    success: function (res) {
                        $btn.prop('disabled', false).html(origHtml);
                        bootstrap.Modal.getOrCreateInstance(document.getElementById('modalRejectSignature')).hide();
                        if (res.success) {
                            showToast(res.message);
                            table.ajax.reload(null, false);
                        } else {
                            Swal.fire('Gagal', res.message || 'Gagal menolak tanda tangan.', 'error');
                        }
                    },
                    error: function (xhr) {
                        $btn.prop('disabled', false).html(origHtml);
                        Swal.fire('Gagal', xhr.responseJSON?.message || 'Terjadi kesalahan sistem.', 'error');
                    }
                });
            });
        });
    </script>
@endpush
