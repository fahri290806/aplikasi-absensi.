<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Absensi Modern</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <style>
        body {
            background: linear-gradient(135deg, #e0c3fc 0%, #8ec5fc 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden; /* Mencegah scrollbar bawah muncul saat animasi */
        }
        .card {
            border: none;
            border-radius: 15px;
            transition: transform 0.3s ease, box-shadow 0.3s ease; /* Efek transisi halus */
        }
        /* Efek melayang (hover) saat kursor diarahkan ke card */
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
        }
        .card-header {
            border-radius: 15px 15px 0 0 !important;
            font-weight: 600;
        }
        .table-container {
            background-color: white;
            border-radius: 15px;
            overflow: hidden;
        }
        .btn-custom {
            border-radius: 8px;
            font-weight: 500;
            letter-spacing: 0.5px;
            transition: all 0.3s;
        }
        .btn-custom:hover {
            transform: scale(1.02);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm mb-4 animate__animated animate__fadeInDown">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">
            <i class="bi bi-person-lines-fill me-2"></i>Sistem Absensi
        </a>
    </div>
</nav>

<div class="container">
    <div class="row">
        <div class="col-md-4 mb-4 animate__animated animate__fadeInLeft animate__delay-1s">
            <div class="card shadow-lg">
                <div class="card-header bg-dark text-white py-3">
                    <i class="bi bi-pencil-square me-2"></i>Form Isi Absensi
                </div>
                <div class="card-body p-4">
                    
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show animate__animated animate__bounceIn" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('absensi.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label text-muted fw-bold">Nama Lengkap</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                                <input type="text" name="nama" class="form-control" required placeholder="Masukkan nama...">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted fw-bold">Tanggal</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-calendar-event"></i></span>
                                <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label text-muted fw-bold">Keterangan</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-tag"></i></span>
                                <select name="keterangan" class="form-select" required>
                                    <option value="Hadir">Hadir</option>
                                    <option value="Izin">Izin</option>
                                    <option value="Sakit">Sakit</option>
                                </select>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary btn-custom w-100 py-2">
                            <i class="bi bi-save me-2"></i>Simpan Data
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8 animate__animated animate__fadeInRight animate__delay-1s">
            <div class="card shadow-lg table-container">
                <div class="card-header bg-white text-primary border-bottom py-3 fs-5">
                    <i class="bi bi-table me-2"></i>Riwayat Kehadiran Masuk
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="px-4 py-3">No</th>
                                    <th class="py-3">Nama</th>
                                    <th class="py-3">Tanggal</th>
                                    <th class="py-3">Status</th>
                                    <th class="py-3">Waktu Input</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($attendances as $index => $absen)
                                <tr class="animate__animated animate__fadeInUp" style="animation-delay: {{ $index * 0.1 }}s;">
                                    <td class="px-4">{{ $index + 1 }}</td>
                                    <td class="fw-semibold text-secondary">{{ $absen->nama }}</td>
                                    <td>{{ \Carbon\Carbon::parse($absen->tanggal)->format('d M Y') }}</td>
                                    <td>
                                        @if($absen->keterangan == 'Hadir')
                                            <span class="badge bg-success bg-opacity-75 px-3 py-2 rounded-pill"><i class="bi bi-check2-circle me-1"></i>Hadir</span>
                                        @elseif($absen->keterangan == 'Izin')
                                            <span class="badge bg-warning text-dark bg-opacity-75 px-3 py-2 rounded-pill"><i class="bi bi-envelope-paper me-1"></i>Izin</span>
                                        @else
                                            <span class="badge bg-danger bg-opacity-75 px-3 py-2 rounded-pill"><i class="bi bi-heart-pulse me-1"></i>Sakit</span>
                                        @endif
                                    </td>
                                    <td class="text-muted"><i class="bi bi-clock me-1"></i>{{ $absen->created_at->format('H:i:s') }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                        Belum ada data absensi yang masuk.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>