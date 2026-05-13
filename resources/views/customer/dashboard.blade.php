<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Customer</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #0f172a;
            color: white;
            padding-bottom: 90px;
        }

        .container {
            max-width: 450px;
            margin: auto;
            padding: 22px;
        }

        .hero {
            background: linear-gradient(135deg, #1e293b, #0f172a);
            padding: 25px;
            border-radius: 24px;
            margin-bottom: 22px;
        }

        .hero h1 {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .accent {
            color: #06b6d4;
        }

        .card {
            background: #1e293b;
            padding: 20px;
            border-radius: 20px;
            margin-bottom: 15px;
        }

        .btn {
            display: block;
            text-align: center;
            padding: 15px;
            border-radius: 14px;
            margin-top: 12px;
            text-decoration: none;
            font-weight: bold;
        }

        .btn-primary {
            background: #06b6d4;
            color: white;
        }

        .btn-secondary {
            background: #334155;
            color: white;
        }

        .btn-danger {
            background: #ef4444;
            color: white;
            border: none;
            width: 100%;
            cursor: pointer;
        }

        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            max-width: 450px;
            margin: auto;
            background: #111827;
            display: flex;
            justify-content: space-around;
            padding: 14px 10px;
            border-top-left-radius: 24px;
            border-top-right-radius: 24px;
            box-shadow: 0 -10px 30px rgba(0,0,0,0.35);
        }

        .bottom-nav a {
            color: #cbd5e1;
            text-decoration: none;
            font-size: 13px;
            text-align: center;
        }

        .nav-active {
            color: #06b6d4 !important;
            font-weight: bold;
        }

    </style>
</head>
<body>

<div class="container">

    <div class="hero">

        <p>Halo 👋</p>

        <h1>
            Welcome <span class="accent">{{ auth()->user()->name }}</span>
        </h1>

        <p>
            Booking layanan barbershop modern tanpa antre panjang.
        </p>

    </div>

    <div class="card">

        <h2>Quick Menu</h2>

        <a href="{{ route('booking.create') }}"
           class="btn btn-primary">

            Booking Sekarang

        </a>

        <a href="{{ route('booking.history') }}"
           class="btn btn-secondary">

            Riwayat Booking

        </a>

    </div>

    <div class="card">

        <h2>Account</h2>

        <form method="POST"
              action="{{ route('logout') }}">

            @csrf

            <button type="submit"
                    class="btn btn-danger">

                Logout

            </button>

        </form>

    </div>

</div>

<div class="bottom-nav">

    <a href="{{ route('customer.dashboard') }}"
       class="nav-active">

        🏠
        <br>
        Home

    </a>

    <a href="{{ route('booking.create') }}">

        ✂️
        <br>
        Booking

    </a>

    <a href="{{ route('booking.history') }}">

        📋
        <br>
        History

    </a>

</div>

</body>
</html>