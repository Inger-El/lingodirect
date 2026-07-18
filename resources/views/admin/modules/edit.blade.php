@extends('layouts.app')
@section('title','Edit Modul')
@section('page-title','Edit Modul')
@section('page-subtitle','Perbarui modul pembelajaran')
@section('content')
<div class="max-w-2xl">
    <div class="glass rounded-2xl p-6">
        <form method="POST" action="{{ route('admin.modules.update', $module) }}" class="space-y-5">
            @csrf @method('PUT')
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1.5">Level *</label>
                    <select name="level_id" required class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-indigo-500">
                        @foreach($levels as $level)
                            <option value="{{ $level->id }}" {{ old('level_id', $module->level_id) == $level->id ? 'selected' : '' }}>
                                {{ $level->language->flag_emoji ?? '' }} {{ $level->language->name }} – {{ $level->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1.5">Urutan *</label>
                    <input type="number" name="order_index" value="{{ old('order_index', $module->order_index) }}" required min="0"
                           class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-indigo-500">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1.5">Judul Modul *</label>
                <input type="text" name="title" value="{{ old('title', $module->title) }}" required
                       class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-indigo-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1.5">Deskripsi</label>
                <textarea name="description" rows="3"
                          class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-indigo-500 resize-none">{{ old('description', $module->description) }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1.5">Prasyarat Modul</label>
                <select name="prerequisite_module_id" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-indigo-500">
                    <option value="">-- Tidak ada prasyarat --</option>
                    @foreach($modules as $m)
                        <option value="{{ $m->id }}" {{ old('prerequisite_module_id', $module->prerequisite_module_id) == $m->id ? 'selected' : '' }}>
                            [{{ $m->level->name ?? '' }}] {{ $m->title }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary px-6 py-2.5 rounded-xl text-sm font-medium text-white">Perbarui</button>
                <a href="{{ route('admin.modules.index') }}" class="px-6 py-2.5 rounded-xl text-sm font-medium text-gray-400 hover:text-white border border-white/10 hover:border-white/30 transition-colors">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
