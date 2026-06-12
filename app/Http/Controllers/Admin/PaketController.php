<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaketWisata;
use App\Models\HargaPaket;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PaketController extends Controller
{
    public function index()
    {
        $pakets = PaketWisata::with('hargaPaket')
                    ->latest()
                    ->get();
        return view('admin.paket.index', compact('pakets'));
    }

    public function create()
    {
        return view('admin.paket.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'          => 'required|string|max:255',
            'deskripsi'     => 'required|string',
            'durasi'        => 'required|string|max:100',
            'foto'          => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'destinasi'     => 'required|array|min:1',
            'destinasi.*'   => 'required|string',
            'termasuk'      => 'required|array|min:1',
            'termasuk.*'    => 'required|string',
            'jumlah_orang'  => 'required|array|min:1',
            'jumlah_orang.*'=> 'required|integer|min:1',
            'harga'         => 'required|array|min:1',
            'harga.*'       => 'required|integer|min:0',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('paket-foto', 'public');
        }

        $paket = PaketWisata::create([
            'nama'      => $request->nama,
            'slug'      => Str::slug($request->nama) . '-' . time(),
            'deskripsi' => $request->deskripsi,
            'durasi'    => $request->durasi,
            'foto'      => $fotoPath,
            'destinasi' => array_filter($request->destinasi),
            'termasuk'  => array_filter($request->termasuk),
            'is_active' => $request->boolean('is_active', true),
        ]);

        foreach ($request->jumlah_orang as $i => $jumlah) {
            if ($jumlah && isset($request->harga[$i])) {
                HargaPaket::create([
                    'paket_wisata_id' => $paket->id,
                    'jumlah_orang'    => $jumlah,
                    'harga_per_orang' => $request->harga[$i],
                ]);
            }
        }

        return redirect()->route('admin.paket.index')
            ->with('success', 'Paket berhasil ditambahkan!');
    }

    public function show(PaketWisata $paket)
    {
        $paket->load('hargaPaket', 'bookings');
        return view('admin.paket.show', compact('paket'));
    }

    public function edit(PaketWisata $paket)
    {
        $paket->load('hargaPaket');
        return view('admin.paket.edit', compact('paket'));
    }

    public function update(Request $request, PaketWisata $paket)
    {
        $request->validate([
            'nama'      => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'durasi'    => 'required|string|max:100',
            'foto'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $fotoPath = $paket->foto;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('paket-foto', 'public');
        }

        $paket->update([
            'nama'      => $request->nama,
            'deskripsi' => $request->deskripsi,
            'durasi'    => $request->durasi,
            'foto'      => $fotoPath,
            'destinasi' => $request->destinasi ? array_filter($request->destinasi) : $paket->destinasi,
            'termasuk'  => $request->termasuk  ? array_filter($request->termasuk)  : $paket->termasuk,
            'is_active' => $request->boolean('is_active', true),
        ]);

        if ($request->jumlah_orang) {
            $paket->hargaPaket()->delete();
            foreach ($request->jumlah_orang as $i => $jumlah) {
                if ($jumlah && isset($request->harga[$i])) {
                    HargaPaket::create([
                        'paket_wisata_id' => $paket->id,
                        'jumlah_orang'    => $jumlah,
                        'harga_per_orang' => $request->harga[$i],
                    ]);
                }
            }
        }

        return redirect()->route('admin.paket.index')
            ->with('success', 'Paket berhasil diperbarui!');
    }

    public function destroy(PaketWisata $paket)
    {
        $paket->delete();
        return redirect()->route('admin.paket.index')
            ->with('success', 'Paket berhasil dihapus!');
    }
}