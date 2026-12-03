    <!-- 3. Interactive Stepper Timeline (Status Peminjaman Terkini) -->
    <div class="card stepper-card mhs-section">
        <div class="card-header pb-0 pt-3 px-3 px-sm-4 bg-transparent border-0 d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2">
            <div>
                <h5 class="mhs-section-heading mb-1 d-flex align-items-center gap-2">
                    <span class="mhs-heading-icon icon-bg-indigo">
                        <i class="bi bi-diagram-3-fill"></i>
                    </span>
                    <span>Status Alur Peminjaman Terkini</span>
                </h5>
                <p class="text-muted small mb-0">Lacak tahapan proses peminjaman ruang atau alat laboratorium Anda secara real-time.</p>
            </div>
            <ul class="nav nav-pills nav-pills-custom" id="stepperTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ $preferToolTab ? '' : 'active' }} rounded-pill fw-semibold"
                        id="pills-lab-tab" data-bs-toggle="pill" data-bs-target="#pills-stepper-lab" type="button" role="tab"
                        aria-controls="pills-stepper-lab" aria-selected="{{ $preferToolTab ? 'false' : 'true' }}">
                        <i class="bi bi-door-open me-1"></i> Ruang Lab
                    </button>
                </li>
                <li class="nav-item ms-1" role="presentation">
                    <button class="nav-link {{ $preferToolTab ? 'active' : '' }} rounded-pill fw-semibold"
                        id="pills-alat-tab" data-bs-toggle="pill" data-bs-target="#pills-stepper-alat" type="button" role="tab"
                        aria-controls="pills-stepper-alat" aria-selected="{{ $preferToolTab ? 'true' : 'false' }}">
                        <i class="bi bi-tools me-1"></i> Alat Lab
                        @if ($hasToolLoan && in_array($toolLoanStatus, ['pending_plp', 'disetujui', 'sedang_dipinjam']))
                            <span class="badge bg-warning text-dark ms-1 rounded-pill" style="font-size: 0.65rem;">Aktif</span>
                        @endif
                    </button>
                </li>
            </ul>
        </div>
        <div class="card-body px-3 px-sm-4 pb-3 pb-sm-4">
            <div class="tab-content" id="stepperTabContent">
                {{-- TAB STEPPER: RUANG LAB --}}
                <div class="tab-pane fade {{ $preferToolTab ? '' : 'show active' }}" id="pills-stepper-lab" role="tabpanel" aria-labelledby="pills-lab-tab">
                    <div class="d-md-none text-muted small mt-2 px-1" style="font-size: 0.72rem;">
                        <i class="bi bi-arrows-expand-vertical me-1" style="display: inline-block; transform: rotate(90deg);"></i>Geser ke samping untuk melihat seluruh tahap alur
                    </div>
                    <div class="stepper-container">
                        <div class="stepper-wrapper">
                            <!-- Step 1: Upload TTD -->
                            <div class="stepper-item {{ $step1_status }}">
                                <div class="step-circle">
                                    @if ($step1_status == 'completed')
                                        <i class="bi bi-check-lg"></i>
                                    @elseif ($step1_status == 'rejected')
                                        <i class="bi bi-x-lg"></i>
                                    @elseif ($isSignaturePending)
                                        <i class="bi bi-hourglass-split"></i>
                                    @else
                                        <i class="bi bi-pen-fill"></i>
                                    @endif
                                </div>
                                <div class="step-label">Upload TTD</div>
                                <div class="step-desc">
                                    @if ($hasSignature)
                                        Selesai
                                    @elseif ($isSignaturePending)
                                        Menunggu Admin
                                    @elseif ($isSignatureRejected)
                                        Ditolak Admin
                                    @else
                                        Belum Diunggah
                                    @endif
                                </div>
                            </div>

                            <!-- Step 2: Mengajukan Peminjaman -->
                            <div class="stepper-item {{ $step2_status }}">
                                <div class="step-circle">
                                    @if ($step2_status == 'completed')
                                        <i class="bi bi-check-lg"></i>
                                    @else
                                        <i class="bi bi-file-earmark-plus-fill"></i>
                                    @endif
                                </div>
                                <div class="step-label">Pengajuan</div>
                                <div class="step-desc">
                                    @if ($hasLoan)
                                        Diajukan
                                    @elseif($step2_status == 'active')
                                        Siap Diajukan
                                    @else
                                        Menunggu
                                    @endif
                                </div>
                            </div>

                            <!-- Step 3: Persetujuan -->
                            <div class="stepper-item {{ $step3_status }}">
                                <div class="step-circle">
                                    @if ($step3_status == 'completed')
                                        <i class="bi bi-check-lg"></i>
                                    @elseif(in_array($step3_status, ['rejected', 'cancelled', 'expired']))
                                        <i class="bi bi-x-lg"></i>
                                    @else
                                        <i class="bi bi-shield-check"></i>
                                    @endif
                                </div>
                                <div class="step-label">Persetujuan</div>
                                <div class="step-desc">
                                    @if ($step3_status == 'active')
                                        Diproses PLP/Kalab
                                    @elseif($step3_status == 'completed')
                                        Disetujui
                                    @elseif($step3_status == 'rejected')
                                        Ditolak
                                    @elseif($step3_status == 'cancelled')
                                        Dibatalkan
                                    @elseif($step3_status == 'expired')
                                        Kadaluarsa
                                    @else
                                        Menunggu
                                    @endif
                                </div>
                            </div>

                            <!-- Step 4: Presensi -->
                            <div class="stepper-item {{ $step4_status }}">
                                <div class="step-circle">
                                    @if ($step4_status == 'completed')
                                        <i class="bi bi-check-lg"></i>
                                    @else
                                        <i class="bi bi-qr-code-scan"></i>
                                    @endif
                                </div>
                                <div class="step-label">Presensi</div>
                                <div class="step-desc">
                                    @if ($step4_status == 'active')
                                        Silakan Presensi
                                    @elseif($step4_status == 'completed')
                                        Sudah Hadir
                                    @else
                                        Menunggu
                                    @endif
                                </div>
                            </div>

                            <!-- Step 5: ACC Satpam -->
                            <div class="stepper-item {{ $step5_status }}">
                                <div class="step-circle">
                                    @if ($step5_status == 'completed')
                                        <i class="bi bi-check-lg"></i>
                                    @else
                                        <i class="bi bi-person-badge-fill"></i>
                                    @endif
                                </div>
                                <div class="step-label">ACC Satpam</div>
                                <div class="step-desc">
                                    @if ($step5_status == 'active')
                                        Verifikasi Satpam
                                    @elseif($step5_status == 'completed')
                                        Dikonfirmasi
                                    @else
                                        Menunggu
                                    @endif
                                </div>
                            </div>

                            <!-- Step 6: Meminjam Lab -->
                            <div class="stepper-item {{ $step6_status }}">
                                <div class="step-circle">
                                    @if ($step6_status == 'completed')
                                        <i class="bi bi-check-all"></i>
                                    @else
                                        <i class="bi bi-door-open-fill"></i>
                                    @endif
                                </div>
                                <div class="step-label">Selesai</div>
                                <div class="step-desc">
                                    @if ($step6_status == 'active')
                                        Sedang Menggunakan
                                    @elseif($step6_status == 'completed')
                                        Selesai
                                    @else
                                        Menunggu
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Contextual Action Box untuk Ruang Lab -->
                    <div class="mt-4 p-3 rounded-3 border d-flex flex-wrap align-items-center justify-content-between gap-3 action-box">
                        @if (!$hasSignature)
                            @if ($isSignaturePending)
                                <div class="d-flex align-items-center text-warning">
                                    <i class="bi bi-hourglass-split fs-4 me-2"></i>
                                    <div>
                                        <div class="fw-bold action-title">Langkah 1: Menunggu Persetujuan TTD Admin</div>
                                        <small class="action-desc">TTD digital Anda sudah diunggah dan sedang diverifikasi oleh Admin sebelum pengajuan peminjaman lab dapat dilakukan.</small>
                                    </div>
                                </div>
                                <a href="{{ route('profile.index') }}" class="btn btn-outline-warning btn-sm rounded-pill px-3 fw-bold">
                                    <i class="bi bi-eye me-1"></i> Cek Status TTD
                                </a>
                            @elseif ($isSignatureRejected)
                                <div class="d-flex align-items-center text-danger">
                                    <i class="bi bi-x-circle-fill fs-4 me-2"></i>
                                    <div>
                                        <div class="fw-bold action-title">Langkah 1: Tanda Tangan Digital Ditolak Admin</div>
                                        <small class="action-desc">Catatan: {{ Auth::user()->signature_rejection_note ?? 'Silakan unggah ulang tanda tangan sesuai ketentuan.' }}</small>
                                    </div>
                                </div>
                                <a href="{{ route('profile.index') }}" class="btn btn-danger btn-sm rounded-pill px-3 fw-bold">
                                    <i class="bi bi-upload me-1"></i> Unggah Ulang TTD
                                </a>
                            @else
                                <div class="d-flex align-items-center text-warning">
                                    <i class="bi bi-exclamation-triangle-fill fs-4 me-2"></i>
                                    <div>
                                        <div class="fw-bold action-title">Langkah 1: Unggah Tanda Tangan Digital</div>
                                        <small class="action-desc">Anda wajib mengunggah TTD digital pada profil dan menunggu verifikasi Admin sebelum membuat pengajuan peminjaman lab.</small>
                                    </div>
                                </div>
                                <a href="{{ route('profile.index') }}" class="btn btn-warning btn-sm rounded-pill px-3 fw-bold">
                                    <i class="bi bi-upload me-1"></i> Upload TTD Sekarang
                                </a>
                            @endif
                        @elseif (!$hasLoan)
                            <div class="d-flex align-items-center text-info">
                                <i class="bi bi-info-circle-fill fs-4 me-2 text-primary"></i>
                                <div>
                                    <div class="fw-bold action-title">Langkah 2: Buat Pengajuan Peminjaman Lab</div>
                                    <small class="action-desc">Anda siap mengajukan peminjaman laboratorium untuk praktikum atau tugas akhir.</small>
                                </div>
                            </div>
                            <a href="{{ route('peminjaman.index') }}" class="btn btn-primary btn-sm rounded-pill px-3 fw-bold">
                                <i class="bi bi-plus-lg me-1"></i> Buat Pengajuan
                            </a>
                        @elseif ($isPending)
                            <div class="d-flex align-items-center text-primary">
                                <i class="bi bi-hourglass-split fs-4 me-2 text-warning"></i>
                                <div>
                                    <div class="fw-bold action-title">Langkah 3: Menunggu Approval</div>
                                    <small class="action-desc">Pengajuan Anda sedang ditinjau oleh PLP / Kepala Laboratorium.</small>
                                </div>
                            </div>
                            <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-bold">
                                <i class="bi bi-search me-1"></i> Cek Status Detail
                            </a>
                        @elseif ($isApproved && ($presensiStatus == 'belum_hadir' || !$presensi))
                            <div class="d-flex align-items-center text-success">
                                <i class="bi bi-qr-code-scan fs-4 me-2 text-success"></i>
                                <div>
                                    <div class="fw-bold action-title">Langkah 4: Lakukan Presensi Masuk</div>
                                    <small class="action-desc">Pengajuan Anda disetujui! Lakukan scan barcode atau presensi saat tiba di lokasi lab.</small>
                                </div>
                            </div>
                            <a href="{{ route('presensi.index') }}" class="btn btn-success btn-sm rounded-pill px-3 fw-bold">
                                <i class="bi bi-qr-code me-1"></i> Presensi Sekarang
                            </a>
                        @elseif ($isApproved && in_array($presensiStatus, ['menunggu_konfirmasi_masuk', 'menunggu_konfirmasi_keluar']))
                            <div class="d-flex align-items-center text-warning">
                                <i class="bi bi-person-badge fs-4 me-2 text-warning"></i>
                                <div>
                                    <div class="fw-bold action-title">Langkah 5: Konfirmasi Satpam</div>
                                    <small class="action-desc">Presensi berhasil dikirim. Menunggu verifikasi oleh petugas Satpam di laboratorium.</small>
                                </div>
                            </div>
                            <a href="{{ route('presensi.index') }}" class="btn btn-outline-warning btn-sm rounded-pill px-3 fw-bold">
                                <i class="bi bi-eye me-1"></i> Lihat Status Presensi
                            </a>
                        @elseif ($isApproved && $presensiStatus == 'didalam')
                            <div class="d-flex align-items-center text-primary">
                                <i class="bi bi-door-open-fill fs-4 me-2 text-primary"></i>
                                <div>
                                    <div class="fw-bold action-title">Langkah 6: Sedang Menggunakan Laboratorium</div>
                                    <small class="action-desc">Selamat berpraktikum! Lakukan presensi keluar jika kegiatan Anda telah selesai.</small>
                                </div>
                            </div>
                            <a href="{{ route('presensi.index') }}" class="btn btn-primary btn-sm rounded-pill px-3 fw-bold">
                                <i class="bi bi-box-arrow-right me-1"></i> Presensi Keluar
                            </a>
                        @elseif ($isApproved && $presensiStatus == 'selesai')
                            <div class="d-flex align-items-center text-success">
                                <i class="bi bi-check-circle-fill fs-4 me-2 text-success"></i>
                                <div>
                                    <div class="fw-bold action-title">Peminjaman Laboratorium Selesai</div>
                                    <small class="action-desc">Terima kasih telah menggunakan fasilitas laboratorium dengan tertib.</small>
                                </div>
                            </div>
                            <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-success btn-sm rounded-pill px-3 fw-bold">
                                <i class="bi bi-plus-lg me-1"></i> Pinjam Lagi
                            </a>
                        @elseif ($isRejected)
                            <div class="d-flex align-items-center text-danger">
                                <i class="bi bi-x-circle-fill fs-4 me-2 text-danger"></i>
                                <div>
                                    <div class="fw-bold action-title">Pengajuan Peminjaman Ditolak</div>
                                    <small class="action-desc">Catatan: {{ $pinjaman_lab_terakhir->catatan_tolak ?? 'Tidak ada catatan.' }}</small>
                                </div>
                            </div>
                            <a href="{{ route('peminjaman.index') }}" class="btn btn-danger btn-sm rounded-pill px-3 fw-bold">
                                <i class="bi bi-arrow-repeat me-1"></i> Ajukan Ulang
                            </a>
                        @else
                            <div class="d-flex align-items-top text-muted">
                                <i class="bi bi-info-circle fs-4 me-3"></i>
                                <div>
                                    <div class="fw-bold action-title">Status Peminjaman Terakhir: {{ ucfirst($loanStatus ?? 'Belum ada') }}</div>
                                    <small class="action-desc">Akses menu peminjaman untuk informasi lengkap.</small>
                                </div>
                            </div>
                            <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-bold">
                                <i class="bi bi-arrow-right me-1"></i> Detail Peminjaman
                            </a>
                        @endif
                    </div>
                </div>

                {{-- TAB STEPPER: ALAT LAB --}}
                <div class="tab-pane fade {{ $preferToolTab ? 'show active' : '' }}" id="pills-stepper-alat" role="tabpanel" aria-labelledby="pills-alat-tab">
                    <div class="d-md-none text-muted small mt-2 px-1" style="font-size: 0.72rem;">
                        <i class="bi bi-arrows-expand-vertical me-1" style="display: inline-block; transform: rotate(90deg);"></i>Geser ke samping untuk melihat seluruh tahap alur
                    </div>
                    <div class="stepper-container">
                        <div class="stepper-wrapper stepper-5">
                            <!-- Step 1: Upload TTD -->
                            <div class="stepper-item {{ $tool_step1_status }}">
                                <div class="step-circle">
                                    @if ($tool_step1_status == 'completed')
                                        <i class="bi bi-check-lg"></i>
                                    @elseif ($tool_step1_status == 'rejected')
                                        <i class="bi bi-x-lg"></i>
                                    @elseif ($isSignaturePending)
                                        <i class="bi bi-hourglass-split"></i>
                                    @else
                                        <i class="bi bi-pen-fill"></i>
                                    @endif
                                </div>
                                <div class="step-label">Upload TTD</div>
                                <div class="step-desc">
                                    @if ($hasSignature)
                                        Selesai
                                    @elseif ($isSignaturePending)
                                        Menunggu Admin
                                    @elseif ($isSignatureRejected)
                                        Ditolak Admin
                                    @else
                                        Belum Diunggah
                                    @endif
                                </div>
                            </div>

                            <!-- Step 2: Pengajuan Alat -->
                            <div class="stepper-item {{ $tool_step2_status }}">
                                <div class="step-circle">
                                    @if ($tool_step2_status == 'completed')
                                        <i class="bi bi-check-lg"></i>
                                    @else
                                        <i class="bi bi-tools"></i>
                                    @endif
                                </div>
                                <div class="step-label">Pengajuan Alat</div>
                                <div class="step-desc">
                                    @if ($hasToolLoan)
                                        Diajukan
                                    @elseif($tool_step2_status == 'active')
                                        Siap Diajukan
                                    @else
                                        Menunggu
                                    @endif
                                </div>
                            </div>

                            <!-- Step 3: Persetujuan PLP -->
                            <div class="stepper-item {{ $tool_step3_status }}">
                                <div class="step-circle">
                                    @if ($tool_step3_status == 'completed')
                                        <i class="bi bi-check-lg"></i>
                                    @elseif(in_array($tool_step3_status, ['rejected', 'cancelled']))
                                        <i class="bi bi-x-lg"></i>
                                    @else
                                        <i class="bi bi-shield-check"></i>
                                    @endif
                                </div>
                                <div class="step-label">Persetujuan PLP</div>
                                <div class="step-desc">
                                    @if ($tool_step3_status == 'active')
                                        Ditinjau PLP
                                    @elseif($tool_step3_status == 'completed')
                                        Disetujui
                                    @elseif($tool_step3_status == 'rejected')
                                        Ditolak
                                    @elseif($tool_step3_status == 'cancelled')
                                        Dibatalkan
                                    @else
                                        Menunggu
                                    @endif
                                </div>
                            </div>

                            <!-- Step 4: Ambil Alat -->
                            <div class="stepper-item {{ $tool_step4_status }}">
                                <div class="step-circle">
                                    @if ($tool_step4_status == 'completed')
                                        <i class="bi bi-check-lg"></i>
                                    @else
                                        <i class="bi bi-box-seam"></i>
                                    @endif
                                </div>
                                <div class="step-label">Ambil Alat</div>
                                <div class="step-desc">
                                    @if ($tool_step4_status == 'active')
                                        Siap Diambil di Lab
                                    @elseif($tool_step4_status == 'completed')
                                        Sedang Dipinjam
                                    @else
                                        Menunggu
                                    @endif
                                </div>
                            </div>

                            <!-- Step 5: Selesai / Dikembalikan -->
                            <div class="stepper-item {{ $tool_step5_status }}">
                                <div class="step-circle">
                                    @if ($tool_step5_status == 'completed')
                                        <i class="bi bi-check-all"></i>
                                    @else
                                        <i class="bi bi-arrow-return-left"></i>
                                    @endif
                                </div>
                                <div class="step-label">Pengembalian</div>
                                <div class="step-desc">
                                    @if ($tool_step5_status == 'active')
                                        Wajib Dikembalikan
                                    @elseif($tool_step5_status == 'completed')
                                        Selesai
                                    @else
                                        Menunggu
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Contextual Action Box untuk Alat Lab -->
                    <div class="mt-4 p-3 rounded-3 border d-flex flex-wrap align-items-center justify-content-between gap-3 action-box">
                        @if (!$hasSignature)
                            @if ($isSignaturePending)
                                <div class="d-flex align-items-center text-warning">
                                    <i class="bi bi-hourglass-split fs-4 me-2"></i>
                                    <div>
                                        <div class="fw-bold action-title">Langkah 1: Menunggu Persetujuan TTD Admin</div>
                                        <small class="action-desc">TTD digital Anda sudah diunggah dan sedang diverifikasi oleh Admin sebelum peminjaman alat dapat dilakukan.</small>
                                    </div>
                                </div>
                                <a href="{{ route('profile.index') }}" class="btn btn-outline-warning btn-sm rounded-pill px-3 fw-bold">
                                    <i class="bi bi-eye me-1"></i> Cek Status TTD
                                </a>
                            @elseif ($isSignatureRejected)
                                <div class="d-flex align-items-center text-danger">
                                    <i class="bi bi-x-circle-fill fs-4 me-2"></i>
                                    <div>
                                        <div class="fw-bold action-title">Langkah 1: Tanda Tangan Digital Ditolak Admin</div>
                                        <small class="action-desc">Catatan: {{ Auth::user()->signature_rejection_note ?? 'Silakan unggah ulang tanda tangan sesuai ketentuan.' }}</small>
                                    </div>
                                </div>
                                <a href="{{ route('profile.index') }}" class="btn btn-danger btn-sm rounded-pill px-3 fw-bold">
                                    <i class="bi bi-upload me-1"></i> Unggah Ulang TTD
                                </a>
                            @else
                                <div class="d-flex align-items-center text-warning">
                                    <i class="bi bi-exclamation-triangle-fill fs-4 me-2"></i>
                                    <div>
                                        <div class="fw-bold action-title">Langkah 1: Unggah Tanda Tangan Digital</div>
                                        <small class="action-desc">Anda wajib mengunggah TTD digital pada profil dan menunggu verifikasi Admin sebelum meminjam alat laboratorium.</small>
                                    </div>
                                </div>
                                <a href="{{ route('profile.index') }}" class="btn btn-warning btn-sm rounded-pill px-3 fw-bold">
                                    <i class="bi bi-upload me-1"></i> Upload TTD Sekarang
                                </a>
                            @endif
                        @elseif (!$hasToolLoan)
                            <div class="d-flex align-items-center text-info">
                                <i class="bi bi-info-circle-fill fs-4 me-2 text-primary"></i>
                                <div>
                                    <div class="fw-bold action-title">Langkah 2: Buat Pengajuan Peminjaman Alat</div>
                                    <small class="action-desc">Pilih laboratorium dan tentukan alat atau instrumen yang ingin Anda gunakan.</small>
                                </div>
                            </div>
                            <a href="{{ route('peminjaman-alat.index') }}" class="btn btn-primary btn-sm rounded-pill px-3 fw-bold">
                                <i class="bi bi-plus-lg me-1"></i> Pinjam Alat Sekarang
                            </a>
                        @elseif ($isToolPending)
                            <div class="d-flex align-items-center text-primary">
                                <i class="bi bi-hourglass-split fs-4 me-2 text-warning"></i>
                                <div>
                                    <div class="fw-bold action-title">Langkah 3: Menunggu Verifikasi PLP</div>
                                    <small class="action-desc">Pengajuan alat Anda sedang diverifikasi ketersediaan dan kondisinya oleh PLP laboratorium.</small>
                                </div>
                            </div>
                            <a href="{{ route('peminjaman-alat.index') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-bold">
                                <i class="bi bi-search me-1"></i> Cek Status Pengajuan
                            </a>
                        @elseif ($toolLoanStatus === 'disetujui')
                            <div class="d-flex align-items-center text-success">
                                <i class="bi bi-check-circle-fill fs-4 me-2 text-success"></i>
                                <div>
                                    <div class="fw-bold action-title">Langkah 4: Disetujui! Silakan Ambil Alat di Lab</div>
                                    <small class="action-desc">Tunjukkan bukti persetujuan kepada PLP di ruang laboratorium asal alat untuk serah terima fisik.</small>
                                </div>
                            </div>
                            <div class="d-flex gap-2 action-box-actions">
                                @if ($pinjaman_alat_terakhir)
                                    <a href="{{ route('peminjaman-alat.cetak', $pinjaman_alat_terakhir->id) }}" target="_blank"
                                        class="btn btn-success btn-sm rounded-pill px-3 fw-bold">
                                        <i class="bi bi-printer me-1"></i> Cetak Bukti PDF
                                    </a>
                                @endif
                                <a href="{{ route('peminjaman-alat.index') }}" class="btn btn-outline-success btn-sm rounded-pill px-3 fw-bold">
                                    <i class="bi bi-eye me-1"></i> Lihat Detail
                                </a>
                            </div>
                        @elseif ($toolLoanStatus === 'sedang_dipinjam')
                            <div class="d-flex align-items-center text-primary">
                                <i class="bi bi-tools fs-4 me-2 text-primary"></i>
                                <div>
                                    <div class="fw-bold action-title">Langkah 5: Alat Sedang Digunakan</div>
                                    <small class="action-desc">Rawat alat dengan baik dan kembalikan sebelum: <strong>{{ $pinjaman_alat_terakhir->rencana_kembali->format('d M Y, H:i') }}</strong>.</small>
                                </div>
                            </div>
                            <a href="{{ route('peminjaman-alat.index') }}" class="btn btn-primary btn-sm rounded-pill px-3 fw-bold">
                                <i class="bi bi-arrow-return-left me-1"></i> Prosedur Pengembalian
                            </a>
                        @elseif ($toolLoanStatus === 'selesai')
                            <div class="d-flex align-items-center text-success">
                                <i class="bi bi-patch-check-fill fs-4 me-2 text-success"></i>
                                <div>
                                    <div class="fw-bold action-title">Peminjaman Alat Selesai</div>
                                    <small class="action-desc">Alat telah dikembalikan lengkap dan diverifikasi oleh PLP. Terima kasih!</small>
                                </div>
                            </div>
                            <a href="{{ route('peminjaman-alat.index') }}" class="btn btn-outline-success btn-sm rounded-pill px-3 fw-bold">
                                <i class="bi bi-plus-lg me-1"></i> Pinjam Alat Lagi
                            </a>
                        @elseif ($isToolRejected)
                            <div class="d-flex align-items-center text-danger">
                                <i class="bi bi-x-circle-fill fs-4 me-2 text-danger"></i>
                                <div>
                                    <div class="fw-bold action-title">Pengajuan Peminjaman Alat Ditolak</div>
                                    <small class="action-desc">Alasan: {{ $pinjaman_alat_terakhir->catatan_penolakan ?? 'Tidak ada catatan.' }}</small>
                                </div>
                            </div>
                            <a href="{{ route('peminjaman-alat.index') }}" class="btn btn-danger btn-sm rounded-pill px-3 fw-bold">
                                <i class="bi bi-arrow-repeat me-1"></i> Ajukan Ulang
                            </a>
                        @else
                            <div class="d-flex align-items-top text-muted">
                                <i class="bi bi-info-circle fs-4 me-3"></i>
                                <div>
                                    <div class="fw-bold action-title">Status Peminjaman Alat: {{ ucfirst($toolLoanStatus ?? 'Belum ada') }}</div>
                                    <small class="action-desc">Buka menu peminjaman alat untuk riwayat lengkap.</small>
                                </div>
                            </div>
                            <a href="{{ route('peminjaman-alat.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-bold">
                                <i class="bi bi-arrow-right me-1"></i> Detail Peminjaman Alat
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
