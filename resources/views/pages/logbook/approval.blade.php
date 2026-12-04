@extends('layouts.app')

@section('styles')
    @include('pages.partials.mahasiswa-loan-styles')
@endsection

@section('content')
    @php
        $isAdminUser = (bool) ($isAdmin ?? ($user->role?->slug === 'admin'));
        $hasApprovedTtd = $user->hasApprovedSignature();
        $sigStatus = $user->signature_status ?? 'none';
        $hasSigFile = !empty($user->signature_path);
        $canApproveLogbook = $isAdminUser || $hasApprovedTtd;

        $statsData = array_merge([
            'pending' => $pendingPertemuans->count(),
            'approved' => 0,
            'rejected' => 0,
        ], $stats ?? []);

        $isAutoActive = ($globalAutoRule && $globalAutoRule->is_enabled)
            || $plpAutoRules->contains(fn ($r) => (bool) $r->is_enabled);
        $todayDateStr = now('Asia/Jakarta')->toDateString();
    @endphp

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 mb-3" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-3" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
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

    {{-- Banner Status TTD Digital Dosen --}}
    @if (!$isAdminUser && !$hasApprovedTtd)
        <div class="loan-guardrail {{ $sigStatus === 'rejected' ? 'is-danger' : '' }} mb-3 d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-2 gap-md-3">
            <div class="d-flex align-items-start gap-2">
                <i class="bi {{ $sigStatus === 'rejected' ? 'bi-x-circle-fill text-danger' : ($sigStatus === 'pending' && $hasSigFile ? 'bi-hourglass-split text-warning' : 'bi-exclamation-triangle-fill text-warning') }} fs-5 flex-shrink-0 mt-1 mt-md-0"></i>
                <div>
                    <div class="loan-guardrail-title">
                        TTD Digital Belum Siap ({{ $user->signature_status_label }})
                    </div>
                    <div class="loan-guardrail-desc">
                        Anda wajib memiliki tanda tangan digital yang terverifikasi Admin untuk menyetujui logbook atau mengaktifkan Auto-Approve.
                    </div>
                </div>
            </div>
            <a href="{{ route('profile.index') }}#ttd" class="btn {{ $sigStatus === 'rejected' ? 'btn-danger' : 'btn-warning' }} btn-sm fw-semibold rounded-pill px-3 text-nowrap">
                <i class="bi bi-person-badge me-1"></i>Kelola TTD di Profil
            </a>
        </div>
    @endif

    {{-- 4 Summary KPI Cards --}}
    <div class="row row-cols-2 row-cols-lg-4 g-2 g-sm-3 mb-3">
        <div class="col">
            <div class="loan-stat-card d-flex align-items-center justify-content-between gap-2">
                <div class="loan-stat-body min-w-0">
                    <div class="loan-stat-value">{{ $statsData['pending'] }}</div>
                    <div class="loan-stat-label text-truncate">Menunggu TTD</div>
                </div>
                <div class="loan-stat-icon icon-bg-amber">
                    <i class="bi bi-pen-fill"></i>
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
                    <div class="loan-stat-value">{{ $statsData['rejected'] }}</div>
                    <div class="loan-stat-label text-truncate">Perlu Revisi / Ditolak</div>
                </div>
                <div class="loan-stat-icon icon-bg-red">
                    <i class="bi bi-x-circle-fill"></i>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="loan-stat-card d-flex align-items-center justify-content-between gap-2">
                <div class="loan-stat-body min-w-0">
                    <div class="loan-stat-value">{{ $isAdminUser ? 'Admin' : ($isAutoActive ? 'Aktif' : 'Manual') }}</div>
                    <div class="loan-stat-label text-truncate">Mode Auto-Approve</div>
                </div>
                <div class="loan-stat-icon {{ $isAutoActive ? 'icon-bg-teal' : 'icon-bg-indigo' }}">
                    <i class="bi bi-lightning-charge-fill"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Panel --}}
    <section class="section">
        <div class="card loan-panel">
            <div class="card-header px-3 px-sm-4 py-3">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
                    <div class="d-flex align-items-center gap-2 gap-sm-3">
                        <div class="loan-icon-box icon-bg-indigo">
                            <i class="bi bi-journal-check"></i>
                        </div>
                        <div>
                            <h5 class="loan-section-title">Approval Logbook Praktikum</h5>
                            <p class="loan-section-sub">Tinjau logbook pertemuan praktikum (FM. LAB-02) yang diajukan PLP sebelum membubuhkan TTD digital.</p>
                        </div>
                    </div>
                </div>

                {{-- Scrollable Pill Tabs --}}
                <div class="scroll-cue-wrapper mt-3">
                    <div class="scroll-cue-list loan-filter-pills nav" role="tablist">
                        <button class="loan-filter-pill {{ $activeTab === 'pending' ? 'active' : '' }}"
                            data-bs-toggle="tab" data-bs-target="#tabPending" type="button" role="tab">
                            <i class="bi bi-hourglass-split me-1"></i>Menunggu TTD ({{ $pendingPertemuans->count() }})
                        </button>
                        <button class="loan-filter-pill {{ $activeTab === 'riwayat' ? 'active' : '' }}"
                            data-bs-toggle="tab" data-bs-target="#tabRiwayat" type="button" role="tab">
                            <i class="bi bi-clock-history me-1"></i>Riwayat Approval ({{ $historyPertemuans->count() }})
                        </button>
                        @if (!$isAdminUser)
                            <button class="loan-filter-pill {{ $activeTab === 'auto' ? 'active' : '' }}"
                                data-bs-toggle="tab" data-bs-target="#tabAutoApprove" type="button" role="tab">
                                <i class="bi bi-lightning-charge me-1"></i>Pengaturan Auto-Approve
                                @if ($isAutoActive)
                                    <span class="badge bg-info text-dark rounded-pill ms-1" style="font-size: 0.65rem;">ON</span>
                                @endif
                            </button>
                        @endif
                    </div>
                    <span class="scroll-cue-chevron" aria-hidden="true"><i class="bi bi-chevron-right"></i></span>
                </div>
            </div>

            <div class="card-body px-3 px-sm-4 py-3">
                <div class="tab-content">
                    {{-- TAB 1: MENUNGGU TTD --}}
                    <div class="tab-pane fade {{ $activeTab === 'pending' ? 'show active' : '' }}" id="tabPending" role="tabpanel">
                        @if ($pendingPertemuans->isEmpty())
                            <div class="text-center py-5 px-3">
                                <div class="loan-icon-box icon-bg-green mx-auto mb-3" style="width: 56px; height: 56px; font-size: 1.5rem; border-radius: 16px;">
                                    <i class="bi bi-check2-all"></i>
                                </div>
                                <h6 class="fw-bold mb-1">Antrean Logbook Kosong</h6>
                                <p class="text-muted small mb-0">Tidak ada logbook praktikum yang menunggu tanda tangan Anda saat ini.</p>
                            </div>
                        @else
                            <form method="POST" action="{{ route('logbook.approval.bulk-approve') }}" id="bulkApproveForm">
                                @csrf
                                <div class="logbook-bulk-bar d-flex justify-content-between align-items-center mb-3">
                                    <div class="form-check mb-0">
                                        <input type="checkbox" class="form-check-input" id="checkAllPending" @disabled(!$canApproveLogbook)>
                                        <label class="form-check-label fw-semibold small" for="checkAllPending">Pilih Semua ({{ $pendingPertemuans->count() }})</label>
                                    </div>
                                    <button type="submit" class="btn btn-success btn-sm rounded-pill px-3 fw-semibold" id="btnBulkApprove" disabled>
                                        <span class="spinner-border spinner-border-sm d-none me-1" role="status"></span>
                                        <i class="bi bi-check2-circle me-1"></i>Setujui &amp; TTD Terpilih (<span id="bulkApproveCount">0</span>)
                                    </button>
                                </div>

                                <div class="d-flex flex-column gap-3">
                                    @foreach ($pendingPertemuans as $item)
                                        @php
                                            $mhsInfo = $item->effective_mahasiswa;
                                        @endphp
                                        <div class="logbook-review-card">
                                            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-start gap-3">
                                                <div class="d-flex align-items-start gap-2 min-w-0">
                                                    <input type="checkbox" name="pertemuan_ids[]" value="{{ $item->id }}"
                                                        class="form-check-input pending-checkbox mt-1 flex-shrink-0" @disabled(!$canApproveLogbook)>
                                                    <div class="min-w-0">
                                                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                                            <span class="loan-badge is-primary">Minggu ke-{{ $item->minggu_ke }}</span>
                                                            <span class="fw-bold">{{ $item->logbook->nama_mk }} ({{ $item->logbook->kelas }})</span>
                                                        </div>
                                                        <div class="fw-semibold text-primary mb-1" style="font-size: 0.92rem;">
                                                            {{ $item->judul_praktikum }}
                                                        </div>
                                                        <div class="d-flex flex-wrap column-gap-2 row-gap-1 small text-muted">
                                                            <span><i class="bi bi-building me-1"></i>Lab: <strong>{{ $item->logbook->lab->kode_lab ?? '-' }}</strong></span>
                                                            <span>&bull; PLP: <strong>{{ $item->logbook->plp->nama_asli ?? '-' }}</strong></span>
                                                            @if ($isAdminUser)
                                                                <span>&bull; Dosen: <strong>{{ $item->logbook->dosen?->full_name ?: ($item->logbook->dosen?->nama_asli ?? '-') }}</strong></span>
                                                            @endif
                                                            <span>&bull; {{ $item->tanggal_pelaksanaan->translatedFormat('d M Y') }} ({{ $item->jam_pelaksanaan }})</span>
                                                        </div>
                                                        <div class="mt-2 d-flex flex-wrap align-items-center gap-2 small">
                                                            @if (!empty($mhsInfo['ttd_path']))
                                                                <span class="loan-badge is-success">
                                                                    <i class="bi bi-person-check-fill"></i>TTD Perwakilan: {{ $mhsInfo['display'] ?: 'Sudah Ada' }}
                                                                </span>
                                                            @else
                                                                <span class="loan-badge is-warning">
                                                                    <i class="bi bi-exclamation-circle"></i>TTD Perwakilan Mahasiswa Belum Ada
                                                                </span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="logbook-card-actions d-flex flex-wrap gap-2 flex-shrink-0">
                                                    <a href="{{ route('logbook.export-pdf', [$item->logbook_praktikum_id, 'pertemuan_id' => $item->id]) }}" target="_blank"
                                                        class="btn btn-sm btn-outline-secondary loan-action-btn">
                                                        <i class="bi bi-file-earmark-pdf"></i><span>Preview PDF</span>
                                                    </a>
                                                    <button type="button" class="btn btn-sm btn-success loan-action-btn btn-single-approve"
                                                        data-url="{{ route('logbook.approval.approve', $item->id) }}"
                                                        data-title="{{ $item->logbook->nama_mk }} (Minggu ke-{{ $item->minggu_ke }})"
                                                        @disabled(!$canApproveLogbook)>
                                                        <i class="bi bi-pen"></i><span>Setuju &amp; TTD</span>
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-outline-danger loan-action-btn btn-open-reject"
                                                        data-url="{{ route('logbook.approval.reject', $item->id) }}"
                                                        data-title="{{ $item->logbook->nama_mk }} (Minggu ke-{{ $item->minggu_ke }})">
                                                        <i class="bi bi-x-circle"></i><span>Tolak</span>
                                                    </button>
                                                </div>
                                            </div>

                                            <div class="row g-2 mt-3 small">
                                                <div class="col-md-4">
                                                    <div class="logbook-section-box">
                                                        <strong class="d-block mb-1">A. Peminjaman Alat:</strong>
                                                        @if ($item->hasPeralatan())
                                                            <ul class="mb-0 ps-3">
                                                                @foreach ($item->peralatan as $alat)
                                                                    <li>{{ $alat['nama_alat'] ?? '-' }} ({{ $alat['jumlah'] ?? '1' }}, {{ $alat['kondisi'] ?? 'Baik' }})</li>
                                                                @endforeach
                                                            </ul>
                                                        @else
                                                            <span class="text-muted">Tidak ada peminjaman alat</span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="logbook-section-box">
                                                        <strong class="d-block mb-1">B. Aktivitas:</strong>
                                                        @if (!empty($item->aktivitas))
                                                            <ol class="mb-0 ps-3">
                                                                @foreach ($item->aktivitas as $act)
                                                                    <li>{{ $act }}</li>
                                                                @endforeach
                                                            </ol>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="logbook-section-box">
                                                        <strong class="d-block mb-1">C. Permasalahan:</strong>
                                                        @if (!empty($item->permasalahan))
                                                            <ul class="mb-0 ps-3">
                                                                @foreach ($item->permasalahan as $pr)
                                                                    <li>{{ $pr['masalah'] ?? '-' }} &rarr; <em>{{ $pr['solusi'] ?? '-' }}</em></li>
                                                                @endforeach
                                                            </ul>
                                                        @else
                                                            <span class="text-muted">Tidak ada kendala</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </form>
                        @endif
                    </div>

                    {{-- TAB 2: RIWAYAT APPROVAL --}}
                    <div class="tab-pane fade {{ $activeTab === 'riwayat' ? 'show active' : '' }}" id="tabRiwayat" role="tabpanel">
                        @if ($historyPertemuans->isEmpty())
                            <div class="text-center py-5 px-3">
                                <div class="loan-icon-box icon-bg-indigo mx-auto mb-3" style="width: 56px; height: 56px; font-size: 1.5rem; border-radius: 16px;">
                                    <i class="bi bi-clock-history"></i>
                                </div>
                                <h6 class="fw-bold mb-1">Belum Ada Riwayat Approval</h6>
                                <p class="text-muted small mb-0">Logbook praktikum yang telah disetujui atau ditolak akan muncul di sini.</p>
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-hover loan-table loan-mobile-cards align-middle mb-0 w-100">
                                    <thead>
                                        <tr>
                                            <th>MK &amp; Pertemuan</th>
                                            <th>PLP &amp; Lab</th>
                                            <th>Tanggal Pelaksanaan</th>
                                            <th>Status</th>
                                            <th class="text-end">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($historyPertemuans as $h)
                                            <tr>
                                                <td data-label="MK &amp; Pertemuan" class="loan-col-list">
                                                    <div class="fw-bold">{{ $h->logbook->nama_mk }} ({{ $h->logbook->kelas }})</div>
                                                    <small class="text-muted">Minggu ke-{{ $h->minggu_ke }}: {{ $h->judul_praktikum }}</small>
                                                </td>
                                                <td data-label="PLP &amp; Lab">
                                                    <div>{{ $h->logbook->plp->nama_asli ?? '-' }}</div>
                                                    <small class="text-muted">{{ $h->logbook->lab->kode_lab ?? '-' }}</small>
                                                </td>
                                                <td data-label="Pelaksanaan" class="text-nowrap">{{ $h->tanggal_pelaksanaan->translatedFormat('d M Y') }}</td>
                                                <td data-label="Status">
                                                    @php
                                                        $histBadgeClass = match ($h->status) {
                                                            \App\Models\LogbookPertemuan::STATUS_APPROVED => $h->approval_mode === 'auto' ? 'is-info' : 'is-success',
                                                            \App\Models\LogbookPertemuan::STATUS_REJECTED => 'is-danger',
                                                            default => 'is-secondary',
                                                        };
                                                    @endphp
                                                    <span class="loan-badge {{ $histBadgeClass }}">{{ $h->status_label }}</span>
                                                    @if ($h->approved_at)
                                                        <small class="text-muted d-block mt-1">{{ $h->approved_at->format('d/m/Y H:i') }}</small>
                                                    @elseif ($h->rejection_note)
                                                        <small class="text-danger d-block mt-1">{{ $h->rejection_note }}</small>
                                                    @endif
                                                </td>
                                                <td data-label="Aksi" class="text-end text-nowrap loan-col-action">
                                                    <div class="loan-action-group">
                                                        <a href="{{ route('logbook.export-pdf', [$h->logbook_praktikum_id, 'pertemuan_id' => $h->id]) }}" target="_blank"
                                                            class="btn btn-sm btn-outline-danger loan-action-btn" title="Cetak PDF">
                                                            <i class="bi bi-file-earmark-pdf"></i><span>PDF</span>
                                                        </a>
                                                        @if ($h->status === \App\Models\LogbookPertemuan::STATUS_APPROVED)
                                                            <button type="button" class="btn btn-sm btn-outline-warning loan-action-btn btn-open-revoke"
                                                                data-url="{{ route('logbook.approval.revoke', $h->id) }}"
                                                                data-title="{{ $h->logbook->nama_mk }} (Minggu ke-{{ $h->minggu_ke }})">
                                                                <i class="bi bi-arrow-counterclockwise"></i><span>Batalkan TTD</span>
                                                            </button>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>

                    {{-- TAB 3: PENGATURAN AUTO-APPROVE ATAS IZIN DOSEN --}}
                    @if (!$isAdminUser)
                        <div class="tab-pane fade {{ $activeTab === 'auto' ? 'show active' : '' }}" id="tabAutoApprove" role="tabpanel">
                            <div class="row g-3 g-md-4">
                                <div class="col-lg-6">
                                    <form method="POST" action="{{ route('logbook.approval.auto-approve.save') }}" class="logbook-auto-card">
                                        @csrf
                                        <h6 class="fw-bold mb-1"><i class="bi bi-globe me-1 text-primary"></i>Izin Auto-Approve Global (Semua PLP)</h6>
                                        <p class="text-muted small mb-3">
                                            Jika diaktifkan, setiap logbook praktikum yang menunjuk Anda sebagai Dosen Pengampu akan otomatis disetujui &amp; dibubuhi TTD digital Anda. Sistem tetap mengirim notifikasi dan menyediakan tombol <strong>Batalkan TTD</strong>.
                                        </p>

                                        <div class="form-check form-switch mb-3">
                                            <input class="form-check-input" type="checkbox" name="is_enabled" id="globalAutoEnabled" value="1"
                                                @checked($globalAutoRule && $globalAutoRule->is_enabled)>
                                            <label class="form-check-label fw-bold" for="globalAutoEnabled">Aktifkan Auto-Approve Logbook</label>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold">Berlaku Sampai Tanggal (Opsional)</label>
                                            <input type="date" name="valid_until" class="form-control form-control-sm"
                                                min="{{ $todayDateStr }}"
                                                value="{{ $globalAutoRule?->valid_until?->format('Y-m-d') }}">
                                            <small class="text-muted">Kosongkan jika berlaku terus sampai Anda matikan.</small>
                                        </div>

                                        <div class="form-check mb-3">
                                            <input class="form-check-input" type="checkbox" name="consent" id="globalConsent" value="1"
                                                @checked($globalAutoRule && $globalAutoRule->is_enabled && $globalAutoRule->consented_at)>
                                            <label class="form-check-label small" for="globalConsent">
                                                Saya selaku Dosen Pengampu memberikan izin resmi kepada SIMLAB untuk membubuhkan tanda tangan digital saya secara otomatis pada pengajuan logbook praktikum atas nama saya.
                                            </label>
                                        </div>

                                        @if ($globalAutoRule && $globalAutoRule->consented_at)
                                            <div class="small text-muted mb-3">
                                                <i class="bi bi-clock-history me-1"></i>Persetujuan tercatat: {{ $globalAutoRule->consented_at->format('d M Y H:i') }}
                                            </div>
                                        @endif

                                        <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold" @disabled(!$hasApprovedTtd)>
                                            <i class="bi bi-save me-1"></i>Simpan Pengaturan Global
                                        </button>
                                    </form>
                                </div>

                                <div class="col-lg-6">
                                    <div class="logbook-auto-card">
                                        <h6 class="fw-bold mb-1"><i class="bi bi-person-lines-fill me-1 text-primary"></i>Aturan Khusus Per PLP (Opsional)</h6>
                                        <p class="text-muted small mb-3">Gunakan ini jika Anda hanya ingin mengizinkan Auto-Approve untuk PLP tertentu saja.</p>

                                        <form method="POST" action="{{ route('logbook.approval.auto-approve.save') }}" class="row g-2 align-items-end mb-3">
                                            @csrf
                                            <input type="hidden" name="is_enabled" value="1">
                                            <div class="col-md-6">
                                                <label class="form-label small fw-semibold mb-1">Pilih PLP</label>
                                                <select name="plp_id" class="form-select form-select-sm" required>
                                                    <option value="">-- Pilih PLP --</option>
                                                    @foreach ($plps as $plp)
                                                        <option value="{{ $plp->id }}">{{ $plp->nama_asli }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label small fw-semibold mb-1">Berlaku Sampai (Opsional)</label>
                                                <input type="date" name="valid_until" class="form-control form-control-sm" min="{{ $todayDateStr }}">
                                            </div>
                                            <div class="col-12">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="consent" id="plpConsent" value="1" required>
                                                    <label class="form-check-label small" for="plpConsent">
                                                        Saya menyetujui izin Auto-Approve TTD digital untuk PLP terpilih.
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <button type="submit" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold" @disabled(!$hasApprovedTtd)>
                                                    <i class="bi bi-plus-lg me-1"></i>Tambah Izin Per PLP
                                                </button>
                                            </div>
                                        </form>

                                        @if ($plpAutoRules->isNotEmpty())
                                            <ul class="list-group list-group-flush">
                                                @foreach ($plpAutoRules as $rule)
                                                    <li class="list-group-item bg-transparent px-0 d-flex justify-content-between align-items-center">
                                                        <div>
                                                            <div class="fw-semibold small">{{ $rule->plp->nama_asli ?? '-' }}</div>
                                                            <small class="text-muted">
                                                                Status: {{ $rule->is_enabled ? 'Aktif' : 'Nonaktif' }}
                                                                @if ($rule->valid_until)
                                                                    &bull; s/d {{ $rule->valid_until->format('d M Y') }}
                                                                @endif
                                                            </small>
                                                        </div>
                                                        <form method="POST" action="{{ route('logbook.approval.auto-approve.destroy', $rule->id) }}" class="form-delete-auto-rule"
                                                            data-plp="{{ $rule->plp->nama_asli ?? 'PLP ini' }}">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-3" title="Hapus Aturan">
                                                                <i class="bi bi-trash"></i>
                                                            </button>
                                                        </form>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <form method="POST" id="singleApproveForm" class="d-none">@csrf</form>

    {{-- Modal Tolak dengan Catatan --}}
    <div class="modal fade loan-modal" id="rejectModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <form method="POST" id="rejectForm" class="modal-content">
                @csrf
                <div class="modal-header">
                    <div class="d-flex align-items-center gap-2">
                        <span class="loan-heading-icon icon-bg-red">
                            <i class="bi bi-x-circle-fill"></i>
                        </span>
                        <div class="min-w-0">
                            <h5 class="modal-title fw-bold mb-0 text-truncate" style="font-size: 1rem;">Tolak Logbook — <span id="rejectTitle"></span></h5>
                            <small class="text-muted d-none d-sm-block">Berikan catatan perbaikan untuk PLP pengelola.</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body px-3 px-sm-4 py-3">
                    <label class="form-label fw-semibold small">Catatan Revisi untuk PLP <span class="text-danger">*</span></label>
                    <textarea name="rejection_note" class="form-control" rows="3" maxlength="500" placeholder="Jelaskan bagian yang perlu diperbaiki..." required></textarea>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger btn-sm rounded-pill px-4 fw-semibold">
                        <i class="bi bi-arrow-return-left me-1"></i>Kembalikan untuk Revisi
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Revoke / Batalkan TTD --}}
    <div class="modal fade loan-modal" id="revokeModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <form method="POST" id="revokeForm" class="modal-content">
                @csrf
                <div class="modal-header">
                    <div class="d-flex align-items-center gap-2">
                        <span class="loan-heading-icon icon-bg-amber">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </span>
                        <div class="min-w-0">
                            <h5 class="modal-title fw-bold mb-0 text-truncate" style="font-size: 1rem;">Batalkan TTD — <span id="revokeTitle"></span></h5>
                            <small class="text-muted d-none d-sm-block">Mencabut pengesahan TTD digital Anda pada pertemuan ini.</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body px-3 px-sm-4 py-3">
                    <p class="small text-muted mb-2">Pembatalan akan mencabut pengesahan TTD digital Anda pada pertemuan ini dan mengembalikan logbook ke PLP untuk direvisi.</p>
                    <label class="form-label fw-semibold small">Alasan Pembatalan <span class="text-danger">*</span></label>
                    <textarea name="revoked_reason" class="form-control" rows="3" maxlength="500" placeholder="Tuliskan alasan pembatalan..." required></textarea>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning text-dark btn-sm rounded-pill px-4 fw-semibold">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>Batalkan TTD Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            const canApproveLogbook = {{ $canApproveLogbook ? 'true' : 'false' }};
            let confirmedBulkSubmit = false;

            function syncApproveCount() {
                const count = $('.pending-checkbox:checked').length;
                $('#bulkApproveCount').text(count);
                $('#btnBulkApprove').prop('disabled', !canApproveLogbook || count === 0);
            }

            $('#checkAllPending').on('change', function() {
                $('.pending-checkbox:not(:disabled)').prop('checked', $(this).is(':checked'));
                syncApproveCount();
            });

            $(document).on('change', '.pending-checkbox', syncApproveCount);

            // Konfirmasi sebelum Bulk Approve + cegah double-submit
            $('#bulkApproveForm').on('submit', function(e) {
                if (confirmedBulkSubmit) {
                    return true;
                }
                e.preventDefault();

                const count = $('.pending-checkbox:checked').length;
                if (!canApproveLogbook || count === 0) return;

                const formEl = this;
                Swal.fire({
                    title: 'Setujui & TTD Terpilih?',
                    text: `Anda akan menandatangani dan mengesahkan ${count} entri logbook praktikum sekaligus.`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#10b981',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Setujui Semua',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        confirmedBulkSubmit = true;
                        const $btn = $('#btnBulkApprove');
                        $btn.prop('disabled', true);
                        $btn.find('.spinner-border').removeClass('d-none');
                        formEl.submit();
                    }
                });
            });

            // Konfirmasi sebelum Single Approve + cegah double-submit
            $(document).on('click', '.btn-single-approve', function() {
                if (!canApproveLogbook) return;
                const $btn = $(this);
                const targetUrl = $btn.data('url');
                const title = $btn.data('title') || 'logbook ini';

                Swal.fire({
                    title: 'Setujui & Bubuhkan TTD?',
                    text: `Sahkan logbook ${title} dengan TTD digital Anda?`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#10b981',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Setuju & TTD',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Memproses...');
                        $('#singleApproveForm').attr('action', targetUrl).submit();
                    }
                });
            });

            // Konfirmasi hapus aturan Auto-Approve per PLP
            $(document).on('submit', '.form-delete-auto-rule', function(e) {
                const formEl = this;
                if ($(formEl).data('confirmed')) {
                    return true;
                }
                e.preventDefault();
                const plpName = $(formEl).data('plp') || 'PLP ini';

                Swal.fire({
                    title: 'Hapus Aturan Auto-Approve?',
                    text: `Izin Auto-Approve khusus untuk ${plpName} akan dihapus.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $(formEl).data('confirmed', true);
                        formEl.submit();
                    }
                });
            });

            $(document).on('click', '.btn-open-reject', function() {
                $('#rejectForm').attr('action', $(this).data('url'));
                $('#rejectTitle').text($(this).data('title') || '');
                $('#rejectForm textarea[name="rejection_note"]').val('');
                bootstrap.Modal.getOrCreateInstance(document.getElementById('rejectModal')).show();
            });

            $(document).on('click', '.btn-open-revoke', function() {
                $('#revokeForm').attr('action', $(this).data('url'));
                $('#revokeTitle').text($(this).data('title') || '');
                $('#revokeForm textarea[name="revoked_reason"]').val('');
                bootstrap.Modal.getOrCreateInstance(document.getElementById('revokeModal')).show();
            });
        });
    </script>
@endsection
