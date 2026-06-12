@extends('layouts.app')
@section('title', 'Paket Wisata Jogja — JogJAGO Travel')

@push('styles')
<style>
    .filter-btn { transition: all 0.2s; border-radius: 2px; }
    .filter-btn.active {
        background: #0B1F3A; color: #C9A84C;
        border-color: #0B1F3A;
    }
    .paket-img {
        height: 240px; width: 100%;
        object-fit: cover;
        transition: transform 0.6s cubic-bezier(.25,.8,.25,1);
    }
    .card-lift:hover .paket-img { transform: scale(1.06); }
    .reveal { opacity:0; transform:translateY(24px); transition: opacity .6s ease, transform .6s ease; }
    .reveal.visible { opacity:1; transform:translateY(0); }
    .line-clamp-2 {
        display:-webkit-box;
        -webkit-line-clamp:2;
        -webkit-box-orient:vertical;
        overflow:hidden;
    }
</style>
@endpush

@section('content')

{{-- PAGE HEADER --}}
<section class="pt-32 pb-20 relative" style="background:#0B1F3A;overflow:hidden">
    <div class="absolute inset-0 opacity-5"
         style="background-image:repeating-linear-gradient(45deg,#C9A84C 0,#C9A84C 1px,transparent 0,transparent 50%);background-size:30px 30px"></div>
    <div class="relative z-10 max-w-7xl mx-auto px-6">
        <p class="section-label mb-4">Pilih Perjalananmu</p>
        <h1 class="font-display font-semibold text-white" style="font-size:clamp(2.5rem,6vw,4.5rem);line-height:1">
            Paket Wisata <em style="color:#C9A84C">Jogja</em>
        </h1>
        <p class="mt-4 text-sm max-w-md" style="color:rgba(255,255,255,0.45);line-height:1.8">
            Semua paket include mobil private, driver, tiket masuk, BBM, parkir, dan air mineral.
        </p>
    </div>
</section>

{{-- FILTER --}}
<div class="sticky top-16 z-40 border-b" style="background:#FAF6EE;border-color:#EDE6D8">
    <div class="max-w-7xl mx-auto px-6 py-3 flex gap-2 overflow-x-auto">
        <button onclick="filterPaket('all')" data-filter="all"
                class="filter-btn active whitespace-nowrap px-4 py-2 text-xs font-mono tracking-widest border"
                style="border-color:#0B1F3A">
            SEMUA
        </button>
        <button onclick="filterPaket('1 Hari')" data-filter="1 Hari"
                class="filter-btn whitespace-nowrap px-4 py-2 text-xs font-mono tracking-widest border"
                style="border-color:#C4BAA8;color:#8A7A60">
            1 HARI
        </button>
        <button onclick="filterPaket('2 Hari 1 Malam')" data-filter="2 Hari 1 Malam"
                class="filter-btn whitespace-nowrap px-4 py-2 text-xs font-mono tracking-widest border"
                style="border-color:#C4BAA8;color:#8A7A60">
            2 HARI 1 MALAM
        </button>
    </div>
</div>

