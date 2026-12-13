@extends('admin.layout')
@section('title', 'Data Agenda Kegiatan')
@section('page_title', 'Data Agenda Kegiatan')

@section('content')
<div class="card card-clean bg-white p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h5 class="fw-bold mb-1">Daftar Agenda Kegiatan</h5>
            <p class="text-muted small mb-0">Kelola data agenda kegiatan secara lengkap (Create, Read, Update, Delete).</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('agenda.pdf') }}" class="btn btn-danger btn-sm px-3 rounded-3">
                <i class="bi bi-file-earmark-pdf-fill me-1"></i> Export PDF
            </a>
            <a href="{{ route('agenda.create') }}" class="btn btn-primary btn-sm px-3 rounded-3">
                <i class="bi bi-plus-lg me-1"></i> Tambah Data
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table id="agendaTable" class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID Agenda</th>
                    <th>Gambar</th>
                    <th>Nama Kegiatan</th>
                    <th>Tanggal Kegiatan</th>
                    <th>Lokasi</th>
                    <th>Penyelenggara</th>
                    <th class="text-center" style="width:150px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($agendas as $item)
                <tr>
                    <td class="fw-semibold">#{{ $item->id_agenda }}</td>
                    <td>
                        <img src="{{ $item->gambar ? (str_starts_with($item->gambar, 'data:') ? $item->gambar : asset($item->gambar)) : 'https://placehold.co/80x55?text=No+Img' }}"
                             alt="{{ $item->nama_kegiatan }}"
                             class="rounded-2 object-fit-cover"
                             style="width:72px;height:48px;">
                    </td>
                    <td class="fw-semibold">{{ $item->nama_kegiatan }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal_kegiatan)->format('d-m-Y') }}</td>
                    <td>{{ $item->lokasi }}</td>
                    <td>{{ $item->penyelenggara }}</td>
                    <td class="text-center">
                        <a href="{{ route('agenda.show', $item->id_agenda) }}" class="btn btn-info btn-sm text-white" title="Detail">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="{{ route('agenda.edit', $item->id_agenda) }}" class="btn btn-warning btn-sm text-white" title="Edit">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                        <form action="{{ route('agenda.destroy', $item->id_agenda) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin ingin menghapus agenda ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        $('#agendaTable').DataTable({
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                zeroRecords: "Data agenda belum tersedia",
                paginate: { previous: "Sebelumnya", next: "Berikutnya" }
            }
        });
    });
</script>
@endpush
