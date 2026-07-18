@extends('layouts.app')
@section('title','Edit Materi')
@section('page-title','Edit Materi')
@section('page-subtitle','Perbarui konten materi')
@section('content')
<div class="max-w-3xl">
    <div class="glass rounded-2xl p-6">
        <form method="POST" action="{{ route('admin.materials.update', $material) }}" class="space-y-5">
            @csrf @method('PUT')
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1.5">Modul *</label>
                    <select name="module_id" required class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-indigo-500">
                        @foreach($modules as $mod)
                            <option value="{{ $mod->id }}" {{ old('module_id', $material->module_id) == $mod->id ? 'selected' : '' }}>
                                [{{ $mod->level->language->name ?? '' }} / {{ $mod->level->name }}] {{ $mod->title }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1.5">Tipe Materi *</label>
                    <select name="type" required class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-indigo-500">
                        <option value="vocab"    {{ old('type', $material->type)=='vocab' ? 'selected' : '' }}>📚 Vocabulary</option>
                        <option value="grammar"  {{ old('type', $material->type)=='grammar' ? 'selected' : '' }}>📖 Grammar</option>
                        <option value="pronounce" {{ old('type', $material->type)=='pronounce' ? 'selected' : '' }}>🔊 Pronunciation</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1.5">Konten (JSON) *</label>
                <textarea name="content_data" rows="14"
                          class="w-full bg-gray-900/60 border border-white/10 rounded-xl px-4 py-3 text-green-300 text-xs font-mono focus:outline-none focus:border-indigo-500 resize-none">{{ old('content_data', json_encode($material->content_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) }}</textarea>
                @error('content_data')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary px-6 py-2.5 rounded-xl text-sm font-medium text-white">Perbarui</button>
                <a href="{{ route('admin.materials.index') }}" class="px-6 py-2.5 rounded-xl text-sm font-medium text-gray-400 hover:text-white border border-white/10 hover:border-white/30 transition-colors">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
