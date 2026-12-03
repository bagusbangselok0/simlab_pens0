    <!-- 5. Laboratorium Explorer Grid -->
    <div class="mhs-section mb-4 mt-2">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h5 class="mhs-section-heading d-flex align-items-center gap-2">
                    <span class="mhs-heading-icon icon-bg-teal">
                        <i class="bi bi-building-gear"></i>
                    </span>
                    <span>Eksplorasi Laboratorium Kampus</span>
                </h5>
                <small class="text-muted d-block mt-1">Daftar laboratorium yang dapat dipinjam ruangannya maupun peralatannya.</small>
            </div>
        </div>

        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-2 g-sm-3">
            @forelse ($lab_managers as $lab_manager)
                <div class="col">
                    <div class="lab-card p-3 p-sm-4 h-100 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                                <span class="badge icon-bg-indigo fw-bold px-2 py-1 rounded">
                                    {{ $lab_manager->lab->kode_lab }}
                                </span>
                                <small class="lab-loc d-inline-flex align-items-center gap-1" style="font-size: 0.78rem;">
                                    <i class="bi bi-geo-alt-fill text-danger"></i>
                                    <span>{{ $lab_manager->lab->lokasi }}</span>
                                </small>
                            </div>
                            <h6 class="fw-bold lab-name mb-3" style="font-size: 0.95rem;">
                                {{ $lab_manager->lab->nama_lab }}
                            </h6>
                            <div class="p-2 px-3 rounded detail-box mb-3" style="font-size: 0.8rem;">
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                    <span class="text-muted flex-shrink-0"><i class="bi bi-person-badge me-1"></i>Kalab</span>
                                    <span class="fw-semibold lab-person min-w-0 text-end">{{ $lab_manager->kalab->full_name ?? '-' }}</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-start gap-2">
                                    <span class="text-muted flex-shrink-0"><i class="bi bi-person-workspace me-1"></i>PLP</span>
                                    <span class="fw-semibold lab-person min-w-0 text-end">{{ $lab_manager->plp->full_name ?? '-' }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('peminjaman.index') }}"
                                class="btn btn-outline-primary btn-sm flex-grow-1 rounded-pill fw-semibold">
                                <i class="bi bi-door-open me-1"></i> Pinjam Lab
                            </a>
                            <a href="{{ route('peminjaman-alat.index') }}"
                                class="btn btn-outline-success btn-sm flex-grow-1 rounded-pill fw-semibold">
                                <i class="bi bi-tools me-1"></i> Pinjam Alat
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="mhs-empty-box text-center py-4 px-3 text-muted">
                        <span class="icon-box-shape icon-bg-teal mx-auto mb-2" style="width: 38px; height: 38px; font-size: 1.05rem;">
                            <i class="bi bi-building-x"></i>
                        </span>
                        <div class="small fw-semibold">Belum ada data laboratorium terdaftar.</div>
                    </div>
                </div>
            @endforelse
        </div>
    </div>