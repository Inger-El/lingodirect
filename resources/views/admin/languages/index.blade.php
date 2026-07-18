@extends('layouts.app')
@section('title','Kelola Bahasa')
@section('page-title','Bahasa')
@section('page-subtitle','Kelola daftar bahasa yang tersedia')
@section('content')
<div class="flex justify-between items-center mb-6">
    <div></div>
    <a href="{{ route('admin.languages.create') }}" class="btn-primary px-5 py-2.5 rounded-xl text-sm font-medium text-white inline-flex items-center gap-2">
        <span>+</span> Tambah Bahasa
    </a>
</div>

<div class="glass rounded-2xl overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-white/10 bg-white/5">
                <th class="text-left px-6 py-4 text-gray-400 font-medium">#</th>
                <th class="text-left px-6 py-4 text-gray-400 font-medium">Flag</th>
                <th class="text-left px-6 py-4 text-gray-400 font-medium">Nama Bahasa</th>
                <th class="text-left px-6 py-4 text-gray-400 font-medium">Kode TTS</th>
                <th class="text-left px-6 py-4 text-gray-400 font-medium">Jumlah Level</th>
                <th class="text-right px-6 py-4 text-gray-400 font-medium">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($languages as $lang)
            <tr class="border-b border-white/5 hover:bg-white/5 transition-colors">
                <td class="px-6 py-4 text-gray-400">{{ $loop->iteration }}</td>
                <td class="px-6 py-4 text-2xl">{{ $lang->flag_emoji ?? '🏳' }}</td>
                <td class="px-6 py-4 font-medium text-white">{{ $lang->name }}</td>
                <td class="px-6 py-4"><span class="px-2 py-1 rounded bg-indigo-500/20 text-indigo-300 text-xs font-mono">{{ $lang->code ?? '-' }}</span></td>
                <td class="px-6 py-4 text-gray-300">{{ $lang->levels_count }} level</td>
                <td class="px-6 py-4 text-right">
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('admin.languages.edit', $lang) }}" class="px-3 py-1.5 rounded-lg bg-blue-500/20 text-blue-300 hover:bg-blue-500/30 text-xs transition-colors">Edit</a>
                        <form method="POST" action="{{ route('admin.languages.destroy', $lang) }}" onsubmit="return confirm('Hapus bahasa {{ $lang->name }}? Semua level dan modul terkait akan ikut terhapus!')">
                            @csrf @method('DELETE')
                            <button class="px-3 py-1.5 rounded-lg bg-red-500/20 text-red-300 hover:bg-red-500/30 text-xs transition-colors">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="px-6 py-12 text-center text-gray-400">Belum ada bahasa. <a href="{{ route('admin.languages.create') }}" class="text-indigo-400">Tambah sekarang</a></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
