@extends('layouts.app')
@section('title','Kelola Modul')
@section('page-title','Modul')
@section('page-subtitle','Kelola modul pembelajaran dengan sistem prasyarat')
@section('content')
<div class="flex justify-end mb-6">
    <a href="{{ route('admin.modules.create') }}" class="btn-primary px-5 py-2.5 rounded-xl text-sm font-medium text-white inline-flex items-center gap-2">
        <span>+</span> Tambah Modul
    </a>
</div>
<div class="glass rounded-2xl overflow-hidden">
    <table class="w-full text-sm">
        <thead><tr class="border-b border-white/10 bg-white/5">
            <th class="text-left px-5 py-4 text-gray-400 font-medium">#</th>
            <th class="text-left px-5 py-4 text-gray-400 font-medium">Bahasa / Level</th>
            <th class="text-left px-5 py-4 text-gray-400 font-medium">Judul Modul</th>
            <th class="text-left px-5 py-4 text-gray-400 font-medium">Prasyarat</th>
            <th class="text-left px-5 py-4 text-gray-400 font-medium">Urutan</th>
            <th class="text-right px-5 py-4 text-gray-400 font-medium">Aksi</th>
        </tr></thead>
        <tbody>
        @forelse($modules as $module)
        <tr class="border-b border-white/5 hover:bg-white/5 transition-colors">
            <td class="px-5 py-3 text-gray-400">{{ $loop->iteration }}</td>
            <td class="px-5 py-3">
                <div class="text-xs text-gray-400">{{ $module->level->language->flag_emoji ?? '' }} {{ $module->level->language->name ?? '' }}</div>
                <div class="text-sm font-medium text-indigo-300">{{ $module->level->name }}</div>
            </td>
            <td class="px-5 py-3 font-medium text-white max-w-xs">{{ $module->title }}</td>
            <td class="px-5 py-3">
                @if($module->prerequisite)
                    <span class="flex items-center gap-1 text-xs text-amber-300">
                        <span>🔒</span> <span class="truncate max-w-32">{{ $module->prerequisite->title }}</span>
                    </span>
                @else
                    <span class="text-xs text-emerald-400">🔓 Bebas</span>
                @endif
            </td>
            <td class="px-5 py-3 text-gray-300">{{ $module->order_index }}</td>
            <td class="px-5 py-3 text-right">
                <div class="flex items-center justify-end gap-2">
                    <a href="{{ route('admin.modules.edit', $module) }}" class="px-3 py-1.5 rounded-lg bg-blue-500/20 text-blue-300 hover:bg-blue-500/30 text-xs transition-colors">Edit</a>
                    <form method="POST" action="{{ route('admin.modules.destroy', $module) }}" onsubmit="return confirm('Hapus modul ini?')">
                        @csrf @method('DELETE')
                        <button class="px-3 py-1.5 rounded-lg bg-red-500/20 text-red-300 hover:bg-red-500/30 text-xs transition-colors">Hapus</button>
                    </form>
                </div>
            </td>
        </tr>
        @empty
        <tr><td colspan="6" class="px-6 py-12 text-center text-gray-400">Belum ada modul.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
