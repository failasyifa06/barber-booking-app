<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function create()
    {
        $services = Service::all();

        return view('customer.booking', compact('services'));
    }

    public function store(Request $request)
    {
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
            return back()->with('error', 'Jam booking sudah dipilih customer lain.');
        }

        $service = Service::findOrFail($request->service_id);

        Booking::create([
            'customer_id' => auth()->id(),
            'service_id' => $service->id,
            'booking_date' => $request->booking_date,
            'booking_time' => $request->booking_time,
            'status' => 'pending',
            'total_price' => $service->price,
        ]);

        return redirect()->route('booking.history');
    }

    public function history()
    {
        $bookings = Booking::with('service')
            ->where('customer_id', auth()->id())
            ->latest()
            ->get();

        return view('customer.history', compact('bookings'));
    }

    public function adminIndex()
    {
        $bookings = Booking::with(['customer', 'service'])
            ->latest()
            ->get();

        return view('admin.bookings', compact('bookings'));
    }

    public function confirm(Booking $booking)
    {
        $booking->update([
            'status' => 'confirmed',
        ]);

        return back();
    }

    public function reject(Booking $booking)
    {
        $booking->update([
            'status' => 'rejected',
        ]);

        return back();
    }
}