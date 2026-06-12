@extends('layouts.app')
@section('title', 'JogJAGO Travel — Ahlinya Wisata Yogyakarta')

@section('content')

{{-- HERO SECTION --}}
<section class="bg-primary relative py-16 md:py-32 overflow-hidden text-white">
    <div class="absolute inset-0 opacity-10"
         style="background-image:repeating-linear-gradient(45deg,#ffffff 0,#ffffff 1px,transparent 0,transparent 50%);background-size:30px 30px"></div>

    <div class="relative z-10 max-w-4xl mx-auto px-5 text-center">
        <p class="text-accent font-bold tracking-[0.2em] text-xs md:text-sm mb-4">EKSPLORASI TANPA BATAS</p>
        <h1 class="font-display font-bold leading-tight mb-6 text-3xl sm:text-4xl md:text-6xl">
            Temukan Keajaiban <br class="hidden sm:inline"> Yogyakarta Bersama Kami
        </h1>
        <p class="text-blue-100 mb-8 text-base md:text-xl font-light max-w-2xl mx-auto">
            Perjalanan eksklusif, armada nyaman, dan kenangan tak terlupakan bersama JogJAGO.
        </p>
        <a href="#paket-pilihan"
           class="bg-accent text-white px-6 py-3.5 md:px-8 md:py-4 rounded-full text-sm md:text-base font-bold tracking-wider inline-block shadow-lg hover:bg-orange-600 transition-colors duration-300">
            LIHAT PILIHAN PAKET <i class="fas fa-arrow-down ml-2"></i>
        </a>
    </div>
</section>

