{{-- Tab Upload & Status Verifikasi TTD Digital --}}
@php
    $sigStatus = $user->signature_status ?? 'none';
@endphp

{{-- Banner Status TTD Dinamis --}}
<div id="signatureStatusBanner">
    @if ($sigStatus === 'rejected' && $user->signature_rejection_note)
        <div class="loan-guardrail is-danger mb-3">
            <div class="d-flex align-items-start gap-2">
                <i class="bi bi-x-circle-fill text-danger fs-5 flex-shrink-0"></i>
                <div>
                    <div class="loan-guardrail-title">Tanda Tangan Ditolak Admin</div>
                    <div class="loan-guardrail-desc">
                        Alasan: <strong>{{ $user->signature_rejection_note }}</strong>. Silakan unggah ulang tanda tangan sesuai petunjuk di bawah ini.
                    </div>
                </div>
            </div>
        </div>
    @elseif ($sigStatus === 'pending')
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
    @elseif ($sigStatus === 'approved')
        <div class="loan-guardrail is-success mb-3">
            <div class="d-flex align-items-start gap-2">
                <i class="bi bi-patch-check-fill text-success fs-5 flex-shrink-0"></i>
                <div>
                    <div class="loan-guardrail-title">Tanda Tangan Siap Digunakan</div>
                    <div class="loan-guardrail-desc">
                        Tanda tangan digital Anda telah disetujui Admin dan aktif untuk pengajuan maupun persetujuan peminjaman &amp; logbook laboratorium.
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="loan-guardrail mb-3">
            <div class="d-flex align-items-start gap-2">
                <i class="bi bi-exclamation-triangle-fill text-warning fs-5 flex-shrink-0"></i>
                <div>
                    <div class="loan-guardrail-title">Tanda Tangan Digital Belum Diunggah</div>
                    <div class="loan-guardrail-desc">
                        Unggah gambar tanda tangan digital Anda untuk mengaktifkan pengajuan atau persetujuan dokumen di SIMLAB.
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<div class="row g-3 mb-3">
    {{-- Kolom Kiri: Pratinjau Kanvas Putih --}}
    <div class="col-12 col-lg-5">
        <div class="profile-subpanel h-100 d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <h6 class="fw-bold mb-0">Pratinjau TTD Anda</h6>
                    @php
                        $sigBadgeLoanClass = match ($sigStatus) {
                            'approved' => 'is-success',
                            'pending' => 'is-warning',
                            'rejected' => 'is-danger',
                            default => 'is-secondary',
                        };
                    @endphp
                    <span class="loan-badge {{ $sigBadgeLoanClass }}" id="signatureStatusBadge">
                        <i class="bi bi-shield-check"></i>{{ $user->signature_status_label }}
                    </span>
                </div>

                <div class="profile-sig-canvas">
                    <img id="signaturePreview" src="{{ $user->signature_url }}" alt="Pratinjau Tanda Tangan">
                </div>
            </div>

            <small class="text-muted d-block text-center mt-2">
                Tampilan tanda tangan di atas kanvas kertas putih surat resmi.
            </small>
        </div>
    </div>

    {{-- Kolom Kanan: Form Unggah TTD --}}
    <div class="col-12 col-lg-7">
        <div class="profile-subpanel h-100">
            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="loan-icon-box icon-bg-indigo" style="width: 34px; height: 34px; font-size: 0.95rem; border-radius: 10px;">
                    <i class="bi bi-cloud-arrow-up-fill"></i>
                </span>
                <div>
                    <h6 class="fw-bold mb-0">Unggah Berkas Tanda Tangan</h6>
                    <small class="text-muted">Unggah ulang akan mereset status ke Menunggu Verifikasi Admin.</small>
                </div>
            </div>

            <form id="uploadTtdForm" class="signature-upload-form"
                action="{{ route('profile.upload_ttd', ['id' => Auth::id()]) }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="signature_path" class="form-label fw-semibold small mb-1">
                        Pilih File Tanda Tangan (PNG / JPG / JPEG, maks. 2MB) <span class="text-danger">*</span>
                    </label>
                    <input type="file" class="form-control" id="signature_path" name="signature_path"
                        accept=".png,.jpg,.jpeg" required>
                    <small class="text-muted d-block mt-1 d-none" id="signatureFileInfo"></small>
                </div>

                <button type="submit" id="btnUploadTtd" class="btn btn-primary rounded-pill px-4 fw-semibold w-100 w-sm-auto">
                    <i class="bi bi-upload me-1"></i>Unggah Tanda Tangan
                </button>
            </form>
        </div>
    </div>
</div>

{{-- Petunjuk Format Upload TTD --}}
<div class="profile-guide-box">
    <div class="row g-3 align-items-center">
        <div class="col-12 col-lg-8">
            <h6 class="fw-bold text-primary mb-2">
                <i class="bi bi-info-circle-fill me-1"></i>Petunjuk Pengunggahan Tanda Tangan Digital
            </h6>
            <ul class="mb-0 small ps-3 d-flex flex-column gap-1">
                <li><strong>Format PNG (Disarankan):</strong> Berlatar belakang <strong>transparan</strong> (hanya guratan tanda tangan bertinta gelap).</li>
                <li><strong>Format JPG / JPEG:</strong> Wajib berlatar belakang <strong>putih polos</strong>, tanpa bayangan atau noise kamera.</li>
                <li><strong>Tanpa Atribut Tambahan:</strong> Dilarang menyertakan watermark, stempel, tanggal manual, atau bingkai kotak.</li>
                <li><strong>Ukuran &amp; Proporsi:</strong> Maksimal <strong>2MB</strong>, potong bagian kosong atas-bawah secukupnya agar proporsional di surat PDF.</li>
            </ul>
        </div>
        <div class="col-12 col-lg-4 text-center">
            <div class="small fw-semibold text-muted mb-2">Contoh TTD yang Benar</div>
            <div class="profile-sig-canvas is-compact mx-auto">
                <img src="{{ asset('images/default/contoh_ttd.png') }}" alt="Contoh Tanda Tangan">
            </div>
        </div>
    </div>
</div>
