<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - ToDo App</title>
    <!-- Memanggil aset CSS asli dari folder public -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(rgba(250, 250, 245, 0.85), rgba(214, 226, 195, 0.85)),
            url('https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?q=80&w=1964&auto=format&fit=crop')  no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
        }

        .register-container {
            width: 100%;
            max-width: 900px;
        }

        .register-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.8);
            overflow: hidden;
            background-color: #ffffff;
        }

        .brand-section {
            background: linear-gradient(135deg, #10aeb9 0%, #057996 100%);
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
        }

        .form-section {
            padding: 40px;
        }

        .form-control-custom {
            border-radius: 8px;
            padding: 12px 16px;
            height: auto;
            border: 1px solid #e2e8f0;
            display: block;
            width: 90%;

        }

        .form-control-custom:focus {
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
            border-color: #1793b3;
        }

        .btn-register {
            background-color: #7eeec9;
            color: white;
            border-radius: 8px;
            font-weight: 600;
            padding: 12px;
        }

        .btn-register:hover {
            background-color: #059669;
            color: white;
        }   
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10 col-lg-8">
                <div class="card register-card">
                    <div class="row no-gutters">

                        <!-- Left Side Panel (Desktop Only) -->
                        <div class="col-md-5 d-none d-md-flex brand-section text-center">
                            <i class="fas fa-user-plus mb-3" style="font-size: 64px;"></i>
                            <h2 class="font-weight-bold">Join Us</h2>
                            <p class="small text-white-50">Mulai langkah awal untuk harimu yang lebih terorganisir.</p>
                        </div>

                        <!-- Right Side Form -->
                        <div class="col-md-7 form-section">
                            <h4 class="font-weight-bold text-dark mb-2">Buat Akun Baru</h4>
                            <p class="text-muted small mb-4">Silakan isi formulir dengan benar.</p>

                            @if($errors->any())
                                <div class="alert alert-danger py-2 small">
                                    <ul class="mb-0 pl-3">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form action="{{ url('/register') }}" method="POST">
                                @csrf
                                <div class="form-group mb-3">
                                    <label class="small font-weight-bold text-muted">NAMA LENGKAP</label>
                                    <input type="text" name="name" class="form-control form-control-custom"
                                        placeholder="Nama Anda" value="{{ old('name') }}" required>
                                </div>
                                <div class="form-group mb-3">
                                    <label class="small font-weight-bold text-muted">ALAMAT EMAIL</label>
                                    <input type="email" name="email" class="form-control form-control-custom"
                                        placeholder="nama@email.com" value="{{ old('email') }}" required>
                                </div>
                                <div class="form-group mb-3">
                                    <label class="small font-weight-bold text-muted">PASSWORD</label>
                                    <input type="password" name="password" class="form-control form-control-custom"
                                        placeholder="Minimal 6 karakter" required>
                                </div>
                                <div class="form-group mb-4">
                                    <label class="small font-weight-bold text-muted">KONFIRMASI PASSWORD</label>
                                    <input type="password" name="password_confirmation"
                                        class="form-control form-control-custom" placeholder="Ulangi password" required>
                                </div>
                                <button type="submit" class="btn btn-register btn-block shadow-sm">
                                    Daftar <i class="fas fa-user-check ml-1"></i>
                                </button>
                            </form>
                            <hr class="my-4">
                            <p class="text-center text-muted small mb-0">Sudah punya akun? <a
                                    href="{{ route('login') }}" class="font-weight-bold text-success">Login di sini</a>
                            </p>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>