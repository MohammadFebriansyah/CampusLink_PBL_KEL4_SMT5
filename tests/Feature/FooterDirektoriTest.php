<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class FooterDirektoriTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        // Pengujian tidak boleh membangun ulang database Supabase di .env.
        if (($_ENV['DB_CONNECTION'] ?? getenv('DB_CONNECTION')) !== 'sqlite'
            || ($_ENV['DB_DATABASE'] ?? getenv('DB_DATABASE')) !== ':memory:') {
            $this->markTestSkipped('Uji navigasi hanya berjalan dengan SQLite memori.');
        }

        parent::setUp();

        $this->withoutVite();
    }

    /** @return array<string, array{0: ?string, 1: bool}> */
    public static function peranDirektori(): array
    {
        return [
            'tamu' => [null, true],
            'mahasiswa' => [User::ROLE_MAHASISWA, true],
            'dosen' => [User::ROLE_DOSEN, true],
            'admin' => [User::ROLE_ADMIN, false],
            'mitra' => [User::ROLE_MITRA, false],
        ];
    }

    #[DataProvider('peranDirektori')]
    public function test_tautan_direktori_di_footer_dan_navbar_sesuai_peran(?string $peran, bool $bolehDirektori): void
    {
        if ($peran !== null) {
            $this->actingAs(User::factory()->create(['role' => $peran]));
        }

        // Beranda memakai navbar dan footer publik; daftar informasi memakai layout panel.
        $respons = $this->get(route('home'))->assertOk();
        $tautan = 'href="'.route('direktori.index').'"';

        foreach (['footer', 'nav'] as $bagian) {
            $jumlah = preg_match('/<'.$bagian.'\b[^>]*>(.*?)<\/'.$bagian.'>/s', $respons->getContent(), $cocok);
            $this->assertSame(1, $jumlah, "Bagian {$bagian} harus tersedia.");

            if ($bolehDirektori) {
                $this->assertStringContainsString($tautan, $cocok[1], "Tautan harus terlihat pada {$bagian}.");
            } else {
                $this->assertStringNotContainsString($tautan, $cocok[1], "Tautan tidak boleh terlihat pada {$bagian}.");
            }
        }
    }

    /**
     * Tombol "Buka direktori" di isi beranda (bukan hanya navbar dan footer) mengikuti aturan yang sama:
     * admin dan mitra membukanya menghasilkan 403, jadi tombolnya tidak boleh ada.
     */
    #[DataProvider('peranDirektori')]
    public function test_beranda_tidak_memuat_tombol_direktori_untuk_peran_yang_tidak_berhak(?string $peran, bool $bolehDirektori): void
    {
        if ($peran !== null) {
            $this->actingAs(User::factory()->create(['role' => $peran]));
        }

        $respons = $this->get(route('home'))->assertOk();

        if ($bolehDirektori) {
            $this->assertSame(2, substr_count($respons->getContent(), '>Buka direktori'), 'Dua tombol Buka direktori harus tampil.');
        } else {
            $respons->assertDontSee('Buka direktori');
            $this->assertStringNotContainsString('href="'.route('direktori.index').'"', $respons->getContent());
        }
    }

    public function test_footer_menampilkan_tautan_sesuai_status_login(): void
    {
        $tamu = $this->get(route('home'))->assertOk();
        preg_match('/<footer\b[^>]*>(.*?)<\/footer>/s', $tamu->getContent(), $cocokTamu);
        $footerTamu = $cocokTamu[1] ?? '';

        $this->assertStringContainsString('href="'.route('login').'"', $footerTamu);
        $this->assertStringContainsString('href="'.route('register').'"', $footerTamu);
        $this->assertStringNotContainsString('Pendaftaran kegiatan dilakukan di situs penyelenggara.', $footerTamu);

        $mahasiswa = User::factory()->create(['role' => User::ROLE_MAHASISWA]);
        $masuk = $this->actingAs($mahasiswa)->get(route('home'))->assertOk();
        preg_match('/<footer\b[^>]*>(.*?)<\/footer>/s', $masuk->getContent(), $cocokMasuk);
        $footerMasuk = $cocokMasuk[1] ?? '';

        $this->assertStringNotContainsString('href="'.route('login').'"', $footerMasuk);
        $this->assertStringNotContainsString('href="'.route('register').'"', $footerMasuk);
        $this->assertStringContainsString('href="'.route('dasbor').'"', $footerMasuk);
        $this->assertStringContainsString('href="'.route('profil.show').'"', $footerMasuk);
    }

    public function test_beranda_memakai_inisial_organisasi_dan_copywriting_terbaru(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $admin->magang()->create([
            'judul' => 'Magang Backend',
            'penyelenggara' => 'PT Nusantara Teknologi',
            'deskripsi' => 'Mengembangkan API.',
            'persyaratan' => 'Menguasai PHP.',
            'lokasi' => 'Malang',
            'periode_mulai' => now()->addMonths(2)->toDateString(),
            'periode_selesai' => now()->addMonths(5)->toDateString(),
            'batas_pendaftaran' => now()->addDays(10)->toDateString(),
            'kontak' => 'hrd@nusantaratech.example',
            'tautan_pendaftaran' => 'https://nusantaratech.example/magang',
        ]);

        $respons = $this->get(route('home'))->assertOk();
        $this->assertMatchesRegularExpression('/aria-hidden="true">\s*NT\s*<\/span>/', $respons->getContent());
        $respons->assertDontSee('Pendaftaran tetap berjalan di situs Anda.')
            ->assertSee('Alur pendaftaran yang jelas');
    }
}
