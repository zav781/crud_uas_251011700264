@extends('admin.layout')
@section('title', 'Tambah Agenda')
@section('page_title', 'Tambah Data Agenda Kegiatan')

@section('content')
<div class="card card-clean bg-white p-4" style="max-width: 760px;">
    <form action="{{ route('agenda.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Kegiatan</label>
            <input type="text" name="nama_kegiatan" value="{{ old('nama_kegiatan') }}"
                   class="form-control @error('nama_kegiatan') is-invalid @enderror" placeholder="Contoh: Seminar Nasional Teknologi Web">
            @error('nama_kegiatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Tanggal Kegiatan</label>
                <input type="date" name="tanggal_kegiatan" value="{{ old('tanggal_kegiatan') }}"
                       class="form-control @error('tanggal_kegiatan') is-invalid @enderror">
                @error('tanggal_kegiatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Lokasi</label>
                <input type="text" name="lokasi" value="{{ old('lokasi') }}"
                       class="form-control @error('lokasi') is-invalid @enderror" placeholder="Contoh: Auditorium UNPAM Viktor">
                @error('lokasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Penyelenggara</label>
            <input type="text" name="penyelenggara" value="{{ old('penyelenggara') }}"
                   class="form-control @error('penyelenggara') is-invalid @enderror" placeholder="Contoh: HIMA Sistem Informasi UNPAM">
            @error('penyelenggara')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Gambar Kegiatan</label>
            <input type="file" name="gambar" accept="image/*" class="form-control @error('gambar') is-invalid @enderror">
            <div class="form-text">Format: JPG, JPEG, PNG, WEBP (Maks. 2 MB).</div>
            @error('gambar')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary px-4 rounded-3"><i class="bi bi-save me-1"></i> Simpan</button>
            <a href="{{ route('agenda.index') }}" class="btn btn-secondary px-4 rounded-3">Batal</a>
        </div>
    </form>
</div>
@endsection
