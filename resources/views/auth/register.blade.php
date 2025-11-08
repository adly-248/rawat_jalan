<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .register-container {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            max-width: 900px;
            width: 100%;
            display: grid;
            grid-template-columns: 1fr 1fr;
            animation: slideUp 0.4s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .register-left {
            background: #2c3e50;
            padding: 60px 40px;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .register-left h1 {
            font-size: 32px;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .register-left p {
            font-size: 15px;
            line-height: 1.6;
            opacity: 0.9;
        }

        .illustration {
            margin-top: 40px;
            text-align: center;
            font-size: 100px;
            opacity: 0.15;
        }

        .register-right {
            padding: 60px 40px;
        }

        .register-header {
            margin-bottom: 35px;
        }

        .register-header h2 {
            font-size: 26px;
            color: #2c3e50;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .register-header p {
            color: #7f8c8d;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            color: #2c3e50;
            font-weight: 500;
            font-size: 14px;
        }

        .form-input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.2s ease;
            outline: none;
        }

        .form-input:focus {
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }

        .error-message {
            color: #e74c3c;
            font-size: 12px;
            margin-top: 6px;
        }

        .register-button {
            width: 100%;
            padding: 13px;
            background: #2c3e50;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-top: 10px;
        }

        .register-button:hover {
            background: #34495e;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(44, 62, 80, 0.2);
        }

        .register-button:active {
            transform: translateY(0);
        }

        .login-link {
            margin-top: 20px;
            text-align: center;
            font-size: 14px;
            color: #7f8c8d;
        }

        .login-link a {
            color: #3498db;
            text-decoration: none;
            font-weight: 600;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .register-container {
                grid-template-columns: 1fr;
            }

            .register-left {
                padding: 40px 30px;
                text-align: center;
            }

            .register-left h1 {
                font-size: 24px;
            }

            .illustration {
                display: none;
            }

            .register-right {
                padding: 40px 30px;
            }

            .register-header h2 {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>
    <div class="register-container">
        <!-- Left Side -->
        <div class="register-left">
            <div>
                <h1>Bergabung Bersama Kami!</h1>
                <p>Daftarkan akun Anda untuk mendapatkan akses ke sistem manajemen klinik dan mulai mengelola data
                    dengan lebih efisien.</p>
            </div>
            <div class="illustration">🏥</div>
        </div>

        <!-- Right Side -->
        <div class="register-right">
            <div class="register-header">
                <h2>Daftar Akun</h2>
                <p>Isi formulir di bawah untuk membuat akun baru</p>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Name -->
                <div class="form-group">
                    <label for="name" class="form-label">Nama Lengkap</label>
                    <input id="name" class="form-input" type="text" name="name" value="{{ old('name') }}" required
                        autofocus autocomplete="name" placeholder="Masukkan nama lengkap" />
                    @if ($errors->get('name'))
                        <div class="error-message">{{ $errors->first('name') }}</div>
                    @endif
                </div>

                <!-- Email -->
                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input id="email" class="form-input" type="email" name="email" value="{{ old('email') }}"
                        required autocomplete="username" placeholder="nama@email.com" />
                    @if ($errors->get('email'))
                        <div class="error-message">{{ $errors->first('email') }}</div>
                    @endif
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input id="password" class="form-input" type="password" name="password" required
                        autocomplete="new-password" placeholder="Minimal 8 karakter" />
                    @if ($errors->get('password'))
                        <div class="error-message">{{ $errors->first('password') }}</div>
                    @endif
                </div>

                <!-- Confirm Password -->
                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                    <input id="password_confirmation" class="form-input" type="password" name="password_confirmation"
                        required autocomplete="new-password" placeholder="Ulangi password" />
                    @if ($errors->get('password_confirmation'))
                        <div class="error-message">{{ $errors->first('password_confirmation') }}</div>
                    @endif
                </div>

                <!-- Submit Button -->
                <button type="submit" class="register-button">
                    Daftar
                </button>

                <!-- Login Link -->
                <div class="login-link">
                    Sudah punya akun?
                    <a href="{{ route('login') }}">Login di sini</a>
                </div>
            </form>
        </div>
    </div>
</body>

</html>
