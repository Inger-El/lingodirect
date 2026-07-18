@extends('layouts.app')
@section('title', 'Hasil Kuis — ' . $module->title)
@section('page-title', $passed ? '🎉 Selamat, Kuis Lulus!' : '😔 Kuis Belum Lulus')
@section('page-subtitle', $module->title . ' · ' . $module->level->language->name . ' ' . $module->level->name)

@push('styles')
<style>
.correct-row { border-left: 4px solid #10b981; }
.wrong-row   { border-left: 4px solid #ef4444; }
@@keyframes scoreCount { from{transform:scale(.5);opacity:0} to{transform:scale(1);opacity:1} }
.score-ring { animation: scoreCount .5s ease-out; }
</style>
@endpush

@section('content')
<div class="max-w-3xl mx-auto">

    <!-- Score Card -->
    <div class="glass rounded-2xl p-8 mb-6 text-center
                {{ $passed ? 'bg-gradient-to-br from-emerald-900/30 to-green-900/30 border-2 border-emerald-500/40' : 'bg-gradient-to-br from-red-900/30 to-rose-900/30 border-2 border-red-500/40' }}">
        <div class="score-ring inline-flex items-center justify-center w-36 h-36 rounded-full
                    {{ $passed ? 'bg-emerald-500/20 border-4 border-emerald-500' : 'bg-red-500/20 border-4 border-red-500' }}
                    mb-6 shadow-2xl">
            <div class="text-center">
                <div class="text-5xl font-extrabold {{ $passed ? 'text-emerald-300' : 'text-red-300' }}">{{ $score }}</div>
                <div class="text-xs text-gray-400">/ 100</div>
            </div>
        </div>

        <h2 class="text-2xl font-bold text-white mb-2">
            {{ $passed ? '✅ Lulus! Modul Berikutnya Terbuka' : '❌ Belum Lulus — Coba Lagi' }}
        </h2>
        <p class="text-gray-300 mb-1">
            Nilai kelulusan: <strong class="text-amber-300">{{ $quiz->passing_score }}/100</strong> ·
            Percobaan ke-{{ $progress->attempts }}
        </p>
        @if(!$passed)
        <p class="text-sm text-red-300 mt-2">
            Anda perlu skor minimal <strong>{{ $quiz->passing_score }}</strong> untuk membuka modul berikutnya. Semangat!
        </p>
        @endif

        <!-- Action Buttons -->
        <div class="flex gap-3 justify-center mt-6">
            @if($passed)
            <a href="{{ route('student.curriculum', $module->level->language_id) }}"
               class="btn-primary px-6 py-3 rounded-xl text-sm font-bold text-white inline-flex items-center gap-2">
                🗺️ Lihat Peta Kurikulum
            </a>
            @else
            <a href="{{ route('student.module.quiz', $module) }}"
               class="btn-primary px-6 py-3 rounded-xl text-sm font-bold text-white inline-flex items-center gap-2">
                🔄 Coba Lagi Kuis
            </a>
            @endif
            <a href="{{ route('student.module.show', $module) }}"
               class="px-6 py-3 rounded-xl text-sm font-medium text-gray-300 border border-white/20 hover:bg-white/10 transition-colors inline-flex items-center gap-2">
                📖 Pelajari Ulang Materi
            </a>
        </div>
    </div>

    <!-- Detailed Breakdown -->
    <div class="glass rounded-2xl p-6">
        <h3 class="text-lg font-bold text-white mb-5">📊 Pembahasan Jawaban</h3>
        <div class="space-y-4">
            @foreach($results as $idx => $r)
            <div class="rounded-xl p-4 bg-white/5 {{ $r['is_correct'] ? 'correct-row' : 'wrong-row' }}">
                <div class="flex items-start gap-3">
                    <span class="flex-shrink-0 w-8 h-8 rounded-lg {{ $r['is_correct'] ? 'bg-emerald-500/20 text-emerald-300' : 'bg-red-500/20 text-red-300' }} text-sm font-bold flex items-center justify-center">
                        {{ $r['is_correct'] ? '✓' : '✗' }}
                    </span>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-white mb-2">{{ $r['question'] }}</p>

                        <div class="grid grid-cols-2 gap-3 text-xs">
                            <div class="p-2 rounded-lg bg-white/5">
                                <div class="text-gray-500 mb-1">Jawaban Anda</div>
                                <div class="{{ $r['is_correct'] ? 'text-emerald-300' : 'text-red-300' }} font-medium">
                                    {{ $r['user_answer'] ?: '(kosong)' }}
                                </div>
                            </div>
                            @if(!$r['is_correct'])
                            <div class="p-2 rounded-lg bg-emerald-500/10 border border-emerald-500/20">
                                <div class="text-gray-500 mb-1">Jawaban Benar</div>
                                <div class="text-emerald-300 font-medium">{{ $r['correct'] }}</div>
                            </div>
                            @endif
                        </div>

                        @if(!empty($r['explanation']))
                        <div class="mt-2 p-2 rounded-lg bg-amber-500/10 border border-amber-500/20 text-xs text-amber-200/80">
                            <span class="text-amber-400">💡 Penjelasan:</span> {{ $r['explanation'] }}
                        </div>
                        @endif
                    </div>
                    <span class="text-xs text-gray-500 flex-shrink-0">{{ $r['is_correct'] ? '+' . $r['points'] : '0' }} pts</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
