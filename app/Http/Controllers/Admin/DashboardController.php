<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\PaketWisata;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'total_booking' => Booking::count(),
            'pending'       => Booking::where('status', 'pending')->count(),
            'verifikasi'    => Booking::where('status', 'verifikasi')->count(),
            'confirmed'     => Booking::where('status', 'confirmed')->count(),
            'total_revenue' => Booking::whereIn('status', ['confirmed', 'done'])->sum('total_harga'),
            'total_paket'   => PaketWisata::count(),
        ];

        $recentBookings = Booking::with('paketWisata')
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact('data', 'recentBookings'));
    }
}