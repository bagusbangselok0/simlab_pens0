    <!-- 5. Laboratorium Explorer Grid -->
    <div class="mb-4 mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h5 class="fw-bold mb-0 fs-6 fs-sm-5 d-flex align-items-center">
                    <i class="bi bi-building-gear text-indigo me-2"></i>Eksplorasi Laboratorium Kampus
                </h5>
                <small class="text-muted">Daftar laboratorium yang dapat dipinjam ruangannya maupun peralatannya.</small>
            </div>
        </div>

        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3">
            @forelse ($lab_managers as $lab_manager)
                <div class="col">
                    <div class="lab-card p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="badge bg-indigo-subtle text-indigo fw-bold px-2 py-1 rounded">
                                    {{ $lab_manager->lab->kode_lab }}
                                </span>
                                <small class="lab-loc d-flex align-items-center" style="font-size: 0.78rem;">
                                    <i class="bi bi-geo-alt-fill text-danger me-1"></i> {{ $lab_manager->lab->lokasi }}
                                </small>
                            </div>
                            <h6 class="fw-bold lab-name mb-3" style="font-size: 0.95rem;">
                                {{ $lab_manager->lab->nama_lab }}
                            </h6>
                            <div class="p-2 rounded detail-box mb-3" style="font-size: 0.8rem;">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted"><i class="bi bi-person-badge me-1"></i> Kalab:</span>
                                    <span class="fw-semibold lab-person text-truncate ms-2"
                                        style="max-width: 160px;">{{ $lab_manager->kalab->full_name ?? '-' }}</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted"><i class="bi bi-person-workspace me-1"></i> PLP:</span>
                                    <span class="fw-semibold lab-person text-truncate ms-2"
                                        style="max-width: 160px;">{{ $lab_manager->plp->full_name ?? '-' }}</span>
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
                    <div class="text-center py-4 text-muted detail-box rounded-3">
                        <i class="bi bi-building-x fs-2 d-block mb-2"></i>
                        <span>Belum ada data laboratorium terdaftar.</span>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
