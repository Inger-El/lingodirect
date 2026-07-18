@extends('layouts.app')
@section('title', $module->title)
@section('page-title', $module->title)
@section('page-subtitle', $module->level->language->name . ' — ' . $module->level->name)

@push('styles')
<style>
.tab-btn { transition: all .25s ease; }
.tab-btn.active { background: linear-gradient(135deg, #4f46e5, #7c3aed); color: white; box-shadow: 0 4px 15px rgba(79,70,229,.35); }
.tab-content { display: none; animation: fadeIn .3s ease; }
.tab-content.active { display: block; }
.vocab-card { transition: all .2s ease; }
.vocab-card:hover { transform: translateY(-2px); }
.speak-btn { transition: all .2s ease; }
.speak-btn:hover { transform: scale(1.05); }
.speak-btn.speaking { animation: spkPulse 1s infinite; background: linear-gradient(135deg,#dc2626,#b91c1c) !important; }
@@keyframes spkPulse { 0%,100%{box-shadow:0 0 0 0 rgba(239,68,68,.4)} 50%{box-shadow:0 0 0 8px rgba(239,68,68,0)} }
@@keyframes fadeIn { from{opacity:0;transform:translateY(8px)} to{opacity:1;transform:translateY(0)} }
</style>
@endpush

@section('content')
<div class="mb-5 flex items-center justify-between">
    <a href="{{ route('student.curriculum', $module->level->language_id) }}" class="inline-flex items-center gap-2 text-sm text-gray-400 hover:text-white transition-colors">
        ← Kembali ke Kurikulum
    </a>
    @if($progress->isPassed())
        <span class="flex items-center gap-2 px-3 py-1.5 rounded-full bg-emerald-500/20 text-emerald-300 text-sm font-semibold border border-emerald-500/30">
            ✅ Lulus · Skor {{ $progress->quiz_score }}/100
        </span>
    @elseif($progress->isFailed())
        <span class="flex items-center gap-2 px-3 py-1.5 rounded-full bg-red-500/20 text-red-300 text-sm font-semibold border border-red-500/30">
            ❌ Skor {{ $progress->quiz_score }} — Belum lulus
        </span>
    @endif
</div>

<!-- Module Info Card -->
<div class="glass rounded-2xl p-5 mb-6 bg-gradient-to-r from-indigo-900/30 to-purple-900/30 border border-indigo-500/20">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-xl shadow-lg">📚</div>
            <div>
                <h2 class="text-lg font-bold text-white">{{ $module->title }}</h2>
                <p class="text-sm text-gray-400"><span class="inline-block px-1.5 py-0.5 rounded text-xs font-bold mr-1" style="background:{{ $module->level->language->flag_emoji === 'ZH' ? 'linear-gradient(135deg,#dc2626,#f59e0b)' : 'linear-gradient(135deg,#1d4ed8,#7c3aed)' }};color:#fff;">{{ $module->level->language->flag_emoji }}</span>{{ $module->level->language->name }} · {{ $module->level->name }}</p>
                @if($module->description)<p class="text-xs text-gray-500 mt-0.5">{{ $module->description }}</p>@endif
            </div>
        </div>
        <div class="text-sm text-indigo-300 font-mono bg-indigo-500/10 px-3 py-1 rounded-lg">
            TTS: {{ $langCode }}
        </div>
    </div>
</div>

<!-- Tab Navigation -->
<div class="flex gap-2 mb-6 bg-white/5 p-1 rounded-xl w-fit">
    <button id="tab-vocab-btn" onclick="switchTab('vocab')" class="tab-btn active px-5 py-2.5 rounded-lg text-sm font-semibold text-gray-300 flex items-center gap-2">
        <span>📚</span> Vocabulary
    </button>
    <button id="tab-grammar-btn" onclick="switchTab('grammar')" class="tab-btn px-5 py-2.5 rounded-lg text-sm font-semibold text-gray-300 flex items-center gap-2">
        <span>📖</span> Grammar
    </button>
    <button id="tab-pronounce-btn" onclick="switchTab('pronounce')" class="tab-btn px-5 py-2.5 rounded-lg text-sm font-semibold text-gray-300 flex items-center gap-2">
        <span>🔊</span> Pronunciation
    </button>
</div>

<!-- ── TAB: VOCABULARY ─────────────────────────────────── -->
<div id="tab-vocab" class="tab-content active">
    @if($vocabMaterial && isset($vocabMaterial->content_data['words']))
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($vocabMaterial->content_data['words'] as $item)
        <div class="vocab-card glass rounded-2xl p-5">
            <div class="flex items-start justify-between mb-3">
                <div>
                    <div class="text-xl font-bold text-white">{{ $item['word'] ?? '' }}</div>
                    @if(!empty($item['phonetic']))
                        <div class="text-xs text-indigo-300 font-mono mt-0.5">{{ $item['phonetic'] }}</div>
                    @endif
                </div>
                <button onclick="speakText('{{ addslashes($item['word'] ?? '') }}', '{{ $langCode }}', this)"
                        class="speak-btn w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-lg flex-shrink-0 shadow-md">
                    🔊
                </button>
            </div>
            <div class="px-3 py-2 rounded-xl bg-white/5 text-sm text-emerald-300 font-medium mb-3">
                {{ $item['translation'] ?? '' }}
            </div>
            @if(!empty($item['example']))
            <div class="text-xs text-gray-400 italic border-l-2 border-indigo-500/50 pl-3">
                "{{ $item['example'] }}"
                <button onclick="speakText('{{ addslashes($item['example']) }}', '{{ $langCode }}')"
                        class="ml-2 text-indigo-400 hover:text-indigo-200 transition-colors">🔉</button>
            </div>
            @endif
        </div>
        @endforeach
    </div>
    @else
    <div class="glass rounded-2xl p-12 text-center text-gray-400"><span class="text-4xl block mb-3">📭</span><p>Konten vocabulary belum tersedia.</p></div>
    @endif
</div>

<!-- ── TAB: GRAMMAR ───────────────────────────────────── -->
<div id="tab-grammar" class="tab-content">
    @if($grammarMaterial && $grammarMaterial->content_data)
    @php $g = $grammarMaterial->content_data @endphp
    <div class="glass rounded-2xl p-6">
        @if(!empty($g['title']))<h3 class="text-xl font-bold text-white mb-2">{{ $g['title'] }}</h3>@endif
        @if(!empty($g['explanation']))<p class="text-gray-300 leading-relaxed mb-5 text-sm">{{ $g['explanation'] }}</p>@endif

        @if(!empty($g['structure']))
        <div class="p-4 rounded-xl bg-indigo-500/10 border border-indigo-500/20 mb-5">
            <div class="text-xs text-indigo-400 font-semibold uppercase tracking-wider mb-2">Struktur Kalimat</div>
            <div class="text-indigo-200 font-mono text-sm font-bold">{{ $g['structure'] }}</div>
        </div>
        @endif

        @if(!empty($g['rules']))
        <div class="mb-5">
            <h4 class="text-sm font-semibold text-gray-300 uppercase tracking-wider mb-3">Aturan & Contoh</h4>
            <div class="space-y-3">
                @foreach($g['rules'] as $rule)
                <div class="glass rounded-xl p-4">
                    @if(!empty($rule['rule']))<div class="text-xs font-semibold text-purple-300 uppercase mb-1.5">{{ $rule['rule'] }}</div>@endif
                    @if(!empty($rule['example']))
                    <div class="flex items-center gap-3">
                        <div class="text-sm text-white font-medium flex-1">{{ $rule['example'] }}</div>
                        <button onclick="speakText('{{ addslashes($rule['example']) }}', '{{ $langCode }}')"
                                class="speak-btn w-8 h-8 rounded-lg bg-purple-500/20 flex items-center justify-center text-sm hover:bg-purple-500/40 transition-colors flex-shrink-0">🔊</button>
                    </div>
                    @endif
                    @if(!empty($rule['translation']))<div class="text-xs text-gray-400 mt-1.5 italic">→ {{ $rule['translation'] }}</div>@endif
                </div>
                @endforeach
            </div>
        </div>
        @endif

        @if(!empty($g['notes']))
        <div class="p-4 rounded-xl bg-amber-500/10 border border-amber-500/20">
            <div class="flex gap-2">
                <span class="text-amber-400">💡</span>
                <div>
                    <div class="text-xs font-semibold text-amber-400 mb-1">Catatan Penting</div>
                    <p class="text-sm text-amber-200/80">{{ $g['notes'] }}</p>
                </div>
            </div>
        </div>
        @endif
    </div>
    @else
    <div class="glass rounded-2xl p-12 text-center text-gray-400"><span class="text-4xl block mb-3">📭</span><p>Konten grammar belum tersedia.</p></div>
    @endif
</div>

<!-- ── TAB: PRONUNCIATION ─────────────────────────────── -->
<div id="tab-pronounce" class="tab-content">
    <div class="mb-4 p-4 rounded-xl glass border border-violet-500/20 bg-violet-500/5 flex items-center gap-3">
        <span class="text-2xl">🎧</span>
        <div>
            <p class="text-sm font-semibold text-white">Latihan Pelafalan Interaktif</p>
            <p class="text-xs text-gray-400">Klik <strong class="text-violet-300">▶ Dengarkan</strong> untuk mendengar audio native speaker</p>
        </div>
        <span class="ml-auto text-xs bg-violet-500/20 text-violet-300 px-2 py-1 rounded-lg font-mono">{{ $langCode }}</span>
    </div>

    @if($pronounceMaterial && isset($pronounceMaterial->content_data['phrases']))
    <div class="space-y-4">
        @foreach($pronounceMaterial->content_data['phrases'] as $idx => $phrase)
        <div class="glass rounded-2xl p-5 flex items-center gap-4">
            <div class="w-8 h-8 rounded-full bg-violet-500/20 flex items-center justify-center text-xs font-bold text-violet-300 flex-shrink-0">{{ $idx + 1 }}</div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-3 mb-1">
                    <span class="text-base font-bold text-white">{{ $phrase['text'] ?? '' }}</span>
                    @if(!empty($phrase['phonetic']))
                        <span class="text-xs text-violet-300 font-mono bg-violet-500/10 px-2 py-0.5 rounded">{{ $phrase['phonetic'] }}</span>
                    @endif
                </div>
                @if(!empty($phrase['translation']))<div class="text-sm text-emerald-300">→ {{ $phrase['translation'] }}</div>@endif
                @if(!empty($phrase['tips']))<div class="text-xs text-amber-300/70 mt-1.5 flex items-center gap-1"><span>💡</span>{{ $phrase['tips'] }}</div>@endif
            </div>
            <div class="flex gap-2 flex-shrink-0">
                <button onclick="speakText('{{ addslashes($phrase['text'] ?? '') }}', '{{ $langCode }}', this)"
                        class="speak-btn flex items-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-br from-violet-600 to-purple-600 text-white text-sm font-semibold shadow-md shadow-violet-500/25">
                    ▶ Dengarkan
                </button>
                <button onclick="practiceRepeat('{{ addslashes($phrase['text'] ?? '') }}', '{{ $langCode }}')"
                        class="speak-btn px-3 py-2.5 rounded-xl bg-white/10 text-gray-300 hover:text-white text-sm transition-colors" title="Ulangi 3x perlahan">🔄</button>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="glass rounded-2xl p-12 text-center text-gray-400"><span class="text-4xl block mb-3">📭</span><p>Konten pronunciation belum tersedia.</p></div>
    @endif

    <!-- TTS Controls -->
    <div class="mt-6 glass rounded-2xl p-5">
        <h4 class="text-sm font-semibold text-white mb-3">⚙️ Pengaturan Suara</h4>
        <div class="grid grid-cols-3 gap-4">
            <div><label class="text-xs text-gray-400 mb-1 block">Kecepatan</label>
                <input type="range" id="tts-rate" min="0.5" max="2" step="0.1" value="0.9" class="w-full accent-violet-500" oninput="document.getElementById('rate-val').textContent=this.value+'x'">
                <span id="rate-val" class="text-xs text-violet-300">0.9x</span></div>
            <div><label class="text-xs text-gray-400 mb-1 block">Nada</label>
                <input type="range" id="tts-pitch" min="0.5" max="2" step="0.1" value="1" class="w-full accent-violet-500" oninput="document.getElementById('pitch-val').textContent=this.value">
                <span id="pitch-val" class="text-xs text-violet-300">1</span></div>
            <div><label class="text-xs text-gray-400 mb-1 block">Volume</label>
                <input type="range" id="tts-volume" min="0" max="1" step="0.1" value="1" class="w-full accent-violet-500" oninput="document.getElementById('vol-val').textContent=Math.round(this.value*100)+'%'">
                <span id="vol-val" class="text-xs text-violet-300">100%</span></div>
        </div>
    </div>
</div>

<!-- ── QUIZ CALL-TO-ACTION ─────────────────────────────── -->
@if($quiz)
<div class="mt-8">
    @if($progress->isPassed())
    {{-- Passed State --}}
    <div class="glass rounded-2xl p-6 border border-emerald-500/30 bg-emerald-900/20 flex items-center justify-between">
        <div>
            <p class="font-bold text-emerald-300 text-lg">✅ Kuis Sudah Lulus!</p>
            <p class="text-sm text-gray-400">Skor Anda: <strong class="text-emerald-300">{{ $progress->quiz_score }}/100</strong> · Percobaan ke-{{ $progress->attempts }}</p>
        </div>
        <div class="flex gap-3">
            @if($nextModule)
            <a href="{{ route('student.module.show', $nextModule) }}" class="btn-primary px-5 py-2.5 rounded-xl text-sm font-bold text-white">
                Modul Berikutnya →
            </a>
            @endif
            <a href="{{ route('student.module.quiz', $module) }}" class="px-5 py-2.5 rounded-xl text-sm font-medium text-gray-300 border border-white/20 hover:bg-white/10 transition-colors">
                🔄 Kuis Ulang
            </a>
        </div>
    </div>

    @elseif($progress->isFailed())
    {{-- Failed State --}}
    <div class="glass rounded-2xl p-6 border border-red-500/30 bg-red-900/20 flex items-center justify-between">
        <div>
            <p class="font-bold text-red-300 text-lg">❌ Kuis Belum Lulus</p>
            <p class="text-sm text-gray-400">Skor terakhir: <strong class="text-red-300">{{ $progress->quiz_score }}/100</strong> (minimal: {{ $quiz->passing_score }}) · Percobaan: {{ $progress->attempts }}x</p>
            <p class="text-xs text-gray-500 mt-1">Pelajari ulang materi di atas, lalu coba lagi.</p>
        </div>
        <a href="{{ route('student.module.quiz', $module) }}" class="btn-primary px-6 py-3 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-red-600 to-rose-600 flex-shrink-0">
            🔄 Coba Lagi
        </a>
    </div>

    @else
    {{-- Not attempted yet --}}
    <div class="glass rounded-2xl p-6 border border-amber-500/30 bg-amber-900/20 flex items-center justify-between">
        <div>
            <p class="font-bold text-amber-300 text-lg">🏆 Siap untuk Kuis Asesmen?</p>
            <p class="text-sm text-gray-400">{{ $quiz->questions->count() }} soal · Nilai kelulusan: <strong class="text-amber-300">{{ $quiz->passing_score }}/100</strong></p>
            <p class="text-xs text-gray-500 mt-1">Lulus kuis untuk membuka modul berikutnya.</p>
        </div>
        <a href="{{ route('student.module.quiz', $module) }}" class="btn-primary px-6 py-3 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-amber-600 to-orange-600 flex-shrink-0 inline-flex items-center gap-2">
            🏆 Kerjakan Kuis →
        </a>
    </div>
    @endif
</div>
@endif

@push('scripts')
<script>
const langCode = '{{ $langCode }}';
function switchTab(name) {
    document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.getElementById('tab-' + name).classList.add('active');
    document.getElementById('tab-' + name + '-btn').classList.add('active');
}
function speakText(text, lang, btn) {
    if (!window.speechSynthesis) { alert('Browser tidak mendukung Web Speech API.'); return; }
    window.speechSynthesis.cancel();
    const utter = new SpeechSynthesisUtterance(text);
    utter.lang   = lang || langCode;
    utter.rate   = parseFloat(document.getElementById('tts-rate')?.value ?? 0.9);
    utter.pitch  = parseFloat(document.getElementById('tts-pitch')?.value ?? 1);
    utter.volume = parseFloat(document.getElementById('tts-volume')?.value ?? 1);
    if (btn) {
        const orig = btn.innerHTML;
        btn.innerHTML = '⏹ Berbicara...';
        btn.classList.add('speaking');
        utter.onend = utter.onerror = () => { btn.innerHTML = orig; btn.classList.remove('speaking'); };
    }
    window.speechSynthesis.speak(utter);
}
function practiceRepeat(text, lang) {
    if (!window.speechSynthesis) return;
    let count = 0;
    function sayOnce() {
        if (count >= 3) return;
        count++;
        const u = new SpeechSynthesisUtterance(text);
        u.lang = lang || langCode; u.rate = 0.6;
        u.onend = () => setTimeout(sayOnce, 600);
        window.speechSynthesis.speak(u);
    }
    window.speechSynthesis.cancel();
    sayOnce();
}
</script>
@endpush
@endsection
