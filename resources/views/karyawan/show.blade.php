@extends('layout')

@section('content')
<div class="container mt-5">
    <h1>Detail Karyawan</h1>
    <table class="table">
        <tr>
            <th>Nama Lengkap</th>
            <td>{{ $karyawan->nama_lengkap }}</td>
        </tr>
        <tr>
            <th>Tempat Lahir</th>
            <td>{{ $karyawan->tempat_lahir }}</td>
        </tr>
        <tr>
            <th>Tanggal Lahir</th>
            <td>{{ $karyawan->tanggal_lahir }}</td>
        </tr>
        <tr>
            <th>No HP</th>
            <td>{{ $karyawan->no_hp }}</td>
        </tr>
        <tr>
            <th>Email</th>
            <td>{{ $karyawan->email }}</td>
        </tr>
        <tr>
            <th>Alamat Tinggal</th>
            <td>{{ $karyawan->alamat_tinggal }}</td>
        </tr>
        <tr>
            <th>Jabatan</th>
            <td>{{ $karyawan->jabatan }}</td>
        </tr>
        <tr>
            <th>Tanggal Masuk</th>
            <td>{{ $karyawan->tanggal_masuk }}</td>
        </tr>
        <tr>
            <th>Foto</th>
            <td>
                @if($karyawan->foto)
                    <img src="{{ Storage::url($karyawan->foto) }}" alt="Foto Karyawan" width="150">
                @else
                    <p>Tidak ada foto.</p>
                @endif
            </td>
        </tr>
    </table>
    <a href="{{ route('karyawan.index') }}" class="btn btn-secondary">Kembali</a>
</div>
@endsection