<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') | JogJAGO</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #F1F5F9; }

        /* Sidebar */
        .sidebar {
            width: 248px;
            min-height: 100vh;
            background: linear-gradient(135deg, #0284C7, #0EA5E9);
            border: none;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 40;
            transition: transform 0.3s ease;
            box-shadow: 18px 0 42px rgba(2, 12, 27, 0.18);
        }
        .sidebar::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(255,255,255,0.08) 0%, transparent 35%, rgba(255,255,255,0.03) 100%);
            pointer-events: none;
        }
        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            padding: 0.85rem 0.95rem;
            min-height: 46px;
            border-radius: 0.95rem;
            color: rgba(255,255,255,0.68);
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.2s ease;
            margin-bottom: 0.3rem;
            position: relative;
            letter-spacing: 0.01em;
        }
        .sidebar-link:hover {
            background: rgba(255,255,255,0.12);
            color: #ffffff;
            transform: translateX(2px);
        }
        .sidebar-link.active {
            background: linear-gradient(135deg, #f59e0b 0%, #f97316 100%);
            color: white;
            box-shadow: 0 12px 26px rgba(245, 158, 11, 0.24);
        }
        .sidebar-link.active::before {
            content: '';
            position: absolute;
            left: 0.35rem;
            top: 50%;
            transform: translateY(-50%);
            width: 3px;
            height: 20px;
            border-radius: 999px;
            background: #F97316;
        }
        .sidebar-link .icon {
            width: 1.1rem;
            text-align: center;
            opacity: 0.95;
            transition: transform 0.2s ease;
        }
        .sidebar-link:hover .icon,
        .sidebar-link.active .icon {
            transform: scale(1.04);
        }
        .sidebar-section-title {
            font-size: 0.68rem;
            letter-spacing: 0.24em;
            font-weight: 600;
            color: rgba(255,255,255,0.34);
            text-transform: uppercase;
        }
        .sidebar-brand-card {
            background: linear-gradient(135deg, rgba(255,255,255,0.12) 0%, rgba(255,255,255,0.04) 100%);
            border: 1px solid rgba(255,255,255,0.08);
            box-shadow: inset 0 1px 0 rgba(255,255,255,0.06);
        }
        .sidebar-brand-icon {
            background: linear-gradient(135deg, rgba(255,255,255,0.18) 0%, rgba(255,255,255,0.08) 100%);
            box-shadow: 0 0 0 1px rgba(255,255,255,0.06), 0 8px 24px rgba(255,255,255,0.08);
        }
        .sidebar-link.logout {
            color: rgba(248,113,113,0.82);
            margin-top: 0.25rem;
        }
        .sidebar-link.logout:hover {
            background: rgba(248,113,113,0.12);
            color: #f87171;
        }

        /* Main content */
        .main-content { margin-left: 248px; min-height: 100vh; }

        /* Topbar */
        .topbar { background: white; border-bottom: 1px solid #E2E8F0; padding: 1rem 1.5rem; position: sticky; top: 0; z-index: 30; }

        /* Mobile */
        @media (max-width: 1024px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0; }
        }

        /* Card */
        .card { background: white; border-radius: 0.75rem; border: 1px solid #E2E8F0; }

        /* Badge status */
        .badge { display: inline-flex; align-items: center; padding: 0.2rem 0.75rem; border-radius: 9999px; font-size: 0.7rem; font-weight: 600; }
        .badge-green  { background: #DCFCE7; color: #166534; }
        .badge-yellow { background: #FEF9C3; color: #854D0E; }
        .badge-red    { background: #FEE2E2; color: #991B1B; }
        .badge-blue   { background: #DBEAFE; color: #1E40AF; }
        .badge-gray   { background: #F1F5F9; color: #475569; }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: #F1F5F9; }
        ::-webkit-scrollbar-thumb { background: #CBD5E1; border-radius: 4px; }
    </style>

    @stack('styles')
</head>
<body>

{{-- ═══════ SIDEBAR ═══════ --}}
<aside class="sidebar" id="sidebar">

    {{-- Logo --}}
    <div class="px-4 py-5 border-b" style="border-color:rgba(255,255,255,0.08)">
        <div class="sidebar-brand-card flex items-center gap-3 rounded-2xl px-3 py-3.5">
            <div class="sidebar-brand-icon w-11 h-11 rounded-2xl flex items-center justify-center flex-shrink-0">
                <span class="text-white font-bold text-sm">JG</span>
            </div>
            <div class="min-w-0">
                <p class="text-white font-bold text-[0.95rem] leading-none">JogJAGO</p>
                <p class="text-[0.74rem] mt-1.5 font-normal" style="color:rgba(255,255,255,0.42)">Admin Panel</p>
            </div>
        </div>
    </div>

    {{-- Menu --}}
    <nav class="p-4">
        <p class="sidebar-section-title mb-3 px-2">Menu</p>

        <a href="{{ route('admin.dashboard') }}"
           class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fas fa-chart-pie icon"></i> Dashboard
        </a>

        <a href="{{ route('admin.paket.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.paket.*') ? 'active' : '' }}">
            <i class="fas fa-map-marked-alt icon"></i> Kelola Paket
        </a>

        <a href="{{ route('admin.booking.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.booking.*') ? 'active' : '' }}">
            <i class="fas fa-calendar-check icon"></i> Kelola Booking
        </a>

        <div class="mt-6 pt-4" style="border-top:1px solid rgba(255,255,255,0.08)">
            <p class="sidebar-section-title mb-3 px-2">Akun</p>

            <a href="{{ route('home') }}" target="_blank"
               class="sidebar-link">
                <i class="fas fa-globe icon"></i> Lihat Landing Page
            </a>

            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="sidebar-link logout w-full text-left">
                    <i class="fas fa-sign-out-alt icon"></i> Logout
                </button>
            </form>
        </div>
    </nav>
</aside>

{{-- Overlay mobile --}}
<div id="sidebarOverlay"
     class="fixed inset-0 bg-black/50 z-30 hidden lg:hidden"
     onclick="toggleSidebar()"></div>

{{-- ═══════ MAIN ═══════ --}}
<div class="main-content">

    {{-- Topbar --}}
    <div class="topbar flex items-center justify-between">
        <div class="flex items-center gap-3">
            <button onclick="toggleSidebar()" class="lg:hidden text-slate-500 hover:text-slate-800">
                <i class="fas fa-bars text-lg"></i>
            </button>
            <div>
                <h1 class="font-bold text-slate-800 text-sm sm:text-base">@yield('page-title', 'Dashboard')</h1>
                <p class="text-xs text-slate-400">@yield('page-subtitle', 'Selamat datang di panel admin JogJAGO')</p>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <div class="text-right hidden sm:block">
                <p class="text-xs font-semibold text-slate-700">{{ auth()->user()->name }}</p>
                <p class="text-xs text-slate-400">Administrator</p>
            </div>
            <div class="w-9 h-9 rounded-full flex items-center justify-center text-white text-sm font-bold"
                 style="background:#0284C7">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
        </div>
    </div>

    {{-- Flash messages --}}
    @if(session('success'))
    <div class="mx-6 mt-4 px-4 py-3 rounded-lg flex items-center gap-2 text-sm"
         style="background:#DCFCE7;border:1px solid #86EFAC;color:#166534" id="flashMsg">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
        <button onclick="this.parentElement.remove()" class="ml-auto opacity-50 hover:opacity-100">✕</button>
    </div>
    @endif
    @if(session('error'))
    <div class="mx-6 mt-4 px-4 py-3 rounded-lg flex items-center gap-2 text-sm"
         style="background:#FEE2E2;border:1px solid #FCA5A5;color:#991B1B" id="flashMsg">
        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        <button onclick="this.parentElement.remove()" class="ml-auto opacity-50 hover:opacity-100">✕</button>
    </div>
    @endif

    {{-- Content --}}
    <main class="p-6">
        @yield('content')
    </main>
</div>

<script>
    function toggleSidebar() {
        const sidebar  = document.getElementById('sidebar');
        const overlay  = document.getElementById('sidebarOverlay');
        sidebar.classList.toggle('open');
        overlay.classList.toggle('hidden');
    }
    // Auto hide flash
    const flash = document.getElementById('flashMsg');
    if (flash) setTimeout(() => flash.remove(), 4000);
</script>

@stack('scripts')
</body>
</html>