{{-- CDN Swiper CSS --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

{{-- ═══════ STYLES ═══════ --}}
<style>
    /* Paksa modal di atas Swiper */
    #modalBooking, #modalPesanan {
        z-index: 99999 !important;
        position: fixed !important;
    }

    .swiper-wrapper  { z-index: auto !important; }
    .swiper-pagination { z-index: 10 !important; }

    .swiper {
        width: 100%;
        padding-top: 20px;
        padding-bottom: 60px;
        z-index: auto !important;
    }

    .swiper-slide {
        width: 85%;
        max-width: 950px;
        height: auto;
        opacity: 0.35;
        transition: opacity 0.3s ease, transform 0.3s ease;
        z-index: auto !important;
    }
    .swiper-slide-active { opacity: 1; }

    .swiper-button-next, .swiper-button-prev {
        color: #0f172a !important;
        background: rgba(255,255,255,0.95);
        width: 45px !important;
        height: 45px !important;
        border-radius: 50%;
        box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
        z-index: 10 !important;
    }
    .swiper-button-next:after, .swiper-button-prev:after {
        font-size: 16px !important;
        font-weight: bold;
    }
    @media (max-width: 768px) {
        .swiper-button-next, .swiper-button-prev { display: none !important; }
    }
    .swiper-pagination-bullet-active { background: #ea580c !important; }

    @keyframes slideUp {
        from { opacity:0; transform:translateY(30px); }
        to   { opacity:1; transform:translateY(0); }
    }

    .modal-input {
        width:100%;
        border:2px solid #E2E8F0;
        border-radius:0.75rem;
        padding:0.7rem 1rem;
        font-family:'Poppins',sans-serif;
        font-size:0.875rem;
        color:#1E293B;
        transition:border-color .2s, box-shadow .2s;
        outline:none;
        background:#F8FAFC;
    }
    .modal-input:focus {
        border-color:#0284C7;
        background:white;
        box-shadow:0 0 0 3px rgba(2,132,199,0.1);
    }
    .modal-input::placeholder { color:#94A3B8; }

    /* Styling khusus untuk select jumlah orang */
    #mJumlah option {
        font-weight: 600;
        padding: 4px;
    }
    .jumlah-info-box {
        background: linear-gradient(135deg, #EFF6FF, #F0FDF4);
        border: 1.5px solid #BFDBFE;
        border-radius: 0.75rem;
        padding: 0.75rem 1rem;
        font-size: 0.8rem;
        color: #1e40af;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-top: 0.4rem;
    }
</style>

{{-- ═══════ SECTION PAKET ═══════ --}}
<section id="paket-pilihan" class="py-16 md:py-20 bg-slate-50 overflow-hidden relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 relative">

        <div class="text-center mb-6 md:mb-10">
            <span class="text-accent font-bold text-xs md:text-sm tracking-widest uppercase block mb-2">Glory Transport Jogja</span>
            <h2 class="text-2xl md:text-4xl font-bold text-gray-900 mb-4">Pilihan Paket Wisata 1 Hari</h2>
            <div class="h-1 w-16 bg-accent mx-auto mb-4"></div>
            <div class="inline-flex items-center justify-center gap-2 bg-white px-4 py-2 rounded-full shadow-sm border border-gray-200 text-gray-500 text-xs sm:text-sm mt-2">
                <i class="fas fa-hand-pointer text-accent animate-bounce"></i>
                <span>Usap / Geser layar untuk melihat paket lain</span>
            </div>
        </div>

        <div class="swiper mySwiper px-2">
            <div class="swiper-wrapper">
                @forelse($pakets as $paket)
                @php
                    $temaWarna = [
                        ['background:linear-gradient(135deg,#0f172a 0%,#1e3a5f 100%)', 'border-blue-400',   'text-blue-200',   'text-orange-400'],
                        ['background:linear-gradient(135deg,#134e1a 0%,#166534 100%)', 'border-green-400',  'text-green-200',  'text-yellow-300'],
                        ['background:linear-gradient(135deg,#4c1d95 0%,#6d28d9 100%)', 'border-purple-400', 'text-purple-200', 'text-pink-300'  ],
                        ['background:linear-gradient(135deg,#7c2d12 0%,#c2410c 100%)', 'border-orange-400', 'text-orange-200', 'text-yellow-300'],
                        ['background:linear-gradient(135deg,#0e7490 0%,#0284c7 100%)', 'border-cyan-400',   'text-cyan-200',   'text-orange-300'],
                        ['background:linear-gradient(135deg,#881337 0%,#be123c 100%)', 'border-rose-400',   'text-rose-200',   'text-yellow-300'],
                    ];
                    $tema = $temaWarna[$loop->index % count($temaWarna)];

                    // Encode harga paket sebagai JSON: { jumlah_orang: harga_per_orang, ... }
                    $hargaJson = $paket->hargaPaket
                        ->pluck('harga_per_orang', 'jumlah_orang')
                        ->toJson();

                    // Daftar jumlah orang tersedia (urut ascending)
                    $jumlahList = $paket->hargaPaket
                        ->sortBy('jumlah_orang')
                        ->pluck('jumlah_orang');
                @endphp
                <div class="swiper-slide rounded-2xl shadow-xl overflow-hidden bg-white border border-gray-100">
                    <div class="grid grid-cols-1 lg:grid-cols-4 h-full">

                        {{-- Foto --}}
                        <div class="h-64 sm:h-72 lg:h-full flex items-center justify-center bg-slate-100 p-4">
                            @if($paket->foto)
                                <img src="{{ asset('storage/' . $paket->foto) }}"
                                     alt="{{ $paket->nama }}"
                                     class="max-w-full max-h-full rounded-xl object-contain shadow-md">
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <i class="fas fa-mountain text-6xl text-slate-300"></i>
                                </div>
                            @endif
                        </div>

                        {{-- Info & Destinasi --}}
                        <div class="p-5 sm:p-6 lg:p-8 lg:col-span-2 flex flex-col justify-between border-t lg:border-t-0 border-gray-100">
                            <div>
                                <div class="flex flex-col sm:flex-row justify-between items-start gap-3 mb-6 border-b border-gray-100 pb-6">
                                    <div>
                                        <h3 class="text-xl sm:text-2xl font-bold text-gray-900 mb-1.5">{{ $paket->nama }}</h3>
                                        <p class="text-sm text-gray-500">{{ $paket->deskripsi }}</p>
                                    </div>
                                    <span class="bg-blue-50 text-blue-600 text-xs font-bold px-3 py-1 rounded-full border border-blue-200 whitespace-nowrap">
                                        {{ strtoupper($paket->durasi) }}
                                    </span>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                    <div>
                                        <h4 class="font-bold text-gray-900 mb-3 flex items-center gap-2 text-sm">
                                            <i class="fas fa-map-marked-alt text-blue-600"></i> Destinasi Wisata
                                        </h4>
                                        <ul class="space-y-2.5 text-sm text-gray-600">
                                            @foreach($paket->destinasi as $dest)
                                            <li><i class="fas fa-check-circle text-green-500 mr-2"></i>{{ $dest }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-gray-900 mb-3 flex items-center gap-2 text-sm">
                                            <i class="fas fa-star text-blue-600"></i> Termasuk Layanan
                                        </h4>
                                        <ul class="space-y-2.5 text-sm text-gray-600">
                                            @foreach($paket->termasuk as $item)
                                            <li><i class="fas fa-check text-blue-500 mr-2"></i>{{ $item }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-6 p-3 bg-orange-50 text-accent text-xs rounded border border-orange-100 flex items-start gap-2 font-medium">
                                <i class="fas fa-info-circle shrink-0 mt-0.5"></i>
                                <span><b>Gratis penjemputan</b> untuk seluruh area dalam Kota Yogyakarta. Luar kota dikenakan biaya tambahan sesuai jarak (per KM).</span>
                            </div>
                        </div>

                        {{-- Kolom Harga --}}
                        <div class="p-5 sm:p-6 lg:p-8 text-white flex flex-col justify-center relative overflow-hidden"
                             style="{{ $tema[0] }}">
                            <div class="absolute -right-10 -top-10 text-white opacity-5 text-9xl">
                                <i class="fas fa-tags"></i>
                            </div>
                            <h4 class="text-lg font-bold mb-4 border-b pb-3 relative z-10 {{ $tema[1] }} {{ $tema[3] }}">
                                Harga Rombongan
                            </h4>
                            <ul class="space-y-2 text-sm flex-grow font-mono relative z-10">
                                @foreach($paket->hargaPaket->sortBy('jumlah_orang') as $harga)
                                <li class="flex justify-between border-b border-dashed pb-1 last:border-0 last:pb-0 {{ $tema[1] }}">
                                    <span>{{ $harga->jumlah_orang }} Orang</span>
                                    <span>
                                        Rp {{ number_format($harga->harga_per_orang, 0, ',', '.') }}
                                        <span class="text-xs {{ $tema[2] }}">/pax</span>
                                    </span>
                                </li>
                                @endforeach
                            </ul>

                            <button
                                onclick="bukaModalBooking(
                                    {{ $paket->id }},
                                    '{{ addslashes($paket->nama) }}',
                                    '{{ addslashes($hargaJson) }}',
                                    {{ json_encode($jumlahList->values()->all()) }}
                                )"
                                class="mt-6 w-full bg-accent text-white py-3 rounded-xl text-sm font-bold tracking-widest hover:bg-orange-600 transition">
                                <i class="fas fa-calendar-check mr-2"></i>PESAN SEKARANG
                            </button>
                        </div>

                    </div>
                </div>
                @empty
                <div class="swiper-slide">
                    <div class="bg-white rounded-2xl p-16 text-center text-gray-400">
                        <i class="fas fa-map text-5xl mb-4 opacity-30"></i>
                        <p class="font-bold text-lg">Belum ada paket tersedia</p>
                        <p class="text-sm mt-1">Silakan tambahkan paket melalui panel admin.</p>
                    </div>
                </div>
                @endforelse
            </div>

            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>


{{-- ═══════ MODAL PESANAN LAMA (WhatsApp) ═══════ --}}
<div id="modalPesanan" class="fixed inset-0 z-[100] hidden items-center justify-center bg-black/60 p-4 backdrop-blur-sm transition-opacity">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden max-h-[90vh] flex flex-col">

        <div class="p-5 bg-primary text-white flex justify-between items-center">
            <h3 class="font-bold text-lg">Formulir Pesanan</h3>
            <button onclick="tutupFormPesanan()" class="text-white hover:text-orange-400 text-2xl leading-none">&times;</button>
        </div>

        <div class="p-6 overflow-y-auto">
            <p id="teksNamaPaket" class="text-sm font-bold text-accent mb-4 border-b pb-2"></p>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">Nama Pemesan</label>
                    <input type="text" id="inputNama" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:border-accent focus:ring-1 focus:ring-accent outline-none">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1">Jumlah Orang</label>
                        <input type="number" id="inputPeserta" min="1" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none" placeholder="Mis: 4">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1">Tanggal Trip</label>
                        <input type="date" id="inputTanggal" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">Lokasi Penjemputan</label>
                    <select id="inputLokasi" onchange="cekPeta()" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none bg-white">
                        <option value="Bandara YIA">Bandara YIA (Gratis)</option>
                        <option value="Stasiun Tugu">Stasiun Tugu (Gratis)</option>
                        <option value="Area Malioboro">Area Malioboro (Gratis)</option>
                        <option value="Alamat Lain">Alamat Lain / Luar Kota (+ Biaya)</option>
                    </select>
                </div>

                <div id="wadahPeta" class="hidden">
                    <p class="text-xs text-orange-600 font-semibold mb-1">
                        <i class="fas fa-info-circle"></i> Geser pin merah ke lokasi penjemputan Anda:
                    </p>
                    <div id="mapPickup" class="h-48 w-full rounded-lg border border-gray-300 z-0"></div>

                    <div id="indikatorLokasi" class="mt-2 hidden">
                        <div id="badgeDalamKota" class="hidden items-center gap-2 px-3 py-2 bg-green-50 border border-green-200 rounded-lg text-xs font-bold text-green-700">
                            <span class="w-2.5 h-2.5 rounded-full bg-green-500 animate-pulse inline-block"></span>
                            Dalam Kota (Include Paket)
                        </div>
                        <div id="badgeLuarKota" class="hidden items-center gap-2 px-3 py-2 bg-red-50 border border-red-200 rounded-lg text-xs font-bold text-red-600">
                            <span class="w-2.5 h-2.5 rounded-full bg-red-500 animate-pulse inline-block"></span>
                            Luar Kota (Dihitung per KM)
                        </div>
                    </div>

                    <div id="infoBiaya" class="mt-2 p-2.5 bg-gray-50 border rounded-lg text-sm hidden">
                        <p>Jarak Estimasi: <span id="teksJarak" class="font-bold">0</span> KM</p>
                        <p class="text-accent font-bold mt-1">Tambahan Biaya: Rp <span id="teksBiaya">0</span></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="p-5 border-t bg-gray-50">
            <button onclick="kirimKeWhatsApp()" class="w-full bg-[#25D366] hover:bg-[#20ba5a] text-white font-bold py-3 rounded-xl shadow-lg transition">
                <i class="fab fa-whatsapp mr-1"></i> KIRIM PESANAN KE ADMIN
            </button>
        </div>
    </div>
</div>


{{-- ═══════ MODAL BOOKING UTAMA ═══════ --}}
<div id="modalBooking"
     class="fixed inset-0 hidden items-center justify-center p-4"
     style="z-index:99999;background:rgba(11,19,43,0.75);backdrop-filter:blur(4px)">

    <div class="bg-white w-full max-w-lg rounded-2xl shadow-2xl overflow-hidden max-h-[90vh] flex flex-col"
         style="animation:slideUp 0.3s ease">

        {{-- Header --}}
        <div class="bg-primary px-6 py-4 flex items-center justify-between flex-shrink-0">
            <div>
                <p class="text-white font-bold" id="modalTitle">Formulir Pemesanan</p>
                <p class="text-xs font-semibold tracking-widest uppercase mt-0.5" id="modalSubtitle" style="color:#F97316"></p>
            </div>
            <div class="flex items-center gap-2 mr-4">
                <div id="dot1" class="w-2 h-2 rounded-full bg-accent"></div>
                <div class="w-6 h-0.5 bg-white/20"></div>
                <div id="dot2" class="w-2 h-2 rounded-full bg-white/20"></div>
                <div class="w-6 h-0.5 bg-white/20"></div>
                <div id="dot3" class="w-2 h-2 rounded-full bg-white/20"></div>
            </div>
        </div>

        {{-- Body --}}
        <div class="overflow-y-auto flex-1">

            {{-- Step 1 --}}
            <div id="step1" class="p-6">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-4">Step 1 dari 2 — Data Pemesan</p>

                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="mNama" class="modal-input" placeholder="Nama lengkap sesuai KTP">
                        <p class="text-red-500 text-xs mt-1 hidden" id="errNama">Nama wajib diisi</p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">
                            No. WhatsApp <span class="text-red-500">*</span>
                        </label>
                        <div class="flex items-center border-2 border-slate-200 rounded-xl overflow-hidden focus-within:border-blue-500" style="background:#F8FAFC">
                            <span class="px-3 text-slate-400 text-sm font-bold border-r border-slate-200 py-3 bg-slate-100 flex-shrink-0">+62</span>
                            <input type="text" id="mHp" placeholder="8xx xxxx xxxx"
                                   style="border:none;outline:none;background:transparent;padding:0.7rem 1rem;font-size:0.875rem;color:#1E293B;width:100%;font-family:'Poppins',sans-serif;">
                        </div>
                        <p class="text-red-500 text-xs mt-1 hidden" id="errHp">No. WhatsApp wajib diisi</p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">
                            Email <span class="text-red-500">*</span>
                        </label>
                        <input type="email" id="mEmail" class="modal-input" placeholder="email@contoh.com">
                        <p class="text-red-500 text-xs mt-1 hidden" id="errEmail">Email wajib diisi</p>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">
                                Tanggal Wisata <span class="text-red-500">*</span>
                            </label>
                            <input type="date" id="mTanggal"
                                   min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                   class="modal-input">
                            <p class="text-red-500 text-xs mt-1 hidden" id="errTanggal">Tanggal wajib diisi</p>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">
                                Jumlah Peserta <span class="text-red-500">*</span>
                            </label>
                            {{--
                                Dropdown ini diisi secara dinamis oleh JavaScript
                                saat modal dibuka (fungsi bukaModalBooking),
                                sesuai dengan data hargaPaket masing-masing paket.
                            --}}
                            <select id="mJumlah" class="modal-input bg-white" onchange="hitungHargaModal(this.value)">
                                <option value="">-- Pilih Jumlah --</option>
                            </select>
                            <p class="text-red-500 text-xs mt-1 hidden" id="errJumlah">Jumlah peserta wajib dipilih</p>
                        </div>
                    </div>

                    {{-- Info harga per orang setelah pilih jumlah --}}
                    <div id="infoHargaPerOrang" class="hidden jumlah-info-box">
                        <i class="fas fa-tag text-blue-400 flex-shrink-0"></i>
                        <span id="teksHargaPerOrang"></span>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Catatan (opsional)</label>
                        <textarea id="mCatatan" rows="2" class="modal-input resize-none" placeholder="Kebutuhan khusus, alergi, dll"></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">
                            Lokasi Penjemputan <span class="text-red-500">*</span>
                        </label>
                        <select id="mLokasi" onchange="cekPetaModal()" class="modal-input bg-white">
                            <option value="Bandara YIA">🛫 Bandara YIA (Gratis)</option>
                            <option value="Stasiun Tugu">🚂 Stasiun Tugu (Gratis)</option>
                            <option value="Area Malioboro">🏙️ Area Malioboro (Gratis)</option>
                            <option value="Alamat Lain">📍 Alamat Lain / Luar Kota (+ Biaya)</option>
                        </select>
                    </div>

                    {{-- Peta Modal --}}
                    <div id="wadahPetaModal" class="hidden">
                        <p class="text-xs text-orange-600 font-semibold mb-2">
                            <i class="fas fa-info-circle"></i> Geser pin ke lokasi penjemputan kamu:
                        </p>
                        <div id="mapModal" class="w-full rounded-xl border-2 border-slate-200" style="height:200px;z-index:1"></div>

                        <div id="indikatorModal" class="mt-2 hidden">
                            <div id="badgeDalamModal" class="hidden items-center gap-2 px-3 py-2 rounded-xl text-xs font-bold"
                                 style="background:#F0FDF4;border:1.5px solid #86EFAC;color:#166534">
                                <span class="w-2.5 h-2.5 rounded-full bg-green-500 animate-pulse inline-block"></span>
                                Dalam Kota — Gratis Penjemputan
                            </div>
                            <div id="badgeLuarModal" class="hidden items-center gap-2 px-3 py-2 rounded-xl text-xs font-bold"
                                 style="background:#FEF2F2;border:1.5px solid #FECACA;color:#DC2626">
                                <span class="w-2.5 h-2.5 rounded-full bg-red-500 animate-pulse inline-block"></span>
                                Luar Kota — Dihitung per KM
                            </div>
                        </div>

                        <div id="infoBiayaModal" class="hidden mt-2 p-3 rounded-xl text-xs"
                             style="background:#FFF7ED;border:1.5px solid #FED7AA">
                            <div class="flex justify-between mb-1">
                                <span class="text-slate-500">Jarak dari batas kota</span>
                                <span class="font-bold text-slate-700"><span id="jarakModal">0</span> KM</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-500">Biaya tambahan penjemputan</span>
                                <span class="font-bold text-accent">Rp <span id="biayaModal">0</span></span>
                            </div>
                        </div>
                    </div>

                    {{-- Preview harga total --}}
                    <div class="p-4 rounded-xl" style="background:#FFF7ED;border:1.5px solid #FED7AA">
                        <div class="flex justify-between items-center">
                            <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Pembayaran</span>
                            <span class="font-bold text-lg text-accent" id="mTotalHarga">—</span>
                        </div>
                        <div id="rinciHarga" class="hidden mt-2 pt-2 border-t border-orange-100 space-y-1">
                            <div class="flex justify-between text-xs text-slate-500">
                                <span id="rinciPaket">Harga paket</span>
                                <span id="rinciHargaPaket">—</span>
                            </div>
                            <div id="rinciJemputRow" class="hidden flex justify-between text-xs text-orange-500 font-semibold">
                                <span>+ Biaya penjemputan</span>
                                <span id="rinciBiayaJemput">—</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Step 2 --}}
            <div id="step2" class="p-6 hidden">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-4">Step 2 dari 2 — Pembayaran</p>

                <div class="p-4 rounded-xl mb-4" style="background:#F8FAFC;border:1px solid #E2E8F0">
                    <div class="grid grid-cols-2 gap-x-4 gap-y-1.5 text-xs">
                        <span class="text-slate-400 font-semibold uppercase tracking-wider">Paket</span>
                        <span class="font-semibold text-slate-700" id="ringkasanPaket">—</span>
                        <span class="text-slate-400 font-semibold uppercase tracking-wider">Peserta</span>
                        <span class="font-semibold text-slate-700" id="ringkasanPeserta">—</span>
                        <span class="text-slate-400 font-semibold uppercase tracking-wider">Tanggal</span>
                        <span class="font-semibold text-slate-700" id="ringkasanTanggal">—</span>
                        <span class="text-slate-400 font-semibold uppercase tracking-wider">Harga/Orang</span>
                        <span class="font-semibold text-slate-700" id="ringkasanHargaPax">—</span>
                    </div>
                    <div class="flex justify-between items-center mt-3 pt-3 border-t border-slate-100">
                        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total</span>
                        <span class="font-bold text-xl text-accent" id="ringkasanTotal">—</span>
                    </div>
                </div>

                {{-- Rekening --}}
                <div class="rounded-xl p-4 mb-4 bg-primary">
                    <p class="text-xs font-bold uppercase tracking-widest mb-3" style="color:rgba(255,255,255,0.5)">Transfer ke Rekening</p>
                    <div class="space-y-2">
                        @foreach([['Bank BCA','1234567890'],['Bank BRI','0987654321']] as [$bank,$norek])
                        <div class="flex items-center justify-between p-3 rounded-lg"
                             style="background:rgba(255,255,255,0.07);border:1px solid rgba(255,255,255,0.1)">
                            <div>
                                <p class="text-xs" style="color:rgba(255,255,255,0.4)">{{ $bank }}</p>
                                <p class="font-mono font-bold text-white tracking-wider">{{ $norek }}</p>
                            </div>
                            <button type="button" onclick="salin('{{ $norek }}', this)"
                                    class="text-xs font-bold px-3 py-1.5 rounded-lg transition"
                                    style="border:1px solid rgba(249,115,22,0.4);color:#F97316">
                                Salin
                            </button>
                        </div>
                        @endforeach
                    </div>
                    <div class="flex justify-between items-center mt-3 p-3 rounded-lg"
                         style="background:rgba(249,115,22,0.1);border:1px solid rgba(249,115,22,0.3)">
                        <span class="text-xs font-bold" style="color:rgba(249,115,22,0.8)">Nominal Transfer</span>
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-accent" id="nominalTransfer">—</span>
                            <button type="button" onclick="salin(nominalRaw, this)"
                                    class="text-xs font-bold px-2 py-1 rounded-lg transition"
                                    style="border:1px solid rgba(249,115,22,0.4);color:#F97316">
                                Salin
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Upload Bukti --}}
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">
                        Upload Bukti Transfer <span class="text-red-500">*</span>
                    </p>
                    <div id="uploadZoneModal"
                         class="border-2 border-dashed border-slate-200 rounded-xl p-6 text-center cursor-pointer hover:border-primary hover:bg-blue-50 transition"
                         onclick="document.getElementById('mFileBukti').click()">
                        <div id="uploadPlaceholderModal">
                            <i class="fas fa-cloud-upload-alt text-2xl text-slate-300 mb-2"></i>
                            <p class="text-sm font-semibold text-slate-500">Klik untuk upload</p>
                            <p class="text-xs text-slate-300 mt-1">JPG, PNG, PDF · Maks 2MB</p>
                        </div>
                        <div id="uploadPreviewModal" class="hidden">
                            <img id="previewImgModal" src="" class="max-h-28 mx-auto rounded-lg mb-2">
                            <p class="text-xs font-bold text-primary" id="namaFileModal"></p>
                        </div>
                    </div>
                    <input type="file" id="mFileBukti" accept=".jpg,.jpeg,.png,.pdf"
                           class="hidden" onchange="handleFileModal(this.files[0])">
                    <p class="text-red-500 text-xs mt-1 hidden" id="errBukti">Bukti transfer wajib diupload</p>
                </div>
            </div>

        </div>

        {{-- Footer --}}
        <div class="px-6 py-4 border-t border-slate-100 flex-shrink-0" style="background:#F8FAFC">
            <div id="footerStep1">
                <button onclick="lanjutStep2()"
                        class="w-full py-3 rounded-full font-bold text-white text-sm tracking-wider uppercase transition hover:-translate-y-0.5"
                        style="background:#F97316;box-shadow:0 4px 12px rgba(249,115,22,0.3)">
                    Lanjut ke Pembayaran <i class="fas fa-arrow-right ml-2"></i>
                </button>
            </div>
            <div id="footerStep2" class="hidden space-y-2">
                <button onclick="submitBookingModal()"
                        class="w-full py-3 rounded-full font-bold text-white text-sm tracking-wider uppercase transition hover:-translate-y-0.5"
                        style="background:#0284C7;box-shadow:0 4px 12px rgba(2,132,199,0.3)"
                        id="btnSubmitModal">
                    <i class="fas fa-paper-plane mr-2"></i> Kirim Pesanan
                </button>
                <button onclick="kembaliStep1()"
                        class="w-full py-2 rounded-full font-semibold text-slate-500 text-xs tracking-wider uppercase transition hover:text-slate-700">
                    <i class="fas fa-arrow-left mr-1"></i> Kembali
                </button>
            </div>
            <div class="flex justify-center pt-3">
                <button type="button" onclick="tutupModal()"
                        class="flex h-10 w-10 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-500 shadow-sm transition hover:bg-slate-50 hover:text-slate-700"
                        aria-label="Tutup form">
                    <i class="fas fa-times text-sm"></i>
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Form hidden untuk submit Laravel --}}
<form id="formBookingHidden" method="POST" enctype="multipart/form-data" style="display:none">
    @csrf
    <input type="hidden" name="nama"           id="fNama">
    <input type="hidden" name="no_hp"          id="fHp">
    <input type="hidden" name="email"          id="fEmail">
    <input type="hidden" name="tanggal_wisata" id="fTanggal">
    <input type="hidden" name="jumlah_orang"   id="fJumlah">
    <input type="hidden" name="catatan"        id="fCatatan">
</form>


{{-- ═══════════════════════════════════════════════════
     SEMUA SCRIPT DI BAWAH INI — SETELAH SEMUA HTML
════════════════════════════════════════════════════ --}}

{{-- 1. CDN Swiper JS --}}
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

{{-- 2. Inisialisasi Swiper --}}
<script>
    var swiper = new Swiper(".mySwiper", {
        effect: "coverflow",
        grabCursor: true,
        centeredSlides: true,
        slidesPerView: "auto",
        initialSlide: 0,
        simulateTouch: true,
        touchRatio: 1,
        touchAngle: 45,
        longSwipes: true,
        coverflowEffect: {
            rotate: 15,
            stretch: -15,
            depth: 150,
            modifier: 1,
            slideShadows: true,
        },
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
            dynamicBullets: true,
        },
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
    });
</script>

{{-- 3. Variabel & Konstanta Global --}}
<script>
    // ── Konstanta lokasi ──
    var PUSAT_JOGJA   = [-7.7898, 110.3636];
    var TARIF_PER_KM  = 5000;
    var RADIUS_KOTA   = 15; // KM

    // ── State Modal Booking ──
    var modalPaketId        = null;
    var modalPaketNama      = '';
    var modalHargaData      = {};   // { jumlah_orang: harga_per_orang }
    var modalJumlahList     = [];   // array of available jumlah_orang
    var nominalRaw          = 0;    // total nominal TANPA biaya jemput
    var nominalTotal        = 0;    // total nominal DENGAN biaya jemput
    var fileBukti           = null;

    // ── State Peta Modal Booking ──
    var mapModalObj         = null;
    var markerModalObj      = null;
    var statusLokasiModal   = 'dalam';
    var biayaTambahanModal  = 0;
    var alamatKustomModal   = '';

    // ── State Peta Lama (WhatsApp) ──
    var mapLama             = null;
    var markerLama          = null;
    var namaPaketTerpilih   = '';
    var totalBiayaTambahan  = 0;
    var alamatKustom        = '';
    var statusLokasi        = 'dalam';
