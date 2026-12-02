<?php

namespace Tests\Feature;

use App\Models\Jabatan;
use App\Models\JadwalLab;
use App\Models\Lab;
use App\Models\LabManager;
use App\Models\LogbookPertemuan;
use App\Models\LogbookPraktikum;
use App\Models\PeriodeJadwal;
use App\Models\PeminjamanAlat;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DashboardUpgradeTest extends TestCase
{
    use RefreshDatabase;

    private User $kalab;
    private User $dosenBiasa;
    private User $plp;
    private User $mahasiswa;
    private Lab $lab;
    private PeriodeJadwal $periode;

    protected function setUp(): void
    {
        parent::setUp();

        // Tetapkan waktu pengujian ke hari Rabu pukul 09.00 WIB
        Carbon::setTestNow(Carbon::create(2026, 12, 2, 9, 0, 0, 'Asia/Jakarta'));

        DB::table('roles')->insert([
            ['id' => 1, 'nama_role' => 'Admin', 'slug' => 'admin'],
            ['id' => 2, 'nama_role' => 'Mahasiswa', 'slug' => 'mahasiswa'],
            ['id' => 3, 'nama_role' => 'PLP', 'slug' => 'plp'],
            ['id' => 4, 'nama_role' => 'Satpam', 'slug' => 'satpam'],
            ['id' => 5, 'nama_role' => 'Dosen', 'slug' => 'dosen'],
        ]);

        $jabatanKalab = Jabatan::create([
            'nama_jabatan' => 'Kepala Laboratorium',
            'slug' => 'kalab',
        ]);

        $this->kalab = User::create([
            'role_id' => 5,
            'jabatan_id' => $jabatanKalab->id,
            'nama_asli' => 'Kalab Pengampu',
            'nip' => '198001012005011001',
            'email' => 'kalab-dash@test.com',
            'password' => bcrypt('password'),
            'is_verified' => true,
            'is_active' => true,
        ]);

        $this->dosenBiasa = User::create([
            'role_id' => 5,
            'nama_asli' => 'Dosen Biasa',
            'nip' => '198501012010011002',
            'email' => 'dosen-dash@test.com',
            'password' => bcrypt('password'),
            'is_verified' => true,
            'is_active' => true,
        ]);

        $this->plp = User::create([
            'role_id' => 3,
            'nama_asli' => 'PLP Dashboard',
            'nip' => '198801012012011003',
            'email' => 'plp-dash@test.com',
            'password' => bcrypt('password'),
            'is_verified' => true,
            'is_active' => true,
        ]);

        $this->mahasiswa = User::create([
            'role_id' => 2,
            'nama_asli' => 'Mahasiswa Dashboard',
            'nrp' => '3125500077',
            'email' => 'mhs-dash@test.com',
            'password' => bcrypt('password'),
            'is_verified' => true,
            'is_active' => true,
        ]);

        $this->lab = Lab::create([
            'nama_lab' => 'Lab Database',
            'kode_lab' => 'L-203',
            'lokasi' => 'Lantai 2',
            'bisa_dipinjam_ruangan' => true,
        ]);

        LabManager::create([
            'lab_id' => $this->lab->id,
            'kalab_id' => $this->kalab->id,
            'plp_id' => $this->plp->id,
        ]);

        $this->periode = PeriodeJadwal::create([
            'nama_periode' => 'Semester Ganjil 2026/2027',
            'semester' => 'Ganjil',
            'tahun_ajaran' => '2026/2027',
            'is_active' => true,
        ]);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_kalab_who_teaches_sees_dir_action_today_schedule_and_logbook_section(): void
    {
        JadwalLab::create([
            'periode_jadwal_id' => $this->periode->id,
            'lab_id' => $this->lab->id,
            'nama_ruangan' => 'Lab L-203',
            'hari' => 'Rabu',
            'jam_ke_mulai' => 1,
            'jam_ke_selesai' => 2,
            'waktu_mulai' => '08.00',
            'waktu_berakhir' => '09.40',
            'mata_kuliah' => 'Sistem Basis Data',
            'jenis' => 'Praktek',
            'kelas' => '2D3TI',
            'dosen_id' => $this->kalab->id,
            'nama_dosen' => 'Kalab Pengampu',
        ]);

        $book = LogbookPraktikum::create([
            'lab_id' => $this->lab->id,
            'plp_id' => $this->plp->id,
            'dosen_id' => $this->kalab->id,
            'nama_mk' => 'Sistem Basis Data',
            'kelas' => '2D3TI',
            'hari' => 'Rabu',
            'semester' => '3',
            'tahun_akademik' => '2026/2027',
            'jam_default' => '08.00 - 09.40',
        ]);

        LogbookPertemuan::create([
            'logbook_praktikum_id' => $book->id,
            'minggu_ke' => 4,
            'judul_praktikum' => 'Normalisasi Database',
            'tanggal_pelaksanaan' => '2026-12-02',
            'jam_pelaksanaan' => '08.00 - 09.40',
            'peralatan' => [],
            'status' => LogbookPertemuan::STATUS_PENDING_DOSEN,
            'submitted_at' => now(),
        ]);

        $response = $this->actingAs($this->kalab)->get(route('dashboard'));
        $response->assertStatus(200);

        // Quick action DIR Kalab + Jadwal Mengajar Hari Ini + Statistik & Antrean Logbook + Statistik Kalab
        $response->assertSee(route('inventaris-ruangan.index'), false);
        $response->assertSee('Daftar Inventaris (DIR)');
        $response->assertSee('Jadwal Mengajar Hari Ini');
        $response->assertSee('Sistem Basis Data');
        $response->assertSee('Lab L-203');
        $response->assertSee('Logbook Praktikum yang Anda Ampu');
        $response->assertSee('Normalisasi Database');
        $response->assertSee('Statistik Laboratorium Anda');
    }

    public function test_dosen_non_kalab_sees_today_schedule_and_logbook_without_kalab_actions(): void
    {
        JadwalLab::create([
            'periode_jadwal_id' => $this->periode->id,
            'lab_id' => $this->lab->id,
            'nama_ruangan' => 'Lab L-203',
            'hari' => 'Rabu',
            'jam_ke_mulai' => 3,
            'jam_ke_selesai' => 4,
            'waktu_mulai' => '09.40',
            'waktu_berakhir' => '11.20',
            'mata_kuliah' => 'Algoritma Pemrograman',
            'jenis' => 'Teori & Praktek',
            'kelas' => '1D3TI',
            'dosen_id' => null,
            'nama_dosen' => 'Dosen Biasa',
        ]);

        $response = $this->actingAs($this->dosenBiasa)->get(route('dashboard'));
        $response->assertStatus(200);

        $response->assertSee('Jadwal Mengajar Hari Ini');
        $response->assertSee('Algoritma Pemrograman');
        $response->assertSee('Menunggu TTD Logbook');
        $response->assertDontSee('Daftar Inventaris (DIR)');
        $response->assertDontSee('Statistik Laboratorium Anda');
    }

    public function test_mahasiswa_dashboard_includes_jadwal_lab_and_riwayat_presensi_quick_actions(): void
    {
        $response = $this->actingAs($this->mahasiswa)->get(route('dashboard'));
        $response->assertStatus(200);

        $response->assertSee(route('jadwal-lab.index'), false);
        $response->assertSee('Jadwal Lab');
        $response->assertSee(route('presensi.riwayat'), false);
        $response->assertSee('Riwayat Presensi');
        $response->assertSee('Status Alur Peminjaman Terkini');
        $response->assertSee('Eksplorasi Laboratorium Kampus');
    }

    public function test_plp_dashboard_includes_core_quick_actions_and_praktikum_hari_ini_widget(): void
    {
        $book = LogbookPraktikum::create([
            'lab_id' => $this->lab->id,
            'plp_id' => $this->plp->id,
            'dosen_id' => $this->dosenBiasa->id,
            'nama_mk' => 'Pemrograman Lanjut',
            'kelas' => '2D4TI',
            'hari' => 'Rabu',
            'semester' => '3',
            'tahun_akademik' => '2026/2027',
            'jam_default' => '13.00 - 14.40',
        ]);

        LogbookPertemuan::create([
            'logbook_praktikum_id' => $book->id,
            'minggu_ke' => 1,
            'judul_praktikum' => 'Pengenalan OOP',
            'tanggal_pelaksanaan' => '2026-11-25',
            'jam_pelaksanaan' => '13.00 - 14.40',
            'peralatan' => [],
            'status' => LogbookPertemuan::STATUS_DRAFT,
        ]);

        LogbookPertemuan::create([
            'logbook_praktikum_id' => $book->id,
            'minggu_ke' => 2,
            'judul_praktikum' => 'Inheritance & Polymorphism',
            'tanggal_pelaksanaan' => '2026-11-26',
            'jam_pelaksanaan' => '13.00 - 14.40',
            'peralatan' => [],
            'status' => LogbookPertemuan::STATUS_REJECTED,
            'rejection_note' => 'Lengkapi daftar alat',
        ]);

        PeminjamanAlat::create([
            'kode_peminjaman' => 'PA-LATE-001',
            'mahasiswa_id' => $this->mahasiswa->id,
            'lab_id' => $this->lab->id,
            'plp_id' => $this->plp->id,
            'keperluan' => 'Praktikum Mandiri',
            'waktu_pinjam' => now()->subDays(3),
            'rencana_kembali' => now()->subDay(),
            'status' => 'sedang_dipinjam',
        ]);

        $response = $this->actingAs($this->plp)->get(route('dashboard'));
        $response->assertStatus(200);

        // Quick action baru PLP
        $response->assertSee(route('logbook.index'), false);
        $response->assertSee('Logbook Praktikum');
        $response->assertSee(route('jadwal-lab.index'), false);
        $response->assertSee('Jadwal Lab');
        $response->assertSee(route('inventaris-ruangan.index'), false);
        $response->assertSee('Daftar Inventaris');
        $response->assertSee(route('inventaris.index'), false);
        $response->assertSee('Master Inventaris');

        // Widget Praktikum Hari Ini & Ringkasan Logbook PLP
        $response->assertSee('Praktikum Hari Ini');
        $response->assertSee('Pemrograman Lanjut');
        $response->assertSee('Belum Diisi (Minggu ke-3)');
        $response->assertSee(route('logbook.show', $book->id), false);
        $response->assertSee('Ringkasan Logbook Praktikum Anda');
        $response->assertSee('Draft Logbook');
        $response->assertSee('Perlu Revisi');
        $response->assertSee('Menunggu TTD');
        $response->assertSee('Disetujui Dosen');

        // Lab Kelolaan & Alat Terlambat Dikembalikan
        $response->assertSee('Lab Kelolaan Saya');
        $response->assertSee('Alat Terlambat');
        $response->assertSee('Alat Terlambat Dikembalikan');
        $response->assertSee('PA-LATE-001');
    }
}
