<?php

namespace Tests\Feature;

use App\Http\Controllers\PengaturanPpdbController;
use App\Models\User;
use App\Models\Pendaftaran;
use App\Models\PengaturanPpdb;
use Illuminate\Http\Request;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PendaftaranConcurrencyTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Data formulir untuk pengujian.
     */
    private function dataFormulir(): array
    {
        return [
            'nama_lengkap' => 'Siswa Pengujian',
            'nik' => '1234567890123456',
            'nisn' => '1234567890',
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Tangerang',
            'tanggal_lahir' => '2012-01-01',
            'agama' => 'Islam',
            'alamat' => 'Jalan Pengujian',
            'rt' => '001',
            'rw' => '002',
            'desa' => 'Kedung Dalem',
            'kecamatan' => 'Mauk',
            'kabupaten' => 'Tangerang',
            'provinsi' => 'Banten',
            'asal_sekolah' => 'TK Pengujian',
            'nama_ayah' => 'Ayah Pengujian',
            'nik_ayah' => '1234567890123456',
            'pendidikan_ayah' => 'SMA',
            'pekerjaan_ayah' => 'Wiraswasta',
            'penghasilan_ayah' => '3000000',
            'nama_ibu' => 'Ibu Pengujian',
            'nik_ibu' => '1234567890123457',
            'pendidikan_ibu' => 'SMA',
            'pekerjaan_ibu' => 'Ibu Rumah Tangga',
            'penghasilan_ibu' => '0',
            'no_hp' => '081234567890',
            'email_orang_tua' => 'orangtua@example.com',
        ];
    }

    /**
     * Pendaftaran berhasil jika kuota masih tersedia.
     */
    public function test_pendaftaran_berhasil_jika_kuota_tersedia(): void
    {
        PengaturanPpdb::create([
            'kuota' => 1,
        ]);

        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->post('/pendaftaran', $this->dataFormulir());

        $response->assertRedirect('/dashboard');

        $this->assertDatabaseHas('pendaftarans', [
            'user_id' => $user->id,
            'nama_lengkap' => 'Siswa Pengujian',
        ]);

        $this->assertDatabaseCount('pendaftarans', 1);
    }

    /**
     * Pendaftaran ditolak jika kuota sudah penuh.
     */
    public function test_pendaftaran_ditolak_jika_kuota_penuh(): void
    {
        PengaturanPpdb::create([
            'kuota' => 1,
        ]);

        $userLama = User::factory()->create();

        Pendaftaran::create([
            'user_id' => $userLama->id,
            'nama_lengkap' => 'Pendaftar Lama',
        ]);

        $userBaru = User::factory()->create();

        $response = $this->actingAs($userBaru)
            ->post('/pendaftaran', $this->dataFormulir());

        $response->assertRedirect('/pendaftaran');

        $response->assertSessionHas(
            'error',
            'Mohon maaf, kuota pendaftaran PPDB sudah terpenuhi.'
        );

        $this->assertDatabaseCount('pendaftarans', 1);
    }

    /**
     * Satu akun tidak membuat dua data pendaftaran.
     */
    public function test_satu_akun_hanya_memiliki_satu_pendaftaran(): void
    {
        PengaturanPpdb::create([
            'kuota' => 10,
        ]);

        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/pendaftaran', $this->dataFormulir())
            ->assertRedirect('/dashboard');

        $dataBaru = $this->dataFormulir();
        $dataBaru['nama_lengkap'] = 'Nama Siswa Diperbarui';

        $this->actingAs($user)
            ->post('/pendaftaran', $dataBaru)
            ->assertRedirect('/dashboard');

        $this->assertDatabaseCount('pendaftarans', 1);

        $this->assertDatabaseHas('pendaftarans', [
            'user_id' => $user->id,
            'nama_lengkap' => 'Nama Siswa Diperbarui',
        ]);
    }

    /**
     * Admin berhasil menaikkan kuota PPDB.
     */
    public function test_admin_dapat_menaikkan_kuota(): void
    {
        PengaturanPpdb::create([
            'kuota' => 50,
        ]);

        $controller = app(PengaturanPpdbController::class);

        $response = $controller->update(
            Request::create('/admin/pengaturan/kuota', 'POST', [
                'kuota' => 70,
            ])
        );

        $this->assertStringEndsWith(
            '/admin/dashboard#kuota',
            $response->getTargetUrl()
        );

        $this->assertDatabaseHas('pengaturan_ppdb', [
            'kuota' => 70,
        ]);
    }

    /**
     * Penurunan kuota tidak menghapus pendaftar lama.
     */
    public function test_penurunan_kuota_tidak_menghapus_pendaftar_lama(): void
    {
        PengaturanPpdb::create([
            'kuota' => 50,
        ]);

        $userPertama = User::factory()->create();
        $userKedua = User::factory()->create();

        Pendaftaran::create([
            'user_id' => $userPertama->id,
            'nama_lengkap' => 'Pendaftar Pertama',
        ]);

        Pendaftaran::create([
            'user_id' => $userKedua->id,
            'nama_lengkap' => 'Pendaftar Kedua',
        ]);

        // Admin menurunkan kuota menjadi 1.
        $controller = app(PengaturanPpdbController::class);

        $controller->update(
            Request::create('/admin/pengaturan/kuota', 'POST', [
                'kuota' => 1,
            ])
        );

        $this->assertDatabaseHas('pengaturan_ppdb', [
            'kuota' => 1,
        ]);

        // Pendaftar lama tetap tersimpan.
        $this->assertDatabaseCount('pendaftarans', 2);

        $this->assertDatabaseHas('pendaftarans', [
            'user_id' => $userPertama->id,
        ]);

        $this->assertDatabaseHas('pendaftarans', [
            'user_id' => $userKedua->id,
        ]);

        // Pendaftaran baru harus ditolak.
        $userBaru = User::factory()->create();

        $response = $this->actingAs($userBaru)
            ->post('/pendaftaran', $this->dataFormulir());

        $response->assertRedirect('/pendaftaran');

        $response->assertSessionHas(
            'error',
            'Mohon maaf, kuota pendaftaran PPDB sudah terpenuhi.'
        );

        $this->assertDatabaseCount('pendaftarans', 2);
    }
}
