<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Service;
use Illuminate\Http\Request;

class ApiBookingController extends Controller
{
    public function index(Request $request)
    {
        if ($request->user()->role === 'admin') {
            $bookings = Booking::with(['customer', 'service'])
                ->latest()
                ->get();
        } else {
            $bookings = Booking::with('service')
                ->where('customer_id', $request->user()->id)
                ->latest()
                ->get();
        }

        return response()->json([
            'success' => true,
            'message' => 'Data booking berhasil diambil',
            'data' => $bookings,
        ]);
    }

    public function store(Request $request)
    {
        if ($request->user()->role !== 'customer') {
            return response()->json([
                'success' => false,
                'message' => 'Hanya customer yang dapat membuat booking',
                'data' => null,
            ], 403);
        }

        $request->validate([
            'service_id' => 'required|exists:services,id',
            'booking_date' => 'required|date',
            'booking_time' => 'required',
        ]);

        $exists = Booking::where('booking_date', $request->booking_date)
            ->where('booking_time', $request->booking_time)
            ->whereIn('status', ['pending', 'confirmed'])
            ->exists();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'Jam booking sudah dipilih customer lain',
                'data' => null,
            ], 422);
        }

        $service = Service::findOrFail($request->service_id);

        $booking = Booking::create([
            'customer_id' => $request->user()->id,
            'service_id' => $service->id,
            'booking_date' => $request->booking_date,
            'booking_time' => $request->booking_time,
            'status' => 'pending',
            'total_price' => $service->price,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Booking berhasil dibuat',
            'data' => $booking->load('service'),
        ], 201);
    }

    public function confirm(Request $request, Booking $booking)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak',
                'data' => null,
            ], 403);
        }

        $booking->update([
            'status' => 'confirmed',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Booking berhasil dikonfirmasi',
            'data' => $booking,
        ]);
    }

    public function reject(Request $request, Booking $booking)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak',
                'data' => null,
            ], 403);
        }

        $booking->update([
            'status' => 'rejected',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Booking berhasil ditolak',
            'data' => $booking,
        ]);
    }
}