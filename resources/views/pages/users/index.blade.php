@extends('layouts.app')

@section('styles')
    @include('pages.partials.mahasiswa-loan-styles')
    <style>
        .user-mgmt-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            object-fit: cover;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.82rem;
            font-weight: 700;
            letter-spacing: 0.02em;
        }

        .user-mgmt-avatar-initials {
            background-color: rgba(var(--bs-primary-rgb), 0.14);
            color: var(--bs-primary, #435ebe);
            border: 1px solid rgba(var(--bs-primary-rgb), 0.24);
        }

        html[data-bs-theme="dark"] .user-mgmt-avatar-initials {
            background-color: rgba(var(--bs-primary-rgb), 0.24);
            color: #c7d2fe;
            border-color: rgba(255, 255, 255, 0.12);
        }

        /* DataTables Top/Bottom Controls Alignment */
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
            min-width: 240px;
        }

        .loan-panel .dataTables_wrapper .pagination {
            flex-wrap: wrap;
            row-gap: 0.35rem;
            margin-bottom: 0;
        }

        .user-cell-value {
            min-width: 0;
            max-width: 100%;
            overflow-wrap: anywhere;
        }

        /* Mobile Card Refinements for User Management (< 768px) */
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

            /* Primary User Cell as Clean Full-Width Card Header */
            #table2.loan-mobile-cards tbody td.user-col-primary {
                display: block !important;
                text-align: left !important;
                padding: 0.1rem 0 0.65rem 0 !important;
                margin-bottom: 0.2rem !important;
                border-bottom: 1px solid rgba(148, 163, 184, 0.25) !important;
            }

            #table2.loan-mobile-cards tbody td.user-col-primary::before {
                display: none !important;
            }

            #table2.loan-mobile-cards tbody td.user-col-primary .user-mgmt-avatar {
                width: 40px;
                height: 40px;
                font-size: 0.86rem;
            }

            /* Balanced Key-Value Rows */
            #table2.loan-mobile-cards tbody td:not(.dataTables_empty):not(.user-col-primary):not(.loan-col-action) {
                align-items: center;
                padding: 0.45rem 0 !important;
            }

            #table2.loan-mobile-cards tbody td:not(.dataTables_empty):not(.user-col-primary):not(.loan-col-action)::before {
                max-width: 36%;
                padding-top: 0;
            }

            /* Touch-Friendly Action Bar at Bottom of Card */
            #table2.loan-mobile-cards tbody td.loan-col-action {
                padding-top: 0.7rem !important;
            }

            #table2.loan-mobile-cards tbody td.loan-col-action .loan-action-group {
                display: flex;
                width: 100%;
                gap: 0.4rem;
                justify-content: flex-end;
                flex-wrap: wrap;
            }

            #table2.loan-mobile-cards tbody td.loan-col-action .loan-action-btn {
                min-height: 35px;
                min-width: 38px;
                justify-content: center;
                padding: 0.35rem 0.65rem !important;
            }

            #table2.loan-mobile-cards tbody td.loan-col-action .verifyUserBtn {
                flex: 1 1 auto;
            }

            #btnResetUserFilter {
                width: 100%;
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
                    <div class="loan-stat-value" id="statTotalUsers">{{ $stats['total'] ?? 0 }}</div>
                    <div class="loan-stat-label text-truncate">Total Pengguna</div>
                </div>
                <div class="loan-stat-icon icon-bg-indigo">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="loan-stat-card d-flex align-items-center justify-content-between gap-2">
                <div class="loan-stat-body min-w-0">
                    <div class="loan-stat-value" id="statUnverifiedUsers">{{ $stats['unverified'] ?? 0 }}</div>
                    <div class="loan-stat-label text-truncate">Menunggu Verifikasi</div>
                </div>
                <div class="loan-stat-icon icon-bg-amber">
                    <i class="bi bi-person-exclamation"></i>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="loan-stat-card d-flex align-items-center justify-content-between gap-2">
                <div class="loan-stat-body min-w-0">
                    <div class="loan-stat-value" id="statActiveUsers">{{ $stats['active'] ?? 0 }}</div>
                    <div class="loan-stat-label text-truncate">Akun Aktif</div>
                </div>
                <div class="loan-stat-icon icon-bg-green">
                    <i class="bi bi-person-check-fill"></i>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="loan-stat-card d-flex align-items-center justify-content-between gap-2">
                <div class="loan-stat-body min-w-0">
                    <div class="loan-stat-value" id="statInactiveUsers">{{ $stats['inactive'] ?? 0 }}</div>
                    <div class="loan-stat-label text-truncate">Akun Nonaktif</div>
                </div>
                <div class="loan-stat-icon icon-bg-red">
                    <i class="bi bi-person-slash"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Cohesive User Management Panel --}}
    <section class="section">
        <div class="card loan-panel">
            <div class="card-header px-3 px-sm-4 py-3">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
                    <div class="d-flex align-items-center gap-2 gap-sm-3">
                        <div class="loan-icon-box icon-bg-indigo">
                            <i class="bi bi-person-gear"></i>
                        </div>
                        <div>
                            <h5 class="loan-section-title">Daftar Pengguna Sistem</h5>
                            <p class="loan-section-sub">Kelola akun sivitas akademika, verifikasi pendaftaran baru, status keaktifan, dan reset kata sandi.</p>
                        </div>
                    </div>

                    <div class="loan-header-actions d-flex flex-wrap align-items-center gap-2 flex-shrink-0">
                        <button type="button"
                            class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold d-md-none"
                            data-bs-toggle="collapse"
                            data-bs-target="#userFilterCollapse"
                            aria-expanded="false"
                            aria-controls="userFilterCollapse">
                            <i class="bi bi-funnel me-1"></i>Filter
                        </button>

                        <button type="button" class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold"
                            data-bs-toggle="modal" data-bs-target="#addUserModal">
                            <i class="bi bi-person-plus-fill me-1"></i>Tambah Pengguna
                        </button>
                    </div>
                </div>

                {{-- Scrollable Account Status Filter Pills --}}
                <div class="scroll-cue-wrapper mt-3">
                    <div class="scroll-cue-list loan-filter-pills" id="accountStatusPills" role="tablist" aria-label="Filter Status Akun">
                        <button type="button" class="loan-filter-pill active" data-status="all">
                            <i class="bi bi-people me-1"></i>Semua Akun
                        </button>
                        <button type="button" class="loan-filter-pill" data-status="unverified">
                            <i class="bi bi-hourglass-split me-1"></i>Menunggu Verifikasi
                            <span class="badge bg-warning text-dark rounded-pill ms-1" id="pillUnverifiedCount">{{ $stats['unverified'] ?? 0 }}</span>
                        </button>
                        <button type="button" class="loan-filter-pill" data-status="active">
                            <i class="bi bi-check-circle me-1"></i>Akun Aktif
                        </button>
                        <button type="button" class="loan-filter-pill" data-status="inactive">
                            <i class="bi bi-slash-circle me-1"></i>Akun Nonaktif
                            <span class="badge bg-danger rounded-pill ms-1 {{ ($stats['inactive'] ?? 0) > 0 ? '' : 'd-none' }}" id="pillInactiveCount">{{ $stats['inactive'] ?? 0 }}</span>
                        </button>
                    </div>
                    <span class="scroll-cue-chevron" aria-hidden="true"><i class="bi bi-chevron-right"></i></span>
                </div>

                {{-- Collapsible Role & Account Status Filter Bar --}}
                <div class="collapse d-md-block mt-3" id="userFilterCollapse">
                    <div class="presensi-filter-panel">
                        <div class="row g-2 g-sm-3 align-items-end">
                            <div class="col-12 col-sm-6 col-md-4">
                                <label for="filter_users_with_role" class="form-label small fw-semibold mb-1">Filter Role</label>
                                <select class="form-select form-select-sm" id="filter_users_with_role">
                                    <option value="">Semua Role</option>
                                    @foreach ($roles as $role)
                                        <option value="{{ $role->id }}">{{ $role->nama_role }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-sm-6 col-md-4">
                                <label for="filter_account_status" class="form-label small fw-semibold mb-1">Status Akun</label>
                                <select class="form-select form-select-sm" id="filter_account_status">
                                    <option value="all" selected>Semua Status Akun</option>
                                    <option value="unverified">Menunggu Verifikasi</option>
                                    <option value="active">Terverifikasi &amp; Aktif</option>
                                    <option value="inactive">Nonaktif</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-4">
                                <div class="d-flex gap-2 justify-content-md-end">
                                    <button type="button" id="btnResetUserFilter" class="btn btn-outline-secondary btn-sm rounded-3 fw-semibold px-3">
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
                    <table class="table table-hover loan-table loan-mobile-cards align-middle w-100" id="table2">
                        <thead>
                            <tr>
                                <th>Pengguna</th>
                                <th>Role &amp; Unit</th>
                                <th>Identitas</th>
                                <th>Status Akun</th>
                                <th>Login Terakhir</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <!-- Modal Generate Reset Link -->
    <div class="modal fade loan-modal" id="resetLinkModal" tabindex="-1" aria-labelledby="resetLinkModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content loan-modal-content">
                <div class="modal-header px-3 px-sm-4 py-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="loan-icon-box icon-bg-amber" style="width: 36px; height: 36px; font-size: 1rem; border-radius: 10px;">
                            <i class="bi bi-key-fill"></i>
                        </span>
                        <h5 class="modal-title fw-bold mb-0" id="resetLinkModalLabel">Tautan Reset Password</h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body px-3 px-sm-4 py-3 text-center">
                    <p class="small text-muted mb-2">
                        Tautan reset password sekali pakai untuk:<br>
                        <strong class="text-body" id="resetTargetEmail"></strong>
                    </p>

                    <div class="input-group mb-2">
                        <input type="text" id="generatedResetUrl" class="form-control form-control-sm" readonly>
                        <button class="btn btn-primary btn-sm px-3 fw-semibold" type="button" id="copyResetUrl">
                            <i class="bi bi-clipboard me-1"></i>Salin
                        </button>
                    </div>
                    <div id="copySuccess" class="text-success d-none mb-3 small fw-semibold">
                        <i class="bi bi-check-circle-fill me-1"></i>Tautan berhasil disalin ke clipboard!
                    </div>

                    <div id="waTargetHint" class="small text-muted mb-2"></div>

                    <a href="#" id="sendToWaBtn" target="_blank" rel="noopener noreferrer"
                        class="btn btn-success rounded-pill w-100 fw-semibold">
                        <i class="bi bi-whatsapp me-1"></i>Kirim Tautan via WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>

    @include('pages.users.modals.add')
    @include('pages.users.modals.edit')
@endsection

@section('scripts')
    <script>
        $(document).ready(function () {
            const csrfToken = '{{ csrf_token() }}';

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
                $('#statTotalUsers').text(stats.total ?? 0);
                $('#statUnverifiedUsers').text(stats.unverified ?? 0);
                $('#statActiveUsers').text(stats.active ?? 0);
                $('#statInactiveUsers').text(stats.inactive ?? 0);
                $('#pillUnverifiedCount').text(stats.unverified ?? 0);

                const inactiveCount = Number(stats.inactive ?? 0);
                $('#pillInactiveCount').text(inactiveCount).toggleClass('d-none', inactiveCount <= 0);
            }

            const customized_datatable = $('#table2').DataTable({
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
                    sEmptyTable: 'Tidak ada data pengguna',
                    sProcessing: 'Memuat data pengguna...',
                    sLengthMenu: 'Tampilkan _MENU_ akun',
                    sZeroRecords: 'Tidak ditemukan pengguna yang cocok',
                    sInfo: 'Menampilkan _START_ - _END_ dari _TOTAL_ akun',
                    sInfoEmpty: 'Menampilkan 0 akun',
                    sInfoFiltered: '(disaring dari _MAX_ total akun)',
                    sSearch: 'Cari:',
                    searchPlaceholder: 'Nama, email, NIP, NRP, prodi...',
                    oPaginate: {
                        sFirst: '«',
                        sPrevious: '‹',
                        sNext: '›',
                        sLast: '»'
                    }
                },
                ajax: {
                    url: "{{ route('users.index') }}",
                    type: 'GET',
                    data: function (d) {
                        d.role_id = $('#filter_users_with_role').val();
                        d.account_status = $('#filter_account_status').val();
                    },
                    dataSrc: function (json) {
                        updateStatsFromResponse(json.stats);
                        return json.data || [];
                    }
                },
                columns: [
                    { data: 'pengguna', name: 'nama_asli', orderable: true, searchable: true, className: 'user-col-primary' },
                    { data: 'role_unit', name: 'role_id', orderable: true, searchable: false },
                    { data: 'identitas', name: 'identitas', orderable: false, searchable: false },
                    { data: 'status_akun', name: 'is_verified', orderable: true, searchable: false },
                    { data: 'last_login_at', name: 'last_login_at', orderable: true, searchable: false },
                    { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-end text-nowrap loan-col-action' }
                ],
                createdRow: function (row) {
                    const labels = ['Pengguna', 'Role & Unit', 'Identitas', 'Status Akun', 'Login Terakhir', 'Aksi'];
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
            customized_datatable.on('draw', setTableColor);

            function syncStatusPills(statusVal) {
                const current = statusVal || 'all';
                $('#accountStatusPills .loan-filter-pill').removeClass('active');
                $('#accountStatusPills .loan-filter-pill[data-status="' + current + '"]').addClass('active');
            }

            $('#accountStatusPills .loan-filter-pill').on('click', function () {
                const statusVal = String($(this).data('status') || 'all');
                $('#filter_account_status').val(statusVal);
                syncStatusPills(statusVal);
                customized_datatable.ajax.reload();
            });

            $('#filter_users_with_role, #filter_account_status').on('change', function () {
                syncStatusPills($('#filter_account_status').val());
                customized_datatable.ajax.reload();
            });

            $('#btnResetUserFilter').on('click', function () {
                $('#filter_users_with_role').val('');
                $('#filter_account_status').val('all');
                syncStatusPills('all');
                customized_datatable.search('').draw();
            });

            // Password visibility toggle & random generator
            $('body').on('click', '.btn-toggle-password', function () {
                const targetInput = $($(this).data('target'));
                const icon = $(this).find('i');
                if (targetInput.attr('type') === 'password') {
                    targetInput.attr('type', 'text');
                    icon.removeClass('bi-eye').addClass('bi-eye-slash');
                } else {
                    targetInput.attr('type', 'password');
                    icon.removeClass('bi-eye-slash').addClass('bi-eye');
                }
            });

            $('#btnGenerateRandomPwd').on('click', function () {
                const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz23456789!@#$';
                let pwd = '';
                for (let i = 0; i < 10; i++) {
                    pwd += chars.charAt(Math.floor(Math.random() * chars.length));
                }
                const pwdInput = $('#password');
                pwdInput.val(pwd).attr('type', 'text');
                pwdInput.siblings('.btn-toggle-password').find('i').removeClass('bi-eye').addClass('bi-eye-slash');
            });

            // Handle Verification
            $('body').on('click', '.verifyUserBtn', function () {
                const id = $(this).data('id');
                const name = $(this).data('name') || 'pengguna ini';
                const btn = $(this);

                Swal.fire({
                    title: 'Verifikasi Akun Pengguna?',
                    text: `Setujui akses login SIMLAB untuk ${name}?`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Verifikasi',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (!result.isConfirmed) return;

                    const origHtml = btn.html();
                    btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');

                    $.ajax({
                        url: `/users/${id}/verify`,
                        type: 'PATCH',
                        data: { _token: csrfToken },
                        success: function (response) {
                            showToast(response.message);
                            customized_datatable.ajax.reload(null, false);
                        },
                        error: function (xhr) {
                            btn.prop('disabled', false).html(origHtml);
                            Swal.fire('Gagal', xhr.responseJSON?.message || 'Gagal memverifikasi pengguna.', 'error');
                        }
                    });
                });
            });

            // Handle Toggle Active / Inactive
            $('body').on('click', '.toggleActiveBtn', function () {
                const id = $(this).data('id');
                const name = $(this).data('name') || 'pengguna ini';
                const isCurrentlyActive = Number($(this).data('active')) === 1;
                const btn = $(this);

                Swal.fire({
                    title: isCurrentlyActive ? 'Nonaktifkan Akun?' : 'Aktifkan Kembali Akun?',
                    text: isCurrentlyActive
                        ? `${name} tidak akan bisa login ke sistem sampai akunnya diaktifkan kembali.`
                        : `Pulihkan akses login untuk ${name}?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: isCurrentlyActive ? '#dc2626' : '#059669',
                    confirmButtonText: isCurrentlyActive ? 'Ya, Nonaktifkan' : 'Ya, Aktifkan',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (!result.isConfirmed) return;

                    const origHtml = btn.html();
                    btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');

                    $.ajax({
                        url: `/users/${id}/toggle-active`,
                        type: 'PATCH',
                        data: { _token: csrfToken },
                        success: function (response) {
                            showToast(response.message);
                            customized_datatable.ajax.reload(null, false);
                        },
                        error: function (xhr) {
                            btn.prop('disabled', false).html(origHtml);
                            Swal.fire('Tidak Dapat Diproses', xhr.responseJSON?.message || 'Gagal mengubah status akun.', 'error');
                        }
                    });
                });
            });

            // Handle Generate Reset Link
            $('body').on('click', '.generateResetBtn', function () {
                const id = $(this).data('id');
                const btn = $(this);
                const origHtml = btn.html();

                btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');

                $.ajax({
                    url: `/users/${id}/generate-reset-link`,
                    type: 'POST',
                    data: { _token: csrfToken },
                    success: function (response) {
                        btn.prop('disabled', false).html(origHtml);

                        $('#resetTargetEmail').text(response.email);
                        $('#generatedResetUrl').val(response.reset_url);
                        $('#copySuccess').addClass('d-none');

                        const waText = encodeURIComponent(
                            `Halo${response.nama ? ' ' + response.nama : ''}, berikut adalah tautan untuk mereset password akun SIMLAB Anda:\n${response.reset_url}\n\nTautan ini hanya dapat digunakan satu kali.`
                        );

                        if (response.wa_phone) {
                            $('#sendToWaBtn').attr('href', `https://wa.me/${encodeURIComponent(response.wa_phone)}?text=${waText}`);
                            $('#waTargetHint').html(`<i class="bi bi-check2-circle text-success me-1"></i>Langsung diarahkan ke nomor WA: <strong>+${ $('<div>').text(response.wa_phone).html() }</strong>`);
                        } else {
                            $('#sendToWaBtn').attr('href', `https://wa.me/?text=${waText}`);
                            $('#waTargetHint').html('<i class="bi bi-info-circle me-1"></i>Nomor WA belum tercatat di profil. Anda dapat memilih kontak secara manual di WhatsApp.');
                        }

                        $('#resetLinkModal').modal('show');
                    },
                    error: function (xhr) {
                        btn.prop('disabled', false).html(origHtml);
                        Swal.fire('Gagal', xhr.responseJSON?.message || 'Gagal membuat tautan reset password.', 'error');
                    }
                });
            });

            // Copy to clipboard
            $('#copyResetUrl').on('click', function () {
                const copyInput = document.getElementById('generatedResetUrl');
                copyInput.select();
                copyInput.setSelectionRange(0, 99999);
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(copyInput.value);
                } else {
                    document.execCommand('copy');
                }
                $('#copySuccess').removeClass('d-none');
            });

            // Toggle Fields based on Role (Add Modal)
            $('#role_id').on('change', function () {
                const slug = $(this).find(':selected').data('slug');
                $('.field-group').hide();

                if (slug === 'mahasiswa') {
                    $('.nrp-field, .prodi-field').show();
                } else if (slug === 'dosen' || slug === 'plp') {
                    $('.nip-field, .gelar-field, .prodi-field, .jabatan-field').show();
                } else if (slug === 'satpam') {
                    $('.jabatan-field').show();
                }
            });

            // Reset Add Modal on Show
            $('#addUserModal').on('show.bs.modal', function () {
                $('#addUserForm')[0].reset();
                $('#password').attr('type', 'password');
                $('#addUserForm .btn-toggle-password i').removeClass('bi-eye-slash').addClass('bi-eye');
                $('.field-group').hide();
                $('#addUserForm .error-text').text('');
                $('#addUserForm input, #addUserForm select').removeClass('is-invalid');
            });

            // Handle Add User Submit
            $('#addUserForm').on('submit', function (e) {
                e.preventDefault();
                const form = $(this);
                const btn = $('#saveUserBtn');
                const origHtml = '<i class="bi bi-check2-circle me-1"></i>Simpan Pengguna';

                $('#addUserForm .error-text').text('');
                $('#addUserForm input, #addUserForm select').removeClass('is-invalid');
                btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Menyimpan...');

                $.ajax({
                    url: "{{ route('users.store') }}",
                    type: 'POST',
                    data: form.serialize(),
                    success: function (response) {
                        $('#addUserModal').modal('hide');
                        btn.prop('disabled', false).html(origHtml);
                        showToast(response.message);
                        customized_datatable.ajax.reload(null, false);
                    },
                    error: function (xhr) {
                        btn.prop('disabled', false).html(origHtml);
                        if (xhr.status === 422 && xhr.responseJSON?.errors) {
                            $.each(xhr.responseJSON.errors, function (prefix, val) {
                                $('#addUserForm .' + prefix + '_error').text(val[0]);
                                $('#addUserForm #' + prefix).addClass('is-invalid');
                            });
                        } else {
                            Swal.fire('Gagal Menyimpan', xhr.responseJSON?.message || 'Terjadi kesalahan saat menyimpan pengguna.', 'error');
                        }
                    }
                });
            });

            // Toggle Fields based on Role (Edit Modal)
            $('#edit_role_id').on('change', function () {
                const slug = $(this).find(':selected').data('slug');
                $('.edit-field-group').hide();

                if (slug === 'mahasiswa') {
                    $('.edit-nrp-field, .edit-prodi-field').show();
                } else if (slug === 'dosen' || slug === 'plp') {
                    $('.edit-nip-field, .edit-gelar-field, .edit-prodi-field, .edit-jabatan-field').show();
                } else if (slug === 'satpam') {
                    $('.edit-jabatan-field').show();
                }
            });

            // Handle Edit Button Click
            $('body').on('click', '.editUserBtn', function () {
                const id = $(this).data('id');
                $('#editUserForm .error-text').text('');
                $('#editUserForm input, #editUserForm select').removeClass('is-invalid');
                $('#edit_password').val('').attr('type', 'password');
                $('#editUserForm .btn-toggle-password i').removeClass('bi-eye-slash').addClass('bi-eye');

                $.get(`/users/${id}/edit`, function (response) {
                    if (response.success) {
                        const user = response.data;
                        $('#edit_id').val(user.id);
                        $('#edit_role_id').val(user.role_id).trigger('change');
                        $('#edit_nama_asli').val(user.nama_asli);
                        $('#edit_email').val(user.email);
                        $('#edit_no_hp').val(user.no_hp);
                        $('#edit_nip').val(user.nip);
                        $('#edit_nrp').val(user.nrp);
                        $('#edit_gelar_depan').val(user.gelar_depan);
                        $('#edit_gelar_belakang').val(user.gelar_belakang);
                        $('#edit_prodi_id').val(user.prodi_id);
                        $('#edit_jabatan_id').val(user.jabatan_id);

                        $('#editUserModal').modal('show');
                    }
                }).fail(function (xhr) {
                    Swal.fire('Gagal', xhr.responseJSON?.message || 'Gagal mengambil data pengguna.', 'error');
                });
            });

            // Handle Update User Submit
            $('#editUserForm').on('submit', function (e) {
                e.preventDefault();
                const form = $(this);
                const id = $('#edit_id').val();
                const btn = $('#updateUserBtn');
                const origHtml = '<i class="bi bi-check2-circle me-1"></i>Perbarui Pengguna';

                $('#editUserForm .error-text').text('');
                $('#editUserForm input, #editUserForm select').removeClass('is-invalid');
                btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Memperbarui...');

                $.ajax({
                    url: `/users/${id}`,
                    type: 'PUT',
                    data: form.serialize(),
                    success: function (response) {
                        $('#editUserModal').modal('hide');
                        btn.prop('disabled', false).html(origHtml);
                        showToast(response.message);
                        customized_datatable.ajax.reload(null, false);
                    },
                    error: function (xhr) {
                        btn.prop('disabled', false).html(origHtml);
                        if (xhr.status === 422 && xhr.responseJSON?.errors) {
                            $.each(xhr.responseJSON.errors, function (prefix, val) {
                                $('#editUserForm .edit_' + prefix + '_error').text(val[0]);
                                $('#editUserForm #edit_' + prefix).addClass('is-invalid');
                            });
                        } else {
                            Swal.fire('Gagal Memperbarui', xhr.responseJSON?.message || 'Terjadi kesalahan saat memperbarui data pengguna.', 'error');
                        }
                    }
                });
            });

            // Handle Delete User
            $('body').on('click', '.deleteUserBtn', function () {
                const id = $(this).data('id');
                const name = $(this).data('name') || 'pengguna ini';

                Swal.fire({
                    title: 'Hapus Pengguna Permanen?',
                    text: `Data akun ${name} akan dihapus permanen. Jika pengguna memiliki riwayat transaksi, sebaiknya gunakan fitur Nonaktifkan Akun.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    confirmButtonText: 'Ya, Hapus Permanen',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (!result.isConfirmed) return;

                    $.ajax({
                        url: `/users/${id}`,
                        type: 'DELETE',
                        data: { _token: csrfToken },
                        success: function (response) {
                            showToast(response.message);
                            customized_datatable.ajax.reload(null, false);
                        },
                        error: function (xhr) {
                            if (xhr.status === 409 && xhr.responseJSON?.can_deactivate) {
                                Swal.fire({
                                    title: 'Tidak Dapat Dihapus Permanen',
                                    text: xhr.responseJSON.message,
                                    icon: 'info',
                                    showCancelButton: true,
                                    confirmButtonColor: '#d97706',
                                    confirmButtonText: 'Nonaktifkan Akun Saja',
                                    cancelButtonText: 'Tutup'
                                }).then((deactResult) => {
                                    if (!deactResult.isConfirmed) return;
                                    $.ajax({
                                        url: `/users/${id}/toggle-active`,
                                        type: 'PATCH',
                                        data: { _token: csrfToken },
                                        success: function (resp) {
                                            showToast(resp.message);
                                            customized_datatable.ajax.reload(null, false);
                                        },
                                        error: function (errXhr) {
                                            Swal.fire('Gagal', errXhr.responseJSON?.message || 'Gagal menonaktifkan akun.', 'error');
                                        }
                                    });
                                });
                            } else {
                                Swal.fire('Tidak Dapat Dihapus', xhr.responseJSON?.message || 'Gagal menghapus pengguna.', 'error');
                            }
                        }
                    });
                });
            });
        });
    </script>
@endsection
