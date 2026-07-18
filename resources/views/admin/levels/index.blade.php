@extends('layouts.app')
@section('title','Kelola Level')
@section('page-title','Level')
@section('page-subtitle','Kelola level/tingkat pembelajaran')
@section('content')
<div class="flex justify-end mb-6">
    <a href="{{ route('admin.levels.create') }}" class="btn-primary px-5 py-2.5 rounded-xl text-sm font-medium text-white inline-flex items-center gap-2">
        <span>+</span> Tambah Level
    </a>
</div>
<div class="glass rounded-2xl overflow-hidden">
    <table class="w-full text-sm">
        <thead><tr class="border-b border-white/10 bg-white/5">
            <th class="text-left px-6 py-4 text-gray-400 font-medium">#</th>
            <th class="text-left px-6 py-4 text-gray-400 font-medium">Bahasa</th>
            <th class="text-left px-6 py-4 text-gray-400 font-medium">Nama Level</th>
            <th class="text-left px-6 py-4 text-gray-400 font-medium">Urutan</th>
            <th class="text-left px-6 py-4 text-gray-400 font-medium">Deskripsi</th>
            <th class="text-right px-6 py-4 text-gray-400 font-medium">Aksi</th>
        </tr></thead>
        <tbody>
        @forelse($levels as $level)
        <tr class="border-b border-white/5 hover:bg-white/5 transition-colors">
            <td class="px-6 py-4 text-gray-400">{{ $loop->iteration }}</td>
            <td class="px-6 py-4"><span class="text-lg mr-1">{{ $level->language->flag_emoji ?? '🌐' }}</span><span class="text-white font-medium text-sm">{{ $level->language->name }}</span></td>
            <td class="px-6 py-4"><span class="px-2.5 py-1 rounded-full bg-indigo-500/20 text-indigo-300 text-xs font-semibold">{{ $level->name }}</span></td>
            <td class="px-6 py-4 text-gray-300">{{ $level->order_index }}</td>
            <td class="px-6 py-4 text-gray-400 text-xs max-w-xs truncate">{{ $level->description ?? '-' }}</td>
            <td class="px-6 py-4 text-right">
                <div class="flex items-center justify-end gap-2">
                    <a href="{{ route('admin.levels.edit', $level) }}" class="px-3 py-1.5 rounded-lg bg-blue-500/20 text-blue-300 hover:bg-blue-500/30 text-xs transition-colors">Edit</a>
                    <form method="POST" action="{{ route('admin.levels.destroy', $level) }}" onsubmit="return confirm('Hapus level ini?')">
                        @csrf @method('DELETE')
                        <button class="px-3 py-1.5 rounded-lg bg-red-500/20 text-red-300 hover:bg-red-500/30 text-xs transition-colors">Hapus</button>
                    </form>
                </div>
            </td>
        </tr>
        @empty
        <tr><td colspan="6" class="px-6 py-12 text-center text-gray-400">Belum ada level.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
