@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan data JogJAGO Travel')

@section('content')

{{-- Stats Cards --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

    @php
    $statsCards = [
        [
            'label' => 'Total Booking',
            'value' => $data['total_booking'],
            'icon'  => 'fa-calendar-check',
            'color' => 'text-blue-500',
            'bg'    => 'bg-blue-100',
        ],
        [
            'label' => 'Menunggu Verif',
            'value' => $data['verifikasi'],
            'icon'  => 'fa-clock',
            'color' => 'text-yellow-500',
            'bg'    => 'bg-yellow-100',
        ],
        [
            'label' => 'Dikonfirmasi',
            'value' => $data['confirmed'],
            'icon'  => 'fa-check-circle',
            'color' => 'text-green-500',
            'bg'    => 'bg-green-100',
        ],
        [
            'label' => 'Total Paket',
            'value' => $data['total_paket'],
            'icon'  => 'fa-map-marked-alt',
            'color' => 'text-purple-500',
            'bg'    => 'bg-purple-100',
        ],
    ];
    @endphp

    @foreach($statsCards as $s)
    <div class="card p-5">
        <div class="flex items-start justify-between mb-3">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0 {{ $s['bg'] }}">
                <i class="fas {{ $s['icon'] }} text-sm {{ $s['color'] }}"></i>
            </div>
            <span class="text-2xl font-bold text-slate-800">{{ $s['value'] }}</span>
        </div>
        <p class="text-xs text-slate-500 font-medium">{{ $s['label'] }}</p>
    </div>
    @endforeach

</div>

{{-- Revenue Card --}}
<div class="card p-5 mb-6"
     style="background:linear-gradient(135deg,#0284C7,#0EA5E9);border:none">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-white/70 text-xs font-semibold uppercase tracking-wider mb-1">
                Total Revenue (Confirmed)
            </p>
            <p class="text-white font-bold text-3xl">
                Rp {{ number_format($data['total_revenue'], 0, ',', '.') }}
            </p>
        </div>
        <div class="w-14 h-14 rounded-2xl flex items-center justify-center"
             style="background:rgba(255,255,255,0.15)">
            <i class="fas fa-coins text-white text-xl"></i>
        </div>
    </div>
</div>

{{-- Recent Bookings --}}
<div class="card overflow-hidden">
    <div class="px-6 py-4 flex items-center justify-between"
         style="border-bottom:1px solid #E2E8F0">
        <p class="font-semibold text-slate-700 flex items-center gap-2">
            <i class="fas fa-history text-blue-500"></i> Booking Terbaru
        </p>
        <a href="{{ route('admin.booking.index') }}"
           class="text-xs text-blue-500 hover:underline font-medium">
            Lihat Semua →
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr style="background:#F8FAFC;border-bottom:1px solid #E2E8F0">
                    <th class="text-left px-5 py-3 text-xs text-slate-500 font-semibold uppercase tracking-wider">Kode</th>
                    <th class="text-left px-5 py-3 text-xs text-slate-500 font-semibold uppercase tracking-wider hidden sm:table-cell">Pemesan</th>
                    <th class="text-left px-5 py-3 text-xs text-slate-500 font-semibold uppercase tracking-wider hidden md:table-cell">Paket</th>
                    <th class="text-left px-5 py-3 text-xs text-slate-500 font-semibold uppercase tracking-wider hidden lg:table-cell">Tanggal</th>
                    <th class="text-left px-5 py-3 text-xs text-slate-500 font-semibold uppercase tracking-wider hidden lg:table-cell">Total</th>
                    <th class="text-left px-5 py-3 text-xs text-slate-500 font-semibold uppercase tracking-wider">Status</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($recentBookings as $booking)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-5 py-3 font-mono text-xs text-slate-600">
                        {{ $booking->kode_booking }}
                    </td>
                    <td class="px-5 py-3 hidden sm:table-cell">
                        <p class="font-medium text-slate-800 text-xs">{{ $booking->nama }}</p>
                        <p class="text-slate-400 text-xs">{{ $booking->no_hp }}</p>
                    </td>
                    <td class="px-5 py-3 hidden md:table-cell text-xs text-slate-600">
                        {{ $booking->paketWisata->nama }}
                    </td>
                    <td class="px-5 py-3 hidden lg:table-cell text-xs text-slate-600">
                        {{ \Carbon\Carbon::parse($booking->tanggal_wisata)->format('d M Y') }}
                    </td>
                    <td class="px-5 py-3 hidden lg:table-cell text-xs font-semibold text-slate-700">
                        Rp {{ number_format($booking->total_harga, 0, ',', '.') }}
                    </td>
                    <td class="px-5 py-3">
                        @php
                        $badge = [
                            'pending'    => 'badge-yellow',
                            'verifikasi' => 'badge-blue',
                            'confirmed'  => 'badge-green',
                            'cancelled'  => 'badge-red',
                            'done'       => 'badge-gray',
                        ][$booking->status] ?? 'badge-gray';
                        $label = [
                            'pending'    => 'Pending',
                            'verifikasi' => 'Verifikasi',
                            'confirmed'  => 'Confirmed',
                            'cancelled'  => 'Cancelled',
                            'done'       => 'Done',
                        ][$booking->status] ?? '-';
                        @endphp
                        <span class="badge {{ $badge }}">{{ $label }}</span>
                    </td>
                    <td class="px-5 py-3">
                        <a href="{{ route('admin.booking.show', $booking->id) }}"
                           class="text-blue-500 hover:text-blue-700 text-xs font-medium">
                            Detail →
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-5 py-12 text-center text-slate-400">
                        <i class="fas fa-inbox text-3xl mb-2 block opacity-30"></i>
                        Belum ada booking masuk
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection