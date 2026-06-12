<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'JogJAGO Travel — Wisata Yogyakarta')</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- 🌍 Library Peta Gratis (Leaflet.js & OpenStreetMap) -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            once: true,
            duration: 800, 
            offset: 100, 
        });
    </script>

    <style>
        /* TEMA WARNA: Ocean Blue & Sunset Orange */
        body { font-family: 'Poppins', sans-serif; background-color: #F8FAFC; overflow-x: hidden; } 
        .bg-primary { background-color: #0284C7; } 
        .text-primary { color: #0284C7; }
        .text-accent { color: #F97316; } 
        .bg-accent { background-color: #F97316; transition: all 0.3s; }
        .bg-accent:hover { background-color: #EA580C; }

        /* KUSTOM EFEK ANIMASI SCROLL */
        .reveal {
            position: relative;
            opacity: 0;
            transform: translateY(40px);
            transition: all 0.8s ease;
        }
        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        .instagram-link {
            transition: all 0.3s ease;
        }

        .instagram-link:hover {
            transform: translateY(-1px) scale(1.01);
            box-shadow: 0 6px 16px rgba(236, 72, 153, 0.12);
        }

        .instagram-icon-wrap {
            transition: all 0.3s ease;
        }

        .instagram-link:hover .instagram-icon-wrap {
            background-color: #ffffff;
            transform: none;
            box-shadow: none;
        }

        .instagram-link:hover .instagram-icon {
            color: #E4405F;
            transform: scale(1.04);
        }

        .social-link {
            transition: all 0.3s ease;
        }

        .social-link:hover {
            transform: translateY(-2px) scale(1.05);
        }

        .social-link:hover .social-icon-circle {
            transform: scale(1.08);
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.16);
        }

        .social-link:hover .social-icon {
            transform: scale(1.08);
        }

        .social-wa .social-icon {
            color: #25D366;
        }

        .social-wa:hover {
            border-color: #25D366;
            box-shadow: 0 10px 24px rgba(37, 211, 102, 0.16);
        }

        .social-wa:hover .social-icon-circle {
            background-color: #ffffff;
            border-color: #25D366;
            box-shadow: none;
        }

        .social-wa:hover .social-icon {
            color: #25D366;
        }

        .social-ig,
        .social-ig:hover,
        .social-ig:focus,
        .social-ig:active {
            border: 0 !important;
            outline: none;
            box-shadow: none;
        }

        .social-ig .social-icon-circle {
            border: 0;
        }

        .social-ig .social-icon {
            color: #E4405F;
        }

        .social-ig:hover .social-icon-circle {
            background-color: #ffffff;
            box-shadow: none;
        }

        .social-ig:hover .social-icon {
            color: #E4405F;
        }
    </style>
</head>
<body class="flex flex-col min-h-screen text-gray-800 relative">

    {{-- NAVBAR PREMIUM --}}
    <nav class="bg-white/90 backdrop-blur-lg shadow-sm w-full sticky top-0 z-50 transition-all duration-300">
        {{-- Garis Aksen Gradien di Atas Navbar --}}
        <div class="h-1.5 w-full bg-gradient-to-r from-primary via-blue-400 to-accent"></div>
        
        <div class="max-w-6xl mx-auto px-6 py-3 flex justify-between items-center">
            
            {{-- LOGO --}}
            <a href="{{ url('/') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/logo.png') }}" alt="Logo JogJAGO Travel" class="h-14 lg:h-16 w-auto object-contain">
            </a>

            {{-- MENU NAVIGASI DESKTOP --}}
            <div class="hidden lg:flex items-center space-x-1 text-sm font-bold">
                <a href="{{ url('/') }}" id="nav-beranda"
                class="nav-link px-4 py-2.5 rounded-full transition-all duration-300 bg-primary text-white shadow-md">
                    BERANDA
                </a>
                <a href="#paket-pilihan" id="nav-paket-pilihan"
                class="nav-link px-4 py-2.5 rounded-full transition-all duration-300 text-gray-600 hover:bg-slate-100 hover:text-accent">
                    PAKET WISATA
                </a>
                <a href="#tentang-kami" id="nav-tentang-kami"
                class="nav-link px-4 py-2.5 rounded-full transition-all duration-300 text-gray-600 hover:bg-slate-100 hover:text-accent">
                    TENTANG KAMI
                </a>
                <a href="#kontak" id="nav-kontak"
                class="nav-link px-4 py-2.5 rounded-full transition-all duration-300 text-gray-600 hover:bg-slate-100 hover:text-accent">
                    KONTAK
                </a>

                {{-- ← TAMBAH INI --}}
                <a href="#" onclick="bukaModalCek();return false;" id="nav-cek"
                class="nav-link px-4 py-2.5 rounded-full transition-all duration-300 text-gray-600 hover:bg-slate-100 hover:text-accent">
                    <i class="fas fa-search mr-1 text-xs"></i> CEK PESANAN
                </a>

                <div class="pl-4 border-l border-gray-200 ml-2">
                    <a href="https://wa.me/62882003291627" target="_blank"
                    class="flex items-center gap-2 px-6 py-2.5 rounded-full bg-accent text-white shadow-lg shadow-orange-500/30 hover:bg-orange-600 hover:-translate-y-1 transition-all duration-300">
                        <i class="fab fa-whatsapp text-lg"></i>
                        <span class="hidden xl:inline">PESAN</span>
                    </a>
                </div>
            </div>

            {{-- TOMBOL MENU MOBILE --}}
            <button id="mobile-menu-btn" class="lg:hidden text-2xl text-primary cursor-pointer focus:outline-none">
                <i class="fas fa-bars"></i>
            </button>
        </div>

        {{-- DAFTAR MENU MOBILE --}}
        <div id="mobile-menu"
            class="hidden lg:hidden absolute top-full left-0 w-full bg-white/95 backdrop-blur-md shadow-xl border-t border-gray-100 flex flex-col pb-4">
            <a href="{{ url('/') }}" id="mob-beranda"
            class="mobile-link px-6 py-4 font-bold text-primary bg-slate-50 border-b border-gray-50 transition-colors">
                BERANDA
            </a>
            <a href="#paket-pilihan" id="mob-paket-pilihan"
            class="mobile-link px-6 py-4 font-bold text-gray-600 hover:text-accent hover:bg-slate-50 border-b border-gray-50 transition-colors">
                PAKET WISATA
            </a>
            <a href="#tentang-kami" id="mob-tentang-kami"
            class="mobile-link px-6 py-4 font-bold text-gray-600 hover:text-accent hover:bg-slate-50 border-b border-gray-50 transition-colors">
                TENTANG KAMI
            </a>
            <a href="#kontak" id="mob-kontak"
            class="mobile-link px-6 py-4 font-bold text-gray-600 hover:text-accent hover:bg-slate-50 border-b border-gray-50 transition-colors">
                KONTAK
            </a>

            {{-- ← TAMBAH INI --}}
            <a href="#" onclick="bukaModalCek();return false;"
            class="mobile-link px-6 py-4 font-bold text-gray-600 hover:text-accent hover:bg-slate-50 border-b border-gray-50 transition-colors">
                <i class="fas fa-search mr-2 text-xs"></i> CEK PESANAN
            </a>

            <div class="px-6 pt-4">
                <a href="https://wa.me/62882003291627"
                class="flex justify-center items-center gap-2 w-full py-3 rounded-xl bg-accent text-white font-bold shadow-md">
                    <i class="fab fa-whatsapp text-xl"></i> HUBUNGI SEKARANG
                </a>
            </div>
        </div>
    </nav>

    {{-- KONTEN UTAMA DARI VIEW LAIN --}}
    <main class="flex-grow">
        @yield('content')
    </main>

    {{-- SEKSI TENTANG KAMI --}}
    <section id="tentang-kami" class="reveal py-20 bg-white border-t border-gray-100">
        <div class="max-w-6xl mx-auto px-6">
            <div class="text-center max-w-2xl mx-auto mb-14">
                <span class="text-accent font-bold text-sm tracking-widest uppercase">Tentang JogJAGO</span>
                <h2 class="text-3xl md:text-4xl font-bold mt-2 text-slate-800">Kenapa Harus Memilih Kami?</h2>
                <p class="text-gray-500 mt-4 text-sm leading-relaxed">Kami bukan sekadar mengantar Anda ke tempat tujuan, melainkan merancang pengalaman liburan terbaik di Yogyakarta secara menyeluruh.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="p-8 rounded-2xl bg-slate-50 border border-slate-100/80 hover:shadow-xl hover:bg-white hover:-translate-y-2 transition-all duration-300 group cursor-default">
                    <div class="w-14 h-14 rounded-2xl bg-sky-100 text-primary flex items-center justify-center text-2xl font-bold mb-6 group-hover:bg-primary group-hover:text-white transition-all duration-300">
                        <i class="fas fa-car-side"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-800 mb-3">Armada Nyaman & Prima</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Seluruh kendaraan dalam kondisi bersih, wangi, dan selalu melewati inspeksi mesin berkala demi keselamatan Anda.</p>
                </div>
                <div class="p-8 rounded-2xl bg-slate-50 border border-slate-100/80 hover:shadow-xl hover:bg-white hover:-translate-y-2 transition-all duration-300 group cursor-default">
                    <div class="w-14 h-14 rounded-2xl bg-orange-100 text-accent flex items-center justify-center text-2xl font-bold mb-6 group-hover:bg-accent group-hover:text-white transition-all duration-300">
                        <i class="fas fa-route"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-800 mb-3">Destinasi Fleksibel</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Pilihan rute wisata bisa disesuaikan dengan keinginan Anda (custom trip), mulai dari budaya, alam, hingga kuliner.</p>
                </div>
                <div class="p-8 rounded-2xl bg-slate-50 border border-slate-100/80 hover:shadow-xl hover:bg-white hover:-translate-y-2 transition-all duration-300 group cursor-default">
                    <div class="w-14 h-14 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-2xl font-bold mb-6 group-hover:bg-emerald-500 group-hover:text-white transition-all duration-300">
                        <i class="fas fa-id-card"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-800 mb-3">Driver Sekaligus Guide</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Pengemudi kami ramah, profesional, paham jalan tikus bebas macet, serta siap merekomendasikan spot foto tercantik.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- SEKSI KONTAK & PETA --}}
    <section id="kontak" class="reveal py-20 bg-slate-50 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-primary/5 rounded-full blur-3xl -mr-20 -mt-20"></div>
        <div class="absolute bottom-0 left-0 w-80 h-80 bg-accent/5 rounded-full blur-3xl -ml-20 -mb-20"></div>

        <div class="max-w-6xl mx-auto px-6 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                
                <div>
                    <span class="text-accent font-bold text-sm tracking-widest uppercase flex items-center gap-2">
                        <span class="w-8 h-0.5 bg-accent"></span> Hubungi Kami
                    </span>
                    <h2 class="text-3xl md:text-4xl font-bold mt-4 text-slate-800 mb-6">Siap Memulai Petualangan Anda di Jogja?</h2>
                    <p class="text-gray-500 text-base leading-relaxed mb-10">Konsultasikan rencana liburan Anda secara gratis. Kami siap menyesuaikan paket wisata impian sesuai dengan budget dan waktu Anda.</p>
                    
                    <div class="space-y-5">
                        <a href="https://wa.me/62882003291627" target="_blank" class="social-link social-wa flex items-center gap-5 bg-white p-5 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md hover:border-green-200 transition-all group">
                            <div class="social-icon-circle w-14 h-14 rounded-full bg-green-50 flex items-center justify-center text-3xl text-green-500 transition-all duration-300">
                                <i class="social-icon fab fa-whatsapp"></i>
                            </div>
                            <div>
                                <h4 class="text-xs text-gray-400 font-bold uppercase tracking-wider mb-1 transition-colors duration-300 group-hover:text-green-600">WhatsApp Admin</h4>
                                <p class="text-lg font-bold text-slate-800 transition-colors duration-300 group-hover:text-green-600">0882 0032 91627</p>
                            </div>
                        </a>          
                        <!-- KARTU INSTAGRAM (WARNA BRAND ASLI) -->
                        <a href="https://instagram.com/sewamobiljogja.glorytransport" 
                        target="_blank" 
                        class="social-link social-ig instagram-link group flex items-center p-5 bg-white rounded-2xl shadow-sm cursor-pointer transition-all duration-300 hover:-translate-y-0.5 active:scale-98 overflow-hidden w-full border-0 hover:border-0">
                            
                            <!-- Wadah Ikon (Berubah jadi gradien brand saat di-hover) -->
                            <div class="social-icon-circle instagram-icon-wrap bg-pink-50 w-14 h-14 rounded-full flex items-center justify-center flex-shrink-0">
                                
                                <!-- Ikon Instagram dengan warna putih saat hover -->
                                <i class="social-icon instagram-icon fab fa-instagram text-2xl inline-block text-slate-400"></i>
                                
                            </div>
                            
                            <!-- Teks Informasi -->
                            <div class="ml-4 overflow-hidden w-full">
                                <p class="text-xs text-gray-400 font-bold uppercase tracking-wider mb-1">INSTAGRAM RESMI</p>
                                <p class="text-gray-900 font-bold text-base sm:text-lg truncate transition-colors duration-300 group-hover:text-pink-600">
                                    @sewamobiljogja.glorytransport
                                </p>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Frame Peta Langsung ke Glory Transport -->
                <div class="w-full h-[450px] bg-white rounded-3xl p-3 shadow-xl border border-slate-100 overflow-hidden relative group">
                    <iframe 
                        src="https://maps.google.com/maps?q=Glory+Transport+Jogja&t=&z=15&ie=UTF8&iwloc=&output=embed" 
                        class="w-full h-full rounded-2xl border-0 bg-slate-100" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>

            </div>
        </div>
    </section>

    {{-- FOOTER PREMIUM LUXURY (Sleek, Padat & Sangat Berkelas) --}}
    <footer class="bg-[#0B132B] text-slate-300 pt-12 pb-6 mt-auto relative overflow-hidden border-t border-slate-800">
        {{-- Efek Lapisan Gelap Gradien Tipis --}}
        <div class="absolute inset-0 bg-gradient-to-b from-black/10 to-transparent pointer-events-none"></div>

        <div class="max-w-6xl mx-auto px-6 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 lg:gap-12 mb-10 items-start">
                
                {{-- Kolom 1: Brand & Sosmed (Compact & Elegant) --}}
                <div class="md:col-span-5 flex flex-col items-center md:items-start text-center md:text-left">
                    {{-- Logo Proporsional & Sleek --}}
                    <div class="bg-white px-4 py-2.5 rounded-xl shadow-md mb-4 inline-block">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo JogJAGO" class="h-11 w-auto object-contain">
                    </div>
                    
                    <p class="text-sm text-slate-400 leading-relaxed mb-6 max-w-sm">
                        Mitra perjalanan wisata terbaik Anda di Yogyakarta. Menyediakan armada prima dan rute eksklusif untuk memastikan liburan Anda berkesan.
                    </p>
                    
                    {{-- Ikon Sosial Media Gaya Minimalis Premium --}}
                    <div class="flex gap-3 justify-center md:justify-start">
                        <a href="https://wa.me/62882003291627" target="_blank" class="social-link social-wa group w-9 h-9 rounded-full border border-slate-700 flex items-center justify-center text-slate-400 transition-all duration-300">
                            <i class="social-icon fab fa-whatsapp text-sm"></i>
                        </a>
                        <a href="https://instagram.com/sewamobiljogja.glorytransport" target="_blank" class="social-link social-ig instagram-link group w-9 h-9 rounded-full border border-slate-700 flex items-center justify-center text-slate-400 transition-all duration-300">
                            <i class="social-icon instagram-icon fab fa-instagram text-sm inline-block transition-all duration-300 text-slate-400"></i>
                        </a>
                        <a href="https://tiktok.com/@glory_transport_jogja" target="_blank" class="w-9 h-9 rounded-full border border-slate-700 flex items-center justify-center text-slate-400 hover:bg-white hover:text-black hover:border-white transition-all duration-300">
                            <i class="fab fa-tiktok text-sm"></i>
                        </a>
                    </div>
                </div>
                
                {{-- Kolom 2: Navigasi Bersih --}}
                <div class="md:col-span-3 flex flex-col items-center md:items-start text-center md:text-left pt-2 md:pt-0">
                    <h4 class="text-white font-semibold text-xs tracking-widest uppercase mb-4 border-b border-orange-500/40 pb-1.5 inline-block">
                        Jelajahi
                    </h4>
                    <ul class="flex flex-col gap-2.5 text-sm">
                        <li><a href="{{ url('/') }}" class="text-slate-400 hover:text-orange-400 transition-colors duration-200">Beranda</a></li>
                        <li><a href="#paket-pilihan" class="text-slate-400 hover:text-orange-400 transition-colors duration-200">Paket Wisata</a></li>
                        <li><a href="#tentang-kami" class="text-slate-400 hover:text-orange-400 transition-colors duration-200">Tentang Kami</a></li>
                        <li><a href="#kontak" class="text-slate-400 hover:text-orange-400 transition-colors duration-200">Kontak</a></li>
                    </ul>
                </div>
                
                {{-- Kolom 3: Info Kontak (Clean Alignment) --}}
                <div class="md:col-span-4 flex flex-col items-center md:items-start text-center md:text-left pt-2 md:pt-0">
                    <h4 class="text-white font-semibold text-xs tracking-widest uppercase mb-4 border-b border-orange-500/40 pb-1.5 inline-block">
                        Info Kontak
                    </h4>
                    <ul class="flex flex-col gap-4 text-sm w-full">
                        <li class="flex flex-col md:flex-row items-center md:items-start gap-3">
                            <i class="fas fa-map-marker-alt text-orange-400 text-base mt-0.5 w-4 shrink-0"></i>
                            <a href="https://maps.google.com/maps?q=Glory+Transport+Jogja" target="_blank" class="text-slate-400 hover:text-white transition-colors leading-relaxed">
                                <span class="text-white font-medium block">Glory Transport Jogja</span>
                                Kota Yogyakarta, DIY
                            </a>
                        </li>
                        <li class="flex flex-col md:flex-row items-center md:items-start gap-3">
                            <i class="fab fa-whatsapp text-slate-400 text-base mt-0.5 w-4 shrink-0"></i>
                            <a href="https://wa.me/62882003291627" target="_blank" class="text-slate-400 hover:text-white transition-colors">
                                0882 0032 91627
                            </a>
                        </li>
                        <li class="flex flex-col md:flex-row items-center md:items-start gap-3">
                            <i class="fab fa-instagram text-slate-400 text-base mt-0.5 w-4 shrink-0 transition-all duration-300 group-hover:bg-gradient-to-tr group-hover:from-[#F9CE34] group-hover:via-[#EE2A7B] group-hover:to-[#6228D7] group-hover:bg-clip-text group-hover:text-transparent"></i>
                            <a href="https://instagram.com/sewamobiljogja.glorytransport" target="_blank" class="text-slate-400 hover:text-white transition-colors break-all">
                                @sewamobiljogja.glorytransport
                            </a>
                        </li>
                    </ul>
                </div>
                
            </div>
            
            {{-- Bagian Copyright bawah --}}
            <div class="border-t border-slate-800/60 pt-5 flex flex-col sm:flex-row justify-between items-center gap-3 text-xs text-slate-500">
                <p>&copy; {{ date('Y') }} JogJAGO Travel. All Rights Reserved.</p>
                <p>Crafted with <i class="fas fa-heart text-red-500/60 mx-0.5"></i> for Jogja.</p>
            </div>
        </div>
    </footer>

    {{-- SCRIPTS (ACTIVE MENU, SCROLL, MOBILE MENU) --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // 1. KONTROL MENU MOBILE (Berubah jadi breakpoint lg)
            const btn = document.getElementById('mobile-menu-btn');
            const menu = document.getElementById('mobile-menu');
            const mobileLinks = document.querySelectorAll('.mobile-link');
            const icon = btn.querySelector('i');

            btn.addEventListener('click', function() {
                menu.classList.toggle('hidden');
                if (menu.classList.contains('hidden')) {
                    icon.classList.replace('fa-times', 'fa-bars');
                } else {
                    icon.classList.replace('fa-bars', 'fa-times');
                }
            });

            mobileLinks.forEach(link => {
                link.addEventListener('click', function() {
                    menu.classList.add('hidden');
                    icon.classList.replace('fa-times', 'fa-bars');
                });
            });

            // 2. ACTIVE STATE MENU
            const sections = ['beranda', 'paket-pilihan', 'tentang-kami', 'kontak'];
            
            function changeActiveMenu() {
                let scrollY = window.scrollY;
                let currentSection = 'beranda';

                sections.forEach(sec => {
                    if (sec !== 'beranda') {
                        const element = document.getElementById(sec);
                        if (element) {
                            const offsetTop = element.offsetTop - 200;
                            const offsetBottom = offsetTop + element.offsetHeight;
                            if (scrollY >= offsetTop && scrollY < offsetBottom) {
                                currentSection = sec;
                            }
                        }
                    }
                });

                sections.forEach(sec => {
                    const navItem = document.getElementById('nav-' + sec);
                    if (navItem) {
                        if (sec === currentSection) {
                            navItem.classList.add('bg-primary', 'text-white', 'shadow-md');
                            navItem.classList.remove('text-gray-600', 'hover:bg-slate-100', 'hover:text-accent');
                        } else {
                            navItem.classList.remove('bg-primary', 'text-white', 'shadow-md');
                            navItem.classList.add('text-gray-600', 'hover:bg-slate-100', 'hover:text-accent');
                        }
                    }

                    const mobItem = document.getElementById('mob-' + sec);
                    if (mobItem) {
                        if (sec === currentSection) {
                            mobItem.classList.add('text-primary', 'bg-slate-50');
                            mobItem.classList.remove('text-gray-600');
                        } else {
                            mobItem.classList.remove('text-primary', 'bg-slate-50');
                            mobItem.classList.add('text-gray-600');
                        }
                    }
                });
            }

            window.addEventListener('scroll', changeActiveMenu);
            changeActiveMenu(); 

            // 3. ANIMASI REVEAL
            function revealOnScroll() {
                const reveals = document.querySelectorAll('.reveal');
                reveals.forEach(element => {
                    const windowHeight = window.innerHeight;
                    const elementTop = element.getBoundingClientRect().top;
                    const elementVisible = 150; 

                    if (elementTop < windowHeight - elementVisible) {
                        element.classList.add('active');
                    }
                });
            }

            window.addEventListener('scroll', revealOnScroll);
            revealOnScroll(); 
        });
    </script>

    <!-- FLOATING WHATSAPP BUTTON (Bikin Web Auto Gacor) -->
    <a href="https://wa.me/62882003291627?text=Halo%20Admin%20JogJAGO%20Travel%2C%20saya%20mau%20tanya-tanya%20mengenai%20paket%20wisatanya%20dong..." 
    target="_blank" 
    class="fixed bottom-6 right-6 z-50 bg-[#25D366] text-white p-4 rounded-full shadow-2xl flex items-center justify-center group transition-all duration-300 hover:bg-[#20ba5a] hover:scale-110 active:scale-95 animate-bounce md:animate-none"
    style="animation-duration: 3s;">
        
        <!-- Ikon WA -->
        <i class="fab fa-whatsapp text-3xl"></i>
        
        <!-- Teks Muncul Saat Di-hover (Hanya muncul di laptop/layar lebar) -->
        <span class="max-w-0 overflow-hidden group-hover:max-w-xs group-hover:ml-3 transition-all duration-500 ease-in-out text-sm font-bold tracking-wider uppercase whitespace-nowrap">
            Tanya Admin
        </span>
    </a>

</body>
</html>