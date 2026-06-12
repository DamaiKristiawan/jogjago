<?php
// app/Http/Controllers/Admin/BookingController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with('paketWisata')->latest();

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $bookings = $query->paginate(15);
        return view('admin.booking.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        $booking->load('paketWisata');
        return view('admin.booking.show', compact('booking'));
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $request->validate([
            'status'            => 'required|in:pending,verifikasi,confirmed,cancelled,done',
            'alasan_penolakan'  => 'nullable|string',
        ]);

        $booking->update([
            'status'           => $request->status,
            'alasan_penolakan' => $request->alasan_penolakan,
        ]);

        return redirect()->back()->with('success', 'Status booking berhasil diperbarui!');
    }
}