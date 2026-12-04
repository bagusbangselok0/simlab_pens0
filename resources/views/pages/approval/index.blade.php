@extends('layouts.app')

@section('styles')
    @include('pages.partials.mahasiswa-loan-styles')
@endsection

@section('content')
    @php
        $authUser = Auth::user();
        $isAdminUser = (bool) ($isAdmin ?? ($authUser?->role?->slug === 'admin'));
        $hasApprovedTtd = $authUser ? $authUser->hasApprovedSignature() : false;
        $sigStatus = $authUser?->signature_status ?? 'none';
        $hasSigFile = !empty($authUser?->signature_path);
        $canSignApproval = $isAdminUser || $hasApprovedTtd;

        $statsData = array_merge([
            'perlu_tindakan' => 0,
            'menunggu_tahap_lain' => 0,
            'disetujui' => 0,
            'riwayat_lain' => 0,
        ], $stats ?? []);
    @endphp

    {{-- Upfront TTD Guardrail Banner (PLP & Kalab) --}}
    @if (!$canSignApproval)
        <div class="loan-guardrail {{ $sigStatus === 'rejected' ? 'is-danger' : '' }} mb-3 d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-2 gap-md-3">
            <div class="d-flex align-items-start gap-2">
                <i class="bi {{ $sigStatus === 'rejected' ? 'bi-x-circle-fill text-danger' : ($sigStatus === 'pending' && $hasSigFile ? 'bi-hourglass-split text-warning' : 'bi-exclamation-triangle-fill text-warning') }} fs-5 flex-shrink-0 mt-1 mt-md-0"></i>
                <div>
                    <div class="loan-guardrail-title">
                        @if ($sigStatus === 'pending' && $hasSigFile)
                            Tanda Tangan Digital Sedang Menunggu Verifikasi Admin
                        @elseif ($sigStatus === 'rejected')
                            Tanda Tangan Digital Ditolak Admin
                        @else
                            Tanda Tangan Digital Belum Diunggah
                        @endif
                    </div>
                    <div class="loan-guardrail-desc">
                        @if ($sigStatus === 'pending' && $hasSigFile)
                            Anda sudah mengunggah TTD digital, namun persetujuan peminjaman ruang lab baru dapat dilakukan setelah Admin menyetujui tanda tangan Anda.
                        @elseif ($sigStatus === 'rejected')
                            {{ $authUser?->signature_rejection_note ? 'Alasan: ' . $authUser->signature_rejection_note . ' — ' : '' }}Harap unggah ulang TTD digital Anda di halaman Profil untuk menyetujui pengajuan lab.
                        @else
                            Unggah TTD digital terlebih dahulu di halaman Profil dan tunggu verifikasi Admin agar Anda dapat menyetujui pengajuan peminjaman ruang lab.
                        @endif
                    </div>
                </div>
            </div>
            <a href="{{ route('profile.index') }}#ttd" class="btn {{ $sigStatus === 'rejected' ? 'btn-danger' : 'btn-warning' }} btn-sm fw-semibold rounded-pill px-3 text-nowrap">
                <i class="bi bi-pen-fill me-1"></i>{{ $sigStatus === 'pending' && $hasSigFile ? 'Cek Status TTD' : 'Buka Profil & TTD' }}
            </a>
        </div>
    @endif

    {{-- 4 Summary KPI Cards --}}
    <div class="row row-cols-2 row-cols-lg-4 g-2 g-sm-3 mb-3">
        <div class="col">
            <div class="loan-stat-card d-flex align-items-center justify-content-between gap-2">
                <div class="loan-stat-body min-w-0">
                    <div class="loan-stat-value">{{ $statsData['perlu_tindakan'] }}</div>
                    <div class="loan-stat-label text-truncate">Perlu Tindakan Anda</div>
                </div>
                <div class="loan-stat-icon icon-bg-amber">
                    <i class="bi bi-hourglass-split"></i>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="loan-stat-card d-flex align-items-center justify-content-between gap-2">
                <div class="loan-stat-body min-w-0">
                    <div class="loan-stat-value">{{ $statsData['menunggu_tahap_lain'] }}</div>
                    <div class="loan-stat-label text-truncate">Menunggu Tahap Lain</div>
                </div>
                <div class="loan-stat-icon icon-bg-indigo">
                    <i class="bi bi-arrow-repeat"></i>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="loan-stat-card d-flex align-items-center justify-content-between gap-2">
                <div class="loan-stat-body min-w-0">
                    <div class="loan-stat-value">{{ $statsData['disetujui'] }}</div>
                    <div class="loan-stat-label text-truncate">Disetujui</div>
                </div>
                <div class="loan-stat-icon icon-bg-green">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="loan-stat-card d-flex align-items-center justify-content-between gap-2">
                <div class="loan-stat-body min-w-0">
                    <div class="loan-stat-value">{{ $statsData['riwayat_lain'] }}</div>
                    <div class="loan-stat-label text-truncate">Ditolak / Kadaluarsa</div>
                </div>
                <div class="loan-stat-icon icon-bg-red">
                    <i class="bi bi-x-circle-fill"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Approval Table Panel --}}
    <section class="section">
        <div class="card loan-panel">
            <div class="card-header px-3 px-sm-4 py-3">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
                    <div class="d-flex align-items-center gap-2 gap-sm-3">
                        <div class="loan-icon-box icon-bg-amber">
                            <i class="bi bi-check-circle-fill"></i>
                        </div>
                        <div>
                            <h5 class="loan-section-title">Antrean Persetujuan Ruang Lab</h5>
                            <p class="loan-section-sub">Tinjau pengajuan peminjaman ruang laboratorium; pengajuan yang menunggu tindakan Anda diprioritaskan paling atas.</p>
                        </div>
                    </div>
                    <div class="loan-header-actions d-flex flex-wrap align-items-center gap-2 flex-shrink-0">
                        <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold" id="btnRefreshApproval">
                            <i class="bi bi-arrow-clockwise me-1"></i>Segarkan
                        </button>
                        <a href="{{ route('jadwal-lab.index') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold">
                            <i class="bi bi-calendar-week me-1"></i>Jadwal Lab
                        </a>
                    </div>
                </div>

                {{-- Scrollable Status Filter Pills --}}
                <div class="scroll-cue-wrapper mt-3">
                    <div class="scroll-cue-list loan-filter-pills" id="approvalStatusPills">
                        <button type="button" class="loan-filter-pill active" data-status="all">Semua</button>
                        <button type="button" class="loan-filter-pill" data-status="needs_action">
                            Perlu Tindakan Saya ({{ $statsData['perlu_tindakan'] }})
                        </button>
                        <button type="button" class="loan-filter-pill" data-status="pending">Semua Pending</button>
                        <button type="button" class="loan-filter-pill" data-status="approved">
                            Disetujui ({{ $statsData['disetujui'] }})
                        </button>
                        <button type="button" class="loan-filter-pill" data-status="rejected">Ditolak</button>
                        <button type="button" class="loan-filter-pill" data-status="kadaluarsa">Kadaluarsa</button>
                    </div>
                    <span class="scroll-cue-chevron" aria-hidden="true"><i class="bi bi-chevron-right"></i></span>
                </div>
            </div>

            <div class="card-body px-3 px-sm-4 py-3">
                <div class="table-responsive">
                    <table class="table table-hover loan-table loan-mobile-cards w-100" id="approvalTable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Peminjam</th>
                                <th>Laboratorium</th>
                                <th>Tujuan</th>
                                <th>Waktu Mulai</th>
                                <th>Waktu Selesai</th>
                                <th class="text-center">Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    {{-- Modal Detail Peminjaman Lab --}}
    <div class="modal fade loan-modal" id="detailApprovalModal" tabindex="-1" aria-labelledby="detailApprovalModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="d-flex align-items-center gap-2">
                        <span class="loan-heading-icon icon-bg-indigo">
                            <i class="bi bi-info-circle-fill"></i>
                        </span>
                        <div>
                            <h5 class="modal-title fw-bold mb-0" id="detailApprovalModalLabel" style="font-size: 1rem;">Detail Pengajuan Peminjaman Lab</h5>
                            <small class="text-muted d-none d-sm-block">Rincian peminjam, jadwal pemakaian, dan riwayat verifikasi TTD.</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body px-3 px-sm-4 py-3">
                    <div class="loan-detail-grid mb-3">
                        <div class="loan-detail-cell">
                            <div class="loan-detail-key">Nama Peminjam</div>
                            <div class="loan-detail-val" id="dAppPeminjam">-</div>
                            <small class="text-muted" id="dAppNrpProdi">-</small>
                        </div>
                        <div class="loan-detail-cell">
                            <div class="loan-detail-key">Status Pengajuan</div>
                            <div class="loan-detail-val mt-1" id="dAppStatus">-</div>
                        </div>
                        <div class="loan-detail-cell">
                            <div class="loan-detail-key">Laboratorium</div>
                            <div class="loan-detail-val" id="dAppLab">-</div>
                            <small class="text-muted" id="dAppLokasi">-</small>
                        </div>
                        <div class="loan-detail-cell">
                            <div class="loan-detail-key">Diajukan Pada</div>
                            <div class="loan-detail-val" id="dAppCreatedAt">-</div>
                        </div>
                        <div class="loan-detail-cell">
                            <div class="loan-detail-key">Waktu Mulai</div>
                            <div class="loan-detail-val" id="dAppMulai">-</div>
                        </div>
                        <div class="loan-detail-cell">
                            <div class="loan-detail-key">Waktu Selesai</div>
                            <div class="loan-detail-val" id="dAppSelesai">-</div>
                        </div>
                        <div class="loan-detail-cell is-full">
                            <div class="loan-detail-key">Tujuan / Keperluan</div>
                            <div class="loan-detail-val" id="dAppTujuan">-</div>
                        </div>
                    </div>

                    <div class="row g-2 g-sm-3 mb-2">
                        <div class="col-md-6">
                            <div class="loan-approval-step">
                                <div class="loan-detail-key"><i class="bi bi-person-badge me-1"></i>Tahap 1 · PLP Penanggung Jawab</div>
                                <div class="loan-detail-val" id="dAppPlp">-</div>
                                <small class="text-muted d-block mt-1">Waktu TTD: <span id="dAppTglPlp">-</span></small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="loan-approval-step">
                                <div class="loan-detail-key"><i class="bi bi-shield-check me-1"></i>Tahap 2 · Kepala Laboratorium</div>
                                <div class="loan-detail-val" id="dAppKalab">-</div>
                                <small class="text-muted d-block mt-1">Waktu TTD: <span id="dAppTglKalab">-</span></small>
                            </div>
                        </div>
                    </div>

                    <div id="dAppRejectBox" class="alert alert-danger d-none mt-3 mb-0 rounded-3 py-2 px-3 small">
                        <div class="fw-bold mb-1"><i class="bi bi-x-circle-fill me-1"></i>Catatan Penolakan <span id="dAppPenolak"></span></div>
                        <div id="dAppCatatanTolak">-</div>
                    </div>
                </div>

                <div class="modal-footer justify-content-between">
                    <div>
                        <a href="#" id="btnAppDetailCetak" target="_blank" class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold" style="display: none;">
                            <i class="bi bi-printer me-1"></i>Cetak Surat PDF
                        </a>
                    </div>
                    <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal 1-Langkah Tolak Pengajuan --}}
    <div class="modal fade loan-modal" id="rejectApprovalModal" tabindex="-1" aria-labelledby="rejectApprovalModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <form id="rejectApprovalForm" method="POST" action="javascript:void(0);" class="modal-content">
                <div class="modal-header">
                    <div class="d-flex align-items-center gap-2">
                        <span class="loan-heading-icon icon-bg-red">
                            <i class="bi bi-x-circle-fill"></i>
                        </span>
                        <div>
                            <h5 class="modal-title fw-bold mb-0" id="rejectApprovalModalLabel" style="font-size: 1rem;">Tolak Pengajuan Ruang Lab</h5>
                            <small class="text-muted d-none d-sm-block">Tuliskan alasan penolakan agar mahasiswa dapat memperbaikinya.</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body px-3 px-sm-4 py-3">
                    <div class="loan-lab-context mb-3" id="rejectSummaryBox">
                        <div class="fw-bold" id="rejectPeminjamName">-</div>
                        <small class="text-muted" id="rejectLabInfo">-</small>
                    </div>

                    <div class="mb-2">
                        <label for="rejectNoteInput" class="form-label fw-semibold small">Catatan Penolakan <span class="text-danger">*</span></label>
                        <textarea name="catatan_tolak" id="rejectNoteInput" class="form-control" rows="3" maxlength="1000"
                            placeholder="Contoh: Ruangan sedang dipakai praktikum terjadwal pada jam tersebut..." required></textarea>
                        <div class="invalid-feedback" id="rejectNoteError">Catatan penolakan wajib diisi.</div>
                    </div>
                </div>

                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger btn-sm rounded-pill px-4 fw-semibold" id="btnSubmitRejectApproval">
                        <span class="spinner-border spinner-border-sm d-none me-1" role="status"></span>
                        <i class="bi bi-x-circle me-1"></i>Kirim Penolakan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            const canSignApproval = {{ $canSignApproval ? 'true' : 'false' }};
            const sigStatusApproval = @json($sigStatus);
            const hasSigFileApproval = {{ $hasSigFile ? 'true' : 'false' }};
            const profileTtdUrlApproval = @json(route('profile.index') . '#ttd');

            let activeStatus = 'all';
            let rejectTargetId = null;

            const approvalTable = $('#approvalTable').DataTable({
                processing: true,
                serverSide: true,
                pagingType: 'simple',
                ajax: {
                    url: '{{ route('approval.index') }}',
                    data: function(d) {
                        d.status = activeStatus;
                    }
                },
                createdRow: function(row) {
                    const labels = ['No', 'Peminjam', 'Laboratorium', 'Tujuan', 'Waktu Mulai', 'Waktu Selesai', 'Status', 'Aksi'];
                    $('td', row).each(function(idx) {
                        if (labels[idx]) {
                            $(this).attr('data-label', labels[idx]);
                        }
                    });
                },
                columns: [
                    {
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false,
                        className: 'd-none d-md-table-cell'
                    },
                    {
                        data: 'peminjam',
                        name: 'peminjam',
                        className: 'fw-semibold'
                    },
                    {
                        data: 'lab',
                        name: 'lab',
                        className: 'text-nowrap'
                    },
                    {
                        data: 'tujuan',
                        name: 'tujuan',
                        className: 'loan-col-list'
                    },
                    {
                        data: 'waktu_mulai',
                        name: 'waktu_mulai',
                        className: 'text-nowrap'
                    },
                    {
                        data: 'waktu_selesai',
                        name: 'waktu_selesai',
                        className: 'text-nowrap'
                    },
                    {
                        data: 'status',
                        name: 'status',
                        orderable: false,
                        className: 'text-center text-nowrap'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false,
                        className: 'text-nowrap loan-col-action'
                    }
                ]
            });

            $('#btnRefreshApproval').on('click', function() {
                approvalTable.ajax.reload(null, false);
            });

            // Status Filter Pills
            $('#approvalStatusPills').on('click', '.loan-filter-pill', function() {
                $('#approvalStatusPills .loan-filter-pill').removeClass('active');
                $(this).addClass('active');
                activeStatus = $(this).data('status') || 'all';
                approvalTable.ajax.reload();
            });

            // Detail Modal dari baris DataTable
            $('#approvalTable').on('click', '.btn-detail-approval', function() {
                const rowData = approvalTable.row($(this).closest('tr')).data();
                if (!rowData) return;

                $('#dAppPeminjam').text(rowData.peminjam || '-');
                $('#dAppNrpProdi').text(`${rowData.nrp || '-'} · ${rowData.prodi || '-'}`);
                $('#dAppStatus').html(rowData.status || '-');
                $('#dAppLab').text(rowData.lab || '-');
                $('#dAppLokasi').text(rowData.lokasi_lab && rowData.lokasi_lab !== '-' ? `Lokasi: ${rowData.lokasi_lab}` : '');
                $('#dAppCreatedAt').text(rowData.created_at_fmt || '-');
                $('#dAppMulai').text(rowData.waktu_mulai || '-');
                $('#dAppSelesai').text(rowData.waktu_selesai || '-');
                $('#dAppTujuan').text(rowData.tujuan || '-');
                $('#dAppPlp').text(rowData.plp_nama || '-');
                $('#dAppTglPlp').text(rowData.tgl_ttd_plp || '-');
                $('#dAppKalab').text(rowData.kalab_nama || '-');
                $('#dAppTglKalab').text(rowData.tgl_ttd_kalab || '-');

                if (rowData.raw_status === 'ditolak') {
                    $('#dAppPenolak').text(rowData.penolak ? `(${rowData.penolak})` : '');
                    $('#dAppCatatanTolak').text(rowData.catatan_tolak || 'Tidak ada catatan.');
                    $('#dAppRejectBox').removeClass('d-none');
                } else {
                    $('#dAppRejectBox').addClass('d-none');
                }

                if (rowData.cetak_url) {
                    $('#btnAppDetailCetak').attr('href', rowData.cetak_url).show();
                } else {
                    $('#btnAppDetailCetak').hide();
                }

                bootstrap.Modal.getOrCreateInstance(document.getElementById('detailApprovalModal')).show();
            });

            // Approve pengajuan
            $('#approvalTable').on('click', '.approve-btn', function() {
                if (!canSignApproval) {
                    const isPending = sigStatusApproval === 'pending' && hasSigFileApproval;
                    Swal.fire({
                        icon: sigStatusApproval === 'rejected' ? 'error' : 'warning',
                        title: isPending ? 'TTD Menunggu Verifikasi Admin' : 'TTD Digital Diperlukan',
                        text: isPending
                            ? 'Tanda tangan digital Anda masih menunggu persetujuan Admin sebelum dapat menyetujui peminjaman lab.'
                            : 'Anda wajib memiliki tanda tangan digital terverifikasi Admin di halaman Profil sebelum menyetujui peminjaman.',
                        showCancelButton: true,
                        confirmButtonText: 'Buka Profil & TTD',
                        cancelButtonText: 'Tutup'
                    }).then((res) => {
                        if (res.isConfirmed) {
                            window.location.href = profileTtdUrlApproval;
                        }
                    });
                    return;
                }

                const peminjamanId = $(this).data('id');
                const rowData = approvalTable.row($(this).closest('tr')).data();
                const peminjamName = rowData?.peminjam || 'mahasiswa';
                const labName = rowData?.lab || 'laboratorium';

                Swal.fire({
                    title: 'Setujui Peminjaman Lab?',
                    text: `Setujui dan bubuhkan TTD digital untuk pengajuan ${peminjamName} di ${labName}?`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#10b981',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Setujui & TTD',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '/approval/' + encodeURIComponent(peminjamanId) + '/approve',
                            type: 'PATCH',
                            data: {
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(response) {
                                approvalTable.ajax.reload(null, false);
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil Disetujui',
                                    text: response.message || 'Peminjaman berhasil disetujui.',
                                    timer: 1800,
                                    showConfirmButton: false
                                });
                            },
                            error: function(xhr) {
                                Swal.fire({
                                    icon: xhr.status === 422 ? 'warning' : 'error',
                                    title: 'Persetujuan Gagal',
                                    text: xhr.responseJSON?.message || 'Terjadi kesalahan. Silakan coba lagi.'
                                });
                            }
                        });
                    }
                });
            });

            // 1-Langkah Modal Penolakan
            $('#approvalTable').on('click', '.reject-btn', function() {
                rejectTargetId = $(this).data('id');
                const rowData = approvalTable.row($(this).closest('tr')).data();

                $('#rejectPeminjamName').text(rowData?.peminjam || '-');
                $('#rejectLabInfo').text(`${rowData?.lab || '-'} · ${rowData?.waktu_mulai || '-'}`);
                $('#rejectNoteInput').val('').removeClass('is-invalid');
                bootstrap.Modal.getOrCreateInstance(document.getElementById('rejectApprovalModal')).show();
            });

            $('#rejectApprovalForm').on('submit', function(e) {
                e.preventDefault();
                if (!rejectTargetId) return;

                const note = ($('#rejectNoteInput').val() || '').trim();
                if (!note) {
                    $('#rejectNoteInput').addClass('is-invalid');
                    return;
                }
                $('#rejectNoteInput').removeClass('is-invalid');

                const $btn = $('#btnSubmitRejectApproval');
                $btn.prop('disabled', true);
                $btn.find('.spinner-border').removeClass('d-none');

                $.ajax({
                    url: '/approval/' + encodeURIComponent(rejectTargetId) + '/rejection-note',
                    type: 'PATCH',
                    data: {
                        _token: '{{ csrf_token() }}',
                        catatan_tolak: note
                    },
                    success: function(response) {
                        $btn.prop('disabled', false);
                        $btn.find('.spinner-border').addClass('d-none');
                        bootstrap.Modal.getOrCreateInstance(document.getElementById('rejectApprovalModal')).hide();
                        approvalTable.ajax.reload(null, false);

                        Swal.fire({
                            icon: 'success',
                            title: 'Pengajuan Ditolak',
                            text: response.message || 'Peminjaman ditolak dengan catatan.',
                            timer: 1800,
                            showConfirmButton: false
                        });
                    },
                    error: function(xhr) {
                        $btn.prop('disabled', false);
                        $btn.find('.spinner-border').addClass('d-none');
                        Swal.fire({
                            icon: xhr.status === 422 ? 'warning' : 'error',
                            title: 'Gagal Menolak',
                            text: xhr.responseJSON?.message || 'Gagal menyimpan catatan penolakan.'
                        });
                    }
                });
            });
        });
    </script>
@endsection
