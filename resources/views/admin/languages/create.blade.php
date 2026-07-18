@extends('layouts.app')
@section('title','Tambah Bahasa')
@section('page-title','Tambah Bahasa')
@section('page-subtitle','Tambah bahasa baru ke platform')
@section('content')
<div class="max-w-lg">
    <div class="glass rounded-2xl p-6">
        <form method="POST" action="{{ route('admin.languages.store') }}" class="space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1.5">Nama Bahasa *</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500"
                       placeholder="e.g. English, Mandarin">
                @error('name')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1.5">Kode TTS (untuk Speech Synthesis)</label>
                <input type="text" name="code" value="{{ old('code') }}"
                       class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-indigo-500 font-mono"
                       placeholder="e.g. en-US, zh-CN">
                <p class="mt-1 text-xs text-gray-500">Digunakan untuk Web Speech API (Text-to-Speech)</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1.5">Emoji Bendera</label>
                <input type="text" name="flag_emoji" value="{{ old('flag_emoji') }}"
                       class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-indigo-500"
                       placeholder="e.g. 🇬🇧 🇨🇳">
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary px-6 py-2.5 rounded-xl text-sm font-medium text-white">Simpan</button>
                <a href="{{ route('admin.languages.index') }}" class="px-6 py-2.5 rounded-xl text-sm font-medium text-gray-400 hover:text-white border border-white/10 hover:border-white/30 transition-colors">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
