<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'LingoDirect') | Masuk</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #0f0f1a; }
        .gradient-text { background: linear-gradient(135deg, #818cf8, #d946ef); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
        .glass { background: rgba(255,255,255,0.05); backdrop-filter: blur(16px); border: 1px solid rgba(255,255,255,0.1); }
        .input-field { background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.12); transition: all .2s; }
        .input-field:focus { outline: none; border-color: #6366f1; background: rgba(99,102,241,0.1); box-shadow: 0 0 0 3px rgba(99,102,241,0.15); }
        .btn-primary { background: linear-gradient(135deg, #4f46e5, #7c3aed); transition: all .2s; }
        .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 8px 25px rgba(79,70,229,.45); }
        .orb { border-radius: 50%; filter: blur(80px); position: absolute; opacity: 0.35; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center text-gray-100 relative overflow-hidden">

    <!-- Background orbs -->
    <div class="orb w-96 h-96 bg-indigo-600 -top-24 -left-24"></div>
    <div class="orb w-80 h-80 bg-purple-700 -bottom-16 -right-16"></div>
    <div class="orb w-64 h-64 bg-violet-600 top-1/2 left-1/3 opacity-20"></div>

    <div class="relative z-10 w-full max-w-md px-4">
        <!-- Logo -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 shadow-2xl shadow-indigo-500/30 mb-4">
                <span class="text-3xl font-bold">L</span>
            </div>
            <h1 class="font-display text-3xl font-extrabold gradient-text" style="font-family:'Plus Jakarta Sans',sans-serif;">LingoDirect</h1>
            <p class="text-gray-400 text-sm mt-1">Platform Belajar Bahasa untuk Karir Global</p>
        </div>

        <!-- Card -->
        <div class="glass rounded-2xl p-8 shadow-2xl">
            @if(session('success'))
                <div class="mb-4 p-3 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-300 text-sm">
                    ✅ {{ session('success') }}
                </div>
            @endif
            @yield('content')
        </div>

        <p class="text-center text-gray-600 text-xs mt-6">© {{ date('Y') }} LingoDirect — UAS Pemrograman Web 2</p>
    </div>
</body>
</html>
