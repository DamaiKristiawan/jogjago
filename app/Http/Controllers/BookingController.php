<?php
// app/Http/Controllers/BookingController.php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\PaketWisata;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    // Tampilkan form booking
    public function create(PaketWisata $paket)
    {
        $paket->load('hargaPaket');
        return view('booking.create', compact('paket'));
    }

    // Simpan data booking (step 1 — data diri)
    public function store(Request $request, PaketWisata $paket)
    {
        $request->validate([
            'nama'          => 'required|string|max:255',
            'no_hp'         => 'required|string|max:20',
            'email'         => 'required|email',
            'tanggal_wisata'=> 'required|date|after:today',
            'jumlah_orang'  => 'required|integer|min:1',
            'catatan'       => 'nullable|string',
        ]);

        $harga = $paket->hargaPaket
            ->where('jumlah_orang', '<=', $request->jumlah_orang)
            ->sortByDesc('jumlah_orang')
            ->first();

        if (!$harga) {
            $harga = $paket->hargaPaket->sortBy('jumlah_orang')->first();
        }

        $totalHarga = $harga->harga_per_orang * $request->jumlah_orang;

        $booking = Booking::create([
            'kode_booking'   => Booking::generateKode(),
            'paket_wisata_id'=> $paket->id,
            'nama'           => $request->nama,
            'no_hp'          => $request->no_hp,
            'email'          => $request->email,
            'tanggal_wisata' => $request->tanggal_wisata,
            'jumlah_orang'   => $request->jumlah_orang,
            'total_harga'    => $totalHarga,
            'catatan'        => $request->catatan,
            'status'         => 'pending',
        ]);

        return redirect()->route('booking.confirm', $booking);
    }

    // Halaman konfirmasi + upload bukti
    public function confirm(Booking $booking)
    {
        $booking->load('paketWisata');
        return view('booking.confirm', compact('booking'));
    }

    // Upload bukti pembayaran
    public function uploadBukti(Request $request, Booking $booking)
    {
        $request->validate([
            'bukti_pembayaran' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $path = $request->file('bukti_pembayaran')
            ->store('bukti-pembayaran', 'public');

        $booking->update([
            'bukti_pembayaran' => $path,
            'status'           => 'verifikasi',
        ]);

        return redirect()->route('booking.success', $booking->kode_booking);
    }

    // Halaman sukses
    public function success($kode)
    {
        $booking = Booking::where('kode_booking', $kode)
            ->with('paketWisata')
            ->firstOrFail();

        return view('booking.success', compact('booking'));
    }

    // Form cek status
    public function cek()
    {
        return view('booking.cek');
    }

    // Proses cek status
    public function cekStatus(Request $request)
    {
        $request->validate([
            'kode_booking' => 'required|string',
        ]);

        $booking = Booking::where('kode_booking', $request->kode_booking)
            ->with('paketWisata')
            ->first();

        return view('booking.cek', compact('booking'));
    }

    // Booking via modal (dari halaman utama)
    public function storeModal(Request $request, PaketWisata $paket)
    {
        $request->validate([
            'nama'             => 'required|string|max:255',
            'no_hp'            => 'required|string|max:20',
            'email'            => 'required|email',
            'tanggal_wisata'   => 'required|date|after:today',
            'jumlah_orang'     => 'required|integer|min:2',
            'bukti_pembayaran' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $harga = $paket->hargaPaket
            ->where('jumlah_orang', '<=', $request->jumlah_orang)
            ->sortByDesc('jumlah_orang')
            ->first();

        if (!$harga) {
            $harga = $paket->hargaPaket->sortBy('jumlah_orang')->first();
        }

        $biayaTambahan = (int) ($request->biaya_tambahan ?? 0);
        $totalHarga    = ($harga->harga_per_orang * $request->jumlah_orang) + $biayaTambahan;

        $path = $request->file('bukti_pembayaran')
                    ->store('bukti-pembayaran', 'public');

        $booking = Booking::create([
            'kode_booking'       => Booking::generateKode(),
            'paket_wisata_id'    => $paket->id,
            'nama'               => $request->nama,
            'no_hp'              => $request->no_hp,
            'email'              => $request->email,
            'tanggal_wisata'     => $request->tanggal_wisata,
            'jumlah_orang'       => $request->jumlah_orang,
            'total_harga'        => $totalHarga,
            'catatan'            => $request->catatan,
            'bukti_pembayaran'   => $path,
            'status'             => 'verifikasi',
            'lokasi_penjemputan' => $request->lokasi_penjemputan,
            'biaya_tambahan'     => $biayaTambahan,
        ]);

        return response()->json([
            'success'        => true,
            'kode_booking'   => $booking->kode_booking,
            'nama'           => $booking->nama,
            'no_hp'          => $booking->no_hp,
            'paket_nama'     => $paket->nama,
            'tanggal_wisata' => $booking->tanggal_wisata,
            'jumlah_orang'   => $booking->jumlah_orang,
            'total_harga'    => $booking->total_harga,
        ]);
    }

    public function cekApi(Request $request)
    {
        $kode = strtoupper(trim($request->kode));

        if (!$kode) {
            return response()->json(['found' => false]);
        }

        $booking = Booking::where('kode_booking', $kode)
            ->with('paketWisata')
            ->first();

        if (!$booking) {
            return response()->json(['found' => false]);
        }

        return response()->json([
            'found'        => true,
            'kode_booking' => $booking->kode_booking,
            'nama'         => $booking->nama,
            'paket'        => $booking->paketWisata->nama,
            'tanggal'      => \Carbon\Carbon::parse($booking->tanggal_wisata)->format('d M Y'),
            'jumlah_orang' => $booking->jumlah_orang,
            'total_harga'  => $booking->total_harga,
            'status'       => $booking->status,
            'no_hp'        => $booking->no_hp,
        ]);
    }
}