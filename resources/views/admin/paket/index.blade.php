@extends('admin.layouts.app')

@section('title', 'Kelola Paket')
@section('page-title', 'Kelola Paket Wisata')
@section('page-subtitle', 'Tambah, edit, atau hapus paket wisata')

@section('content')

{{-- Header --}}
<div class="flex items-center justify-between gap-3 mb-5">
    <p class="text-sm text-slate-500">
        Total <strong class="text-slate-700">{{ $pakets->count() }}</strong> paket
    </p>
    <a href="{{ route('admin.paket.create') }}"
       class="flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold text-white transition hover:-translate-y-0.5 flex-shrink-0"
       style="background:#0284C7;box-shadow:0 4px 12px rgba(2,132,199,0.3)">
        <i class="fas fa-plus"></i>
        <span>Tambah Paket</span>
    </a>
</div>

{{-- ── DESKTOP: Tabel ── --}}
<div class="card overflow-hidden hidden md:block">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr style="background:#F8FAFC;border-bottom:1px solid #E2E8F0">
                    <th class="w-10 px-4 py-4 text-center text-xs text-slate-500 font-semibold uppercase tracking-wider">No</th>
                    <th class="px-4 py-4 text-left text-xs text-slate-500 font-semibold uppercase tracking-wider">Paket</th>
                    <th class="w-24 px-4 py-4 text-center text-xs text-slate-500 font-semibold uppercase tracking-wider hidden lg:table-cell">Durasi</th>
                    <th class="px-4 py-4 text-left text-xs text-slate-500 font-semibold uppercase tracking-wider hidden lg:table-cell">Destinasi</th>
                    <th class="w-20 px-4 py-4 text-center text-xs text-slate-500 font-semibold uppercase tracking-wider">Status</th>
                    <th class="w-20 px-4 py-4 text-center text-xs text-slate-500 font-semibold uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($pakets as $i => $paket)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-4 py-4 text-center text-slate-400 text-xs">{{ $i + 1 }}</td>
                    <td class="px-4 py-4">
                        <div class="flex items-center gap-3">
                            @if($paket->foto)
                            <img src="{{ asset('storage/'.$paket->foto) }}" alt=""
                                 class="w-11 h-11 rounded-lg object-cover flex-shrink-0"
                                 onerror="this.style.display='none'">
                            @else
                            <div class="w-11 h-11 rounded-lg flex items-center justify-center flex-shrink-0"
                                 style="background:#EFF6FF">
                                <i class="fas fa-mountain text-blue-300 text-sm"></i>
                            </div>
                            @endif
                            <div class="min-w-0">
                                <p class="font-semibold text-slate-800 text-sm truncate">{{ $paket->nama }}</p>
                                <p class="text-xs text-slate-400 mt-0.5 truncate max-w-xs">{{ $paket->deskripsi }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-4 text-center hidden lg:table-cell">
                        <span class="badge badge-blue">{{ $paket->durasi }}</span>
                    </td>
                    <td class="px-4 py-4 hidden lg:table-cell">
                        <div class="flex flex-wrap gap-1">
                            @foreach(array_slice($paket->destinasi, 0, 2) as $dest)
                            <span class="text-xs px-2 py-0.5 rounded-full" style="background:#F1F5F9;color:#64748B">{{ $dest }}</span>
                            @endforeach
                            @if(count($paket->destinasi) > 2)
                            <span class="text-xs px-2 py-0.5 rounded-full" style="background:#F1F5F9;color:#94A3B8">+{{ count($paket->destinasi) - 2 }}</span>
                            @endif
                        </div>
                    </td>
                    <td class="px-4 py-4 text-center">
                        <span class="badge {{ $paket->is_active ? 'badge-green' : 'badge-red' }}">
                            {{ $paket->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td class="px-4 py-4">
                        <div class="flex items-center justify-center gap-1">
                            <a href="{{ route('admin.paket.edit', $paket->id) }}"
                               class="w-8 h-8 flex items-center justify-center rounded-lg text-blue-500 hover:bg-blue-50 transition" title="Edit">
                                <i class="fas fa-pen text-xs"></i>
                            </a>
                            <form action="{{ route('admin.paket.destroy', $paket->id) }}" method="POST"
                                  onsubmit="return confirm('Hapus paket ini?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        class="w-8 h-8 flex items-center justify-center rounded-lg text-red-400 hover:bg-red-50 transition" title="Hapus">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-5 py-16 text-center">
                        <i class="fas fa-map text-4xl text-slate-200 mb-3 block"></i>
                        <p class="text-slate-400 font-medium text-sm">Belum ada paket wisata</p>
                        <a href="{{ route('admin.paket.create') }}" class="inline-block mt-2 text-xs text-blue-500 hover:underline">
                            Tambah paket pertama →
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ── MOBILE: Card list ── --}}
<div class="space-y-3 md:hidden">
    @forelse($pakets as $i => $paket)
    <div class="card p-4">
        <div class="flex items-start gap-3">
            {{-- Foto --}}
            @if($paket->foto)
            <img src="{{ asset('storage/'.$paket->foto) }}" alt=""
                 class="w-16 h-16 rounded-xl object-cover flex-shrink-0"
                 onerror="this.style.display='none'">
            @else
            <div class="w-16 h-16 rounded-xl flex items-center justify-center flex-shrink-0"
                 style="background:#EFF6FF">
                <i class="fas fa-mountain text-blue-300 text-xl"></i>
            </div>
            @endif

            {{-- Info --}}
            <div class="flex-1 min-w-0">
                <div class="flex items-start justify-between gap-2">
                    <p class="font-bold text-slate-800 text-sm leading-snug">{{ $paket->nama }}</p>
                    <span class="badge {{ $paket->is_active ? 'badge-green' : 'badge-red' }} flex-shrink-0">
                        {{ $paket->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>
                <p class="text-xs text-slate-400 mt-0.5 line-clamp-2">{{ $paket->deskripsi }}</p>

                <div class="flex items-center gap-2 mt-2">
                    <span class="badge badge-blue">{{ $paket->durasi }}</span>
                    @if(count($paket->destinasi) > 0)
                    <span class="text-xs text-slate-400">
                        <i class="fas fa-map-marker-alt text-xs mr-0.5"></i>
                        {{ count($paket->destinasi) }} destinasi
                    </span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Aksi --}}
        <div class="flex gap-2 mt-3 pt-3" style="border-top:1px solid #F1F5F9">
            <a href="{{ route('admin.paket.edit', $paket->id) }}"
               class="flex-1 flex items-center justify-center gap-1.5 py-2 rounded-xl text-xs font-semibold text-blue-600 transition"
               style="background:#EFF6FF">
                <i class="fas fa-pen"></i> Edit
            </a>
            <form action="{{ route('admin.paket.destroy', $paket->id) }}" method="POST"
                  class="flex-1" onsubmit="return confirm('Hapus paket ini?')">
                @csrf @method('DELETE')
                <button type="submit"
                        class="w-full flex items-center justify-center gap-1.5 py-2 rounded-xl text-xs font-semibold text-red-500 transition"
                        style="background:#FEF2F2">
                    <i class="fas fa-trash"></i> Hapus
                </button>
            </form>
        </div>
    </div>
    @empty
    <div class="card p-10 text-center">
        <i class="fas fa-map text-4xl text-slate-200 mb-3 block"></i>
        <p class="text-slate-400 font-medium text-sm">Belum ada paket wisata</p>
        <a href="{{ route('admin.paket.create') }}" class="inline-block mt-2 text-xs text-blue-500 hover:underline">
            Tambah paket pertama →
        </a>
    </div>
    @endforelse
</div>

@endsection