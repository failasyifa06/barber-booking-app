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

    @if (session('success'))
        <div style="background: #22c55e; color: white; padding: 12px; border-radius: 12px; margin-bottom: 20px; font-weight: bold;">
            {{ session('success') }}
        </div>
    @endif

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

            <p>
                <strong>Status Bayar:</strong>
                @if ($booking->payment_status == 'unpaid')
                    <span class="badge rejected" style="background: #ef4444;">Belum Bayar</span>
                @elseif ($booking->payment_status == 'pending')
                    <span class="badge pending" style="background: #f59e0b; color: black;">Menunggu Verifikasi</span>
                @elseif ($booking->payment_status == 'paid')
                    <span class="badge confirmed" style="background: #22c55e;">Lunas</span>
                @else
                    <span class="badge rejected" style="background: #ef4444;">Ditolak</span>
                @endif
            </p>

            @if ($booking->payment_receipt)
                <div style="margin: 12px 0;">
                    <button type="button" class="btn btn-view-receipt" data-url="{{ asset('uploads/receipts/' . $booking->payment_receipt) }}" style="background: #0284c7; color: white; border: none; padding: 8px 12px; border-radius: 8px; font-size: 12px; cursor: pointer; font-weight: bold; width: 100%; box-sizing: border-box;">
                        🔎 Lihat Bukti Transfer Customer
                    </button>
                </div>
            @else
                <div style="margin: 12px 0; font-size: 12px; color: #94a3b8; font-style: italic;">
                    Belum mengunggah bukti transfer
                </div>
            @endif

            @if ($booking->status == 'pending')

                <button type="button" class="btn btn-confirm" data-id="{{ $booking->id }}">
                    Confirm
                </button>

                <button type="button" class="btn btn-reject" data-id="{{ $booking->id }}">
                    Reject
                </button>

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

    <a href="{{ route('admin.bookings.index') }}" class="nav-active">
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

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        xhrFields: {
            withCredentials: true
        }
    });

    $(document).ready(function() {
        $('.btn-confirm').on('click', function() {
            const id = $(this).data('id');

            Swal.fire({
                title: 'Konfirmasi Booking?',
                text: "Pelanggan akan menerima konfirmasi ini.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#22c55e',
                cancelButtonColor: '#334155',
                confirmButtonText: 'Ya, Konfirmasi!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `/api/bookings/${id}/confirm`,
                        type: 'POST',
                        success: function(response) {
                            if (response.success) {
                                Swal.fire('Berhasil!', response.message, 'success').then(() => {
                                    location.reload();
                                });
                            }
                        }
                    });
                }
            });
        });

        $('.btn-reject').on('click', function() {
            const id = $(this).data('id');

            Swal.fire({
                title: 'Tolak Booking?',
                text: "Tindakan ini tidak dapat dibatalkan.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#334155',
                confirmButtonText: 'Ya, Tolak!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `/api/bookings/${id}/reject`,
                        type: 'POST',
                        success: function(response) {
                            if (response.success) {
                                Swal.fire('Ditolak!', response.message, 'info').then(() => {
                                    location.reload();
                                });
                            }
                        }
                    });
                }
            });
        });

        $('.btn-view-receipt').on('click', function() {
            const imageUrl = $(this).data('url');
            Swal.fire({
                title: 'Bukti Transfer Customer',
                imageUrl: imageUrl,
                imageAlt: 'Bukti Transfer',
                confirmButtonColor: '#06b6d4',
                confirmButtonText: 'Tutup'
            });
        });
    });
</script>

</body>
</html>