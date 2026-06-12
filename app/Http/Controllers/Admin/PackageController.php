<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PackageController extends Controller
{
    // Halaman list paket di admin
    public function index()
    {
        $packages = Package::latest()->get();
        return view('admin.packages.index', compact('packages'));
    }

    // Halaman form tambah paket
    public function create()
    {
        return view('admin.packages.create');
    }

    // Proses menyimpan paket baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'includes' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048', // Maksimal 2MB
        ]);

        // Proses Upload Foto ke folder public/packages
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('packages', 'public');
        }

        // Simpan data ke database
        Package::create([
            'name' => $request->name,
            'capacity' => $request->capacity,
            'price' => $request->price,
            'includes' => $request->includes,
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.packages.index')->with('success', 'Paket wisata baru berhasil diterbitkan!');
    }
}