<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Agenda Kegiatan — 251011700264</title>
    <style>
        @page { size: A4 portrait; margin: 15mm; }
        body { font-family: Arial, Helvetica, sans-serif; font-size: 12px; color: #1e293b; margin: 0; padding: 20px; }
        .actions { margin-bottom: 16px; display: flex; gap: 10px; }
        .btn { padding: 8px 16px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; text-decoration: none; font-size: 13px; }
        .btn-pdf { background: #dc2626; color: #fff; }
        .btn-back { background: #64748b; color: #fff; }
        .header { text-align: center; border-bottom: 2px solid #0f172a; padding-bottom: 10px; margin-bottom: 16px; }
        .header h2 { margin: 0 0 4px; font-size: 18px; }
        .header p { margin: 2px 0; font-size: 12px; color: #475569; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #cbd5e1; padding: 8px 10px; text-align: left; vertical-align: middle; }
        th { background: #1e3a8a; color: #ffffff; }
        tr:nth-child(even) { background: #f8fafc; }
        .thumb { width: 70px; height: 48px; object-fit: cover; border-radius: 4px; }
        .footer { margin-top: 20px; text-align: right; font-size: 11px; color: #475569; }
        @media print {
            body { padding: 0; }
            .no-print { display: none !important; }
            th { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>
</head>
<body>
    <div class="actions no-print">
        <button onclick="window.print()" class="btn btn-pdf">Simpan / Cetak PDF</button>
        <a href="{{ route('agenda.index') }}" class="btn btn-back">Kembali</a>
    </div>

    <div class="header">
        <h2>LAPORAN DATA AGENDA KEGIATAN</h2>
        <p>Program Studi Sistem Informasi — Universitas Pamulang</p>
        <p>Nama: Muhammad Zhafkaviandra Bastyan | NIM: 251011700264</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width:40px;">No</th>
                <th style="width:80px;">ID Agenda</th>
                <th style="width:85px;">Gambar</th>
                <th>Nama Kegiatan</th>
                <th style="width:110px;">Tanggal</th>
                <th>Lokasi</th>
                <th>Penyelenggara</th>
            </tr>
        </thead>
        <tbody>
            @forelse($agendas as $i => $item)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>#{{ $item->id_agenda }}</td>
                <td>
                    @if($item->gambar)
                        <img src="{{ (str_starts_with($item->gambar, 'data:') ? $item->gambar : asset($item->gambar)) }}" class="thumb" alt="{{ $item->nama_kegiatan }}">
                    @else
                        -
                    @endif
                </td>
                <td>{{ $item->nama_kegiatan }}</td>
                <td>{{ \Carbon\Carbon::parse($item->tanggal_kegiatan)->format('d-m-Y') }}</td>
                <td>{{ $item->lokasi }}</td>
                <td>{{ $item->penyelenggara }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center;">Belum ada data agenda kegiatan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ now()->format('d-m-Y H:i') }} WIB
    </div>

    <script>
        window.onload = function () { window.print(); };
    </script>
</body>
</html>
