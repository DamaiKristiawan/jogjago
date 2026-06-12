@extends('layouts.app')
@section('title', $paket->nama . ' — JogJAGO Travel')

@push('styles')
<style>
    .hero-paket {
        min-height: 55vh;
        background:
            linear-gradient(170deg, rgba(6,15,28,0.8) 0%, rgba(11,31,58,0.6) 100%),
            url('https://images.unsplash.com/photo-1596402184320-417e7178b2cd?w=1400&q=80') center/cover;
    }
    .sticky-card { position: sticky; top: 88px; }
    .harga-row { transition: background 0.2s; }
    .harga-row:hover { background: #FAF6EE; }
    .harga-row.best { background: #FBF5E6; border-left: 3px solid #C9A84C; }
    .reveal { opacity:0; transform:translateY(20px); transition: opacity .5s ease, transform .5s ease; }
    .reveal.visible { opacity:1; transform:translateY(0); }
</style>
@endpush

@section('content')

{{-- HERO --}}
<section class="hero-paket flex items-end pb-12 relative"
         @if($paket->foto)
         style="background: linear-gradient(170deg,rgba(6,15,28,0.8),rgba(11,31,58,0.55)),
                url('{{ asset('storage/'.$paket->foto) }}') center/cover;"
         @endif>
    <div class="max-w-7xl mx-auto px-6 w-full pt-32">
        <div class="flex items-center gap-2 text-xs font-mono mb-5" style="color:rgba(255,255,255,0.4);letter-spacing:0.08em">
            <a href="{{ route('home') }}" class="hover:text-yellow-400 transition">HOME</a>
            <span>/</span>
            <a href="{{ route('paket.index') }}" class="hover:text-yellow-400 transition">PAKET</a>
            <span>/</span>
            <span style="color:rgba(255,255,255,0.7)">{{ strtoupper($paket->nama) }}</span>
        </div>
        <span class="inline-block font-mono text-xs px-3 py-1 mb-4"
              style="background:rgba(201,168,76,0.15);border:1px solid rgba(201,168,76,0.4);color:#E4C97A;border-radius:2px;letter-spacing:0.1em">
            {{ strtoupper($paket->durasi) }}
        </span>
        <h1 class="font-display font-semibold text-white" style="font-size:clamp(2.5rem,6vw,4rem);line-height:1.05">
            {{ $paket->nama }}
        </h1>
        <p class="mt-3 max-w-xl text-sm" style="color:rgba(255,255,255,0.55);line-height:1.8">
            {{ $paket->deskripsi }}
        </p>
    </div>
</section>

{{-- CONTENT --}}
<section class="py-16" style="background:#FAF6EE">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

            {{-- LEFT --}}
            <div class="lg:col-span-2 space-y-6 reveal">

                {{-- Destinasi --}}
                <div class="bg-white p-6" style="border:1px solid #EDE6D8;border-radius:4px">
                    <p class="section-label mb-5">Destinasi Wisata</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($paket->destinasi as $i => $dest)
                        <div class="flex items-center gap-3 p-3" style="background:#FAF6EE;border-radius:3px">
                            <span class="w-7 h-7 flex items-center justify-center text-xs font-mono font-semibold flex-shrink-0"
                                  style="background:#0B1F3A;color:#C9A84C;border-radius:2px">
                                {{ str_pad($i+1, 2, '0', STR_PAD_LEFT) }}
                            </span>
                            <span class="text-sm font-medium" style="color:#0B1F3A">{{ $dest }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- Termasuk --}}
                <div class="bg-white p-6" style="border:1px solid #EDE6D8;border-radius:4px">
                    <p class="section-label mb-5">Sudah Termasuk</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @php
                        $icons = ['Mobil private'=>'fa-car','BBM'=>'fa-gas-pump','Driver wisata'=>'fa-user-tie',
                                  'Tiket masuk'=>'fa-ticket-alt','Parkir'=>'fa-parking','Air mineral'=>'fa-tint','Hotel 1 malam'=>'fa-bed'];
                        @endphp
                        @foreach($paket->termasuk as $item)
                        <div class="flex items-center gap-3 text-sm">
                            <div class="w-8 h-8 flex-shrink-0 flex items-center justify-center"
                                 style="background:#F4EFE5;border-radius:2px">
                                <i class="fas {{ $icons[$item] ?? 'fa-check' }} text-xs" style="color:#C9A84C"></i>
                            </div>
                            <span style="color:#4A3728">{{ $item }}</span>
                        </div>
                        @endforeach
                    </div>
                    <div class="mt-5 pt-5" style="border-top:1px solid #EDE6D8">
                        <p class="font-mono text-xs mb-3" style="color:#B5A898;letter-spacing:0.12em">TIDAK TERMASUK</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach(['Antar-jemput bandara','Makan & minum','Pengeluaran pribadi'] as $ex)
                            <span class="font-mono text-xs px-3 py-1"
                                  style="background:#FFF5F5;border:1px solid #FED7D7;color:#C53030;border-radius:2px">
                                ✕ {{ $ex }}
                            </span>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Tabel Harga --}}
                <div class="bg-white p-6" style="border:1px solid #EDE6D8;border-radius:4px">
                    <p class="section-label mb-5">Daftar Harga</p>
                    <div class="overflow-hidden" style="border:1px solid #EDE6D8;border-radius:3px">
                        <table class="w-full text-sm">
                            <thead>
                                <tr style="background:#0B1F3A">
                                    <th class="text-left px-5 py-3 font-mono text-xs tracking-widest" style="color:rgba(201,168,76,0.7)">PESERTA</th>
                                    <th class="text-right px-5 py-3 font-mono text-xs tracking-widest" style="color:rgba(201,168,76,0.7)">/ ORANG</th>
                                    <th class="text-right px-5 py-3 font-mono text-xs tracking-widest" style="color:rgba(201,168,76,0.7)">TOTAL</th>
                                </tr>
                            </thead>
                            <tbody style="border-top:1px solid #EDE6D8">
                                @foreach($paket->hargaPaket as $i => $harga)
                                <tr class="harga-row {{ $i === 0 ? 'best' : '' }}" style="border-bottom:1px solid #EDE6D8">
                                    <td class="px-5 py-3 font-medium" style="color:#0B1F3A">
                                        {{ $harga->jumlah_orang }} Orang
                                        @if($i === 0)
                                        <span class="ml-2 font-mono text-xs px-2 py-0.5"
                                              style="background:rgba(201,168,76,0.12);color:#A6872E;border-radius:2px">TERBAIK</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3 text-right font-semibold" style="color:#C9A84C">
                                        Rp {{ number_format($harga->harga_per_orang, 0, ',', '.') }}
                                    </td>
                                    <td class="px-5 py-3 text-right" style="color:#8A7A60">
                                        Rp {{ number_format($harga->harga_per_orang * $harga->jumlah_orang, 0, ',', '.') }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <p class="font-mono text-xs mt-3" style="color:#B5A898">
                        * Jumlah peserta di antara pilihan mengikuti tarif di bawahnya
                    </p>
                </div>

                {{-- Syarat --}}
                <div class="p-5" style="background:#FBF5E6;border:1px solid #EDD98A;border-radius:4px">
                    <p class="font-semibold text-sm mb-3 flex items-center gap-2" style="color:#92680A">
                        <i class="fas fa-info-circle"></i> Syarat & Ketentuan
                    </p>
                    <ul class="text-xs space-y-1.5" style="color:#A07820;line-height:1.7">
                        @foreach([
                            'Harga belum termasuk antar-jemput bandara',
                            'Waktu sewa maksimal 12 jam per hari',
                            'Overtime 10% per jam dari tarif harian',
                            'Pembayaran penuh di muka via transfer bank',
                            'Konfirmasi dalam 1×24 jam setelah pembayaran',
                        ] as $s)
                        <li class="flex gap-2"><span style="color:#C9A84C">—</span> {{ $s }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>

            {{-- RIGHT: Sticky Booking Card --}}
            <div class="lg:col-span-1">
                <div class="sticky-card bg-white reveal" style="border:1px solid #EDE6D8;border-radius:4px;overflow:hidden">
                    <div class="p-5" style="background:#0B1F3A">
                        <p class="font-mono text-xs mb-1" style="color:rgba(201,168,76,0.5);letter-spacing:0.15em">MULAI DARI</p>
                        <p class="font-display font-semibold" style="font-size:2.2rem;color:#C9A84C;line-height:1">
                            Rp {{ number_format($paket->harga_mulai, 0, ',', '.') }}
                        </p>
                        <p class="font-mono text-xs mt-1" style="color:rgba(255,255,255,0.3)">per orang · {{ $paket->durasi }}</p>
                    </div>

                    <div class="p-5 space-y-4">
                        <div class="space-y-2">
                            @foreach(array_slice($paket->termasuk, 0, 5) as $item)
                            <div class="flex items-center gap-2 text-xs" style="color:#4A3728">
                                <i class="fas fa-check text-xs w-3" style="color:#C9A84C"></i> {{ $item }}
                            </div>
                            @endforeach
                        </div>

                        <div class="space-y-2 pt-4" style="border-top:1px solid #EDE6D8">
                            <a href="{{ route('booking.create', $paket->id) }}"
                               class="btn-gold w-full justify-center py-3.5">
                                Pesan Sekarang
                            </a>
                            <a href="https://wa.me/62882003291627?text=Halo, saya tertarik dengan paket {{ urlencode($paket->nama) }}"
                               target="_blank" class="btn-outline w-full justify-center py-3 text-xs">
                                <i class="fab fa-whatsapp"></i> Tanya via WhatsApp
                            </a>
                        </div>

                        <p class="font-mono text-xs text-center pt-2" style="color:#B5A898;letter-spacing:0.08em">
                            <i class="fas fa-shield-alt mr-1" style="color:#C9A84C"></i>
                            PEMBAYARAN AMAN & TERJAMIN
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Paket Lainnya --}}
        @php
        $lainnya = \App\Models\PaketWisata::where('id','!=',$paket->id)->where('is_active',true)->with('hargaPaket')->take(3)->get();
        @endphp
        @if($lainnya->isNotEmpty())
        <div class="mt-16 pt-16 reveal" style="border-top:1px solid #EDE6D8">
            <p class="section-label mb-8">Paket Lainnya</p>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                @foreach($lainnya as $p)
                <a href="{{ route('paket.show', $p->slug) }}"
                   class="block p-4 bg-white hover:border-yellow-600 transition-colors"
                   style="border:1px solid #EDE6D8;border-radius:4px">
                    <span class="font-mono text-xs" style="color:#B5A898">{{ $p->durasi }}</span>
                    <p class="font-display text-lg font-semibold mt-1 mb-1" style="color:#0B1F3A">{{ $p->nama }}</p>
                    <p class="font-display text-xl" style="color:#C9A84C">
                        Rp {{ number_format($p->harga_mulai, 0, ',', '.') }}
                        <span class="text-xs font-sans" style="color:#B5A898">/orang</span>
                    </p>
                </a>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>

@endsection
@push('scripts')
<script>
const obs = new IntersectionObserver(entries => {
    entries.forEach((e,i) => {
        if(e.isIntersecting){ setTimeout(()=>e.target.classList.add('visible'),i*120); obs.unobserve(e.target); }
    });
},{threshold:0.08});
document.querySelectorAll('.reveal').forEach(el=>obs.observe(el));
</script>
@endpush