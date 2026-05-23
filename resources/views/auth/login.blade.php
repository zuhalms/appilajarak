<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Appilajarak</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .login-card { border: none; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .btn-login { background-color: #E63946; border: none; padding: 12px; border-radius: 10px; font-weight: bold; }
        .btn-login:hover { background-color: #D62828; }
        .logo-img { max-width: 150px; margin-bottom: 20px; }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card login-card p-4">
                <div class="text-center">
                    <img src="{{ asset('assets/img/logo_appilajarak.png') }}" class="logo-img" alt="Logo Appilajarak">
                    <h4 class="fw-bold">Admin Appilajarak</h4>
                    <p class="text-muted">Silakan masuk ke panel kontrol</p>
                </div>
                
                <form action="{{ route('login.post') }}" method="POST" class="mt-3">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="admin@email.com" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="******" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-login w-100 text-white">MASUK</button>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>