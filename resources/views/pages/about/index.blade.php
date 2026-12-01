@extends('layouts.app')

@section('styles')
<style>
    .about-hero-card {
        position: relative;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        border-radius: 1rem;
        background: linear-gradient(135deg, rgba(var(--bs-primary-rgb), 0.09) 0%, rgba(var(--bs-primary-rgb), 0.02) 60%, #ffffff 100%);
    }
    .about-logo-box {
        width: 72px;
        height: 72px;
        min-width: 72px;
        border-radius: 1.1rem;
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.06);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0.65rem;
    }
    .about-logo-box img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }
    .about-pill-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.3rem 0.75rem;
        border-radius: 999px;
        font-size: 0.76rem;
        font-weight: 600;
        background-color: rgba(var(--bs-primary-rgb), 0.12);
        color: var(--bs-primary, #435ebe);
        border: 1px solid rgba(var(--bs-primary-rgb), 0.22);
    }
    .about-section-card {
        border: 1px solid #e2e8f0;
        border-radius: 0.85rem;
        background-color: #ffffff;
        transition: transform 0.18s ease, box-shadow 0.18s ease;
    }
    .about-feature-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
    }
    .about-icon-badge {
        width: 44px;
        height: 44px;
        min-width: 44px;
        border-radius: 0.75rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }
    .about-icon-badge .bi {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        line-height: 1;
    }
    .about-icon-badge .bi::before {
        vertical-align: 0 !important;
        line-height: 1;
    }
    .about-icon-blue   { background-color: #eff6ff; color: #1d4ed8; }
    .about-icon-emerald{ background-color: #ecfdf5; color: #047857; }
    .about-icon-amber  { background-color: #fffbeb; color: #b45309; }
    .about-icon-indigo { background-color: #eef2ff; color: #4338ca; }
    .about-icon-cyan   { background-color: #ecfeff; color: #0e7490; }
    .about-icon-rose   { background-color: #fff1f2; color: #be123c; }

    .about-subtext {
        color: #475569;
    }
    .about-accent-icon {
        color: var(--bs-primary, #435ebe);
    }
    .about-step-num {
        width: 30px;
        height: 30px;
        min-width: 30px;
        border-radius: 999px;
        background-color: var(--bs-primary, #435ebe);
        color: #ffffff;
        font-weight: 700;
        font-size: 0.82rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .about-role-item {
        padding: 0.8rem 0.95rem;
        border-radius: 0.7rem;
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
    }
    .about-info-banner {
        border-radius: 0.85rem;
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
    }

    /* Dark Mode Contrast */
    html[data-bs-theme="dark"] .about-hero-card {
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.16) 0%, #1e1e2d 70%);
        border-color: rgba(255, 255, 255, 0.1);
    }
    html[data-bs-theme="dark"] .about-logo-box {
        background-color: #252538;
        border-color: rgba(255, 255, 255, 0.12);
    }
    html[data-bs-theme="dark"] .about-pill-badge {
        background-color: rgba(99, 102, 241, 0.2);
        color: #bfdbfe;
        border-color: rgba(147, 197, 253, 0.3);
    }
    html[data-bs-theme="dark"] .about-section-card {
        background-color: #1e1e2d;
        border-color: rgba(255, 255, 255, 0.09);
    }
    html[data-bs-theme="dark"] .about-subtext {
        color: #94a3b8;
    }
    html[data-bs-theme="dark"] .about-accent-icon {
        color: #93c5fd !important;
    }
    html[data-bs-theme="dark"] .about-icon-blue   { background-color: rgba(59, 130, 246, 0.18); color: #93c5fd; }
    html[data-bs-theme="dark"] .about-icon-emerald{ background-color: rgba(16, 185, 129, 0.18); color: #6ee7b7; }
    html[data-bs-theme="dark"] .about-icon-amber  { background-color: rgba(245, 158, 11, 0.18); color: #fcd34d; }
    html[data-bs-theme="dark"] .about-icon-indigo { background-color: rgba(99, 102, 241, 0.2);  color: #c7d2fe; }
    html[data-bs-theme="dark"] .about-icon-cyan   { background-color: rgba(6, 182, 212, 0.18);  color: #67e8f9; }
    html[data-bs-theme="dark"] .about-icon-rose   { background-color: rgba(244, 63, 94, 0.18);  color: #fda4af; }

    html[data-bs-theme="dark"] .about-role-item,
    html[data-bs-theme="dark"] .about-info-banner {
        background-color: #252538;
        border-color: rgba(255, 255, 255, 0.08);
    }

    @media (max-width: 575.98px) {
        .about-logo-box {
            width: 58px;
            height: 58px;
            min-width: 58px;
        }
    }
</style>
@endsection

@section('content')
<section class="section">
    {{-- Hero Identitas Aplikasi --}}
    <div class="card about-hero-card shadow-sm mb-4">
        <div class="card-body p-3 p-sm-4 p-lg-5">
            <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center gap-3 gap-md-4">
                <div class="about-logo-box">
                    <img src="{{ asset('images/logo/SIMLAB_logo1.png') }}" alt="Logo SIMLAB">
                </div>
                <div class="flex-grow-1">
                    <span class="about-pill-badge mb-2">
                        <i class="bi bi-mortarboard-fill"></i> Layanan Digital Laboratorium Kampus
                    </span>
                    <h4 class="fw-bold mb-2">SIMLAB — Sistem Informasi Manajemen Laboratorium</h4>
                    <p class="about-subtext mb-0">
                        <strong>SIMLAB</strong> adalah portal layanan terpadu yang mendukung kegiatan operasional, administrasi, dan perkuliahan praktikum di lingkungan laboratorium <strong>Politeknik Elektronika Negeri Surabaya (PENS) Kampus Sumenep</strong>. Aplikasi ini hadir untuk mempermudah sivitas akademika dalam mengakses jadwal laboratorium, mengajukan peminjaman ruang maupun peralatan, mencatat kehadiran aktivitas laboratorium, serta mendokumentasikan pelaksanaan praktikum secara tertib dan transparan.
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Layanan Utama --}}
    <div class="mb-4">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div>
                <h5 class="fw-bold mb-0">Layanan Utama Aplikasi</h5>
                <small class="about-subtext">Fasilitas yang tersedia untuk menunjang kegiatan akademik di laboratorium</small>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-12 col-md-6 col-xl-4">
                <div class="card about-section-card about-feature-card h-100 mb-0">
                    <div class="card-body p-3 p-sm-4">
                        <div class="d-flex align-items-center gap-3 mb-2">
                            <div class="about-icon-badge about-icon-blue">
                                <i class="bi bi-calendar-week"></i>
                            </div>
                            <h6 class="fw-bold mb-0">Jadwal Pemakaian Lab</h6>
                        </div>
                        <p class="about-subtext small mb-0">
                            Menyajikan jadwal penggunaan setiap ruang laboratorium pada periode akademik berjalan serta ringkasan jadwal mengajar bagi dosen pengampu yang dapat diunduh kapan saja.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-xl-4">
                <div class="card about-section-card about-feature-card h-100 mb-0">
                    <div class="card-body p-3 p-sm-4">
                        <div class="d-flex align-items-center gap-3 mb-2">
                            <div class="about-icon-badge about-icon-indigo">
                                <i class="bi bi-building-check"></i>
                            </div>
                            <h6 class="fw-bold mb-0">Peminjaman Ruang Lab</h6>
                        </div>
                        <p class="about-subtext small mb-0">
                            Memfasilitasi permohonan izin pemakaian ruang laboratorium untuk kegiatan tugas akhir, proyek, maupun kegiatan akademik lainnya lengkap dengan pemantauan status persetujuan dan bukti izin resmi.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-xl-4">
                <div class="card about-section-card about-feature-card h-100 mb-0">
                    <div class="card-body p-3 p-sm-4">
                        <div class="d-flex align-items-center gap-3 mb-2">
                            <div class="about-icon-badge about-icon-emerald">
                                <i class="bi bi-tools"></i>
                            </div>
                            <h6 class="fw-bold mb-0">Peminjaman Peralatan</h6>
                        </div>
                        <p class="about-subtext small mb-0">
                            Mendukung pengajuan peminjaman instrumen dan perlengkapan praktikum secara terdata, mulai dari pengecekan ketersediaan alat, serah terima pengambilan, hingga verifikasi pengembalian.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-xl-4">
                <div class="card about-section-card about-feature-card h-100 mb-0">
                    <div class="card-body p-3 p-sm-4">
                        <div class="d-flex align-items-center gap-3 mb-2">
                            <div class="about-icon-badge about-icon-amber">
                                <i class="bi bi-person-check"></i>
                            </div>
                            <h6 class="fw-bold mb-0">Presensi Aktivitas Lab</h6>
                        </div>
                        <p class="about-subtext small mb-0">
                            Mencatat waktu masuk dan selesai beraktivitas di ruang laboratorium yang terkoordinasi bersama petugas keamanan dan pengelola laboratorium demi kenyamanan serta ketertiban bersama.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-xl-4">
                <div class="card about-section-card about-feature-card h-100 mb-0">
                    <div class="card-body p-3 p-sm-4">
                        <div class="d-flex align-items-center gap-3 mb-2">
                            <div class="about-icon-badge about-icon-cyan">
                                <i class="bi bi-journal-text"></i>
                            </div>
                            <h6 class="fw-bold mb-0">Logbook Praktikum</h6>
                        </div>
                        <p class="about-subtext small mb-0">
                            Mendokumentasikan pelaksanaan praktikum mingguan, pemakaian alat dan bahan, catatan kendala di kelas, serta pengesahan tanda tangan oleh perwakilan mahasiswa, PLP, dan dosen pengampu.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-xl-4">
                <div class="card about-section-card about-feature-card h-100 mb-0">
                    <div class="card-body p-3 p-sm-4">
                        <div class="d-flex align-items-center gap-3 mb-2">
                            <div class="about-icon-badge about-icon-rose">
                                <i class="bi bi-box-seam"></i>
                            </div>
                            <h6 class="fw-bold mb-0">Daftar Inventaris Ruangan</h6>
                        </div>
                        <p class="about-subtext small mb-0">
                            Membantu pengelola laboratorium menjaga keteraturan pencatatan sarana, penempatan unit peralatan per ruangan, serta pemantauan kelayakan kondisi fasilitas praktikum.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Peran Pengguna & Panduan Layanan --}}
    <div class="row g-4 mb-4">
        {{-- Kolom Kiri: Peran Pengguna --}}
        <div class="col-12 col-lg-6">
            <div class="card about-section-card h-100 mb-0">
                <div class="card-body p-3 p-sm-4">
                    <h5 class="fw-bold mb-1">
                        <i class="bi bi-people-fill about-accent-icon me-2"></i>Pengguna Layanan
                    </h5>
                    <p class="about-subtext small mb-3">
                        SIMLAB menghubungkan seluruh unsur pelaksana kegiatan laboratorium sesuai peran akademiknya:
                    </p>

                    <div class="d-flex flex-column gap-2">
                        <div class="about-role-item">
                            <div class="fw-bold mb-1"><i class="bi bi-person-vcard about-accent-icon me-1"></i> Mahasiswa</div>
                            <div class="about-subtext small">
                                Melihat jadwal laboratorium, mengajukan peminjaman ruang atau peralatan praktikum, mengisi presensi pemakaian ruang, serta mengunduh dokumen bukti izin yang telah disetujui.
                            </div>
                        </div>

                        <div class="about-role-item">
                            <div class="fw-bold mb-1"><i class="bi bi-person-workspace about-accent-icon me-1"></i> Dosen & Kepala Laboratorium</div>
                            <div class="about-subtext small">
                                Memantau jadwal mengajar di laboratorium, memeriksa dan mengesahkan logbook praktikum mata kuliah yang diampu, serta meninjau permohonan pemakaian laboratorium binaan bagi Kepala Laboratorium.
                            </div>
                        </div>

                        <div class="about-role-item">
                            <div class="fw-bold mb-1"><i class="bi bi-person-gear about-accent-icon me-1"></i> Pranata Laboratorium Pendidikan (PLP)</div>
                            <div class="about-subtext small">
                                Mengelola operasional harian laboratorium, memverifikasi peminjaman ruang dan serah terima alat, menyusun jadwal pemakaian ruang, serta mendokumentasikan logbook praktikum.
                            </div>
                        </div>

                        <div class="about-role-item">
                            <div class="fw-bold mb-1"><i class="bi bi-shield-check about-accent-icon me-1"></i> Petugas Keamanan Kampus</div>
                            <div class="about-subtext small">
                                Memvalidasi kehadiran masuk dan selesai pengguna ruang laboratorium guna mendukung keamanan fasilitas kampus di jam kerja maupun jam tambahan.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Alur & Tata Tertib Penggunaan --}}
        <div class="col-12 col-lg-6">
            <div class="card about-section-card h-100 mb-0">
                <div class="card-body p-3 p-sm-4 d-flex flex-column justify-content-between">
                    <div>
                        <h5 class="fw-bold mb-1">
                            <i class="bi bi-compass-fill about-accent-icon me-2"></i>Alur Umum & Etika Layanan
                        </h5>
                        <p class="about-subtext small mb-3">
                            Empat langkah sederhana untuk memanfaatkan layanan laboratorium secara tertib:
                        </p>

                        <div class="d-flex flex-column gap-3 mb-4">
                            <div class="d-flex align-items-start gap-3">
                                <span class="about-step-num">1</span>
                                <div>
                                    <div class="fw-semibold">Lengkapi Profil & Tanda Tangan Digital</div>
                                    <div class="about-subtext small">Pastikan data diri, nomor kontak aktif, dan tanda tangan pada menu Profil telah terverifikasi sebelum mengajukan permohonan.</div>
                                </div>
                            </div>

                            <div class="d-flex align-items-start gap-3">
                                <span class="about-step-num">2</span>
                                <div>
                                    <div class="fw-semibold">Periksa Jadwal & Ketersediaan Fasilitas</div>
                                    <div class="about-subtext small">Cek jadwal pemakaian ruang atau daftar peralatan laboratorium agar waktu permohonan tidak berbenturan dengan perkuliahan aktif.</div>
                                </div>
                            </div>

                            <div class="d-flex align-items-start gap-3">
                                <span class="about-step-num">3</span>
                                <div>
                                    <div class="fw-semibold">Ajukan Permohonan & Pantau Persetujuan</div>
                                    <div class="about-subtext small">Isi formulir keperluan secara jelas dan pantau pemberitahuan status persetujuan dari pengelola laboratorium melalui aplikasi.</div>
                                </div>
                            </div>

                            <div class="d-flex align-items-start gap-3">
                                <span class="about-step-num">4</span>
                                <div>
                                    <div class="fw-semibold">Patuhi Tata Tertib & Pengembalian Tepat Waktu</div>
                                    <div class="about-subtext small">Lakukan konfirmasi kehadiran saat beraktivitas di laboratorium serta kembalikan peralatan dalam keadaan lengkap dan bersih sesuai jadwal.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="about-info-banner p-3">
                        <div class="fw-bold small mb-1">
                            <i class="bi bi-exclamation-circle-fill text-warning me-1"></i> Komitmen Ketertiban & Kerahasiaan Akun
                        </div>
                        <p class="about-subtext small mb-0">
                            Setiap akun bersifat pribadi dan melekat pada identitas akademik pengguna. Jaga kerahasiaan kata sandi Anda, selalu keluar (<em>Logout</em>) setelah menggunakan perangkat bersama, dan hubungi PLP atau pengelola laboratorium terkait apabila memerlukan bantuan layanan di laboratorium.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Informasi Institusi --}}
    <div class="card about-section-card mb-0">
        <div class="card-body p-3 p-sm-4 d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2">
            <div>
                <h6 class="fw-bold mb-1">Unit Laboratorium — PENS Kampus Sumenep (PSDKU)</h6>
                <small class="about-subtext">Mendukung kegiatan praktikum, penelitian terapan, dan layanan akademik sivitas kampus.</small>
            </div>
            <a href="{{ route('dashboard') }}" class="btn btn-outline-primary btn-sm text-nowrap">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
            </a>
        </div>
    </div>
</section>
@endsection
