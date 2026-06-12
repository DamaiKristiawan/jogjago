@extends('layouts.app')
@section('title', 'Cek Status Pesanan — JogJAGO Travel')

@section('content')

{{-- HEADER --}}
<section class="bg-primary pt-28 pb-12 relative overflow-hidden">
    <div class="absolute inset-0 opacity-10"
         style="background-image:repeating-linear-gradient(45deg,#fff 0,#fff 1px,transparent 0,transparent 50%);background-size:30px 30px"></div>
    <div class="relative z-10 max-w-xl mx-auto px-6 text-center">
        <p class="text-xs font-bold tracking-widest uppercase mb-3"
           style="color:#F97316">Lacak Perjalananmu</p>
        <h1 class="text-white font-bold text-3xl md:text-4xl">Cek Status Pesanan</h1>
        <p class="text-sm mt-2" style="color:rgba(255,255,255,0.5)">
            Masukkan kode booking untuk melihat status terkini.
        </p>
    </div>
</section>

<section class="py-12" style="background:#F8FAFC;min-height:60vh">
    <div class="max-w-xl mx-auto px-6">

        {{-- Form Cek --}}
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 mb-6">
            <form action="{{ route('booking.cekStatus') }}" method="POST">
                @csrf
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">
                    Kode Booking
                </label>
                <div class="flex gap-3">
                    <input type="text" name="kode_booking"
                           value="{{ old('kode_booking', isset($booking) ? $booking->kode_booking : '') }}"
                           placeholder="Contoh: JJ-20250603-0001"
                           class="flex-1 border-2 border-slate-200 rounded-xl px-4 py-3 text-sm font-mono uppercase tracking-wider focus:border-primary focus:outline-none transition"
                           style="background:#F8FAFC">
                    <button type="submit"
                            class="px-6 py-3 rounded-xl font-bold text-white text-sm tracking-wider uppercase transition hover:-translate-y-0.5"
                            style="background:#0284C7;box-shadow:0 4px 12px rgba(2,132,199,0.3)">
                        <i class="fas fa-search mr-1"></i> Cek
                    </button>
                </div>
                @error('kode_booking')
                <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                @enderror
            </form>
        </div>

        {{-- Hasil --}}
        @if(isset($booking))
            @if($booking)
            @php
            $cfgs = [
                'pending'    => ['bg'=>'bg-yellow-500', 'icon'=>'fa-clock',          'label'=>'Menunggu Pembayaran',  'info'=>'yellow'],
                'verifikasi' => ['bg'=>'bg-blue-500',   'icon'=>'fa-search',         'label'=>'Sedang Diverifikasi',  'info'=>'blue'],
                'confirmed'  => ['bg'=>'bg-green-500',  'icon'=>'fa-check-circle',   'label'=>'Dikonfirmasi ✓',       'info'=>'green'],
                'cancelled'  => ['bg'=>'bg-red-500',    'icon'=>'fa-times-circle',   'label'=>'Dibatalkan',           'info'=>'red'],
                'done'       => ['bg'=>'bg-slate-500',  'icon'=>'fa-flag-checkered', 'label'=>'Perjalanan Selesai',   'info'=>'slate'],
            ];
            $cfg = $cfgs[$booking->status] ?? $cfgs['pending'];
            @endphp

            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">

                {{-- Status Header --}}
                <div class="px-6 py-5 flex items-center gap-4 {{ $cfg['bg'] }}">
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center flex-shrink-0"
                         style="background:rgba(255,255,255,0.15)">
                        <i class="fas {{ $cfg['icon'] }} text-white text-xl"></i>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest"
                           style="color:rgba(255,255,255,0.6)">Status Pesanan</p>
                        <p class="font-bold text-white text-xl">{{ $cfg['label'] }}</p>
                    </div>
                </div>

                {{-- Detail --}}
                <div class="p-6">
                    <div class="grid grid-cols-2 gap-x-6 gap-y-3 mb-5">
                        @foreach([
                            ['Kode Booking',  $booking->kode_booking,  true],
                            ['Nama',          $booking->nama,          false],
                            ['Paket',         $booking->paketWisata->nama, false],
                            ['Tanggal',       \Carbon\Carbon::parse($booking->tanggal_wisata)->format('d M Y'), false],
                            ['Peserta',       $booking->jumlah_orang . ' Orang', false],
                            ['Total',         'Rp ' . number_format($booking->total_harga, 0, ',', '.'), false],
                        ] as [$k,$v,$mono])
                        <div class="text-xs font-bold text-slate-400 uppercase tracking-wider">{{ $k }}</div>
                        <div class="{{ $mono ? 'font-mono text-xs' : 'text-sm font-semibold' }} text-slate-800">
                            {{ $v }}
                        </div>
                        @endforeach
                    </div>

                    {{-- Alasan penolakan --}}
                    @if($booking->status === 'cancelled' && $booking->alasan_penolakan)
                    <div class="p-4 rounded-xl mb-4 text-sm"
                         style="background:#FEF2F2;border:1.5px solid #FECACA;color:#DC2626">
                        <p class="font-bold text-xs uppercase tracking-wider mb-1">Alasan Pembatalan</p>
                        <p>{{ $booking->alasan_penolakan }}</p>
                    </div>
                    @endif

                    {{-- Info per status --}}
                    @if($booking->status === 'pending')
                    <div class="p-4 rounded-xl text-xs font-medium"
                         style="background:#FFFBEB;border:1.5px solid #FDE68A;color:#92400E">
                        <i class="fas fa-info-circle mr-2"></i>
                        Segera lakukan pembayaran dan upload bukti transfer.
                        <a href="{{ route('booking.confirm', $booking->id) }}"
                           class="font-bold underline ml-1">Klik di sini</a>
                    </div>

                    @elseif($booking->status === 'verifikasi')
                    <div class="p-4 rounded-xl text-xs font-medium"
                         style="background:#EFF6FF;border:1.5px solid #BFDBFE;color:#1D4ED8">
                        <i class="fas fa-clock mr-2"></i>
                        Pembayaran sedang diverifikasi admin. Konfirmasi ke
                        <strong>{{ $booking->no_hp }}</strong> dalam 1×24 jam.
                    </div>

                    @elseif($booking->status === 'confirmed')
                    <div class="p-4 rounded-xl text-xs font-medium"
                         style="background:#F0FDF4;border:1.5px solid #86EFAC;color:#166534">
                        <i class="fas fa-check-circle mr-2"></i>
                        Pesananmu sudah dikonfirmasi! Tim JogJAGO akan menghubungi kamu
                        sebelum keberangkatan. Selamat berwisata! 🎉
                    </div>

                    @elseif($booking->status === 'done')
                    <div class="p-4 rounded-xl text-xs font-medium"
                         style="background:#F8FAFC;border:1.5px solid #E2E8F0;color:#475569">
                        <i class="fas fa-flag-checkered mr-2"></i>
                        Perjalanan selesai. Terima kasih telah berwisata bersama JogJAGO!
                    </div>
                    @endif

                    {{-- Tombol WA --}}
                    <a href="https://wa.me/62882003291627" target="_blank"
                       class="mt-4 flex items-center justify-center gap-2 w-full py-3 rounded-xl font-bold text-sm transition hover:-translate-y-0.5"
                       style="background:#F0FDF4;border:1.5px solid #86EFAC;color:#166534">
                        <i class="fab fa-whatsapp text-green-500 text-base"></i>
                        Butuh bantuan? Chat Admin
                    </a>
                </div>
            </div>

            @else
            {{-- Tidak ditemukan --}}
            <div class="bg-white rounded-2xl p-12 text-center shadow-sm border border-slate-100">
                <div class="w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-4"
                     style="background:#F1F5F9">
                    <i class="fas fa-search text-slate-300 text-2xl"></i>
                </div>
                <p class="font-bold text-slate-700 text-lg mb-1">Tidak Ditemukan</p>
                <p class="text-slate-400 text-sm">Pastikan kode booking sudah benar.</p>
            </div>
            @endif
        @endif

        {{-- Footer hint --}}
        <p class="text-center text-xs text-slate-400 mt-6">
            Tidak menemukan pesananmu?
            <a href="https://wa.me/62882003291627" target="_blank"
               class="font-semibold hover:underline" style="color:#0284C7">
                Hubungi via WhatsApp
            </a>
        </p>

    </div>
</section>

@endsection