{{-- PAKET GRID --}}
<section class="py-20" style="background:#FAF6EE">
    <div class="max-w-7xl mx-auto px-6">
        @if($pakets->isEmpty())
        <div class="text-center py-24" style="color:#B5A898">
            <i class="fas fa-map text-5xl mb-4 opacity-30"></i>
            <p class="font-display text-2xl">Belum ada paket tersedia</p>
        </div>
        @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6" id="paketGrid">
            @foreach($pakets as $paket)
            <article class="card-lift bg-white reveal paket-card" data-durasi="{{ $paket->durasi }}"
                     style="border-radius:4px;border:1px solid #EDE6D8;overflow:hidden">

                <div class="overflow-hidden relative" style="height:240px;background:#0B1F3A">
                    @if($paket->foto)
                        <img src="{{ asset('storage/'.$paket->foto) }}"
                             alt="{{ $paket->nama }}" class="paket-img">
                    @else
                        <div class="w-full h-full flex items-center justify-center"
                             style="background:linear-gradient(135deg,#0B1F3A,#132847)">
                            <i class="fas fa-mountain text-5xl" style="color:rgba(201,168,76,0.15)"></i>
                        </div>
                    @endif
                    <div class="absolute inset-0"
                         style="background:linear-gradient(to top,rgba(11,31,58,0.65) 0%,transparent 55%)"></div>
                    <div class="absolute bottom-4 left-4 flex gap-2">
                        <span class="font-mono text-xs px-2 py-1"
                              style="background:rgba(6,15,28,0.7);border:1px solid rgba(201,168,76,0.35);color:#E4C97A;border-radius:2px;letter-spacing:0.08em">
                            {{ strtoupper($paket->durasi) }}
                        </span>
                    </div>
                </div>

                <div class="p-5">
                    <h3 class="font-display text-xl font-semibold mb-2" style="color:#0B1F3A">
                        {{ $paket->nama }}
                    </h3>
                    <p class="text-sm mb-4 line-clamp-2" style="color:#8A7A60;line-height:1.7">
                        {{ $paket->deskripsi }}
                    </p>

                    <div class="flex flex-wrap gap-1 mb-5">
                        @foreach(array_slice($paket->destinasi, 0, 3) as $dest)
                        <span class="font-mono text-xs px-2 py-0.5"
                              style="background:#F4EFE5;color:#8A7A60;border-radius:2px;letter-spacing:0.04em">
                            {{ $dest }}
                        </span>
                        @endforeach
                        @if(count($paket->destinasi) > 3)
                        <span class="font-mono text-xs px-2 py-0.5"
                              style="background:#F4EFE5;color:#B5A898;border-radius:2px">
                            +{{ count($paket->destinasi) - 3 }}
                        </span>
                        @endif
                    </div>

                    <div class="flex items-end justify-between pt-4" style="border-top:1px solid #EDE6D8">
                        <div>
                            <p class="font-mono text-xs mb-0.5" style="color:#B5A898;letter-spacing:0.1em">MULAI DARI</p>
                            <p class="font-display text-2xl font-semibold" style="color:#C9A84C">
                                Rp {{ number_format($paket->harga_mulai, 0, ',', '.') }}
                            </p>
                            <p class="font-mono text-xs" style="color:#B5A898">/orang</p>
                        </div>
                        <a href="{{ route('paket.show', $paket->slug) }}" class="btn-outline text-xs px-4 py-2">
                            Detail
                        </a>
                    </div>
                </div>

                <div class="px-5 pb-5">
                    <a href="{{ route('booking.create', $paket->id) }}"
                       class="btn-gold w-full justify-center py-3 text-xs">
                        Pesan Sekarang
                    </a>
                </div>
            </article>
            @endforeach
        </div>
        @endif
    </div>
</section>

@endsection

@push('scripts')
<script>
function filterPaket(durasi) {
    document.querySelectorAll('.filter-btn').forEach(btn => {
        const isActive = btn.dataset.filter === durasi;
        btn.classList.toggle('active', isActive);
        if (!isActive) {
            btn.style.borderColor = '#C4BAA8';
            btn.style.color = '#8A7A60';
        } else {
            btn.style.borderColor = '';
            btn.style.color = '';
        }
    });
    document.querySelectorAll('.paket-card').forEach(card => {
        card.style.display = (durasi === 'all' || card.dataset.durasi === durasi) ? '' : 'none';
    });
}
const reveals = document.querySelectorAll('.reveal');
const obs = new IntersectionObserver(entries => {
    entries.forEach((e,i) => {
        if (e.isIntersecting) {
            setTimeout(() => e.target.classList.add('visible'), i * 80);
            obs.unobserve(e.target);
        }
    });
}, { threshold: 0.08 });
reveals.forEach(el => obs.observe(el));
</script>
@endpush