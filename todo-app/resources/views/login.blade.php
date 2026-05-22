<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Taskflow</title>
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(rgba(245, 247, 250, 0.85), rgba(195, 207, 226, 0.85)),
            url('https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?q=80&w=1964&auto=format&fit=crop')  no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 800px;
            /* Membatasi lebar maksimal card agar seimbang di tengah */
        }

        .login-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            background-color: #ffffff;
        }

        .brand-section {
            background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%);
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 50px 40px;
            text-align: center;
        }

        .form-section {
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-control-custom {
            border-radius: 8px;
            padding: 12px 16px;
            height: auto;
            border: 1px solid #e2e8f0;
            display: block;
            width: 95%;

        }

        .form-control-custom:focus {
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
            border-color: #4f46e5;
            outline: none;
        }

        .btn-login {
            background-color: #4f46e5;
            color: white !important;
            border-radius: 8px;
            font-weight: 600;
            padding: 12px;
            border: none;
            transition: background 0.2s;
        }

        .btn-login:hover {
            background-color: #4338ca;
        }
    </style>
</head>

<body>

    <div class="login-container">
        <div class="card login-card">
            <div class="row no-gutters align-items-stretch">

                <div class="col-md-5 d-none d-md-flex brand-section">
                    <i class="fas fa-check-double mb-3" style="font-size: 64px;"></i>
                    <h2 class="font-weight-bold mb-2">List Flow</h2>
                    <p class="small text-white-50 mb-0">Kelola produktivitas harian Anda dengan mudah, cepat, dan rapi.
                    </p>
                </div>

                <div class="col-md-7 form-section">
                    <h4 class="font-weight-bold text-dark mb-1">Selamat Datang Kembali</h4>
                    <p class="text-muted small mb-4">Silakan masuk ke akun Anda.</p>

                    @if(session('success'))
                        <div class="alert alert-success py-2 small mb-3">{{ session('success') }}</div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger py-2 small mb-3">
                            <i class="fas fa-exclamation-triangle mr-1"></i> {{ $errors->first() }}
                        </div>
                    @endif

                    <form action="{{ url('/login') }}" method="POST">
                        @csrf
                        <div class="form-group mb-3">
                            <label class="small font-weight-bold text-muted mb-2">EMAIL ADDRESS</label>
                            <input type="email" name="email" class="form-control form-control-custom"
                                placeholder="contoh@email.com" required autocomplete="email">
                        </div>
                        <div class="form-group mb-4">
                            <label class="small font-weight-bold text-muted mb-2">PASSWORD</label>
                            <input type="password" name="password" class="form-control form-control-custom"
                                placeholder="••••••••" required>
                        </div>
                        <button type="submit" class="btn btn-login btn-block shadow-sm">
                            Masuk <i class="fas fa-arrow-right ml-1"></i>
                        </button>
                    </form>

                    <hr class="my-4">
                    <p class="text-center text-muted small mb-0">
                        Belum punya akun? <a href="{{ route('register') }}" class="font-weight-bold text-primary">Daftar
                            sekarang</a>
                    </p>
                </div>

            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>