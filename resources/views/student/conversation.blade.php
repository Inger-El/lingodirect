@extends('layouts.app')
@section('title', 'AI Conversation Room')
@section('page-title', '🤖 AI Conversation Room')
@section('page-subtitle', 'Language Proficiency Assessor — Level Anda: ' . $userLevel)

@push('styles')
<style>
.chat-bubble { animation: slideUp .3s ease-out; }
.mic-btn { transition: all .2s ease; }
.mic-btn.recording { animation: recordPulse 1.2s infinite; background: linear-gradient(135deg, #dc2626, #b91c1c) !important; }
.mic-btn.recording::after { content:''; position:absolute; inset:-6px; border-radius:50%; border:3px solid rgba(239,68,68,.5); animation:ripple 1.2s infinite; }
@@keyframes recordPulse { 0%,100%{box-shadow:0 0 0 0 rgba(239,68,68,.5)} 50%{box-shadow:0 0 0 16px rgba(239,68,68,0)} }
@@keyframes ripple { 0%{opacity:1;transform:scale(1)} 100%{opacity:0;transform:scale(1.5)} }
.typing-dot { animation: typingBounce .8s infinite; }
.typing-dot:nth-child(2) { animation-delay:.2s; }
.typing-dot:nth-child(3) { animation-delay:.4s; }
@@keyframes typingBounce { 0%,80%,100%{transform:translateY(0)} 40%{transform:translateY(-8px)} }
@@keyframes slideUp { from{opacity:0;transform:translateY(12px)} to{opacity:1;transform:translateY(0)} }
#chat-box::-webkit-scrollbar { width:4px; }
#chat-box::-webkit-scrollbar-thumb { background:#4f46e5; border-radius:2px; }
.score-bar { transition: width .8s ease; }
.feedback-tag { animation: fadeIn .3s ease; }
@@keyframes fadeIn { from{opacity:0;transform:scale(.9)} to{opacity:1;transform:scale(1)} }
</style>
@endpush

@section('content')
<div class="grid grid-cols-1 xl:grid-cols-4 gap-6 h-[calc(100vh-220px)]">

    <!-- ── Left: Settings & Session Info ─── -->
    <div class="xl:col-span-1 space-y-4 overflow-y-auto">
        <!-- Session Config -->
        <div class="glass rounded-2xl p-4">
            <h3 class="text-sm font-semibold text-white mb-3">⚙️ Sesi Asesmen</h3>

            <div class="mb-3">
                <label class="text-xs text-gray-400 mb-1.5 block">Bahasa Target</label>
                <select id="lang-select" onchange="changeLang(this.value)"
                        class="w-full bg-white/5 border border-white/10 rounded-xl px-3 py-2.5 text-white text-sm focus:outline-none focus:border-indigo-500">
                    @foreach($languages as $lang)
                    <option value="{{ $lang->code }}" {{ $lang->code === $selectedLang ? 'selected' : '' }}>
                        [{{ $lang->flag_emoji }}] {{ $lang->name }} ({{ $lang->code }})
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="text-xs text-gray-400 mb-1.5 block">Level Asesmen</label>
                <select id="level-select"
                        class="w-full bg-white/5 border border-white/10 rounded-xl px-3 py-2.5 text-white text-sm focus:outline-none focus:border-indigo-500">
                    <option value="A1">A1 — Beginner</option>
                    <option value="A2">A2 — Elementary</option>
                    <option value="B1">B1 — Intermediate</option>
                    <option value="B2">B2 — Upper-Intermediate</option>
                    <option value="C1">C1 — Advanced</option>
                    <option value="C2">C2 — Mastery</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="text-xs text-gray-400 mb-1.5 block">Topik Percakapan</label>
                <select id="topic-select"
                        class="w-full bg-white/5 border border-white/10 rounded-xl px-3 py-2.5 text-white text-sm focus:outline-none focus:border-indigo-500">
                    <option value="daily_life">🏠 Daily Life</option>
                    <option value="workplace">💼 Workplace & Career</option>
                    <option value="travel">✈️ Travel & Culture</option>
                    <option value="academic">🎓 Academic Discussion</option>
                    <option value="negotiation">🤝 Business Negotiation</option>
                </select>
            </div>

            <button onclick="startAssessment()" id="btn-start"
                    class="btn-primary w-full py-2.5 rounded-xl text-sm font-bold text-white">
                🚀 Mulai Sesi Asesmen
            </button>
            <button onclick="resetSession()" id="btn-reset"
                    class="hidden w-full py-2 rounded-xl text-xs text-gray-400 border border-white/10 hover:bg-white/10 transition-colors mt-2">
                🔄 Reset Sesi
            </button>
        </div>

        <!-- Real-time Feedback Tags -->
        <div class="glass rounded-2xl p-4" id="feedback-panel">
            <h3 class="text-sm font-semibold text-white mb-3">📊 Feedback Real-time</h3>
            <div id="feedback-tags" class="flex flex-wrap gap-2 min-h-[40px]">
                <span class="text-xs text-gray-500 italic">Belum ada sesi aktif</span>
            </div>
        </div>

        <!-- Session Score -->
        <div class="glass rounded-2xl p-4" id="score-panel">
            <h3 class="text-sm font-semibold text-white mb-3">🏆 Skor Sesi</h3>
            <div class="space-y-3" id="score-breakdown">
                @foreach(['Tata Bahasa','Kosakata','Kelancaran','Konten'] as $aspect)
                <div>
                    <div class="flex justify-between text-xs text-gray-400 mb-1">
                        <span>{{ $aspect }}</span><span id="score-{{ Str::slug($aspect) }}-val" class="text-white">—</span>
                    </div>
                    <div class="w-full bg-white/10 rounded-full h-1.5">
                        <div id="score-{{ Str::slug($aspect) }}-bar" class="score-bar h-1.5 rounded-full bg-gradient-to-r from-indigo-500 to-purple-500" style="width:0%"></div>
                    </div>
                </div>
                @endforeach
                <div class="pt-2 border-t border-white/10 flex justify-between items-center">
                    <span class="text-sm font-semibold text-white">Total</span>
                    <span id="score-total" class="text-2xl font-extrabold gradient-text">—</span>
                </div>
            </div>
        </div>

        <!-- Instructions -->
        <div class="glass rounded-2xl p-4 bg-amber-500/5 border border-amber-500/20">
            <h4 class="text-xs font-bold text-amber-300 mb-2">📋 Cara Asesmen</h4>
            <ol class="text-xs text-gray-400 space-y-1.5 list-decimal list-inside">
                <li>Pilih bahasa, level, dan topik</li>
                <li>Klik "Mulai Sesi Asesmen"</li>
                <li>AI akan mengajukan <strong class="text-white">5 pertanyaan</strong> berurutan</li>
                <li>Balas dengan teks <strong class="text-white">atau</strong> suara (🎤)</li>
                <li>Setelah 5 jawaban → dapatkan <strong class="text-white">Skor Final 0-100</strong></li>
            </ol>
        </div>
    </div>

    <!-- ── Right: Chat Interface ─── -->
    <div class="xl:col-span-3 flex flex-col glass rounded-2xl overflow-hidden">
        <!-- Chat Header -->
        <div class="px-6 py-4 border-b border-white/10 flex items-center justify-between bg-gradient-to-r from-indigo-900/50 to-purple-900/50">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-xl shadow-lg relative">
                    🤖
                    <span id="ai-status-dot" class="absolute -bottom-0.5 -right-0.5 w-3 h-3 rounded-full bg-gray-600 border-2 border-gray-900"></span>
                </div>
                <div>
                    <div class="text-sm font-bold text-white">LingoDirect AI Assessor</div>
                    <div id="ai-status-text" class="text-xs text-gray-400">Siap memulai asesmen</div>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <span id="question-counter" class="hidden px-3 py-1 rounded-full bg-indigo-500/20 text-indigo-300 text-xs font-semibold">Q 0/5</span>
                <span id="user-level-badge" class="px-3 py-1 rounded-full bg-purple-500/20 text-purple-300 text-xs font-semibold">
                    Level: {{ $userLevel }}
                </span>
            </div>
        </div>

        <!-- Messages -->
        <div id="chat-box" class="flex-1 overflow-y-auto p-5 space-y-4 min-h-0">
            <!-- Welcome Message -->
            <div class="chat-bubble flex items-start gap-3">
                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-sm flex-shrink-0">🤖</div>
                <div class="max-w-[80%] px-4 py-3 rounded-2xl rounded-tl-none glass text-sm text-gray-200 leading-relaxed">
                    <p class="font-semibold text-indigo-300 mb-1">LingoDirect AI Assessor</p>
                    Halo! Saya adalah <strong>Language Proficiency Assessor</strong> dari LingoDirect. 👋<br><br>
                    Level terakhir Anda: <strong class="text-purple-300">{{ $userLevel }}</strong>.<br><br>
                    Pilih <strong>bahasa, level</strong>, dan <strong>topik</strong> di panel kiri, lalu klik
                    <strong class="text-indigo-300">🚀 Mulai Sesi Asesmen</strong> untuk memulai evaluasi kompetensi Anda.
                </div>
            </div>
        </div>

        <!-- Typing Indicator -->
        <div id="typing-indicator" class="hidden px-5 pb-2">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-sm">🤖</div>
                <div class="flex gap-1.5 px-4 py-3 glass rounded-2xl rounded-tl-none">
                    <span class="typing-dot w-2 h-2 rounded-full bg-indigo-400"></span>
                    <span class="typing-dot w-2 h-2 rounded-full bg-indigo-400"></span>
                    <span class="typing-dot w-2 h-2 rounded-full bg-indigo-400"></span>
                </div>
            </div>
        </div>

        <!-- Input Area -->
        <div class="p-4 border-t border-white/10 bg-gray-900/40">
            <div class="flex gap-3 items-end">
                <div class="flex-1 relative">
                    <textarea id="user-input"
                              placeholder="Ketik jawaban Anda di sini... (atau gunakan 🎤)"
                              class="w-full bg-white/5 border border-white/10 rounded-2xl px-4 py-3 text-white text-sm resize-none h-[52px] max-h-[140px] focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all pr-12 disabled:opacity-40"
                              rows="1"
                              onkeydown="handleKey(event)"
                              oninput="this.style.height='auto';this.style.height=Math.min(this.scrollHeight,140)+'px'"
                              disabled></textarea>
                    <button id="btn-speak-output"
                            onclick="speakLastAI()"
                            class="absolute right-3 bottom-3 text-gray-500 hover:text-indigo-400 transition-colors text-lg" title="Dengarkan respons AI">🔊</button>
                </div>

                <!-- Mic Button -->
                <button id="btn-mic" onclick="toggleMic()" disabled
                        class="relative w-13 h-13 w-[52px] h-[52px] rounded-2xl bg-white/10 flex items-center justify-center text-xl text-gray-400 hover:bg-indigo-500/20 hover:text-indigo-400 transition-all disabled:opacity-30">
                    🎤
                </button>

                <!-- Send Button -->
                <button id="btn-send" onclick="sendMessage()" disabled
                        class="btn-primary px-5 py-3 rounded-2xl text-sm font-bold text-white flex items-center gap-2 disabled:opacity-40">
                    Kirim <span class="text-xs">↵</span>
                </button>
            </div>

            <!-- STT Status -->
            <div id="stt-status" class="hidden mt-2 text-xs text-red-400 flex items-center gap-2">
                <span class="inline-block w-2 h-2 rounded-full bg-red-500 animate-pulse"></span>
                <span id="stt-text">Mendengarkan...</span>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// ── Configuration ────────────────────────────────────────────────────────────
const USER_NAME  = '{{ auth()->user()->name }}';
const USER_LEVEL = '{{ $userLevel }}';
let currentLang  = '{{ $selectedLang }}';
let sessionActive   = false;
let questionCount   = 0;
let maxQuestions    = 5;
let conversationLog = [];     // [{role, content}]
let sessionScores   = { grammar: 0, vocab: 0, fluency: 0, content: 0 };
let lastAIMessage   = '';
let recognition     = null;
let isRecording     = false;

// ── AI System Prompt Builder ─────────────────────────────────────────────────
function buildSystemPrompt() {
    const level    = document.getElementById('level-select').value;
    const langSel  = document.getElementById('lang-select');
    const langName = langSel.options[langSel.selectedIndex].text.replace(/^[^\s]+\s/, '');
    const topic    = document.getElementById('topic-select').value.replace('_', ' ');

    return `You are a Language Proficiency Assessor for LingoDirect, an educational platform.

IDENTITY: You are a strict but encouraging language examiner. You MUST follow this protocol exactly.

STUDENT PROFILE:
- Name: ${USER_NAME}
- Recorded Progress Level: ${USER_LEVEL}
- Target Language: ${langName} (${currentLang})
- Assessment Level: CEFR ${level}
- Topic: ${topic}

YOUR ASSESSMENT PROTOCOL:
1. INTRODUCTION (first message only): Greet the student briefly in the target language, then state the topic and level. Ask them to respond in ${langName}.
2. QUESTIONING (Questions 1-5): Ask exactly 5 questions, one at a time. Each question must:
   - Be appropriate for CEFR ${level}
   - Be on the topic: ${topic}
   - Progress from easier to harder (Q1 easiest, Q5 hardest)
   - Always include a label like: "[Question 2/5]"
3. FEEDBACK AFTER EACH ANSWER: After the student responds, provide:
   - A quick grammatical correction if needed (be specific)
   - A vocabulary suggestion (alternative word or phrase)
   - A fluency note (natural/unnatural phrasing)
   - Then immediately ask the NEXT question
4. FINAL EVALUATION (after Q5 answered): Provide a structured final report:
   - GRAMMAR SCORE: X/25
   - VOCABULARY SCORE: X/25
   - FLUENCY SCORE: X/25
   - CONTENT SCORE: X/25
   - TOTAL SCORE: X/100
   - LEVEL VERDICT: Confirmed ${level} / Below ${level} / Above ${level}
   - RECOMMENDATION: Specific advice for improvement
   - If total < 80: "⚠️ Score below 80. We recommend repeating the ${level} module before advancing."
   - If total >= 80: "✅ Excellent! You have demonstrated ${level} proficiency. You may advance."

RULES:
- Always respond in ENGLISH (assessment language), even if student writes in another language
- Keep responses concise and professional
- Never skip a question number
- Always score each dimension after Q5
- Format the FINAL REPORT exactly as shown above with the score labels`;
}

// ── AI API Call (Pattern: Simulated Expert AI) ───────────────────────────────
async function callAI(userMessage) {
    // Build conversation for context
    conversationLog.push({ role: 'user', content: userMessage });

    showTyping(true);

    // Simulate AI processing with expert response patterns
    await sleep(1200 + Math.random() * 800);

    let response = '';

    if (questionCount === 0 && sessionActive) {
        // Introduction message
        const level    = document.getElementById('level-select').value;
        const langEl   = document.getElementById('lang-select');
        const langName = langEl.options[langEl.selectedIndex].text.replace(/^[^\s]+\s/, '');
        const topicEl  = document.getElementById('topic-select');
        const topicName= topicEl.options[topicEl.selectedIndex].text;

        response = generateIntroduction(level, langName, topicName);
        questionCount = 1;

    } else if (questionCount <= maxQuestions) {
        response = generateAssessorResponse(userMessage, questionCount);
        if (questionCount < maxQuestions) {
            questionCount++;
        } else {
            // After last answer, generate final evaluation
            setTimeout(() => generateFinalEvaluation(), 1500);
            questionCount++;
        }
    }

    showTyping(false);
    conversationLog.push({ role: 'assistant', content: response });
    addMessage('ai', response);
    lastAIMessage = response;
    updateQuestionCounter();

    // Speak AI response
    speakText(response.replace(/[*#\[\]]/g, '').substring(0, 200), currentLang);
}

// ── Expert Response Generators ────────────────────────────────────────────────
function generateIntroduction(level, langName, topicName) {
    const greetings = {
        'en-US': "Hello! Good to meet you.",
        'zh-CN': "你好！很高兴认识你。(Nǐ hǎo! Hěn gāoxìng rènshí nǐ.)"
    };
    const greeting = greetings[currentLang] || "Hello!";
    return `${greeting}\n\nWelcome to your **${level} ${langName} Assessment**. 🎯\n\nToday we'll discuss the topic of **${topicName}**. I will ask you **5 questions**, progressively increasing in difficulty. Please respond as naturally as possible — I'll analyze your grammar, vocabulary, and fluency.\n\n---\n**[Question 1/5]** — Let's start with a warm-up.\n\n${getQuestion(1, level)}`;
}

function getQuestion(num, level) {
    const topicVal = document.getElementById('topic-select').value;
    const questions = {
        daily_life: {
            A1: ["What is your morning routine? Describe 3 things you do every morning.", "Can you describe your home? How many rooms does it have?", "What food do you like to eat for breakfast?", "Tell me about someone in your family.", "What do you usually do on weekends?"],
            A2: ["Compare your weekday routine to your weekend routine.", "Describe a typical day at work or school.", "Talk about a hobby you enjoy. Why do you like it?", "How do you usually travel to work or school?", "Describe a meal you recently enjoyed. Who cooked it?"],
            B1: ["How has your daily life changed in the past 5 years?", "What are the advantages and disadvantages of living in a city versus the countryside?", "Describe an important tradition or custom in your family.", "How do you manage your time between work and personal life?", "Compare lifestyle differences between younger and older generations."],
            B2: ["Critically analyze how technology has transformed social interactions in daily life.", "Discuss the psychological impact of modern work-life imbalance.", "How do cultural norms influence daily behavior in your country?", "Evaluate the long-term effects of urbanization on community bonds.", "To what extent is individualism reshaping traditional family structures?"],
            C1: ["Elaborate on the socioeconomic factors that shape contemporary lifestyle choices.", "How do cognitive biases influence our everyday decision-making processes?", "Critically discuss whether digital connectivity has enhanced or undermined human relationships.", "Analyze the paradox of choice in modern consumer culture.", "Examine how globalization has simultaneously homogenized and diversified daily life."],
            C2: ["It could be argued that modernity has made us simultaneously more connected and more isolated. Deconstruct this apparent contradiction.", "Explore the nuanced ways in which language itself shapes our perception of time and daily experience.", "Critically evaluate the notion that 'work-life balance' is an ideological construct rather than an achievable reality.", "How does the Sapir-Whorf hypothesis apply to the way different cultures conceptualize and organize daily activities?", "Examine the ethical implications of AI-driven personalization on autonomous lifestyle choices."]
        },
        workplace: {
            A1: ["What is your job? What do you do every day?", "Who do you work with?", "What time do you start and finish work?", "Do you like your job? Why?", "What tools do you use at work?"],
            A2: ["Describe your workplace environment.", "What skills are important for your job?", "How do you communicate with your colleagues?", "What was a recent task you completed at work?", "Would you like to change your career? Why or why not?"],
            B1: ["Describe a challenging project you have worked on.", "How do you handle disagreements with colleagues?", "What qualities make a good leader in your opinion?", "How has technology changed your industry?", "What professional goals do you have for the next five years?"],
            B2: ["Critically analyze the role of emotional intelligence in professional environments.", "Discuss strategies for effective cross-cultural communication in multinational companies.", "How should organizations balance employee autonomy with corporate oversight?", "Evaluate the impact of remote work on team cohesion and productivity.", "What ethical responsibilities do corporations have toward their employees and society?"],
            C1: ["Deconstruct the relationship between organizational culture and employee performance.", "How do power dynamics within corporate hierarchies influence innovation and creativity?", "Critically examine the effectiveness of modern performance appraisal systems.", "Analyze how unconscious bias manifests in hiring and promotion practices.", "Evaluate the long-term viability of the gig economy model for both workers and organizations."],
            C2: ["Critically interrogate whether meritocracy in the workplace is a myth or achievable ideal, drawing on sociological evidence.", "Examine the philosophical tension between shareholder primacy and stakeholder capitalism in corporate governance.", "How does the concept of psychological safety, as theorized by Amy Edmondson, challenge traditional management paradigms?", "Deconstruct the role of organizational narrative and mythology in shaping corporate identity and employee behavior.", "To what extent can algorithmic management systems be considered ethical, given their implications for worker autonomy and dignity?"]
        },
        travel: {
            A1: ["Where did you go for your last holiday?", "What is your favorite country? Why?", "Do you like traveling? Where do you want to go?", "What do you always pack when you travel?", "Have you ever traveled by plane?"],
            A2: ["Describe a memorable trip you have taken.", "What is the best and worst part of traveling?", "How do you prepare for an international trip?", "Describe a local attraction you would recommend to tourists.", "How is traveling in your country different from abroad?"],
            B1: ["Compare independent travel with package tours. Which do you prefer and why?", "How does travel broaden a person's perspective?", "Describe a cultural difference you encountered while traveling.", "What challenges might someone face when moving to a new country?", "How has the tourism industry changed in recent years?"],
            B2: ["Critically evaluate the environmental impact of mass tourism.", "Discuss how cultural appropriation manifests in the travel and tourism industry.", "Analyze the socioeconomic effects of over-tourism on local communities.", "How does the rise of Airbnb and similar platforms affect housing markets in tourist destinations?", "Evaluate the role of travel influencers in shaping contemporary tourism behavior."],
            C1: ["Examine the postcolonial dimensions of the 'gap year' phenomenon in Western culture.", "How does the concept of 'the tourist gaze' (Urry) explain the commodification of culture?", "Critically analyze the tension between cultural preservation and economic development in heritage tourism.", "Discuss the psychological and sociological factors that drive the human impulse to travel.", "How have geopolitical events reshaped global tourism patterns in the 21st century?"],
            C2: ["Deconstruct the inherent contradictions in 'sustainable tourism' as a concept and industry practice.", "To what extent does travel function as a form of cultural imperialism in the contemporary era?", "Examine the phenomenological experience of being a 'perpetual traveler' and its implications for identity formation.", "Critically engage with the notion that tourism is a modern form of pilgrimage, drawing on both anthropological and philosophical perspectives.", "How do border policies and visa regimes reflect and reinforce global power imbalances?"]
        },
        academic: {
            A1: ["What subject do you study?", "Do you like studying? What is your favorite subject?", "Where do you study? Describe your school.", "What did you study last week?", "Who is your favorite teacher?"],
            A2: ["Describe your study habits and routine.", "What is the most difficult subject for you? Why?", "How do you use technology for learning?", "Compare studying alone with studying in a group.", "What are your educational goals?"],
            B1: ["Discuss the advantages and disadvantages of online learning.", "How should universities prepare students for the job market?", "What is the role of critical thinking in education?", "How has your academic experience shaped your worldview?", "Compare the education system in your country with another country you know about."],
            B2: ["Critically evaluate standardized testing as a measure of academic ability.", "Discuss the role of universities in promoting social mobility.", "How should curricula be redesigned to address 21st-century challenges?", "Analyze the impact of academic publishing paywalls on knowledge accessibility.", "To what extent does socioeconomic background determine academic success?"],
            C1: ["Examine the philosophical foundations of constructivist versus behaviorist pedagogical approaches.", "How does the hidden curriculum of educational institutions perpetuate social inequalities?", "Critically analyze the commercialization of higher education and its implications for intellectual freedom.", "Discuss the tension between specialization and interdisciplinary knowledge in contemporary academia.", "Evaluate the effectiveness of evidence-based policy in educational reform."],
            C2: ["Deconstruct Foucault's concept of 'disciplinary power' as it manifests in educational institutions.", "To what extent has the commodification of knowledge undermined the Humboldtian ideal of the university?", "Critically examine the epistemological assumptions underpinning standardized assessment frameworks such as PISA.", "How do Bourdieu's concepts of 'cultural capital' and 'habitus' explain the reproduction of social class through education?", "Interrogate the notion that 'critical thinking' as taught in Western academia is itself a culturally situated and ideologically loaded construct."]
        },
        negotiation: {
            A1: ["Can you count to 100 in English?", "How do you ask for the price of something?", "What do you say when you want to buy something?", "Can you say 'I agree' and 'I disagree'?", "How do you politely refuse something?"],
            A2: ["Role play: You want a discount at a market. What do you say?", "How do you ask for more time to make a decision?", "Describe a time when you had to compromise.", "What phrases do you use when bargaining?", "How do you make a polite request in a formal situation?"],
            B1: ["Describe a successful negotiation you have had.", "What strategies do you use when you don't agree with someone?", "How do you handle pressure during a negotiation?", "What is the difference between compromise and concession?", "How do cultural differences affect negotiation styles?"],
            B2: ["Analyze the key principles of interest-based negotiation (principled negotiation).", "How do power imbalances affect negotiation outcomes?", "Discuss the role of BATNA (Best Alternative to a Negotiated Agreement) in strategic negotiation.", "How should a negotiator adapt their style in cross-cultural business contexts?", "Evaluate the ethical boundaries of persuasion and influence in professional negotiations."],
            C1: ["Critically examine the application of game theory to complex multi-party negotiations.", "How does cognitive dissonance theory explain concession behavior in negotiations?", "Analyze the strategic use of silence and ambiguity as negotiation tools.", "Discuss the ethical implications of using deceptive tactics in high-stakes business negotiations.", "Critically evaluate the claim that 'everything is negotiable' in professional and organizational contexts."],
            C2: ["Deconstruct the epistemological assumptions underlying the Harvard Negotiation Project's 'principled negotiation' model.", "To what extent is negotiation an inherently power-asymmetric process that cannot be truly 'principled'?", "Critically examine the intersection of rhetoric, dialectic, and strategic communication in high-stakes diplomatic negotiations.", "How do post-structuralist theories of language and meaning complicate our understanding of consensus-building in multilateral negotiations?", "Interrogate the cultural imperialism embedded in Anglo-American negotiation frameworks when applied in non-Western business contexts."]
        }
    };

    const levelQs = questions[topicVal]?.[level] || questions['daily_life']['B1'];
    return levelQs[num - 1] || levelQs[0];
}

function generateAssessorResponse(userAnswer, qNum) {
    const level = document.getElementById('level-select').value;
    const expectedComplexity = { A1:1, A2:2, B1:3, B2:4, C1:5, C2:6 }[level] || 3;
    const wordCount = userAnswer.split(/\s+/).filter(w => w.length > 0).length;
    const hasGoodLength = wordCount >= expectedComplexity * 5;
    const hasComplexSentence = /,|;|although|however|moreover|furthermore|therefore|whereas|despite/i.test(userAnswer);

    // Generate feedback based on answer quality
    let feedback = '**📝 Feedback:**\n';

    if (wordCount < 5) {
        feedback += '- **Grammar:** Please provide a more complete answer.\n';
        feedback += '- **Vocabulary:** Try to use more specific vocabulary.\n';
        feedback += '- **Fluency:** Aim for at least 2-3 sentences.\n';
        updateScores(25, 25, 20, 20);
    } else if (wordCount < 15 || !hasGoodLength) {
        feedback += '- **Grammar:** Your structure is acceptable but could be more varied. Try using compound sentences.\n';
        feedback += `- **Vocabulary:** Consider using more ${level}-level vocabulary (e.g., more precise nouns and descriptive adjectives).\n`;
        feedback += '- **Fluency:** Good start! Try to elaborate more for fluency.\n';
        updateScores(60, 55, 50, 55);
    } else if (hasComplexSentence || wordCount >= 30) {
        feedback += '- **Grammar:** ✅ Good sentence structure with appropriate complexity.\n';
        feedback += '- **Vocabulary:** ✅ Solid use of vocabulary. Well chosen words.\n';
        feedback += '- **Fluency:** ✅ Your answer flows naturally and is well-organized.\n';
        updateScores(85, 80, 82, 83);
    } else {
        feedback += '- **Grammar:** Generally correct. Watch subject-verb agreement in complex clauses.\n';
        feedback += '- **Vocabulary:** Adequate. Try to avoid repetition by using synonyms.\n';
        feedback += '- **Fluency:** Reasonably fluent. A bit more cohesion would improve it.\n';
        updateScores(72, 68, 70, 71);
    }

    if (qNum < maxQuestions) {
        const nextQ = getQuestion(qNum + 1, level);
        return `${feedback}\n---\n**[Question ${qNum + 1}/5]**\n\n${nextQ}`;
    } else {
        return feedback + '\n\n_Processing your final evaluation..._';
    }
}

function generateFinalEvaluation() {
    const scores = sessionScores;
    const total  = Math.round((scores.grammar + scores.vocab + scores.fluency + scores.content) / 4);
    const level  = document.getElementById('level-select').value;
    const passed = total >= 80;

    const verdict = passed ? `✅ **Confirmed ${level} Proficiency**` : `⚠️ **Below ${level} Standard**`;
    const rec = passed
        ? `You have demonstrated strong ${level} competence. Consider advancing to the next CEFR level.`
        : `Focus on expanding vocabulary range and sentence complexity. Review ${level} grammar patterns before re-attempting.`;

    const finalMsg = `## 🏆 FINAL ASSESSMENT REPORT\n\n` +
        `| Dimension | Score |\n|---|---|\n` +
        `| 📝 Grammar | ${Math.round(scores.grammar)}/25 |\n` +
        `| 📚 Vocabulary | ${Math.round(scores.vocab)}/25 |\n` +
        `| 🗣️ Fluency | ${Math.round(scores.fluency)}/25 |\n` +
        `| 💡 Content | ${Math.round(scores.content)}/25 |\n` +
        `| **TOTAL** | **${total}/100** |\n\n` +
        `**Level Verdict:** ${verdict}\n\n` +
        `**Recommendation:** ${rec}\n\n` +
        (passed ? `✅ Score ≥ 80 — You may advance to the next module!` : `⚠️ Score ${total}/100 — Below 80. Revisit the module materials and try again.`);

    showTyping(true);
    setTimeout(() => {
        showTyping(false);
        addMessage('ai', finalMsg);
        updateScoreBars(scores.grammar, scores.vocab, scores.fluency, scores.content, total);
        document.getElementById('btn-reset').classList.remove('hidden');
        setAIStatus('Sesi selesai', 'bg-gray-500');
    }, 1500);
}

// ── Score Management ─────────────────────────────────────────────────────────
function updateScores(g, v, f, c) {
    // Running average
    const n = questionCount;
    sessionScores.grammar = (sessionScores.grammar * (n-1) + g) / n;
    sessionScores.vocab   = (sessionScores.vocab   * (n-1) + v) / n;
    sessionScores.fluency = (sessionScores.fluency * (n-1) + f) / n;
    sessionScores.content = (sessionScores.content * (n-1) + c) / n;

    // Update real-time bars
    updateScoreBars(sessionScores.grammar, sessionScores.vocab, sessionScores.fluency, sessionScores.content, null);
    updateFeedbackTags(g, v, f);
}

function updateScoreBars(g, v, f, c, total) {
    const pct = val => Math.min(100, Math.max(0, Math.round(val)));
    const dims = [
        {id:'tata-bahasa', val:g}, {id:'kosakata', val:v},
        {id:'kelancaran', val:f}, {id:'konten', val:c}
    ];
    dims.forEach(d => {
        const bar = document.getElementById(`score-${d.id}-bar`);
        const val = document.getElementById(`score-${d.id}-val`);
        if (bar) bar.style.width = pct(d.val) + '%';
        if (val) val.textContent = d.val ? Math.round(d.val) + '/25' : '—';
    });
    if (total !== null) {
        const el = document.getElementById('score-total');
        if (el) { el.textContent = total + '/100'; el.className = total >= 80 ? 'text-2xl font-extrabold text-emerald-400' : 'text-2xl font-extrabold text-red-400'; }
    }
}

function updateFeedbackTags(g, v, f) {
    const tags = document.getElementById('feedback-tags');
    const makeTag = (label, val) => {
        const color = val >= 80 ? 'bg-emerald-500/20 text-emerald-300' : val >= 60 ? 'bg-amber-500/20 text-amber-300' : 'bg-red-500/20 text-red-300';
        return `<span class="feedback-tag px-2 py-1 rounded-lg text-xs font-medium ${color}">${label}: ${Math.round(val)}</span>`;
    };
    tags.innerHTML = makeTag('Grammar', g) + makeTag('Vocab', v) + makeTag('Fluency', f);
}

// ── Session Control ──────────────────────────────────────────────────────────
function startAssessment() {
    sessionActive = true;
    questionCount = 0;
    sessionScores = { grammar: 0, vocab: 0, fluency: 0, content: 0 };
    conversationLog = [];

    document.getElementById('btn-start').disabled = true;
    document.getElementById('btn-start').textContent = '⏳ Sesi Aktif...';
    document.getElementById('btn-reset').classList.remove('hidden');
    document.getElementById('user-input').disabled = false;
    document.getElementById('btn-send').disabled = false;
    document.getElementById('btn-mic').disabled = false;
    document.getElementById('question-counter').classList.remove('hidden');
    setAIStatus('Memulai asesmen...', 'bg-amber-500');

    callAI('[SESSION_START]');
}

function resetSession() {
    sessionActive   = false;
    questionCount   = 0;
    conversationLog = [];
    sessionScores   = { grammar: 0, vocab: 0, fluency: 0, content: 0 };

    document.getElementById('chat-box').innerHTML = `
        <div class="chat-bubble flex items-start gap-3">
            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-sm flex-shrink-0">🤖</div>
            <div class="max-w-[80%] px-4 py-3 rounded-2xl rounded-tl-none glass text-sm text-gray-200">
                Sesi telah direset. Pilih pengaturan dan klik <strong>Mulai Sesi Asesmen</strong> untuk memulai lagi.
            </div>
        </div>`;
    document.getElementById('user-input').disabled = true;
    document.getElementById('btn-send').disabled = true;
    document.getElementById('btn-mic').disabled = true;
    document.getElementById('btn-start').disabled = false;
    document.getElementById('btn-start').textContent = '🚀 Mulai Sesi Asesmen';
    document.getElementById('question-counter').classList.add('hidden');
    document.getElementById('feedback-tags').innerHTML = '<span class="text-xs text-gray-500 italic">Belum ada sesi aktif</span>';
    updateScoreBars(0,0,0,0,null);
    setAIStatus('Siap memulai asesmen', 'bg-gray-600');
}

function changeLang(val) { currentLang = val; }

// ── Message Rendering ─────────────────────────────────────────────────────────
function addMessage(role, content) {
    const box = document.getElementById('chat-box');
    const isAI = role === 'ai';
    const time = new Date().toLocaleTimeString('id-ID', {hour:'2-digit', minute:'2-digit'});

    // Simple markdown-ish rendering
    const rendered = content
        .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
        .replace(/\*(.+?)\*/g, '<em>$1</em>')
        .replace(/^## (.+)$/gm, '<h3 class="text-base font-bold text-white mt-2 mb-1">$1</h3>')
        .replace(/^### (.+)$/gm, '<h4 class="text-sm font-semibold text-indigo-300 mt-1.5 mb-1">$1</h4>')
        .replace(/^\| (.+) \|$/gm, row => {
            const cells = row.split('|').filter(c=>c.trim() && !/^-+$/.test(c.trim()));
            return '<div class="flex gap-2 text-xs border-b border-white/10 py-1">' + cells.map(c=>`<span class="flex-1">${c.trim()}</span>`).join('') + '</div>';
        })
        .replace(/^- (.+)$/gm, '<li class="ml-3 text-xs">$1</li>')
        .replace(/\n/g, '<br>');

    const bubble = `
        <div class="chat-bubble flex items-start gap-3 ${isAI ? '' : 'flex-row-reverse'}">
            <div class="w-8 h-8 rounded-full ${isAI ? 'bg-gradient-to-br from-indigo-500 to-purple-600' : 'bg-gradient-to-br from-emerald-500 to-teal-600'} flex items-center justify-center text-sm flex-shrink-0">
                ${isAI ? '🤖' : '👤'}
            </div>
            <div class="max-w-[80%] px-4 py-3 rounded-2xl ${isAI ? 'rounded-tl-none glass' : 'rounded-tr-none bg-indigo-600/40 border border-indigo-500/30'} text-sm text-gray-200 leading-relaxed">
                ${isAI ? `<p class="text-xs text-indigo-400 mb-1 font-semibold">AI Assessor · ${time}</p>` : `<p class="text-xs text-emerald-400 mb-1 font-semibold">Anda · ${time}</p>`}
                <div>${rendered}</div>
            </div>
        </div>`;

    box.insertAdjacentHTML('beforeend', bubble);
    box.scrollTop = box.scrollHeight;
}

function showTyping(show) {
    document.getElementById('typing-indicator').classList.toggle('hidden', !show);
    const box = document.getElementById('chat-box');
    if (show) box.scrollTop = box.scrollHeight;
}

function setAIStatus(text, dotClass) {
    document.getElementById('ai-status-text').textContent = text;
    const dot = document.getElementById('ai-status-dot');
    dot.className = `absolute -bottom-0.5 -right-0.5 w-3 h-3 rounded-full border-2 border-gray-900 ${dotClass}`;
}

function updateQuestionCounter() {
    const el = document.getElementById('question-counter');
    if (questionCount > 0 && questionCount <= maxQuestions) {
        el.textContent = `Q ${Math.min(questionCount, maxQuestions)}/${maxQuestions}`;
        el.classList.remove('hidden');
        setAIStatus(`Pertanyaan ${Math.min(questionCount, maxQuestions)} dari ${maxQuestions}`, 'bg-emerald-500 animate-pulse');
    } else if (questionCount > maxQuestions) {
        el.textContent = 'Evaluasi selesai';
        setAIStatus('Menghitung skor akhir...', 'bg-amber-500');
    }
}

// ── Send/Receive ─────────────────────────────────────────────────────────────
async function sendMessage() {
    const inp = document.getElementById('user-input');
    const text = inp.value.trim();
    if (!text || !sessionActive) return;

    addMessage('user', text);
    inp.value = '';
    inp.style.height = 'auto';

    await callAI(text);
}

function handleKey(e) {
    if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); sendMessage(); }
}

// ── Speech Recognition ────────────────────────────────────────────────────────
function toggleMic() {
    if (isRecording) { stopMic(); return; }
    const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
    if (!SpeechRecognition) { alert('Browser tidak mendukung Speech Recognition. Coba Google Chrome.'); return; }
    recognition = new SpeechRecognition();
    recognition.lang = currentLang;
    recognition.interimResults = true;
    recognition.continuous = false;
    recognition.onstart = () => {
        isRecording = true;
        document.getElementById('btn-mic').classList.add('recording');
        document.getElementById('stt-status').classList.remove('hidden');
    };
    recognition.onresult = e => {
        const transcript = Array.from(e.results).map(r => r[0].transcript).join('');
        document.getElementById('user-input').value = transcript;
        document.getElementById('stt-text').textContent = `Mendengarkan: "${transcript.substring(0,50)}..."`;
    };
    recognition.onend = () => {
        isRecording = false;
        document.getElementById('btn-mic').classList.remove('recording');
        document.getElementById('stt-status').classList.add('hidden');
        if (document.getElementById('user-input').value.trim()) sendMessage();
    };
    recognition.onerror = () => stopMic();
    recognition.start();
}

function stopMic() {
    if (recognition) recognition.stop();
    isRecording = false;
    document.getElementById('btn-mic').classList.remove('recording');
    document.getElementById('stt-status').classList.add('hidden');
}

// ── TTS ───────────────────────────────────────────────────────────────────────
function speakText(text, lang) {
    if (!window.speechSynthesis || !text) return;
    window.speechSynthesis.cancel();
    const u = new SpeechSynthesisUtterance(text.replace(/<[^>]+>/g,'').substring(0,300));
    u.lang = lang || currentLang; u.rate = 0.92; u.volume = 0.8;
    window.speechSynthesis.speak(u);
}

function speakLastAI() { speakText(lastAIMessage, 'en-US'); }

// ── Utility ───────────────────────────────────────────────────────────────────
function sleep(ms) { return new Promise(r => setTimeout(r, ms)); }
</script>
@endpush
@endsection
