<?php

namespace Tests\Feature;

use App\Models\PeminjamanLab;
use App\Models\PresensiLab;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PresensiNotificationTest extends TestCase
{
    use RefreshDatabase;

    private function setupRelationalData()
    {
        $roleIdMahasiswa = DB::table('roles')->insertGetId([
            'nama_role' => 'Mahasiswa',
            'slug' => 'mahasiswa',
        ]);
        $roleIdSatpam = DB::table('roles')->insertGetId([
            'nama_role' => 'Satpam',
            'slug' => 'satpam',
        ]);

        $mahasiswa = User::create([
            'role_id' => $roleIdMahasiswa,
            'nama_asli' => 'Mahasiswa Test',
            'email' => 'mhs@example.com',
            'password' => bcrypt('password'),
            'is_verified' => true,
            'is_active' => true,
        ]);

        $satpam = User::create([
            'role_id' => $roleIdSatpam,
            'nama_asli' => 'Satpam Test',
            'email' => 'satpam@example.com',
            'password' => bcrypt('password'),
            'is_verified' => true,
            'is_active' => true,
        ]);

        $labId = DB::table('labs')->insertGetId([
            'nama_lab' => 'Lab Komputer Test',
            'kode_lab' => 'LAB-KOM-' . uniqid(),
            'lokasi' => 'Lantai 1',
        ]);

        $roleIdPlp = DB::table('roles')->insertGetId([
            'nama_role' => 'PLP',
            'slug' => 'plp',
        ]);
        $plp = User::create([
            'role_id' => $roleIdPlp,
            'nama_asli' => 'PLP User',
            'email' => 'plp_notif@example.com',
            'password' => bcrypt('password'),
            'is_verified' => true,
            'is_active' => true,
        ]);
        $managerId = DB::table('lab_managers')->insertGetId([
            'lab_id' => $labId,
            'plp_id' => $plp->id,
            'kalab_id' => $plp->id,
        ]);

        return [
            'mahasiswa' => $mahasiswa,
            'satpam' => $satpam,
            'lab_id' => $labId,
            'manager_id' => $managerId,
        ];
    }

    public function test_it_creates_notification_for_satpam_when_presensi_is_submitted()
    {
        $data = $this->setupRelationalData();

        $waktuMulai = Carbon::today()->setTime(8, 0, 0);
        $waktuSelesai = Carbon::today()->addDays(1)->setTime(17, 0, 0);

        $peminjaman = PeminjamanLab::create([
            'mahasiswa_id' => $data['mahasiswa']->id,
            'lab_id' => $data['lab_id'],
            'lab_manager_id' => $data['manager_id'],
            'tujuan' => 'Test Presensi Notification',
            'waktu_mulai' => $waktuMulai,
            'waktu_selesai' => $waktuSelesai,
            'status' => 'disetujui',
        ]);

        $this->actingAs($data['mahasiswa']);

        Carbon::setTestNow(Carbon::today()->setTime(10, 0, 0));
        $response = $this->post(route('presensi.store'), [
            'peminjaman_id' => $peminjaman->id,
            'tipe_presensi' => 'masuk',
            'satpam_id' => $data['satpam']->id,
        ]);

        $response->assertStatus(302);
        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $data['satpam']->id,
            'notifiable_type' => User::class,
        ]);
    }

    public function test_satpam_can_record_exit_without_student_request_and_is_saved_as_exit_guard()
    {
        $data = $this->setupRelationalData();
        $satpamPengganti = User::create([
            'role_id' => $data['satpam']->role_id,
            'nama_asli' => 'Satpam Pengganti',
            'email' => 'satpam-pengganti@example.com',
            'password' => bcrypt('password'),
            'is_verified' => true,
            'is_active' => true,
        ]);

        $peminjaman = PeminjamanLab::create([
            'mahasiswa_id' => $data['mahasiswa']->id,
            'lab_id' => $data['lab_id'],
            'lab_manager_id' => $data['manager_id'],
            'tujuan' => 'Test Presensi Keluar',
            'waktu_mulai' => Carbon::today()->setTime(8, 0, 0),
            'waktu_selesai' => Carbon::today()->setTime(17, 0, 0),
            'status' => 'disetujui',
        ]);
        $presensi = PresensiLab::create([
            'peminjaman_lab_id' => $peminjaman->id,
            'mahasiswa_id' => $data['mahasiswa']->id,
            'tanggal_presensi' => Carbon::today()->toDateString(),
            'satpam_masuk_id' => $data['satpam']->id,
            'status_presensi' => 'didalam',
        ]);

        Carbon::setTestNow(Carbon::today()->setTime(16, 30, 0));
        $this->actingAs($satpamPengganti)
            ->patch(route('satpam.confirm', $presensi->id), ['action' => 'mark_exited'])
            ->assertRedirect();

        $this->assertDatabaseHas('presensi_lab', [
            'id' => $presensi->id,
            'status_presensi' => 'selesai',
            'satpam_keluar_id' => $satpamPengganti->id,
            'jam_keluar' => Carbon::now('Asia/Jakarta')->toDateTimeString(),
        ]);
    }

    public function test_satpam_and_admin_can_view_konfirmasi_presensi_and_fetch_json_queue(): void
    {
        $data = $this->setupRelationalData();
        $roleIdAdmin = DB::table('roles')->insertGetId([
            'nama_role' => 'Admin',
            'slug' => 'admin',
        ]);
        $admin = User::create([
            'role_id' => $roleIdAdmin,
            'nama_asli' => 'Admin Test',
            'email' => 'admin_konf@example.com',
            'password' => bcrypt('password'),
            'is_verified' => true,
            'is_active' => true,
        ]);

        $peminjaman = PeminjamanLab::create([
            'mahasiswa_id' => $data['mahasiswa']->id,
            'lab_id' => $data['lab_id'],
            'lab_manager_id' => $data['manager_id'],
            'tujuan' => 'Praktikum Mandiri',
            'waktu_mulai' => Carbon::today()->setTime(8, 0, 0),
            'waktu_selesai' => Carbon::today()->setTime(17, 0, 0),
            'status' => 'disetujui',
        ]);

        PresensiLab::create([
            'peminjaman_lab_id' => $peminjaman->id,
            'mahasiswa_id' => $data['mahasiswa']->id,
            'tanggal_presensi' => Carbon::today()->toDateString(),
            'satpam_masuk_id' => $data['satpam']->id,
            'status_presensi' => 'didalam',
            'jam_masuk' => Carbon::today()->setTime(8, 5, 0),
        ]);

        $this->actingAs($data['satpam'])
            ->get(route('satpam.presensi'))
            ->assertStatus(200)
            ->assertSee('Konfirmasi Presensi Laboratorium');

        $jsonRes = $this->actingAs($admin)
            ->getJson(route('satpam.presensi'));

        $jsonRes->assertStatus(200)
            ->assertJsonPath('stats.didalam', 1)
            ->assertJsonPath('data.0.status_presensi', 'didalam')
            ->assertJsonPath('data.0.can_mark_exited', true);
    }

    public function test_unassigned_satpam_must_claim_before_approving_and_admin_preserves_assigned_satpam(): void
    {
        $data = $this->setupRelationalData();
        $satpamLain = User::create([
            'role_id' => $data['satpam']->role_id,
            'nama_asli' => 'Satpam Lain',
            'email' => 'satpam-lain@example.com',
            'password' => bcrypt('password'),
            'is_verified' => true,
            'is_active' => true,
        ]);

        $roleIdAdmin = DB::table('roles')->insertGetId([
            'nama_role' => 'Admin',
            'slug' => 'admin',
        ]);
        $admin = User::create([
            'role_id' => $roleIdAdmin,
            'nama_asli' => 'Admin Test',
            'email' => 'admin_guard@example.com',
            'password' => bcrypt('password'),
            'is_verified' => true,
            'is_active' => true,
        ]);

        $peminjaman = PeminjamanLab::create([
            'mahasiswa_id' => $data['mahasiswa']->id,
            'lab_id' => $data['lab_id'],
            'lab_manager_id' => $data['manager_id'],
            'tujuan' => 'Uji Klaim Satpam',
            'waktu_mulai' => Carbon::today()->setTime(8, 0, 0),
            'waktu_selesai' => Carbon::today()->setTime(17, 0, 0),
            'status' => 'disetujui',
        ]);

        $presensi = PresensiLab::create([
            'peminjaman_lab_id' => $peminjaman->id,
            'mahasiswa_id' => $data['mahasiswa']->id,
            'tanggal_presensi' => Carbon::today()->toDateString(),
            'satpam_masuk_id' => $data['satpam']->id,
            'status_presensi' => 'menunggu_konfirmasi_masuk',
        ]);

        // Satpam lain tidak bisa langsung approve sebelum klaim
        $this->actingAs($satpamLain)
            ->patchJson(route('satpam.confirm', $presensi->id), ['action' => 'approve'])
            ->assertStatus(403);

        // Admin tidak bisa klaim tugas sebagai satpam (422), namun dapat langsung approve tanpa menimpa satpam_masuk_id
        $this->actingAs($admin)
            ->patchJson(route('satpam.assign', $presensi->id))
            ->assertStatus(422);

        $this->actingAs($admin)
            ->patchJson(route('satpam.confirm', $presensi->id), ['action' => 'approve'])
            ->assertStatus(200);

        $this->assertDatabaseHas('presensi_lab', [
            'id' => $presensi->id,
            'status_presensi' => 'didalam',
            'satpam_masuk_id' => $data['satpam']->id,
        ]);

        // Kembalikan ke menunggu_konfirmasi_masuk lalu uji klaim oleh satpamLain
        $presensi->refresh()->update(['status_presensi' => 'menunggu_konfirmasi_masuk', 'jam_masuk' => null]);

        $this->actingAs($satpamLain)
            ->patchJson(route('satpam.assign', $presensi->id))
            ->assertStatus(200);

        $this->actingAs($satpamLain)
            ->patchJson(route('satpam.confirm', $presensi->id), ['action' => 'approve'])
            ->assertStatus(200);

        $this->assertDatabaseHas('presensi_lab', [
            'id' => $presensi->id,
            'status_presensi' => 'didalam',
            'satpam_masuk_id' => $satpamLain->id,
        ]);
    }
}
