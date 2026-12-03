    <!-- 2. Quick Action Grid (Kartu Pintas Interaktif) -->
    <div class="row row-cols-2 row-cols-md-3 g-2 g-sm-3 mhs-section mb-4">
        <div class="col">
            <a href="{{ route('jadwal-lab.index') }}" class="quick-action-card">
                <div class="quick-action-icon icon-bg-green">
                    <i class="bi bi-calendar-week"></i>
                </div>
                <h6 class="fw-bold mb-1 quick-action-title">Jadwal Lab</h6>
                <p class="mb-0 quick-action-desc">Cek jadwal ruang lab</p>
            </a>
        </div>
        <div class="col">
            <a href="{{ route('peminjaman.index') }}" class="quick-action-card">
                <div class="quick-action-icon icon-bg-indigo">
                    <i class="bi bi-door-open-fill"></i>
                </div>
                <h6 class="fw-bold mb-1 quick-action-title">Pinjam Ruang Lab</h6>
                <p class="mb-0 quick-action-desc">Formulir & jadwal lab</p>
            </a>
        </div>
        <div class="col">
            <a href="{{ route('peminjaman-alat.index') }}" class="quick-action-card">
                <div class="quick-action-icon icon-bg-purple">
                    <i class="bi bi-tools"></i>
                </div>
                <h6 class="fw-bold mb-1 quick-action-title">Pinjam Alat Lab</h6>
                <p class="mb-0 quick-action-desc">Inventaris DIR & alat lab</p>
            </a>
        </div>
        <div class="col">
            <a href="{{ route('presensi.index') }}" class="quick-action-card">
                <div class="quick-action-icon icon-bg-teal">
                    <i class="bi bi-qr-code-scan"></i>
                </div>
                <h6 class="fw-bold mb-1 quick-action-title">Presensi Lab</h6>
                <p class="mb-0 quick-action-desc">Scan barcode & masuk lab</p>
            </a>
        </div>
        <div class="col">
            <a href="{{ route('presensi.riwayat') }}" class="quick-action-card">
                <div class="quick-action-icon icon-bg-indigo">
                    <i class="bi bi-clock-history"></i>
                </div>
                <h6 class="fw-bold mb-1 quick-action-title">Riwayat Presensi</h6>
                <p class="mb-0 quick-action-desc">Catatan hadir di lab</p>
            </a>
        </div>
        <div class="col">
            <a href="{{ route('profile.index') }}" class="quick-action-card">
                <div class="quick-action-icon icon-bg-amber">
                    <i class="bi bi-pen-fill"></i>
                </div>
                <h6 class="fw-bold mb-1 quick-action-title">Tanda Tangan Digital</h6>
                <p class="mb-0 quick-action-desc fw-semibold {{ $hasSignature ? 'text-success' : ($isSignatureRejected ? 'text-danger' : 'text-warning') }}">
                    @if ($hasSignature)
                        Sudah Terverifikasi
                    @elseif ($isSignaturePending)
                        Menunggu Verifikasi
                    @elseif ($isSignatureRejected)
                        Ditolak Admin
                    @else
                        Belum Diunggah
                    @endif
                </p>
            </a>
        </div>
    </div>
