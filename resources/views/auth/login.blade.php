<!DOCTYPE html>
<html>
<head>
    <title>Login - Barber Booking</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #0f172a;
            color: white;
        }

        .container {
            max-width: 430px;
            margin: auto;
            min-height: 100vh;
            padding: 25px;
            box-sizing: border-box;
            display: flex;
            align-items: center;
        }

        .card {
            width: 100%;
            background: #1e293b;
            padding: 28px;
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.35);
        }

        .logo {
            width: 65px;
            height: 65px;
            border-radius: 20px;
            background: #06b6d4;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            margin-bottom: 20px;
        }

        h1 {
            margin: 0;
            font-size: 32px;
        }

        p {
            color: #cbd5e1;
            line-height: 1.5;
        }

        label {
            display: block;
            margin-top: 16px;
            margin-bottom: 7px;
            color: #e2e8f0;
            font-weight: bold;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 14px;
            border-radius: 14px;
            border: none;
            box-sizing: border-box;
            background: #f8fafc;
        }

        .remember {
            margin-top: 15px;
            color: #cbd5e1;
            font-size: 14px;
        }

        .btn {
            width: 100%;
            padding: 15px;
            border-radius: 14px;
            border: none;
            margin-top: 18px;
            font-weight: bold;
            cursor: pointer;
            font-size: 15px;
        }

        .btn-primary {
            background: #06b6d4;
            color: white;
        }

        .link {
            display: block;
            margin-top: 16px;
            text-align: center;
            color: #06b6d4;
            text-decoration: none;
            font-weight: bold;
        }

        .error {
            color: #fecaca;
            font-size: 13px;
            margin-top: 6px;
        }

        .status {
            background: #064e3b;
            padding: 12px;
            border-radius: 12px;
            margin-bottom: 15px;
            color: #d1fae5;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="card">

        <div class="logo">
            ✂️
        </div>

        <h1>Welcome Back</h1>

        <p>
            Login untuk masuk ke sistem booking barbershop.
        </p>

        @if (session('status'))
            <div class="status">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <label>Email</label>
            <input type="email"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   autofocus>

            @error('email')
                <div class="error">
                    {{ $message }}
                </div>
            @enderror

            <label>Password</label>
            <input type="password"
                   name="password"
                   required>

            @error('password')
                <div class="error">
                    {{ $message }}
                </div>
            @enderror

            <div class="remember">
                <label style="font-weight: normal;">
                    <input type="checkbox" name="remember">
                    Remember me
                </label>
            </div>

            <button type="submit" class="btn btn-primary">
                Login
            </button>

            <a href="{{ route('register') }}" class="link">
                Belum punya akun? Register
            </a>

            <a href="{{ url('/') }}" class="link">
                Kembali ke Home
            </a>

        </form>

    </div>

</div>

</body>
</html>