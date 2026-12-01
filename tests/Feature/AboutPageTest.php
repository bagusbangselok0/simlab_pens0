<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AboutPageTest extends TestCase
{
    use RefreshDatabase;

    private array $usersByRole = [];

    protected function setUp(): void
    {
        parent::setUp();

        $roles = [
            1 => ['nama_role' => 'Admin', 'slug' => 'admin'],
            2 => ['nama_role' => 'Mahasiswa', 'slug' => 'mahasiswa'],
            3 => ['nama_role' => 'PLP', 'slug' => 'plp'],
            4 => ['nama_role' => 'Satpam', 'slug' => 'satpam'],
            5 => ['nama_role' => 'Dosen', 'slug' => 'dosen'],
        ];

        foreach ($roles as $id => $role) {
            DB::table('roles')->insert([
                'id' => $id,
                'nama_role' => $role['nama_role'],
                'slug' => $role['slug'],
            ]);

            $this->usersByRole[$role['slug']] = User::create([
                'role_id' => $id,
                'nama_asli' => 'User ' . $role['nama_role'],
                'email' => $role['slug'] . '-about@test.com',
                'password' => bcrypt('password'),
                'is_verified' => true,
                'is_active' => true,
            ]);
        }
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('about.index'))->assertRedirect('/login');
    }

    public function test_all_authenticated_roles_can_view_about_page_without_internal_structure_leakage(): void
    {
        $forbiddenTerms = [
            'laravel',
            'mysql',
            'mariadb',
            'docker',
            'fonnte',
            'vapid',
            'simplexlsx',
            'dompdf',
            'imagick',
            'ghostscript',
            'jadwal_labs',
            'pending_plp',
            'pending_kalab',
            'bisa_dipinjam_ruangan',
            '.env',
            'php ',
        ];

        foreach ($this->usersByRole as $slug => $user) {
            $response = $this->actingAs($user)->get(route('about.index'));
            $response->assertStatus(200, "Role {$slug} harus dapat mengakses halaman Tentang Aplikasi.");
            $response->assertSee('SIMLAB — Sistem Informasi Manajemen Laboratorium');
            $response->assertSee('Layanan Utama Aplikasi');
            $response->assertSee('Tentang Aplikasi');

            // Ambil hanya konten utama halaman untuk memastikan tidak ada kebocoran struktur/stack teknis
            $html = mb_strtolower($response->getContent());
            $sectionStart = strpos($html, '<section class="section">');
            $sectionEnd = strpos($html, '</section>', (int) $sectionStart);
            $this->assertNotFalse($sectionStart);
            $this->assertNotFalse($sectionEnd);
            $aboutSectionHtml = substr($html, $sectionStart, $sectionEnd - $sectionStart);

            foreach ($forbiddenTerms as $term) {
                $this->assertStringNotContainsString(
                    $term,
                    $aboutSectionHtml,
                    "Halaman Tentang Aplikasi tidak boleh membocorkan istilah teknis/struktur internal: {$term}"
                );
            }
        }
    }
}
