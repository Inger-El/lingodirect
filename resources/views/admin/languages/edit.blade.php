@extends('layouts.app')
@section('title','Edit Bahasa')
@section('page-title','Edit Bahasa')
@section('page-subtitle','Perbarui informasi bahasa')
@section('content')
<div class="max-w-lg">
    <div class="glass rounded-2xl p-6">
        <form method="POST" action="{{ route('admin.languages.update', $language) }}" class="space-y-5">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1.5">Nama Bahasa *</label>
                <input type="text" name="name" value="{{ old('name', $language->name) }}" required
                       class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-indigo-500">
                @error('name')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1.5">Kode TTS</label>
                <input type="text" name="code" value="{{ old('code', $language->code) }}"
                       class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-indigo-500 font-mono">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1.5">Emoji Bendera</label>
                <input type="text" name="flag_emoji" value="{{ old('flag_emoji', $language->flag_emoji) }}"
                       class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-indigo-500">
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary px-6 py-2.5 rounded-xl text-sm font-medium text-white">Perbarui</button>
                <a href="{{ route('admin.languages.index') }}" class="px-6 py-2.5 rounded-xl text-sm font-medium text-gray-400 hover:text-white border border-white/10 hover:border-white/30 transition-colors">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
