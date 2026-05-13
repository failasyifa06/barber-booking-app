<!DOCTYPE html>
<html>
<head>
    <title>Booking Barbershop</title>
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
            padding: 20px;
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

        .service-card {
    background: #1e293b;
    border-radius: 20px;
    overflow: hidden;
    margin-bottom: 20px;
}

        .service-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .service-content {
            padding: 18px;
        }

        .service-content h2 {
            margin-top: 0;
            color: #06b6d4;
        }

        .form-card {
            background: #1e293b;
            padding: 22px;
            border-radius: 20px;
        }

        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 7px;
            font-weight: bold;
        }

        select,
        input {
            width: 100%;
            padding: 14px;
            border-radius: 14px;
            border: none;
            box-sizing: border-box;
            margin-bottom: 15px;
        }

        .btn {
            width: 100%;
            background: #06b6d4;
            color: white;
            padding: 15px;
            border-radius: 14px;
            border: none;
            font-weight: bold;
            cursor: pointer;
            font-size: 15px;
        }

        .alert {
            background: #ef4444;
            padding: 12px;
            border-radius: 12px;
            margin-bottom: 15px;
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

        <h1>Booking Barber</h1>

        <p>
            Pilih layanan favorit dan tentukan jadwal booking kamu.
        </p>

    </div>

    @if (session('error'))
        <div class="alert">
            {{ session('error') }}
        </div>
    @endif

    @foreach ($services as $service)

        <div class="service-card">

           @if ($service->image && file_exists(public_path('uploads/services/'.$service->image)))
    <img src="{{ asset('uploads/services/'.$service->image) }}">
@else
    <img src="https://images.unsplash.com/photo-1621605815971-fbc98d665033?q=80&w=1200">
@endif

            <div class="service-content">

                <h2>{{ $service->name }}</h2>

                <p>{{ $service->description }}</p>

                <p>
                    Rp{{ number_format($service->price) }}
                    •
                    {{ $service->duration }} menit
                </p>

            </div>

        </div>

    @endforeach

    <div class="form-card">

        <form method="POST" action="{{ route('booking.store') }}">
            @csrf

            <label>Pilih Layanan</label>

            <select name="service_id" required>

                <option value="">-- Pilih Layanan --</option>

                @foreach ($services as $service)

                    <option value="{{ $service->id }}">
                        {{ $service->name }}
                    </option>

                @endforeach

            </select>

            <label>Tanggal Booking</label>

            <input type="date"
                   name="booking_date"
                   required>

            <label>Jam Booking</label>

            <input type="time"
                   name="booking_time"
                   required>

            <button type="submit"
                    class="btn">

                Confirm Booking

            </button>

        </form>

    </div>

</div>

<div class="bottom-nav">

    <a href="{{ route('customer.dashboard') }}">

        🏠
        <br>
        Home

    </a>

    <a href="{{ route('booking.create') }}"
       class="nav-active">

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