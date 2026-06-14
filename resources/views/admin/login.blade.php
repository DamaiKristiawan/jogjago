<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | JogJAGO Admin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            -webkit-font-smoothing: antialiased;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #0284C7;
            position: relative;
            overflow: hidden;
        }

        /* Background pola grid */
        body::before {
            content: '';
            position: absolute; inset: 0;
            background-image: repeating-linear-gradient(
                45deg,
                rgba(255,255,255,0.03) 0,
                rgba(255,255,255,0.03) 1px,
                transparent 0, transparent 50%
            );
            background-size: 30px 30px;
            z-index: 0;
        }

        /* Logo JogJAGO transparan di background */
        .bg-logo {
            position: absolute;
            bottom: -80px;
            right: -80px;
            width: 520px;
            height: 520px;
            object-fit: contain;
            opacity: 0.06;
            filter: brightness(0) invert(1);
            z-index: 0;
            pointer-events: none;
            transform: rotate(-10deg);
        }

        /* Logo kedua di kiri atas */
        .bg-logo-2 {
            position: absolute;
            top: -100px;
            left: -100px;
            width: 400px;
            height: 400px;
            object-fit: contain;
            opacity: 0.04;
            filter: brightness(0) invert(1);
            z-index: 0;
            pointer-events: none;
            transform: rotate(15deg);
        }

        /* Card */
        .login-card {
            position: relative;
            z-index: 10;
            background: white;
            border-radius: 1.5rem;
            box-shadow: 0 30px 70px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 420px;
            overflow: hidden;
            margin: 1rem;
        }

        /* Garis gradien atas card */
        .card-top-bar {
            height: 4px;
            background: linear-gradient(90deg, #0284C7, #38BDF8, #F97316);
            border-radius: 1.5rem 1.5rem 0 0;
        }

        /* Input */
        .login-input {
            width: 100%;
            border: 2px solid #E2E8F0;
            border-radius: 0.75rem;
            padding: 0.8rem 1rem 0.8rem 2.75rem;
            font-family: 'Poppins', sans-serif;
            font-size: 0.875rem;
            color: #1E293B;
            background: #F8FAFC;
            transition: border-color 0.2s, box-shadow 0.2s;
            outline: none;
        }
        .login-input:focus {
            border-color: #0284C7;
            background: white;
            box-shadow: 0 0 0 4px rgba(2,132,199,0.1);
        }
        .login-input::placeholder { color: #94A3B8; }

        /* Tombol */
        .btn-login {
            width: 100%;
            background: #F97316;
            color: white;
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 0.875rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            padding: 0.9rem;
            border-radius: 9999px;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 8px 20px rgba(249,115,22,0.35);
        }
        .btn-login:hover {
            background: #EA580C;
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(249,115,22,0.4);
        }
        .btn-login:active { transform: translateY(0); }

        /* Toggle password */
        .toggle-pw {
            position: absolute; right: 1rem; top: 50%;
            transform: translateY(-50%);
            color: #94A3B8; cursor: pointer;
            transition: color 0.2s; font-size: 0.85rem;
        }
        .toggle-pw:hover { color: #0284C7; }

        /* Animasi */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .fade-1 { animation: fadeUp 0.5s ease 0.1s forwards; opacity: 0; }
        .fade-2 { animation: fadeUp 0.5s ease 0.2s forwards; opacity: 0; }
        .fade-3 { animation: fadeUp 0.5s ease 0.3s forwards; opacity: 0; }
        .fade-4 { animation: fadeUp 0.5s ease 0.4s forwards; opacity: 0; }
        .fade-5 { animation: fadeUp 0.5s ease 0.5s forwards; opacity: 0; }
    </style>
</head>

<body>
    {{-- Logo transparan background kanan bawah --}}
    <img src="{{ asset('images/logo.png') }}" class="bg-logo" alt="">

    {{-- Logo transparan background kiri atas --}}
    <img src="{{ asset('images/logo.png') }}" class="bg-logo-2" alt="">

    {{-- Card Login --}}
    <div class="login-card">

        {{-- Garis atas --}}
        <div class="card-top-bar"></div>

        <div class="p-8">

            {{-- Logo + Heading --}}
            <div class="text-center mb-8 fade-1">
                {{-- Logo JogJAGO --}}
                <div class="flex justify-center mb-4">
                    <img src="{{ asset('images/logo.png') }}"
                         alt="JogJAGO"
                         class="h-16 w-auto object-contain">
                </div>
                <h1 class="text-2xl font-bold text-slate-800">Selamat Datang!</h1>
                <p class="text-slate-400 text-sm mt-1">Masuk untuk mengelola pemesanan dan paket wisata</p>
            </div>

            {{-- Error --}}
            @if($errors->any())
            <div class="mb-5 px-4 py-3 rounded-xl flex items-center gap-2 text-sm fade-1"
                 style="background:#FEF2F2;border:1.5px solid #FECACA;color:#DC2626">
                <i class="fas fa-exclamation-circle flex-shrink-0"></i>
                <span>{{ $errors->first() }}</span>
            </div>
            @endif

            {{-- Form --}}
            <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-5">
                @csrf

                {{-- Email --}}
                <div class="fade-2">
                    <label class="block text-xs font-bold text-slate-600 mb-2 uppercase tracking-wider">
                        Email
                    </label>
                    <div class="relative">
                        <div class="absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none">
                            <i class="fas fa-envelope text-sm text-slate-400"></i>
                        </div>
                        <input type="email" name="email" id="email"
                               value="{{ old('email') }}"
                               required autofocus
                               class="login-input"
                               placeholder="admin@jogjago.com">
                    </div>
                </div>

                {{-- Password --}}
                <div class="fade-3">
                    <label class="block text-xs font-bold text-slate-600 mb-2 uppercase tracking-wider">
                        Password
                    </label>
                    <div class="relative">
                        <div class="absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none">
                            <i class="fas fa-lock text-sm text-slate-400"></i>
                        </div>
                        <input type="password" name="password" id="password"
                               required
                               class="login-input pr-10"
                               placeholder="••••••••">
                        <span class="toggle-pw" onclick="togglePassword()">
                            <i class="fas fa-eye" id="eyeIcon"></i>
                        </span>
                    </div>
                </div>

                {{-- Submit --}}
                <div class="fade-4 pt-2">
                    <button type="submit" class="btn-login">
                        <i class="fas fa-sign-in-alt mr-2"></i> Masuk ke Dashboard
                    </button>
                </div>
            </form>

            {{-- Back to landing --}}
            <div class="text-center mt-6 fade-5">
                <a href="{{ route('home') }}"
                   class="text-xs text-slate-400 hover:text-blue-500 transition-colors">
                    <i class="fas fa-arrow-left mr-1"></i> Kembali ke Landing Page
                </a>
            </div>
        </div>

        {{-- Footer --}}
        <div class="pb-5 text-center fade-5">
            <p class="text-xs text-slate-300">
                © {{ date('Y') }} JogJAGO Travel. All rights reserved.
            </p>
        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const icon  = document.getElementById('eyeIcon');
            input.type  = input.type === 'password' ? 'text' : 'password';
            icon.className = input.type === 'password' ? 'fas fa-eye' : 'fas fa-eye-slash';
        }
    </script>
</body>
</html>