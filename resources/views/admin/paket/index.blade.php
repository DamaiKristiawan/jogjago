@extends('admin.layouts.app')

@section('title', 'Kelola Paket')
@section('page-title', 'Kelola Paket Wisata')
@section('page-subtitle', 'Tambah, edit, atau hapus paket wisata')

@section('content')

{{-- Header + Tombol Tambah --}}
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div>
        <p class="text-sm text-slate-500">Total <strong class="text-slate-700">{{ $pakets->count() }}</strong> paket wisata</p>
    </div>
    <a href="{{ route('admin.paket.create') }}"
       class="flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-white transition hover:-translate-y-0.5"
       style="background:#0284C7;box-shadow:0 4px 12px rgba(2,132,199,0.3)">
        <i class="fas fa-plus"></i> Tambah Paket
    </a>
</div>

{{-- Tabel --}}
<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm table-fixed">
            <thead>
                <tr style="background:#F8FAFC;border-bottom:1px solid #E2E8F0">
                    <th class="w-12 px-4 py-4 text-center font-semibold text-slate-500 text-xs tracking-wider uppercase">No</th>
                    <th class="w-[34%] px-4 py-4 text-center font-semibold text-slate-500 text-xs tracking-wider uppercase">Paket</th>
                    <th class="w-[14%] px-4 py-4 text-center font-semibold text-slate-500 text-xs tracking-wider uppercase hidden md:table-cell">Durasi</th>
                    <th class="w-[28%] px-4 py-4 text-center font-semibold text-slate-500 text-xs tracking-wider uppercase hidden lg:table-cell">Destinasi</th>
                    <th class="w-[12%] px-4 py-4 text-center font-semibold text-slate-500 text-xs tracking-wider uppercase">Status</th>
                    <th class="w-[12%] px-4 py-4 text-center font-semibold text-slate-500 text-xs tracking-wider uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($pakets as $i => $paket)
                <tr class="hover:bg-slate-50 transition-colors">

                    {{-- No --}}
                    <td class="px-4 py-4 text-center text-slate-400 text-xs">{{ $i + 1 }}</td>

                    {{-- Nama & Deskripsi --}}
                    <td class="px-4 py-4">
                        <div class="flex items-center gap-3 min-w-0">
                            @if($paket->foto)
                            <img src="{{ asset('storage/' . $paket->foto) }}"
                                 alt="{{ $paket->nama }}"
                                 class="w-12 h-12 rounded-lg object-cover flex-shrink-0"
                                 onerror="this.style.display='none'">
                            @else
                            <div class="w-12 h-12 rounded-lg flex items-center justify-center flex-shrink-0"
                                 style="background:#EFF6FF">
                                <i class="fas fa-mountain text-blue-300"></i>
                            </div>
                            @endif
                            <div class="min-w-0">
                                <p class="font-semibold text-slate-800 truncate">{{ $paket->nama }}</p>
                                <p class="text-xs text-slate-400 mt-0.5 line-clamp-1">{{ $paket->deskripsi }}</p>
                            </div>
                        </div>
                    </td>

                    {{-- Durasi --}}
                    <td class="px-4 py-4 hidden md:table-cell text-center">
                        <span class="badge badge-blue">{{ $paket->durasi }}</span>
                    </td>

                    {{-- Destinasi --}}
                    <td class="px-4 py-4 hidden lg:table-cell">
                        <div class="flex flex-wrap gap-1">
                            @foreach(array_slice($paket->destinasi, 0, 2) as $dest)
                            <span class="text-xs px-2 py-0.5 rounded-full"
                                  style="background:#F1F5F9;color:#64748B">
                                {{ $dest }}
                            </span>
                            @endforeach
                            @if(count($paket->destinasi) > 2)
                            <span class="text-xs px-2 py-0.5 rounded-full"
                                  style="background:#F1F5F9;color:#94A3B8">
                                +{{ count($paket->destinasi) - 2 }}
                            </span>
                            @endif
                        </div>
                    </td>

                    {{-- Status --}}
                    <td class="px-4 py-4 text-center">
                        @if($paket->is_active)
                        <span class="badge badge-green">Aktif</span>
                        @else
                        <span class="badge badge-red">Nonaktif</span>
                        @endif
                    </td>

                    {{-- Aksi --}}
                    <td class="px-4 py-4">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('admin.paket.edit', $paket->id) }}"
                               class="w-8 h-8 flex items-center justify-center rounded-lg text-blue-500 hover:bg-blue-50 transition"
                               title="Edit">
                                <i class="fas fa-pen text-xs"></i>
                            </a>
                            <form action="{{ route('admin.paket.destroy', $paket->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Hapus paket {{ addslashes($paket->nama) }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="w-8 h-8 flex items-center justify-center rounded-lg text-red-400 hover:bg-red-50 transition"
                                        title="Hapus">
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
                        <p class="text-slate-400 font-medium">Belum ada paket wisata</p>
                        <a href="{{ route('admin.paket.create') }}"
                           class="inline-block mt-3 text-sm text-blue-500 hover:underline">
                            Tambah paket pertama →
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection