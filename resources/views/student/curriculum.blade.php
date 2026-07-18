@extends('layouts.app')
@section('title', 'Kurikulum ' . $language->name)
@section('page-title', '[' . $language->flag_emoji . '] ' . $language->name . ' — Peta Kurikulum')
@section('page-subtitle', 'Lulus kuis setiap modul (skor ≥ 80) untuk membuka level berikutnya')

@section('content')
<div class="mb-6">
    <a href="{{ route('student.dashboard') }}" class="inline-flex items-center gap-2 text-sm text-gray-400 hover:text-white transition-colors">
        ← Kembali ke Dashboard
    </a>
</div>

@foreach($levels as $level)
@php
    $levelModuleIds = $level->modules->pluck('id')->toArray();
    $levelPassed = collect($levelModuleIds)->filter(fn($id) => ($modulesStatus[$id]['status'] ?? '') === 'passed')->count();
    $levelTotal  = count($levelModuleIds);
@endphp
<div class="mb-8">
    <!-- Level Header -->
    <div class="flex items-center gap-4 mb-4">
        <div class="h-px flex-1 bg-white/10"></div>
        <div class="px-4 py-2 rounded-full glass border border-white/20 flex items-center gap-3">
            <span class="text-sm font-bold text-white">{{ $level->name }}</span>
            @if($level->description)<span class="text-gray-400 font-normal text-xs">— {{ $level->description }}</span>@endif
            <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $levelPassed === $levelTotal && $levelTotal > 0 ? 'bg-emerald-500/20 text-emerald-300' : 'bg-white/10 text-gray-400' }}">
                {{ $levelPassed }}/{{ $levelTotal }} lulus
            </span>
        </div>
        <div class="h-px flex-1 bg-white/10"></div>
    </div>

    <!-- Modules Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($level->modules as $module)
        @php
            $ms          = $modulesStatus[$module->id] ?? ['accessible'=>false,'status'=>'not_started','quiz_score'=>null,'attempts'=>0];
            $isPassed    = $ms['status'] === 'passed';
            $isFailed    = $ms['status'] === 'failed';
            $isStudying  = $ms['status'] === 'studying';
            $isAccessible = $ms['accessible'];
        @endphp
        <div class="glass rounded-2xl p-5 card-hover relative overflow-hidden
                    {{ $isPassed ? 'border-l-4 border-emerald-500' : ($isAccessible ? 'border-l-4 border-indigo-500' : 'border-l-4 border-gray-700 opacity-75') }}">

            <!-- Status Badge -->
            <div class="absolute top-4 right-4">
                @if($isPassed)
                    <span class="px-2.5 py-1 rounded-full bg-emerald-500/20 text-emerald-300 text-xs font-semibold flex items-center gap-1">✅ Lulus <span class="opacity-70">{{ $ms['quiz_score'] }}</span></span>
                @elseif($isFailed)
                    <span class="px-2.5 py-1 rounded-full bg-red-500/20 text-red-300 text-xs font-semibold flex items-center gap-1">❌ <span>{{ $ms['quiz_score'] }}/100</span></span>
                @elseif($isStudying)
                    <span class="px-2.5 py-1 rounded-full bg-blue-500/20 text-blue-300 text-xs font-semibold">📖 Belajar</span>
                @elseif($isAccessible)
                    <span class="px-2.5 py-1 rounded-full bg-indigo-500/20 text-indigo-300 text-xs font-semibold">🔓 Tersedia</span>
                @else
                    <span class="px-2.5 py-1 rounded-full bg-gray-700/60 text-gray-400 text-xs font-semibold">🔒 Terkunci</span>
                @endif
            </div>

            <div class="mb-3 pr-24">
                <div class="text-xs text-gray-500 mb-1">Modul {{ $module->order_index }}</div>
                <h4 class="font-bold text-white text-base leading-snug">{{ $module->title }}</h4>
                @if($module->description)<p class="text-xs text-gray-400 mt-1 line-clamp-2">{{ $module->description }}</p>@endif
            </div>

            @if($module->prerequisite)
            <div class="flex items-center gap-1.5 text-xs text-amber-400/80 mb-3">
                <span>🔗</span><span>Prasyarat: <em>{{ $module->prerequisite->title }}</em></span>
            </div>
            @endif

            @if($ms['attempts'] > 0 && !$isPassed)
            <div class="flex items-center gap-1 text-xs text-gray-500 mb-3">
                <span>🔄</span> {{ $ms['attempts'] }}x percobaan
            </div>
            @endif

            @if($isPassed)
                <div class="flex gap-2">
                    <a href="{{ route('student.module.show', $module) }}"
                       class="flex-1 block text-center py-2 rounded-xl text-xs font-medium text-emerald-300 border border-emerald-500/30 hover:bg-emerald-500/10 transition-colors">
                        📖 Pelajari Lagi
                    </a>
                    <a href="{{ route('student.module.quiz', $module) }}"
                       class="flex-1 block text-center py-2 rounded-xl text-xs font-medium text-gray-400 border border-white/10 hover:bg-white/10 transition-colors">
                        🏆 Kuis Ulang
                    </a>
                </div>
            @elseif($isFailed)
                <div class="flex gap-2">
                    <a href="{{ route('student.module.show', $module) }}"
                       class="flex-1 block text-center py-2 rounded-xl text-xs font-medium text-gray-300 border border-white/10 hover:bg-white/10 transition-colors">
                        📖 Pelajari Ulang
                    </a>
                    <a href="{{ route('student.module.quiz', $module) }}"
                       class="flex-1 block text-center py-2 rounded-xl text-xs font-medium text-white bg-gradient-to-r from-red-600 to-rose-600 hover:opacity-90 transition-opacity">
                        🔄 Coba Lagi
                    </a>
                </div>
            @elseif($isAccessible)
                <a href="{{ route('student.module.show', $module) }}"
                   class="btn-primary w-full block text-center py-2 rounded-xl text-xs font-medium text-white">
                    📖 Mulai Belajar →
                </a>
            @else
                <button disabled class="w-full block text-center py-2 rounded-xl text-xs font-medium text-gray-600 bg-white/5 cursor-not-allowed">
                    🔒 Lulus prasyarat dahulu
                </button>
            @endif
        </div>
        @endforeach
    </div>
</div>
@endforeach
@endsection
