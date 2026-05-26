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
            'booking_date' => 'required|date|after_or_equal:today',
            'booking_time' => 'required',
        ], [
            'service_id.required' => 'Silakan pilih layanan.',
            'service_id.exists' => 'Layanan tidak valid.',
            'booking_date.required' => 'Tanggal booking wajib diisi.',
            'booking_date.date' => 'Format tanggal tidak valid.',
            'booking_date.after_or_equal' => 'Tanggal booking tidak boleh di masa lalu.',
            'booking_time.required' => 'Jam booking wajib diisi.',
        ]);

        $exists = Booking::where('booking_date', $request->booking_date)
            ->where('booking_time', $request->booking_time)
            ->whereIn('status', ['pending', 'confirmed'])
            ->exists();

        if ($exists) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Maaf, jam booking tersebut sudah terisi. Silakan pilih waktu lain.',
                ], 422);
            }
            return back()->withInput()->with('error', 'Maaf, jam booking tersebut sudah terisi. Silakan pilih waktu lain.');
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

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Booking berhasil dibuat! Menunggu konfirmasi admin.',
            ], 201);
        }

        return redirect()->route('booking.history')->with('success', 'Booking berhasil dibuat! Menunggu konfirmasi admin.');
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
            'payment_status' => 'paid',
        ]);

        return back()->with('success', 'Booking berhasil dikonfirmasi.');
    }

    public function reject(Booking $booking)
    {
        $booking->update([
            'status' => 'rejected',
            'payment_status' => 'rejected',
        ]);

        return back()->with('success', 'Booking telah ditolak.');
    }

    public function uploadReceipt(Request $request, Booking $booking)
    {
        if ($booking->customer_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk booking ini.',
            ], 403);
        }

        $request->validate([
            'receipt' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'receipt.required' => 'File bukti transfer wajib diunggah.',
            'receipt.image' => 'File bukti transfer harus berupa gambar.',
            'receipt.mimes' => 'Format gambar harus jpeg, png, atau jpg.',
            'receipt.max' => 'Ukuran gambar maksimal adalah 2MB.',
        ]);

        if ($request->hasFile('receipt')) {
            // Hapus gambar lama jika ada
            if ($booking->payment_receipt && file_exists(public_path('uploads/receipts/' . $booking->payment_receipt))) {
                @unlink(public_path('uploads/receipts/' . $booking->payment_receipt));
            }

            $file = $request->file('receipt');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            
            // Buat folder jika belum ada
            if (!file_exists(public_path('uploads/receipts'))) {
                mkdir(public_path('uploads/receipts'), 0755, true);
            }
            
            $file->move(public_path('uploads/receipts'), $filename);

            $booking->update([
                'payment_receipt' => $filename,
                'payment_status' => 'pending', // Set status pembayaran ke pending (menunggu verifikasi)
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Bukti transfer berhasil diunggah! Menunggu verifikasi admin.',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Gagal mengunggah file.',
        ], 400);
    }
}