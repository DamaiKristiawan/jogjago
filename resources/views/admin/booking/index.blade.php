@extends('admin.layouts.app')

@section('title', 'Kelola Booking')
@section('page-title', 'Kelola Booking')
@section('page-subtitle', 'Verifikasi dan kelola semua pesanan masuk')

@section('content')

{{-- Filter Status --}}
<div class="flex flex-wrap gap-2 mb-5">
    @php
    $filters = [
        ''           => ['label' => 'Semua',      'badge' => 'badge-gray'],
        'pending'    => ['label' => 'Pending',     'badge' => 'badge-yellow'],
        'verifikasi' => ['label' => 'Verifikasi',  'badge' => 'badge-blue'],
        'confirmed'  => ['label' => 'Confirmed',   'badge' => 'badge-green'],
        'cancelled'  => ['label' => 'Cancelled',   'badge' => 'badge-red'],
        'done'       => ['label' => 'Done',        'badge' => 'badge-gray'],
    ];
    $currentStatus = request('status', '');
    @endphp

    @foreach($filters as $value => $f)
    <a href="{{ route('admin.booking.index', $value ? ['status' => $value] : []) }}"
       class="px-4 py-1.5 rounded-full text-xs font-semibold transition border
              {{ $currentStatus === $value ? 'bg-slate-800 text-white border-slate-800' : 'bg-white text-slate-600 border-slate-200 hover:border-slate-400' }}">
        {{ $f['label'] }}
    </a>
    @endforeach
</div>

{{-- Tabel --}}
<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr style="background:#F8FAFC;border-bottom:1px solid #E2E8F0">
                    <th class="text-left px-5 py-4 text-xs text-slate-500 font-semibold uppercase tracking-wider">Kode</th>
                    <th class="text-left px-5 py-4 text-xs text-slate-500 font-semibold uppercase tracking-wider">Pemesan</th>
                    <th class="text-left px-5 py-4 text-xs text-slate-500 font-semibold uppercase tracking-wider hidden md:table-cell">Paket</th>
                    <th class="text-left px-5 py-4 text-xs text-slate-500 font-semibold uppercase tracking-wider hidden lg:table-cell">Tanggal Wisata</th>
                    <th class="text-left px-5 py-4 text-xs text-slate-500 font-semibold uppercase tracking-wider hidden lg:table-cell">Total</th>
                    <th class="text-left px-5 py-4 text-xs text-slate-500 font-semibold uppercase tracking-wider">Status</th>
                    <th class="text-center px-5 py-4 text-xs text-slate-500 font-semibold uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($bookings as $booking)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-5 py-4 font-mono text-xs text-slate-600">
                        {{ $booking->kode_booking }}
                    </td>
                    <td class="px-5 py-4">
                        <p class="font-semibold text-slate-800 text-xs">{{ $booking->nama }}</p>
                        <p class="text-slate-400 text-xs mt-0.5">{{ $booking->no_hp }}</p>
                    </td>
                    <td class="px-5 py-4 hidden md:table-cell">
                        <p class="text-xs text-slate-700">{{ $booking->paketWisata->nama }}</p>
                        <p class="text-xs text-slate-400 mt-0.5">{{ $booking->jumlah_orang }} orang</p>
                    </td>
                    <td class="px-5 py-4 hidden lg:table-cell text-xs text-slate-600">
                        {{ \Carbon\Carbon::parse($booking->tanggal_wisata)->format('d M Y') }}
                    </td>
                    <td class="px-5 py-4 hidden lg:table-cell">
                        <p class="text-xs font-bold text-slate-700">
                            Rp {{ number_format($booking->total_harga, 0, ',', '.') }}
                        </p>
                    </td>
                    <td class="px-5 py-4">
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
                    <td class="px-5 py-4 text-center">
                        <a href="{{ route('admin.booking.show', $booking->id) }}"
                           class="inline-flex items-center gap-1 text-xs text-blue-500 hover:text-blue-700 font-medium">
                            Detail <i class="fas fa-arrow-right text-xs"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-5 py-16 text-center">
                        <i class="fas fa-inbox text-4xl text-slate-200 mb-3 block"></i>
                        <p class="text-slate-400 font-medium">Belum ada booking masuk</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($bookings->hasPages())
    <div class="px-5 py-4" style="border-top:1px solid #E2E8F0">
        {{ $bookings->appends(request()->query())->links() }}
    </div>
    @endif
</div>

@endsection