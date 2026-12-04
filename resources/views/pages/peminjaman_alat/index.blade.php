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
        $activeLoansVal = (int) ($activeLoansCount ?? 0);
        $isActiveQuotaFull = $activeLoansVal >= (int) $maxActiveLoans;
        $statsData = array_merge([
            'total' => 0,
            'pending' => 0,
            'active' => 0,
            'completed' => 0,
            'rejected' => 0,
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
                            Anda sudah mengunggah TTD digital, namun peminjaman alat baru dapat diajukan setelah Admin menyetujui tanda tangan Anda.
                        @elseif ($sigStatus === 'rejected')
                            {{ $authUser?->signature_rejection_note ? 'Alasan: ' . $authUser->signature_rejection_note . ' — ' : '' }}Harap unggah ulang TTD digital Anda di halaman Profil sebelum meminjam alat lab.
                        @else
                            Unggah TTD digital terlebih dahulu di halaman Profil dan tunggu verifikasi Admin sebelum mengajukan peminjaman alat laboratorium.
                        @endif
                    </div>
                </div>
            </div>
            <a href="{{ route('profile.index') }}#ttd" class="btn {{ $sigStatus === 'rejected' ? 'btn-danger' : 'btn-warning' }} btn-sm fw-semibold rounded-pill px-3 text-nowrap">
                <i class="bi bi-pen-fill me-1"></i>{{ $sigStatus === 'pending' && $hasSigFile ? 'Cek Status TTD' : 'Buka Profil & TTD' }}
            </a>
        </div>
    @elseif ($isActiveQuotaFull)
        <div class="loan-guardrail mb-3 d-flex align-items-start gap-2">
            <i class="bi bi-info-circle-fill text-warning fs-5 flex-shrink-0 mt-1 mt-md-0"></i>
            <div>
                <div class="loan-guardrail-title">Batas Pinjaman Alat Aktif Tercapai ({{ $activeLoansVal }}/{{ $maxActiveLoans }})</div>
                <div class="loan-guardrail-desc">Anda memiliki {{ $activeLoansVal }} peminjaman alat yang masih menunggu atau sedang berjalan. Selesaikan pengembalian alat terlebih dahulu sebelum mengajukan peminjaman baru.</div>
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
                <div class="loan-stat-icon icon-bg-purple">
                    <i class="bi bi-tools"></i>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="loan-stat-card d-flex align-items-center justify-content-between gap-2">
                <div class="loan-stat-body min-w-0">
                    <div class="loan-stat-value">{{ $statsData['pending'] }}</div>
                    <div class="loan-stat-label text-truncate">Menunggu PLP</div>
                </div>
                <div class="loan-stat-icon icon-bg-amber">
                    <i class="bi bi-hourglass-split"></i>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="loan-stat-card d-flex align-items-center justify-content-between gap-2">
                <div class="loan-stat-body min-w-0">
                    <div class="loan-stat-value {{ $isActiveQuotaFull ? 'text-warning' : '' }}">{{ $activeLoansVal }}/{{ $maxActiveLoans }}</div>
                    <div class="loan-stat-label text-truncate">Pinjaman Aktif</div>
                </div>
                <div class="loan-stat-icon {{ $isActiveQuotaFull ? 'icon-bg-red' : 'icon-bg-indigo' }}">
                    <i class="bi bi-box-seam-fill"></i>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="loan-stat-card d-flex align-items-center justify-content-between gap-2">
                <div class="loan-stat-body min-w-0">
                    <div class="loan-stat-value">{{ $statsData['completed'] }}</div>
                    <div class="loan-stat-label text-truncate">Selesai Dikembalikan</div>
                </div>
                <div class="loan-stat-icon icon-bg-green">
                    <i class="bi bi-patch-check-fill"></i>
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
                        <div class="loan-icon-box icon-bg-purple">
                            <i class="bi bi-tools"></i>
                        </div>
                        <div>
                            <h5 class="loan-section-title">Peminjaman Alat &amp; Inventaris Lab</h5>
                            <p class="loan-section-sub">Ajukan peminjaman instrumen atau peralatan laboratorium per NUP maupun input manual.</p>
                        </div>
                    </div>
                    <div class="loan-header-actions d-flex flex-wrap align-items-center gap-2 flex-shrink-0">
                        <button type="button"
                            class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold {{ (!$hasApprovedTtd || $isActiveQuotaFull) ? 'opacity-75' : '' }}"
                            id="btnTambahPeminjaman">
                            <i class="bi bi-plus-lg me-1"></i>Ajukan Peminjaman Alat
                        </button>
                    </div>
                </div>

                {{-- Status Filter Pills --}}
                <div class="scroll-cue-wrapper mt-3">
                    <div class="scroll-cue-list loan-filter-pills" id="alatFilterPills">
                        <button type="button" class="loan-filter-pill active" data-status-group="">
                            Semua ({{ $statsData['total'] }})
                        </button>
                        <button type="button" class="loan-filter-pill" data-status-group="pending">
                            Menunggu PLP ({{ $statsData['pending'] }})
                        </button>
                        <button type="button" class="loan-filter-pill" data-status-group="active">
                            Aktif / Dipinjam ({{ $statsData['active'] }})
                        </button>
                        <button type="button" class="loan-filter-pill" data-status-group="completed">
                            Selesai ({{ $statsData['completed'] }})
                        </button>
                        <button type="button" class="loan-filter-pill" data-status-group="rejected">
                            Ditolak / Batal ({{ $statsData['rejected'] }})
                        </button>
                    </div>
                    <span class="scroll-cue-chevron" aria-hidden="true"><i class="bi bi-chevron-right"></i></span>
                </div>
            </div>

            <div class="card-body px-3 px-sm-4 py-3">
                <div class="table-responsive">
                    <table id="peminjamanAlatTable" class="table table-hover loan-table loan-mobile-cards w-100">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode</th>
                                <th>Lab / Ruang</th>
                                <th>Daftar Alat</th>
                                <th>Keperluan</th>
                                <th>Waktu Pinjam</th>
                                <th>Rencana Kembali</th>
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

    {{-- Modal Ajukan Peminjaman Alat --}}
    <div class="modal fade loan-modal" id="addPeminjamanAlatModal" tabindex="-1"
        aria-labelledby="addPeminjamanAlatModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <form id="addPeminjamanAlatForm" method="POST" action="javascript:void(0);" class="modal-content">
                @csrf
                <div class="modal-header">
                    <div class="d-flex align-items-center gap-2">
                        <span class="loan-heading-icon icon-bg-purple">
                            <i class="bi bi-tools"></i>
                        </span>
                        <div>
                            <h5 class="modal-title fw-bold mb-0" id="addPeminjamanAlatModalLabel" style="font-size: 1rem;">Form Pengajuan Peminjaman Alat Lab</h5>
                            <small class="text-muted d-none d-sm-block">Pilih ruangan asal alat, tentukan durasi, lalu tambahkan alat yang dibutuhkan.</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body px-3 px-sm-4 py-3">
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="lab_id" class="form-label fw-semibold small">Pilih Ruangan / Lab Asal Alat <span class="text-danger">*</span></label>
                                <select name="lab_id" id="lab_id" class="form-select" required>
                                    <option value="">-- Pilih Ruangan / Lab Terlebih Dahulu --</option>
                                    @foreach ($labs as $lab)
                                        @php
                                            $plpAlatName = $lab->labManager?->plp?->full_name ?: $lab->labManager?->plp?->nama_asli ?: 'Belum ditetapkan';
                                        @endphp
                                        <option value="{{ $lab->id }}"
                                            data-lokasi="{{ $lab->lokasi ?? '-' }}"
                                            data-plp="{{ $plpAlatName }}">
                                            {{ $lab->nama_lab }} ({{ $lab->lokasi }})
                                        </option>
                                    @endforeach
                                </select>
                                <span class="text-danger small d-block mt-1 error-text" id="labIdError"></span>

                                {{-- Dynamic Lab & Inventory Availability Strip --}}
                                <div id="alatLabContextBox" class="loan-lab-context mt-2 d-none">
                                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                                        <div>
                                            <span class="fw-semibold"><i class="bi bi-geo-alt me-1 text-primary"></i>Lokasi:</span>
                                            <span id="ctxAlatLokasi">-</span>
                                        </div>
                                        <span id="ctxAlatAvailabilityBadge" class="loan-badge is-info">
                                            <i class="bi bi-hourglass-split"></i> Memuat inventaris...
                                        </span>
                                    </div>
                                    <div class="small text-muted mt-1">
                                        <strong>PLP Penanggung Jawab:</strong> <span id="ctxAlatPlp">-</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="keperluan" class="form-label fw-semibold small">Tujuan / Keperluan Peminjaman <span class="text-danger">*</span></label>
                                <textarea name="keperluan" id="keperluan" rows="2" class="form-control" maxlength="1000"
                                    placeholder="Contoh: Praktikum Mandiri / Tugas Akhir Pembuatan Robot" required></textarea>
                                <span class="text-danger small d-block mt-1 error-text" id="keperluanError"></span>
                            </div>
                        </div>

                        <div class="row g-3 mb-2">
                            <div class="col-md-6">
                                <label for="waktu_pinjam" class="form-label fw-semibold small">Waktu Mulai Pinjam <span class="text-danger">*</span></label>
                                <input type="datetime-local" name="waktu_pinjam" id="waktu_pinjam" class="form-control" required>
                                <span class="text-danger small d-block mt-1 error-text" id="waktuPinjamError"></span>
                            </div>

                            <div class="col-md-6">
                                <label for="rencana_kembali" class="form-label fw-semibold small">Rencana Waktu Pengembalian <span class="text-danger">*</span></label>
                                <input type="datetime-local" name="rencana_kembali" id="rencana_kembali" class="form-control" required>
                                <span class="text-danger small d-block mt-1 error-text" id="rencanaKembaliError"></span>
                            </div>
                        </div>

                        {{-- Live Duration Indicator --}}
                        <div class="mb-3">
                            <span id="alatDurationBadge" class="loan-duration-pill">
                                <i class="bi bi-clock"></i> Pilih waktu pinjam dan rencana kembali untuk melihat durasi
                            </span>
                        </div>

                        <hr class="my-3 opacity-25">

                        {{-- Repeater Daftar Alat Header + Quick Filter + Counter --}}
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-stretch align-items-md-center gap-2 mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <h6 class="fw-bold mb-0"><i class="bi bi-card-checklist me-1 text-primary"></i>Daftar Alat yang Ingin Dipinjam</h6>
                                <span id="alatItemCounterBadge" class="loan-badge is-primary">0 / {{ $maxItems }} item</span>
                            </div>
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <div class="input-group input-group-sm loan-inv-search">
                                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                                    <input type="text" id="filterInventarisInput" class="form-control"
                                        placeholder="Cari nama alat / NUP...">
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold d-none d-md-inline-flex align-items-center" id="btnTambahBarisAlat">
                                    <i class="bi bi-plus-lg me-1"></i>Tambah Baris
                                </button>
                            </div>
                        </div>

                        <div class="table-responsive mb-2">
                            <table class="table table-bordered table-sm align-middle mb-0" id="tableItems">
                                <thead class="table-light">
                                    <tr class="text-center">
                                        <th style="width: 17%;">Sumber Alat</th>
                                        <th style="width: 40%;">Nama Alat / Pilihan Inventaris</th>
                                        <th style="width: 10%;">Jumlah</th>
                                        <th style="width: 12%;">Satuan</th>
                                        <th style="width: 16%;">Keterangan / Spesifikasi</th>
                                        <th style="width: 5%;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="tbodyItems"></tbody>
                            </table>
                        </div>

                        {{-- Tombol Tambah Baris Khusus Mobile --}}
                        <div class="d-md-none text-center mb-3">
                            <button type="button" class="btn w-100 py-2 fw-semibold" id="btnTambahBarisBawah">
                                <i class="bi bi-plus-circle me-1"></i>Tambah Baris Alat
                            </button>
                        </div>

                        {{-- Compact Rule Chips + Collapsible Details --}}
                        <div class="loan-rules-box mt-2">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <i class="bi bi-shield-check text-primary"></i>
                                <span class="fw-bold small">Ringkasan Ketentuan Peminjaman Alat</span>
                            </div>
                            <div class="loan-rule-chips mb-2">
                                <span class="loan-rule-chip"><i class="bi bi-box2 text-primary"></i>Maks. {{ $maxItems }} Item / Form</span>
                                <span class="loan-rule-chip"><i class="bi bi-calendar-range text-primary"></i>Maks. {{ $maxLoanDays }} Hari Kalender</span>
                                <span class="loan-rule-chip"><i class="bi bi-layers text-success"></i>Maks. {{ $maxActiveLoans }} Pinjaman Aktif</span>
                                <span class="loan-rule-chip"><i class="bi bi-tag text-info"></i>1 Unit / NUP (Inventaris)</span>
                                <span class="loan-rule-chip">
                                    <i class="bi {{ $allowManual ? 'bi-pencil-square text-warning' : 'bi-lock-fill text-danger' }}"></i>
                                    Input Manual: {{ $allowManual ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </div>
                            <details class="loan-rules-details">
                                <summary>
                                    <span>Lihat rincian ketentuan lengkap</span>
                                    <i class="bi bi-chevron-down loan-rules-chevron"></i>
                                </summary>
                                <ul class="small text-muted mb-0 mt-2 ps-3">
                                    <li>Maksimal <strong>{{ $maxItems }} item</strong> alat per formulir pengajuan dan durasi peminjaman maksimal <strong>{{ $maxLoanDays }} hari</strong> kalender.</li>
                                    <li>Durasi khusus peminjaman di luar keperluan praktikum maksimal 1x24 jam.</li>
                                    <li>Setiap mahasiswa dapat memiliki maksimal <strong>{{ $maxActiveLoans }} peminjaman aktif</strong> secara bersamaan.</li>
                                    <li>Alat yang dipilih dari <strong>Inventaris</strong> memiliki jumlah <strong>1 unit per NUP</strong> (terkunci otomatis) dengan satuan mengikuti data inventaris.</li>
                                    @if ($allowManual)
                                        <li>Gunakan <strong>Input Manual</strong> jika alat belum tercatat di inventaris agar Anda dapat mengisi nama, jumlah, dan satuan secara bebas.</li>
                                    @else
                                        <li>Opsi <strong>Input Manual</strong> saat ini dinonaktifkan oleh Administrator; Anda hanya dapat memilih alat dari daftar inventaris lab.</li>
                                    @endif
                                    <li>Peminjaman alat memerlukan persetujuan langsung dari <strong>PLP</strong> penanggung jawab ruangan tersebut.</li>
                                </ul>
                            </details>
                        </div>
                    </div>

                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold" data-bs-dismiss="modal">
                            <i class="bi bi-x-circle me-1"></i>Batal
                        </button>
                        <button type="submit" class="btn btn-primary btn-sm rounded-pill px-4 fw-semibold" id="btnSubmitPeminjaman">
                            <i class="bi bi-send me-1"></i>Kirim Pengajuan ke PLP
                        </button>
                    </div>
            </form>
        </div>
    </div>

    {{-- Modal Detail Peminjaman Alat --}}
    <div class="modal fade loan-modal" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="d-flex align-items-center gap-2">
                        <span class="loan-heading-icon icon-bg-purple">
                            <i class="bi bi-info-circle-fill"></i>
                        </span>
                        <div>
                            <h5 class="modal-title fw-bold mb-0" id="detailModalLabel" style="font-size: 1rem;">Detail Peminjaman Alat</h5>
                            <small class="text-muted d-none d-sm-block">Ringkasan transaksi, daftar unit alat, dan riwayat verifikasi PLP.</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body px-3 px-sm-4 py-3">
                    <div class="loan-detail-grid mb-3">
                        <div class="loan-detail-cell">
                            <div class="loan-detail-key">Kode Peminjaman</div>
                            <div class="loan-detail-val" id="dKode">-</div>
                        </div>
                        <div class="loan-detail-cell">
                            <div class="loan-detail-key">Status Peminjaman</div>
                            <div class="loan-detail-val mt-1" id="dStatus">-</div>
                        </div>
                        <div class="loan-detail-cell">
                            <div class="loan-detail-key">Nama Peminjam</div>
                            <div class="loan-detail-val" id="dNamaMahasiswa">-</div>
                            <small class="text-muted" id="dNrpProdi">-</small>
                        </div>
                        <div class="loan-detail-cell">
                            <div class="loan-detail-key">Laboratorium / Ruang</div>
                            <div class="loan-detail-val" id="dLab">-</div>
                        </div>
                        <div class="loan-detail-cell">
                            <div class="loan-detail-key">Waktu Pinjam</div>
                            <div class="loan-detail-val" id="dWaktuPinjam">-</div>
                        </div>
                        <div class="loan-detail-cell">
                            <div class="loan-detail-key">Rencana Kembali</div>
                            <div class="loan-detail-val" id="dRencanaKembali">-</div>
                        </div>
                        <div class="loan-detail-cell is-full">
                            <div class="loan-detail-key">Keperluan</div>
                            <div class="loan-detail-val" id="dKeperluan">-</div>
                        </div>
                        <div class="loan-detail-cell is-full">
                            <div class="loan-detail-key">PLP Penanggung Jawab</div>
                            <div class="loan-detail-val" id="dPlp">-</div>
                            <small class="text-muted d-none mt-1" id="rowWaktuDisetujui">Disetujui pada: <span id="dWaktuDisetujui">-</span></small>
                        </div>
                    </div>

                    <div id="rowCatatanTolak" class="alert alert-danger d-none mb-3 rounded-3 py-2 px-3 small">
                        <div class="fw-bold mb-1"><i class="bi bi-x-circle-fill me-1"></i>Catatan Penolakan</div>
                        <div id="dCatatanTolak">-</div>
                    </div>

                    <div id="rowAlasanBatal" class="alert alert-secondary d-none mb-3 rounded-3 py-2 px-3 small">
                        <div class="fw-bold mb-1"><i class="bi bi-slash-circle me-1"></i>Alasan Pembatalan</div>
                        <div id="dAlasanBatal">-</div>
                    </div>

                    <div id="rowWaktuKembali" class="alert alert-success d-none mb-3 rounded-3 py-2 px-3 small">
                        <div class="fw-bold mb-1"><i class="bi bi-patch-check-fill me-1"></i>Waktu Pengembalian</div>
                        <div id="dWaktuKembali">-</div>
                    </div>

                    <h6 class="fw-bold small mb-2"><i class="bi bi-list-check me-1 text-primary"></i>Daftar Alat yang Dipinjam</h6>
                    <div class="table-responsive">
                        <table id="detailItemsTable" class="table table-bordered table-sm align-middle loan-table loan-mobile-cards mb-0">
                            <thead class="table-light text-center">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Alat</th>
                                    <th>Kode / NUP</th>
                                    <th>Ruang / Lab</th>
                                    <th>Jumlah</th>
                                    <th>Satuan</th>
                                    <th>Keterangan</th>
                                    <th>Sumber</th>
                                </tr>
                            </thead>
                            <tbody id="detailItemsBody"></tbody>
                        </table>
                    </div>
                </div>

                <div class="modal-footer justify-content-between">
                    <div>
                        <a href="#" id="btnCetakModal" target="_blank" class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold" style="display: none;">
                            <i class="bi bi-printer me-1"></i>Cetak Surat PDF
                        </a>
                    </div>
                    <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        const maxItemsSetting = {{ (int) $maxItems }};
        const maxLoanDaysSetting = {{ (int) $maxLoanDays }};
        const maxActiveLoansSetting = {{ (int) $maxActiveLoans }};
        const activeLoansCountSetting = {{ (int) $activeLoansVal }};
        const allowManualSetting = {{ $allowManual ? 'true' : 'false' }};
        const hasApprovedTtdAlat = {{ $hasApprovedTtd ? 'true' : 'false' }};
        const sigStatusAlat = @json($sigStatus);
        const hasSigFileAlat = {{ $hasSigFile ? 'true' : 'false' }};
        const profileTtdUrlAlat = @json(route('profile.index') . '#ttd');

        let currentLabItems = [];
        let rowIndex = 0;
        let activeAlatStatusGroup = '';

        function escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function toLocalInputValue(dateObj) {
            const pad = (n) => String(n).padStart(2, '0');
            return `${dateObj.getFullYear()}-${pad(dateObj.getMonth() + 1)}-${pad(dateObj.getDate())}T${pad(dateObj.getHours())}:${pad(dateObj.getMinutes())}`;
        }

        function refreshAlatDateConstraints() {
            const now = new Date();
            const minNow = toLocalInputValue(now);
            $('#waktu_pinjam').attr('min', minNow);
            const startVal = $('#waktu_pinjam').val();
            $('#rencana_kembali').attr('min', startVal || minNow);
        }

        function updateAlatDurationBadge() {
            const $badge = $('#alatDurationBadge');
            const startVal = $('#waktu_pinjam').val();
            const endVal = $('#rencana_kembali').val();

            if (!startVal || !endVal) {
                $badge.attr('class', 'loan-duration-pill')
                    .html('<i class="bi bi-clock"></i> Pilih waktu pinjam dan rencana kembali untuk melihat durasi');
                return;
            }

            const start = new Date(startVal);
            const end = new Date(endVal);
            const diffMs = end - start;

            if (isNaN(diffMs) || diffMs <= 0) {
                $badge.attr('class', 'loan-duration-pill is-invalid')
                    .html('<i class="bi bi-exclamation-octagon"></i> Rencana kembali harus setelah waktu pinjam');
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
            if (diffDays > maxLoanDaysSetting) {
                $badge.attr('class', 'loan-duration-pill is-invalid')
                    .html(`<i class="bi bi-x-circle"></i> Durasi: ${durationLabel} (melebihi batas maksimal ${maxLoanDaysSetting} hari)`);
            } else {
                $badge.attr('class', 'loan-duration-pill is-valid')
                    .html(`<i class="bi bi-check-circle"></i> Durasi: ${durationLabel} · Sesuai batas maksimal ${maxLoanDaysSetting} hari`);
            }
        }

        function updateAlatItemCounter() {
            const count = $('#tbodyItems tr.alat-item-row').length;
            const $counter = $('#alatItemCounterBadge');
            $counter.text(`${count} / ${maxItemsSetting} item`);
            $counter.toggleClass('is-warning', count >= maxItemsSetting)
                .toggleClass('is-primary', count < maxItemsSetting);
        }

        function buildInventarisOptionsHtml(searchQuery = '', preservedValue = '') {
            const labId = $('#lab_id').val();
            if (!labId) {
                return '<option value="">-- Pilih Ruangan / Lab Terlebih Dahulu --</option>';
            }

            if (currentLabItems.length === 0) {
                return '<option value="">-- Tidak ada alat inventaris di ruangan ini (Gunakan Input Manual) --</option>';
            }

            const needle = String(searchQuery || '').trim().toLowerCase();
            const filtered = currentLabItems.filter(item => {
                if (preservedValue && item.unique_id === preservedValue) {
                    return true;
                }
                if (!needle) {
                    return true;
                }
                const haystack = `${item.nama_barang || ''} ${item.nup || ''} ${item.spesifikasi_merk_tipe || ''}`.toLowerCase();
                return haystack.includes(needle);
            });

            if (filtered.length === 0) {
                return '<option value="">-- Tidak ada alat yang cocok dengan pencarian --</option>';
            }

            let html = '<option value="">-- Pilih Alat & NUP dari Inventaris --</option>';
            filtered.forEach(item => {
                const nupStr = (item.nup && item.nup !== '-') ? ` (NUP: ${escapeHtml(item.nup)})` : '';
                const spekStr = item.spesifikasi_merk_tipe ? ` [${escapeHtml(item.spesifikasi_merk_tipe)}]` : '';
                const statusStr = item.is_dipinjam ? ' - [Sedang Dipinjam]' : '';
                const disabledAttr = item.is_dipinjam ? 'disabled' : '';
                const selectedAttr = (preservedValue && item.unique_id === preservedValue) ? 'selected' : '';

                html += `<option value="${escapeHtml(item.unique_id)}" data-id="${escapeHtml(item.inventaris_ruangan_id)}" data-nup="${escapeHtml(item.nup)}" data-satuan="${escapeHtml(item.satuan || 'Unit')}" data-spek="${escapeHtml(item.spesifikasi_merk_tipe || '')}" ${disabledAttr} ${selectedAttr}>
                    ${escapeHtml(item.nama_barang)}${nupStr}${spekStr}${statusStr}
                </option>`;
            });
            return html;
        }

        function updateAllInventarisSelects(preserveSelection = false) {
            const query = $('#filterInventarisInput').val() || '';
            $('.select-inventaris').each(function() {
                const index = $(this).data('index');
                const currentVal = preserveSelection ? ($(this).val() || '') : '';
                $(this).html(buildInventarisOptionsHtml(query, currentVal));
                if (!preserveSelection) {
                    $(`#nup_${index}`).val('');
                    $(`#satuan_${index}`).val('Unit');
                    $(`#jumlah_${index}`).val(1);
                }
            });
        }

        function updateRowNumbers() {
            $('#tbodyItems tr.alat-item-row').each(function(idx) {
                $(this).find('.alat-number-badge').html('<i class="bi bi-tools me-1"></i>Alat #' + (idx + 1));
            });
            updateAlatItemCounter();
        }

        function addAlatRow() {
            if ($('#tbodyItems tr.alat-item-row').length >= maxItemsSetting) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Batas Maksimal Tercapai',
                    text: `Maksimal alat yang dapat diajukan dalam satu formulir adalah ${maxItemsSetting} item.`,
                });
                return;
            }

            const index = rowIndex++;
            const query = $('#filterInventarisInput').val() || '';
            const optionsHtml = buildInventarisOptionsHtml(query);

            const sumberOptions = allowManualSetting
                ? '<option value="0">Dari Inventaris</option><option value="1">Input Manual</option>'
                : '<option value="0">Dari Inventaris</option>';

            const rowHtml = `
                <tr id="itemRow_${index}" class="alat-item-row">
                    <td class="alat-col-header d-md-none p-0 border-0 mb-2">
                        <div class="d-flex justify-content-between align-items-center alat-card-header p-2 rounded-3">
                            <span class="badge bg-primary rounded-pill alat-number-badge"><i class="bi bi-tools me-1"></i>Alat</span>
                            <button type="button" class="btn btn-sm btn-outline-danger btn-remove-row py-0 px-2 rounded-3" data-index="${index}">
                                <i class="bi bi-trash me-1"></i>Hapus
                            </button>
                        </div>
                    </td>

                    <td class="alat-col-sumber">
                        <label class="d-md-none form-label small fw-bold alat-card-label mb-1">Sumber Alat:</label>
                        <select name="items[${index}][is_manual]" class="form-select form-select-sm select-sumber" data-index="${index}">
                            ${sumberOptions}
                        </select>
                    </td>

                    <td class="alat-col-nama">
                        <label class="d-md-none form-label small fw-bold alat-card-label mb-1">Nama Alat / Inventaris:</label>
                        <div class="box-inventaris" id="boxInventaris_${index}">
                            <select name="items[${index}][inventaris_ruangan_id]" class="form-select form-select-sm select-inventaris" data-index="${index}">
                                ${optionsHtml}
                            </select>
                            <input type="hidden" name="items[${index}][nup]" id="nup_${index}" class="input-nup" value="">
                        </div>
                        <div class="box-manual d-none" id="boxManual_${index}">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-warning text-dark fw-bold">Manual</span>
                                <input type="text" name="items[${index}][nama_alat]" class="form-control" placeholder="Ketik nama alat lengkap...">
                            </div>
                        </div>
                    </td>

                    <td class="alat-col-jumlah">
                        <label class="d-md-none form-label small fw-bold alat-card-label mb-1">Jumlah:</label>
                        <input type="number" name="items[${index}][jumlah]" class="form-control form-control-sm text-center input-jumlah alat-input-readonly" id="jumlah_${index}" value="1" min="1" readonly required title="Jumlah terkunci 1 per NUP untuk alat inventaris">
                    </td>

                    <td class="alat-col-satuan">
                        <label class="d-md-none form-label small fw-bold alat-card-label mb-1">Satuan:</label>
                        <input type="text" name="items[${index}][satuan]" class="form-control form-control-sm input-satuan alat-input-readonly" id="satuan_${index}" value="Unit" placeholder="Unit/Pcs" readonly title="Satuan otomatis mengikuti master inventaris">
                    </td>

                    <td class="alat-col-keterangan">
                        <label class="d-md-none form-label small fw-bold alat-card-label mb-1">Keterangan / Spesifikasi:</label>
                        <input type="text" name="items[${index}][keterangan]" class="form-control form-control-sm input-keterangan" id="keterangan_${index}" placeholder="Catatan/spek (opsional)...">
                    </td>

                    <td class="alat-col-aksi text-center d-none d-md-table-cell">
                        <button type="button" class="btn btn-sm btn-outline-danger btn-remove-row rounded-3" data-index="${index}" title="Hapus Baris">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>
            `;

            $('#tbodyItems').append(rowHtml);
            updateRowNumbers();
        }

        $(document).ready(function() {
            const table = $('#peminjamanAlatTable').DataTable({
                processing: true,
                serverSide: true,
                pagingType: 'simple',
                ajax: {
                    url: "{{ route('peminjaman-alat.index') }}",
                    data: function(d) {
                        d.status_group = activeAlatStatusGroup;
                    }
                },
                createdRow: function(row) {
                    const labels = ['No', 'Kode', 'Lab / Ruang', 'Daftar Alat', 'Keperluan', 'Waktu Pinjam', 'Rencana Kembali', 'Status', 'Aksi'];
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
                        data: 'kode_peminjaman',
                        name: 'kode_peminjaman'
                    },
                    {
                        data: 'lab',
                        name: 'lab'
                    },
                    {
                        data: 'daftar_alat',
                        name: 'daftar_alat',
                        orderable: false,
                        className: 'loan-col-list'
                    },
                    {
                        data: 'keperluan',
                        name: 'keperluan',
                        className: 'loan-col-list'
                    },
                    {
                        data: 'waktu_pinjam',
                        name: 'waktu_pinjam',
                        className: 'text-nowrap'
                    },
                    {
                        data: 'rencana_kembali',
                        name: 'rencana_kembali',
                        className: 'text-nowrap'
                    },
                    {
                        data: 'status',
                        name: 'status',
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
            $('#alatFilterPills').on('click', '.loan-filter-pill', function() {
                $('#alatFilterPills .loan-filter-pill').removeClass('active');
                $(this).addClass('active');
                activeAlatStatusGroup = $(this).data('status-group') || '';
                table.ajax.reload();
            });

            // Upfront Guardrail saat klik Ajukan Peminjaman Alat
            $('#btnTambahPeminjaman').on('click', function() {
                if (!hasApprovedTtdAlat) {
                    const isPending = sigStatusAlat === 'pending' && hasSigFileAlat;
                    const isRejected = sigStatusAlat === 'rejected';
                    Swal.fire({
                        icon: isRejected ? 'error' : 'warning',
                        title: isPending ? 'TTD Menunggu Verifikasi Admin' : (isRejected ? 'TTD Ditolak Admin' : 'TTD Digital Diperlukan'),
                        text: isPending
                            ? 'Tanda tangan digital Anda masih menunggu verifikasi Admin sebelum dapat meminjam alat laboratorium.'
                            : 'Unggah tanda tangan digital yang disetujui Admin di halaman Profil terlebih dahulu.',
                        showCancelButton: true,
                        confirmButtonText: 'Buka Profil & TTD',
                        cancelButtonText: 'Tutup',
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = profileTtdUrlAlat;
                        }
                    });
                    return;
                }

                if (activeLoansCountSetting >= maxActiveLoansSetting) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Batas Pinjaman Aktif Tercapai',
                        text: `Anda sudah memiliki ${activeLoansCountSetting}/${maxActiveLoansSetting} peminjaman alat yang masih aktif/berjalan. Harap selesaikan pengembalian terlebih dahulu.`,
                    });
                    return;
                }

                if ($('#tbodyItems tr').length === 0) {
                    addAlatRow();
                } else {
                    updateAlatItemCounter();
                }
                refreshAlatDateConstraints();
                updateAlatDurationBadge();
                bootstrap.Modal.getOrCreateInstance(document.getElementById('addPeminjamanAlatModal')).show();
            });

            // Saat Ruangan / Lab dipilih
            $('#lab_id').on('change', function() {
                const labId = $(this).val();
                const $opt = $(this).find(':selected');

                if (!labId) {
                    currentLabItems = [];
                    $('#alatLabContextBox').addClass('d-none');
                    updateAllInventarisSelects(false);
                    return;
                }

                $('#ctxAlatLokasi').text($opt.data('lokasi') || '-');
                $('#ctxAlatPlp').text($opt.data('plp') || '-');
                $('#ctxAlatAvailabilityBadge')
                    .attr('class', 'loan-badge is-info')
                    .html('<i class="bi bi-hourglass-split"></i> Memuat inventaris...');
                $('#alatLabContextBox').removeClass('d-none');

                $('.select-inventaris').html('<option value="">Sedang memuat alat inventaris...</option>');

                $.ajax({
                    url: "{{ url('peminjaman-alat/get-alat') }}/" + encodeURIComponent(labId),
                    type: "GET",
                    success: function(items) {
                        currentLabItems = items || [];
                        const totalUnits = currentLabItems.length;
                        const borrowedUnits = currentLabItems.filter(i => i.is_dipinjam).length;
                        const availableUnits = totalUnits - borrowedUnits;

                        $('#ctxAlatAvailabilityBadge')
                            .attr('class', availableUnits > 0 ? 'loan-badge is-success' : 'loan-badge is-warning')
                            .html(`<i class="bi bi-box-seam"></i> ${availableUnits} unit tersedia · ${borrowedUnits} dipinjam`);

                        updateAllInventarisSelects(false);
                    },
                    error: function() {
                        $('#ctxAlatAvailabilityBadge')
                            .attr('class', 'loan-badge is-danger')
                            .html('<i class="bi bi-exclamation-circle"></i> Gagal memuat inventaris');
                        $('.select-inventaris').html('<option value="">Gagal memuat alat inventaris</option>');
                    }
                });
            });

            // Filter Cepat Daftar Inventaris
            $('#filterInventarisInput').on('input', function() {
                updateAllInventarisSelects(true);
            });

            $('#waktu_pinjam, #rencana_kembali').on('change input', function() {
                refreshAlatDateConstraints();
                updateAlatDurationBadge();
            });

            $('#btnTambahBarisAlat, #btnTambahBarisBawah').on('click', function() {
                addAlatRow();
            });

            $(document).on('click', '.btn-remove-row', function() {
                if ($('#tbodyItems tr.alat-item-row').length <= 1) {
                    Swal.fire('Info', 'Minimal harus ada satu alat dalam pengajuan.', 'info');
                    return;
                }
                $(this).closest('tr.alat-item-row').remove();
                updateRowNumbers();
            });

            // Toggle antara Pilihan Inventaris dan Input Manual
            $(document).on('change', '.select-sumber', function() {
                const index = $(this).data('index');
                const isManual = $(this).val() === '1';
                const inputJumlah = $(`#jumlah_${index}`);
                const inputSatuan = $(`#satuan_${index}`);

                if (isManual) {
                    $(`#boxInventaris_${index}`).addClass('d-none');
                    $(`#boxManual_${index}`).removeClass('d-none');
                    $(`#boxInventaris_${index} select`).val('');
                    $(`#nup_${index}`).val('');

                    inputJumlah.prop('readonly', false).removeClass('alat-input-readonly').val(1).removeAttr('title');
                    inputSatuan.prop('readonly', false).removeClass('alat-input-readonly').val('Unit').removeAttr('title');
                } else {
                    $(`#boxInventaris_${index}`).removeClass('d-none');
                    $(`#boxManual_${index}`).addClass('d-none');

                    inputJumlah.prop('readonly', true).addClass('alat-input-readonly').val(1)
                        .attr('title', 'Jumlah terkunci 1 per NUP untuk alat inventaris');
                    inputSatuan.prop('readonly', true).addClass('alat-input-readonly')
                        .attr('title', 'Satuan otomatis mengikuti master inventaris');

                    const selected = $(`#boxInventaris_${index} select`).find(':selected');
                    const satuan = selected.data('satuan');
                    const nup = selected.data('nup');
                    inputSatuan.val(satuan || 'Unit');
                    $(`#nup_${index}`).val(nup && nup !== '-' ? nup : '');
                }
            });

            // Saat memilih alat inventaris
            $(document).on('change', '.select-inventaris', function() {
                const index = $(this).data('index');
                const selected = $(this).find(':selected');
                const val = $(this).val();

                if (val) {
                    let duplicate = false;
                    $('.select-inventaris').not(this).each(function() {
                        if ($(this).val() === val) {
                            duplicate = true;
                            return false;
                        }
                    });
                    if (duplicate) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Alat & NUP Sudah Dipilih',
                            text: 'Unit alat dengan NUP ini sudah dipilih pada baris lain. Setiap baris harus memilih NUP yang berbeda.',
                        });
                        $(this).val('');
                        $(`#nup_${index}`).val('');
                        $(`#satuan_${index}`).val('Unit');
                        return;
                    }
                }

                const nup = selected.data('nup');
                const satuan = selected.data('satuan');
                const spek = selected.data('spek');

                $(`#nup_${index}`).val(nup && nup !== '-' ? nup : '');
                $(`#satuan_${index}`).val(satuan || 'Unit');
                $(`#jumlah_${index}`).val(1).prop('readonly', true).addClass('alat-input-readonly');

                if (spek) {
                    $(`#keterangan_${index}`).attr('placeholder', spek);
                }
            });

            // Submit Form Pengajuan
            $('#addPeminjamanAlatForm').on('submit', function(e) {
                e.preventDefault();
                $('.error-text').text('');

                const waktuPinjam = $('#waktu_pinjam').val();
                const rencanaKembali = $('#rencana_kembali').val();
                if (waktuPinjam && rencanaKembali) {
                    const start = new Date(waktuPinjam);
                    const end = new Date(rencanaKembali);
                    if (end <= start) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Rentang Waktu Tidak Valid',
                            text: 'Rencana waktu pengembalian harus lebih akhir daripada waktu mulai pinjam.',
                        });
                        return;
                    }
                    const diffDays = (end - start) / (1000 * 60 * 60 * 24);
                    if (diffDays > maxLoanDaysSetting) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Durasi Melebihi Batas',
                            text: `Durasi peminjaman tidak boleh melebihi ${maxLoanDaysSetting} hari (rencana Anda: ${diffDays.toFixed(1)} hari).`,
                        });
                        return;
                    }
                }

                const formData = $(this).serialize();
                const submitBtn = $('#btnSubmitPeminjaman');
                submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Menyimpan...');

                $.ajax({
                    url: "{{ route('peminjaman-alat.store') }}",
                    type: "POST",
                    data: formData,
                    success: function(res) {
                        submitBtn.prop('disabled', false).html('<i class="bi bi-send me-1"></i>Kirim Pengajuan ke PLP');
                        bootstrap.Modal.getOrCreateInstance(document.getElementById('addPeminjamanAlatModal')).hide();
                        $('#addPeminjamanAlatForm')[0].reset();
                        $('#filterInventarisInput').val('');
                        $('#alatLabContextBox').addClass('d-none');
                        $('#tbodyItems').empty();
                        currentLabItems = [];
                        rowIndex = 0;
                        updateAlatItemCounter();
                        updateAlatDurationBadge();
                        table.ajax.reload(null, false);

                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil Diajukan!',
                            text: res.message || 'Peminjaman alat berhasil dikirim.',
                        });
                    },
                    error: function(xhr) {
                        submitBtn.prop('disabled', false).html('<i class="bi bi-send me-1"></i>Kirim Pengajuan ke PLP');
                        const res = xhr.responseJSON;

                        if (xhr.status === 422) {
                            if (res && res.errors) {
                                if (res.errors.lab_id) $('#labIdError').text(res.errors.lab_id[0]);
                                if (res.errors.keperluan) $('#keperluanError').text(res.errors.keperluan[0]);
                                if (res.errors.waktu_pinjam) $('#waktuPinjamError').text(res.errors.waktu_pinjam[0]);
                                if (res.errors.rencana_kembali) $('#rencanaKembaliError').text(res.errors.rencana_kembali[0]);
                            }
                            Swal.fire({
                                icon: 'warning',
                                title: 'Periksa Formulir',
                                text: res?.message || 'Harap periksa kembali isian formulir Anda.',
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: res?.message || 'Terjadi kesalahan sistem.',
                            });
                        }
                    }
                });
            });

            // Detail Modal
            $(document).on('click', '.detailBtn', function() {
                const id = $(this).data('id');
                const btn = $(this);
                btn.prop('disabled', true);

                $.ajax({
                    url: "{{ url('peminjaman-alat') }}/" + encodeURIComponent(id),
                    type: "GET",
                    success: function(res) {
                        btn.prop('disabled', false);
                        if (!res.success) return;
                        const data = res.data;

                        $('#dKode').text(data.kode_peminjaman || '-');
                        $('#dStatus').html(data.status_badge || '-');
                        $('#dNamaMahasiswa').text(data.mahasiswa_nama || '-');
                        $('#dNrpProdi').text(`${data.mahasiswa_nrp || '-'} · ${data.mahasiswa_prodi || '-'}`);
                        $('#dLab').text(data.lab_nama || '-');
                        $('#dKeperluan').text(data.keperluan || '-');
                        $('#dWaktuPinjam').text(data.waktu_pinjam || '-');
                        $('#dRencanaKembali').text(data.rencana_kembali || '-');
                        $('#dPlp').text(data.plp_nama || '-');

                        if (data.tgl_ttd_plp && data.tgl_ttd_plp !== '-') {
                            $('#dWaktuDisetujui').text(data.tgl_ttd_plp);
                            $('#rowWaktuDisetujui').removeClass('d-none').addClass('d-block');
                        } else {
                            $('#rowWaktuDisetujui').addClass('d-none').removeClass('d-block');
                        }

                        if (data.status === 'ditolak' && data.catatan_penolakan && data.catatan_penolakan !== '-') {
                            $('#dCatatanTolak').text(data.catatan_penolakan);
                            $('#rowCatatanTolak').removeClass('d-none');
                        } else {
                            $('#rowCatatanTolak').addClass('d-none');
                        }

                        if (data.status === 'dibatalkan' && data.alasan_batal && data.alasan_batal !== '-') {
                            $('#dAlasanBatal').text(data.alasan_batal);
                            $('#rowAlasanBatal').removeClass('d-none');
                        } else {
                            $('#rowAlasanBatal').addClass('d-none');
                        }

                        if (data.waktu_kembali && data.waktu_kembali !== '-') {
                            $('#dWaktuKembali').text(`${data.waktu_kembali} (${data.kondisi_kembali_catatan || '-'})`);
                            $('#rowWaktuKembali').removeClass('d-none');
                        } else {
                            $('#rowWaktuKembali').addClass('d-none');
                        }

                        let itemsHtml = '';
                        data.items.forEach((item, idx) => {
                            const badgeSumber = item.is_manual
                                ? '<span class="loan-badge is-warning"><i class="bi bi-pencil-square"></i> Manual</span>'
                                : '<span class="loan-badge is-success"><i class="bi bi-box-seam"></i> Inventaris DIR</span>';
                            const spekText = item.keterangan !== '-' ? item.keterangan : (item.spesifikasi !== '-' ? item.spesifikasi : '-');

                            itemsHtml += `
                                <tr>
                                    <td class="text-center d-none d-md-table-cell">${idx + 1}</td>
                                    <td class="fw-semibold loan-col-list" data-label="Nama Alat">${escapeHtml(item.nama_alat)}</td>
                                    <td data-label="Kode / NUP">${escapeHtml(item.kode_barang)} / ${escapeHtml(item.nup)}</td>
                                    <td data-label="Ruang / Lab">${escapeHtml(item.lokasi_lab)}</td>
                                    <td class="text-center" data-label="Jumlah">${Number(item.jumlah) || 0}</td>
                                    <td data-label="Satuan">${escapeHtml(item.satuan)}</td>
                                    <td class="loan-col-list" data-label="Keterangan"><small>${escapeHtml(spekText)}</small></td>
                                    <td class="text-center" data-label="Sumber">${badgeSumber}</td>
                                </tr>
                            `;
                        });
                        $('#detailItemsBody').html(itemsHtml);

                        if (['disetujui', 'sedang_dipinjam', 'selesai'].includes(data.status)) {
                            $('#btnCetakModal').attr('href', "{{ url('peminjaman-alat/cetak') }}/" + encodeURIComponent(data.id)).show();
                        } else {
                            $('#btnCetakModal').hide();
                        }

                        bootstrap.Modal.getOrCreateInstance(document.getElementById('detailModal')).show();
                    },
                    error: function(xhr) {
                        btn.prop('disabled', false);
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal Memuat Detail',
                            text: xhr.responseJSON?.message || 'Tidak dapat memuat detail peminjaman (Error: ' + xhr.status + ').'
                        });
                    }
                });
            });

            // Pembatalan Peminjaman oleh Mahasiswa
            $(document).on('click', '.cancelBtn', function() {
                const id = $(this).data('id');

                Swal.fire({
                    title: 'Batalkan Peminjaman Alat?',
                    text: 'Pengajuan peminjaman alat ini akan dibatalkan.',
                    icon: 'warning',
                    input: 'text',
                    inputPlaceholder: 'Tuliskan alasan pembatalan (opsional)...',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Batalkan',
                    cancelButtonText: 'Tutup'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "{{ url('peminjaman-alat') }}/" + encodeURIComponent(id) + "/cancel",
                            type: "PATCH",
                            data: {
                                _token: "{{ csrf_token() }}",
                                alasan: result.value || 'Dibatalkan oleh mahasiswa.'
                            },
                            success: function(res) {
                                Swal.fire('Dibatalkan!', res.message, 'success');
                                table.ajax.reload(null, false);
                            },
                            error: function(xhr) {
                                Swal.fire('Gagal', xhr.responseJSON?.message || 'Terjadi kesalahan.', 'error');
                            }
                        });
                    }
                });
            });
        });
    </script>
@endsection
