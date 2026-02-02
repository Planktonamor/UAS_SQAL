<?php

use Tests\TestCase;
use App\Models\Karyawan;
use Carbon\Carbon;

class KaryawanTest extends TestCase
{
    public function test_menghitung_lama_bekerja()
    {
        $karyawan = new Karyawan();
        $karyawan->tanggal_masuk = Carbon::now()->subYears(5);

        $this->assertEquals(5, $karyawan->lamaBekerja());
    }
}

