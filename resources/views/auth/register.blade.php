@extends('layouts.auth')
@section('title', 'Daftar')
@section('content')
<h2 class="text-2xl font-bold text-white mb-1">Buat Akun Baru</h2>
<p class="text-gray-400 text-sm mb-6">Mulai perjalanan belajar bahasa Anda</p>

<form method="POST" action="{{ route('register') }}" class="space-y-4">
    @csrf

    <div>
        <label for="name" class="block text-sm font-medium text-gray-300 mb-1.5">Nama Lengkap</label>
        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
               class="input-field w-full rounded-xl px-4 py-3 text-white text-sm placeholder-gray-500"
               placeholder="Nama Anda">
        @error('name')
            <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="email" class="block text-sm font-medium text-gray-300 mb-1.5">Alamat Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required
               class="input-field w-full rounded-xl px-4 py-3 text-white text-sm placeholder-gray-500"
               placeholder="nama@email.com">
        @error('email')
            <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="password" class="block text-sm font-medium text-gray-300 mb-1.5">Password</label>
        <div class="relative">
            <input id="password" type="password" name="password" required
                   class="input-field w-full rounded-xl px-4 py-3 text-white text-sm placeholder-gray-500 pr-12"
                   placeholder="Minimum 8 karakter">
            <button type="button" onclick="togglePassword('password', this)"
                    class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-white text-lg transition-colors">👁</button>
        </div>
        @error('password')
            <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="password_confirmation" class="block text-sm font-medium text-gray-300 mb-1.5">Konfirmasi Password</label>
        <div class="relative">
            <input id="password_confirmation" type="password" name="password_confirmation" required
                   class="input-field w-full rounded-xl px-4 py-3 text-white text-sm placeholder-gray-500 pr-12"
                   placeholder="Ulangi password">
            <button type="button" onclick="togglePassword('password_confirmation', this)"
                    class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-white text-lg transition-colors">👁</button>
        </div>
    </div>

    <!-- Password Strength Indicator -->
    <div id="strength-bar" class="h-1 rounded-full bg-gray-700 overflow-hidden hidden">
        <div id="strength-fill" class="h-full rounded-full transition-all duration-300" style="width:0%"></div>
    </div>

    <button type="submit" class="btn-primary w-full py-3 rounded-xl font-semibold text-white text-sm mt-2">
        Daftar & Mulai Belajar →
    </button>
</form>

<p class="mt-5 text-center text-sm text-gray-400">
    Sudah punya akun?
    <a href="{{ route('login') }}" class="text-indigo-400 hover:text-indigo-300 font-medium">Masuk</a>
</p>

<script>
function togglePassword(id, btn) {
    const inp = document.getElementById(id);
    if (inp.type === 'password') { inp.type = 'text'; btn.textContent = '🙈'; }
    else { inp.type = 'password'; btn.textContent = '👁'; }
}
document.getElementById('password').addEventListener('input', function() {
    const bar = document.getElementById('strength-bar');
    const fill = document.getElementById('strength-fill');
    bar.classList.remove('hidden');
    const len = this.value.length;
    let pct = 0, color = '';
    if (len >= 16) { pct = 100; color = '#10b981'; }
    else if (len >= 12) { pct = 75; color = '#3b82f6'; }
    else if (len >= 8) { pct = 50; color = '#f59e0b'; }
    else { pct = 25; color = '#ef4444'; }
    fill.style.width = pct + '%';
    fill.style.background = color;
});
</script>
@endsection