</script>

{{-- 4. Fungsi Utilitas --}}
<script>
    function fmt(n) {
        return n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function hitungJarakKm(lat1, lng1, lat2, lng2) {
        var R    = 6371;
        var dLat = (lat2 - lat1) * Math.PI / 180;
        var dLng = (lng2 - lng1) * Math.PI / 180;
        var a    = Math.sin(dLat/2) * Math.sin(dLat/2)
                 + Math.cos(lat1 * Math.PI/180) * Math.cos(lat2 * Math.PI/180)
                 * Math.sin(dLng/2) * Math.sin(dLng/2);
        return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
    }

    function salin(text, btn) {
        navigator.clipboard.writeText(text.toString()).then(function() {
            var orig = btn.textContent;
            btn.textContent = '✓ Disalin';
            btn.style.color = '#22C55E';
            setTimeout(function() {
                btn.textContent = orig;
                btn.style.color = '#F97316';
            }, 2000);
        });
    }
</script>

{{-- 5. Fungsi Modal Booking Utama --}}
<script>
    /**
     * Buka modal booking.
     *
     * @param {number} paketId
     * @param {string} paketNama
     * @param {string} hargaJson   - JSON string: { "2": 370000, "3": 300000, ... }
     * @param {Array}  jumlahList  - Array angka jumlah orang tersedia, misal [2,3,4,5,6]
     */
    function bukaModalBooking(paketId, paketNama, hargaJson, jumlahList) {
        modalPaketId   = paketId;
        modalPaketNama = paketNama;
        modalJumlahList = jumlahList || [];

        try {
            modalHargaData = JSON.parse(hargaJson);
        } catch(e) {
            modalHargaData = {};
        }

        // Isi ulang dropdown jumlah orang sesuai data paket ini
        var selectJumlah = document.getElementById('mJumlah');
        selectJumlah.innerHTML = '<option value="">-- Pilih Jumlah --</option>';

        modalJumlahList.forEach(function(jml) {
            var hargaPax = modalHargaData[jml];
            var totalHarga = hargaPax * jml;
            var opt = document.createElement('option');
            opt.value = jml;
            // Tampilkan jumlah orang dan harga total langsung di opsi
            opt.textContent = jml + ' Orang — Rp ' + fmt(totalHarga);
            selectJumlah.appendChild(opt);
        });

        // Reset harga & info
        document.getElementById('mTotalHarga').textContent      = '—';
        document.getElementById('infoHargaPerOrang').classList.add('hidden');
        document.getElementById('rinciHarga').classList.add('hidden');
        document.getElementById('rinciJemputRow').classList.add('hidden');
        nominalRaw   = 0;
        nominalTotal = 0;
        biayaTambahanModal = 0;

        document.getElementById('modalSubtitle').textContent = paketNama;
        kembaliStep1();

        var modal = document.getElementById('modalBooking');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function tutupModal() {
        var modal = document.getElementById('modalBooking');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = '';
    }

    /**
     * Hitung harga berdasarkan jumlah orang yang dipilih dari dropdown.
     * Harga diambil TEPAT dari data paket (bukan interpolasi terdekat),
     * karena setiap opsi dropdown sudah correspond dengan data hargaPaket.
     *
     * Jika biaya tambahan penjemputan ada, ditambahkan ke total.
     */
    function hitungHargaModal(jumlah) {
        jumlah = parseInt(jumlah);

        var infoBox     = document.getElementById('infoHargaPerOrang');
        var rinciBox    = document.getElementById('rinciHarga');
        var rinciJemput = document.getElementById('rinciJemputRow');

        if (!jumlah || !modalHargaData[jumlah]) {
            document.getElementById('mTotalHarga').textContent = '—';
            infoBox.classList.add('hidden');
            rinciBox.classList.add('hidden');
            nominalRaw   = 0;
            nominalTotal = 0;
            return;
        }

        var hargaPax   = parseInt(modalHargaData[jumlah]);
        nominalRaw     = hargaPax * jumlah;
        nominalTotal   = nominalRaw + biayaTambahanModal;

        // Info harga per orang
        infoBox.classList.remove('hidden');
        document.getElementById('teksHargaPerOrang').textContent =
            'Rp ' + fmt(hargaPax) + '/orang × ' + jumlah + ' orang = Rp ' + fmt(nominalRaw);

        // Rincian total
        rinciBox.classList.remove('hidden');
        document.getElementById('rinciPaket').textContent      = 'Harga paket (' + jumlah + ' orang)';
        document.getElementById('rinciHargaPaket').textContent = 'Rp ' + fmt(nominalRaw);

        if (biayaTambahanModal > 0) {
            rinciJemput.classList.remove('hidden');
            document.getElementById('rinciBiayaJemput').textContent = '+ Rp ' + fmt(biayaTambahanModal);
        } else {
            rinciJemput.classList.add('hidden');
        }

        document.getElementById('mTotalHarga').textContent = 'Rp ' + fmt(nominalTotal);
    }

    /**
     * Sama seperti hitungHargaModal tapi dipanggil setelah biaya penjemputan
     * diperbarui (saat user geser pin peta). Tidak perlu jumlah sebagai param.
     */
    function perbaruiTotalDenganBiayaJemput() {
        var jumlah = parseInt(document.getElementById('mJumlah').value);
        if (!jumlah) return;
        hitungHargaModal(jumlah);
    }

    function lanjutStep2() {
        var valid   = true;
        var nama    = document.getElementById('mNama').value.trim();
        var hp      = document.getElementById('mHp').value.trim();
        var email   = document.getElementById('mEmail').value.trim();
        var tanggal = document.getElementById('mTanggal').value;
        var jumlah  = parseInt(document.getElementById('mJumlah').value);

        ['errNama','errHp','errEmail','errTanggal','errJumlah'].forEach(function(id) {
            document.getElementById(id).classList.add('hidden');
        });

        if (!nama)    { document.getElementById('errNama').classList.remove('hidden');    valid = false; }
        if (!hp)      { document.getElementById('errHp').classList.remove('hidden');      valid = false; }
        if (!email)   { document.getElementById('errEmail').classList.remove('hidden');   valid = false; }
        if (!tanggal) { document.getElementById('errTanggal').classList.remove('hidden'); valid = false; }
        if (!jumlah || !modalHargaData[jumlah]) {
            document.getElementById('errJumlah').classList.remove('hidden');
            valid = false;
        }

        if (!valid) return;

        var hargaPax = parseInt(modalHargaData[jumlah]);

        // Isi ringkasan step 2
        document.getElementById('ringkasanPaket').textContent    = modalPaketNama;
        document.getElementById('ringkasanPeserta').textContent  = jumlah + ' Orang';
        document.getElementById('ringkasanTanggal').textContent  = tanggal;
        document.getElementById('ringkasanHargaPax').textContent = 'Rp ' + fmt(hargaPax) + '/orang';
        document.getElementById('ringkasanTotal').textContent    = 'Rp ' + fmt(nominalTotal);
        document.getElementById('nominalTransfer').textContent   = 'Rp ' + fmt(nominalTotal);
        // nominalRaw digunakan oleh tombol "Salin" nominal
        nominalRaw = nominalTotal;

        document.getElementById('step1').classList.add('hidden');
        document.getElementById('step2').classList.remove('hidden');
        document.getElementById('footerStep1').classList.add('hidden');
        document.getElementById('footerStep2').classList.remove('hidden');

        document.getElementById('dot1').style.background = 'rgba(255,255,255,0.3)';
        document.getElementById('dot2').style.background = '#F97316';
    }

    function kembaliStep1() {
        document.getElementById('step1').classList.remove('hidden');
        document.getElementById('step2').classList.add('hidden');
        document.getElementById('footerStep1').classList.remove('hidden');
        document.getElementById('footerStep2').classList.add('hidden');
        document.getElementById('dot1').style.background = '#F97316';
        document.getElementById('dot2').style.background = 'rgba(255,255,255,0.2)';
    }

    function handleFileModal(file) {
        if (!file) return;
        fileBukti = file;
        document.getElementById('namaFileModal').textContent = file.name;
        document.getElementById('uploadZoneModal').style.borderColor = '#0284C7';
        document.getElementById('uploadZoneModal').style.background  = '#EFF6FF';

        if (file.type.startsWith('image/')) {
            var r = new FileReader();
            r.onload = function(e) {
                document.getElementById('previewImgModal').src = e.target.result;
                document.getElementById('previewImgModal').classList.remove('hidden');
            };
            r.readAsDataURL(file);
        } else {
            document.getElementById('previewImgModal').classList.add('hidden');
        }

        document.getElementById('uploadPlaceholderModal').classList.add('hidden');
        document.getElementById('uploadPreviewModal').classList.remove('hidden');
        document.getElementById('errBukti').classList.add('hidden');
    }

    function submitBookingModal() {
        if (!fileBukti) {
            document.getElementById('errBukti').classList.remove('hidden');
            return;
        }

        var btn = document.getElementById('btnSubmitModal');
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Mengirim...';

        var lokasiVal  = document.getElementById('mLokasi').value;
        var lokasiTeks = lokasiVal === 'Alamat Lain'
            ? (alamatKustomModal || 'Titik Peta')
            : lokasiVal;

        var formData = new FormData();
        formData.append('_token',              '{{ csrf_token() }}');
        formData.append('nama',                document.getElementById('mNama').value.trim());
        formData.append('no_hp',               document.getElementById('mHp').value.trim());
        formData.append('email',               document.getElementById('mEmail').value.trim());
        formData.append('tanggal_wisata',      document.getElementById('mTanggal').value);
        formData.append('jumlah_orang',        document.getElementById('mJumlah').value);
        formData.append('catatan',             document.getElementById('mCatatan').value);
        formData.append('bukti_pembayaran',    fileBukti);
        formData.append('lokasi_penjemputan',  lokasiTeks);
        formData.append('status_lokasi',       statusLokasiModal);
        formData.append('biaya_tambahan',      biayaTambahanModal);

        fetch('/booking/modal/' + modalPaketId, {
            method: 'POST',
            body:   formData,
        })
        .then(function(res) { return res.json(); })
        .then(function(data) {
            if (data.success) {
                tutupModal();
                bukaModalSuccess(
                    data.kode_booking,
                    data.nama,
                    data.no_hp,
                    data.paket_nama,
                    data.tanggal_wisata,
                    data.jumlah_orang,
                    data.total_harga
                );
            } else {
                alert('Terjadi kesalahan: ' + (data.message || 'Coba lagi'));
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-paper-plane mr-2"></i> Kirim Pesanan';
            }
        })
        .catch(function() {
            alert('Gagal mengirim, periksa koneksi internet.');
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-paper-plane mr-2"></i> Kirim Pesanan';
        });
    }
</script>

{{-- 6. Fungsi Peta Modal Booking --}}
<script>
    function cekPetaModal() {
        var pilihan   = document.getElementById('mLokasi').value;
        var wadahPeta = document.getElementById('wadahPetaModal');

        if (pilihan === 'Alamat Lain') {
            wadahPeta.classList.remove('hidden');
            var tryInit = setInterval(function() {
                if (window.L) {
                    clearInterval(tryInit);
                    inisialisasiPetaModal();
                }
            }, 100);
        } else {
            wadahPeta.classList.add('hidden');
            statusLokasiModal  = 'dalam';
            biayaTambahanModal = 0;
            alamatKustomModal  = pilihan;
            // Recalculate tanpa biaya jemput
            perbaruiTotalDenganBiayaJemput();
        }
    }

    function perbaruiIndikatorModal(jarakLurus) {
        var indikator  = document.getElementById('indikatorModal');
        var badgeDalam = document.getElementById('badgeDalamModal');
        var badgeLuar  = document.getElementById('badgeLuarModal');
        var infoBiaya  = document.getElementById('infoBiayaModal');

        indikator.classList.remove('hidden');

        if (jarakLurus <= RADIUS_KOTA) {
            statusLokasiModal  = 'dalam';
            biayaTambahanModal = 0;
            badgeDalam.classList.remove('hidden'); badgeDalam.classList.add('flex');
            badgeLuar.classList.add('hidden');     badgeLuar.classList.remove('flex');
            infoBiaya.classList.add('hidden');
        } else {
            statusLokasiModal        = 'luar';
            var jarakDariBatas       = (jarakLurus - RADIUS_KOTA) * 1.3;
            biayaTambahanModal       = Math.floor(jarakDariBatas * TARIF_PER_KM);
            badgeLuar.classList.remove('hidden');  badgeLuar.classList.add('flex');
            badgeDalam.classList.add('hidden');    badgeDalam.classList.remove('flex');
            infoBiaya.classList.remove('hidden');
            document.getElementById('jarakModal').textContent = jarakDariBatas.toFixed(1);
            document.getElementById('biayaModal').textContent = fmt(biayaTambahanModal);
        }

        // Update total setelah biaya jemput berubah
        perbaruiTotalDenganBiayaJemput();
    }

    function inisialisasiPetaModal() {
        if (mapModalObj !== null) {
            setTimeout(function() { mapModalObj.invalidateSize(); }, 150);
            return;
        }

        mapModalObj = L.map('mapModal').setView(PUSAT_JOGJA, 11);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap'
        }).addTo(mapModalObj);

        L.circle(PUSAT_JOGJA, {
            radius: RADIUS_KOTA * 1000, color: '#16a34a',
            fillColor: '#16a34a', fillOpacity: 0.07,
            weight: 1.5, dashArray: '6,4',
        }).addTo(mapModalObj).bindTooltip('Gratis dalam radius ini', { permanent: false });

        markerModalObj = L.marker(PUSAT_JOGJA, { draggable: true }).addTo(mapModalObj);
        perbaruiIndikatorModal(0);

        markerModalObj.on('dragend', function() {
            var pos        = markerModalObj.getLatLng();
            var jarak      = hitungJarakKm(PUSAT_JOGJA[0], PUSAT_JOGJA[1], pos.lat, pos.lng);
            alamatKustomModal = 'Titik Peta (' + pos.lat.toFixed(4) + ', ' + pos.lng.toFixed(4) + ')';
            perbaruiIndikatorModal(jarak);
        });

        setTimeout(function() { mapModalObj.invalidateSize(); }, 150);
    }
