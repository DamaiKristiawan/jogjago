@extends('admin.layouts.app')

@section('title', 'Detail Paket')
@section('page-title', 'Detail Paket Wisata')
@section('page-subtitle', $paket->nama)

@section('content')

<div class="max-w-4xl">
    <div class="flex gap-3 mb-6">
        <a href="{{ route('admin.paket.edit', $paket->id) }}"
           class="flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-white transition hover:-translate-y-0.5"
           style="background:#0284C7">
            <i class="fas fa-pen"></i> Edit Paket
        </a>
        <a href="{{ route('admin.paket.index') }}"
           class="flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 transition">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        {{-- Info utama --}}
        <div class="lg:col-span-2 space-y-5">

            <div class="card p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h2 class="text-xl font-bold text-slate-800">{{ $paket->nama }}</h2>
                        <p class="text-slate-500 text-sm mt-1">{{ $paket->deskripsi }}</p>
                    </div>
                    <div class="flex gap-2">
                        <span class="badge badge-blue">{{ $paket->durasi }}</span>
                        @if($paket->is_active)
                        <span class="badge badge-green">Aktif</span>
                        @else
                        <span class="badge badge-red">Nonaktif</span>
                        @endif
                    </div>
                </div>
                @if($paket->foto)
                <img src="{{ Str::startsWith($paket->foto, 'images/') ? asset($paket->foto) : asset('storage/'.$paket->foto) }}"
                     alt="{{ $paket->nama }}"
                     class="w-full max-h-52 object-cover rounded-xl">
                @endif
            </div>

            {{-- Destinasi --}}
            <div class="card p-6">
                <p class="font-semibold text-slate-700 mb-4 flex items-center gap-2">
                    <i class="fas fa-map-marker-alt text-blue-500"></i> Destinasi Wisata
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    @foreach($paket->destinasi as $i => $dest)
                    <div class="flex items-center gap-3 px-4 py-3 rounded-xl"
                         style="background:#F8FAFC">
                        <span class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold text-white flex-shrink-0"
                              style="background:#0284C7">{{ $i + 1 }}</span>
                        <span class="text-sm text-slate-700">{{ $dest }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Termasuk --}}
            <div class="card p-6">
                <p class="font-semibold text-slate-700 mb-4 flex items-center gap-2">
                    <i class="fas fa-check-circle text-blue-500"></i> Layanan Termasuk
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    @foreach($paket->termasuk as $item)
                    <div class="flex items-center gap-2 text-sm text-slate-600">
                        <i class="fas fa-check text-green-500 text-xs w-4"></i> {{ $item }}
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Harga --}}
        <div class="lg:col-span-1">
            <div class="card overflow-hidden sticky top-24">
                <div class="p-4" style="background:#0284C7">
                    <p class="text-white/70 text-xs font-semibold uppercase tracking-wider mb-1">Harga Mulai</p>
                    <p class="text-white font-bold text-2xl">
                        Rp {{ number_format($paket->harga_mulai, 0, ',', '.') }}
                    </p>
                    <p class="text-white/50 text-xs">/orang</p>
                </div>
                <div class="p-4">
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-3">Daftar Harga</p>
                    <div class="space-y-2">
                        @foreach($paket->hargaPaket as $harga)
                        <div class="flex justify-between items-center py-1.5 border-b border-slate-100 last:border-0 text-sm">
                            <span class="text-slate-600">{{ $harga->jumlah_orang }} Orang</span>
                            <span class="font-semibold text-slate-800">
                                Rp {{ number_format($harga->harga_per_orang, 0, ',', '.') }}
                            </span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection