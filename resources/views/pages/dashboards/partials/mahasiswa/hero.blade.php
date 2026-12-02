    @php
        $nowHero = \Carbon\Carbon::now('Asia/Jakarta')->locale('id');
    @endphp

    <!-- 1. Banner Welcoming Dynamic (Hero Header) -->
    <div class="hero-banner mb-3">
        <div class="hero-banner-inner">
            <div class="hero-identity">
                <div class="hero-date-tile" aria-hidden="true">
                    <span id="hero-date-month" class="hero-date-month">{{ strtoupper($nowHero->translatedFormat('M')) }}</span>
                    <span id="hero-date-day" class="hero-date-day">{{ $nowHero->format('d') }}</span>
                </div>
                <div class="hero-header-stack">
                    <div class="hero-meta-row">
                        <span id="dashboard-day-time" class="hero-meta-time">
                            {{ $nowHero->translatedFormat('l') }} &middot; {{ $nowHero->format('H.i') }} WIB
                        </span>
                    </div>
                    <h4 class="hero-greeting">
                        Halo, {{ Auth::user()->nama_asli ?? Auth::user()->full_name }}
                    </h4>
                </div>
                <p class="hero-subtitle">
                    Kelola peminjaman ruang dan alat lab Anda.
                </p>
            </div>

            <div class="dropdown hero-cta-wrap">
                <button class="btn btn-primary hero-cta-btn dropdown-toggle"
                    type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-plus-lg"></i>
                    <span>Buat Pengajuan Baru</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-4 p-2">
                    <li>
                        <a class="dropdown-item py-2 px-3 rounded-3 d-flex align-items-center" href="{{ route('peminjaman.index') }}">
                            <div class="icon-box-shape icon-bg-indigo me-3" style="width: 38px; height: 38px; font-size: 1.1rem;">
                                <i class="bi bi-door-open-fill"></i>
                            </div>
                            <div>
                                <div class="fw-bold">Pinjam Ruang Lab</div>
                                <small class="text-muted">Untuk praktikum atau riset kegiatan</small>
                            </div>
                        </a>
                    </li>
                    <li><hr class="dropdown-divider my-1"></li>
                    <li>
                        <a class="dropdown-item py-2 px-3 rounded-3 d-flex align-items-center" href="{{ route('peminjaman-alat.index') }}">
                            <div class="icon-box-shape icon-bg-purple me-3" style="width: 38px; height: 38px; font-size: 1.1rem;">
                                <i class="bi bi-tools"></i>
                            </div>
                            <div>
                                <div class="fw-bold">Pinjam Alat Lab</div>
                                <small class="text-muted">Untuk instrumen, alat ukur &amp; inventaris</small>
                            </div>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
