@extends('layouts.app')
@section('title','Kelola Pengguna')
@section('page-title','Pengguna')
@section('page-subtitle','Manajemen akun pengguna')
@section('content')
<div class="flex justify-end mb-6">
    <a href="{{ route('admin.users.create') }}" class="btn-primary px-5 py-2.5 rounded-xl text-sm font-medium text-white inline-flex items-center gap-2">
        <span>+</span> Tambah User
    </a>
</div>
<div class="glass rounded-2xl overflow-hidden">
    <table class="w-full text-sm">
        <thead><tr class="border-b border-white/10 bg-white/5">
            <th class="text-left px-6 py-4 text-gray-400 font-medium">#</th>
            <th class="text-left px-6 py-4 text-gray-400 font-medium">Nama</th>
            <th class="text-left px-6 py-4 text-gray-400 font-medium">Email</th>
            <th class="text-left px-6 py-4 text-gray-400 font-medium">Role</th>
            <th class="text-left px-6 py-4 text-gray-400 font-medium">Terdaftar</th>
            <th class="text-right px-6 py-4 text-gray-400 font-medium">Aksi</th>
        </tr></thead>
        <tbody>
        @foreach($users as $u)
        <tr class="border-b border-white/5 hover:bg-white/5 transition-colors">
            <td class="px-6 py-3 text-gray-400">{{ $loop->iteration }}</td>
            <td class="px-6 py-3">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-xs font-bold flex-shrink-0">
                        {{ strtoupper(substr($u->name, 0, 1)) }}
                    </div>
                    <span class="font-medium text-white">{{ $u->name }}</span>
                </div>
            </td>
            <td class="px-6 py-3 text-gray-300">{{ $u->email }}</td>
            <td class="px-6 py-3">
                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $u->role === 'admin' ? 'bg-accent-500/20 text-accent-300' : 'bg-primary-500/20 text-primary-300' }}">
                    {{ $u->role === 'admin' ? '⚡ Admin' : '🎓 Student' }}
                </span>
            </td>
            <td class="px-6 py-3 text-gray-400 text-xs">{{ $u->created_at->format('d M Y') }}</td>
            <td class="px-6 py-3 text-right">
                @if($u->id !== auth()->id())
                <form method="POST" action="{{ route('admin.users.destroy', $u) }}" onsubmit="return confirm('Hapus user {{ $u->name }}?')">
                    @csrf @method('DELETE')
                    <button class="px-3 py-1.5 rounded-lg bg-red-500/20 text-red-300 hover:bg-red-500/30 text-xs transition-colors">Hapus</button>
                </form>
                @else
                <span class="text-xs text-gray-600">Akun Aktif</span>
                @endif
            </td>
        </tr>
        @endforeach
        </tbody>
    </table>
    <div class="px-6 py-3 border-t border-white/10">{{ $users->links() }}</div>
</div>
@endsection
