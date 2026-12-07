@extends('layouts.app')

@section('styles')
    @include('pages.partials.mahasiswa-loan-styles')
    <style>
        .profile-hero-header {
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(15, 23, 42, 0.08);
        }

        html[data-bs-theme="dark"] .profile-hero-header {
            border-bottom-color: rgba(255, 255, 255, 0.08);
        }

        .profile-avatar-btn {
            position: relative;
            display: inline-block;
            border-radius: 50%;
            padding: 0;
            border: 0;
            background: transparent;
            cursor: pointer;
        }

        .profile-avatar-img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid rgba(var(--bs-primary-rgb), 0.25);
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.1);
            transition: transform 0.2s ease, border-color 0.2s ease;
        }

        .profile-avatar-btn:hover .profile-avatar-img {
            transform: scale(1.03);
            border-color: var(--bs-primary, #435ebe);
        }

        .profile-avatar-cam {
            position: absolute;
            right: 0;
            bottom: 0;
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background-color: var(--bs-primary, #435ebe);
            color: #ffffff;
            border: 2px solid #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.72rem;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.2);
        }

        html[data-bs-theme="dark"] .profile-avatar-cam {
            border-color: #1b1e2c;
        }

        /* Dark-mode safe Segmented Pill Tabs */
        html .nav-pills.profile-tabs {
            --bs-nav-pills-border-radius: 999px;
            display: inline-flex;
            align-items: center;
            flex-wrap: nowrap;
            gap: 4px;
            padding: 4px;
            border-radius: 999px;
            background-color: rgba(15, 23, 42, 0.05);
            border: 1px solid rgba(15, 23, 42, 0.07);
        }

        html[data-bs-theme="dark"] .nav-pills.profile-tabs {
            background-color: rgba(255, 255, 255, 0.05);
            border-color: rgba(255, 255, 255, 0.08);
        }

        html .nav-pills.profile-tabs .nav-item {
            margin-left: 0 !important;
        }

        html .nav-pills.profile-tabs .nav-link,
        html[data-bs-theme="dark"] .nav-pills.profile-tabs .nav-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.38rem;
            white-space: nowrap;
            line-height: 1.25;
            color: var(--bs-secondary-color, #64748b);
            background: transparent;
            border: 1px solid transparent;
            border-radius: 999px !important;
            font-size: 0.82rem;
            font-weight: 600;
            padding: 0.38rem 0.95rem;
            transition: all 0.2s ease;
        }

        html .nav-pills.profile-tabs .nav-link:hover {
            color: var(--bs-primary, #435ebe);
            background-color: rgba(var(--bs-primary-rgb), 0.08);
        }

        html[data-bs-theme="dark"] .nav-pills.profile-tabs .nav-link {
            color: #94a3b8;
        }

        html[data-bs-theme="dark"] .nav-pills.profile-tabs .nav-link:hover {
            color: #e2e8f0;
            background-color: rgba(255, 255, 255, 0.06);
        }

        html .nav-pills.profile-tabs .nav-link.active,
        html[data-bs-theme="dark"] .nav-pills.profile-tabs .nav-link.active {
            color: #ffffff !important;
            background-color: var(--bs-primary, #435ebe) !important;
            border-color: var(--bs-primary, #435ebe) !important;
            box-shadow: 0 2px 8px rgba(var(--bs-primary-rgb), 0.28) !important;
        }

        /* Subpanels & Info Tiles */
        .profile-subpanel {
            background-color: #f8fafc;
            border: 1px solid rgba(15, 23, 42, 0.08);
            border-radius: 14px;
            padding: 1.15rem 1.2rem;
        }

        html[data-bs-theme="dark"] .profile-subpanel {
            background-color: rgba(255, 255, 255, 0.03);
            border-color: rgba(255, 255, 255, 0.08);
        }

        .profile-info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.65rem;
        }

        .profile-info-tile {
            background-color: #ffffff;
            border: 1px solid rgba(15, 23, 42, 0.07);
            border-radius: 11px;
            padding: 0.65rem 0.8rem;
        }

        .profile-info-tile.is-full {
            grid-column: 1 / -1;
        }

        html[data-bs-theme="dark"] .profile-info-tile {
            background-color: rgba(255, 255, 255, 0.03);
            border-color: rgba(255, 255, 255, 0.07);
        }

        .profile-info-label {
            font-size: 0.69rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            margin-bottom: 0.18rem;
        }

        html[data-bs-theme="dark"] .profile-info-label {
            color: #94a3b8;
        }

        .profile-info-value {
            font-size: 0.87rem;
            font-weight: 600;
            color: #0f172a;
            overflow-wrap: anywhere;
        }

        html[data-bs-theme="dark"] .profile-info-value {
            color: #f1f5f9;
        }

        .profile-tip-note {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.65rem 0.8rem;
            border-radius: 10px;
            background-color: rgba(var(--bs-primary-rgb), 0.06);
            border: 1px solid rgba(var(--bs-primary-rgb), 0.16);
            font-size: 0.78rem;
            color: #475569;
        }

        html[data-bs-theme="dark"] .profile-tip-note {
            background-color: rgba(var(--bs-primary-rgb), 0.12);
            border-color: rgba(var(--bs-primary-rgb), 0.25);
            color: #cbd5e1;
        }

        /* Signature Canvas & Success Guardrail */
        .loan-guardrail.is-success {
            background: rgba(16, 185, 129, 0.1);
            border-color: rgba(16, 185, 129, 0.35);
            border-left-color: #10b981;
        }

        html[data-bs-theme="dark"] .loan-guardrail.is-success {
            background: rgba(16, 185, 129, 0.14);
            border-color: rgba(52, 211, 153, 0.32);
            border-left-color: #34d399;
        }

        .profile-sig-canvas {
            background-color: #ffffff;
            background-image: radial-gradient(#cbd5e1 0.8px, transparent 0.8px);
            background-size: 14px 14px;
            border: 1px solid rgba(15, 23, 42, 0.12);
            border-radius: 12px;
            padding: 1rem;
            min-height: 140px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .profile-sig-canvas img {
            max-width: 100%;
            max-height: 115px;
            object-fit: contain;
        }

        .profile-sig-canvas.is-compact {
            min-height: 96px;
            max-width: 220px;
            padding: 0.75rem;
        }

        .profile-sig-canvas.is-compact img {
            max-height: 76px;
        }

        .profile-guide-box {
            border-radius: 14px;
            padding: 1.05rem 1.15rem;
            background-color: rgba(var(--bs-primary-rgb), 0.05);
            border: 1px solid rgba(var(--bs-primary-rgb), 0.18);
        }

        html[data-bs-theme="dark"] .profile-guide-box {
            background-color: rgba(var(--bs-primary-rgb), 0.1);
            border-color: rgba(var(--bs-primary-rgb), 0.26);
        }

        @media (max-width: 575.98px) {
            .profile-avatar-img {
                width: 66px;
                height: 66px;
            }

            .profile-info-grid {
                grid-template-columns: 1fr;
            }

            .profile-subpanel {
                padding: 0.95rem 0.95rem;
            }

            html .nav-pills.profile-tabs,
            html[data-bs-theme="dark"] .nav-pills.profile-tabs {
                width: 100%;
                display: flex;
                flex-wrap: nowrap;
                gap: 3px;
                padding: 3px;
            }

            html .nav-pills.profile-tabs .nav-item {
                flex: 1 1 0;
                min-width: 0;
            }

            html .nav-pills.profile-tabs .nav-link,
            html[data-bs-theme="dark"] .nav-pills.profile-tabs .nav-link {
                width: 100%;
                padding: 0.36rem 0.5rem;
                font-size: 0.74rem;
                min-height: 32px;
                border-radius: 999px !important;
            }
        }
    </style>
@endsection

@section('content')
    @php
        $canUploadTtd = in_array($user->role?->slug, ['mahasiswa', 'plp', 'dosen'], true)
            || ($user->jabatan && in_array($user->jabatan->slug, ['plp', 'kalab'], true));
        $sigStatus = $user->signature_status ?? 'none';
        $sigHeroBadgeClass = match ($sigStatus) {
            'approved' => 'is-success',
            'pending' => 'is-warning',
            'rejected' => 'is-danger',
            default => 'is-secondary',
        };
    @endphp

    <section class="section">
        <div class="card loan-panel">
            <div class="card-header px-3 px-sm-4 py-3">
                {{-- Hero Identity Bar --}}
                <div class="profile-hero-header d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
                    <div class="d-flex align-items-center gap-3 min-w-0">
                        <button type="button" class="profile-avatar-btn flex-shrink-0" id="photoModalBtn"
                            data-bs-toggle="modal" data-bs-target="#editPhotoModal" title="Ubah Foto Profil">
                            <img src="{{ $user->photo_url }}" alt="Foto Profil" class="profile-avatar-img" id="heroProfileAvatar">
                            <span class="profile-avatar-cam" aria-hidden="true"><i class="bi bi-camera-fill"></i></span>
                        </button>
                        <div class="min-w-0">
                            <h5 class="loan-section-title text-wrap mb-1">{{ $user->full_name ?: $user->nama_asli }}</h5>
                            <div class="d-flex flex-wrap align-items-center gap-2 small">
                                <span class="loan-badge is-primary">{{ $user->role?->nama_role ?? 'Pengguna' }}</span>
                                @if ($user->isKalab())
                                    <span class="loan-badge is-warning">Kepala Laboratorium</span>
                                @endif
                                @if ($canUploadTtd)
                                    <span class="loan-badge {{ $sigHeroBadgeClass }}" id="heroSigStatusBadge">
                                        <i class="bi bi-pen-fill"></i>{{ $user->signature_status_label }}
                                    </span>
                                @endif
                            </div>
                            <div class="small text-muted mt-1 text-break">
                                {{ $user->email }}
                                @if (!empty($user->nrp))
                                    &bull; NRP: {{ $user->nrp }}
                                @elseif (!empty($user->nip))
                                    &bull; NIP: {{ $user->nip }}
                                @endif
                            </div>
                        </div>
                    </div>

                    <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold flex-shrink-0"
                        data-bs-toggle="modal" data-bs-target="#editPhotoModal">
                        <i class="bi bi-camera me-1"></i>Ganti Foto
                    </button>
                </div>

                {{-- Modern Segmented Pill Navigation Tabs --}}
                <div class="mt-3">
                    <ul class="nav nav-pills profile-tabs" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile"
                                type="button" role="tab" aria-controls="profile" aria-selected="true">
                                <i class="bi bi-person"></i><span>Profil</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="password-tab" data-bs-toggle="tab" data-bs-target="#password"
                                type="button" role="tab" aria-controls="password" aria-selected="false">
                                <i class="bi bi-shield-lock"></i><span>Password</span>
                            </button>
                        </li>
                        @if ($canUploadTtd)
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="ttd-tab" data-bs-toggle="tab" data-bs-target="#ttd"
                                    type="button" role="tab" aria-controls="ttd" aria-selected="false">
                                    <i class="bi bi-pen"></i><span>TTD Digital</span>
                                </button>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>

            <div class="card-body px-3 px-sm-4 py-3">
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                        @include('pages.profile.partials.profile')
                    </div>
                    <div class="tab-pane fade" id="password" role="tabpanel" aria-labelledby="password-tab">
                        @include('pages.profile.partials.password')
                    </div>
                    @if ($canUploadTtd)
                        <div class="tab-pane fade" id="ttd" role="tabpanel" aria-labelledby="ttd-tab">
                            @include('pages.profile.partials.ttd')
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- Modal Edit Foto Profil --}}
    @include('pages.profile.partials.editPhotoModal')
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

            // Deep-link activation (#ttd, #password, ?tab=ttd, ?tab=password)
            const tabParam = new URLSearchParams(window.location.search).get('tab');
            const hashVal = window.location.hash;
            if (hashVal === '#ttd' || tabParam === 'ttd') {
                const ttdTabEl = document.getElementById('ttd-tab');
                if (ttdTabEl && typeof bootstrap !== 'undefined') {
                    bootstrap.Tab.getOrCreateInstance(ttdTabEl).show();
                }
            } else if (hashVal === '#password' || tabParam === 'password') {
                const pwdTabEl = document.getElementById('password-tab');
                if (pwdTabEl && typeof bootstrap !== 'undefined') {
                    bootstrap.Tab.getOrCreateInstance(pwdTabEl).show();
                }
            }

            // Password visibility toggle
            $('body').on('click', '.btn-toggle-pwd', function () {
                const $input = $($(this).data('target'));
                const $icon = $(this).find('i');
                if ($input.attr('type') === 'password') {
                    $input.attr('type', 'text');
                    $icon.removeClass('bi-eye').addClass('bi-eye-slash');
                } else {
                    $input.attr('type', 'password');
                    $icon.removeClass('bi-eye-slash').addClass('bi-eye');
                }
            });

            // Live password match hint
            $('#new_password, #new_password_confirmation').on('input', function () {
                const p1 = $('#new_password').val();
                const p2 = $('#new_password_confirmation').val();
                const $hint = $('#passwordMatchHint');

                if (!p2) {
                    $hint.addClass('d-none').text('');
                    return;
                }

                $hint.removeClass('d-none');
                if (p1 === p2) {
                    $hint.attr('class', 'small mt-1 text-success fw-semibold')
                        .html('<i class="bi bi-check-circle-fill me-1"></i>Konfirmasi password cocok.');
                } else {
                    $hint.attr('class', 'small mt-1 text-danger fw-semibold')
                        .html('<i class="bi bi-exclamation-circle me-1"></i>Konfirmasi password belum sama.');
                }
            });

            // Preview photo before upload
            $('#photo').on('change', function (event) {
                const file = event.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        $('#photoPreview').attr('src', e.target.result);
                    };
                    reader.readAsDataURL(file);
                }
            });

            // Submit Update Photo
            $('#editPhotoModal form').on('submit', function (e) {
                e.preventDefault();
                const formData = new FormData(this);
                const userId = {{ Auth::id() }};
                const $btn = $('#btnSavePhoto');
                const origHtml = '<i class="bi bi-check2-circle me-1"></i>Simpan Foto';

                $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Mengunggah...');

                $.ajax({
                    url: '{{ route('profile.update_photo', ':id') }}'.replace(':id', userId),
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: { 'X-CSRF-TOKEN': csrfToken },
                    success: function (response) {
                        $btn.prop('disabled', false).html(origHtml);
                        if (response.success) {
                            if (response.photo_url) {
                                $('#heroProfileAvatar, #photoPreview').attr('src', response.photo_url);
                            }
                            bootstrap.Modal.getOrCreateInstance(document.getElementById('editPhotoModal')).hide();
                            showToast(response.message);
                            setTimeout(function () {
                                location.reload();
                            }, 700);
                        } else {
                            Swal.fire('Gagal', response.message || 'Gagal memperbarui foto.', 'error');
                        }
                    },
                    error: function (xhr) {
                        $btn.prop('disabled', false).html(origHtml);
                        let msg = xhr.responseJSON?.message || 'Gagal mengunggah foto profil.';
                        if (xhr.responseJSON?.errors?.photo) {
                            msg = xhr.responseJSON.errors.photo[0];
                        }
                        Swal.fire('Gagal', msg, 'error');
                    }
                });
            });

            // Submit Update No HP
            $('#formUpdateNoHp').on('submit', function (e) {
                e.preventDefault();
                const formData = new FormData(this);
                const $btn = $('#btnSaveNoHp');
                const origHtml = '<i class="bi bi-check2-circle me-1"></i>Simpan Nomor HP';

                $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Menyimpan...');

                $.ajax({
                    url: $(this).attr('action'),
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function (response) {
                        $btn.prop('disabled', false).html(origHtml);
                        if (response.success) {
                            showToast(response.message);
                        }
                    },
                    error: function (xhr) {
                        $btn.prop('disabled', false).html(origHtml);
                        let errorMessage = xhr.responseJSON?.message || 'Terjadi kesalahan saat memperbarui No. Handphone.';
                        if (xhr.responseJSON?.errors?.no_hp) {
                            errorMessage = xhr.responseJSON.errors.no_hp[0];
                        }
                        Swal.fire('Gagal', errorMessage, 'error');
                    }
                });
            });

            // Preview signature file before upload
            $('#signature_path').on('change', function (event) {
                const file = event.target.files[0];
                const $info = $('#signatureFileInfo');
                if (file) {
                    const sizeKb = Math.round(file.size / 1024);
                    $info.removeClass('d-none').text(`File dipilih: ${file.name} (${sizeKb} KB)`);

                    const reader = new FileReader();
                    reader.onload = function (e) {
                        $('#signaturePreview').attr('src', e.target.result);
                    };
                    reader.readAsDataURL(file);
                } else {
                    $info.addClass('d-none').text('');
                }
            });

            // Submit Upload TTD Digital
            $('#uploadTtdForm').on('submit', function (e) {
                e.preventDefault();
                const formData = new FormData(this);
                const $btn = $('#btnUploadTtd');
                const origHtml = '<i class="bi bi-upload me-1"></i>Unggah Tanda Tangan';

                $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Mengirim...');

                $.ajax({
                    url: $(this).attr('action'),
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function (response) {
                        if (response.success) {
                            Swal.fire('Berhasil', response.message, 'success');
                            if (response.signature_url) {
                                $('#signaturePreview').attr('src', response.signature_url);
                            }
                            if (response.signature_status_label) {
                                const safeLabel = $('<div>').text(response.signature_status_label).html();
                                $('#signatureStatusBadge')
                                    .attr('class', 'loan-badge is-warning')
                                    .html('<i class="bi bi-hourglass-split"></i>' + safeLabel);
                                $('#heroSigStatusBadge')
                                    .attr('class', 'loan-badge is-warning')
                                    .html('<i class="bi bi-pen-fill"></i>' + safeLabel);
                                $('#signatureStatusBanner').html(`
                                    <div class="loan-guardrail mb-3">
                                        <div class="d-flex align-items-start gap-2">
                                            <i class="bi bi-hourglass-split text-warning fs-5 flex-shrink-0"></i>
                                            <div>
                                                <div class="loan-guardrail-title">Menunggu Persetujuan Admin</div>
                                                <div class="loan-guardrail-desc">
                                                    Tanda tangan digital Anda sudah terunggah dan sedang menunggu verifikasi Administrator sebelum dapat dipakai untuk transaksi surat laboratorium.
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                `);
                            }
                        } else {
                            Swal.fire('Gagal', response.message || 'Gagal mengunggah tanda tangan.', 'error');
                        }
                    },
                    error: function (xhr) {
                        if (xhr.status === 422 && xhr.responseJSON?.errors) {
                            const errors = xhr.responseJSON.errors;
                            Swal.fire('Gagal', errors.signature_path ? errors.signature_path[0] : 'File tidak valid.', 'error');
                        } else {
                            Swal.fire('Gagal', xhr.responseJSON?.message || 'Terjadi kesalahan saat mengunggah tanda tangan.', 'error');
                        }
                    },
                    complete: function () {
                        $btn.prop('disabled', false).html(origHtml);
                    }
                });
            });

            // Submit Update Password
            $('#formUpdatePassword').on('submit', function (e) {
                e.preventDefault();
                const $form = $(this);
                const $btn = $('#btnSavePassword');
                const origHtml = '<i class="bi bi-check2-circle me-1"></i>Simpan Perubahan Password';

                $form.find('.form-control').removeClass('is-invalid');
                $('#current_password_error, #new_password_error, #new_password_confirmation_error').text('');
                $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Menyimpan...');

                $.ajax({
                    url: '{{ route('profile.update_password') }}',
                    method: 'POST',
                    data: {
                        _token: csrfToken,
                        current_password: $('#current_password').val(),
                        new_password: $('#new_password').val(),
                        new_password_confirmation: $('#new_password_confirmation').val()
                    },
                    success: function (response) {
                        $btn.prop('disabled', false).html(origHtml);
                        Swal.fire('Berhasil', response.message || 'Password berhasil diubah.', 'success');
                        $form[0].reset();
                        $('#passwordMatchHint').addClass('d-none').text('');
                    },
                    error: function (xhr) {
                        $btn.prop('disabled', false).html(origHtml);
                        if (xhr.status === 422 && xhr.responseJSON?.errors) {
                            $.each(xhr.responseJSON.errors, function (key, messages) {
                                $('#' + key).addClass('is-invalid');
                                $('#' + key + '_error').text(messages[0]);
                            });
                            return;
                        }

                        Swal.fire('Gagal', xhr.responseJSON?.message || 'Terjadi kesalahan saat mengubah password.', 'error');
                    }
                });
            });
        });
    </script>
@endsection
