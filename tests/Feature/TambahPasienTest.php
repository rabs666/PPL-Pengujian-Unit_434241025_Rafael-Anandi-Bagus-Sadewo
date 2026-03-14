<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Pemilik;
use App\Models\JenisHewan;
use App\Models\RasHewan;
use Illuminate\Support\Facades\Hash;

class TambahPasienTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Buat user resepsionis untuk keperluan autentikasi.
     */
    private function createResepsionis(): User
    {
        return User::create([
            'nama'     => 'Resepsionis Test',
            'email'    => 'resepsionis@mail.com',
            'password' => Hash::make('password123'),
        ]);
    }

    /**
     * Buat data pemilik beserta user-nya.
     */
    private function createPemilik(): Pemilik
    {
        $user = User::create([
            'nama'     => 'Pemilik Test',
            'email'    => 'pemilik@mail.com',
            'password' => Hash::make('password123'),
        ]);

        return Pemilik::create([
            'no_wa'  => '081234567890',
            'alamat' => 'Jl. Test No. 1',
            'iduser' => $user->iduser,
        ]);
    }

    /**
     * Buat data ras hewan untuk keperluan test.
     */
    private function createRasHewan(): RasHewan
    {
        $jenis = JenisHewan::create(['nama_jenis_hewan' => 'Kucing']);

        return RasHewan::create([
            'nama_ras'      => 'Persia',
            'idjenis_hewan' => $jenis->idjenis_hewan,
        ]);
    }

    /**
     * TC-07: Tambah pasien tanpa field opsional (tanggal_lahir & warna_tanda) tetap berhasil.
     */
    public function test_tambah_pasien_berhasil_tanpa_field_opsional(): void
    {
        $resepsionis = $this->createResepsionis();
        $pemilik     = $this->createPemilik();
        $ras         = $this->createRasHewan();

        $response = $this->actingAs($resepsionis)
            ->withSession(['user_role' => 4])
            ->post(route('resepsionis.registrasi-pet.store'), [
                'idpemilik'     => $pemilik->idpemilik,
                'nama'          => 'Nemo',
                'jenis_kelamin' => 'J',
                'idras_hewan'   => $ras->idras_hewan,
            ]);

        $response->assertRedirect(route('resepsionis.registrasi-pet.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('pet', [
            'nama'          => 'Nemo',
            'jenis_kelamin' => 'J',
        ]);
    }

    /**
     * TC-08: Resepsionis berhasil mengakses halaman daftar pasien (pet).
     */
    public function test_resepsionis_dapat_mengakses_halaman_daftar_pasien(): void
    {
        $resepsionis = $this->createResepsionis();

        $response = $this->actingAs($resepsionis)
            ->withSession(['user_role' => 4])
            ->get(route('resepsionis.registrasi-pet.index'));

        $response->assertStatus(200);
    }

    /**
     * TC-09: Tambah pasien berhasil dengan data lengkap.
     */
    public function test_tambah_pasien_berhasil_dengan_data_lengkap(): void
    {
        $resepsionis = $this->createResepsionis();
        $pemilik     = $this->createPemilik();
        $ras         = $this->createRasHewan();

        $response = $this->actingAs($resepsionis)
            ->withSession(['user_role' => 4])
            ->post(route('resepsionis.registrasi-pet.store'), [
                'idpemilik'     => $pemilik->idpemilik,
                'nama'          => 'Milo',
                'tanggal_lahir' => '2023-01-01',
                'warna_tanda'   => 'Coklat Putih',
                'jenis_kelamin' => 'B',
                'idras_hewan'   => $ras->idras_hewan,
            ]);

        $response->assertRedirect(route('resepsionis.registrasi-pet.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('pet', [
            'nama'          => 'Milo',
            'tanggal_lahir' => '2023-01-01',
            'warna_tanda'   => 'Coklat Putih',
            'jenis_kelamin' => 'B',
        ]);
    }

    /**
     * TC-10: Tambah pasien gagal jika semua field wajib dikosongkan.
     */
    public function test_tambah_pasien_gagal_jika_field_wajib_kosong(): void
    {
        $resepsionis = $this->createResepsionis();

        $response = $this->actingAs($resepsionis)
            ->withSession(['user_role' => 4])
            ->post(route('resepsionis.registrasi-pet.store'), []);

        $response->assertSessionHasErrors(['idpemilik', 'nama', 'jenis_kelamin', 'idras_hewan']);
    }

    /**
     * TC-11: Tambah pasien gagal jika format tanggal lahir tidak valid.
     */
    public function test_tambah_pasien_gagal_jika_tanggal_lahir_tidak_valid(): void
    {
        $resepsionis = $this->createResepsionis();
        $pemilik     = $this->createPemilik();
        $ras         = $this->createRasHewan();

        $response = $this->actingAs($resepsionis)
            ->withSession(['user_role' => 4])
            ->post(route('resepsionis.registrasi-pet.store'), [
                'idpemilik'     => $pemilik->idpemilik,
                'nama'          => 'Momo',
                'tanggal_lahir' => 'bukan-tanggal',
                'jenis_kelamin' => 'B',
                'idras_hewan'   => $ras->idras_hewan,
            ]);

        $response->assertSessionHasErrors(['tanggal_lahir']);
    }

    /**
     * TC-12: Guest (tidak login) tidak bisa menambah pasien.
     */
    public function test_guest_tidak_bisa_menambah_pasien(): void
    {
        $response = $this->post(route('resepsionis.registrasi-pet.store'), [
            'idpemilik'     => 1,
            'nama'          => 'Momo',
            'jenis_kelamin' => 'B',
            'idras_hewan'   => 1,
        ]);

        $response->assertRedirect(route('login'));
    }
}
