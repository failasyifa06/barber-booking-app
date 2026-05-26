<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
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
            max-width: 500px;
            margin: auto;
            padding: 22px;
        }

        .hero {
            background: linear-gradient(135deg, #1e293b, #0f172a);
            padding: 25px;
            border-radius: 24px;
            margin-bottom: 20px;
        }

        .hero h1 {
            margin: 0;
            font-size: 32px;
        }

        .accent {
            color: #06b6d4;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: #1e293b;
            padding: 20px;
            border-radius: 20px;
        }

        .stat-number {
            font-size: 30px;
            font-weight: bold;
            color: #06b6d4;
            margin-top: 8px;
        }

        .menu-card {
            background: #1e293b;
            padding: 22px;
            border-radius: 20px;
            margin-bottom: 18px;
        }

        .btn {
            display: block;
            text-align: center;
            padding: 15px;
            border-radius: 14px;
            margin-top: 12px;
            text-decoration: none;
            font-weight: bold;
            border: none;
            cursor: pointer;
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
            width: 100%;
        }

        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            max-width: 500px;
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

        <p>Admin Panel 👋</p>

        <h1>
            Welcome <span class="accent">{{ auth()->user()->name }}</span>
        </h1>

        <p>
            Kelola booking customer dan layanan barbershop modern.
        </p>

    </div>

    <div class="stats-grid">

        <div class="stat-card">
            <div>Total Booking</div>

            <div class="stat-number">
                {{ $totalBookings }}
            </div>
        </div>

        <div class="stat-card">
            <div>Pending</div>

            <div class="stat-number">
                {{ $pendingBookings }}
            </div>
        </div>

        <div class="stat-card">
            <div>Total Layanan</div>

            <div class="stat-number">
                {{ $totalServices }}
            </div>
        </div>

        <div class="stat-card">
            <div>Status</div>

            <div class="stat-number">
                Active
            </div>
        </div>

    </div>

    <div class="menu-card">

        <h2>Quick Menu</h2>

        <a href="{{ route('admin.bookings.index') }}"
           class="btn btn-primary">

            Kelola Booking

        </a>

        <a href="{{ route('admin.services.index') }}"
   class="btn btn-secondary">

    Kelola Layanan

</a>

    </div>

    <div class="menu-card">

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

    <a href="{{ route('admin.dashboard') }}"
       class="nav-active">

        🏠
        <br>
        Dashboard

    </a>

    <a href="{{ route('admin.bookings.index') }}">

        📋
        <br>
        Booking

    </a>

    <a href="{{ route('admin.services.index') }}">

    ✂️
    <br>
    Services

</a>

</div>

</body>
</html>