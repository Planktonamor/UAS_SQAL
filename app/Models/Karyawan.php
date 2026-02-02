<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Karyawan extends Model
{
    use HasFactory;
    protected $fillable = [
        'nama_lengkap',
        'tempat_lahir',
        'tanggal_lahir',
        'no_hp',
        'email',
        'alamat_tinggal',
        'jabatan',
        'tanggal_masuk',
        'foto',
    ];
    public function lamaBekerja()
{
    return Carbon::parse($this->tanggal_masuk)
        ->diffInYears(Carbon::now());
}
}

