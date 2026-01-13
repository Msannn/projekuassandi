<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIKAD PMB</title>
    
    {{-- LOAD LIBRARY CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* Styling Khusus Halaman Login */
        body {
            background-color: #f3f4f6;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: system-ui, -apple-system, sans-serif;
        }
        .card {
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            width: 100%;
            max-width: 400px; /* Batasi lebar form */
        }
        .brand-logo {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #0d6efd, #0a58ca);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            margin: -50px auto 20px; /* Posisi naik ke atas card */
            border: 5px solid #f3f4f6; /* Efek border tembus */
        }
        .form-control {
            padding: 12px 15px;
            border-radius: 0 8px 8px 0; /* Rounded hanya di kanan */
            font-size: 0.95rem;
            border-left: none;
        }
        .input-group-text {
            border-radius: 8px 0 0 8px; /* Rounded hanya di kiri */
            background-color: #f8f9fa;
            border-right: none;
            color: #6c757d;
            width: 45px;
            justify-content: center;
        }
        .form-control:focus {
            box-shadow: none;
            border-color: #dee2e6;
        }
        .input-group:focus-within .form-control,
        .input-group:focus-within .input-group-text {
            border-color: #3b82f6;
            color: #3b82f6;
        }
        .btn-primary {
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            background: linear-gradient(to right, #0d6efd, #0056b3);
            border: none;
            letter-spacing: 0.5px;
        }
        .btn-primary:hover {
            background: linear-gradient(to right, #0b5ed7, #004494);
        }
    </style>
</head>
<body>

    <div class="card rounded-4 p-3">
        <div class="card-body pt-0 px-4 pb-4">
            
            {{-- LOGO BRAND (Bulat di Atas) --}}
            <div class="brand-logo shadow-sm">
                <i class="fas fa-graduation-cap"></i>
            </div>

            <div class="text-center mb-4">
                <h4 class="fw-bold text-dark">Selamat Datang</h4>
                <p class="text-muted small">Silakan login untuk mengakses SIKAD.</p>
            </div>

            {{-- ERROR MESSAGE --}}
            @if ($errors->any())
                <div class="alert alert-danger py-2 small shadow-sm border-0 mb-4 rounded-3 d-flex align-items-center">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <div>{{ $errors->first() }}</div>
                </div>
            @endif

            {{-- FORM LOGIN --}}
            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Input Email --}}
                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted mb-1">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                        <input type="email" name="email" class="form-control" placeholder="nama@email.com" required autofocus>
                    </div>
                </div>

                {{-- Input Password --}}
                <div class="mb-4">
                    <label class="form-label small fw-bold text-muted mb-1">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                </div>

                {{-- Tombol Login --}}
                <button type="submit" class="btn btn-primary w-100 shadow-sm mb-3">
                    MASUK SEKARANG <i class="fas fa-arrow-right ms-2"></i>
                </button>
                
                {{-- Footer Link (Opsional) --}}
                <div class="text-center mt-3">
                    <a href="{{ route('register') }}" class="small text-decoration-none text-muted">
                        Belum punya akun? <span class="fw-bold text-primary">Daftar disini</span>
                    </a>
                </div>

            </form>
        </div>
    </div>

</body>
</html>