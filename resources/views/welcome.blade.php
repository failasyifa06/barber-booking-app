<!DOCTYPE html>
<html>
<head>
    <title>Barber Booking</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #0f172a;
            color: white;
        }

        .container {
            max-width: 480px;
            margin: auto;
            padding: 28px;
            min-height: 100vh;
            box-sizing: border-box;
        }

        .hero {
            background: linear-gradient(135deg, #1e293b, #0f172a);
            border-radius: 28px;
            padding: 28px;
            margin-top: 30px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.35);
        }

        .logo {
            width: 70px;
            height: 70px;
            border-radius: 22px;
            background: #06b6d4;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 34px;
            margin-bottom: 25px;
        }

        h1 {
            font-size: 38px;
            line-height: 1.1;
            margin-bottom: 15px;
        }

        .accent {
            color: #06b6d4;
        }

        p {
            color: #cbd5e1;
            line-height: 1.6;
        }

        .btn {
            display: block;
            width: 100%;
            padding: 15px;
            border-radius: 16px;
            text-decoration: none;
            text-align: center;
            font-weight: bold;
            box-sizing: border-box;
            margin-top: 14px;
        }

        .btn-primary {
            background: #06b6d4;
            color: white;
        }

        .btn-secondary {
            background: #1e293b;
            color: white;
            border: 1px solid #334155;
        }

        .features {
            margin-top: 25px;
        }

        .feature-card {
            background: #1e293b;
            padding: 18px;
            border-radius: 18px;
            margin-bottom: 12px;
        }

        .feature-card strong {
            color: #06b6d4;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="hero">

        <div class="logo">
            ✂️
        </div>

        <h1>
            Premium Barber <span class="accent">Booking</span>
        </h1>

        <p>
            Booking layanan barbershop lebih mudah, cepat, dan modern.
            Pilih layanan, tentukan jadwal, lalu datang tanpa antre panjang.
        </p>

        @auth
            @if (auth()->user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">
                    Masuk Dashboard Admin
                </a>
            @else
                <a href="{{ route('customer.dashboard') }}" class="btn btn-primary">
                    Masuk Dashboard Customer
                </a>
            @endif
        @else
            <a href="{{ route('login') }}" class="btn btn-primary">
                Login
            </a>

            <a href="{{ route('register') }}" class="btn btn-secondary">
                Register Customer
            </a>
        @endauth

    </div>

    <div class="features">

        <div class="feature-card">
            <strong>Booking Cepat</strong>
            <p>Pilih layanan dan jadwal hanya dalam beberapa klik.</p>
        </div>

        <div class="feature-card">
            <strong>Admin Panel</strong>
            <p>Admin bisa mengelola layanan dan konfirmasi booking.</p>
        </div>

        <div class="feature-card">
            <strong>Mobile Friendly</strong>
            <p>Tampilan nyaman digunakan melalui HP.</p>
        </div>

    </div>

</div>

</body>
</html>