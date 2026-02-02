@extends('layout')

@section('content')
<div class="container mt-5">
    <h1>Edit Data Karyawan</h1>
    <form action="{{ route('karyawan.update', $karyawan->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
            <input type="text" name="nama_lengkap" id="nama_lengkap" class="form-control"
                value="{{ old('nama_lengkap', $karyawan->nama_lengkap) }}">
            @error('nama_lengkap')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
            <input type="text" name="tempat_lahir" id="tempat_lahir" class="form-control"
                value="{{ old('tempat_lahir', $karyawan->tempat_lahir) }}">
            @error('tempat_lahir')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control"
                value="{{ old('tanggal_lahir', $karyawan->tanggal_lahir) }}">
            @error('tanggal_lahir')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label for="no_hp" class="form-label">No HP</label>
            <input type="text" name="no_hp" id="no_hp" class="form-control"
                value="{{ old('no_hp', $karyawan->no_hp) }}">
            @error('no_hp')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" id="email" class="form-control"
                value="{{ old('email', $karyawan->email) }}">
            @error('email')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label for="alamat_tinggal" class="form-label">Alamat Tinggal</label>
            <textarea name="alamat_tinggal" id="alamat_tinggal"
                class="form-control">{{ old('alamat_tinggal', $karyawan->alamat_tinggal) }}</textarea>
            @error('alamat_tinggal')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label for="jabatan" class="form-label">Jabatan</label>
            <input type="text" name="jabatan" id="jabatan" class="form-control"
                value="{{ old('jabatan', $karyawan->jabatan) }}">
            @error('jabatan')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label for="tanggal_masuk" class="form-label">Tanggal Masuk</label>
            <input type="date" name="tanggal_masuk" id="tanggal_masuk" class="form-control"
                value="{{ old('tanggal_masuk', $karyawan->tanggal_masuk) }}">
            @error('tanggal_masuk')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label for="foto" class="form-label">Foto</label>
            <input type="file" name="foto" id="foto" class="form-control" accept="image/*"
                onchange="previewImage(event)">
            @error('foto')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <img id="foto-preview" src="{{ $karyawan->foto ? Storage::url($karyawan->foto) : '#' }}" alt="Preview Foto"
                style="max-width: 150px; {{ $karyawan->foto ? '' : 'display: none;' }}">
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
<script type="text/javascript">
    function previewImage(event) {
        const input = event.target;
        const preview = document.getElementById('foto-preview');

        if (input.files && input.files[0]) {
            const reader = new FileReader();

            reader.onload = function (e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            };

            reader.readAsDataURL(input.files[0]);
        } else {
            preview.style.display = 'none';
        }
    }
</script>
@endsection