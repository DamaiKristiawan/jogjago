@extends('layouts.app')
@section('title', 'Pesanan Terkirim — JogJAGO Travel')

@push('styles')
<style>
    @keyframes popIn {
        0%   { transform: scale(0.5) rotate(-10deg); opacity: 0; }
        70%  { transform: scale(1.1) rotate(2deg); }
        100% { transform: scale(1) rotate(0); opacity: 1; }
    }
    @keyframes fadeUp {
        from { opacity:0; transform:translateY(20px); }
        to   { opacity:1; transform:translateY(0); }
    }
    .anim-pop { animation: popIn  0.6s cubic-bezier(.34,1.56,.64,1) forwards; }
    .anim-1   { animation: fadeUp 0.5s ease 0.3s  forwards; opacity:0; }
    .anim-2   { animation: fadeUp 0.5s ease 0.45s forwards; opacity:0; }
    .anim-3   { animation: fadeUp 0.5s ease 0.6s  forwards; opacity:0; }
    .anim-4   { animation: fadeUp 0.5s ease 0.75s forwards; opacity:0; }

    .timeline-dot {
        position:absolute; left:0; top:0.15rem;
        width:1.2rem; height:1.2rem; border-radius:50%;
        display:flex; align-items:center; justify-content:center;
        flex-shrink:0;
    }
</style>
@endpush

@section('content')

{{-- HEADER --}}
<section class="bg-primary pt-28 pb-12 relative overflow-hidden">
    <div class="absolute inset-0 opacity-10"
         style="background-image:repeating-linear-gradient(45deg,#fff 0,#fff 1px,transparent 0,transparent 50%);background-size:30px 30px"></div>
    <div class="relative z-10 max-w-3xl mx-auto px-6 text-center">
        <h1 class="text-white font-bold text-3xl md:text-4xl">Pesanan Berhasil Dikirim!</h1>
        <p class="text-sm mt-2 font-semibold tracking-widest uppercase" style="color:#F97316">
            Terima kasih telah memesan bersama JogJAGO
        </p>
    </div>
</section>

{{-- STEP --}}
<div class="bg-white border-b border-slate-200 sticky top-16 z-30">
    <div class="max-w-3xl mx-auto px-6 py-4">
        <div class="flex items-center">
            @foreach([['1','Pesan'],['2','Konfirmasi'],['3','Selesai']] as [$n,$label])
            <div class="flex items-center gap-2 {{ $loop->last ? '' : 'flex-1' }}">
                <div class="w-8 h-8 rounded-full border-2 flex items-center justify-center text-xs font-bold flex-shrink-0
                            {{ $loop->last ? 'bg-accent border-accent text-white' : 'bg-green-500 border-green-500 text-white' }}">
                    {{ $loop->last ? '3' : '✓' }}
                </div>
                <span class="text-xs font-bold tracking-widest uppercase hidden sm:block text-slate-700">
                    {{ $label }}
                </span>
            </div>
            @if(!$loop->last)
            <div class="flex-1 h-0.5 mx-3 bg-green-400"></div>
            @endif
            @endforeach
        </div>
    </div>
</div>

