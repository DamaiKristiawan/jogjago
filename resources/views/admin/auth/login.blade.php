<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | JogJAGO Admin Hub</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'DM Sans', sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        /* Definisi Tema (Variabel CSS Dinamis) */
        :root[data-theme="dark"] {
            --bg-overlay: rgba(6, 15, 28, 0.88); /* Tint gelap kebiruan */
            --bg-grid: linear-gradient(rgba(201,168,76,0.03) 1px, transparent 1px), linear-gradient(90deg, rgba(201,168,76,0.03) 1px, transparent 1px);
            --watermark-text: rgba(201, 168, 76, 0.05); /* Emas redup */
            --orb-color-1: rgba(201,168,76,0.08);
            --orb-color-2: rgba(11,31,58,0.9);
            --card-bg: rgba(255, 255, 255, 0.03);
            --card-border: rgba(201, 168, 76, 0.18);
            --text-main: #ffffff;
            --text-muted: rgba(201, 168, 76, 0.6);
            --input-bg: rgba(255, 255, 255, 0.04);
            --input-border: rgba(201, 168, 76, 0.2);
            --input-text: #ffffff;
            --input-placeholder: rgba(255, 255, 255, 0.2);
            --toggle-bg: rgba(255, 255, 255, 0.05);
        }

        :root[data-theme="light"] {
            --bg-overlay: rgba(253, 251, 247, 0.88); /* Tint ivory sand */
            --bg-grid: linear-gradient(rgba(166, 135, 46, 0.05) 1px, transparent 1px), linear-gradient(90deg, rgba(166, 135, 46, 0.05) 1px, transparent 1px);
            --watermark-text: rgba(166, 135, 46, 0.05); /* Emas pekat redup */
            --orb-color-1: rgba(201, 168, 76, 0.12);
            --orb-color-2: rgba(230, 220, 205, 0.5);
            --card-bg: rgba(255, 255, 255, 0.75);
            --card-border: rgba(166, 135, 46, 0.25);
            --text-main: #111827; 
            --text-muted: #8C6D1C; 
            --input-bg: rgba(255, 255, 255, 0.8);
            --input-border: rgba(166, 135, 46, 0.3);
            --input-text: #111827;
            --input-placeholder: rgba(17, 24, 39, 0.4);
            --toggle-bg: rgba(166, 135, 46, 0.1);
        }

        /* Layer Background */
        .layer-overlay {
            background-color: var(--bg-overlay);
            transition: background-color 0.5s ease;
        }
        .layer-grid {
            background-image: var(--bg-grid);
            background-size: 60px 60px;
        }
        
        /* Watermark Raksasa */
        .bg-watermark {
            font-family: 'Cormorant Garamond', serif;
            font-size: 22vw;
            font-weight: 700;
            color: var(--watermark-text);
            line-height: 1;
            white-space: nowrap;
            transition: color 0.5s ease;
            user-select: none;
            letter-spacing: -0.02em;
        }

        /* Orb pancaran cahaya */
        .orb-1 {
            position: absolute; width: 500px; height: 500px; border-radius: 50%;
            background: radial-gradient(circle, var(--orb-color-1) 0%, transparent 70%);
            top: -150px; left: -150px; pointer-events: none; transition: background 0.5s ease;
        }
        .orb-2 {
            position: absolute; width: 400px; height: 400px; border-radius: 50%;
            background: radial-gradient(circle, var(--orb-color-2) 0%, transparent 70%);
            bottom: -100px; right: -100px; pointer-events: none; transition: background 0.5s ease;
        }

        /* Card Kaca (Glassmorphism) */
        .glass-card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            transition: background 0.5s ease, border 0.5s ease;
        }

        .card-top-line { height: 2px; background: linear-gradient(90deg, transparent, #C9A84C, transparent); }

        /* Input Field Luxury */
        .luxury-input {
            width: 100%; background: var(--input-bg); border: 1.5px solid var(--input-border);
            border-radius: 4px; padding: 0.85rem 1rem 0.85rem 2.75rem; color: var(--input-text);
            font-family: 'DM Sans', sans-serif; font-size: 0.9rem; transition: all 0.25s ease; outline: none;
        }
        .luxury-input::placeholder { color: var(--input-placeholder); font-size: 0.85rem; }
        .luxury-input:focus { border-color: #C9A84C; background: rgba(201,168,76,0.06); box-shadow: 0 0 0 3px rgba(201,168,76,0.08); }

        /* Tombol Transparansi & Hover Kompas */
        .theme-switch-btn {
            background: var(--toggle-bg); border: 1px solid var(--card-border); color: var(--text-muted); transition: all 0.3s ease;
        }
        .theme-switch-btn:hover { color: #C9A84C; transform: rotate(45deg); }

        /* Tombol Submit */
        .btn-submit {
            width: 100%; background: linear-gradient(135deg, #C9A84C 0%, #A6872E 100%); color: #060F1C;
            font-family: 'DM Mono', monospace; font-weight: 600; font-size: 0.75rem; letter-spacing: 0.18em;
            text-transform: uppercase; padding: 1rem; border-radius: 3px; border: none; cursor: pointer;
            transition: all 0.25s; position: relative; overflow: hidden;
        }
        .btn-submit::before {
            content: ''; position: absolute; inset: 0; background: linear-gradient(135deg, #E4C97A 0%, #C9A84C 100%);
            opacity: 0; transition: opacity 0.25s;
        }
        .btn-submit:hover::before { opacity: 1; }
        .btn-submit:hover { transform: translateY(-1px); box-shadow: 0 8px 24px rgba(201,168,76,0.25); }
        .btn-submit span { position: relative; z-index: 1; }

        /* Animasi Fade & Misc */
        @keyframes fadeUp { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }
        .fade-up { animation: fadeUp 0.6s cubic-bezier(.25,.8,.25,1) forwards; }
        .delay-1 { animation-delay: 0.1s; opacity: 0; }
        .delay-2 { animation-delay: 0.2s; opacity: 0; }
        .delay-3 { animation-delay: 0.3s; opacity: 0; }
        .delay-4 { animation-delay: 0.4s; opacity: 0; }

        .field-label { display: block; font-family: 'DM Mono', monospace; font-size: 0.65rem; letter-spacing: 0.18em; text-transform: uppercase; color: var(--text-muted); margin-bottom: 0.5rem; transition: color 0.5s ease; }
        .toggle-pw { position: absolute; right: 1rem; top: 50%; transform: translateY(-50%); color: var(--input-placeholder); cursor: pointer; transition: color 0.2s; font-size: 0.85rem; }
        .toggle-pw:hover { color: #C9A84C; }
        .ornament { display: flex; align-items: center; gap: 0.75rem; }
        .ornament::before, .ornament::after { content: ''; flex: 1; height: 1px; }
        .ornament::before { background: linear-gradient(to right, transparent, rgba(201,168,76,0.35)); }
        .ornament::after  { background: linear-gradient(to left,  transparent, rgba(201,168,76,0.35)); }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center relative overflow-hidden">

    <div class="fixed inset-0 z-0 pointer-events-none">
        <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1542314831-c53cd4185ca2?q=80&w=2070')] bg-cover bg-center opacity-40"></div>
        
        <div class="absolute inset-0 layer-overlay"></div>
        
        <div class="absolute inset-0 layer-grid"></div>

        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 flex items-center justify-center w-full">
            <h1 class="bg-watermark">JogJAGO</h1>
        </div>
    </div>

    <div class="orb-1 z-0"></div>
    <div class="orb-2 z-0"></div>
    {{-- Switcher Mode Tema Utama --}}
    <div class="absolute top-6 right-6 z-50 fade-up">
        <button onclick="toggleTheme()" class="theme-switch-btn w-11 h-11 rounded-full flex items-center justify-center shadow-lg focus:outline-none" title="Ubah Mode Visual">
            <i class="fas fa-compass text-lg" id="themeIcon"></i>
        </button>
    </div>

    {{-- Card Login Utama --}}
    <div class="glass-card rounded-sm w-full max-w-sm mx-4 overflow-hidden shadow-2xl z-10">
        <div class="card-top-line"></div>
        <div class="p-8 md:p-10">

            {{-- Logo & Heading --}}
            <div class="text-center mb-10 fade-up delay-1">
                <div class="ornament mb-6">
                    <span class="font-mono text-xs tracking-[0.2em]" style="color:rgba(201,168,76,0.6); font-size:0.6rem">
                        EXPLORE DISCOVER Hub
                    </span>
                </div>

                <div class="inline-flex items-center justify-center w-14 h-14 mb-4" style="border:1px solid rgba(201,168,76,0.4); border-radius:2px">
                    <i class="fa-solid fa-paper-plane text-xl" style="color:#C9A84C"></i>
                </div>

                <h1 class="transition-colors duration-500" style="font-family:'Cormorant Garamond',serif; font-size:1.9rem; font-weight:600; color: var(--text-main); letter-spacing:0.02em; line-height:1">
                    JogJAGO
                </h1>
                <p style="font-family:'DM Mono',monospace; font-size:0.65rem; letter-spacing:0.22em; color:#A6872E; margin-top:0.3rem">
                    TRAVEL MANAGEMENT
                </p>
            </div>

            {{-- Alert Error --}}
            @if($errors->any())
            <div class="mb-6 px-4 py-3 fade-up delay-1" style="background:rgba(239,68,68,0.1); border:1px solid rgba(239,68,68,0.3); border-radius:3px">
                <p class="text-xs text-center" style="color:#fca5a5; font-family:'DM Mono',monospace; letter-spacing:0.05em">
                    <i class="fas fa-exclamation-circle mr-2"></i>{{ $errors->first() }}
                </p>
            </div>
            @endif

            {{-- Form Login --}}
            <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-5">
                @csrf
                <div class="fade-up delay-2">
                    <label class="field-label">Alamat E-mail</label>
                    <div class="relative">
                        <div class="absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none">
                            <i class="fas fa-passport text-xs" style="color:#C9A84C"></i>
                        </div>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus class="luxury-input" placeholder="admin@jogjago.com">
                    </div>
                </div>

                <div class="fade-up delay-3">
                    <label class="field-label">Kata Sandi</label>
                    <div class="relative">
                        <div class="absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none">
                            <i class="fas fa-key text-xs" style="color:#C9A84C"></i>
                        </div>
                        <input type="password" name="password" id="password" required class="luxury-input pr-10" placeholder="••••••••">
                        <span class="toggle-pw" onclick="togglePassword()">
                            <i class="fas fa-eye" id="eyeIcon"></i>
                        </span>
                    </div>
                </div>

                <div class="fade-up delay-4 pt-2">
                    <button type="submit" class="btn-submit">
                        <span>Masuk</span>
                    </button>
                </div>
            </form>

            <div class="mt-8 fade-up delay-4">
                <div class="ornament">
                    <span class="font-mono text-center tracking-widest" style="color: var(--text-muted); font-size:0.55rem; white-space:nowrap">
                        © {{ date('Y') }} JOGJAGO VOYAGE SYSTEMS
                    </span>
                </div>
            </div>
        </div>
    </div>

    <script>
        const root = document.documentElement;
        if (!localStorage.getItem('theme')) { localStorage.setItem('theme', 'dark'); }
        const currentTheme = localStorage.getItem('theme');
        root.setAttribute('data-theme', currentTheme);
        updateIcon(currentTheme);

        function toggleTheme() {
            const activeTheme = root.getAttribute('data-theme');
            const newTheme = activeTheme === 'dark' ? 'light' : 'dark';
            root.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateIcon(newTheme);
        }

        function updateIcon(theme) {
            const icon = document.getElementById('themeIcon');
            if (theme === 'dark') {
                icon.className = 'fas fa-compass text-lg';
                icon.style.color = '#C9A84C';
            } else {
                icon.className = 'fas fa-globe text-lg';
                icon.style.color = '#8C6D1C';
            }
        }

        function togglePassword() {
            const input = document.getElementById('password');
            const icon = document.getElementById('eyeIcon');
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            icon.className = isHidden ? 'fas fa-eye-slash' : 'fas fa-eye';
        }
    </script>
</body>
</html>