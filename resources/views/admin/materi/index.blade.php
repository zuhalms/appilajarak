<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Materi & Kuis | Appilajarak</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --page-bg: #eef2f7;
            --surface: rgba(255, 255, 255, 0.9);
            --surface-strong: #ffffff;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --brand: #e63946;
            --brand-dark: #b91c1c;
            --card-radius: 24px;
        }

        html, body {
            min-height: 100%;
        }

        body {
            font-family: 'Inter', sans-serif;
            background:
                radial-gradient(circle at top left, rgba(230, 57, 70, 0.12), transparent 30%),
                radial-gradient(circle at top right, rgba(15, 23, 42, 0.08), transparent 25%),
                var(--page-bg);
            color: var(--text-main);
        }

        .page-shell {
            max-width: 1360px;
        }

        .hero-bar {
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.8);
            border-radius: 28px;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.06);
        }

        .hero-title {
            letter-spacing: -0.03em;
            margin-bottom: 0.25rem;
        }

        .hero-subtitle {
            color: var(--text-muted);
            margin-bottom: 0;
        }

        .btn-back-dashboard {
            border: 1px solid rgba(148, 163, 184, 0.22);
            background: linear-gradient(135deg, #ffffff, #f8fafc);
            color: var(--text-main);
            border-radius: 14px;
            padding: 0.75rem 1rem;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.06);
            transition: transform 0.2s ease, box-shadow 0.2s ease, color 0.2s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
            font-weight: 600;
        }

        .btn-back-dashboard:hover {
            transform: translateY(-1px);
            color: var(--brand-dark);
            box-shadow: 0 14px 28px rgba(15, 23, 42, 0.1);
        }

        .section-card {
            background: var(--surface);
            border: 1px solid rgba(148, 163, 184, 0.16);
            border-radius: var(--card-radius);
            box-shadow: 0 14px 30px rgba(15, 23, 42, 0.06);
            overflow: hidden;
        }

        .section-card .card-header {
            border-bottom: 1px solid rgba(148, 163, 184, 0.14);
            padding: 1rem 1.25rem;
        }

        .header-primary {
            background: linear-gradient(135deg, #2b6cb0, #1d4ed8);
        }

        .header-dark {
            background: linear-gradient(135deg, #111827, #374151);
        }

        .section-card .card-body {
            padding: 1.25rem;
        }

        .table thead th {
            color: var(--text-muted);
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            border-bottom-width: 1px;
        }

        .table tbody td {
            vertical-align: middle;
        }

        .table > :not(:first-child) {
            border-top: 0;
        }

        .badge-soft-info {
            background: rgba(14, 165, 233, 0.12);
            color: #0369a1;
        }

        .badge-soft-success {
            background: rgba(34, 197, 94, 0.14);
            color: #15803d;
        }

        .content-card {
            background: rgba(255, 255, 255, 0.85);
            border-radius: 18px;
            border: 1px solid rgba(148, 163, 184, 0.14);
            padding: 1rem;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(230, 57, 70, 0.04);
        }

        @media (max-width: 767.98px) {
            .hero-bar {
                border-radius: 22px;
            }

            .section-card .card-body {
                padding: 1rem;
            }

            .btn-back-dashboard {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body class="bg-light">

<div class="container page-shell py-4 py-lg-5">
    <div class="hero-bar p-4 p-lg-4 mb-4">
        <div class="d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3">
            <div>
                <h2 class="hero-title fw-bold">Manajemen Konten Appilajarak</h2>
                <p class="hero-subtitle">Kelola materi Lontara dan bank soal kuis dari satu halaman.</p>
            </div>
            <div class="d-flex flex-column flex-sm-row gap-2">
                <a href="{{ route('dashboard') }}" class="btn-back-dashboard">
                    <i class="fas fa-arrow-left"></i>
                    Kembali ke Dashboard
                </a>
                <a href="{{ route('materi.create') }}" class="btn btn-primary rounded-3 px-3 py-2 fw-semibold"><i class="fas fa-plus me-1"></i> Tambah Materi</a>
                <a href="{{ route('kuis.create') }}" class="btn btn-dark rounded-3 px-3 py-2 fw-semibold"><i class="fas fa-plus me-1"></i> Tambah Soal Kuis</a>
            </div>
        </div>
    </div>

    <div class="card section-card mb-4 mb-lg-5">
        <div class="card-header header-primary text-white">
            <h5 class="mb-0">Daftar Materi Lontara (Firestore)</h5>
        </div>
        <div class="card-body">
            <div class="content-card">
            <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Aksara</th>
                        <th>Judul</th>
                        <th>Audio</th>
                        <th>Animasi Key</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($materiDocs as $doc)
                    <tr>
                        <td style="font-size: 1.5rem;">{{ $doc['aksara'] }}</td>
                        <td>{{ $doc['judul'] }}</td>
                        <td>
                            <audio controls style="height: 30px;">
                                <source src="{{ $doc['audio_url'] }}" type="audio/mpeg">
                            </audio>
                        </td>
                        <td><code>{{ $doc['animasi_key'] }}</code></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            </div>
            </div>
        </div>
    </div>

    <div class="card section-card">
        <div class="card-header header-dark text-white">
            <h5 class="mb-0">Bank Soal Kuis (Multi-Level)</h5>
        </div>
        <div class="card-body">
            <div class="content-card">
            <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Level</th>
                        <th>Tipe</th>
                        <th>Pertanyaan</th>
                        <th>Jawaban</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kuisDocs as $doc)
                    <tr>
                        <td><span class="badge bg-info text-dark">{{ strtoupper($doc['level']) }}</span></td>
                        <td>{{ $doc['tipe_soal'] }}</td>
                        <td>{{ Str::limit($doc['pertanyaan'], 50) }}</td>
                        <td><span class="badge bg-success">{{ strtoupper($doc['jawaban_benar']) }}</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>