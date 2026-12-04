{{-- Halaman riwayat presensi mahasiswa --}}
@extends('layouts.app')

@section('styles')
    @include('pages.partials.mahasiswa-loan-styles')
@endsection

@section('content')
    @php
        $currentStatus = request('status', 'semua');
        $hasActiveFilters = ($currentStatus !== 'semua' && $currentStatus !== '')
            || request()->filled('lab')
            || request()->filled('tanggal_mulai')
            || request()->filled('tanggal_selesai');

        $quickStatuses = [
            'semua' => 'Semua',
            'didalam' => 'Di Dalam Lab',
            'menunggu_konfirmasi' => 'Menunggu Konfirmasi',
            'selesai' => 'Selesai',
            'belum_hadir' => 'Belum Hadir',
            'tidak_hadir' => 'Tidak Hadir',
        ];
    @endphp

    {{-- 4 Summary KPI Cards --}}
    <div class="row row-cols-2 row-cols-lg-4 g-2 g-sm-3 mb-3">
        <div class="col">
            <div class="loan-stat-card d-flex align-items-center justify-content-between gap-2">
                <div class="loan-stat-body min-w-0">
                    <div class="loan-stat-value">{{ $totalPresensi }}</div>
                    <div class="loan-stat-label text-truncate">Total Presensi</div>
                </div>
                <div class="loan-stat-icon icon-bg-purple">
                    <i class="bi bi-clipboard-data-fill"></i>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="loan-stat-card d-flex align-items-center justify-content-between gap-2">
                <div class="loan-stat-body min-w-0">
                    <div class="loan-stat-value">{{ $totalSelesai }}</div>
                    <div class="loan-stat-label text-truncate">Selesai</div>
                </div>
                <div class="loan-stat-icon icon-bg-green">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="loan-stat-card d-flex align-items-center justify-content-between gap-2">
                <div class="loan-stat-body min-w-0">
                    <div class="loan-stat-value">{{ $totalDidalam }}</div>
                    <div class="loan-stat-label text-truncate">Di Dalam Lab</div>
                </div>
                <div class="loan-stat-icon icon-bg-teal">
                    <i class="bi bi-door-open-fill"></i>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="loan-stat-card d-flex align-items-center justify-content-between gap-2">
                <div class="loan-stat-body min-w-0">
                    <div class="loan-stat-value">{{ $totalTidakHadir }}</div>
                    <div class="loan-stat-label text-truncate">Tidak Hadir</div>
                </div>
                <div class="loan-stat-icon icon-bg-red">
                    <i class="bi bi-x-circle-fill"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Cohesive Riwayat Panel --}}
    <section class="section">
        <div class="card loan-panel">
            <div class="card-header px-3 px-sm-4 py-3">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
                    <div class="d-flex align-items-center gap-2 gap-sm-3">
                        <div class="loan-icon-box icon-bg-indigo">
                            <i class="bi bi-clock-history"></i>
                        </div>
                        <div>
                            <h5 class="loan-section-title">Riwayat Presensi Laboratorium</h5>
                            <p class="loan-section-sub">Menampilkan {{ $riwayatPresensi->total() }} catatan presensi kunjungan laboratorium Anda.</p>
                        </div>
                    </div>
                    <div class="loan-header-actions d-flex flex-wrap align-items-center gap-2 flex-shrink-0">
                        <button type="button"
                            class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold d-md-none"
                            data-bs-toggle="collapse"
                            data-bs-target="#riwayatFilterCollapse"
                            aria-expanded="{{ $hasActiveFilters ? 'true' : 'false' }}"
                            aria-controls="riwayatFilterCollapse">
                            <i class="bi bi-funnel me-1"></i>Filter{{ $hasActiveFilters ? ' (Aktif)' : '' }}
                        </button>
                        <a href="{{ route('presensi.index') }}" class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold">
                            <i class="bi bi-qr-code-scan me-1"></i>Presensi Hari Ini
                        </a>
                    </div>
                </div>

                {{-- Scrollable Quick Status Filter Pills --}}
                <div class="scroll-cue-wrapper mt-3">
                    <div class="scroll-cue-list loan-filter-pills">
                        @foreach ($quickStatuses as $statusKey => $statusLabel)
                            @php
                                $pillUrl = $statusKey === 'semua'
                                    ? route('presensi.riwayat', request()->except('page', 'status'))
                                    : route('presensi.riwayat', array_merge(request()->except('page', 'status'), ['status' => $statusKey]));
                                $isActivePill = $currentStatus === $statusKey || ($statusKey === 'semua' && empty($currentStatus));
                            @endphp
                            <a href="{{ $pillUrl }}"
                                class="loan-filter-pill text-decoration-none {{ $isActivePill ? 'active' : '' }}">
                                {{ $statusLabel }}
                            </a>
                        @endforeach
                    </div>
                    <span class="scroll-cue-chevron" aria-hidden="true"><i class="bi bi-chevron-right"></i></span>
                </div>

                {{-- Collapsible Filter Bar (Always visible >= 768px) --}}
                <div class="collapse d-md-block mt-3 {{ $hasActiveFilters ? 'show' : '' }}" id="riwayatFilterCollapse">
                    <div class="presensi-filter-panel">
                        <form method="GET" action="{{ route('presensi.riwayat') }}" id="filterForm">
                            <div class="row g-2 g-sm-3 align-items-end">
                                <div class="col-12 col-sm-6 col-md-3">
                                    <label for="filter_status" class="form-label small fw-semibold mb-1">Status</label>
                                    <select class="form-select form-select-sm" id="filter_status" name="status">
                                        <option value="semua" {{ $currentStatus == 'semua' ? 'selected' : '' }}>Semua Status</option>
                                        <option value="belum_hadir" {{ $currentStatus == 'belum_hadir' ? 'selected' : '' }}>Belum Hadir</option>
                                        <option value="menunggu_konfirmasi" {{ $currentStatus == 'menunggu_konfirmasi' ? 'selected' : '' }}>Menunggu Konfirmasi (Semua)</option>
                                        <option value="menunggu_konfirmasi_masuk" {{ $currentStatus == 'menunggu_konfirmasi_masuk' ? 'selected' : '' }}>Menunggu Konfirmasi Masuk</option>
                                        <option value="menunggu_konfirmasi_keluar" {{ $currentStatus == 'menunggu_konfirmasi_keluar' ? 'selected' : '' }}>Menunggu Konfirmasi Keluar</option>
                                        <option value="didalam" {{ $currentStatus == 'didalam' ? 'selected' : '' }}>Di Dalam Lab</option>
                                        <option value="selesai" {{ $currentStatus == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                        <option value="tidak_hadir" {{ $currentStatus == 'tidak_hadir' ? 'selected' : '' }}>Tidak Hadir</option>
                                    </select>
                                </div>
                                <div class="col-12 col-sm-6 col-md-3">
                                    <label for="filter_lab" class="form-label small fw-semibold mb-1">Laboratorium</label>
                                    <select class="form-select form-select-sm" id="filter_lab" name="lab">
                                        <option value="">Semua Lab</option>
                                        @foreach ($labList as $lab)
                                            <option value="{{ $lab->id }}" {{ request('lab') == $lab->id ? 'selected' : '' }}>{{ $lab->nama_lab }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-6 col-md-2">
                                    <label for="filter_tanggal_mulai" class="form-label small fw-semibold mb-1">Dari Tanggal</label>
                                    <input type="date" class="form-control form-control-sm" id="filter_tanggal_mulai" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}">
                                </div>
                                <div class="col-6 col-md-2">
                                    <label for="filter_tanggal_selesai" class="form-label small fw-semibold mb-1">Sampai Tanggal</label>
                                    <input type="date" class="form-control form-control-sm" id="filter_tanggal_selesai" name="tanggal_selesai" value="{{ request('tanggal_selesai') }}">
                                </div>
                                <div class="col-12 col-md-2">
                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn btn-primary btn-sm rounded-3 fw-semibold flex-grow-1">
                                            <i class="bi bi-search me-1"></i>Terapkan
                                        </button>
                                        <a href="{{ route('presensi.riwayat') }}" class="btn btn-outline-secondary btn-sm rounded-3 fw-semibold" title="Reset Filter">
                                            <i class="bi bi-arrow-counterclockwise"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="card-body px-3 px-sm-4 py-3">
                @if ($riwayatPresensi->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover loan-table loan-mobile-cards w-100" id="tabelRiwayat">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>Laboratorium</th>
                                    <th>Tujuan</th>
                                    <th>Jam Masuk</th>
                                    <th>Jam Keluar</th>
                                    <th>Durasi</th>
                                    <th>Satpam Masuk</th>
                                    <th>Satpam Keluar</th>
                                    <th class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($riwayatPresensi as $index => $presensi)
                                    <tr>
                                        <td class="d-none d-md-table-cell">{{ $riwayatPresensi->firstItem() + $index }}</td>
                                        <td data-label="Tanggal" class="text-nowrap">
                                            <span class="fw-semibold">{{ $presensi->tanggal_presensi->format('d M Y') }}</span>
                                            <small class="text-muted d-block">{{ $presensi->tanggal_presensi->locale('id')->dayName }}</small>
                                        </td>
                                        <td data-label="Laboratorium">
                                            @if ($presensi->peminjamanLab && $presensi->peminjamanLab->lab)
                                                <span class="loan-badge is-primary">{{ $presensi->peminjamanLab->lab->nama_lab }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td data-label="Tujuan" class="loan-col-list">
                                            @if ($presensi->peminjamanLab)
                                                <span title="{{ $presensi->peminjamanLab->tujuan }}">
                                                    {{ Str::limit($presensi->peminjamanLab->tujuan, 45) }}
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td data-label="Jam Masuk" class="text-nowrap">
                                            @if ($presensi->jam_masuk)
                                                <span class="text-success fw-semibold">
                                                    <i class="bi bi-box-arrow-in-right me-1"></i>{{ $presensi->jam_masuk->setTimezone('Asia/Jakarta')->format('H:i') }} WIB
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td data-label="Jam Keluar" class="text-nowrap">
                                            @if ($presensi->jam_keluar)
                                                <span class="text-danger fw-semibold">
                                                    <i class="bi bi-box-arrow-right me-1"></i>{{ $presensi->jam_keluar->setTimezone('Asia/Jakarta')->format('H:i') }} WIB
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td data-label="Durasi" class="text-nowrap">
                                            @if ($presensi->jam_masuk && $presensi->jam_keluar)
                                                @php
                                                    $diffMinutes = $presensi->jam_masuk->diffInMinutes($presensi->jam_keluar);
                                                    $hours = floor($diffMinutes / 60);
                                                    $minutes = $diffMinutes % 60;
                                                @endphp
                                                <span class="loan-badge is-info">
                                                    {{ $hours > 0 ? $hours . ' jam ' : '' }}{{ $minutes }} menit
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td data-label="Satpam Masuk">
                                            @if ($presensi->satpamMasuk)
                                                <span>{{ $presensi->satpamMasuk->nama_asli }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td data-label="Satpam Keluar">
                                            @if ($presensi->satpamKeluar)
                                                <span>{{ $presensi->satpamKeluar->nama_asli }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td data-label="Status" class="text-center text-nowrap">
                                            @switch($presensi->status_presensi)
                                                @case('belum_hadir')
                                                    <span class="loan-badge is-warning"><i class="bi bi-clock"></i>Belum Hadir</span>
                                                    @break
                                                @case('menunggu_konfirmasi_masuk')
                                                    <span class="loan-badge is-info"><i class="bi bi-hourglass-split"></i>ACC Masuk</span>
                                                    @break
                                                @case('menunggu_konfirmasi_keluar')
                                                    <span class="loan-badge is-info"><i class="bi bi-hourglass-split"></i>ACC Keluar</span>
                                                    @break
                                                @case('didalam')
                                                    <span class="loan-badge is-success"><i class="bi bi-door-open-fill"></i>Di Dalam Lab</span>
                                                    @break
                                                @case('selesai')
                                                    <span class="loan-badge is-secondary"><i class="bi bi-check-all"></i>Selesai</span>
                                                    @break
                                                @case('tidak_hadir')
                                                    <span class="loan-badge is-danger"><i class="bi bi-x-circle-fill"></i>Tidak Hadir</span>
                                                    @break
                                                @default
                                                    <span class="loan-badge is-secondary">{{ $presensi->status_presensi }}</span>
                                            @endswitch
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    <div class="d-flex justify-content-center mt-3">
                        {{ $riwayatPresensi->links() }}
                    </div>
                @else
                    <div class="text-center py-5 px-3">
                        <div class="loan-icon-box icon-bg-indigo mx-auto mb-3" style="width: 56px; height: 56px; font-size: 1.5rem; border-radius: 16px;">
                            <i class="bi bi-clock-history"></i>
                        </div>
                        <h6 class="fw-bold mb-1">Belum Ada Riwayat Presensi</h6>
                        <p class="text-muted small mb-3">Catatan kehadiran kunjungan laboratorium Anda akan muncul di sini sesuai filter yang dipilih.</p>
                        <div class="d-flex flex-wrap justify-content-center gap-2">
                            @if ($hasActiveFilters)
                                <a href="{{ route('presensi.riwayat') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-4 fw-semibold">
                                    <i class="bi bi-arrow-counterclockwise me-1"></i>Reset Filter
                                </a>
                            @endif
                            <a href="{{ route('presensi.index') }}" class="btn btn-primary btn-sm rounded-pill px-4 fw-semibold">
                                <i class="bi bi-qr-code-scan me-1"></i>Ke Halaman Presensi
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
