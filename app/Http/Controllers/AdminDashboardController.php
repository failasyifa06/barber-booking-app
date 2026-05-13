<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;

class AdminDashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalBookings' => Booking::count(),
            'pendingBookings' => Booking::where('status', 'pending')->count(),
            'totalServices' => Service::count(),
        ]);
    }
}