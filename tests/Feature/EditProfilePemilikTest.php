<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Pemilik;
use Illuminate\Support\Facades\Hash;

class EditProfilePemilikTest extends TestCase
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
     *
     * @return array{user: User, pemilik: Pemilik}
     */
    private function createPemilik(): array
    {
        $user = User::create([
            'nama'     => 'Pemilik Test',
            'email'    => 'pemilik@mail.com',
            'password' => Hash::make('password123'),
        ]);

        $pemilik = Pemilik::create([
            'no_wa'  => '081234567890',
            'alamat' => 'Jl. Lama No. 1',
            'iduser' => $user->iduser,
        ]);

        return compact('user', 'pemilik');
    }

    /**
     * TC-01: Resepsionis berhasil membuka halaman edit profil pemilik.
     */
    public function test_resepsionis_dapat_membuka_halaman_edit_profil_pemilik(): void
    {
        $resepsionis = $this->createResepsionis();
        ['pemilik' => $pemilik] = $this->createPemilik();

        $response = $this->actingAs($resepsionis)
            ->withSession(['user_role' => 4])
            ->get(route('resepsionis.registrasi-pemilik.edit', $pemilik->idpemilik));

        $response->assertStatus(200);
        $response->assertViewIs('resepsionis.registrasipemilik.edit');
        $response->assertViewHas('data');
    }

    /**
     * TC-02: Update berhasil meski email tidak berubah (email milik user sendiri tidak dianggap duplikat).
     */
    public function test_update_profil_berhasil_dengan_email_yang_sama(): void
    {
        $resepsionis = $this->createResepsionis();
        ['user' => $userPemilik, 'pemilik' => $pemilik] = $this->createPemilik();

        $response = $this->actingAs($resepsionis)
            ->withSession(['user_role' => 4])
            ->put(route('resepsionis.registrasi-pemilik.update', $pemilik->idpemilik), [
                'nama'   => 'Pemilik Diperbarui',
                'email'  => $userPemilik->email,
                'no_wa'  => '089000999111',
                'alamat' => 'Jl. Diperbarui No. 5',
            ]);

        $response->assertRedirect(route('resepsionis.registrasi-pemilik.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('user', [
            'nama'  => 'Pemilik Diperbarui',
            'email' => $userPemilik->email,
        ]);
    }

    /**
     * TC-03: Update profil berhasil dengan email baru yang valid.
     */
    public function test_update_profil_berhasil_dengan_email_baru_valid(): void
    {
        $resepsionis = $this->createResepsionis();
        ['pemilik' => $pemilik] = $this->createPemilik();

        $response = $this->actingAs($resepsionis)
            ->withSession(['user_role' => 4])
            ->put(route('resepsionis.registrasi-pemilik.update', $pemilik->idpemilik), [
                'nama'   => 'Pemilik Email Baru',
                'email'  => 'pemilik.emailbaru@mail.com',
                'no_wa'  => '081299988877',
                'alamat' => 'Jl. Email Baru No. 7',
            ]);

        $response->assertRedirect(route('resepsionis.registrasi-pemilik.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('user', [
            'nama'  => 'Pemilik Email Baru',
            'email' => 'pemilik.emailbaru@mail.com',
        ]);
        $this->assertDatabaseHas('pemilik', [
            'no_wa'  => '081299988877',
            'alamat' => 'Jl. Email Baru No. 7',
        ]);
    }

    /**
     * TC-04: Resepsionis dapat mengakses endpoint update profil dengan data valid.
     */
    public function test_resepsionis_dapat_mengakses_endpoint_update_profil(): void
    {
        $resepsionis = $this->createResepsionis();
        ['pemilik' => $pemilik] = $this->createPemilik();

        $response = $this->actingAs($resepsionis)
            ->withSession(['user_role' => 4])
            ->put(route('resepsionis.registrasi-pemilik.update', $pemilik->idpemilik), [
                'nama'   => 'Pemilik Endpoint Update',
                'email'  => 'pemilik.endpoint@mail.com',
                'no_wa'  => '081233344455',
                'alamat' => 'Jl. Endpoint Update No. 10',
            ]);

        $response->assertRedirect(route('resepsionis.registrasi-pemilik.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('user', [
            'nama'  => 'Pemilik Endpoint Update',
            'email' => 'pemilik.endpoint@mail.com',
        ]);
    }

    /**
     * TC-05: Update gagal jika nama melebihi batas 255 karakter.
     * EXPECTED FAIL: controller belum punya validasi max:255 pada field nama.
     */
    public function test_update_profil_gagal_jika_nama_melebihi_batas_karakter(): void
    {
        $resepsionis = $this->createResepsionis();
        ['pemilik' => $pemilik] = $this->createPemilik();

        $response = $this->actingAs($resepsionis)
            ->withSession(['user_role' => 4])
            ->put(route('resepsionis.registrasi-pemilik.update', $pemilik->idpemilik), [
                'nama'   => str_repeat('A', 256), // melebihi 255 karakter
                'email'  => 'pemilik@mail.com',
                'no_wa'  => '081234567890',
                'alamat' => 'Jl. Test No. 1',
            ]);

        $response->assertSessionHasErrors(['nama']);
    }

    /**
     * TC-06: Update gagal jika format email tidak valid.
     */
    public function test_update_profil_gagal_jika_email_tidak_valid(): void
    {
        $resepsionis = $this->createResepsionis();
        ['pemilik' => $pemilik] = $this->createPemilik();

        $response = $this->actingAs($resepsionis)
            ->withSession(['user_role' => 4])
            ->put(route('resepsionis.registrasi-pemilik.update', $pemilik->idpemilik), [
                'nama'   => 'Pemilik Test',
                'email'  => 'bukan-format-email',
                'no_wa'  => '081234567890',
                'alamat' => 'Jl. Test No. 1',
            ]);

        $response->assertSessionHasErrors(['email']);
    }
}
