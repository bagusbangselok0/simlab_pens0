{{-- Halaman untuk presensi mahasiswa yang telah disetujui meminjam lab --}}
@extends('layouts.app')

@section('styles')
    @include('pages.partials.mahasiswa-loan-styles')
@endsection

@section('content')
    @php
        $now = now('Asia/Jakarta');
        $startOfDay = $now->copy()->startOfDay();
        $endOfDay = $now->copy()->endOfDay();
        $batasMasuk = $now->copy()->setTime(21, 0, 0);
        $batasKeluar = $now->copy()->setTime(22, 0, 0);

        $sortedLoans = $peminjamanLabs->sortByDesc(function ($item) use ($startOfDay, $endOfDay) {
            $mulai = $item->waktu_mulai?->copy()->setTimezone('Asia/Jakarta');
            $selesai = $item->waktu_selesai?->copy()->setTimezone('Asia/Jakarta');
            $isToday = $mulai && $selesai && $mulai->lte($endOfDay) && $selesai->gte($startOfDay);
            $hasActiveAttendance = $item->presensiHariIni && in_array($item->presensiHariIni->status_presensi, [
                'didalam',
                'menunggu_konfirmasi_masuk',
                'menunggu_konfirmasi_keluar',
            ], true);

            return ($hasActiveAttendance ? 20 : 0) + ($isToday ? 10 : 0);
        })->values();

        $totalAktif = $sortedLoans->count();
        $jadwalHariIniCount = $sortedLoans->filter(function ($item) use ($startOfDay, $endOfDay) {
            $mulai = $item->waktu_mulai?->copy()->setTimezone('Asia/Jakarta');
            $selesai = $item->waktu_selesai?->copy()->setTimezone('Asia/Jakarta');
            return $mulai && $selesai && $mulai->lte($endOfDay) && $selesai->gte($startOfDay);
        })->count();
        $menungguSatpamCount = $sortedLoans->filter(function ($item) {
            return $item->presensiHariIni && in_array($item->presensiHariIni->status_presensi, [
                'menunggu_konfirmasi_masuk',
                'menunggu_konfirmasi_keluar',
            ], true);
        })->count();
        $sedangDidalamCount = $sortedLoans->filter(function ($item) {
            return $item->presensiHariIni && $item->presensiHariIni->status_presensi === 'didalam';
        })->count();
        $singleSatpamId = $satpamList->count() === 1 ? (int) $satpamList->first()->id : '';
    @endphp

    {{-- 4 Summary KPI Cards --}}
    <div class="row row-cols-2 row-cols-lg-4 g-2 g-sm-3 mb-3">
        <div class="col">
            <div class="loan-stat-card d-flex align-items-center justify-content-between gap-2">
                <div class="loan-stat-body min-w-0">
                    <div class="loan-stat-value">{{ $totalAktif }}</div>
                    <div class="loan-stat-label text-truncate">Total Jadwal Disetujui</div>
                </div>
                <div class="loan-stat-icon icon-bg-indigo">
                    <i class="bi bi-calendar2-check-fill"></i>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="loan-stat-card d-flex align-items-center justify-content-between gap-2">
                <div class="loan-stat-body min-w-0">
                    <div class="loan-stat-value">{{ $jadwalHariIniCount }}</div>
                    <div class="loan-stat-label text-truncate">Jadwal Hari Ini</div>
                </div>
                <div class="loan-stat-icon icon-bg-teal">
                    <i class="bi bi-qr-code-scan"></i>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="loan-stat-card d-flex align-items-center justify-content-between gap-2">
                <div class="loan-stat-body min-w-0">
                    <div class="loan-stat-value">{{ $menungguSatpamCount }}</div>
                    <div class="loan-stat-label text-truncate">Menunggu Satpam</div>
                </div>
                <div class="loan-stat-icon icon-bg-amber">
                    <i class="bi bi-hourglass-split"></i>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="loan-stat-card d-flex align-items-center justify-content-between gap-2">
                <div class="loan-stat-body min-w-0">
                    <div class="loan-stat-value">{{ $sedangDidalamCount }}</div>
                    <div class="loan-stat-label text-truncate">Sedang Di Dalam Lab</div>
                </div>
                <div class="loan-stat-icon icon-bg-green">
                    <i class="bi bi-door-open-fill"></i>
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
                        <div class="loan-icon-box icon-bg-teal">
                            <i class="bi bi-qr-code-scan"></i>
                        </div>
                        <div>
                            <h5 class="loan-section-title">Daftar Kunjungan &amp; Presensi Lab</h5>
                            <p class="loan-section-sub">Lakukan presensi masuk maupun keluar pada peminjaman ruang laboratorium yang telah disetujui.</p>
                        </div>
                    </div>
                    <div class="loan-header-actions d-flex flex-wrap align-items-center gap-2 flex-shrink-0">
                        <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold" onclick="window.location.reload()">
                            <i class="bi bi-arrow-clockwise me-1"></i>Segarkan Status
                        </button>
                        <a href="{{ route('presensi.riwayat') }}" class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold">
                            <i class="bi bi-clock-history me-1"></i>Riwayat Presensi
                        </a>
                    </div>
                </div>

                {{-- Compact Operational Rules Strip --}}
                <div class="loan-rule-chips mt-3">
                    <span class="loan-rule-chip"><i class="bi bi-box-arrow-in-right text-primary"></i>Presensi Masuk: maks. 21.00 WIB</span>
                    <span class="loan-rule-chip"><i class="bi bi-box-arrow-right text-danger"></i>Presensi Keluar: maks. 22.00 WIB</span>
                    <span class="loan-rule-chip"><i class="bi bi-shield-check text-success"></i>Wajib Konfirmasi Satpam Jaga</span>
                </div>
            </div>

            <div class="card-body px-3 px-sm-4 py-3">
                @if ($sortedLoans->count() > 0)
                    <div class="row g-3">
                        @foreach ($sortedLoans as $peminjaman)
                            @php
                                $waktuMulaiTz = $peminjaman->waktu_mulai->copy()->setTimezone('Asia/Jakarta');
                                $waktuSelesaiTz = $peminjaman->waktu_selesai->copy()->setTimezone('Asia/Jakarta');
                                $isScheduledToday = $waktuMulaiTz->lte($endOfDay) && $waktuSelesaiTz->gte($startOfDay);

                                $presensi = $peminjaman->presensiHariIni;
                                $statusPresensi = $presensi?->status_presensi ?? 'belum_hadir';

                                $bisaPresensiMasuk = $now->gte($waktuMulaiTz) && $now->lte($waktuSelesaiTz) && $now->lte($batasMasuk);
                                $bisaPresensiKeluar = $now->lte($batasKeluar);

                                $canPrint = !empty($peminjaman->ttd_mahasiswa_file)
                                    && !empty($peminjaman->ttd_plp_file)
                                    && !empty($peminjaman->ttd_kalab_file);

                                $cardStateClass = match ($statusPresensi) {
                                    'didalam' => 'is-inside',
                                    'menunggu_konfirmasi_masuk', 'menunggu_konfirmasi_keluar' => 'is-waiting',
                                    'selesai' => 'is-done',
                                    default => $bisaPresensiMasuk ? 'is-ready' : 'is-upcoming',
                                };

                                $step1Class = match ($statusPresensi) {
                                    'belum_hadir' => $bisaPresensiMasuk ? 'is-current' : '',
                                    'tidak_hadir' => '',
                                    default => 'is-done',
                                };
                                $step2Class = match ($statusPresensi) {
                                    'menunggu_konfirmasi_masuk' => 'is-warn',
                                    'didalam', 'menunggu_konfirmasi_keluar', 'selesai' => 'is-done',
                                    default => '',
                                };
                                $step3Class = match ($statusPresensi) {
                                    'didalam' => 'is-current',
                                    'menunggu_konfirmasi_keluar' => 'is-warn',
                                    'selesai' => 'is-done',
                                    default => '',
                                };
                                $step4Class = $statusPresensi === 'selesai' ? 'is-done' : '';

                                $assignedSatpamName = null;
                                if ($statusPresensi === 'menunggu_konfirmasi_keluar' && $presensi?->satpamKeluar) {
                                    $assignedSatpamName = $presensi->satpamKeluar->full_name ?: $presensi->satpamKeluar->nama_asli;
                                } elseif ($presensi?->satpamMasuk) {
                                    $assignedSatpamName = $presensi->satpamMasuk->full_name ?: $presensi->satpamMasuk->nama_asli;
                                }

                                $defaultSatpamForCard = $presensi?->satpam_masuk_id ?? $singleSatpamId;
                            @endphp

                            <div class="col-12 col-md-6 col-xl-4">
                                <div class="presensi-visit-card {{ $cardStateClass }} p-3 d-flex flex-column justify-content-between gap-3">
                                    <div>
                                        {{-- Top Header: Lab Name & Status Badge --}}
                                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                            <div class="min-w-0">
                                                <div class="d-flex flex-wrap align-items-center gap-1 mb-1">
                                                    <h6 class="fw-bold mb-0 text-truncate" style="font-size: 0.96rem;" title="{{ $peminjaman->lab?->nama_lab ?? '-' }}">
                                                        {{ $peminjaman->lab?->nama_lab ?? '-' }}
                                                    </h6>
                                                    @if ($isScheduledToday)
                                                        <span class="loan-badge is-primary" style="font-size: 0.67rem; padding: 0.18rem 0.5rem;">Hari Ini</span>
                                                    @endif
                                                </div>
                                                <small class="text-muted d-block">
                                                    {{ $peminjaman->lab?->kode_lab ?? '-' }}
                                                    @if ($peminjaman->lab?->lokasi)
                                                        &middot; {{ $peminjaman->lab->lokasi }}
                                                    @endif
                                                </small>
                                            </div>
                                            <div class="flex-shrink-0">
                                                @if ($statusPresensi === 'didalam')
                                                    <span class="loan-badge is-success"><i class="bi bi-door-open-fill"></i>Di Lab</span>
                                                @elseif ($statusPresensi === 'selesai')
                                                    <span class="loan-badge is-secondary"><i class="bi bi-check-all"></i>Selesai</span>
                                                @elseif ($statusPresensi === 'menunggu_konfirmasi_masuk')
                                                    <span class="loan-badge is-warning"><i class="bi bi-hourglass-split"></i>ACC Masuk</span>
                                                @elseif ($statusPresensi === 'menunggu_konfirmasi_keluar')
                                                    <span class="loan-badge is-warning"><i class="bi bi-hourglass-split"></i>ACC Keluar</span>
                                                @elseif ($statusPresensi === 'tidak_hadir')
                                                    <span class="loan-badge is-danger"><i class="bi bi-x-circle-fill"></i>Tidak Hadir</span>
                                                @else
                                                    <span class="loan-badge is-info"><i class="bi bi-clock"></i>Belum Masuk</span>
                                                @endif
                                            </div>
                                        </div>

                                        {{-- 4-Segment Compact Mini Stepper --}}
                                        <div class="presensi-mini-stepper mb-3" aria-label="Progres presensi harian">
                                            <div class="presensi-step-seg {{ $step1Class }}">
                                                <div class="presensi-step-bar"></div>
                                                <span class="presensi-step-label">Masuk</span>
                                            </div>
                                            <div class="presensi-step-seg {{ $step2Class }}">
                                                <div class="presensi-step-bar"></div>
                                                <span class="presensi-step-label">ACC Masuk</span>
                                            </div>
                                            <div class="presensi-step-seg {{ $step3Class }}">
                                                <div class="presensi-step-bar"></div>
                                                <span class="presensi-step-label">Di Lab</span>
                                            </div>
                                            <div class="presensi-step-seg {{ $step4Class }}">
                                                <div class="presensi-step-bar"></div>
                                                <span class="presensi-step-label">Selesai</span>
                                            </div>
                                        </div>

                                        {{-- Metadata Box --}}
                                        <div class="presensi-meta-box d-flex flex-column gap-1">
                                            <div>
                                                <span class="text-muted">Tujuan:</span>
                                                <span class="fw-semibold">{{ $peminjaman->tujuan }}</span>
                                            </div>
                                            <div>
                                                <span class="text-muted">Jadwal:</span>
                                                <span class="fw-semibold">{{ $waktuMulaiTz->format('d M Y, H:i') }} &ndash; {{ $waktuSelesaiTz->format('d M Y, H:i') }}</span>
                                            </div>

                                            @if ($presensi && $statusPresensi !== 'belum_hadir')
                                                <div class="d-flex flex-wrap gap-3 pt-1 mt-1 border-top border-secondary border-opacity-10">
                                                    @if ($presensi->jam_masuk)
                                                        <span class="text-success fw-semibold">
                                                            <i class="bi bi-box-arrow-in-right me-1"></i>Masuk {{ $presensi->jam_masuk->copy()->setTimezone('Asia/Jakarta')->format('H:i') }} WIB
                                                        </span>
                                                    @endif
                                                    @if ($presensi->jam_keluar)
                                                        <span class="text-danger fw-semibold">
                                                            <i class="bi bi-box-arrow-right me-1"></i>Keluar {{ $presensi->jam_keluar->copy()->setTimezone('Asia/Jakarta')->format('H:i') }} WIB
                                                        </span>
                                                    @endif
                                                </div>
                                            @endif

                                            @if ($assignedSatpamName)
                                                <div class="text-muted small">
                                                    <i class="bi bi-person-badge me-1"></i>Satpam: <strong class="text-body">{{ $assignedSatpamName }}</strong>
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    {{-- Action Buttons --}}
                                    <div class="d-flex flex-column gap-2">
                                        @if ($statusPresensi === 'belum_hadir')
                                            @if ($bisaPresensiMasuk)
                                                <button type="button"
                                                    class="btn btn-primary btn-sm w-100 rounded-pill fw-semibold py-2 btn-open-presensi"
                                                    data-tipe="masuk"
                                                    data-id="{{ (int) $peminjaman->id }}"
                                                    data-lab="{{ $peminjaman->lab?->nama_lab ?? '-' }}"
                                                    data-default-satpam="{{ $defaultSatpamForCard }}">
                                                    <i class="bi bi-box-arrow-in-right me-1"></i>Presensi Masuk Sekarang
                                                </button>
                                            @else
                                                <button type="button" class="btn btn-outline-secondary btn-sm w-100 rounded-pill fw-semibold py-2" disabled>
                                                    <i class="bi bi-clock me-1"></i>
                                                    @if ($now->lt($waktuMulaiTz))
                                                        Dibuka {{ $waktuMulaiTz->copy()->locale('id')->diffForHumans() }}
                                                    @elseif ($now->gt($waktuSelesaiTz))
                                                        Waktu peminjaman berakhir
                                                    @else
                                                        Ditutup (lewat 21:00 WIB)
                                                    @endif
                                                </button>
                                            @endif
                                        @elseif ($statusPresensi === 'menunggu_konfirmasi_masuk')
                                            <button type="button" class="btn btn-warning btn-sm w-100 rounded-pill fw-semibold py-2" disabled>
                                                <i class="bi bi-hourglass-split me-1"></i>Menunggu ACC Masuk Satpam
                                            </button>
                                        @elseif ($statusPresensi === 'didalam')
                                            @if ($bisaPresensiKeluar)
                                                <button type="button"
                                                    class="btn btn-danger btn-sm w-100 rounded-pill fw-semibold py-2 btn-open-presensi"
                                                    data-tipe="keluar"
                                                    data-id="{{ (int) $peminjaman->id }}"
                                                    data-lab="{{ $peminjaman->lab?->nama_lab ?? '-' }}"
                                                    data-default-satpam="{{ $defaultSatpamForCard }}">
                                                    <i class="bi bi-box-arrow-right me-1"></i>Presensi Keluar Sekarang
                                                </button>
                                            @else
                                                <button type="button" class="btn btn-outline-secondary btn-sm w-100 rounded-pill fw-semibold py-2" disabled>
                                                    <i class="bi bi-clock me-1"></i>Ditutup (lewat 22:00 WIB)
                                                </button>
                                            @endif
                                        @elseif ($statusPresensi === 'menunggu_konfirmasi_keluar')
                                            <button type="button" class="btn btn-warning btn-sm w-100 rounded-pill fw-semibold py-2" disabled>
                                                <i class="bi bi-hourglass-split me-1"></i>Menunggu ACC Keluar Satpam
                                            </button>
                                        @elseif ($statusPresensi === 'tidak_hadir')
                                            <button type="button" class="btn btn-outline-danger btn-sm w-100 rounded-pill fw-semibold py-2" disabled>
                                                <i class="bi bi-x-circle me-1"></i>Tidak Hadir
                                            </button>
                                        @else
                                            <button type="button" class="btn btn-outline-success btn-sm w-100 rounded-pill fw-semibold py-2" disabled>
                                                <i class="bi bi-check-circle me-1"></i>Presensi Hari Ini Selesai
                                            </button>
                                        @endif

                                        @if ($canPrint)
                                            <a href="{{ route('peminjaman.cetak', $peminjaman->id) }}" target="_blank"
                                                class="btn btn-outline-secondary btn-sm w-100 rounded-pill fw-semibold">
                                                <i class="bi bi-printer me-1"></i>Surat Izin PDF
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5 px-3">
                        <div class="loan-icon-box icon-bg-indigo mx-auto mb-3" style="width: 56px; height: 56px; font-size: 1.5rem; border-radius: 16px;">
                            <i class="bi bi-calendar-x"></i>
                        </div>
                        <h6 class="fw-bold mb-1">Belum Ada Peminjaman Lab yang Disetujui</h6>
                        <p class="text-muted small mb-3">Ajukan peminjaman ruang laboratorium terlebih dahulu dan tunggu persetujuan PLP &amp; Kalab untuk mulai melakukan presensi.</p>
                        <a href="{{ route('peminjaman.index') }}" class="btn btn-primary btn-sm rounded-pill px-4 fw-semibold">
                            <i class="bi bi-plus-lg me-1"></i>Ajukan Peminjaman Lab
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- Modal Presensi --}}
    <div class="modal fade loan-modal" id="presensiModal" tabindex="-1" aria-labelledby="presensiModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <form id="presensiForm" method="POST" action="javascript:void(0);" class="modal-content">
                @csrf
                <div class="modal-header">
                    <div class="d-flex align-items-center gap-2">
                        <span class="loan-heading-icon icon-bg-teal" id="modalHeadingIcon">
                            <i class="bi bi-qr-code-scan"></i>
                        </span>
                        <div>
                            <h5 class="modal-title fw-bold mb-0" id="presensiModalLabel" style="font-size: 1rem;">Presensi <span id="tipePresensi"></span></h5>
                            <small class="text-muted d-none d-sm-block">Pilih petugas satpam yang sedang berjaga di laboratorium.</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body px-3 px-sm-4 py-3">
                    <input type="hidden" id="peminjaman_id" name="peminjaman_id">
                    <input type="hidden" id="tipe_presensi" name="tipe_presensi">

                    <div class="loan-lab-context mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <span class="text-muted small d-block">Laboratorium</span>
                            <span class="fw-bold" id="modalLabBadge">-</span>
                        </div>
                        <span class="loan-badge is-info" id="modalBatasWaktu">Batas: 21:00 WIB</span>
                    </div>

                    <div class="mb-3">
                        <label for="satpam_id" class="form-label fw-semibold small">Pilih Satpam yang Bertugas <span class="text-danger">*</span></label>
                        <select class="form-select @error('satpam_id') is-invalid @enderror" id="satpam_id" name="satpam_id" required>
                            <option value="">-- Pilih Satpam Bertugas --</option>
                            @foreach ($satpamList as $satpam)
                                <option value="{{ $satpam->id }}">{{ $satpam->full_name }}</option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback">Silakan pilih satpam yang bertugas.</div>
                    </div>

                    <div class="loan-rules-box">
                        <div class="d-flex align-items-start gap-2 small">
                            <i class="bi bi-info-circle-fill text-primary mt-1 flex-shrink-0"></i>
                            <div>
                                <span id="modalInfoDesc">Setelah dikirim, petugas satpam akan menerima notifikasi konfirmasi dan status presensi Anda diperbarui otomatis.</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm rounded-pill px-4 fw-semibold" id="submitBtn">
                        <span class="spinner-border spinner-border-sm d-none me-1" role="status"></span>
                        <span id="submitText">Submit Presensi</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        function showPresensiModal(tipe, peminjamanId, labName, defaultSatpamId) {
            // Reset form terlebih dahulu SEBELUM mengisi input hidden!
            $('#presensiForm')[0].reset();
            $('.is-invalid').removeClass('is-invalid');

            $('#peminjaman_id').val(peminjamanId);
            $('#tipe_presensi').val(tipe);
            $('#modalLabBadge').text(labName || '-');

            if (defaultSatpamId) {
                $('#satpam_id').val(String(defaultSatpamId));
            }

            if (tipe === 'masuk') {
                $('#presensiModalLabel').text('Presensi Masuk');
                $('#modalHeadingIcon').attr('class', 'loan-heading-icon icon-bg-indigo').html('<i class="bi bi-box-arrow-in-right"></i>');
                $('#modalBatasWaktu').attr('class', 'loan-badge is-info').text('Batas Masuk: 21:00 WIB');
                $('#modalInfoDesc').text('Setelah dikirim, satpam bertugas akan mengonfirmasi kehadiran masuk Anda sebelum status berubah menjadi Di Dalam Lab.');
                $('#submitText').text('Kirim Presensi Masuk');
                $('#submitBtn').removeClass('btn-danger').addClass('btn-primary');
            } else {
                $('#presensiModalLabel').text('Presensi Keluar');
                $('#modalHeadingIcon').attr('class', 'loan-heading-icon icon-bg-red').html('<i class="bi bi-box-arrow-right"></i>');
                $('#modalBatasWaktu').attr('class', 'loan-badge is-warning').text('Batas Keluar: 22:00 WIB');
                $('#modalInfoDesc').text('Pastikan Anda telah meninggalkan ruangan dengan rapi sebelum mengirim presensi keluar ke petugas satpam.');
                $('#submitText').text('Kirim Presensi Keluar');
                $('#submitBtn').removeClass('btn-primary').addClass('btn-danger');
            }

            bootstrap.Modal.getOrCreateInstance(document.getElementById('presensiModal')).show();
        }

        $(document).ready(function() {
            $(document).on('click', '.btn-open-presensi', function() {
                showPresensiModal(
                    $(this).data('tipe'),
                    $(this).data('id'),
                    $(this).data('lab'),
                    $(this).data('default-satpam')
                );
            });

            $('#presensiForm').on('submit', function(e) {
                e.preventDefault();
                $('.is-invalid').removeClass('is-invalid');

                const $btn = $('#submitBtn');
                $btn.prop('disabled', true);
                $btn.find('.spinner-border').removeClass('d-none');

                $.ajax({
                    url: '{{ route('presensi.store') }}',
                    method: 'POST',
                    data: $(this).serialize(),
                    success: function(response) {
                        bootstrap.Modal.getOrCreateInstance(document.getElementById('presensiModal')).hide();
                        Swal.fire({
                            icon: 'success',
                            title: 'Presensi Terkirim',
                            text: response.message || 'Presensi berhasil diajukan.',
                            timer: 1800,
                            showConfirmButton: false
                        }).then(function() {
                            location.reload();
                        });
                    },
                    error: function(xhr) {
                        $btn.prop('disabled', false);
                        $btn.find('.spinner-border').addClass('d-none');

                        if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                            $.each(xhr.responseJSON.errors, function(field) {
                                $('#' + field).addClass('is-invalid');
                            });
                        }

                        const message = xhr.responseJSON?.message || 'Terjadi kesalahan saat mengirim presensi.';
                        Swal.fire({
                            icon: (xhr.status === 400 || xhr.status === 422) ? 'warning' : 'error',
                            title: 'Presensi Gagal',
                            text: message
                        });
                    }
                });
            });
        });
    </script>
@endsection
