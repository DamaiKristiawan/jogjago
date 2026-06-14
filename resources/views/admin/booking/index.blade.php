@extends('admin.layouts.app')

@section('title', 'Kelola Booking')
@section('page-title', 'Kelola Booking')
@section('page-subtitle', 'Verifikasi dan kelola semua pesanan masuk')

@section('content')

@php
$filters = [
    ''           => ['label' => 'Semua',     'badge' => 'badge-gray'],
    'pending'    => ['label' => 'Pending',   'badge' => 'badge-yellow'],
    'verifikasi' => ['label' => 'Verifikasi','badge' => 'badge-blue'],
    'confirmed'  => ['label' => 'Confirmed', 'badge' => 'badge-green'],
    'cancelled'  => ['label' => 'Cancelled', 'badge' => 'badge-red'],
    'done'       => ['label' => 'Done',      'badge' => 'badge-gray'],
];
$currentStatus = request('status', '');
$badgeConfig = [
    'pending'    => ['label'=>'Pending',    'class'=>'badge-yellow'],
    'verifikasi' => ['label'=>'Verifikasi', 'class'=>'badge-blue'],
    'confirmed'  => ['label'=>'Confirmed',  'class'=>'badge-green'],
    'cancelled'  => ['label'=>'Cancelled',  'class'=>'badge-red'],
    'done'       => ['label'=>'Done',       'class'=>'badge-gray'],
];
@endphp

{{-- Filter chips --}}
<div class="flex gap-2 mb-5 overflow-x-auto pb-1 -mx-1 px-1">
    @foreach($filters as $value => $f)
    <a href="{{ route('admin.booking.index', $value ? ['status' => $value] : []) }}"
       class="px-3 py-1.5 rounded-full text-xs font-semibold transition border whitespace-nowrap flex-shrink-0
              {{ $currentStatus === $value
                  ? 'bg-slate-800 text-white border-slate-800'
                  : 'bg-white text-slate-600 border-slate-200 hover:border-slate-400' }}">
        {{ $f['label'] }}
    </a>
    @endforeach
</div>

{{-- ── DESKTOP: Tabel ── --}}
<div class="card overflow-hidden hidden md:block">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr style="background:#F8FAFC;border-bottom:1px solid #E2E8F0">
                    <th class="text-left px-5 py-4 text-xs text-slate-500 font-semibold uppercase tracking-wider">Kode</th>
                    <th class="text-left px-5 py-4 text-xs text-slate-500 font-semibold uppercase tracking-wider">Pemesan</th>
                    <th class="text-left px-5 py-4 text-xs text-slate-500 font-semibold uppercase tracking-wider hidden lg:table-cell">Paket</th>
                    <th class="text-left px-5 py-4 text-xs text-slate-500 font-semibold uppercase tracking-wider hidden lg:table-cell">Tanggal</th>
                    <th class="text-left px-5 py-4 text-xs text-slate-500 font-semibold uppercase tracking-wider hidden lg:table-cell">Total</th>
                    <th class="text-left px-5 py-4 text-xs text-slate-500 font-semibold uppercase tracking-wider">Status</th>
                    <th class="text-center px-5 py-4 text-xs text-slate-500 font-semibold uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($bookings as $booking)
                @php $bc = $badgeConfig[$booking->status] ?? $badgeConfig['pending']; @endphp
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-5 py-4 font-mono text-xs text-slate-600">{{ $booking->kode_booking }}</td>
                    <td class="px-5 py-4">
                        <p class="font-semibold text-slate-800 text-xs">{{ $booking->nama }}</p>
                        <p class="text-slate-400 text-xs mt-0.5">{{ $booking->no_hp }}</p>
                    </td>
                    <td class="px-5 py-4 hidden lg:table-cell">
                        <p class="text-xs text-slate-700">{{ $booking->paketWisata->nama }}</p>
                        <p class="text-xs text-slate-400 mt-0.5">{{ $booking->jumlah_orang }} orang</p>
                    </td>
                    <td class="px-5 py-4 hidden lg:table-cell text-xs text-slate-600">
                        {{ \Carbon\Carbon::parse($booking->tanggal_wisata)->format('d M Y') }}
                    </td>
                    <td class="px-5 py-4 hidden lg:table-cell">
                        <p class="text-xs font-bold text-slate-700">Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</p>
                    </td>
                    <td class="px-5 py-4">
                        <span class="badge {{ $bc['class'] }}">{{ $bc['label'] }}</span>
                    </td>
                    <td class="px-5 py-4 text-center">
                        <a href="{{ route('admin.booking.show', $booking->id) }}"
                           class="inline-flex items-center gap-1 text-xs text-blue-500 hover:text-blue-700 font-semibold">
                            Detail <i class="fas fa-arrow-right text-xs"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-5 py-16 text-center">
                        <i class="fas fa-inbox text-4xl text-slate-200 mb-3 block"></i>
                        <p class="text-slate-400 font-medium text-sm">Belum ada booking masuk</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($bookings->hasPages())
    <div class="px-5 py-4" style="border-top:1px solid #E2E8F0">
        {{ $bookings->appends(request()->query())->links() }}
    </div>
    @endif
</div>

{{-- ── MOBILE: Card list ── --}}
<div class="space-y-3 md:hidden">
    @forelse($bookings as $booking)
    @php $bc = $badgeConfig[$booking->status] ?? $badgeConfig['pending']; @endphp
    <a href="{{ route('admin.booking.show', $booking->id) }}"
       class="card p-4 block hover:shadow-md transition">
        {{-- Row 1: kode + status --}}
        <div class="flex items-center justify-between mb-2">
            <span class="font-mono text-xs font-bold text-slate-600 truncate mr-2">
                {{ $booking->kode_booking }}
            </span>
            <span class="badge {{ $bc['class'] }} flex-shrink-0">{{ $bc['label'] }}</span>
        </div>

        {{-- Row 2: nama + paket --}}
        <div class="flex items-start justify-between gap-2">
            <div class="min-w-0">
                <p class="font-bold text-slate-800 text-sm truncate">{{ $booking->nama }}</p>
                <p class="text-xs text-slate-400 mt-0.5">{{ $booking->no_hp }}</p>
            </div>
            <div class="text-right flex-shrink-0">
                <p class="text-xs font-bold text-slate-700">Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</p>
                <p class="text-xs text-slate-400 mt-0.5">{{ $booking->jumlah_orang }} orang</p>
            </div>
        </div>

        {{-- Row 3: paket + tanggal --}}
        <div class="flex items-center justify-between mt-2 pt-2" style="border-top:1px solid #F1F5F9">
            <p class="text-xs text-slate-500 truncate mr-2">
                <i class="fas fa-map-marked-alt mr-1 text-blue-400"></i>
                {{ $booking->paketWisata->nama }}
            </p>
            <p class="text-xs text-slate-400 flex-shrink-0">
                <i class="fas fa-calendar mr-1"></i>
                {{ \Carbon\Carbon::parse($booking->tanggal_wisata)->format('d M Y') }}
            </p>
        </div>
    </a>
    @empty
    <div class="card p-10 text-center">
        <i class="fas fa-inbox text-4xl text-slate-200 mb-3 block"></i>
        <p class="text-slate-400 font-medium text-sm">Belum ada booking masuk</p>
    </div>
    @endforelse

    @if($bookings->hasPages())
    <div class="pt-2">{{ $bookings->appends(request()->query())->links() }}</div>
    @endif
</div>

@endsection