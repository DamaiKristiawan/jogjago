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

        /* ── Sidebar ── */
        .sidebar {
            width: 248px;
            min-height: 100vh;
            background: linear-gradient(135deg, #0284C7, #0EA5E9);
            position: fixed;
            top: 0; left: 0;
            z-index: 50;
            transition: transform 0.3s ease;
            box-shadow: 18px 0 42px rgba(2,12,27,0.18);
            display: flex;
            flex-direction: column;
        }
        .sidebar::before {
            content: '';
            position: absolute; inset: 0;
            background: linear-gradient(180deg,rgba(255,255,255,0.08) 0%,transparent 35%,rgba(255,255,255,0.03) 100%);
            pointer-events: none;
        }

        /* Sidebar links */
        .sidebar-link {
            display: flex; align-items: center; gap: 0.8rem;
            padding: 0.75rem 0.9rem;
            border-radius: 0.9rem;
            color: rgba(255,255,255,0.68);
            font-size: 0.875rem; font-weight: 500;
            transition: all 0.2s ease;
            margin-bottom: 0.25rem;
            position: relative;
        }
        .sidebar-link:hover { background: rgba(255,255,255,0.12); color: #fff; transform: translateX(2px); }
        .sidebar-link.active {
            background: linear-gradient(135deg,#f59e0b,#f97316);
            color: white;
            box-shadow: 0 8px 20px rgba(245,158,11,0.24);
        }
        .sidebar-link .icon { width: 1.1rem; text-align: center; }
        .sidebar-link.logout { color: rgba(248,113,113,0.82); }
        .sidebar-link.logout:hover { background: rgba(248,113,113,0.12); color: #f87171; }
        .sidebar-section-title {
            font-size: 0.65rem; letter-spacing: 0.22em;
            font-weight: 600; color: rgba(255,255,255,0.34);
            text-transform: uppercase;
        }

        /* ── Main content ── */
        .main-content { margin-left: 248px; min-height: 100vh; }

        /* ── Topbar ── */
        .topbar {
            background: white;
            border-bottom: 1px solid #E2E8F0;
            padding: 0.875rem 1.25rem;
            position: sticky; top: 0; z-index: 30;
        }

        /* ── Mobile ── */
        @media (max-width: 1023px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0; }
        }

        /* ── Card ── */
        .card { background: white; border-radius: 0.75rem; border: 1px solid #E2E8F0; }

        /* ── Badge ── */
        .badge { display: inline-flex; align-items: center; padding: 0.2rem 0.65rem; border-radius: 9999px; font-size: 0.68rem; font-weight: 600; white-space: nowrap; }
        .badge-green  { background: #DCFCE7; color: #166534; }
        .badge-yellow { background: #FEF9C3; color: #854D0E; }
        .badge-red    { background: #FEE2E2; color: #991B1B; }
        .badge-blue   { background: #DBEAFE; color: #1E40AF; }
        .badge-gray   { background: #F1F5F9; color: #475569; }

        /* ── Scrollbar ── */
        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: #F1F5F9; }
        ::-webkit-scrollbar-thumb { background: #CBD5E1; border-radius: 4px; }

        /* ── Mobile bottom nav ── */
        .bottom-nav {
            display: none;
            position: fixed;
            bottom: 0; left: 0; right: 0;
            background: white;
            border-top: 1px solid #E2E8F0;
            z-index: 40;
            padding: 0.5rem 0 calc(0.5rem + env(safe-area-inset-bottom));
        }
        @media (max-width: 1023px) {
            .bottom-nav { display: flex; }
            .main-content main { padding-bottom: 5rem !important; }
        }

        .bottom-nav-item {
            flex: 1;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            gap: 3px;
            padding: 4px 8px;
            color: #94A3B8;
            font-size: 0.6rem; font-weight: 600;
            text-transform: uppercase; letter-spacing: 0.05em;
            transition: color 0.15s;
            text-decoration: none;
        }
        .bottom-nav-item.active { color: #0284C7; }
        .bottom-nav-item i { font-size: 1.1rem; }
    </style>

    @stack('styles')
</head>
<body>

{{-- ═══ SIDEBAR ═══ --}}
<aside class="sidebar" id="sidebar">

    {{-- Brand --}}
    <div class="px-4 py-4 flex-shrink-0" style="border-bottom:1px solid rgba(255,255,255,0.08)">
        <div class="flex items-center gap-3 px-2 py-2 rounded-2xl" style="background:rgba(255,255,255,0.08)">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0"
                 style="background:rgba(255,255,255,0.15)">
                <span class="text-white font-bold text-xs">JG</span>
            </div>
            <div>
                <p class="text-white font-bold text-sm leading-none">JogJAGO</p>
                <p class="text-xs mt-1" style="color:rgba(255,255,255,0.42)">Admin Panel</p>
            </div>
            {{-- Tombol tutup sidebar (mobile) --}}
            <button onclick="toggleSidebar()"
                    class="ml-auto lg:hidden text-white/50 hover:text-white transition p-1">
                <i class="fas fa-times text-sm"></i>
            </button>
        </div>
    </div>

    {{-- Nav --}}
    <nav class="p-4 flex-1 overflow-y-auto">
        <p class="sidebar-section-title mb-3 px-1">Menu</p>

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

        <div class="mt-5 pt-4" style="border-top:1px solid rgba(255,255,255,0.08)">
            <p class="sidebar-section-title mb-3 px-1">Akun</p>
            <a href="{{ route('home') }}" target="_blank" class="sidebar-link">
                <i class="fas fa-globe icon"></i> Landing Page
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

{{-- Overlay --}}
<div id="sidebarOverlay"
     class="fixed inset-0 bg-black/50 z-40 hidden lg:hidden"
     onclick="toggleSidebar()"></div>

{{-- ═══ MAIN ═══ --}}
<div class="main-content">

    {{-- Topbar --}}
    <div class="topbar flex items-center justify-between gap-3">
        <div class="flex items-center gap-3 min-w-0">
            <button onclick="toggleSidebar()"
                    class="lg:hidden w-9 h-9 flex items-center justify-center rounded-xl text-slate-500 hover:bg-slate-100 transition flex-shrink-0">
                <i class="fas fa-bars"></i>
            </button>
            <div class="min-w-0">
                <h1 class="font-bold text-slate-800 text-sm leading-tight truncate">@yield('page-title', 'Dashboard')</h1>
                <p class="text-xs text-slate-400 truncate hidden sm:block">@yield('page-subtitle')</p>
            </div>
        </div>
        <div class="flex items-center gap-2 flex-shrink-0">
            <div class="text-right hidden sm:block">
                <p class="text-xs font-semibold text-slate-700 leading-tight">{{ auth()->user()->name }}</p>
                <p class="text-xs text-slate-400">Administrator</p>
            </div>
            <div class="w-9 h-9 rounded-full flex items-center justify-center text-white text-sm font-bold flex-shrink-0"
                 style="background:#0284C7">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
        </div>
    </div>

    {{-- Flash --}}
    @if(session('success'))
    <div class="mx-4 sm:mx-6 mt-4 px-4 py-3 rounded-xl flex items-center gap-2 text-sm"
         style="background:#DCFCE7;border:1px solid #86EFAC;color:#166534" id="flashMsg">
        <i class="fas fa-check-circle flex-shrink-0"></i>
        <span class="flex-1 text-xs">{{ session('success') }}</span>
        <button onclick="this.parentElement.remove()" class="opacity-50 hover:opacity-100 text-xs">✕</button>
    </div>
    @endif
    @if(session('error'))
    <div class="mx-4 sm:mx-6 mt-4 px-4 py-3 rounded-xl flex items-center gap-2 text-sm"
         style="background:#FEE2E2;border:1px solid #FCA5A5;color:#991B1B" id="flashMsg">
        <i class="fas fa-exclamation-circle flex-shrink-0"></i>
        <span class="flex-1 text-xs">{{ session('error') }}</span>
        <button onclick="this.parentElement.remove()" class="opacity-50 hover:opacity-100 text-xs">✕</button>
    </div>
    @endif

    {{-- Content --}}
    <main class="p-4 sm:p-6">
        @yield('content')
    </main>
</div>

{{-- ═══ BOTTOM NAV (mobile only) ═══ --}}
<nav class="bottom-nav">
    <a href="{{ route('admin.dashboard') }}"
       class="bottom-nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="fas fa-chart-pie"></i> Dashboard
    </a>
    <a href="{{ route('admin.paket.index') }}"
       class="bottom-nav-item {{ request()->routeIs('admin.paket.*') ? 'active' : '' }}">
        <i class="fas fa-map-marked-alt"></i> Paket
    </a>
    <a href="{{ route('admin.booking.index') }}"
       class="bottom-nav-item {{ request()->routeIs('admin.booking.*') ? 'active' : '' }}">
        <i class="fas fa-calendar-check"></i> Booking
    </a>
    <a href="{{ route('home') }}" target="_blank" class="bottom-nav-item">
        <i class="fas fa-globe"></i> Site
    </a>
</nav>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('open');
        document.getElementById('sidebarOverlay').classList.toggle('hidden');
        document.body.style.overflow =
            document.getElementById('sidebar').classList.contains('open') ? 'hidden' : '';
    }
    // Tutup sidebar kalau resize ke desktop
    window.addEventListener('resize', () => {
        if (window.innerWidth >= 1024) {
            document.getElementById('sidebar').classList.remove('open');
            document.getElementById('sidebarOverlay').classList.add('hidden');
            document.body.style.overflow = '';
        }
    });
    // Auto hide flash
    const flash = document.getElementById('flashMsg');
    if (flash) setTimeout(() => flash.remove(), 4000);
</script>

@stack('scripts')
</body>
</html>