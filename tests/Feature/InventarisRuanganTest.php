<?php

namespace Tests\Feature;

use App\Models\InventarisBarang;
use App\Models\InventarisRuangan;
use App\Models\Lab;
use App\Models\LabManager;
use App\Models\PeminjamanAlat;
use App\Models\PeminjamanAlatDetail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class InventarisRuanganTest extends TestCase
{
    use RefreshDatabase;

    private $admin;
    private $plp;
    private $kalab;
    private $mahasiswa;
    private $lab;

    protected function setUp(): void
    {
        parent::setUp();

        $roleAdmin = DB::table('roles')->insertGetId(['nama_role' => 'Admin', 'slug' => 'admin']);
        $rolePlp = DB::table('roles')->insertGetId(['nama_role' => 'PLP', 'slug' => 'plp']);
        $roleKalab = DB::table('roles')->insertGetId(['nama_role' => 'Kalab', 'slug' => 'dosen']);
        $roleMahasiswa = DB::table('roles')->insertGetId(['nama_role' => 'Mahasiswa', 'slug' => 'mahasiswa']);

        $this->admin = User::create([
            'role_id' => $roleAdmin,
            'nama_asli' => 'Admin Test',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
            'is_verified' => true,
            'is_active' => true,
        ]);

        $this->plp = User::create([
            'role_id' => $rolePlp,
            'nama_asli' => 'PLP Test',
            'nip' => '198501012010121001',
            'email' => 'plp@test.com',
            'password' => bcrypt('password'),
            'is_verified' => true,
            'is_active' => true,
        ]);

        $this->kalab = User::create([
            'role_id' => $roleKalab,
            'nama_asli' => 'Kalab Test',
            'nip' => '197501012000121002',
            'email' => 'kalab@test.com',
            'password' => bcrypt('password'),
            'is_verified' => true,
            'is_active' => true,
        ]);

        $this->mahasiswa = User::create([
            'role_id' => $roleMahasiswa,
            'nama_asli' => 'Mhs Test',
            'nrp' => '3120500001',
            'email' => 'mhs@test.com',
            'password' => bcrypt('password'),
            'is_verified' => true,
            'is_active' => true,
        ]);

        $this->lab = Lab::create([
            'nama_lab' => 'Lab 201',
            'kode_lab' => 'L - 201',
            'lokasi' => 'Gedung A Lantai 2',
        ]);

        LabManager::create([
            'lab_id' => $this->lab->id,
            'plp_id' => $this->plp->id,
            'kalab_id' => $this->kalab->id,
        ]);
    }

    public function test_admin_and_plp_can_view_inventaris_page(): void
    {
        $responseAdmin = $this->actingAs($this->admin)->get(route('inventaris-ruangan.index', ['lab_id' => $this->lab->id]));
        $responseAdmin->assertStatus(200);
        $responseAdmin->assertSee('Daftar Inventaris Ruangan (DIR)');
        $responseAdmin->assertSee('Lab 201');

        $responsePlp = $this->actingAs($this->plp)->get(route('inventaris-ruangan.index', ['lab_id' => $this->lab->id]));
        $responsePlp->assertStatus(200);
        $responsePlp->assertSee('Lab 201');
    }

    public function test_plp_can_create_inventaris_item(): void
    {
        $master = \App\Models\InventarisBarang::create([
            'kode_barang' => '3050204004',
            'nup' => '1',
            'nama_barang' => 'A.C Split (Panasonik)',
            'merk' => 'Panasonic',
            'tipe' => 'Inverter',
        ]);

        $payload = [
            'lab_id' => $this->lab->id,
            'inventaris_barang_ids' => [$master->id],
            'jumlah' => 1,
            'satuan' => 'Unit',
            'kondisi' => 'rusak_berat',
            'is_bisa_dipinjam' => '1',
            'keterangan' => 'Kompresor rusak',
        ];

        $response = $this->actingAs($this->plp)->post(route('inventaris-ruangan.store'), $payload);
        $response->assertRedirect(route('inventaris-ruangan.index', ['lab_id' => $this->lab->id]));

        $this->assertDatabaseHas('inventaris_ruangans', [
            'lab_id' => $this->lab->id,
            'kode_barang' => '3050204004',
            'nama_barang' => 'A.C Split (Panasonik)',
            'kondisi' => 'rusak_berat',
            'is_bisa_dipinjam' => true,
        ]);
    }

    public function test_plp_can_update_inventaris_item(): void
    {
        $item = InventarisRuangan::create([
            'lab_id' => $this->lab->id,
            'kode_barang' => '3100102001',
            'nama_barang' => 'P.C Unit (Hp Pavilion)',
            'spesifikasi_merk_tipe' => 'HP',
            'tahun_perolehan' => 2012,
            'jumlah' => 24,
            'satuan' => 'Unit',
            'kondisi' => 'rusak_ringan',
        ]);

        $updatePayload = [
            'kode_barang' => '3100102001',
            'nama_barang' => 'P.C Unit (Hp Pavilion)',
            'spesifikasi_merk_tipe' => 'HP Core i5',
            'tahun_perolehan' => 2012,
            'jumlah' => 24,
            'satuan' => 'Unit',
            'kondisi' => 'baik',
            'keterangan' => 'Sudah diperbaiki PLP',
        ];

        $response = $this->actingAs($this->plp)->put(route('inventaris-ruangan.update', $item->id), $updatePayload);
        $response->assertRedirect(route('inventaris-ruangan.index', ['lab_id' => $this->lab->id]));

        $this->assertDatabaseHas('inventaris_ruangans', [
            'id' => $item->id,
            'kondisi' => 'baik',
            'spesifikasi_merk_tipe' => 'HP Core i5',
        ]);
    }

    public function test_plp_can_update_inventaris_item_with_master_nups(): void
    {
        $master1 = \App\Models\InventarisBarang::create([
            'kode_barang' => '3100102001',
            'nup' => '1',
            'nama_barang' => 'P.C Unit (Hp Pavilion)',
            'merk' => 'HP',
            'tipe' => 'Pavilion',
        ]);
        $master2 = \App\Models\InventarisBarang::create([
            'kode_barang' => '3100102001',
            'nup' => '2',
            'nama_barang' => 'P.C Unit (Hp Pavilion)',
            'merk' => 'HP',
            'tipe' => 'Pavilion',
        ]);

        $item = InventarisRuangan::create([
            'lab_id' => $this->lab->id,
            'inventaris_barang_id' => $master1->id,
            'kode_barang' => '3100102001',
            'nup' => '1',
            'nama_barang' => 'P.C Unit (Hp Pavilion)',
            'spesifikasi_merk_tipe' => 'HP - Pavilion',
            'jumlah' => 1,
            'satuan' => 'Unit',
            'kondisi' => 'rusak_ringan',
        ]);

        $updatePayload = [
            'inventaris_barang_ids' => [$master1->id, $master2->id],
            'jumlah' => 2,
            'satuan' => 'Unit',
            'kondisi' => 'baik',
            'is_bisa_dipinjam' => '1',
            'keterangan' => 'NUP 2 ditambahkan',
        ];

        $response = $this->actingAs($this->plp)->put(route('inventaris-ruangan.update', $item->id), $updatePayload);
        $response->assertRedirect(route('inventaris-ruangan.index', ['lab_id' => $this->lab->id]));

        $this->assertDatabaseHas('inventaris_ruangans', [
            'id' => $item->id,
            'nup' => '1, 2',
            'jumlah' => 2,
            'kondisi' => 'baik',
            'is_bisa_dipinjam' => true,
        ]);
    }

    public function test_plp_can_delete_inventaris_item(): void
    {
        $item = InventarisRuangan::create([
            'lab_id' => $this->lab->id,
            'nama_barang' => 'Head set',
            'spesifikasi_merk_tipe' => 'Senheiser',
            'tahun_perolehan' => 2013,
            'jumlah' => 25,
            'satuan' => 'Unit',
            'kondisi' => 'rusak_ringan',
        ]);

        $response = $this->actingAs($this->plp)->delete(route('inventaris-ruangan.destroy', $item->id));
        $response->assertRedirect(route('inventaris-ruangan.index', ['lab_id' => $this->lab->id]));

        $this->assertDatabaseMissing('inventaris_ruangans', [
            'id' => $item->id,
        ]);
    }

    public function test_can_export_pdf_dir(): void
    {
        InventarisRuangan::create([
            'lab_id' => $this->lab->id,
            'kode_barang' => '3050105058',
            'nama_barang' => 'Layar Film/Proyektor',
            'spesifikasi_merk_tipe' => 'Gic',
            'tahun_perolehan' => 2012,
            'jumlah' => 1,
            'satuan' => 'Unit',
            'kondisi' => 'baik',
        ]);

        $response = $this->actingAs($this->plp)->get(route('inventaris-ruangan.export-pdf', $this->lab->id));
        $response->assertStatus(200);
        $this->assertEquals('application/pdf', $response->headers->get('content-type'));
    }

    public function test_mahasiswa_cannot_access_inventaris_crud(): void
    {
        $response = $this->actingAs($this->mahasiswa)->get(route('inventaris-ruangan.index'));
        $response->assertStatus(403);
    }

    public function test_can_store_more_than_fifteen_nups_without_truncation_error(): void
    {
        $masters = collect(range(1, 20))->map(fn ($nup) => InventarisBarang::create([
            'kode_barang' => '3100102001',
            'nup' => (string) $nup,
            'nama_barang' => 'PC Desktop',
            'merk' => 'Dell',
            'tipe' => 'OptiPlex',
        ]));

        $response = $this->actingAs($this->plp)->post(route('inventaris-ruangan.store'), [
            'lab_id' => $this->lab->id,
            'inventaris_barang_ids' => $masters->pluck('id')->all(),
            'jumlah' => 20,
            'satuan' => 'Unit',
            'kondisi' => 'baik',
            'is_bisa_dipinjam' => '1',
        ]);

        $response->assertRedirect(route('inventaris-ruangan.index', ['lab_id' => $this->lab->id]));
        $row = InventarisRuangan::where('lab_id', $this->lab->id)
            ->where('kode_barang', '3100102001')
            ->firstOrFail();

        $this->assertEquals(20, $row->jumlah);
        $this->assertGreaterThan(50, strlen((string) $row->nup));
        $this->assertEquals('1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20', $row->nup);
    }

    public function test_cannot_duplicate_already_assigned_nup_into_another_lab_via_auto_merge(): void
    {
        $labB = Lab::create([
            'nama_lab' => 'Lab 202',
            'kode_lab' => 'L - 202',
            'lokasi' => 'Gedung A Lantai 2',
        ]);

        $master1 = InventarisBarang::create([
            'kode_barang' => '3050204009',
            'nup' => '1',
            'nama_barang' => 'Osiloskop Digital',
            'merk' => 'Rigol',
            'tipe' => 'DS1054Z',
            'tgl_perolehan' => '2023-01-10',
        ]);
        $master2 = InventarisBarang::create([
            'kode_barang' => '3050204009',
            'nup' => '2',
            'nama_barang' => 'Osiloskop Digital',
            'merk' => 'Rigol',
            'tipe' => 'DS1054Z',
            'tgl_perolehan' => '2023-01-10',
        ]);

        InventarisRuangan::create([
            'lab_id' => $this->lab->id,
            'inventaris_barang_id' => $master1->id,
            'kode_barang' => '3050204009',
            'nup' => '1',
            'nama_barang' => 'Osiloskop Digital',
            'spesifikasi_merk_tipe' => 'Rigol - DS1054Z',
            'tahun_perolehan' => 2023,
            'jumlah' => 1,
            'satuan' => 'Unit',
            'kondisi' => 'baik',
        ]);

        InventarisRuangan::create([
            'lab_id' => $labB->id,
            'inventaris_barang_id' => $master2->id,
            'kode_barang' => '3050204009',
            'nup' => '2',
            'nama_barang' => 'Osiloskop Digital',
            'spesifikasi_merk_tipe' => 'Rigol - DS1054Z',
            'tahun_perolehan' => 2023,
            'jumlah' => 1,
            'satuan' => 'Unit',
            'kondisi' => 'baik',
        ]);

        $response = $this->actingAs($this->admin)->post(route('inventaris-ruangan.store'), [
            'lab_id' => $this->lab->id,
            'inventaris_barang_ids' => [$master2->id],
            'jumlah' => 1,
            'satuan' => 'Unit',
            'kondisi' => 'baik',
        ]);

        $response->assertSessionHasErrors(['inventaris_barang_ids']);
        $this->assertDatabaseHas('inventaris_ruangans', [
            'lab_id' => $this->lab->id,
            'nup' => '1',
            'jumlah' => 1,
        ]);
    }

    public function test_updating_condition_auto_merges_into_existing_same_condition_row(): void
    {
        $master1 = InventarisBarang::create([
            'kode_barang' => '3030101040',
            'nup' => '1',
            'nama_barang' => 'Multimeter',
            'merk' => 'Fluke',
            'tipe' => '117',
            'tgl_perolehan' => '2022-05-01',
        ]);
        $master2 = InventarisBarang::create([
            'kode_barang' => '3030101040',
            'nup' => '2',
            'nama_barang' => 'Multimeter',
            'merk' => 'Fluke',
            'tipe' => '117',
            'tgl_perolehan' => '2022-05-01',
        ]);

        $rowBaik = InventarisRuangan::create([
            'lab_id' => $this->lab->id,
            'inventaris_barang_id' => $master1->id,
            'kode_barang' => '3030101040',
            'nup' => '1',
            'nama_barang' => 'Multimeter',
            'spesifikasi_merk_tipe' => 'Fluke - 117',
            'tahun_perolehan' => 2022,
            'jumlah' => 1,
            'satuan' => 'Unit',
            'kondisi' => 'baik',
        ]);

        $rowRusak = InventarisRuangan::create([
            'lab_id' => $this->lab->id,
            'inventaris_barang_id' => $master2->id,
            'kode_barang' => '3030101040',
            'nup' => '2',
            'nama_barang' => 'Multimeter',
            'spesifikasi_merk_tipe' => 'Fluke - 117',
            'tahun_perolehan' => 2022,
            'jumlah' => 1,
            'satuan' => 'Unit',
            'kondisi' => 'rusak_ringan',
        ]);

        $response = $this->actingAs($this->plp)->put(route('inventaris-ruangan.update', $rowRusak->id), [
            'inventaris_barang_ids' => [$master2->id],
            'jumlah' => 1,
            'satuan' => 'Unit',
            'kondisi' => 'baik',
            'is_bisa_dipinjam' => '1',
        ]);

        $response->assertRedirect(route('inventaris-ruangan.index', ['lab_id' => $this->lab->id]));
        $this->assertDatabaseMissing('inventaris_ruangans', ['id' => $rowRusak->id]);
        $this->assertDatabaseHas('inventaris_ruangans', [
            'id' => $rowBaik->id,
            'nup' => '1, 2',
            'jumlah' => 2,
            'kondisi' => 'baik',
        ]);
    }

    public function test_can_split_partial_nups_to_different_condition(): void
    {
        $rowBaik = InventarisRuangan::create([
            'lab_id' => $this->lab->id,
            'kode_barang' => '3030101050',
            'nup' => '1, 2, 3',
            'nama_barang' => 'Switch Manageable',
            'spesifikasi_merk_tipe' => 'Mikrotik - CSS326',
            'tahun_perolehan' => 2023,
            'jumlah' => 3,
            'satuan' => 'Unit',
            'kondisi' => 'baik',
            'is_bisa_dipinjam' => true,
        ]);

        $response = $this->actingAs($this->plp)
            ->postJson(route('inventaris-ruangan.split-kondisi', $rowBaik->id), [
                'split_nups' => ['3'],
                'target_kondisi' => 'rusak_ringan',
                'is_bisa_dipinjam' => false,
                'keterangan' => 'Port 5 mati',
            ]);

        $response->assertStatus(200);

        $this->assertDatabaseHas('inventaris_ruangans', [
            'id' => $rowBaik->id,
            'nup' => '1, 2',
            'jumlah' => 2,
            'kondisi' => 'baik',
        ]);

        $this->assertDatabaseHas('inventaris_ruangans', [
            'lab_id' => $this->lab->id,
            'kode_barang' => '3030101050',
            'nup' => '3',
            'jumlah' => 1,
            'kondisi' => 'rusak_ringan',
            'is_bisa_dipinjam' => false,
            'keterangan' => 'Port 5 mati',
        ]);
    }

    public function test_cannot_delete_dir_item_with_active_tool_loan(): void
    {
        $item = InventarisRuangan::create([
            'lab_id' => $this->lab->id,
            'kode_barang' => '3030101060',
            'nup' => '1',
            'nama_barang' => 'Proyektor',
            'jumlah' => 1,
            'satuan' => 'Unit',
            'kondisi' => 'baik',
            'is_bisa_dipinjam' => true,
        ]);

        $loan = PeminjamanAlat::create([
            'kode_peminjaman' => 'PA-TEST-001',
            'mahasiswa_id' => $this->mahasiswa->id,
            'lab_id' => $this->lab->id,
            'keperluan' => 'Presentasi TA',
            'waktu_pinjam' => now(),
            'rencana_kembali' => now()->addDays(1),
            'status' => 'sedang_dipinjam',
        ]);

        PeminjamanAlatDetail::create([
            'peminjaman_alat_id' => $loan->id,
            'inventaris_ruangan_id' => $item->id,
            'nama_alat' => 'Proyektor',
            'nup' => '1',
            'jumlah' => 1,
            'satuan' => 'Unit',
        ]);

        $response = $this->actingAs($this->plp)->deleteJson(route('inventaris-ruangan.destroy', $item->id));
        $response->assertStatus(422);

        $this->assertDatabaseHas('inventaris_ruangans', ['id' => $item->id]);
    }

    public function test_can_bulk_delete_and_bulk_toggle_pinjam_dir_items(): void
    {
        $item1 = InventarisRuangan::create([
            'lab_id' => $this->lab->id,
            'nama_barang' => 'Kabel HDMI',
            'jumlah' => 2,
            'satuan' => 'Unit',
            'kondisi' => 'baik',
            'is_bisa_dipinjam' => false,
        ]);

        $item2 = InventarisRuangan::create([
            'lab_id' => $this->lab->id,
            'nama_barang' => 'Mouse USB',
            'jumlah' => 5,
            'satuan' => 'Unit',
            'kondisi' => 'baik',
            'is_bisa_dipinjam' => false,
        ]);

        $toggleResponse = $this->actingAs($this->plp)->postJson(route('inventaris-ruangan.bulk-pinjam'), [
            'ids' => [$item1->id, $item2->id],
            'is_bisa_dipinjam' => true,
        ]);
        $toggleResponse->assertStatus(200);
        $this->assertTrue((bool) $item1->fresh()->is_bisa_dipinjam);
        $this->assertTrue((bool) $item2->fresh()->is_bisa_dipinjam);

        $deleteResponse = $this->actingAs($this->plp)->deleteJson(route('inventaris-ruangan.bulk-destroy'), [
            'ids' => [$item1->id, $item2->id],
        ]);
        $deleteResponse->assertStatus(200);
        $this->assertDatabaseMissing('inventaris_ruangans', ['id' => $item1->id]);
        $this->assertDatabaseMissing('inventaris_ruangans', ['id' => $item2->id]);
    }
}
