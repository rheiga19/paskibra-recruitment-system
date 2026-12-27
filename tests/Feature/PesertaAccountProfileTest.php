<?php

namespace Tests\Feature;

use App\Models\ProfilPeserta;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PesertaAccountProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_account_name_can_change_without_changing_registration_name(): void
    {
        $user = User::factory()->create([
            'name' => 'Nama Akun Lama',
            'role' => 'peserta',
        ]);
        ProfilPeserta::create([
            'user_id' => $user->id,
            'nama_lengkap' => 'Nama Resmi Pendaftaran',
        ]);

        $response = $this->actingAs($user)->patch(route('profile.update'), [
            'name' => 'Nama Akun Baru',
            'email' => $user->email,
        ]);

        $response->assertRedirect(route('profile.edit'));
        $this->assertSame('Nama Akun Baru', $user->fresh()->name);
        $this->assertSame('Nama Resmi Pendaftaran', $user->profil->nama_lengkap);
    }

    public function test_biodata_name_can_change_without_changing_account_name(): void
    {
        $user = User::factory()->create([
            'name' => 'Nama Akun',
            'role' => 'peserta',
        ]);

        $response = $this->actingAs($user)->put(route('peserta.profil.update'), [
            'nama_lengkap' => 'Nama Resmi Pendaftaran',
            'nik' => '1234567890123456',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '2008-01-01',
            'no_hp' => '081234567890',
            'alamat_lengkap' => 'Alamat peserta',
            'nama_sekolah' => 'SMA Contoh',
            'jenjang' => 'SMA',
            'kelas' => 'X',
            'tinggi_badan' => 160,
            'berat_badan' => 50,
            'kontak_dihubungi' => [
                ['nama' => 'Ayah Peserta', 'hubungan' => 'Ayah', 'telepon' => '081111111111'],
                ['nama' => 'Ibu Peserta', 'hubungan' => 'Ibu', 'telepon' => '082222222222'],
                ['nama' => 'Wali Peserta', 'hubungan' => 'Wali', 'telepon' => '083333333333'],
                ['nama' => 'Kakak Peserta', 'hubungan' => 'Kakak', 'telepon' => '084444444444'],
            ],
        ]);

        $response->assertRedirect(route('peserta.profil.edit'));
        $this->assertSame('Nama Akun', $user->fresh()->name);
        $this->assertSame('Nama Resmi Pendaftaran', $user->profil->nama_lengkap);
        $this->assertCount(4, $user->profil->kontak_dihubungi);
        $this->assertSame('Kakak Peserta', $user->profil->kontak_dihubungi[3]['nama']);
        $this->assertSame('084444444444', $user->profil->hp_ortu);
    }
}
