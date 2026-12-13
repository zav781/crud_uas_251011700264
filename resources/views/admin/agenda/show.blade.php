@extends('admin.layout')
@section('title', 'Detail Agenda')
@section('page_title', 'Detail Agenda Kegiatan')

@section('content')
<div class="card card-clean bg-white p-4" style="max-width: 720px;">
    @if($agenda->gambar)
        <img src="{{ (str_starts_with($agenda->gambar, 'data:') ? $agenda->gambar : asset($agenda->gambar)) }}" alt="{{ $agenda->nama_kegiatan }}"
             class="rounded-3 mb-4 w-100 object-fit-cover" style="max-height:300px;">
    @endif
    <table class="table table-bordered">
        <tr><th style="width:180px;">ID Agenda</th><td>#{{ $agenda->id_agenda }}</td></tr>
        <tr><th>Nama Kegiatan</th><td class="fw-semibold">{{ $agenda->nama_kegiatan }}</td></tr>
        <tr><th>Tanggal Kegiatan</th><td>{{ \Carbon\Carbon::parse($agenda->tanggal_kegiatan)->translatedFormat('d F Y') }}</td></tr>
        <tr><th>Lokasi</th><td>{{ $agenda->lokasi }}</td></tr>
        <tr><th>Penyelenggara</th><td>{{ $agenda->penyelenggara }}</td></tr>
    </table>
    <div class="d-flex gap-2 mt-3">
        <a href="{{ route('agenda.edit', $agenda->id_agenda) }}" class="btn btn-warning text-white px-4 rounded-3">Edit</a>
        <a href="{{ route('agenda.index') }}" class="btn btn-secondary px-4 rounded-3">Kembali</a>
    </div>
</div>
@endsection
