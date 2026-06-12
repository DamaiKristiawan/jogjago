<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JogJAGO Travel | Premium Yogyakarta Experience</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@300;400;500&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body { font-family: 'DM Sans', sans-serif; background-color: #FDFBF7; color: #111827; }
        .font-luxury { font-family: 'Cormorant Garamond', serif; }
        .font-tech { font-family: 'DM Mono', monospace; }
        .text-gold { color: #A6872E; }
        .bg-gold { background: linear-gradient(135deg, #C9A84C 0%, #A6872E 100%); }
        
        .hero-pattern {
            background-color: #060F1C;
            background-image: radial-gradient(rgba(201,168,76,0.15) 1px, transparent 1px);
            background-size: 40px 40px;
        }

        .package-card { transition: all 0.4s ease; border: 1px solid rgba(166, 135, 46, 0.2); }
        .package-card:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(166, 135, 46, 0.15); border-color: #A6872E; }
    </style>
</head>
<body>

    <nav class="absolute top-0 w-full z-50 px-8 py-6 flex justify-between items-center text-white">
        <div class="flex items-center gap-3">
            <i class="fa-solid fa-paper-plane text-2xl text-[#C9A84C]"></i>
            <h1 class="font-luxury text-2xl font-bold tracking-wide">JogJAGO</h1>
        </div>
        
        <div>
            @auth
                <a href="{{ route('admin.dashboard') }}" class="font-tech text-xs tracking-widest bg-white/10 hover:bg-white/20 px-6 py-2.5 rounded backdrop-blur transition-all border border-white/20">KEMBALI KE DASHBOARD</a>
            @endauth
        </div>
    </nav>

    <header class="hero-pattern min-h-[60vh] flex flex-col justify-center items-center text-center px-4 relative overflow-hidden">
        <div class="absolute inset-0 bg-black/40"></div>
        <div class="relative z-10 mt-16 max-w-3xl">
            <p class="font-tech text-[#C9A84C] tracking-[0.3em] text-sm mb-4">A PREMIUM VOYAGE SYSTEM</p>
            <h1 class="font-luxury text-5xl md:text-7xl text-white font-bold mb-6 leading-tight">Jelajahi Jogja Dengan <br><i class="text-[#C9A84C]">Elegansi</i> & <i class="text-[#C9A84C]">Kenyamanan</i></h1>
            <p class="text-white/70 text-lg max-w-xl mx-auto font-light">Eksklusivitas dalam setiap langkah. Temukan paket perjalanan wisata privat kelas atas yang dirancang khusus untuk Anda.</p>
        </div>
    </header>

    <section class="py-24 px-4 max-w-7xl mx-auto">
        <div class="text-center mb-16">
            <h2 class="font-luxury text-4xl font-bold mb-2">Destinasi Eksklusif Kami</h2>
            <p class="font-tech text-xs text-gold tracking-[0.2em] uppercase">Pilih Pengalaman Anda Selanjutnya</p>
        </div>

        @if($packages->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                
                @foreach($packages as $package)
                <div class="package-card bg-white rounded-xl overflow-hidden group">
                    <div class="h-64 overflow-hidden relative">
                        @if($package->image)
                            <img src="{{ asset('storage/' . $package->image) }}" alt="{{ $package->name }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        @else
                            <div class="w-full h-full bg-gray-200 flex items-center justify-center">
                                <i class="fas fa-image text-gray-400 text-3xl"></i>
                            </div>
                        @endif
                        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur text-xs font-tech font-bold px-3 py-1.5 rounded text-gray-800">
                            <i class="fas fa-users mr-1 text-gold"></i> Maks. {{ $package->capacity }} Pax
                        </div>
                    </div>
                    
                    <div class="p-8">
                        <h3 class="font-luxury text-2xl font-bold mb-2">{{ $package->name }}</h3>
                        
                        <div class="mb-6">
                            <p class="font-tech text-[0.65rem] text-gray-400 tracking-widest mb-3 uppercase">Fasilitas Termasuk:</p>
                            <ul class="space-y-2 text-sm text-gray-600">
                                @php
                                    // Memecah fasilitas berdasarkan koma menjadi array
                                    $includes = explode(',', $package->includes);
                                @endphp
                                @foreach($includes as $include)
                                    <li><i class="fas fa-check text-gold mr-2 text-xs"></i> {{ trim($include) }}</li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="border-t border-gray-100 pt-6 flex justify-between items-end">
                            <div>
                                <p class="font-tech text-[0.6rem] text-gray-400 tracking-widest uppercase mb-1">Harga Mulai</p>
                                <p class="font-luxury text-2xl font-bold text-gray-900">
                                    Rp {{ number_format($package->price, 0, ',', '.') }}
                                </p>
                            </div>
                            <button class="w-12 h-12 rounded-full bg-gold text-white flex items-center justify-center hover:scale-110 transition-transform shadow-lg">
                                <i class="fas fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </div>
                @endforeach

            </div>
        @else
            <div class="text-center py-20 border border-dashed border-gray-300 rounded-xl bg-gray-50">
                <i class="fas fa-box-open text-4xl text-gray-300 mb-4"></i>
                <h3 class="font-luxury text-2xl font-bold text-gray-500 mb-2">Belum Ada Paket Destinasi</h3>
                <p class="text-gray-400 text-sm">Silakan tambahkan paket wisata baru melalui Dashboard Admin.</p>
            </div>
        @endif
    </section>

    <footer class="bg-[#060F1C] text-center py-8 border-t border-white/10">
        <p class="font-tech text-xs tracking-widest text-white/40">&copy; {{ date('Y') }} JOGJAGO VOYAGE SYSTEMS. ALL RIGHTS RESERVED.</p>
    </footer>

</body>
</html>