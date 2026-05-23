<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Materi Lontara | Appilajarak</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ url('assets/img/logo_appilajarak.png') }}">
    <link rel="shortcut icon" href="{{ url('assets/img/logo_appilajarak.png') }}" type="image/x-icon">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow border-0">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Tambah Materi Lontara Baru</h5>
                    <a href="{{ route('materi.index') }}" class="btn btn-sm btn-light">Kembali</a>
                </div>
                <div class="card-body p-4">
                    
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <form action="{{ route('materi.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Judul Materi (Alfabet)</label>
                            <input type="text" name="judul" class="form-control" placeholder="Contoh: Ka" required>
                            <div class="form-text">Cara baca huruf dalam huruf latin.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Aksara Lontara</label>
                            <input type="text" name="aksara" class="form-control" style="font-size: 1.5rem;" placeholder="Contoh: ꨀ" required>
                            <div class="form-text">Copy-paste simbol aksara Lontara di sini.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">File Audio Pelafalan (.mp3)</label>
                            <input type="file" name="audio" class="form-control" accept="audio/*" required>
                            <div class="form-text">File ini akan diunggah ke Firebase Storage.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Animasi Key (Lottie JSON)</label>
                            <input type="text" name="animasi_key" class="form-control" placeholder="Contoh: anim_ka" required>
                            <div class="form-text text-danger">PENTING: Nama ini harus sama persis dengan nama file JSON yang ada di folder assets aplikasi Flutter Anda.</div>
                        </div>

                        <hr>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">Simpan ke Firebase</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>