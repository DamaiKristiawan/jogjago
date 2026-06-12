@extends('layouts.app')
@section('title', 'Booking ' . $paket->nama . ' — JogJAGO Travel')

@push('styles')
<style>
    .step-done  { background:#0284C7; color:white; border-color:#0284C7; }
    .step-active{ background:#0284C7; color:white; border-color:#0284C7; }
    .step-idle  { background:white;   color:#94A3B8; border-color:#E2E8F0; }

    .booking-input {
        width:100%; border:2px solid #E2E8F0; border-radius:0.75rem;
        padding:0.75rem 1rem; font-family:'Poppins',sans-serif;
        font-size:0.875rem; color:#1E293B;
        transition:border-color .2s, box-shadow .2s; outline:none;
        background:#F8FAFC;
    }
    .booking-input:focus {
        border-color:#0284C7; background:white;
        box-shadow:0 0 0 4px rgba(2,132,199,0.1);
    }
    .booking-input::placeholder { color:#94A3B8; }

    .price-animate { transition:all 0.3s ease; }
</style>
@endpush

@section('content')

{{-- HEADER --}}
<section class="bg-primary pt-28 pb-12 relative overflow-hidden">
    <div class="absolute inset-0 opacity-10"
         style="background-image:repeating-linear-gradient(45deg,#fff 0,#fff 1px,transparent 0,transparent 50%);background-size:30px 30px"></div>
    <div class="relative z-10 max-w-5xl mx-auto px-6">
        <div class="flex items-center gap-2 text-xs font-semibold mb-4 tracking-widest"
             style="color:rgba(255,255,255,0.45)">
            <a href="{{ route('paket.index') }}" class="hover:text-white transition uppercase">Paket Wisata</a>
            <span>/</span>
            <span class="text-white uppercase">{{ $paket->nama }}</span>
            <span>/</span>
            <span style="color:rgba(255,255,255,0.7)" class="uppercase">Booking</span>
        </div>
        <h1 class="text-white font-bold text-3xl md:text-4xl">Formulir Pemesanan</h1>
        <p class="text-sm mt-2 font-semibold tracking-widest uppercase"
           style="color:#F97316">{{ $paket->nama }} · {{ $paket->durasi }}</p>
    </div>
</section>

{{-- STEP INDICATOR --}}
<div class="bg-white border-b border-slate-200 sticky top-16 z-30">
    <div class="max-w-5xl mx-auto px-6 py-4">
        <div class="flex items-center">
            @foreach([['1','Pesan',true],['2','Konfirmasi',false],['3','Selesai',false]] as [$n,$label,$active])
            <div class="flex items-center gap-2 {{ $loop->last ? '' : 'flex-1' }}">
                <div class="w-8 h-8 rounded-full border-2 flex items-center justify-center text-xs font-bold flex-shrink-0
                            {{ $active ? 'step-active' : 'step-idle' }}">
                    {{ $n }}
                </div>
                <span class="text-xs font-bold tracking-widest uppercase hidden sm:block
                             {{ $active ? 'text-primary' : 'text-slate-300' }}">
                    {{ $label }}
                </span>
            </div>
            @if(!$loop->last)
            <div class="flex-1 h-0.5 mx-3 {{ $loop->index === 0 ? 'bg-slate-200' : 'bg-slate-100' }}"></div>
            @endif
            @endforeach
        </div>
    </div>
</div>

{{-- FORM --}}
<section class="py-12" style="background:#F8FAFC">
    <div class="max-w-5xl mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-8">

            {{-- Form Kiri --}}
            <div class="lg:col-span-3">
                <form action="{{ route('booking.store', $paket->id) }}" method="POST">
                    @csrf

                    {{-- Data Diri --}}
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 mb-5">
                        <h2 class="font-bold text-slate-800 mb-5 flex items-center gap-2">
                            <div class="w-7 h-7 rounded-lg flex items-center justify-center"
                                 style="background:#DBEAFE">
                                <i class="fas fa-user text-xs text-primary"></i>
                            </div>
                            Data Pemesan
                        </h2>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-500 mb-1.5 uppercase tracking-wider">
                                    Nama Lengkap <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="nama" value="{{ old('nama') }}"
                                       class="booking-input" placeholder="Nama lengkap sesuai KTP">
                                @error('nama')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-500 mb-1.5 uppercase tracking-wider">
                                    No. WhatsApp <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm font-semibold">+62</span>
                                    <input type="text" name="no_hp" value="{{ old('no_hp') }}"
                                           class="booking-input pl-14" placeholder="8xx xxxx xxxx">
                                </div>
                                @error('no_hp')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-500 mb-1.5 uppercase tracking-wider">
                                    Email <span class="text-red-500">*</span>
                                </label>
                                <input type="email" name="email" value="{{ old('email') }}"
                                       class="booking-input" placeholder="email@contoh.com">
                                @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </div>

                    {{-- Detail Wisata --}}
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 mb-5">
                        <h2 class="font-bold text-slate-800 mb-5 flex items-center gap-2">
                            <div class="w-7 h-7 rounded-lg flex items-center justify-center"
                                 style="background:#DBEAFE">
                                <i class="fas fa-calendar-alt text-xs text-primary"></i>
                            </div>
                            Detail Wisata
                        </h2>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-500 mb-1.5 uppercase tracking-wider">
                                    Tanggal Wisata <span class="text-red-500">*</span>
                                </label>
                                <input type="date" name="tanggal_wisata"
                                       value="{{ old('tanggal_wisata') }}"
                                       min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                       class="booking-input">
                                @error('tanggal_wisata')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-500 mb-1.5 uppercase tracking-wider">
                                    Jumlah Peserta <span class="text-red-500">*</span>
                                </label>
                                <input type="number" name="jumlah_orang" id="jumlahOrang"
                                       value="{{ old('jumlah_orang', 2) }}"
                                       min="2" max="50"
                                       class="booking-input"
                                       oninput="hitungHarga(this.value)">
                                <p class="text-xs text-slate-400 mt-1">Minimal 2 orang per pemesanan</p>
                                @error('jumlah_orang')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-500 mb-1.5 uppercase tracking-wider">
                                    Catatan Tambahan
                                </label>
                                <textarea name="catatan" rows="3"
                                          class="booking-input resize-none"
                                          placeholder="Kebutuhan khusus, alergi, dll (opsional)">{{ old('catatan') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <button type="submit"
                            class="w-full py-4 rounded-full font-bold text-white text-sm tracking-wider uppercase transition hover:-translate-y-0.5"
                            style="background:#F97316;box-shadow:0 8px 20px rgba(249,115,22,0.35)">
                        Lanjut ke Pembayaran <i class="fas fa-arrow-right ml-2"></i>
                    </button>
                </form>
            </div>

            {{-- Ringkasan Kanan --}}
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden sticky top-28">

                    <div class="p-5 bg-primary">
                        <p class="text-xs font-bold tracking-widest uppercase mb-1"
                           style="color:rgba(255,255,255,0.5)">Paket Dipilih</p>
                        <h3 class="font-bold text-white text-lg">{{ $paket->nama }}</h3>
                        <span class="inline-block mt-1 text-xs font-semibold px-3 py-1 rounded-full"
                              style="background:rgba(249,115,22,0.2);color:#F97316">
                            {{ $paket->durasi }}
                        </span>
                    </div>

                    <div class="p-5">
                        {{-- Destinasi --}}
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Destinasi</p>
                        <ul class="space-y-1 mb-4">
                            @foreach($paket->destinasi as $d)
                            <li class="flex items-center gap-2 text-xs text-slate-600">
                                <i class="fas fa-circle text-accent" style="font-size:4px"></i> {{ $d }}
                            </li>
                            @endforeach
                        </ul>

                        {{-- Include --}}
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Include</p>
                        <ul class="space-y-1 mb-5">
                            @foreach(array_slice($paket->termasuk, 0, 4) as $t)
                            <li class="flex items-center gap-2 text-xs text-slate-600">
                                <i class="fas fa-check text-green-500" style="font-size:10px"></i> {{ $t }}
                            </li>
                            @endforeach
                        </ul>

                        {{-- Kalkulasi Harga --}}
                        <div class="p-4 rounded-xl price-animate" style="background:#FFF7ED;border:1.5px solid #FED7AA">
                            <div class="flex justify-between text-xs mb-1.5">
                                <span class="text-slate-500">Harga/orang</span>
                                <span class="font-bold text-slate-700" id="hargaPerOrang">—</span>
                            </div>
                            <div class="flex justify-between text-xs mb-3">
                                <span class="text-slate-500">Peserta</span>
                                <span class="font-bold text-slate-700" id="jumlahDisplay">2 orang</span>
                            </div>
                            <div class="flex justify-between items-baseline pt-3 border-t border-orange-200">
                                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total</span>
                                <span class="font-bold text-xl text-accent" id="totalHarga">—</span>
                            </div>
                            <p class="text-xs text-slate-400 mt-1">*estimasi, dikonfirmasi admin</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    var hargaData = {};
    @foreach($paket->hargaPaket as $harga)
        hargaData[{{ $harga->jumlah_orang }}] = {{ $harga->harga_per_orang }};
    @endforeach

    function hitungHarga(jumlah) {
        jumlah = parseInt(jumlah) || 0;
        document.getElementById('jumlahDisplay').textContent = jumlah + ' orang';

        if (jumlah < 1) {
            document.getElementById('hargaPerOrang').textContent = '—';
            document.getElementById('totalHarga').textContent = '—';
            return;
        }

        var keys = Object.keys(hargaData).map(Number).sort(function(a,b){ return a-b; });
        var hpo = hargaData[keys[0]];
        for (var i = 0; i < keys.length; i++) {
            if (jumlah >= keys[i]) hpo = hargaData[keys[i]];
        }

        function fmt(n) {
            return 'Rp ' + n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        document.getElementById('hargaPerOrang').textContent = fmt(hpo);
        document.getElementById('totalHarga').textContent    = fmt(hpo * jumlah);
    }

    hitungHarga(document.getElementById('jumlahOrang').value);
</script>
@endpush