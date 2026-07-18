@extends('layouts.app')
@section('title','Tambah Level')
@section('page-title','Tambah Level')
@section('page-subtitle','Buat level pembelajaran baru')
@section('content')
<div class="max-w-lg">
    <div class="glass rounded-2xl p-6">
        <form method="POST" action="{{ route('admin.levels.store') }}" class="space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1.5">Bahasa *</label>
                <select name="language_id" required class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-indigo-500">
                    <option value="">-- Pilih Bahasa --</option>
                    @foreach($languages as $lang)
                        <option value="{{ $lang->id }}" {{ old('language_id') == $lang->id ? 'selected' : '' }}>{{ $lang->flag_emoji }} {{ $lang->name }}</option>
                    @endforeach
                </select>
                @error('language_id')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1.5">Nama Level *</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-indigo-500"
                       placeholder="e.g. CEFR A1, HSK 1">
                @error('name')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1.5">Urutan (Order Index) *</label>
                <input type="number" name="order_index" value="{{ old('order_index', 1) }}" required min="0"
                       class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-indigo-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1.5">Deskripsi</label>
                <input type="text" name="description" value="{{ old('description') }}"
                       class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-indigo-500"
                       placeholder="Deskripsi singkat level ini">
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary px-6 py-2.5 rounded-xl text-sm font-medium text-white">Simpan</button>
                <a href="{{ route('admin.levels.index') }}" class="px-6 py-2.5 rounded-xl text-sm font-medium text-gray-400 hover:text-white border border-white/10 hover:border-white/30 transition-colors">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
