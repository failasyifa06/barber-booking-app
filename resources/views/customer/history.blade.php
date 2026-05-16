<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Booking</title>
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

        .header {
            background: linear-gradient(135deg, #1e293b, #0f172a);
            padding: 24px;
            border-radius: 24px;
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0;
            font-size: 30px;
        }

        .header p {
            color: #cbd5e1;
        }

        .card {
            background: #1e293b;
            padding: 20px;
            border-radius: 20px;
            margin-bottom: 15px;
        }

        .card h3 {
            margin-top: 0;
            color: #06b6d4;
        }

        .badge {
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .pending {
            background: #f59e0b;
            color: black;
        }

        .confirmed {
            background: #22c55e;
            color: white;
        }

        .rejected {
            background: #ef4444;
            color: white;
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

    <div class="header">
        <h1>Riwayat Booking</h1>
        <p>Lihat status booking layanan barbershop kamu.</p>
    </div>

    @if (session('success'))
        <div style="background: #22c55e; color: white; padding: 12px; border-radius: 12px; margin-bottom: 20px; font-weight: bold;">
            {{ session('success') }}
        </div>
    @endif

    @forelse ($bookings as $booking)

        <div class="card">
            <h3>{{ $booking->service->name }}</h3>

            <p>
                <strong>Tanggal:</strong>
                {{ $booking->booking_date }}
            </p>

            <p>
                <strong>Jam:</strong>
                {{ $booking->booking_time }}
            </p>

            <p>
                <strong>Total:</strong>
                Rp{{ number_format($booking->total_price) }}
            </p>

            <p>
                <strong>Status:</strong>

                @if ($booking->status == 'pending')
                    <span class="badge pending">Pending</span>
                @elseif ($booking->status == 'confirmed')
                    <span class="badge confirmed">Confirmed</span>
                @else
                    <span class="badge rejected">Rejected</span>
                @endif
            </p>
        </div>

    @empty

        <div class="card">
            Belum ada booking.
        </div>

    @endforelse

</div>

<div class="bottom-nav">

    <a href="{{ route('customer.dashboard') }}">
        🏠
        <br>
        Home
    </a>

    <a href="{{ route('booking.create') }}">
        ✂️
        <br>
        Booking
    </a>

    <a href="{{ route('booking.history') }}" class="nav-active">
        📋
        <br>
        History
    </a>

</div>

</body>
</html>