<section class="py-12" style="background:#F8FAFC;min-height:60vh">
    <div class="max-w-xl mx-auto px-6">

        {{-- Success Card --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8 text-center mb-5">

            {{-- Ikon --}}
            <div class="anim-pop w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-5"
                 style="background:linear-gradient(135deg,#0284C7,#0EA5E9)">
                <i class="fas fa-check text-white text-2xl"></i>
            </div>

            <h2 class="anim-1 font-bold text-slate-800 text-2xl mb-2">
                Pesanan Terkirim! 🎉
            </h2>
            <p class="anim-2 text-slate-500 text-sm mb-6">
                Halo <strong class="text-slate-700">{{ $booking->nama }}</strong>,
                bukti pembayaranmu sudah kami terima.
            </p>

            {{-- Kode Booking --}}
            <div class="anim-3 p-5 rounded-2xl mb-6"
                 style="background:#FFF7ED;border:2px solid #FED7AA">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">
                    Kode Pesanan Kamu
                </p>
                <p class="font-mono text-3xl font-bold tracking-wider" style="color:#F97316">
                    {{ $booking->kode_booking }}
                </p>
                <p class="text-xs text-slate-400 mt-2">Simpan kode ini untuk cek status pesanan</p>
                <button onclick="copyKode('{{ $booking->kode_booking }}')"
                        class="mt-3 px-5 py-2 rounded-full text-xs font-bold tracking-wider uppercase transition hover:-translate-y-0.5"
                        style="background:#F97316;color:white;box-shadow:0 4px 12px rgba(249,115,22,0.3)"
                        id="copyBtn">
                    <i class="fas fa-copy mr-1"></i> Salin Kode
                </button>
            </div>

            {{-- Ringkasan --}}
            <div class="anim-4 text-left rounded-xl p-4 mb-6" style="background:#F8FAFC;border:1px solid #E2E8F0">
                @foreach([
                    ['Paket',    $booking->paketWisata->nama],
                    ['Tanggal',  \Carbon\Carbon::parse($booking->tanggal_wisata)->format('d M Y')],
                    ['Peserta',  $booking->jumlah_orang . ' Orang'],
                    ['Total',    'Rp ' . number_format($booking->total_harga, 0, ',', '.')],
                ] as [$k,$v])
                <div class="flex justify-between items-center py-2 {{ !$loop->last ? 'border-b border-slate-100' : '' }}">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">{{ $k }}</span>
                    <span class="font-semibold text-sm {{ $k === 'Total' ? 'text-accent font-bold text-base' : 'text-slate-700' }}">
                        {{ $v }}
                    </span>
                </div>
                @endforeach
            </div>

            {{-- Info WA --}}
            <div class="flex gap-3 p-4 rounded-xl text-xs font-medium mb-6"
                 style="background:#F0FDF4;border:1.5px solid #86EFAC;color:#166534">
                <i class="fab fa-whatsapp text-green-500 text-base mt-0.5 flex-shrink-0"></i>
                <p>Tim JogJAGO akan menghubungi
                    <strong>{{ $booking->no_hp }}</strong>
                    via WhatsApp dalam <strong>1×24 jam</strong> setelah verifikasi.
                </p>
            </div>

            {{-- CTA --}}
            <div class="flex gap-3">
                <a href="{{ route('booking.cek') }}"
                   class="flex-1 py-3 rounded-full font-bold text-white text-sm tracking-wider uppercase transition hover:-translate-y-0.5"
                   style="background:#0284C7;box-shadow:0 4px 12px rgba(2,132,199,0.3)">
                    Cek Status
                </a>
                <a href="{{ url('/') }}"
                   class="flex-1 py-3 rounded-full font-bold text-sm tracking-wider uppercase transition hover:-translate-y-0.5 border-2 border-slate-200 text-slate-600 hover:border-slate-400">
                    Beranda
                </a>
            </div>
        </div>

        {{-- Timeline --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
            <h3 class="font-bold text-slate-700 text-sm mb-5 flex items-center gap-2">
                <i class="fas fa-route text-primary"></i> Alur Proses Pesanan
            </h3>
            <div class="space-y-5">
                @foreach([
                    ['Pesanan Diterima',       'Bukti pembayaran berhasil diupload',        true],
                    ['Menunggu Verifikasi',    'Admin sedang memeriksa pembayaran kamu',    true],
                    ['Pembayaran Dikonfirmasi','Tim menghubungi via WhatsApp',              false],
                    ['Siap Berangkat!',        'Nikmati perjalananmu bersama JogJAGO 🎉',  false],
                ] as [$title,$desc,$done])
                <div class="relative pl-8">
                    @if(!$loop->last)
                    <div class="absolute left-2 top-5 bottom-0 w-0.5"
                         style="background:{{ $done ? '#0284C7' : '#E2E8F0' }}"></div>
                    @endif
                    <div class="timeline-dot"
                         style="background:{{ $done ? '#0284C7' : '#E2E8F0' }}">
                        @if($done)
                        <i class="fas fa-check text-white" style="font-size:8px"></i>
                        @else
                        <div class="w-2 h-2 rounded-full bg-slate-300"></div>
                        @endif
                    </div>
                    <p class="font-bold text-sm {{ $done ? 'text-slate-800' : 'text-slate-300' }}">
                        {{ $title }}
                    </p>
                    <p class="text-xs mt-0.5 {{ $done ? 'text-slate-500' : 'text-slate-300' }}">
                        {{ $desc }}
                    </p>
                </div>
                @endforeach
            </div>
        </div>

    </div>
</section>

@endsection

@push('scripts')
<script>
function copyKode(kode) {
    navigator.clipboard.writeText(kode).then(() => {
        const btn = document.getElementById('copyBtn');
        btn.innerHTML = '<i class="fas fa-check mr-1"></i> Tersalin!';
        btn.style.background = '#22C55E';
        setTimeout(() => {
            btn.innerHTML = '<i class="fas fa-copy mr-1"></i> Salin Kode';
            btn.style.background = '#F97316';
        }, 2500);
    });
}
</script>
@endpush