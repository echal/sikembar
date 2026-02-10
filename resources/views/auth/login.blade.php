<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIKEMBAR - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1b7f3b 0%, #155f2d 50%, #0d4420 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }

        .login-header {
            background: #fff;
            text-align: center;
            padding: 32px 24px 20px;
            border-bottom: 3px solid #1b7f3b;
        }

        .login-header h4 {
            color: #1b7f3b;
            font-weight: 800;
            letter-spacing: 2px;
            margin: 0;
        }

        .login-header p {
            color: #666;
            font-size: 0.78rem;
            margin: 6px 0 0;
        }

        .login-body {
            background: #fff;
            padding: 28px 32px 32px;
        }

        .form-label {
            font-weight: 600;
            font-size: 0.82rem;
            color: #444;
        }

        .form-control:focus {
            border-color: #1b7f3b;
            box-shadow: 0 0 0 0.2rem rgba(27, 127, 59, 0.15);
        }

        .btn-login {
            background: #1b7f3b;
            border: none;
            font-weight: 600;
            letter-spacing: 0.5px;
            padding: 10px;
        }

        .btn-login:hover {
            background: #155f2d;
        }

        .login-footer {
            text-align: center;
            padding: 16px;
            background: #f8f9fa;
            font-size: 0.72rem;
            color: #888;
        }
    </style>
</head>
<body>
    <div class="login-card card border-0">
        <div class="login-header">
            <h4><i class="bi bi-building"></i> SIKEMBAR</h4>
            <p>Sistem Informasi Kearsipan<br>Kementerian Agama Provinsi Sulawesi Barat</p>
        </div>

        <div class="login-body">
            @if($errors->any())
            <div class="alert alert-danger py-2" style="font-size: 0.82rem;">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="email" class="form-control"
                               value="{{ old('email') }}" placeholder="email@sikembar.go.id" required autofocus>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" class="form-control"
                               placeholder="Masukkan password" required>
                    </div>
                </div>

                <div class="mb-3 form-check">
                    <input type="checkbox" name="remember" class="form-check-input" id="remember"
                           {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label" for="remember" style="font-size: 0.82rem;">Ingat saya</label>
                </div>

                <button type="submit" class="btn btn-login btn-success w-100">
                    <i class="bi bi-box-arrow-in-right"></i> Masuk
                </button>
            </form>
        </div>

        <div class="login-footer">
            Kantor Wilayah Kementerian Agama Provinsi Sulawesi Barat &copy; {{ date('Y') }}
        </div>
    </div>
</body>
</html>
