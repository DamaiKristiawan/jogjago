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
        }

        /* Background sama dengan hero landing page */
        .bg-hero {
            background-color: #0284C7;
            background-image: repeating-linear-gradient(
                45deg,
                rgba(255,255,255,0.03) 0,
                rgba(255,255,255,0.03) 1px,
                transparent 0,
                transparent 50%
            );
            background-size: 30px 30px;
        }

        /* Garis gradien atas — sama dengan navbar landing page */
        .top-line {
            height: 4px;
            background: linear-gradient(90deg, #0284C7, #38BDF8, #F97316);
        }

        /* Card */
        .login-card {
            background: white;
            border-radius: 1.5rem;
            box-shadow: 0 25px 60px rgba(0,0,0,0.2);
            overflow: hidden;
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
            transition: border-color 0.2s, box-shadow 0.2s;
            outline: none;
            background: #F8FAFC;
        }
        .login-input:focus {
            border-color: #0284C7;
            background: white;
            box-shadow: 0 0 0 4px rgba(2,132,199,0.1);
        }
        .login-input::placeholder { color: #94A3B8; }

        /* Tombol submit — sama dengan tombol CTA landing page */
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

<body class="min-h-screen bg-hero flex items-center justify-center p-4 relative overflow-hidden">

    {{-- Lingkaran dekorasi background --}}
    <div class="absolute -top-32 -left-32 w-96 h-96 rounded-full opacity-10"
         style="background:radial-gradient(circle, white, transparent)"></div>
    <div class="absolute -bottom-32 -right-32 w-96 h-96 rounded-full opacity-10"
         style="background:radial-gradient(circle, #F97316, transparent)"></div>

    <div class="w-full max-w-md">

        {{-- Logo di atas card --}}
        <div class="text-center mb-6 fade-1">
            <div class="inline-flex items-center justify-center bg-white/15 backdrop-blur px-5 py-2.5 rounded-full gap-3 border border-white/20">
                <img src="{{ asset('images/logo.png') }}" alt="JogJAGO"
                     class="h-8 w-auto object-contain"
                     onerror="this.style.display='none';this.nextElementSibling.style.display='block'">
                <span class="text-white font-bold text-lg hidden">JogJAGO</span>
                <span class="text-white/60 text-xs font-medium tracking-widest uppercase">Admin Panel</span>
            </div>
        </div>

        {{-- Card --}}
        <div class="login-card fade-2">

            {{-- Garis warna atas --}}
            <div class="top-line"></div>

            <div class="p-8">

                {{-- Heading --}}
                <div class="text-center mb-8 fade-3">
                    <div class="w-14 h-14 rounded-2xl flex items-center justify-center mx-auto mb-4"
                         style="background:linear-gradient(135deg,#0284C7,#0EA5E9)">
                        <i class="fas fa-shield-alt text-white text-xl"></i>
                    </div>
                    <h1 class="text-2xl font-bold text-slate-800">Selamat Datang!</h1>
                    <p class="text-slate-400 text-sm mt-1">Masuk ke panel admin JogJAGO</p>
                </div>

                {{-- Error --}}
                @if($errors->any())
                <div class="mb-5 px-4 py-3 rounded-xl flex items-center gap-2 text-sm"
                     style="background:#FEF2F2;border:1.5px solid #FECACA;color:#DC2626">
                    <i class="fas fa-exclamation-circle flex-shrink-0"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
                @endif

                {{-- Form --}}
                <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-5">
                    @csrf

                    {{-- Email --}}
                    <div class="fade-4">
                        <label class="block text-xs font-bold text-slate-600 mb-2 tracking-wider uppercase">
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
                    <div class="fade-4">
                        <label class="block text-xs font-bold text-slate-600 mb-2 tracking-wider uppercase">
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
                    <div class="fade-5 pt-2">
                        <button type="submit" class="btn-login">
                            <i class="fas fa-sign-in-alt mr-2"></i> Masuk ke Dashboard
                        </button>
                    </div>
                </form>

                {{-- Back to landing page --}}
                <div class="text-center mt-6 fade-5">
                    <a href="{{ route('home') }}"
                       class="text-xs text-slate-400 hover:text-blue-500 transition-colors">
                        <i class="fas fa-arrow-left mr-1"></i> Kembali ke Landing Page
                    </a>
                </div>
            </div>
        </div>

        {{-- Footer --}}
        <p class="text-center text-white/30 text-xs mt-6 fade-5">
            © {{ date('Y') }} JogJAGO Travel. All rights reserved.
        </p>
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