</script>

{{-- 7. Fungsi Modal Pesanan Lama (WhatsApp) --}}
<script>
    function bukaFormPesanan(namaPaket) {
        namaPaketTerpilih = namaPaket;
        document.getElementById('teksNamaPaket').innerText = '📦 ' + namaPaket;
        var modal = document.getElementById('modalPesanan');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function tutupFormPesanan() {
        document.getElementById('modalPesanan').classList.add('hidden');
        document.getElementById('modalPesanan').classList.remove('flex');
    }

    function cekPeta() {
        var pilihan   = document.getElementById('inputLokasi').value;
        var wadahPeta = document.getElementById('wadahPeta');

        if (pilihan === 'Alamat Lain') {
            wadahPeta.classList.remove('hidden');
            var tryInit = setInterval(function() {
                if (window.L) { clearInterval(tryInit); inisialisasiPetaLama(); }
            }, 100);
        } else {
            wadahPeta.classList.add('hidden');
            totalBiayaTambahan = 0;
            statusLokasi       = 'dalam';
            alamatKustom       = pilihan;
        }
    }

    function perbaruiIndikator(jarakLurus) {
        var indikator  = document.getElementById('indikatorLokasi');
        var badgeDalam = document.getElementById('badgeDalamKota');
        var badgeLuar  = document.getElementById('badgeLuarKota');
        var infoBiaya  = document.getElementById('infoBiaya');

        indikator.classList.remove('hidden');

        if (jarakLurus <= RADIUS_KOTA) {
            statusLokasi       = 'dalam';
            totalBiayaTambahan = 0;
            badgeDalam.classList.remove('hidden'); badgeDalam.classList.add('flex');
            badgeLuar.classList.add('hidden');     badgeLuar.classList.remove('flex');
            infoBiaya.classList.add('hidden');
            document.getElementById('teksJarak').innerText = '0';
            document.getElementById('teksBiaya').innerText = '0';
        } else {
            statusLokasi             = 'luar';
            var jarakDariBatas       = (jarakLurus - RADIUS_KOTA) * 1.3;
            totalBiayaTambahan       = Math.floor(jarakDariBatas * TARIF_PER_KM);
            badgeLuar.classList.remove('hidden');  badgeLuar.classList.add('flex');
            badgeDalam.classList.add('hidden');    badgeDalam.classList.remove('flex');
            infoBiaya.classList.remove('hidden');
            document.getElementById('teksJarak').innerText = jarakDariBatas.toFixed(1);
            document.getElementById('teksBiaya').innerText = totalBiayaTambahan.toLocaleString('id-ID');
        }
    }

    function inisialisasiPetaLama() {
        if (mapLama !== null) {
            setTimeout(function() { mapLama.invalidateSize(); }, 100);
            return;
        }

        mapLama = L.map('mapPickup').setView(PUSAT_JOGJA, 11);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap'
        }).addTo(mapLama);

        L.circle(PUSAT_JOGJA, {
            radius: RADIUS_KOTA * 1000, color: '#16a34a',
            fillColor: '#16a34a', fillOpacity: 0.07,
            weight: 1.5, dashArray: '6,4',
        }).addTo(mapLama).bindTooltip('Batas Gratis Kota Jogja', { permanent: false });

        markerLama = L.marker(PUSAT_JOGJA, { draggable: true }).addTo(mapLama);
        perbaruiIndikator(0);

        markerLama.on('dragend', function() {
            var pos        = markerLama.getLatLng();
            var jarak      = hitungJarakKm(PUSAT_JOGJA[0], PUSAT_JOGJA[1], pos.lat, pos.lng);
            alamatKustom   = 'Titik Peta (' + pos.lat.toFixed(4) + ', ' + pos.lng.toFixed(4) + ')';
            perbaruiIndikator(jarak);
        });

        setTimeout(function() { mapLama.invalidateSize(); }, 100);
    }

    function kirimKeWhatsApp() {
        var nama    = document.getElementById('inputNama').value || '-';
        var peserta = document.getElementById('inputPeserta').value;
        var tanggal = document.getElementById('inputTanggal').value || '-';
        var lokasi  = document.getElementById('inputLokasi').value;

        if (!peserta || parseInt(peserta) < 1) {
            alert('Jumlah peserta harus minimal 1 orang!');
            document.getElementById('inputPeserta').focus();
            return;
        }

        var teksLokasi, teksBiaya, teksStatus;

        if (lokasi === 'Alamat Lain') {
            teksLokasi = alamatKustom || 'Titik Peta (belum dipilih)';
            if (statusLokasi === 'dalam') {
                teksBiaya  = 'Gratis (Dalam Kota)';
                teksStatus = '🟢 Dalam Kota — Include Paket';
            } else {
                teksBiaya  = 'Rp ' + totalBiayaTambahan.toLocaleString('id-ID') + ' (Luar Kota)';
                teksStatus = '🔴 Luar Kota — Dihitung dari Batas Kota';
            }
        } else {
            teksLokasi = lokasi;
            teksBiaya  = 'Gratis (Dalam Kota)';
            teksStatus = '🟢 Dalam Kota — Include Paket';
        }

        var pesan =
            '👋 *Halo Admin JogJAGO Travel!*%0A%0A' +
            'Saya tertarik untuk booking paket wisata:%0A%0A' +
            '📌 *PAKET:* ' + namaPaketTerpilih + '%0A%0A' +
            '📋 *DATA PESANAN:*%0A' +
            '• Nama%09%09: ' + nama + '%0A' +
            '• Peserta%09: ' + peserta + ' Orang%0A' +
            '• Tanggal%09: ' + tanggal + '%0A' +
            '• Lokasi Jemput%09: ' + teksLokasi + '%0A' +
            '• Status Lokasi%09: ' + teksStatus + '%0A%0A' +
            '🧮 *BIAYA PENJEMPUTAN:* ' + teksBiaya + '%0A%0A' +
            'Mohon dibantu konfirmasi ya min. Terima kasih! ✨';

        window.open('https://wa.me/62882003291627?text=' + pesan, '_blank');
        tutupFormPesanan();
    }
