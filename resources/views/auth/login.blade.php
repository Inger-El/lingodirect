@extends('layouts.auth')
@section('title', 'Masuk')
@section('content')
<h2 class="text-2xl font-bold text-white mb-1">Selamat Datang!</h2>
<p class="text-gray-400 text-sm mb-6">Masuk ke akun LingoDirect Anda</p>

<form method="POST" action="{{ route('login') }}" class="space-y-4">
    @csrf

    <div>
        <label for="email" class="block text-sm font-medium text-gray-300 mb-1.5">Alamat Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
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
                   placeholder="••••••••">
            <button type="button" onclick="togglePassword('password', this)"
                    class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-white text-lg transition-colors">
                👁
            </button>
        </div>
        @error('password')
            <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex items-center">
        <input id="remember" type="checkbox" name="remember" class="w-4 h-4 rounded border-gray-600 bg-gray-800 text-indigo-500">
        <label for="remember" class="ml-2 text-sm text-gray-400">Ingat saya</label>
    </div>

    <button type="submit" id="btn-login" class="btn-primary w-full py-3 rounded-xl font-semibold text-white text-sm mt-2">
        Masuk ke Akun →
    </button>
</form>

<div class="mt-6 pt-5 border-t border-white/10 text-center">
    <p class="text-sm text-gray-400">
        Belum punya akun?
        <a href="{{ route('register') }}" class="text-indigo-400 hover:text-indigo-300 font-medium">Daftar sekarang</a>
    </p>
    <div class="mt-4 p-3 rounded-lg bg-white/5 text-left text-xs text-gray-500">
        <p class="font-medium text-gray-400 mb-1">Demo Login:</p>
        <p>Admin → <span class="text-gray-300">admin@lingodirect.com</span> / <span class="text-gray-300">password</span></p>
        <p>Student → <span class="text-gray-300">student@lingodirect.com</span> / <span class="text-gray-300">password</span></p>
    </div>
</div>

<script>
function togglePassword(id, btn) {
    const inp = document.getElementById(id);
    if (inp.type === 'password') { inp.type = 'text'; btn.textContent = '🙈'; }
    else { inp.type = 'password'; btn.textContent = '👁'; }
}
</script>
@endsection
