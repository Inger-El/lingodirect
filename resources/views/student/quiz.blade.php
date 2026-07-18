@extends('layouts.app')
@section('title', 'Kuis — ' . $module->title)
@section('page-title', '🏆 Kuis Asesmen')
@section('page-subtitle', $module->title . ' · ' . $module->level->language->name . ' ' . $module->level->name)

@push('styles')
<style>
.option-label { transition: all .2s ease; cursor: pointer; }
.option-label:hover { background: rgba(99,102,241,.15); border-color: rgba(99,102,241,.5); }
.option-label.selected { background: rgba(99,102,241,.25); border-color: #6366f1; box-shadow: 0 0 0 2px rgba(99,102,241,.3); }
.option-input:checked + .option-label { background: rgba(99,102,241,.25); border-color: #6366f1; }
#progress-bar-fill { transition: width .4s ease; }
@@keyframes fadeSlide { from{opacity:0;transform:translateY(16px)} to{opacity:1;transform:translateY(0)} }
.q-panel { animation: fadeSlide .3s ease; }
.timer-warn { color: #f97316; }
.timer-danger { color: #ef4444; animation: pulse 1s infinite; }
@@keyframes pulse { 0%,100%{opacity:1} 50%{opacity:.5} }
</style>
@endpush

@section('content')
<div class="max-w-3xl mx-auto">
    <!-- Header Info -->
    <div class="glass rounded-2xl p-5 mb-6 bg-gradient-to-r from-indigo-900/30 to-purple-900/30 border border-indigo-500/20 flex items-center justify-between">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-amber-500 to-orange-600 flex items-center justify-center text-xl shadow-lg">🏆</div>
            <div>
                <h2 class="font-bold text-white">{{ $quiz->title ?? 'Kuis Akhir Modul' }}</h2>
                <p class="text-sm text-gray-400">{{ $quiz->questions->count() }} soal · Nilai kelulusan: <strong class="text-amber-300">{{ $quiz->passing_score }}</strong>/100</p>
                @if($progress->attempts > 0)
                <p class="text-xs text-gray-500 mt-0.5">Percobaan ke-{{ $progress->attempts + 1 }} · Skor terakhir:
                    <span class="{{ $progress->isPassed() ? 'text-emerald-400' : 'text-red-400' }}">{{ $progress->quiz_score ?? '-' }}</span>
                </p>
                @endif
            </div>
        </div>
        <!-- Timer -->
        <div class="text-right">
            <div id="timer" class="text-2xl font-mono font-bold text-white">{{ $quiz->questions->count() * 45 }}s</div>
            <div class="text-xs text-gray-400">Waktu tersisa</div>
        </div>
    </div>

    <!-- Progress Bar -->
    <div class="mb-6">
        <div class="flex items-center justify-between text-xs text-gray-400 mb-2">
            <span>Pertanyaan <span id="q-current">1</span> dari {{ $quiz->questions->count() }}</span>
            <span id="q-score-preview" class="text-indigo-300">0 / {{ $quiz->questions->sum('points') }} poin</span>
        </div>
        <div class="w-full bg-white/10 rounded-full h-2">
            <div id="progress-bar-fill" class="h-2 rounded-full bg-gradient-to-r from-indigo-500 to-purple-500" style="width: 0%"></div>
        </div>
    </div>

    <!-- Form -->
    <form id="quiz-form" method="POST" action="{{ route('student.module.quiz.submit', $module) }}">
        @csrf

        @foreach($quiz->questions as $idx => $question)
        <div id="q-panel-{{ $idx }}" class="q-panel glass rounded-2xl p-6 mb-4 {{ $idx > 0 ? 'hidden' : '' }}">
            <div class="flex items-start gap-3 mb-5">
                <span class="flex-shrink-0 w-8 h-8 rounded-lg bg-indigo-500/20 text-indigo-300 text-sm font-bold flex items-center justify-center">{{ $idx + 1 }}</span>
                <p class="text-white font-medium leading-relaxed flex-1">{{ $question->question_text }}</p>
            </div>

            @if($question->type === 'multiple_choice')
            <div class="space-y-3">
                @foreach($question->options as $optIdx => $option)
                @php $letter = chr(65 + $optIdx) @endphp
                <label class="flex items-center gap-3">
                    <input type="radio" name="answers[{{ $question->id }}]" value="{{ $option }}"
                           class="option-input sr-only" id="opt-{{ $question->id }}-{{ $optIdx }}"
                           onchange="selectOption(this)">
                    <label for="opt-{{ $question->id }}-{{ $optIdx }}"
                           class="option-label flex-1 flex items-center gap-3 px-4 py-3 rounded-xl border border-white/10 bg-white/5 text-sm text-gray-200">
                        <span class="w-7 h-7 rounded-lg bg-white/10 flex items-center justify-center text-xs font-bold text-indigo-300 flex-shrink-0">{{ $letter }}</span>
                        {{ $option }}
                    </label>
                </label>
                @endforeach
            </div>
            @else
            {{-- fill_blank --}}
            <div>
                <input type="text" name="answers[{{ $question->id }}]"
                       class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500"
                       placeholder="Ketik jawaban Anda di sini..." autocomplete="off">
                <p class="text-xs text-gray-500 mt-1.5">💡 Tidak perlu khawatir huruf besar/kecil.</p>
            </div>
            @endif
        </div>
        @endforeach

        <!-- Navigation Buttons -->
        <div class="flex items-center justify-between mt-6">
            <button type="button" id="btn-prev" onclick="prevQuestion()" disabled
                    class="px-5 py-2.5 rounded-xl text-sm font-medium text-gray-500 bg-white/5 disabled:opacity-40 hover:bg-white/10 transition-colors">
                ← Sebelumnya
            </button>

            <div class="flex gap-2">
                @foreach($quiz->questions as $idx => $q)
                <button type="button" onclick="goTo({{ $idx }})"
                        class="q-dot w-3 h-3 rounded-full bg-white/20 hover:bg-indigo-500/50 transition-colors"
                        id="dot-{{ $idx }}" title="Soal {{ $idx + 1 }}"></button>
                @endforeach
            </div>

            <button type="button" id="btn-next" onclick="nextQuestion()"
                    class="btn-primary px-5 py-2.5 rounded-xl text-sm font-semibold text-white">
                Selanjutnya →
            </button>

            <button type="submit" id="btn-submit" class="hidden btn-primary px-6 py-2.5 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-amber-600 to-orange-600">
                🏆 Kumpulkan Jawaban
            </button>
        </div>

        <!-- Answer summary (hidden, filled by JS) -->
        <div id="answer-summary" class="hidden mt-6 glass rounded-2xl p-5 border border-amber-500/20">
            <h4 class="text-sm font-semibold text-amber-300 mb-3">📋 Ringkasan Jawaban Anda</h4>
            <div id="summary-list" class="space-y-1 text-sm text-gray-300"></div>
            <p class="text-xs text-gray-500 mt-3">Anda bisa kembali memeriksa jawaban sebelum mengumpulkan.</p>
        </div>
    </form>

    <div class="mt-4 text-center">
        <a href="{{ route('student.module.show', $module) }}" class="text-xs text-gray-500 hover:text-gray-300 transition-colors">← Kembali ke materi belajar</a>
    </div>
</div>

@push('scripts')
<script>
const totalQ   = {{ $quiz->questions->count() }};
const totalSec = totalQ * 45;
let currentQ   = 0;
let answered   = {};
let timerSec   = totalSec;
let timerEl    = document.getElementById('timer');
let timerInt   = null;

// ── Timer ─────────────────────────────────────────────────────────────────
function startTimer() {
    timerInt = setInterval(() => {
        timerSec--;
        const m = Math.floor(timerSec / 60).toString().padStart(2,'0');
        const s = (timerSec % 60).toString().padStart(2,'0');
        timerEl.textContent = `${m}:${s}`;
        if (timerSec <= 30) timerEl.className = 'text-2xl font-mono font-bold timer-danger';
        else if (timerSec <= 60) timerEl.className = 'text-2xl font-mono font-bold timer-warn';
        if (timerSec <= 0) { clearInterval(timerInt); document.getElementById('quiz-form').submit(); }
    }, 1000);
}
startTimer();

// ── Navigation ─────────────────────────────────────────────────────────────
function showPanel(idx) {
    document.querySelectorAll('.q-panel').forEach((p,i) => p.classList.toggle('hidden', i !== idx));
    document.querySelectorAll('.q-dot').forEach((d,i) => {
        d.style.background = i === idx ? '#6366f1' : (answered[i] !== undefined ? '#10b981' : '');
    });
    document.getElementById('q-current').textContent = idx + 1;
    document.getElementById('progress-bar-fill').style.width = `${((idx + 1) / totalQ) * 100}%`;
    document.getElementById('btn-prev').disabled = idx === 0;
    const isLast = idx === totalQ - 1;
    document.getElementById('btn-next').classList.toggle('hidden', isLast);
    document.getElementById('btn-submit').classList.toggle('hidden', !isLast);
    if (isLast) updateSummary();
}

function nextQuestion() { if (currentQ < totalQ - 1) { currentQ++; showPanel(currentQ); } }
function prevQuestion() { if (currentQ > 0) { currentQ--; showPanel(currentQ); } }
function goTo(idx) { currentQ = idx; showPanel(idx); }

function selectOption(input) {
    const panel = input.closest('.q-panel');
    panel.querySelectorAll('.option-label').forEach(l => l.classList.remove('selected'));
    const label = document.querySelector(`label[for="${input.id}"]`);
    if (label) label.classList.add('selected');
    answered[currentQ] = input.value;
    updateScorePreview();
}

function updateScorePreview() {
    const pts = {{ $quiz->questions->sum('points') }};
    const perQ = pts / totalQ;
    document.getElementById('q-score-preview').textContent = `${Math.round(Object.keys(answered).length * perQ)} / ${pts} poin (estimasi)`;
}

function updateSummary() {
    const list = document.getElementById('summary-list');
    const questions = @json($quiz->questions->map(fn($q) => $q->question_text)->values());
    list.innerHTML = '';
    questions.forEach((q, i) => {
        const ans = answered[i] !== undefined ? `"${answered[i]}"` : '<span class="text-red-400">Belum dijawab</span>';
        list.innerHTML += `<div class="flex gap-2"><span class="text-indigo-400 font-mono text-xs">${i+1}.</span><span class="flex-1 text-xs">${q.substring(0,60)}… → ${ans}</span></div>`;
    });
    document.getElementById('answer-summary').classList.remove('hidden');
}

// Init
showPanel(0);
</script>
@endpush
@endsection