</script>

{{-- 8. DOMContentLoaded — pasang event listener backdrop modal --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var modalPesanan = document.getElementById('modalPesanan');
        if (modalPesanan) {
            modalPesanan.addEventListener('click', function(e) {
                if (e.target === this) tutupFormPesanan();
            });
        }
    });
</script>

<div id="modalSuccess"
     class="fixed inset-0 hidden items-start justify-center"
     style="z-index:999999;background:rgba(11,19,43,0.80);backdrop-filter:blur(6px);padding:1.5rem;overflow-y:auto">

    <div class="bg-white w-full max-w-md flex flex-col"
         style="border-radius:1.5rem;animation:slideUp 0.4s ease;box-shadow:0 25px 60px rgba(0,0,0,0.3);margin:auto">

        {{-- Header --}}
        <div class="relative flex-shrink-0 text-center overflow-hidden"
             style="background:linear-gradient(135deg,#0284C7,#0EA5E9);padding:2rem 1.5rem 1.5rem;border-radius:1.5rem 1.5rem 0 0">
            <div class="absolute inset-0 opacity-10"
                 style="background-image:repeating-linear-gradient(45deg,#fff 0,#fff 1px,transparent 0,transparent 50%);background-size:20px 20px"></div>
            <div class="relative z-10">
                <div class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-3"
                     style="background:rgba(255,255,255,0.2);border:3px solid rgba(255,255,255,0.4)">
                    <i class="fas fa-check text-white text-2xl"></i>
                </div>
                <h2 class="text-white font-bold text-xl mb-1">Pesanan Terkirim! 🎉</h2>
                <p class="text-xs font-semibold tracking-widest uppercase"
                   style="color:rgba(255,255,255,0.6)">
                    Terima kasih telah memesan bersama JogJAGO
                </p>
            </div>
        </div>

        {{-- Body --}}
        <div class="overflow-y-auto flex-1 p-6 space-y-4">

            {{-- Salam --}}
            <p class="text-center text-slate-500 text-sm">
                Halo <strong class="text-slate-700" id="sNama">—</strong>,
                bukti pembayaranmu sudah kami terima.
            </p>

            {{-- Kode Booking --}}
            <div class="text-center p-5"
                 style="background:#FFF7ED;border:2px solid #FED7AA;border-radius:1rem">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">
                    Kode Pesanan Kamu
                </p>
                <p class="font-mono text-2xl font-bold tracking-wider mb-2"
                   style="color:#F97316" id="sKode">—</p>
                <p class="text-xs text-slate-400 mb-3">
                    Simpan kode ini untuk cek status pesanan
                </p>
                <button onclick="salinKodeSuccess()"
                        class="px-6 py-2 font-bold text-xs tracking-wider uppercase transition hover:-translate-y-0.5"
                        style="background:#F97316;color:white;border-radius:9999px;box-shadow:0 4px 12px rgba(249,115,22,0.3)"
                        id="btnSalinKode">
                    <i class="fas fa-copy mr-1"></i> Salin Kode
                </button>
            </div>

            {{-- Ringkasan --}}
            <div style="background:#F8FAFC;border:1px solid #E2E8F0;border-radius:1rem;overflow:hidden">
                @foreach([
                    ['Paket',   'sPaket',   false],
                    ['Tanggal', 'sTanggal', false],
                    ['Peserta', 'sPeserta', false],
                    ['Total',   'sTotal',   true],
                ] as [$label, $id, $isTotal])
                <div class="flex justify-between items-center px-4 py-3
                            {{ !$loop->last ? 'border-b border-slate-100' : '' }}">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">
                        {{ $label }}
                    </span>
                    <span class="{{ $isTotal ? 'font-bold text-base text-accent' : 'font-semibold text-sm text-slate-700' }}"
                          id="{{ $id }}">—</span>
                </div>
                @endforeach
            </div>

            {{-- Info WA --}}
            <div class="flex gap-3 p-4"
                 style="background:#F0FDF4;border:1.5px solid #86EFAC;border-radius:0.875rem">
                <i class="fab fa-whatsapp text-green-500 text-lg mt-0.5 flex-shrink-0"></i>
                <p class="text-xs font-medium" style="color:#166534">
                    Tim JogJAGO akan menghubungi
                    <strong id="sNoHp">—</strong>
                    via WhatsApp dalam <strong>1×24 jam</strong> setelah verifikasi.
                </p>
            </div>

            {{-- Timeline --}}
            <div class="p-4" style="background:#F8FAFC;border:1px solid #E2E8F0;border-radius:1rem">
                <p class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-4 flex items-center gap-2">
                    <i class="fas fa-route text-primary"></i> Alur Proses
                </p>
                <div class="space-y-4">
                    @foreach([
                        ['Pesanan Diterima',        'Bukti pembayaran berhasil diupload',       true],
                        ['Menunggu Verifikasi',     'Admin sedang memeriksa pembayaran kamu',   true],
                        ['Pembayaran Dikonfirmasi', 'Tim menghubungi via WhatsApp',             false],
                        ['Siap Berangkat!',         'Nikmati perjalananmu bersama JogJAGO 🎉', false],
                    ] as [$title, $desc, $done])
                    <div class="relative pl-8">
                        @if(!$loop->last)
                        <div class="absolute left-[0.55rem] top-5 bottom-0 w-0.5"
                             style="background:{{ $done ? '#0284C7' : '#E2E8F0' }}"></div>
                        @endif
                        <div class="absolute left-0 top-0.5 w-5 h-5 rounded-full flex items-center justify-center"
                             style="background:{{ $done ? '#0284C7' : '#E2E8F0' }}">
                            @if($done)
                            <i class="fas fa-check text-white" style="font-size:7px"></i>
                            @else
                            <div class="w-2 h-2 rounded-full" style="background:#CBD5E1"></div>
                            @endif
                        </div>
                        <p class="font-bold text-xs {{ $done ? 'text-slate-800' : 'text-slate-300' }}">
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

        {{-- Footer --}}
        <div class="px-6 py-4 flex gap-3 flex-shrink-0"
             style="background:#F8FAFC;border-top:1px solid #E2E8F0;border-radius:0 0 1.5rem 1.5rem">
            <a href="{{ route('booking.cek') }}"
               class="flex-1 py-3 font-bold text-white text-xs tracking-wider uppercase text-center transition hover:-translate-y-0.5"
               style="background:#0284C7;border-radius:9999px;box-shadow:0 4px 12px rgba(2,132,199,0.3)">
                <i class="fas fa-search mr-1"></i> Cek Status
            </a>
            <button onclick="tutupModalSuccess()"
                    class="flex-1 py-3 font-bold text-xs tracking-wider uppercase transition hover:-translate-y-0.5"
                    style="border:2px solid #E2E8F0;border-radius:9999px;color:#64748B">
                Tutup
            </button>
        </div>

    </div>
