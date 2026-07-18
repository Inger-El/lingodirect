@extends('layouts.app')
@section('title','Tambah Materi')
@section('page-title','Tambah Materi')
@section('page-subtitle','Tambah konten pembelajaran baru')
@section('content')
<div class="max-w-3xl">
    <div class="glass rounded-2xl p-6">
        <form method="POST" action="{{ route('admin.materials.store') }}" class="space-y-5">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1.5">Modul *</label>
                    <select name="module_id" required class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-indigo-500">
                        <option value="">-- Pilih Modul --</option>
                        @foreach($modules as $mod)
                            <option value="{{ $mod->id }}" {{ old('module_id') == $mod->id ? 'selected' : '' }}>
                                [{{ $mod->level->language->name ?? '' }} / {{ $mod->level->name }}] {{ $mod->title }}
                            </option>
                        @endforeach
                    </select>
                    @error('module_id')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1.5">Tipe Materi *</label>
                    <select name="type" required class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-indigo-500">
                        <option value="">-- Pilih Tipe --</option>
                        <option value="vocab"    {{ old('type')=='vocab' ? 'selected' : '' }}>📚 Vocabulary</option>
                        <option value="grammar"  {{ old('type')=='grammar' ? 'selected' : '' }}>📖 Grammar</option>
                        <option value="pronounce" {{ old('type')=='pronounce' ? 'selected' : '' }}>🔊 Pronunciation</option>
                    </select>
                    @error('type')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1.5">Konten (JSON) *</label>
                <textarea name="content_data" id="content_data" rows="14"
                          class="w-full bg-gray-900/60 border border-white/10 rounded-xl px-4 py-3 text-green-300 text-xs font-mono focus:outline-none focus:border-indigo-500 resize-none"
                          placeholder='Contoh untuk vocab:&#10;{&#10;  "words": [&#10;    {"word": "Hello", "translation": "Halo", "example": "Hello, how are you?"},&#10;    {"word": "Goodbye", "translation": "Selamat tinggal", "example": "Goodbye, see you tomorrow!"}&#10;  ]&#10;}'>{{ old('content_data') }}</textarea>
                @error('content_data')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                <p class="mt-1 text-xs text-gray-500">Masukkan konten dalam format JSON yang valid.</p>
            </div>

            <!-- JSON Template Buttons -->
            <div class="flex gap-2 flex-wrap">
                <button type="button" onclick="insertTemplate('vocab')" class="px-3 py-1.5 rounded-lg bg-emerald-500/20 text-emerald-300 hover:bg-emerald-500/30 text-xs transition-colors">📚 Template Vocab</button>
                <button type="button" onclick="insertTemplate('grammar')" class="px-3 py-1.5 rounded-lg bg-blue-500/20 text-blue-300 hover:bg-blue-500/30 text-xs transition-colors">📖 Template Grammar</button>
                <button type="button" onclick="insertTemplate('pronounce')" class="px-3 py-1.5 rounded-lg bg-violet-500/20 text-violet-300 hover:bg-violet-500/30 text-xs transition-colors">🔊 Template Pronounce</button>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary px-6 py-2.5 rounded-xl text-sm font-medium text-white">Simpan</button>
                <a href="{{ route('admin.materials.index') }}" class="px-6 py-2.5 rounded-xl text-sm font-medium text-gray-400 hover:text-white border border-white/10 hover:border-white/30 transition-colors">Batal</a>
            </div>
        </form>
    </div>
</div>
@push('scripts')
<script>
const templates = {
    vocab: JSON.stringify({words:[{word:"Hello",translation:"Halo",example:"Hello, nice to meet you!",phonetic:"/həˈloʊ/"},{word:"Goodbye",translation:"Selamat tinggal",example:"Goodbye, see you next time!",phonetic:"/ˌɡʊdˈbaɪ/"}]}, null, 2),
    grammar: JSON.stringify({title:"Simple Present Tense",explanation:"Digunakan untuk menyatakan fakta umum, kebiasaan, dan kejadian rutin.",structure:"Subject + Verb (s/es) + Object",rules:[{rule:"Affirmative",example:"She works at a company.",translation:"Dia bekerja di sebuah perusahaan."},{rule:"Negative",example:"He does not like coffee.",translation:"Dia tidak suka kopi."}],notes:"Tambahkan -s/-es pada verb untuk subject he/she/it."}, null, 2),
    pronounce: JSON.stringify({phrases:[{text:"Good morning",phonetic:"/ɡʊd ˈmɔːrnɪŋ/",translation:"Selamat pagi",tips:"Tekankan suku kata 'mor-ning'"},{text:"How are you?",phonetic:"/haʊ ɑːr juː/",translation:"Apa kabar?",tips:"Ucapkan 'are' dengan singkat, seperti 'ar'"}]}, null, 2)
};
function insertTemplate(type) {
    document.getElementById('content_data').value = templates[type];
}
</script>
@endpush
@endsection
