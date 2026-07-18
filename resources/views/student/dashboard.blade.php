@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Selamat Datang, ' . auth()->user()->name . '! 👋')
@section('page-subtitle', 'Pilih bahasa yang ingin Anda pelajari — lulus kuis setiap modul untuk naik level')

@section('content')

{{-- Language badge helper: renders a styled CSS badge from language code --}}
@php
function langBadge(string $code, string $size = 'lg'): string {
    $configs = [
        'EN' => ['bg' => 'linear-gradient(135deg,#1d4ed8,#7c3aed)', 'text' => 'EN', 'sub' => 'ENG'],
        'ZH' => ['bg' => 'linear-gradient(135deg,#dc2626,#f59e0b)', 'text' => '中', 'sub' => 'ZHN'],
    ];
    $c = $configs[$code] ?? ['bg' => 'linear-gradient(135deg,#374151,#6b7280)', 'text' => strtoupper(substr($code,0,2)), 'sub' => ''];
    $dim = $size === 'lg' ? '64px' : '40px';
    $fs  = $size === 'lg' ? '22px' : '14px';
    return "<div style=\"width:{$dim};height:{$dim};background:{$c['bg']};border-radius:14px;display:flex;align-items:center;justify-content:center;font-weight:900;font-size:{$fs};color:#fff;letter-spacing:-1px;flex-shrink:0;box-shadow:0 4px 15px rgba(0,0,0,.35);\">{$c['text']}</div>";
}
@endphp

<!-- Progress Overview -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-8">
    @foreach($languages as $lang)
    @php $prog = $languageProgress[$lang->id] @endphp
    <div class="glass rounded-2xl p-6 card-hover">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center gap-4">
                {!! langBadge($lang->flag_emoji ?? 'EN', 'lg') !!}
                <div>
                    <h3 class="text-xl font-bold text-white">{{ $lang->name }}</h3>
                    <p class="text-xs text-gray-400 mt-0.5">{{ $lang->levels_count }} level · {{ $prog['total'] }} modul</p>
                </div>
            </div>
            <div class="text-right">
                <div class="text-3xl font-extrabold {{ $prog['percent'] >= 80 ? 'text-emerald-400' : ($prog['percent'] >= 50 ? 'text-amber-400' : 'text-indigo-400') }}">
                    {{ $prog['percent'] }}%
                </div>
                <div class="text-xs text-gray-500">selesai</div>
            </div>
        </div>

        <!-- Progress Bar -->
        <div class="relative mb-3">
            <div class="w-full bg-white/10 rounded-full h-3 overflow-hidden">
                <div class="h-3 rounded-full transition-all duration-700
                            {{ $prog['percent'] >= 80 ? 'bg-gradient-to-r from-emerald-500 to-green-400' : ($prog['percent'] >= 50 ? 'bg-gradient-to-r from-amber-500 to-orange-400' : 'bg-gradient-to-r from-indigo-500 to-purple-500') }}"
                     style="width: {{ $prog['percent'] }}%">
                </div>
            </div>
        </div>

        <div class="flex items-center justify-between mb-5">
            <span class="text-xs text-gray-400">
                <span class="text-emerald-400 font-bold">{{ $prog['passed'] }}</span> / {{ $prog['total'] }} modul lulus kuis
            </span>
            @if($prog['percent'] >= 100)
            <span class="px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 text-xs font-bold">Selesai!</span>
            @elseif($prog['percent'] > 0)
            <span class="px-2 py-0.5 rounded-full bg-indigo-500/20 text-indigo-300 text-xs font-bold">Sedang Belajar</span>
            @else
            <span class="px-2 py-0.5 rounded-full bg-gray-700/60 text-gray-400 text-xs font-bold">Belum dimulai</span>
            @endif
        </div>

        <a href="{{ route('student.curriculum', $lang->id) }}"
           class="btn-primary w-full block text-center py-3 rounded-xl font-semibold text-white text-sm">
            {{ $prog['percent'] > 0 ? 'Lanjutkan Belajar' : 'Mulai Belajar' }} {{ $lang->name }}
        </a>
    </div>
    @endforeach
</div>

<!-- Quick Links -->
<div class="glass rounded-2xl p-5">
    <h3 class="text-sm font-semibold text-white mb-4">Aksi Cepat</h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

        <!-- AI Conversation Room -->
        <a href="{{ route('student.conversation') }}"
           class="flex items-center gap-4 p-4 rounded-xl bg-gradient-to-r from-indigo-900/40 to-purple-900/40 border border-indigo-500/20 hover:border-indigo-500/50 transition-all group">
            <div style="width:44px;height:44px;background:linear-gradient(135deg,#4f46e5,#9333ea);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:22px;flex-shrink:0;">
                🤖
            </div>
            <div>
                <div class="text-sm font-bold text-white">AI Conversation Room</div>
                <div class="text-xs text-gray-400">Asesmen percakapan dengan AI Assessor</div>
            </div>
        </a>

        @foreach($languages as $lang)
        <a href="{{ route('student.curriculum', $lang->id) }}"
           class="flex items-center gap-4 p-4 rounded-xl bg-white/5 border border-white/10 hover:border-white/20 transition-all group">
            {!! langBadge($lang->flag_emoji ?? 'EN', 'sm') !!}
            <div>
                <div class="text-sm font-bold text-white">Kurikulum {{ $lang->name }}</div>
                <div class="text-xs text-gray-400">{{ $lang->levels_count }} level tersedia</div>
            </div>
        </a>
        @endforeach
    </div>
</div>
@endsection
