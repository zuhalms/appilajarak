<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | Appilajarak</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/img/logo_appilajarak.png') }}">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --page-bg: #eef2f7;
            --sidebar-bg: #0f172a;
            --sidebar-bg-soft: #172036;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --brand: #e63946;
            --card-radius: 20px;
        }

        html, body {
            min-height: 100%;
        }

        body {
            font-family: 'Inter', sans-serif;
            background:
                radial-gradient(circle at top left, rgba(230, 57, 70, 0.12), transparent 32%),
                radial-gradient(circle at top right, rgba(15, 23, 42, 0.08), transparent 28%),
                var(--page-bg);
            color: var(--text-main);
        }

        .sidebar {
            height: 100vh;
            width: 280px;
            position: fixed;
            inset: 0 auto 0 0;
            background: linear-gradient(180deg, var(--sidebar-bg), var(--sidebar-bg-soft));
            color: white;
            transition: 0.3s ease;
            box-shadow: 12px 0 32px rgba(15, 23, 42, 0.18);
            overflow-y: auto;
            z-index: 1030;
        }

        .sidebar-header {
            padding: 28px 20px 22px;
            text-align: center;
            border-bottom: 1px solid rgba(148, 163, 184, 0.14);
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.04), transparent);
        }

        .sidebar-header h5 {
            letter-spacing: 0.3px;
        }

        .nav-link {
            color: #94a3b8;
            margin: 4px 14px;
            padding: 13px 16px;
            border-radius: 14px;
            transition: 0.2s ease;
            display: flex;
            align-items: center;
            text-decoration: none;
            font-weight: 500;
        }

        .nav-link i {
            margin-right: 12px;
            width: 20px;
            text-align: center;
        }

        .nav-link:hover,
        .nav-link.active {
            color: white;
            background: rgba(255, 255, 255, 0.08);
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.06);
            transform: translateX(2px);
        }

        .nav-link.active {
            background: rgba(230, 57, 70, 0.18);
        }

        .main-content {
            margin-left: 280px;
            padding: 36px;
        }

        .page-header {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.7);
            border-radius: 24px;
            padding: 24px 28px;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.06);
        }

        .page-title {
            margin-bottom: 4px;
            letter-spacing: -0.02em;
        }

        .page-subtitle {
            color: var(--text-muted);
            margin-bottom: 0;
        }

        .pill-date {
            background: linear-gradient(135deg, #ffffff, #f8fafc);
            color: var(--text-main);
            border: 1px solid rgba(148, 163, 184, 0.18);
            border-radius: 999px;
            padding: 0.7rem 1rem;
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.05);
        }

        .card-stat {
            border: 1px solid rgba(148, 163, 184, 0.16);
            border-radius: var(--card-radius);
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.06);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.9);
        }

        .card-stat:hover {
            transform: translateY(-4px);
            box-shadow: 0 18px 36px rgba(15, 23, 42, 0.1);
        }

        .card-stat .card-body {
            padding: 1.4rem;
        }

        .icon-box {
            width: 54px;
            height: 54px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            box-shadow: 0 10px 20px rgba(15, 23, 42, 0.12);
        }

        .stat-label {
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        .stat-value {
            letter-spacing: -0.03em;
            margin-bottom: 0;
        }

        .info-card {
            border: 1px solid rgba(148, 163, 184, 0.16);
            border-radius: 24px;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.06);
            background: rgba(255, 255, 255, 0.9);
        }

        .info-card .card-body {
            padding: 1.5rem;
        }

        .bg-merah {
            background: linear-gradient(135deg, #ff5b67, var(--brand));
            color: white;
        }

        @media (max-width: 991.98px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main-content {
                margin-left: 0;
                padding: 18px;
            }

            .page-header {
                padding: 20px;
            }
        }

        @media (max-width: 575.98px) {
            .sidebar-header {
                padding: 22px 16px 18px;
            }

            .nav-link {
                margin: 4px 10px;
            }

            .page-header {
                border-radius: 18px;
            }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-header">
        <img src="{{ asset('assets/img/logo_appilajarak.png') }}" width="70" alt="Logo">
        <h5 class="mt-3 fw-bold">Appilajarak Admin</h5>
    </div>
    <div class="mt-4">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
                    <i class="fas fa-chart-line"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('materi.index') }}" class="nav-link {{ request()->is('materi*') ? 'active' : '' }}">
                    <i class="fas fa-book-open"></i> Manajemen Materi
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link {{ request()->is('pengguna*') ? 'active' : '' }}">
                    <i class="fas fa-users"></i> Daftar Pengguna
                </a>
            </li>
            <li class="nav-item mt-3">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="nav-link bg-transparent border-0 w-100 text-start" style="cursor: pointer;">
                        <i class="fas fa-sign-out-alt"></i> Keluar
                    </button>
                </form>
            </li>
        </ul>
    </div>
</div>

<div class="main-content">
    <div class="page-header d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
        <div>
            <h2 class="page-title fw-bold">Ringkasan Panel Control</h2>
            <p class="page-subtitle">Pantau kondisi utama sistem dari satu layar.</p>
        </div>
        <span class="pill-date">{{ date('d F Y') }}</span>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card card-stat h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-box bg-primary text-white me-3">
                        <i class="fas fa-microphone"></i>
                    </div>
                    <div>
                        <p class="stat-label mb-1">Total Materi</p>
                        <h3 class="stat-value fw-bold">0</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-stat h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-box bg-success text-white me-3">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <div>
                        <p class="stat-label mb-1">Siswa Aktif</p>
                        <h3 class="stat-value fw-bold">0</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-stat h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-box bg-merah me-3">
                        <i class="fas fa-cloud-upload-alt"></i>
                    </div>
                    <div>
                        <p class="stat-label mb-1">Storage Firebase</p>
                        <h3 class="stat-value fw-bold">Aktif</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-md-12">
            <div class="card info-card">
                <div class="card-body">
                    <h5 class="fw-bold mb-3"><i class="fas fa-info-circle text-warning me-2"></i> Petunjuk Penggunaan</h5>
                    <p class="text-muted mb-0">Gunakan menu di samping untuk menambahkan materi Lontara baru. Pastikan file audio berformat <strong>MP3</strong> dan animasi berformat <strong>JSON (Lottie)</strong> agar aplikasi Android dapat memprosesnya dengan benar.</p>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>