</div>

<style>
    @keyframes popIn {
        0%   { transform: scale(0.5) rotate(-10deg); opacity: 0; }
        70%  { transform: scale(1.1) rotate(2deg); }
        100% { transform: scale(1) rotate(0); opacity: 1; }
    }
</style>

<script>
    var successKodeGlobal = '';

    function bukaModalSuccess(kode, nama, noHp, paketNama, tanggal, jumlah, totalHarga) {
    successKodeGlobal = kode;

    document.getElementById('sKode').textContent    = kode;
    document.getElementById('sNama').textContent    = nama;
    document.getElementById('sNoHp').textContent    = noHp;
    document.getElementById('sPaket').textContent   = paketNama;
    document.getElementById('sPeserta').textContent = jumlah + ' Orang';

    var tgl   = new Date(tanggal);
    var bulan = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
    document.getElementById('sTanggal').textContent =
        tgl.getDate() + ' ' + bulan[tgl.getMonth()] + ' ' + tgl.getFullYear();

    document.getElementById('sTotal').textContent =
        'Rp ' + parseInt(totalHarga).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');

    var modal = document.getElementById('modalSuccess');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.style.overflow = 'hidden';

    // ← TAMBAHKAN INI: scroll body modal ke atas
    var modalBody = modal.querySelector('.overflow-y-auto');
    if (modalBody) modalBody.scrollTop = 0;
}

    function tutupModalSuccess() {
        var modal = document.getElementById('modalSuccess');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = '';
    }

    function salinKodeSuccess() {
        navigator.clipboard.writeText(successKodeGlobal).then(function() {
            var btn = document.getElementById('btnSalinKode');
            btn.innerHTML = '<i class="fas fa-check mr-1"></i> Tersalin!';
            btn.style.background = '#22C55E';
            setTimeout(function() {
                btn.innerHTML = '<i class="fas fa-copy mr-1"></i> Salin Kode';
                btn.style.background = '#F97316';
            }, 2500);
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        var modalSuccess = document.getElementById('modalSuccess');
        if (modalSuccess) {
            modalSuccess.addEventListener('click', function(e) {
                if (e.target === this) tutupModalSuccess();
            });
        }
    });

    // ── Modal Cek Pesanan ──
    function bukaModalCek() {
        resetCekModal();
        var modal = document.getElementById('modalCek');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
        setTimeout(function() {
            document.getElementById('cekKodeInput').focus();
        }, 300);
    }

    function tutupModalCek() {
        var modal = document.getElementById('modalCek');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = '';
    }

    function resetCekModal() {
        document.getElementById('cekKodeInput').value = '';
        document.getElementById('errCekKode').classList.add('hidden');
        document.getElementById('cekLoading').classList.add('hidden');
        document.getElementById('cekHasil').classList.add('hidden');
        document.getElementById('cekTidakDitemukan').classList.add('hidden');
        document.getElementById('cekDitemukan').classList.add('hidden');
        document.getElementById('cekFormWrapper').classList.remove('hidden');
    }

    function prosesCariBooking() {
        var kode = document.getElementById('cekKodeInput').value.trim();
        if (!kode) {
            document.getElementById('errCekKode').classList.remove('hidden');
            return;
        }
        document.getElementById('errCekKode').classList.add('hidden');
        document.getElementById('cekFormWrapper').classList.add('hidden');
        document.getElementById('cekLoading').classList.remove('hidden');
        document.getElementById('cekHasil').classList.add('hidden');

        // Fetch ke route cek status
        fetch('/cek-pesanan/api?kode=' + encodeURIComponent(kode))
            .then(function(res) { return res.json(); })
            .then(function(data) {
                document.getElementById('cekLoading').classList.add('hidden');
                document.getElementById('cekHasil').classList.remove('hidden');

                if (!data.found) {
                    document.getElementById('cekTidakDitemukan').classList.remove('hidden');
                    return;
                }

                document.getElementById('cekDitemukan').classList.remove('hidden');

                // Isi data
                document.getElementById('cekDetailKode').textContent    = data.kode_booking;
                document.getElementById('cekDetailNama').textContent    = data.nama;
                document.getElementById('cekDetailPaket').textContent   = data.paket;
                document.getElementById('cekDetailTanggal').textContent = data.tanggal;
                document.getElementById('cekDetailPeserta').textContent = data.jumlah_orang + ' Orang';
                document.getElementById('cekDetailTotal').textContent   =
                    'Rp ' + parseInt(data.total_harga).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');

                // Status config
                var statusCfg = {
                    'pending':    { bg:'#D97706', icon:'fa-clock',          label:'Menunggu Pembayaran',  info:'Segera upload bukti pembayaran.', infoBg:'#FFFBEB', infoBorder:'#FDE68A', infoColor:'#92400E' },
                    'verifikasi': { bg:'#0284C7', icon:'fa-search',         label:'Sedang Diverifikasi',  info:'Pembayaran sedang diperiksa admin. Konfirmasi dalam 1×24 jam.', infoBg:'#EFF6FF', infoBorder:'#BFDBFE', infoColor:'#1D4ED8' },
                    'confirmed':  { bg:'#16A34A', icon:'fa-check-circle',   label:'Dikonfirmasi ✓',       info:'Pesananmu sudah dikonfirmasi! Tim JogJAGO akan menghubungi sebelum keberangkatan. Selamat berwisata! 🎉', infoBg:'#F0FDF4', infoBorder:'#86EFAC', infoColor:'#166534' },
                    'cancelled':  { bg:'#DC2626', icon:'fa-times-circle',   label:'Dibatalkan',           info:'Pesanan ini telah dibatalkan.', infoBg:'#FEF2F2', infoBorder:'#FECACA', infoColor:'#DC2626' },
                    'done':       { bg:'#475569', icon:'fa-flag-checkered', label:'Perjalanan Selesai',   info:'Terima kasih telah berwisata bersama JogJAGO!', infoBg:'#F8FAFC', infoBorder:'#E2E8F0', infoColor:'#475569' },
                };
                var cfg = statusCfg[data.status] || statusCfg['pending'];

                // Update badge
                var badge = document.getElementById('cekStatusBadge');
                badge.style.background = cfg.bg;
                document.getElementById('cekStatusIkonFa').className = 'fas ' + cfg.icon + ' text-white text-sm';
                document.getElementById('cekStatusLabel').textContent = cfg.label;

                // Update info
                var infoEl = document.getElementById('cekInfoStatus');
                infoEl.textContent       = cfg.info;
                infoEl.style.background  = cfg.infoBg;
                infoEl.style.border      = '1.5px solid ' + cfg.infoBorder;
                infoEl.style.color       = cfg.infoColor;
            })
            .catch(function() {
                document.getElementById('cekLoading').classList.add('hidden');
                document.getElementById('cekHasil').classList.remove('hidden');
                document.getElementById('cekTidakDitemukan').classList.remove('hidden');
            });
    }

    // Enter key untuk submit
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('cekKodeInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') prosesCariBooking();
        });
    });

