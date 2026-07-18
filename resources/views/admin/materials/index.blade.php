@extends('layouts.app')
@section('title','Kelola Materi')
@section('page-title','Materi')
@section('page-subtitle','Kelola konten materi per modul (Vocab, Grammar, Pronunciation)')
@section('content')
<div class="flex justify-end mb-6">
    <a href="{{ route('admin.materials.create') }}" class="btn-primary px-5 py-2.5 rounded-xl text-sm font-medium text-white inline-flex items-center gap-2">
        <span>+</span> Tambah Materi
    </a>
</div>
<div class="glass rounded-2xl overflow-hidden">
    <table class="w-full text-sm">
        <thead><tr class="border-b border-white/10 bg-white/5">
            <th class="text-left px-5 py-4 text-gray-400 font-medium">#</th>
            <th class="text-left px-5 py-4 text-gray-400 font-medium">Modul</th>
            <th class="text-left px-5 py-4 text-gray-400 font-medium">Tipe</th>
            <th class="text-left px-5 py-4 text-gray-400 font-medium">Bahasa</th>
            <th class="text-right px-5 py-4 text-gray-400 font-medium">Aksi</th>
        </tr></thead>
        <tbody>
        @forelse($materials as $mat)
        <tr class="border-b border-white/5 hover:bg-white/5 transition-colors">
            <td class="px-5 py-3 text-gray-400">{{ $loop->iteration }}</td>
            <td class="px-5 py-3 font-medium text-white max-w-xs truncate">{{ $mat->module->title }}</td>
            <td class="px-5 py-3">
                @php $colors = ['vocab'=>'bg-emerald-500/20 text-emerald-300','grammar'=>'bg-blue-500/20 text-blue-300','pronounce'=>'bg-violet-500/20 text-violet-300'] @endphp
                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $colors[$mat->type] ?? '' }}">
                    {{ ucfirst($mat->type) }}
                </span>
            </td>
            <td class="px-5 py-3 text-sm text-gray-300">{{ $mat->module->level->language->flag_emoji ?? '' }} {{ $mat->module->level->language->name ?? '' }}</td>
            <td class="px-5 py-3 text-right">
                <div class="flex items-center justify-end gap-2">
                    <a href="{{ route('admin.materials.edit', $mat) }}" class="px-3 py-1.5 rounded-lg bg-blue-500/20 text-blue-300 hover:bg-blue-500/30 text-xs transition-colors">Edit</a>
                    <form method="POST" action="{{ route('admin.materials.destroy', $mat) }}" onsubmit="return confirm('Hapus materi ini?')">
                        @csrf @method('DELETE')
                        <button class="px-3 py-1.5 rounded-lg bg-red-500/20 text-red-300 hover:bg-red-500/30 text-xs transition-colors">Hapus</button>
                    </form>
                </div>
            </td>
        </tr>
        @empty
        <tr><td colspan="5" class="px-6 py-12 text-center text-gray-400">Belum ada materi.</td></tr>
        @endforelse
        </tbody>
    </table>
    <div class="px-5 py-3 border-t border-white/10">{{ $materials->links() }}</div>
</div>
@endsection
