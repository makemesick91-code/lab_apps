<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Asia Dental Lab</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #0D47A1 0%, #1565C0 40%, #1976D2 70%, #42A5F5 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-container {
            width: 100%;
            max-width: 440px;
        }
        .login-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.25);
        }
        .login-logo {
            width: 64px; height: 64px;
            background: linear-gradient(135deg, #0D47A1, #1976D2);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            color: white;
            margin: 0 auto 20px;
            box-shadow: 0 8px 24px rgba(21,101,192,0.4);
        }
        .login-title {
            font-size: 24px;
            font-weight: 700;
            color: #0D47A1;
            text-align: center;
            margin-bottom: 4px;
        }
        .login-subtitle {
            font-size: 13px;
            color: #64748b;
            text-align: center;
            margin-bottom: 32px;
        }
        .form-label { font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px; }
        .form-control {
            border-radius: 10px;
            border: 1.5px solid #e2e8f0;
            padding: 10px 14px;
            font-size: 14px;
            transition: all 0.2s;
        }
        .form-control:focus {
            border-color: #1565C0;
            box-shadow: 0 0 0 3px rgba(21,101,192,0.1);
        }
        .input-group .form-control { border-radius: 10px 0 0 10px; }
        .input-group .btn-outline-secondary {
            border-radius: 0 10px 10px 0;
            border: 1.5px solid #e2e8f0;
            border-left: none;
            color: #64748b;
        }
        .btn-login {
            background: linear-gradient(135deg, #0D47A1, #1976D2);
            border: none;
            color: white;
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            margin-top: 8px;
            transition: all 0.2s;
        }
        .btn-login:hover {
            background: linear-gradient(135deg, #1565C0, #1E88E5);
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(21,101,192,0.35);
        }
        .divider { text-align: center; color: #94a3b8; font-size: 12px; margin: 20px 0; position: relative; }
        .divider::before, .divider::after {
            content: '';
            position: absolute;
            top: 50%;
            width: 45%;
            height: 1px;
            background: #e2e8f0;
        }
        .divider::before { left: 0; }
        .divider::after { right: 0; }
        .footer-text { text-align: center; font-size: 12px; color: #94a3b8; margin-top: 24px; }
        .bg-dots {
            position: fixed;
            inset: 0;
            background-image: radial-gradient(rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 20px 20px;
            pointer-events: none;
        }
    </style>
</head>
<body>
<div class="bg-dots"></div>
<div class="login-container">
    <div class="login-card">
        <div class="login-logo"><i class="fa-solid fa-tooth"></i></div>
        <div class="login-title">Asia Dental Lab</div>
        <div class="login-subtitle">Tracking System - Masuk ke akun Anda</div>

        @if ($errors->any())
            <div class="alert alert-danger rounded-3 mb-3 py-2 px-3" style="font-size:13px">
                <i class="fa-solid fa-triangle-exclamation me-2"></i>
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email') }}" placeholder="nama@email.com" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                        placeholder="••••••••" required id="passwordInput">
                    <button class="btn btn-outline-secondary" type="button" onclick="togglePassword()">
                        <i class="fa-solid fa-eye" id="eyeIcon" style="font-size:13px"></i>
                    </button>
                </div>
            </div>
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="form-check m-0">
                    <input type="checkbox" class="form-check-input" name="remember" id="remember">
                    <label class="form-check-label" for="remember" style="font-size:13px;color:#64748b">Ingat saya</label>
                </div>
            </div>
            <button type="submit" class="btn-login">
                <i class="fa-solid fa-right-to-bracket me-2"></i>Masuk
            </button>
        </form>

        <div class="footer-text">
            &copy; {{ date('Y') }} Asia Dental Laboratory &mdash; All Rights Reserved
        </div>
    </div>
</div>

<script>
function togglePassword() {
    const input = document.getElementById('passwordInput');
    const icon = document.getElementById('eyeIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'fa-solid fa-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'fa-solid fa-eye';
    }
}
</script>
</body>
</html>
