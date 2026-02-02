@extends('layout')

@section('content')
<div class="container mt-5">
    <h1>Data Karyawan</h1>
    <a href="{{ route('karyawan.create') }}" class="btn btn-primary mb-3">Tambah Data</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Foto</th>
                <th>Nama Lengkap</th>
                <th>Jabatan</th>
                <th>Tanggal Masuk</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($karyawans as $key => $karyawan)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>
                        @if($karyawan->foto)
                            <img src="{{ Storage::url($karyawan->foto) }}" alt="Foto Karyawan" width="150">
                        @else
                            <p>Tidak ada foto.</p>
                        @endif
                    </td>
                    <td>{{ $karyawan->nama_lengkap }}</td>
                    <td>{{ $karyawan->jabatan }}</td>
                    <td>{{ $karyawan->tanggal_masuk }}</td>
                    <td>
                        <a href="{{ route('karyawan.show', $karyawan->id) }}" class="btn btn-info btn-sm">Detail</a>
                        <a href="{{ route('karyawan.edit', $karyawan->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('karyawan.destroy', $karyawan->id) }}" method="POST"
                            style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Tidak ada data.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection