<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="LingoDirect - Platform Belajar Bahasa Asing Terbaik untuk Karir Global">
    <title>@yield('title', 'LingoDirect') | Platform Belajar Bahasa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'], display: ['Plus Jakarta Sans', 'sans-serif'] },
                    colors: {
                        primary: { 50:'#eef2ff', 100:'#e0e7ff', 200:'#c7d2fe', 300:'#a5b4fc', 400:'#818cf8', 500:'#6366f1', 600:'#4f46e5', 700:'#4338ca', 800:'#3730a3', 900:'#312e81' },
                        accent:  { 50:'#fdf4ff', 100:'#fae8ff', 200:'#f5d0fe', 300:'#f0abfc', 400:'#e879f9', 500:'#d946ef', 600:'#c026d3', 700:'#a21caf', 800:'#86198f', 900:'#701a75' },
                    },
                    animation: { 'fade-in': 'fadeIn .3s ease-in-out', 'slide-up': 'slideUp .4s ease-out' },
                    keyframes: {
                        fadeIn:  { '0%': { opacity: '0' },          '100%': { opacity: '1' } },
                        slideUp: { '0%': { opacity: '0', transform: 'translateY(20px)' }, '100%': { opacity: '1', transform: 'translateY(0)' } },
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; background: #0f0f1a; }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #1a1a2e; }
        ::-webkit-scrollbar-thumb { background: #4f46e5; border-radius: 3px; }
        .glass { background: rgba(255,255,255,0.05); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.1); }
        .glass-dark { background: rgba(15,15,26,0.8); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.08); }
        .gradient-text { background: linear-gradient(135deg, #818cf8, #d946ef); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
        .nav-item { transition: all .2s ease; }
        .nav-item:hover { background: rgba(99,102,241,0.15); transform: translateX(4px); }
        .nav-item.active { background: rgba(99,102,241,0.25); border-left: 3px solid #6366f1; }
        .btn-primary { background: linear-gradient(135deg, #4f46e5, #7c3aed); transition: all .2s; }
        .btn-primary:hover { background: linear-gradient(135deg, #4338ca, #6d28d9); transform: translateY(-1px); box-shadow: 0 4px 20px rgba(79,70,229,.4); }
        .card-hover { transition: all .3s ease; }
        .card-hover:hover { transform: translateY(-4px); box-shadow: 0 12px 40px rgba(99,102,241,.2); }
    </style>
    @stack('styles')
</head>
<body class="h-full text-gray-100">
<div class="flex h-screen overflow-hidden">

    <!-- ── Sidebar ─────────────────────────────────────────── -->
    <aside class="glass-dark w-64 flex-shrink-0 flex flex-col fixed h-full z-30">
        <!-- Logo -->
        <div class="p-6 border-b border-white/10">
            <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('student.dashboard') }}" class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center text-lg font-bold shadow-lg">L</div>
                <div>
                    <div class="font-display font-bold text-lg leading-tight gradient-text">LingoDirect</div>
                    <div class="text-xs text-gray-400">{{ auth()->user()->isAdmin() ? 'Administrator' : 'Student Portal' }}</div>
                </div>
            </a>
        </div>

        <!-- Nav -->
        <nav class="flex-1 p-4 space-y-1 overflow-y-auto">
            @if(auth()->user()->isAdmin())
                <p class="text-xs text-gray-500 uppercase tracking-wider px-3 mb-2 mt-1">Manajemen</p>
                <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }} flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-gray-300 hover:text-white">
                    <span class="text-lg">📊</span> Dashboard
                </a>
                <a href="{{ route('admin.languages.index') }}" class="nav-item {{ request()->routeIs('admin.languages*') ? 'active' : '' }} flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-gray-300 hover:text-white">
                    <span class="text-lg">🌐</span> Bahasa
                </a>
                <a href="{{ route('admin.levels.index') }}" class="nav-item {{ request()->routeIs('admin.levels*') ? 'active' : '' }} flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-gray-300 hover:text-white">
                    <span class="text-lg">📈</span> Level
                </a>
                <a href="{{ route('admin.modules.index') }}" class="nav-item {{ request()->routeIs('admin.modules*') ? 'active' : '' }} flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-gray-300 hover:text-white">
                    <span class="text-lg">📚</span> Modul
                </a>
                <a href="{{ route('admin.materials.index') }}" class="nav-item {{ request()->routeIs('admin.materials*') ? 'active' : '' }} flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-gray-300 hover:text-white">
                    <span class="text-lg">📝</span> Materi
                </a>
                <a href="{{ route('admin.users.index') }}" class="nav-item {{ request()->routeIs('admin.users*') ? 'active' : '' }} flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-gray-300 hover:text-white">
                    <span class="text-lg">👥</span> Pengguna
                </a>
            @else
                <p class="text-xs text-gray-500 uppercase tracking-wider px-3 mb-2 mt-1">Belajar</p>
                <a href="{{ route('student.dashboard') }}" class="nav-item {{ request()->routeIs('student.dashboard') ? 'active' : '' }} flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-gray-300 hover:text-white">
                    <span class="text-lg">🏠</span> Dashboard
                </a>
                <a href="{{ route('student.conversation') }}" class="nav-item {{ request()->routeIs('student.conversation') ? 'active' : '' }} flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-gray-300 hover:text-white">
                    <span class="text-lg">🤖</span> AI Conversation
                </a>
            @endif
        </nav>

        <!-- User Profile -->
        <div class="p-4 border-t border-white/10">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center text-sm font-bold">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <div class="text-sm font-medium text-white truncate">{{ auth()->user()->name }}</div>
                    <div class="text-xs text-gray-400 truncate">{{ auth()->user()->email }}</div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-2 px-3 py-2 rounded-lg text-sm text-gray-400 hover:text-red-400 hover:bg-red-500/10 transition-all">
                    <span>🚪</span> Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- ── Main Content ────────────────────────────────────── -->
    <main class="flex-1 ml-64 overflow-y-auto">
        <!-- Top Bar -->
        <header class="glass-dark sticky top-0 z-20 px-8 py-4 flex items-center justify-between border-b border-white/10">
            <div>
                <h1 class="text-xl font-display font-bold text-white">@yield('page-title', 'Dashboard')</h1>
                <p class="text-xs text-gray-400 mt-0.5">@yield('page-subtitle', '')</p>
            </div>
            <div class="flex items-center gap-3">
                <span class="px-3 py-1 rounded-full text-xs font-medium {{ auth()->user()->isAdmin() ? 'bg-accent-500/20 text-accent-300' : 'bg-primary-500/20 text-primary-300' }}">
                    {{ auth()->user()->isAdmin() ? '⚡ Admin' : '🎓 Student' }}
                </span>
            </div>
        </header>

        <!-- Flash Messages -->
        <div class="px-8 pt-6">
            @if(session('success'))
                <div id="flash-success" class="mb-4 p-4 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-300 text-sm flex items-center gap-3 animate-slide-up">
                    <span class="text-xl">✅</span>
                    <span>{{ session('success') }}</span>
                    <button onclick="document.getElementById('flash-success').remove()" class="ml-auto text-emerald-400 hover:text-white">✕</button>
                </div>
            @endif
            @if(session('error'))
                <div id="flash-error" class="mb-4 p-4 rounded-xl bg-red-500/15 border border-red-500/30 text-red-300 text-sm flex items-center gap-3 animate-slide-up">
                    <span class="text-xl">⛔</span>
                    <span>{{ session('error') }}</span>
                    <button onclick="document.getElementById('flash-error').remove()" class="ml-auto text-red-400 hover:text-white">✕</button>
                </div>
            @endif
        </div>

        <!-- Page Content -->
        <div class="px-8 py-6 animate-fade-in">
            @yield('content')
        </div>
    </main>
</div>
@stack('scripts')
</body>
</html>
