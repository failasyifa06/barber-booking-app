<!DOCTYPE html>
<html>
<head>
    <title>Data Booking</title>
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

        .btn {
            padding: 11px 14px;
            border-radius: 12px;
            border: none;
            cursor: pointer;
            font-weight: bold;
            margin-top: 8px;
        }

        .btn-confirm {
            background: #22c55e;
            color: white;
        }

        .btn-reject {
            background: #ef4444;
            color: white;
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

    <div class="header">
        <h1>Data Booking</h1>
        <p>Konfirmasi atau tolak booking customer.</p>
    </div>

    @forelse ($bookings as $booking)

        <div class="card">
            <h3>{{ $booking->customer->name }}</h3>

            <p><strong>Layanan:</strong> {{ $booking->service->name }}</p>
            <p><strong>Tanggal:</strong> {{ $booking->booking_date }}</p>
            <p><strong>Jam:</strong> {{ $booking->booking_time }}</p>
            <p><strong>Total:</strong> Rp{{ number_format($booking->total_price) }}</p>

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

            @if ($booking->status == 'pending')

                <form method="POST"
                      action="{{ route('admin.bookings.confirm', $booking) }}"
                      style="display:inline;">
                    @csrf

                    <button type="submit" class="btn btn-confirm">
                        Confirm
                    </button>
                </form>

                <form method="POST"
                      action="{{ route('admin.bookings.reject', $booking) }}"
                      style="display:inline;">
                    @csrf

                    <button type="submit" class="btn btn-reject">
                        Reject
                    </button>
                </form>

            @endif
        </div>

    @empty

        <div class="card">
            Belum ada booking customer.
        </div>

    @endforelse

</div>

<div class="bottom-nav">

    <a href="{{ route('admin.dashboard') }}">
        🏠
        <br>
        Dashboard
    </a>

    <a href="{{ route('admin.bookings') }}" class="nav-active">
        📋
        <br>
        Booking
    </a>

    <a href="{{ route('services.index') }}">
        ✂️
        <br>
        Services
    </a>

</div>

</body>
</html>