</script>

    {{-- ═══════ MODAL CEK PESANAN ═══════ --}}
<div id="modalCek"
     class="fixed inset-0 hidden items-center justify-center p-4"
     style="z-index:999999;background:rgba(11,19,43,0.80);backdrop-filter:blur(6px)">

    <div class="bg-white w-full max-w-md flex flex-col"
         style="border-radius:1.5rem;animation:slideUp 0.4s ease;box-shadow:0 25px 60px rgba(0,0,0,0.3);max-height:90vh">

        {{-- Header --}}
        <div class="relative text-center overflow-hidden flex-shrink-0"
             style="background:linear-gradient(135deg,#0284C7,#0EA5E9);padding:2rem 1.5rem 1.5rem;border-radius:1.5rem 1.5rem 0 0">
            <div class="absolute inset-0 opacity-10"
                 style="background-image:repeating-linear-gradient(45deg,#fff 0,#fff 1px,transparent 0,transparent 50%);background-size:20px 20px"></div>
            <div class="relative z-10">
                <div class="w-14 h-14 rounded-full flex items-center justify-center mx-auto mb-3"
                     style="background:rgba(255,255,255,0.2);border:3px solid rgba(255,255,255,0.3)">
                    <i class="fas fa-search text-white text-xl"></i>
                </div>
                <h2 class="text-white font-bold text-xl mb-1">Cek Status Pesanan</h2>
                <p class="text-xs font-semibold tracking-widest uppercase"
                   style="color:rgba(255,255,255,0.6)">
                    Lacak perjalananmu bersama JogJAGO
                </p>
            </div>
        </div>

        {{-- Body --}}
        <div class="p-6 overflow-y-auto flex-1">

            {{-- Form Cek --}}
            <div id="cekFormWrapper">
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">
                    Kode Booking
                </label>
                <div class="flex gap-2">
                    <input type="text" id="cekKodeInput"
                           placeholder="Contoh: JJ-20250603-0001"
                           class="flex-1 border-2 border-slate-200 rounded-xl px-4 py-3 text-sm font-mono uppercase tracking-wider focus:outline-none transition"
                           style="background:#F8FAFC"
                           onfocus="this.style.borderColor='#0284C7'"
                           onblur="this.style.borderColor='#E2E8F0'">
                    <button onclick="prosesCariBooking()"
                            class="px-5 py-3 font-bold text-white text-sm rounded-xl transition hover:-translate-y-0.5"
                            style="background:#0284C7;box-shadow:0 4px 12px rgba(2,132,199,0.3)"
                            id="btnCekModal">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
                <p class="text-red-500 text-xs mt-1 hidden" id="errCekKode">
                    Kode booking wajib diisi
                </p>
            </div>

            {{-- Loading --}}
            <div id="cekLoading" class="hidden text-center py-8">
                <i class="fas fa-spinner fa-spin text-primary text-2xl mb-2"></i>
                <p class="text-sm text-slate-500">Mencari pesanan...</p>
            </div>

            {{-- Hasil --}}
            <div id="cekHasil" class="hidden mt-5">

                {{-- Tidak ditemukan --}}
                <div id="cekTidakDitemukan" class="hidden text-center py-6"
                     style="background:#FEF2F2;border:1.5px solid #FECACA;border-radius:1rem">
                    <i class="fas fa-search text-red-300 text-3xl mb-3"></i>
                    <p class="font-bold text-slate-700 mb-1">Pesanan Tidak Ditemukan</p>
                    <p class="text-slate-400 text-xs">Pastikan kode booking sudah benar.</p>
                </div>

                {{-- Ditemukan --}}
                <div id="cekDitemukan" class="hidden space-y-4">

                    {{-- Status badge --}}
                    <div id="cekStatusBadge" class="flex items-center gap-3 p-4"
                         style="border-radius:1rem">
                        <div id="cekStatusIcon"
                             class="w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0"
                             style="background:rgba(255,255,255,0.2)">
                            <i class="fas fa-clock text-white text-sm" id="cekStatusIkonFa"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider opacity-70 text-white">
                                Status Pesanan
                            </p>
                            <p class="font-bold text-white text-lg" id="cekStatusLabel">—</p>
                        </div>
                    </div>

                    {{-- Detail --}}
                    <div style="background:#F8FAFC;border:1px solid #E2E8F0;border-radius:1rem;overflow:hidden">
                        <div class="flex justify-between items-center px-4 py-3 border-b border-slate-100">
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Kode</span>
                            <span class="font-mono text-xs font-bold text-slate-700" id="cekDetailKode">—</span>
                        </div>
                        <div class="flex justify-between items-center px-4 py-3 border-b border-slate-100">
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Nama</span>
                            <span class="font-semibold text-sm text-slate-700" id="cekDetailNama">—</span>
                        </div>
                        <div class="flex justify-between items-center px-4 py-3 border-b border-slate-100">
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Paket</span>
                            <span class="font-semibold text-sm text-slate-700 text-right max-w-[200px]" id="cekDetailPaket">—</span>
                        </div>
                        <div class="flex justify-between items-center px-4 py-3 border-b border-slate-100">
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Tanggal</span>
                            <span class="font-semibold text-sm text-slate-700" id="cekDetailTanggal">—</span>
                        </div>
                        <div class="flex justify-between items-center px-4 py-3 border-b border-slate-100">
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Peserta</span>
                            <span class="font-semibold text-sm text-slate-700" id="cekDetailPeserta">—</span>
                        </div>
                        <div class="flex justify-between items-center px-4 py-3">
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total</span>
                            <span class="font-bold text-base text-accent" id="cekDetailTotal">—</span>
                        </div>
                    </div>

                    {{-- Info status --}}
                    <div id="cekInfoStatus" class="p-4 text-xs font-medium"
                         style="border-radius:0.875rem">
                    </div>

                    {{-- Tombol cek ulang --}}
                    <button onclick="resetCekModal()"
                            class="w-full py-2.5 font-semibold text-xs tracking-wider uppercase transition"
                            style="border:2px solid #E2E8F0;border-radius:9999px;color:#64748B">
                        <i class="fas fa-arrow-left mr-1"></i> Cek Kode Lain
                    </button>
                </div>

            </div>
        </div>

        {{-- Footer --}}
        <div class="px-6 pb-5 text-center">
            <div class="flex justify-center mb-3">
                <button type="button" onclick="tutupModalCek()"
                        class="flex h-10 w-10 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-500 shadow-sm transition hover:bg-slate-50 hover:text-slate-700"
                        aria-label="Tutup form">
                    <i class="fas fa-times text-sm"></i>
                </button>
            </div>
            <p class="text-xs text-slate-400">
                Tidak menemukan pesananmu?
                <a href="https://wa.me/62882003291627" target="_blank"
                   class="font-semibold hover:underline" style="color:#0284C7">
                    Hubungi via WhatsApp
                </a>
            </p>
        </div>

    </div>
</div>

@endsection