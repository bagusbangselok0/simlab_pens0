    <!-- 4. Baris Statistik & Spotlight -->
    <div class="row g-3 mb-4">
        <!-- Main Column (Stat & Spotlight) -->
        <div class="col-12 col-lg-8">
            <!-- Summary Stat Cards Grid -->
            <div class="row row-cols-2 row-cols-md-4 g-2 g-sm-3 mb-3">
                <div class="col">
                    <div class="stat-card p-3 h-100">
                        <div class="d-flex align-items-center">
                            <div class="icon-box-shape icon-bg-purple me-2">
                                <i class="bi bi-file-earmark-text-fill"></i>
                            </div>
                            <div>
                                <small class="text-muted fw-semibold d-block" style="font-size: 0.75rem;">Total Pengajuan</small>
                                <h4 class="fw-bold mb-0 stat-number" style="font-size: 1.25rem;">{{ $total_mhs_pengajuan }}</h4>
                                <small class="text-muted" style="font-size: 0.7rem;">{{ $jml_pengajuan_mhs }} Lab &bull; {{ $jml_alat_pengajuan_mhs }} Alat</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="stat-card p-3 h-100">
                        <div class="d-flex align-items-center">
                            <div class="icon-box-shape icon-bg-amber me-2">
                                <i class="bi bi-hourglass-split"></i>
                            </div>
                            <div>
                                <small class="text-muted fw-semibold d-block" style="font-size: 0.75rem;">Pending</small>
                                <h4 class="fw-bold mb-0 stat-number" style="font-size: 1.25rem;">{{ $total_mhs_pending }}</h4>
                                <small class="text-muted" style="font-size: 0.7rem;">{{ $jml_pending_mhs }} Lab &bull; {{ $jml_alat_pending_mhs }} Alat</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="stat-card p-3 h-100">
                        <div class="d-flex align-items-center">
                            <div class="icon-box-shape icon-bg-green me-2">
                                <i class="bi bi-check-circle-fill"></i>
                            </div>
                            <div>
                                <small class="text-muted fw-semibold d-block" style="font-size: 0.75rem;">Disetujui</small>
                                <h4 class="fw-bold mb-0 stat-number" style="font-size: 1.25rem;">{{ $total_mhs_approved }}</h4>
                                <small class="text-muted" style="font-size: 0.7rem;">{{ $jml_approved_mhs }} Lab &bull; {{ $jml_alat_approved_mhs }} Alat</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="stat-card p-3 h-100">
                        <div class="d-flex align-items-center">
                            <div class="icon-box-shape icon-bg-red me-2">
                                <i class="bi bi-x-circle-fill"></i>
                            </div>
                            <div>
                                <small class="text-muted fw-semibold d-block" style="font-size: 0.75rem;">Ditolak</small>
                                <h4 class="fw-bold mb-0 stat-number" style="font-size: 1.25rem;">{{ $total_mhs_rejected }}</h4>
                                <small class="text-muted" style="font-size: 0.7rem;">{{ $jml_rejected_mhs }} Lab &bull; {{ $jml_alat_rejected_mhs }} Alat</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Active Loan Spotlight Card (Dual Tabs: Lab & Alat) -->
            <div class="card spotlight-card h-90 mb-0">
                <div class="card-header bg-transparent pt-3 pb-2 border-0 d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2">
                    <h5 class="card-title fs-6 fs-sm-5 mb-0 fw-bold d-flex align-items-center">
                        <i class="bi bi-stars text-amber me-2"></i>Sorotan Peminjaman Aktif / Terakhir
                    </h5>
                    <ul class="nav nav-pills nav-pills-custom" id="spotlightTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link {{ $preferToolTab ? '' : 'active' }} py-1 px-3 rounded-pill fw-semibold small"
                                id="spotlight-lab-tab" data-bs-toggle="pill" data-bs-target="#spotlight-lab-content" type="button" role="tab"
                                aria-controls="spotlight-lab-content" aria-selected="{{ $preferToolTab ? 'false' : 'true' }}">
                                <i class="bi bi-door-open me-1"></i> Ruang Lab
                            </button>
                        </li>
                        <li class="nav-item ms-1" role="presentation">
                            <button class="nav-link {{ $preferToolTab ? 'active' : '' }} py-1 px-3 rounded-pill fw-semibold small"
                                id="spotlight-alat-tab" data-bs-toggle="pill" data-bs-target="#spotlight-alat-content" type="button" role="tab"
                                aria-controls="spotlight-alat-content" aria-selected="{{ $preferToolTab ? 'true' : 'false' }}">
                                <i class="bi bi-tools me-1"></i> Alat Lab
                            </button>
                        </li>
                    </ul>
                </div>
                <div class="card-body pt-2">
                    <div class="tab-content" id="spotlightTabContent">
                        {{-- SPOTLIGHT: RUANG LAB --}}
                        <div class="tab-pane fade {{ $preferToolTab ? '' : 'show active' }}" id="spotlight-lab-content" role="tabpanel" aria-labelledby="spotlight-lab-tab">
                            @if ($pinjaman_lab_terakhir)
                                <div class="p-3 rounded-3 detail-box border">
                                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                                        <div>
                                            <span class="badge bg-primary bg-opacity-10 text-primary fw-bold mb-1">
                                                {{ $pinjaman_lab_terakhir->lab->kode_lab ?? '-' }}
                                            </span>
                                            <h5 class="fw-bold mb-0 lab-name">
                                                {{ $pinjaman_lab_terakhir->lab->nama_lab ?? '-' }}
                                            </h5>
                                        </div>
                                        <div>
                                            @if ($pinjaman_lab_terakhir->status == 'pending_plp')
                                                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill"><i
                                                        class="bi bi-clock me-1"></i> Menunggu PLP</span>
                                            @elseif ($pinjaman_lab_terakhir->status == 'pending_kalab')
                                                <span class="badge bg-info px-3 py-2 rounded-pill"><i
                                                        class="bi bi-clock me-1"></i> Menunggu Kalab</span>
                                            @elseif ($pinjaman_lab_terakhir->status == 'disetujui')
                                                <span class="badge bg-success px-3 py-2 rounded-pill"><i
                                                        class="bi bi-check-circle me-1"></i> Disetujui</span>
                                            @elseif ($pinjaman_lab_terakhir->status == 'ditolak')
                                                <span class="badge bg-danger px-3 py-2 rounded-pill"><i
                                                        class="bi bi-x-circle me-1"></i> Ditolak</span>
                                            @elseif ($pinjaman_lab_terakhir->status == 'kadaluarsa')
                                                <span class="badge bg-secondary px-3 py-2 rounded-pill"><i
                                                        class="bi bi-slash-circle me-1"></i> Kadaluarsa</span>
                                            @else
                                                <span class="badge bg-danger px-3 py-2 rounded-pill"><i
                                                        class="bi bi-x-circle me-1"></i> Dibatalkan</span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="row g-3">
                                        <div class="col-12 col-md-6">
                                            <div class="d-flex align-items-center">
                                                <i class="bi bi-bullseye text-indigo me-3 fs-5"></i>
                                                <div>
                                                    <small class="text-muted d-block spotlight-label"
                                                        style="font-size: 0.78rem;">Tujuan Peminjaman</small>
                                                    <span
                                                        class="fw-semibold spotlight-value">{{ $pinjaman_lab_terakhir->tujuan }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <div class="d-flex align-items-center">
                                                <i class="bi bi-geo-alt-fill text-danger me-3 fs-5"></i>
                                                <div>
                                                    <small class="text-muted d-block spotlight-label"
                                                        style="font-size: 0.78rem;">Lokasi Laboratorium</small>
                                                    <span
                                                        class="fw-semibold spotlight-value">{{ $pinjaman_lab_terakhir->lab->lokasi ?? '-' }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <div class="d-flex align-items-center">
                                                <i class="bi bi-calendar-event text-success me-3 fs-5"></i>
                                                <div>
                                                    <small class="text-muted d-block spotlight-label"
                                                        style="font-size: 0.78rem;">Waktu Mulai</small>
                                                    <span
                                                        class="fw-semibold spotlight-value">{{ $pinjaman_lab_terakhir->waktu_mulai->format('d M Y, H:i') }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <div class="d-flex align-items-center">
                                                <i class="bi bi-calendar-check text-purple me-3 fs-5"></i>
                                                <div>
                                                    <small class="text-muted d-block spotlight-label"
                                                        style="font-size: 0.78rem;">Waktu Selesai</small>
                                                    <span
                                                        class="fw-semibold spotlight-value">{{ $pinjaman_lab_terakhir->waktu_selesai->format('d M Y, H:i') }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    @if ($pinjaman_lab_terakhir->status == 'ditolak' && $pinjaman_lab_terakhir->catatan_tolak)
                                        <div
                                            class="mt-3 p-2 rounded bg-danger bg-opacity-10 text-danger border border-danger-subtle small">
                                            <strong>Catatan Penolakan:</strong> {{ $pinjaman_lab_terakhir->catatan_tolak }}
                                        </div>
                                    @endif

                                    <div class="mt-3 pt-2 border-top d-flex justify-content-end">
                                        <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-primary btn-sm rounded-pill fw-semibold">
                                            Lihat Semua Peminjaman Lab <i class="bi bi-arrow-right ms-1"></i>
                                        </a>
                                    </div>
                                </div>
                            @else
                                <div class="text-center py-4 my-2">
                                    <div class="icon-box-shape icon-bg-indigo mx-auto mb-3"
                                        style="width: 60px; height: 60px; font-size: 1.8rem;">
                                        <i class="bi bi-journal-plus"></i>
                                    </div>
                                    <h6 class="fw-bold mb-1 stat-number">Belum Ada Peminjaman Lab</h6>
                                    <p class="text-muted small mb-3">Anda belum memiliki riwayat pengajuan peminjaman ruang laboratorium.</p>
                                    <a href="{{ route('peminjaman.index') }}"
                                        class="btn btn-primary btn-sm rounded-pill px-4 fw-bold">
                                        <i class="bi bi-plus-lg me-1"></i> Buat Pengajuan Lab
                                    </a>
                                </div>
                            @endif
                        </div>

                        {{-- SPOTLIGHT: ALAT LAB --}}
                        <div class="tab-pane fade {{ $preferToolTab ? 'show active' : '' }}" id="spotlight-alat-content" role="tabpanel" aria-labelledby="spotlight-alat-tab">
                            @if ($pinjaman_alat_terakhir)
                                <div class="p-3 rounded-3 detail-box border">
                                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                                        <div>
                                            <span class="badge bg-purple bg-opacity-10 text-purple fw-bold mb-1">
                                                {{ $pinjaman_alat_terakhir->kode_peminjaman }}
                                            </span>
                                            <h5 class="fw-bold mb-0 lab-name">
                                                <i class="bi bi-building me-1 text-muted"></i> {{ $pinjaman_alat_terakhir->lab->nama_lab ?? '-' }}
                                            </h5>
                                        </div>
                                        <div>
                                            {!! $pinjaman_alat_terakhir->status_badge !!}
                                        </div>
                                    </div>

                                    <div class="row g-3">
                                        <div class="col-12 col-md-6">
                                            <div class="d-flex align-items-center">
                                                <i class="bi bi-bullseye text-indigo me-3 fs-5"></i>
                                                <div>
                                                    <small class="text-muted d-block spotlight-label" style="font-size: 0.78rem;">Keperluan Peminjaman</small>
                                                    <span class="fw-semibold spotlight-value">{{ $pinjaman_alat_terakhir->keperluan }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <div class="d-flex align-items-center">
                                                <i class="bi bi-person-workspace text-teal me-3 fs-5"></i>
                                                <div>
                                                    <small class="text-muted d-block spotlight-label" style="font-size: 0.78rem;">Penanggung Jawab (PLP)</small>
                                                    <span class="fw-semibold spotlight-value">{{ $pinjaman_alat_terakhir->plp->nama_asli ?? ($pinjaman_alat_terakhir->plp->name ?? 'PLP Laboratorium') }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <div class="d-flex align-items-center">
                                                <i class="bi bi-calendar-event text-success me-3 fs-5"></i>
                                                <div>
                                                    <small class="text-muted d-block spotlight-label" style="font-size: 0.78rem;">Waktu Mulai Pinjam</small>
                                                    <span class="fw-semibold spotlight-value">{{ $pinjaman_alat_terakhir->waktu_pinjam->format('d M Y, H:i') }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <div class="d-flex align-items-center">
                                                <i class="bi bi-calendar-check text-purple me-3 fs-5"></i>
                                                <div>
                                                    <small class="text-muted d-block spotlight-label" style="font-size: 0.78rem;">Rencana Pengembalian</small>
                                                    <span class="fw-semibold spotlight-value">{{ $pinjaman_alat_terakhir->rencana_kembali->format('d M Y, H:i') }}</span>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Daftar Rincian Alat --}}
                                        <div class="col-12">
                                            <div class="p-2 rounded detail-box border small">
                                                <div class="fw-bold mb-1 text-muted d-flex align-items-center justify-content-between">
                                                    <span><i class="bi bi-tools me-1 text-indigo"></i> Rincian Alat yang Dipinjam ({{ $pinjaman_alat_terakhir->details->count() }} item):</span>
                                                    <a href="{{ route('peminjaman-alat.index') }}" class="text-indigo text-decoration-none fw-semibold">Lihat Semua</a>
                                                </div>
                                                <div class="d-flex flex-wrap gap-1 mt-1">
                                                    @foreach ($pinjaman_alat_terakhir->details->take(3) as $d)
                                                        <span class="badge bg-secondary bg-opacity-10 text-body border py-1 px-2">
                                                            • {{ $d->nama_alat }} (<strong>{{ $d->jumlah }} {{ $d->satuan }}</strong>)
                                                        </span>
                                                    @endforeach
                                                    @if ($pinjaman_alat_terakhir->details->count() > 3)
                                                        <span class="badge bg-light text-muted border py-1 px-2">
                                                            +{{ $pinjaman_alat_terakhir->details->count() - 3 }} alat lainnya
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    @if ($pinjaman_alat_terakhir->status == 'ditolak' && $pinjaman_alat_terakhir->catatan_penolakan)
                                        <div class="mt-3 p-2 rounded bg-danger bg-opacity-10 text-danger border border-danger-subtle small">
                                            <strong>Catatan Penolakan:</strong> {{ $pinjaman_alat_terakhir->catatan_penolakan }}
                                        </div>
                                    @endif

                                    <div class="mt-3 pt-2 border-top d-flex flex-wrap justify-content-end gap-2">
                                        @if (in_array($pinjaman_alat_terakhir->status, ['disetujui', 'sedang_dipinjam', 'selesai']))
                                            <a href="{{ route('peminjaman-alat.cetak', $pinjaman_alat_terakhir->id) }}" target="_blank"
                                                class="btn btn-outline-secondary btn-sm rounded-pill fw-semibold">
                                                <i class="bi bi-printer me-1"></i> Cetak Bukti PDF
                                            </a>
                                        @endif
                                        <a href="{{ route('peminjaman-alat.index') }}" class="btn btn-primary btn-sm rounded-pill fw-semibold">
                                            Buka Menu Peminjaman Alat <i class="bi bi-arrow-right ms-1"></i>
                                        </a>
                                    </div>
                                </div>
                            @else
                                <div class="text-center py-4 my-2">
                                    <div class="icon-box-shape icon-bg-purple mx-auto mb-3"
                                        style="width: 60px; height: 60px; font-size: 1.8rem;">
                                        <i class="bi bi-tools"></i>
                                    </div>
                                    <h6 class="fw-bold mb-1 stat-number">Belum Ada Peminjaman Alat</h6>
                                    <p class="text-muted small mb-3">Anda belum memiliki riwayat pengajuan peminjaman alat laboratorium.</p>
                                    <a href="{{ route('peminjaman-alat.index') }}"
                                        class="btn btn-purple btn-sm rounded-pill px-4 fw-bold text-white" style="background-color: #8b5cf6;">
                                        <i class="bi bi-plus-lg me-1"></i> Pinjam Alat Sekarang
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column (Approval Chart) -->
        <div class="col-12 col-lg-4">
            <div class="card h-100 mb-0 border-0 shadow-sm rounded-4 chart-card">
                <div class="card-header bg-transparent pt-3 pb-0 border-0">
                    <h5 class="card-title fs-6 fs-sm-5 mb-0 fw-bold d-flex align-items-center">
                        <i class="bi bi-pie-chart-fill text-indigo me-2"></i>Status Persetujuan
                    </h5>
                    <small class="text-muted">Rasio persetujuan peminjaman ruang & alat Anda.</small>
                </div>
                <div class="card-body d-flex align-items-center justify-content-center">
                    <div id="chart-approval-status" class="w-100"></div>
                </div>
            </div>
        </div>
    </div>
