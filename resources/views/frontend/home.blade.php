<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Agenda Kegiatan — SI UNPAM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f4f7fb; color: #1e293b; }
        .navbar-custom { background: rgba(15, 23, 42, 0.92); backdrop-filter: blur(10px); }
        .hero {
            background: linear-gradient(135deg, #0f172a 0%, #1d4ed8 60%, #2563eb 100%);
            color: #fff;
            padding: 88px 0 72px;
        }
        .agenda-card {
            border: 0;
            border-radius: 16px;
            overflow: hidden;
            transition: transform .22s ease, box-shadow .22s ease;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.06);
        }
        .agenda-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 14px 30px rgba(15, 23, 42, 0.12);
        }
        .agenda-img {
            height: 210px;
            width: 100%;
            object-fit: cover;
        }
        .date-badge {
            background: #eff6ff;
            color: #1d4ed8;
            font-weight: 600;
            font-size: 0.82rem;
            padding: 5px 12px;
            border-radius: 999px;
            display: inline-block;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top py-3">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('home') }}">
            <i class="bi bi-calendar2-event-fill text-info fs-4"></i>
            <span>AgendaHub <small class="fw-normal text-secondary">SI UNPAM</small></span>
        </a>
        <div class="ms-auto d-flex align-items-center gap-2">
            @auth
                <a href="{{ route('agenda.index') }}" class="btn btn-info btn-sm fw-semibold px-3 rounded-pill">
                    <i class="bi bi-speedometer2 me-1"></i> Dashboard Admin
                </a>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm fw-semibold px-3 rounded-pill">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Login Admin
                </a>
            @endauth
        </div>
    </div>
</nav>

<section class="hero">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="badge bg-info text-dark fw-semibold px-3 py-2 rounded-pill mb-3">
                    <i class="bi bi-stars me-1"></i> Portal Informasi Kegiatan Resmi
                </span>
                <h1 class="display-5 fw-bold mb-3">Daftar Agenda Kegiatan Terbaru</h1>
                <p class="lead opacity-75 mb-4">
                    Temukan jadwal seminar, workshop, rapat, dan berbagai kegiatan kampus maupun komunitas secara cepat dan terstruktur.
                </p>
                <div class="input-group input-group-lg shadow-sm" style="max-width: 520px;">
                    <span class="input-group-text bg-white border-0 text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" id="searchAgenda" class="form-control border-0" placeholder="Cari nama kegiatan, lokasi, atau penyelenggara...">
                </div>
            </div>
            <div class="col-lg-4 text-lg-end">
                <div class="bg-white bg-opacity-10 border border-white border-opacity-25 rounded-4 p-4 d-inline-block text-start">
                    <div class="small text-info fw-semibold">TOTAL AGENDA TERDAFTAR</div>
                    <div class="display-4 fw-bold">{{ $agendas->count() }}</div>
                    <div class="small opacity-75">Update langsung dari sistem admin</div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-1">Jadwal Kegiatan</h3>
                <p class="text-muted mb-0">Menampilkan seluruh agenda yang telah dipublikasikan.</p>
            </div>
        </div>

        @if($agendas->isEmpty())
            <div class="text-center py-5 bg-white rounded-4 shadow-sm">
                <i class="bi bi-calendar-x display-3 text-muted"></i>
                <h5 class="mt-3 fw-bold">Belum Ada Agenda Kegiatan</h5>
                <p class="text-muted mb-3">Silakan login sebagai admin untuk menambahkan data agenda pertama.</p>
                <a href="{{ route('login') }}" class="btn btn-primary rounded-pill px-4">Login Admin</a>
            </div>
        @else
            <div class="row g-4" id="agendaList">
                @foreach($agendas as $item)
                <div class="col-md-6 col-lg-4 agenda-item">
                    <div class="card agenda-card h-100 bg-white">
                        <img src="{{ $item->gambar ? (str_starts_with($item->gambar, 'data:') ? $item->gambar : asset($item->gambar)) : 'https://placehold.co/600x400/1d4ed8/ffffff?text=Agenda+Kegiatan' }}"
                             alt="{{ $item->nama_kegiatan }}" class="agenda-img">
                        <div class="card-body d-flex flex-column p-4">
                            <div class="mb-2">
                                <span class="date-badge">
                                    <i class="bi bi-calendar3 me-1"></i>
                                    {{ \Carbon\Carbon::parse($item->tanggal_kegiatan)->translatedFormat('d F Y') }}
                                </span>
                            </div>
                            <h5 class="card-title fw-bold mb-2">{{ $item->nama_kegiatan }}</h5>
                            <div class="text-muted small mb-1">
                                <i class="bi bi-geo-alt-fill text-danger me-1"></i> {{ $item->lokasi }}
                            </div>
                            <div class="text-muted small mb-3">
                                <i class="bi bi-building-fill text-primary me-1"></i> {{ $item->penyelenggara }}
                            </div>
                            <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center">
                                <span class="small text-secondary">ID #{{ $item->id_agenda }}</span>
                                <button class="btn btn-sm btn-outline-primary rounded-pill px-3"
                                        data-bs-toggle="modal"
                                        data-bs-target="#detailModal{{ $item->id_agenda }}">
                                    Detail <i class="bi bi-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Detail -->
                <div class="modal fade" id="detailModal{{ $item->id_agenda }}" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 rounded-4 overflow-hidden">
                            <img src="{{ $item->gambar ? (str_starts_with($item->gambar, 'data:') ? $item->gambar : asset($item->gambar)) : 'https://placehold.co/600x400/1d4ed8/ffffff?text=Agenda+Kegiatan' }}"
                                 class="w-100" style="max-height:240px; object-fit:cover;" alt="{{ $item->nama_kegiatan }}">
                            <div class="modal-body p-4">
                                <span class="date-badge mb-2">
                                    {{ \Carbon\Carbon::parse($item->tanggal_kegiatan)->translatedFormat('d F Y') }}
                                </span>
                                <h4 class="fw-bold mb-3">{{ $item->nama_kegiatan }}</h4>
                                <ul class="list-unstyled text-muted mb-0">
                                    <li class="mb-2"><i class="bi bi-hash text-primary me-2"></i><strong>ID Agenda:</strong> {{ $item->id_agenda }}</li>
                                    <li class="mb-2"><i class="bi bi-geo-alt-fill text-danger me-2"></i><strong>Lokasi:</strong> {{ $item->lokasi }}</li>
                                    <li><i class="bi bi-building-fill text-primary me-2"></i><strong>Penyelenggara:</strong> {{ $item->penyelenggara }}</li>
                                </ul>
                            </div>
                            <div class="modal-footer border-0 pt-0 px-4 pb-4">
                                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

<footer class="py-4 bg-white border-top mt-5">
    <div class="container d-flex flex-wrap justify-content-between align-items-center small text-muted">
        <div>&copy; 2026 Muhammad Zhafkaviandra Bastyan (251011700264)</div>
        <div>UAS Rekayasa Web — Sistem Informasi Universitas Pamulang</div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('searchAgenda')?.addEventListener('input', function () {
        const keyword = this.value.toLowerCase();
        document.querySelectorAll('.agenda-item').forEach(card => {
            card.style.display = card.innerText.toLowerCase().includes(keyword) ? '' : 'none';
        });
    });
</script>
</body>
</html>
