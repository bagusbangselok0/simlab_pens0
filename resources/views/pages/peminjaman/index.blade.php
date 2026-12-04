@extends('layouts.app')

@section('styles')
    @include('pages.partials.mahasiswa-loan-styles')
@endsection

@section('content')
    @php
        $authUser = Auth::user();
        $hasApprovedTtd = $authUser ? $authUser->hasApprovedSignature() : false;
        $sigStatus = $authUser?->signature_status ?? 'none';
        $hasSigFile = !empty($authUser?->signature_path);
        $todayCountVal = (int) ($todayCount ?? 0);
        $isDailyQuotaFull = $todayCountVal >= 3;
        $statsData = array_merge([
            'total' => 0,
            'pending' => 0,
            'approved' => 0,
            'rejected_or_other' => 0,
        ], $stats ?? []);
    @endphp

    {{-- Upfront Guardrail Banner --}}
    @if (!$hasApprovedTtd)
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
                            Anda sudah mengunggah TTD digital, namun pengajuan peminjaman ruang lab baru dapat dilakukan setelah Admin menyetujui tanda tangan Anda.
                        @elseif ($sigStatus === 'rejected')
                            {{ $authUser?->signature_rejection_note ? 'Alasan: ' . $authUser->signature_rejection_note . ' — ' : '' }}Harap unggah ulang TTD digital Anda di halaman Profil sebelum mengajukan peminjaman lab.
                        @else
                            Unggah TTD digital terlebih dahulu di halaman Profil dan tunggu verifikasi Admin sebelum membuat pengajuan peminjaman ruang lab.
                        @endif
                    </div>
                </div>
            </div>
            <a href="{{ route('profile.index') }}#ttd" class="btn {{ $sigStatus === 'rejected' ? 'btn-danger' : 'btn-warning' }} btn-sm fw-semibold rounded-pill px-3 text-nowrap">
                <i class="bi bi-pen-fill me-1"></i>{{ $sigStatus === 'pending' && $hasSigFile ? 'Cek Status TTD' : 'Buka Profil & TTD' }}
            </a>
        </div>
    @elseif ($isDailyQuotaFull)
        <div class="loan-guardrail mb-3 d-flex align-items-start gap-2">
            <i class="bi bi-info-circle-fill text-warning fs-5 flex-shrink-0 mt-1 mt-md-0"></i>
            <div>
                <div class="loan-guardrail-title">Kuota Pengajuan Harian Tercapai (3/3)</div>
                <div class="loan-guardrail-desc">Anda sudah mengirimkan 3 pengajuan peminjaman ruang lab hari ini. Kuota akan otomatis diperbarui besok.</div>
            </div>
        </div>
    @endif

    {{-- 4 Summary KPI Cards --}}
    <div class="row row-cols-2 row-cols-lg-4 g-2 g-sm-3 mb-3">
        <div class="col">
            <div class="loan-stat-card d-flex align-items-center justify-content-between gap-2">
                <div class="loan-stat-body min-w-0">
                    <div class="loan-stat-value">{{ $statsData['total'] }}</div>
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
                    <div class="loan-stat-value">{{ $statsData['pending'] }}</div>
                    <div class="loan-stat-label text-truncate">Menunggu Approval</div>
                </div>
                <div class="loan-stat-icon icon-bg-amber">
                    <i class="bi bi-hourglass-split"></i>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="loan-stat-card d-flex align-items-center justify-content-between gap-2">
                <div class="loan-stat-body min-w-0">
                    <div class="loan-stat-value">{{ $statsData['approved'] }}</div>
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
                    <div class="loan-stat-value {{ $isDailyQuotaFull ? 'text-warning' : '' }}">{{ $todayCountVal }}/3</div>
                    <div class="loan-stat-label text-truncate">Kuota Hari Ini</div>
                </div>
                <div class="loan-stat-icon {{ $isDailyQuotaFull ? 'icon-bg-red' : 'icon-bg-teal' }}">
                    <i class="bi bi-calendar2-check-fill"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Table Panel --}}
    <section class="section">
        <div class="card loan-panel">
            <div class="card-header px-3 px-sm-4 py-3">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
                    <div class="d-flex align-items-center gap-2 gap-sm-3">
                        <div class="loan-icon-box icon-bg-indigo">
                            <i class="bi bi-door-open-fill"></i>
                        </div>
                        <div>
                            <h5 class="loan-section-title">Riwayat &amp; Pengajuan Ruang Lab</h5>
                            <p class="loan-section-sub">Kelola pengajuan pemakaian ruang laboratorium untuk praktikum atau tugas akhir.</p>
                        </div>
                    </div>
                    <div class="loan-header-actions d-flex flex-wrap align-items-center gap-2 flex-shrink-0">
                        <a href="{{ route('jadwal-lab.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold">
                            <i class="bi bi-calendar-week me-1"></i>Cek Jadwal Lab
                        </a>
                        <button type="button"
                            class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold {{ (!$hasApprovedTtd || $isDailyQuotaFull) ? 'opacity-75' : '' }}"
                            id="showAddPeminjamaLabModal">
                            <i class="bi bi-plus-lg me-1"></i>Ajukan Pinjaman Lab
                        </button>
                    </div>
                </div>

                {{-- Status Filter Pills --}}
                <div class="scroll-cue-wrapper mt-3">
                    <div class="scroll-cue-list loan-filter-pills" id="labFilterPills">
                        <button type="button" class="loan-filter-pill active" data-status-group="">
                            Semua ({{ $statsData['total'] }})
                        </button>
                        <button type="button" class="loan-filter-pill" data-status-group="pending">
                            Menunggu Approval ({{ $statsData['pending'] }})
                        </button>
                        <button type="button" class="loan-filter-pill" data-status-group="approved">
                            Disetujui ({{ $statsData['approved'] }})
                        </button>
                        <button type="button" class="loan-filter-pill" data-status-group="history">
                            Riwayat / Ditolak ({{ $statsData['rejected_or_other'] }})
                        </button>
                    </div>
                    <span class="scroll-cue-chevron" aria-hidden="true"><i class="bi bi-chevron-right"></i></span>
                </div>
            </div>

            <div class="card-body px-3 px-sm-4 py-3">
                <div class="table-responsive">
                    <table id="peminjamanTable" class="table table-hover loan-table loan-mobile-cards w-100">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Laboratorium</th>
                                <th>Keperluan</th>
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
    <div class="modal fade loan-modal" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="d-flex align-items-center gap-2">
                        <span class="loan-heading-icon icon-bg-indigo">
                            <i class="bi bi-info-circle-fill"></i>
                        </span>
                        <div>
                            <h5 class="modal-title fw-bold mb-0" id="detailModalLabel" style="font-size: 1rem;">Detail Peminjaman Ruang Lab</h5>
                            <small class="text-muted d-none d-sm-block">Informasi pengajuan, jadwal pemakaian, dan status persetujuan.</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body px-3 px-sm-4 py-3">
                    <div class="loan-detail-grid mb-3">
                        <div class="loan-detail-cell">
                            <div class="loan-detail-key">Laboratorium</div>
                            <div class="loan-detail-val" id="detailNamaLab">-</div>
                            <small class="text-muted" id="detailLokasiLab"></small>
                        </div>
                        <div class="loan-detail-cell">
                            <div class="loan-detail-key">Status Pengajuan</div>
                            <div class="loan-detail-val mt-1" id="detailStatus">-</div>
                        </div>
                        <div class="loan-detail-cell">
                            <div class="loan-detail-key">Waktu Mulai</div>
                            <div class="loan-detail-val" id="detailWaktuMulai">-</div>
                        </div>
                        <div class="loan-detail-cell">
                            <div class="loan-detail-key">Waktu Selesai</div>
                            <div class="loan-detail-val" id="detailWaktuSelesai">-</div>
                        </div>
                        <div class="loan-detail-cell is-full">
                            <div class="loan-detail-key">Tujuan / Keperluan</div>
                            <div class="loan-detail-val" id="detailTujuan">-</div>
                        </div>
                        <div class="loan-detail-cell is-full">
                            <div class="loan-detail-key">Diajukan Pada</div>
                            <div class="loan-detail-val" id="detailCreatedAt">-</div>
                        </div>
                    </div>

                    {{-- Alur Persetujuan --}}
                    <div class="row g-2 g-sm-3 mb-2">
                        <div class="col-md-6">
                            <div class="loan-approval-step">
                                <div class="loan-detail-key"><i class="bi bi-person-badge me-1"></i>Tahap 1 · PLP Penanggung Jawab</div>
                                <div class="loan-detail-val" id="detailPLP">-</div>
                                <small class="text-muted d-block mt-1">Waktu TTD: <span id="detailWaktuDisetujuiPLP">-</span></small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="loan-approval-step">
                                <div class="loan-detail-key"><i class="bi bi-shield-check me-1"></i>Tahap 2 · Kepala Laboratorium</div>
                                <div class="loan-detail-val" id="detailKalab">-</div>
                                <small class="text-muted d-block mt-1">Waktu TTD: <span id="detailWaktuDisetujuiKalab">-</span></small>
                            </div>
                        </div>
                    </div>

                    {{-- Alert Penolakan (Hanya tampil jika ditolak) --}}
                    <div id="rowCatatanTolakLab" class="alert alert-danger d-none mt-3 mb-0 rounded-3 py-2 px-3 small">
                        <div class="fw-bold mb-1"><i class="bi bi-x-circle-fill me-1"></i>Alasan Penolakan <span id="detailPenolak"></span></div>
                        <div id="detailCatatanTolak">-</div>
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <div>
                        <a href="#" id="btnCetakDetail" target="_blank" class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold" style="display: none;">
                            <i class="bi bi-printer me-1"></i>Cetak Surat PDF
                        </a>
                    </div>
                    <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Ajukan Peminjaman Lab --}}
    <div class="modal fade loan-modal" id="addPeminjamanModal" tabindex="-1" aria-labelledby="modalTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <form id="addPeminjamanForm" method="POST" action="javascript:void(0);" class="modal-content">
                <div class="modal-header">
                    <div class="d-flex align-items-center gap-2">
                        <span class="loan-heading-icon icon-bg-indigo">
                            <i class="bi bi-door-open-fill"></i>
                        </span>
                        <div>
                            <h5 class="modal-title fw-bold mb-0" id="modalTitle" style="font-size: 1rem;">Ajukan Peminjaman Ruang Lab</h5>
                            <small class="text-muted d-none d-sm-block">Isi rencana penggunaan lab sesuai jam operasional kampus.</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body px-3 px-sm-4 py-3">
                        <div class="mb-3">
                            <label for="lab_id" class="form-label fw-semibold small">Pilih Laboratorium <span class="text-danger">*</span></label>
                            <select name="lab_id" class="form-select" id="lab_id" required>
                                <option value="">-- Pilih Laboratorium --</option>
                                @foreach ($labs as $lab)
                                    @php
                                        $plpName = $lab->labManager?->plp?->full_name ?: $lab->labManager?->plp?->nama_asli ?: 'Belum ditetapkan';
                                        $kalabName = $lab->labManager?->kalab?->full_name ?: $lab->labManager?->kalab?->nama_asli ?: 'Belum ditetapkan';
                                    @endphp
                                    <option value="{{ $lab->id }}"
                                        data-lokasi="{{ $lab->lokasi ?? '-' }}"
                                        data-plp="{{ $plpName }}"
                                        data-kalab="{{ $kalabName }}"
                                        data-has-manager="{{ $lab->labManager ? '1' : '0' }}">
                                        {{ $lab->nama_lab }} ({{ $lab->kode_lab }})
                                    </option>
                                @endforeach
                            </select>
                            <span class="text-danger small d-block mt-1" id="labError"></span>

                            {{-- Konteks Info Lab Terpilih --}}
                            <div id="labContextBox" class="loan-lab-context mt-2 d-none">
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                                    <div>
                                        <span class="fw-semibold"><i class="bi bi-geo-alt me-1 text-primary"></i>Lokasi:</span>
                                        <span id="ctxLabLokasi">-</span>
                                    </div>
                                    <a href="{{ route('jadwal-lab.index') }}" target="_blank" class="small fw-semibold text-decoration-none">
                                        <i class="bi bi-calendar-week me-1"></i>Lihat Jadwal Ruangan
                                    </a>
                                </div>
                                <div class="d-flex flex-wrap gap-3 mt-1 text-muted small">
                                    <span><strong>PLP:</strong> <span id="ctxLabPlp">-</span></span>
                                    <span><strong>Kalab:</strong> <span id="ctxLabKalab">-</span></span>
                                </div>
                                <div id="ctxLabNoManagerWarn" class="text-danger small fw-semibold mt-1 d-none">
                                    <i class="bi bi-exclamation-circle me-1"></i>Lab ini belum memiliki penanggung jawab aktif. Hubungi Admin sebelum mengajukan.
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="tujuan" class="form-label fw-semibold small">Tujuan / Keperluan Peminjaman <span class="text-danger">*</span></label>
                            <textarea name="tujuan" class="form-control" rows="2" maxlength="255"
                                placeholder="Contoh: Pengerjaan Proyek Akhir / Praktikum Mandiri" id="tujuan" required></textarea>
                            <span class="text-danger small d-block mt-1" id="tujuanError"></span>
                        </div>

                        <div class="row g-2 g-sm-3 mb-2">
                            <div class="col-md-6">
                                <label for="waktu_mulai" class="form-label fw-semibold small">Waktu Mulai <span class="text-danger">*</span></label>
                                <input type="datetime-local" name="waktu_mulai" class="form-control" id="waktu_mulai" required>
                                <span class="text-danger small d-block mt-1" id="waktuMulaiError"></span>
                            </div>
                            <div class="col-md-6">
                                <label for="waktu_selesai" class="form-label fw-semibold small">Waktu Selesai <span class="text-danger">*</span></label>
                                <input type="datetime-local" name="waktu_selesai" class="form-control" id="waktu_selesai" required>
                                <span class="text-danger small d-block mt-1" id="waktuSelesaiError"></span>
                            </div>
                        </div>

                        {{-- Live Duration Feedback --}}
                        <div class="mb-3">
                            <span id="labDurationBadge" class="loan-duration-pill">
                                <i class="bi bi-clock"></i> Pilih waktu mulai dan selesai untuk melihat durasi
                            </span>
                        </div>

                        {{-- Key Rule Chips + Collapsible Details --}}
                        <div class="loan-rules-box">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <i class="bi bi-shield-check text-primary"></i>
                                <span class="fw-bold small">Ringkasan Ketentuan Peminjaman Lab</span>
                            </div>
                            <div class="loan-rule-chips mb-2">
                                <span class="loan-rule-chip"><i class="bi bi-clock text-primary"></i>08.00 – 21.00 WIB</span>
                                <span class="loan-rule-chip"><i class="bi bi-calendar-range text-primary"></i>Maks. 7 Hari (PA) / 3 Hari (Tugas)</span>
                                <span class="loan-rule-chip"><i class="bi bi-hourglass-split text-warning"></i>Auto-Batal 1x24 Jam</span>
                                <span class="loan-rule-chip"><i class="bi bi-layers text-success"></i>Maks. 3 Pengajuan/Hari</span>
                            </div>
                            <details class="loan-rules-details">
                                <summary>
                                    <span>Lihat rincian ketentuan lengkap</span>
                                    <i class="bi bi-chevron-down loan-rules-chevron"></i>
                                </summary>
                                <ul class="small text-muted mb-0 mt-2 ps-3">
                                    <li>Setelah submit, silakan menghubungi PLP &amp; Kalab terkait agar pengajuan segera diproses.</li>
                                    <li>Waktu mulai harus setelah waktu saat ini dan idealnya diajukan minimal H-1 (kecuali mendesak pada hari H).</li>
                                    <li>Pengajuan yang belum disetujui dalam 1x24 jam akan dibatalkan otomatis oleh sistem.</li>
                                    <li>Durasi maksimal 7 hari untuk Proyek Akhir (PA) dan maksimal 3 hari untuk tugas kuliah.</li>
                                </ul>
                            </details>
                        </div>
                    </div>

                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary btn-sm rounded-pill px-4 fw-semibold" id="btnSubmitLab">
                            <i class="bi bi-send me-1"></i>Kirim Pengajuan
                        </button>
                    </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            const hasApprovedTtd = {{ $hasApprovedTtd ? 'true' : 'false' }};
            const sigStatus = @json($sigStatus);
            const hasSigFile = {{ $hasSigFile ? 'true' : 'false' }};
            const isDailyQuotaFull = {{ $isDailyQuotaFull ? 'true' : 'false' }};
            const profileTtdUrl = @json(route('profile.index') . '#ttd');

            let activeStatusGroup = '';

            function toLocalInputValue(dateObj) {
                const pad = (n) => String(n).padStart(2, '0');
                return `${dateObj.getFullYear()}-${pad(dateObj.getMonth() + 1)}-${pad(dateObj.getDate())}T${pad(dateObj.getHours())}:${pad(dateObj.getMinutes())}`;
            }

            function refreshLabDateConstraints() {
                const now = new Date();
                now.setMinutes(now.getMinutes() + 1);
                const minStr = toLocalInputValue(now);
                $('#waktu_mulai').attr('min', minStr);

                const startVal = $('#waktu_mulai').val();
                $('#waktu_selesai').attr('min', startVal || minStr);
            }

            function updateLabDurationBadge() {
                const $badge = $('#labDurationBadge');
                const startVal = $('#waktu_mulai').val();
                const endVal = $('#waktu_selesai').val();

                if (!startVal || !endVal) {
                    $badge.attr('class', 'loan-duration-pill')
                        .html('<i class="bi bi-clock"></i> Pilih waktu mulai dan selesai untuk melihat durasi');
                    return;
                }

                const start = new Date(startVal);
                const end = new Date(endVal);
                const diffMs = end - start;

                if (isNaN(diffMs) || diffMs <= 0) {
                    $badge.attr('class', 'loan-duration-pill is-invalid')
                        .html('<i class="bi bi-exclamation-octagon"></i> Waktu selesai harus setelah waktu mulai');
                    return;
                }

                const totalMinutes = Math.round(diffMs / 60000);
                const days = Math.floor(totalMinutes / (60 * 24));
                const hours = Math.floor((totalMinutes % (60 * 24)) / 60);
                const mins = totalMinutes % 60;

                const parts = [];
                if (days > 0) parts.push(`${days} hari`);
                if (hours > 0) parts.push(`${hours} jam`);
                if (days === 0 && mins > 0) parts.push(`${mins} menit`);
                const durationLabel = parts.join(' ') || '0 menit';

                const diffDays = diffMs / (1000 * 60 * 60 * 24);
                const startHour = start.getHours() + start.getMinutes() / 60;
                const endHour = end.getHours() + end.getMinutes() / 60;
                const outsideHours = startHour < 8 || endHour > 21 || startHour > 21 || endHour < 8;

                if (diffDays > 7) {
                    $badge.attr('class', 'loan-duration-pill is-invalid')
                        .html(`<i class="bi bi-x-circle"></i> Durasi: ${durationLabel} (melebihi batas maksimal 7 hari)`);
                } else if (outsideHours) {
                    $badge.attr('class', 'loan-duration-pill is-warn')
                        .html(`<i class="bi bi-exclamation-triangle"></i> Durasi: ${durationLabel} · Pastikan berada dalam jam 08.00–21.00 WIB`);
                } else {
                    $badge.attr('class', 'loan-duration-pill is-valid')
                        .html(`<i class="bi bi-check-circle"></i> Durasi: ${durationLabel} · Sesuai ketentuan (maks. 7 hari)`);
                }
            }

            const peminjamanTable = $('#peminjamanTable').DataTable({
                processing: true,
                serverSide: true,
                pagingType: 'simple',
                ajax: {
                    url: "{{ route('peminjaman.index') }}",
                    data: function(d) {
                        d.status_group = activeStatusGroup;
                    }
                },
                createdRow: function(row) {
                    const labels = ['No', 'Laboratorium', 'Keperluan', 'Waktu Mulai', 'Waktu Selesai', 'Status', 'Aksi'];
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
                        data: 'nama_lab',
                        name: 'nama_lab',
                        className: 'fw-semibold text-nowrap'
                    },
                    {
                        data: 'keperluan',
                        name: 'keperluan',
                        width: '28%',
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

            // Status Filter Pills
            $('#labFilterPills').on('click', '.loan-filter-pill', function() {
                $('#labFilterPills .loan-filter-pill').removeClass('active');
                $(this).addClass('active');
                activeStatusGroup = $(this).data('status-group') || '';
                peminjamanTable.ajax.reload();
            });

            // Upfront Guardrail saat klik tombol Ajukan Pinjaman Lab
            $('#showAddPeminjamaLabModal').on('click', function() {
                if (!hasApprovedTtd) {
                    const isPending = sigStatus === 'pending' && hasSigFile;
                    const isRejected = sigStatus === 'rejected';
                    Swal.fire({
                        icon: isRejected ? 'error' : 'warning',
                        title: isPending ? 'TTD Menunggu Verifikasi Admin' : (isRejected ? 'TTD Ditolak Admin' : 'TTD Digital Diperlukan'),
                        text: isPending
                            ? 'Tanda tangan digital Anda masih menunggu persetujuan Admin sebelum dapat mengajukan peminjaman ruang lab.'
                            : 'Unggah tanda tangan digital yang disetujui Admin di halaman Profil terlebih dahulu.',
                        showCancelButton: true,
                        confirmButtonText: 'Buka Profil & TTD',
                        cancelButtonText: 'Tutup',
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = profileTtdUrl;
                        }
                    });
                    return;
                }

                if (isDailyQuotaFull) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Kuota Harian Tercapai',
                        text: 'Anda sudah mencapai batas maksimal 3 pengajuan peminjaman lab hari ini. Silakan coba lagi besok.',
                    });
                    return;
                }

                refreshLabDateConstraints();
                updateLabDurationBadge();
                bootstrap.Modal.getOrCreateInstance(document.getElementById('addPeminjamanModal')).show();
            });

            // Lab Context Preview
            $('#lab_id').on('change', function() {
                const $opt = $(this).find(':selected');
                if (!$(this).val()) {
                    $('#labContextBox').addClass('d-none');
                    return;
                }

                $('#ctxLabLokasi').text($opt.data('lokasi') || '-');
                $('#ctxLabPlp').text($opt.data('plp') || '-');
                $('#ctxLabKalab').text($opt.data('kalab') || '-');
                $('#ctxLabNoManagerWarn').toggleClass('d-none', String($opt.data('has-manager')) === '1');
                $('#labContextBox').removeClass('d-none');
            });

            $('#waktu_mulai, #waktu_selesai').on('change input', function() {
                refreshLabDateConstraints();
                updateLabDurationBadge();
            });

            // Detail Peminjaman
            $('body').on('click', '.detailData', function() {
                const id = $(this).data('id');
                $.ajax({
                    url: "/peminjaman/detail/" + encodeURIComponent(id),
                    method: "GET",
                    success: function(response) {
                        const detail = response.data;
                        const kode = detail.kode_lab && detail.kode_lab !== '-' ? ` (${detail.kode_lab})` : '';
                        $('#detailNamaLab').text((detail.nama_lab || '-') + kode);
                        $('#detailLokasiLab').text(detail.lokasi_lab && detail.lokasi_lab !== '-' ? `Lokasi: ${detail.lokasi_lab}` : '');
                        $('#detailStatus').html(detail.status_badge || '-');
                        $('#detailWaktuMulai').text(detail.waktu_mulai || '-');
                        $('#detailWaktuSelesai').text(detail.waktu_selesai || '-');
                        $('#detailTujuan').text(detail.tujuan || '-');
                        $('#detailCreatedAt').text(detail.created_at || '-');
                        $('#detailPLP').text(detail.plp || '-');
                        $('#detailWaktuDisetujuiPLP').text(detail.tgl_ttd_plp || detail.tg_ttd_plp || '-');
                        $('#detailKalab').text(detail.kalab || '-');
                        $('#detailWaktuDisetujuiKalab').text(detail.tgl_ttd_kalab || detail.tg_ttd_kalab || '-');

                        if (detail.status === 'ditolak') {
                            $('#detailPenolak').text(detail.penolak ? `(${detail.penolak})` : '');
                            $('#detailCatatanTolak').text(detail.catatan_tolak || 'Tidak ada catatan.');
                            $('#rowCatatanTolakLab').removeClass('d-none');
                        } else {
                            $('#rowCatatanTolakLab').addClass('d-none');
                        }

                        if (detail.can_print) {
                            $('#btnCetakDetail').attr('href', '/peminjaman/cetak/' + encodeURIComponent(id)).show();
                        } else {
                            $('#btnCetakDetail').hide();
                        }
                    },
                    error: function() {
                        Swal.fire('Error', 'Gagal mengambil detail peminjaman.', 'error');
                    }
                });
            });

            $('#detailModal').on('hidden.bs.modal', function() {
                $('#btnCetakDetail').hide();
                $('#detailNamaLab, #detailWaktuMulai, #detailWaktuSelesai, #detailTujuan, #detailCreatedAt, #detailPLP, #detailWaktuDisetujuiPLP, #detailKalab, #detailWaktuDisetujuiKalab').text('-');
                $('#detailLokasiLab, #detailPenolak').text('');
                $('#detailCatatanTolak').text('');
                $('#detailStatus').html('-');
                $('#rowCatatanTolakLab').addClass('d-none');
            });

            // Submit Form Pengajuan Lab
            $('#addPeminjamanForm').on('submit', function(e) {
                e.preventDefault();

                $('#labError, #tujuanError, #waktuMulaiError, #waktuSelesaiError').text('');
                const $btn = $('#btnSubmitLab');
                $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Mengirim...');

                $.ajax({
                    url: "{{ route('peminjaman.store') }}",
                    method: "POST",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: $(this).serialize(),
                    success: function(response) {
                        bootstrap.Modal.getOrCreateInstance(document.getElementById('addPeminjamanModal')).hide();
                        $('#addPeminjamanForm')[0].reset();
                        $('#labContextBox').addClass('d-none');
                        updateLabDurationBadge();
                        peminjamanTable.ajax.reload(null, false);

                        Swal.fire({
                            icon: 'success',
                            title: 'Pengajuan Terkirim',
                            text: response.message || 'Pengajuan peminjaman ruang lab berhasil dikirim.',
                        });
                    },
                    error: function(xhr) {
                        const res = xhr.responseJSON;
                        if (res && res.errors) {
                            if (res.errors.lab_id) $('#labError').text(res.errors.lab_id[0]);
                            if (res.errors.tujuan) $('#tujuanError').text(res.errors.tujuan[0]);
                            if (res.errors.waktu_mulai) $('#waktuMulaiError').text(res.errors.waktu_mulai[0]);
                            if (res.errors.waktu_selesai) $('#waktuSelesaiError').text(res.errors.waktu_selesai[0]);
                        }
                        Swal.fire({
                            icon: xhr.status === 422 ? 'warning' : 'error',
                            title: xhr.status === 422 ? 'Periksa Pengajuan' : 'Gagal',
                            text: res?.message || 'Terjadi kesalahan. Silakan coba lagi.',
                        });
                    },
                    complete: function() {
                        $btn.prop('disabled', false).html('<i class="bi bi-send me-1"></i>Kirim Pengajuan');
                    }
                });
            });

            // Handle Batalkan Pengajuan
            $('body').on('click', '.cancelData', function() {
                const id = $(this).data('id');

                Swal.fire({
                    title: 'Batalkan Pengajuan Lab?',
                    text: 'Pengajuan peminjaman ruang laboratorium ini akan dibatalkan.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Batalkan',
                    cancelButtonText: 'Tutup'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "/peminjaman/" + encodeURIComponent(id) + "/cancel",
                            method: "PATCH",
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(response) {
                                if (response.success) {
                                    Swal.fire('Dibatalkan', response.message, 'success');
                                    peminjamanTable.ajax.reload(null, false);
                                } else {
                                    Swal.fire('Gagal', response.message, 'error');
                                }
                            },
                            error: function(xhr) {
                                Swal.fire('Error', xhr.responseJSON?.message || 'Terjadi kesalahan sistem.', 'error');
                            }
                        });
                    }
                });
            });
        });
    </script>
@endsection
