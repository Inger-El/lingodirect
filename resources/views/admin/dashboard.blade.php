@extends('layouts.app')
@section('title', 'Admin Dashboard')
@section('page-title', 'Dashboard Admin')
@section('page-subtitle', 'Ringkasan statistik platform LingoDirect')

@section('content')
<!-- Stats Grid -->
<div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4 mb-8">
    @php
    $cards = [
        ['label'=>'Total Siswa',    'value'=>$stats['totalStudents'],   'icon'=>'👥', 'color'=>'from-blue-600 to-cyan-500'],
        ['label'=>'Bahasa',         'value'=>$stats['totalLanguages'],  'icon'=>'🌐', 'color'=>'from-indigo-600 to-violet-500'],
        ['label'=>'Level',          'value'=>$stats['totalLevels'],     'icon'=>'📈', 'color'=>'from-violet-600 to-purple-500'],
        ['label'=>'Modul',          'value'=>$stats['totalModules'],    'icon'=>'📚', 'color'=>'from-purple-600 to-pink-500'],
        ['label'=>'Materi',         'value'=>$stats['totalMaterials'],  'icon'=>'📝', 'color'=>'from-pink-600 to-rose-500'],
        ['label'=>'Penyelesaian',   'value'=>$stats['completions'],     'icon'=>'🏆', 'color'=>'from-amber-600 to-orange-500'],
    ];
    @endphp
    @foreach($cards as $card)
    <div class="glass rounded-2xl p-5 card-hover">
        <div class="w-10 h-10 rounded-xl bg-gradient-to-br {{ $card['color'] }} flex items-center justify-center text-xl mb-3 shadow-lg">{{ $card['icon'] }}</div>
        <div class="text-2xl font-bold text-white">{{ $card['value'] }}</div>
        <div class="text-xs text-gray-400 mt-0.5">{{ $card['label'] }}</div>
    </div>
    @endforeach
</div>

<!-- Quick Actions -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <div class="glass rounded-2xl p-6">
        <h3 class="text-lg font-semibold text-white mb-4">⚡ Aksi Cepat</h3>
        <div class="grid grid-cols-2 gap-3">
            <a href="{{ route('admin.languages.create') }}" class="flex flex-col items-center gap-2 p-4 rounded-xl bg-white/5 hover:bg-indigo-500/20 border border-white/10 hover:border-indigo-500/50 transition-all text-center">
                <span class="text-2xl">🌐</span>
                <span class="text-xs text-gray-300 font-medium">Tambah Bahasa</span>
            </a>
            <a href="{{ route('admin.levels.create') }}" class="flex flex-col items-center gap-2 p-4 rounded-xl bg-white/5 hover:bg-violet-500/20 border border-white/10 hover:border-violet-500/50 transition-all text-center">
                <span class="text-2xl">📈</span>
                <span class="text-xs text-gray-300 font-medium">Tambah Level</span>
            </a>
            <a href="{{ route('admin.modules.create') }}" class="flex flex-col items-center gap-2 p-4 rounded-xl bg-white/5 hover:bg-purple-500/20 border border-white/10 hover:border-purple-500/50 transition-all text-center">
                <span class="text-2xl">📚</span>
                <span class="text-xs text-gray-300 font-medium">Tambah Modul</span>
            </a>
            <a href="{{ route('admin.materials.create') }}" class="flex flex-col items-center gap-2 p-4 rounded-xl bg-white/5 hover:bg-pink-500/20 border border-white/10 hover:border-pink-500/50 transition-all text-center">
                <span class="text-2xl">📝</span>
                <span class="text-xs text-gray-300 font-medium">Tambah Materi</span>
            </a>
        </div>
    </div>

    <!-- Recent Users -->
    <div class="glass rounded-2xl p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-white">👥 Siswa Terbaru</h3>
            <a href="{{ route('admin.users.index') }}" class="text-xs text-indigo-400 hover:text-indigo-300">Lihat semua →</a>
        </div>
        @forelse($recentUsers as $u)
        <div class="flex items-center gap-3 py-2.5 border-b border-white/5 last:border-0">
            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-xs font-bold flex-shrink-0">
                {{ strtoupper(substr($u->name, 0, 1)) }}
            </div>
            <div class="min-w-0">
                <div class="text-sm font-medium text-white truncate">{{ $u->name }}</div>
                <div class="text-xs text-gray-400 truncate">{{ $u->email }}</div>
            </div>
            <span class="ml-auto text-xs text-gray-500">{{ $u->created_at->diffForHumans() }}</span>
        </div>
        @empty
        <p class="text-sm text-gray-400 py-4 text-center">Belum ada siswa terdaftar.</p>
        @endforelse
    </div>
</div>
@endsection
