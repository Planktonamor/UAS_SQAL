<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KaryawanFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_karyawan()
    {
        $response = $this->post('/karyawan', [
            'nama_lengkap'   => 'Andi Saputra',
            'tempat_lahir'   => 'Bandung',
            'tanggal_lahir'  => '1999-01-01',
            'no_hp'          => '081234567890',
            'email'          => 'andi@test.com',
            'alamat_tinggal' => 'Bandung',
            'jabatan'        => 'Staff IT',
            'tanggal_masuk'  => '2020-01-01',
        ]);

        $response->assertStatus(302);

        $this->assertDatabaseHas('karyawans', [
            'nama_lengkap' => 'Andi Saputra',
            'email'        => 'andi@test.com',
        ]);
    }

    public function test_lihat_data_karyawan()
    {
        $response = $this->get('/karyawan');

        $response->assertStatus(200);
        $response->assertSee('Data Karyawan');
    }
}
