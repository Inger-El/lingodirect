<?php

namespace Database\Seeders;

use App\Models\Language;
use App\Models\Level;
use App\Models\Material;
use App\Models\Module;
use App\Models\Quiz;
use App\Models\Question;
use Illuminate\Database\Seeder;

class CurriculumSeeder extends Seeder
{
    public function run(): void
    {
        // ——————————————————————————————————————————————————————————————————————
        $english = Language::create(['name'=>'English','code'=>'en-US','flag_emoji'=>'EN']);
        $this->seedEnglish($english);

        // ——————————————————————————————————————————————————————————————————————
        $mandarin = Language::create(['name'=>'Mandarin','code'=>'zh-CN','flag_emoji'=>'ZH']);
        $this->seedMandarin($mandarin);
    }

    // =========================================================================
    //  ENGLISH — CEFR A1 → C2
    // =========================================================================
    private function seedEnglish(Language $english): void
    {
        $levelDefs = [
            ['name'=>'CEFR A1','order'=>1,'desc'=>'Beginner â€” Basic personal information, greetings, simple needs'],
            ['name'=>'CEFR A2','order'=>2,'desc'=>'Elementary â€” Familiar topics, simple routines, short exchanges'],
            ['name'=>'CEFR B1','order'=>3,'desc'=>'Intermediate â€” Work, travel, main ideas of standard input'],
            ['name'=>'CEFR B2','order'=>4,'desc'=>'Upper-Intermediate â€” Complex texts, professional & abstract topics'],
            ['name'=>'CEFR C1','order'=>5,'desc'=>'Advanced â€” Corporate negotiation, nuanced academic discourse'],
            ['name'=>'CEFR C2','order'=>6,'desc'=>'Mastery â€” Idioms, inversion, literary nuance & native-like fluency'],
        ];
        $lvl = [];
        foreach ($levelDefs as $l) {
            $lvl[$l['name']] = Level::create(['language_id'=>$english->id,'name'=>$l['name'],'order_index'=>$l['order'],'description'=>$l['desc']]);
        }

        $prev = null;

        // â”€â”€ A1 â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
        $m = Module::create(['level_id'=>$lvl['CEFR A1']->id,'title'=>'Personal Identification & Greetings','description'=>'Introduce yourself, greet others, and provide basic personal information.','prerequisite_module_id'=>null,'order_index'=>1]);
        Material::create(['module_id'=>$m->id,'type'=>'vocab','content_data'=>['words'=>[
            ['word'=>'Hello','phonetic'=>'/hÉ™ËˆloÊŠ/','translation'=>'Halo','example'=>'Hello! My name is Ali.'],
            ['word'=>'My name is','phonetic'=>'/maÉª neÉªm Éªz/','translation'=>'Nama saya adalah','example'=>'My name is Budi.'],
            ['word'=>'I am from','phonetic'=>'/aÉª Ã¦m frÊŒm/','translation'=>'Saya berasal dari','example'=>'I am from Jakarta.'],
            ['word'=>'Nice to meet you','phonetic'=>'/naÉªs tÉ™ miËt juË/','translation'=>'Senang bertemu Anda','example'=>'Nice to meet you, Sarah!'],
            ['word'=>'How are you?','phonetic'=>'/haÊŠ É‘Ër juË/','translation'=>'Apa kabar?','example'=>'Hi Tom! How are you?'],
        ]]]);
        Material::create(['module_id'=>$m->id,'type'=>'grammar','content_data'=>[
            'title'=>'Verb "To Be" (am / is / are)',
            'explanation'=>'Use "to be" to express identity, state, or location. It changes based on the subject.',
            'structure'=>'Subject + am/is/are + (noun/adjective)',
            'rules'=>[
                ['rule'=>'I â†’ am','example'=>'I am a student.','translation'=>'Saya adalah seorang pelajar.'],
                ['rule'=>'He/She â†’ is','example'=>'She is a teacher.','translation'=>'Dia (p) adalah seorang guru.'],
                ['rule'=>'We/You/They â†’ are','example'=>'They are doctors.','translation'=>'Mereka adalah dokter-dokter.'],
            ],
            'notes'=>'"To be" cannot be omitted in English, unlike in Indonesian. Always use it!',
        ]]);
        Material::create(['module_id'=>$m->id,'type'=>'pronounce','content_data'=>['phrases'=>[
            ['text'=>'Hello, my name is Budi.','phonetic'=>'/hÉ™ËˆloÊŠ maÉª neÉªm Éªz/','translation'=>'Halo, nama saya Budi.','tips'=>'Stress "HEL-lo" and "NAME"'],
            ['text'=>'Nice to meet you!','phonetic'=>'/naÉªs tÉ™ miËt juË/','translation'=>'Senang bertemu Anda!','tips'=>'Blend "nice to" together quickly: "nais-tuh"'],
            ['text'=>'I am from Indonesia.','phonetic'=>'/aÉª Ã¦m frÊŒm/','translation'=>'Saya dari Indonesia.','tips'=>'Reduce "am" in speech: say "I\'m from"'],
        ]]]);
        $q = Quiz::create(['module_id'=>$m->id,'passing_score'=>80,'title'=>'A1 Quiz â€” Personal Identification']);
        $this->addQ($q->id,[
            ['q'=>'Complete: "___ name is Maria. ___ is from Spain."','type'=>'multiple_choice','options'=>['Her / She','His / He','My / I','Your / You'],'correct'=>'Her / She','explanation'=>'We use "Her" for possessive and "She" for subject pronoun when referring to a female.'],
            ['q'=>'Which sentence uses "to be" correctly?','type'=>'multiple_choice','options'=>['I is a student.','She am happy.','They are teachers.','He are tall.'],'correct'=>'They are teachers.','explanation'=>'"They" uses "are". "I" uses "am" and "He/She" uses "is".'],
            ['q'=>'Fill in the blank: "Hello! ___ you? I am fine, thank you."','type'=>'fill_blank','options'=>null,'correct'=>'how are','explanation'=>'The standard greeting question is "How are you?"'],
            ['q'=>'Translate to English: "Saya berasal dari Bandung."','type'=>'multiple_choice','options'=>['I from Bandung.','I am from Bandung.','I is from Bandung.','I are from Bandung.'],'correct'=>'I am from Bandung.','explanation'=>'With subject "I", always use "am".'],
        ]);
        $prev = $m->id;

        // â”€â”€ A2 â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
        $m = Module::create(['level_id'=>$lvl['CEFR A2']->id,'title'=>'Daily Routines & Simple Present Tense','description'=>'Describe everyday activities using Simple Present Tense and frequency adverbs.','prerequisite_module_id'=>$prev,'order_index'=>1]);
        Material::create(['module_id'=>$m->id,'type'=>'vocab','content_data'=>['words'=>[
            ['word'=>'always','phonetic'=>'/ËˆÉ”ËlweÉªz/','translation'=>'selalu','example'=>'I always wake up at 6 AM.'],
            ['word'=>'usually','phonetic'=>'/ËˆjuËÊ’uÉ™li/','translation'=>'biasanya','example'=>'She usually has coffee for breakfast.'],
            ['word'=>'sometimes','phonetic'=>'/ËˆsÊŒmtaÉªmz/','translation'=>'kadang-kadang','example'=>'He sometimes works late.'],
            ['word'=>'rarely','phonetic'=>'/ËˆrÉ›É™rli/','translation'=>'jarang','example'=>'They rarely watch TV.'],
            ['word'=>'never','phonetic'=>'/ËˆnÉ›vÉ™r/','translation'=>'tidak pernah','example'=>'I never skip breakfast.'],
        ]]]);
        Material::create(['module_id'=>$m->id,'type'=>'grammar','content_data'=>[
            'title'=>'Simple Present Tense',
            'explanation'=>'Used for habits, routines, and general truths. Add -s/-es to the verb for He/She/It.',
            'structure'=>'Subject + Verb(+s/es) + Object',
            'rules'=>[
                ['rule'=>'I/You/We/They','example'=>'I go to school every day.','translation'=>'Saya pergi ke sekolah setiap hari.'],
                ['rule'=>'He/She/It (+s/es)','example'=>'She studies English every morning.','translation'=>'Dia belajar bahasa Inggris setiap pagi.'],
                ['rule'=>'Frequency adverbs','example'=>'He always brushes his teeth before bed.','translation'=>'Dia selalu menyikat gigi sebelum tidur.'],
            ],
            'notes'=>'Frequency adverbs (always, usually, sometimes) go BEFORE the main verb but AFTER "to be".',
        ]]);
        Material::create(['module_id'=>$m->id,'type'=>'pronounce','content_data'=>['phrases'=>[
            ['text'=>'I usually wake up at seven o\'clock.','phonetic'=>'/aÉª ËˆjuËÊ’uÉ™li weÉªk ÊŒp/','translation'=>'Saya biasanya bangun jam tujuh.','tips'=>'Stress "USUAL-ly" and "SEV-en"'],
            ['text'=>'She sometimes skips lunch.','phonetic'=>'/ÊƒiË ËˆsÊŒmtaÉªmz skÉªps lÊŒntÊƒ/','translation'=>'Dia terkadang melewatkan makan siang.','tips'=>'The "sk" blend: say "skips" not "sekips"'],
        ]]]);
        $q = Quiz::create(['module_id'=>$m->id,'passing_score'=>80,'title'=>'A2 Quiz â€” Daily Routines']);
        $this->addQ($q->id,[
            ['q'=>'Choose the correct sentence:','type'=>'multiple_choice','options'=>['He go to work every day.','She gos to the gym.','They goes shopping.','He goes to work every day.'],'correct'=>'He goes to work every day.','explanation'=>'With He/She/It, add -s or -es to the verb: "go" â†’ "goes".'],
            ['q'=>'Where does the frequency adverb go? "She ___ drinks coffee in the morning."','type'=>'multiple_choice','options'=>['always (correct position)','ALWAYS (wrong)','Adverb goes at the end','No adverb needed'],'correct'=>'always (correct position)','explanation'=>'Frequency adverbs go before the main verb: "She always drinks coffee."'],
            ['q'=>'Fill in: "I ___ eat fast food. I prefer healthy meals."','type'=>'fill_blank','options'=>null,'correct'=>'never','explanation'=>'"Never" means 0% of the time, used here to contrast with preferring healthy meals.'],
            ['q'=>'Which is correct Simple Present for "they / read / books / every night"?','type'=>'multiple_choice','options'=>['They reads books every night.','They readed books every night.','They read books every night.','They reading books every night.'],'correct'=>'They read books every night.','explanation'=>'With "they", use the base form of the verb without -s.'],
        ]);
        $prev = $m->id;

        // â”€â”€ B1 â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
        $m = Module::create(['level_id'=>$lvl['CEFR B1']->id,'title'=>'Work & Travel â€” Present Perfect & Conditionals','description'=>'Use Present Perfect to link past and present; use basic conditionals for hypothetical situations.','prerequisite_module_id'=>$prev,'order_index'=>1]);
        Material::create(['module_id'=>$m->id,'type'=>'vocab','content_data'=>['words'=>[
            ['word'=>'experience','phonetic'=>'/ÉªkËˆspÉªÉ™riÉ™ns/','translation'=>'pengalaman','example'=>'I have experience in project management.'],
            ['word'=>'deadline','phonetic'=>'/ËˆdÉ›dlaÉªn/','translation'=>'batas waktu','example'=>'The deadline for this report is Friday.'],
            ['word'=>'itinerary','phonetic'=>'/aÉªËˆtÉªnÉ™rÉ™ri/','translation'=>'jadwal perjalanan','example'=>'Please check the travel itinerary.'],
            ['word'=>'negotiate','phonetic'=>'/nÉªËˆÉ¡oÊŠÊƒieÉªt/','translation'=>'bernegosiasi','example'=>'We need to negotiate the contract terms.'],
            ['word'=>'accomplish','phonetic'=>'/É™ËˆkÊŒmplÉªÊƒ/','translation'=>'mencapai/menyelesaikan','example'=>'I have accomplished all my targets this quarter.'],
        ]]]);
        Material::create(['module_id'=>$m->id,'type'=>'grammar','content_data'=>[
            'title'=>'Present Perfect & First Conditional',
            'explanation'=>'Present Perfect connects the past to the present. First Conditional is for real/likely future conditions.',
            'structure'=>'have/has + past participle | If + Simple Present, will + verb',
            'rules'=>[
                ['rule'=>'Present Perfect (experience)','example'=>'I have visited three countries.','translation'=>'Saya sudah mengunjungi tiga negara.'],
                ['rule'=>'Present Perfect (recent past)','example'=>'She has just finished the report.','translation'=>'Dia baru saja menyelesaikan laporannya.'],
                ['rule'=>'First Conditional','example'=>'If I get the job, I will move to Singapore.','translation'=>'Jika saya mendapat pekerjaan, saya akan pindah ke Singapura.'],
            ],
            'notes'=>'Use "already" (positive) and "yet" (negative/question) with Present Perfect: "Have you finished yet?" / "I have already finished."',
        ]]);
        Material::create(['module_id'=>$m->id,'type'=>'pronounce','content_data'=>['phrases'=>[
            ['text'=>'I have already submitted my application.','phonetic'=>'/aÉª hÉ™v ËˆÉ”ËlrÉ›di sÉ™bËˆmÉªtÉªd/','translation'=>'Saya sudah mengumpulkan lamaran saya.','tips'=>'Reduce "have" to "hav" in natural speech: "I hav already"'],
            ['text'=>'If I get the promotion, I will celebrate.','phonetic'=>'/Éªf aÉª É¡É›t Ã°É™ prÉ™ËˆmoÊŠÊƒÉ™n/','translation'=>'Jika saya dipromosikan, saya akan merayakannya.','tips'=>'Stress the condition: "IF I GET the promotion"'],
        ]]]);
        $q = Quiz::create(['module_id'=>$m->id,'passing_score'=>80,'title'=>'B1 Quiz â€” Work & Travel']);
        $this->addQ($q->id,[
            ['q'=>'Which sentence uses Present Perfect correctly?','type'=>'multiple_choice','options'=>['I have went to Paris last year.','She has finished her work yet.','They have already submitted the report.','He has eat lunch.'],'correct'=>'They have already submitted the report.','explanation'=>'"Already" is used with Present Perfect in positive sentences. "Submitted" is the correct past participle.'],
            ['q'=>'Complete the First Conditional: "If it ___ tomorrow, we ___ cancel the trip."','type'=>'multiple_choice','options'=>['rains / will','will rain / cancel','rain / will cancel','rained / would'],'correct'=>'rains / will','explanation'=>'First Conditional: If + Simple Present, will + base verb. "If it rains, we will cancel."'],
            ['q'=>'Fill in: "I ___ never ___ to Japan before." (Present Perfect)','type'=>'fill_blank','options'=>null,'correct'=>'have been','explanation'=>'"Have been" is the correct Present Perfect form for experience.'],
            ['q'=>'Choose the professional term: "The ___ for project submission is next Monday."','type'=>'multiple_choice','options'=>['dateline','deadline','timeline','schedule-line'],'correct'=>'deadline','explanation'=>'"Deadline" is the standard professional term for the latest date/time something must be done.'],
        ]);
        $prev = $m->id;

        // â”€â”€ B2 â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
        $m = Module::create(['level_id'=>$lvl['CEFR B2']->id,'title'=>'Professional Discourse â€” Passive Voice & Reported Speech','description'=>'Master passive constructions and reported speech for professional communication.','prerequisite_module_id'=>$prev,'order_index'=>1]);
        Material::create(['module_id'=>$m->id,'type'=>'vocab','content_data'=>['words'=>[
            ['word'=>'pursuant to','phonetic'=>'/pÉ™rËˆsuËÉ™nt tÊŠ/','translation'=>'berdasarkan/sesuai dengan','example'=>'Pursuant to our agreement, the payment is due Friday.'],
            ['word'=>'leverage','phonetic'=>'/ËˆlÉ›vÉ™rÉªdÊ’/','translation'=>'memanfaatkan/pengaruh','example'=>'We can leverage our network to expand the market.'],
            ['word'=>'synergy','phonetic'=>'/ËˆsÉªnÉ™rdÊ’i/','translation'=>'sinergi','example'=>'This partnership creates significant synergy.'],
            ['word'=>'stipulate','phonetic'=>'/ËˆstÉªpjÊŠleÉªt/','translation'=>'menetapkan/mensyaratkan','example'=>'The contract stipulates a 30-day notice period.'],
            ['word'=>'mitigate','phonetic'=>'/ËˆmÉªtÉªÉ¡eÉªt/','translation'=>'mengurangi/meredakan','example'=>'We must mitigate the risk of project failure.'],
        ]]]);
        Material::create(['module_id'=>$m->id,'type'=>'grammar','content_data'=>[
            'title'=>'Passive Voice & Reported Speech',
            'explanation'=>'Passive voice emphasizes the action/object over the agent. Reported speech conveys what someone said without direct quotation.',
            'structure'=>'Passive: Object + be + past participle (+ by agent) | Reported: Subject + said/told + (that) + clause',
            'rules'=>[
                ['rule'=>'Present Passive','example'=>'The report is written by the analyst.','translation'=>'Laporan tersebut ditulis oleh analis.'],
                ['rule'=>'Past Passive','example'=>'The contract was signed yesterday.','translation'=>'Kontrak tersebut ditandatangani kemarin.'],
                ['rule'=>'Reported Speech (pastâ†’past perfect)','example'=>'She said that she had completed the audit.','translation'=>'Dia mengatakan bahwa dia telah menyelesaikan audit tersebut.'],
                ['rule'=>'Reported Speech (presentâ†’past)','example'=>'He told me that the meeting was at 3 PM.','translation'=>'Dia memberitahu saya bahwa rapatnya pukul 3 sore.'],
            ],
            'notes'=>'In professional writing, passive voice is preferred to maintain objectivity: "Mistakes were made" rather than "I made mistakes."',
        ]]);
        Material::create(['module_id'=>$m->id,'type'=>'pronounce','content_data'=>['phrases'=>[
            ['text'=>'The proposal has been reviewed and approved.','phonetic'=>'/Ã°É™ prÉ™ËˆpoÊŠzÉ™l hÃ¦z bÉªn rÉªËˆvjuËd Ã¦nd É™ËˆpruËvd/','translation'=>'Proposal tersebut telah ditinjau dan disetujui.','tips'=>'Stress "RE-viewed" and "ap-PROVED". Link "has been" quickly.'],
            ['text'=>'She stated that the figures were accurate.','phonetic'=>'/ÊƒiË ËˆsteÉªtÉªd Ã°Ã¦t Ã°É™ ËˆfÉªÉ¡jÉ™rz wÉ™r ËˆÃ¦kjÉ™rÉªt/','translation'=>'Dia menyatakan bahwa angka-angkanya akurat.','tips'=>'Backshift: "are" â†’ "were" in reported speech.'],
        ]]]);
        $q = Quiz::create(['module_id'=>$m->id,'passing_score'=>80,'title'=>'B2 Quiz â€” Professional Discourse']);
        $this->addQ($q->id,[
            ['q'=>'Convert to passive: "The team completed the project on time."','type'=>'multiple_choice','options'=>['The project was completed on time by the team.','The project completed on time by the team.','The project is completed on time.','The project has complete on time.'],'correct'=>'The project was completed on time by the team.','explanation'=>'Past Passive: was/were + past participle. "completed" â†’ "was completed".'],
            ['q'=>'Report this statement: "I work in finance," he said.','type'=>'multiple_choice','options'=>['He said that he works in finance.','He said that he worked in finance.','He told that he work in finance.','He says that he worked in finance.'],'correct'=>'He said that he worked in finance.','explanation'=>'In reported speech, Simple Present "work" backshifts to Simple Past "worked".'],
            ['q'=>'Fill in: "The contract ___ by both parties last Tuesday."','type'=>'fill_blank','options'=>null,'correct'=>'was signed','explanation'=>'"Was signed" is the Past Passive form: was + past participle.'],
            ['q'=>'Which word means "to reduce the severity of a risk"?','type'=>'multiple_choice','options'=>['leverage','stipulate','mitigate','synergize'],'correct'=>'mitigate','explanation'=>'"Mitigate" means to make something less severe. Common in risk management contexts.'],
        ]);
        $prev = $m->id;

        // â”€â”€ C1 â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
        $m = Module::create(['level_id'=>$lvl['CEFR C1']->id,'title'=>'Corporate Interview & Advanced Conditionals','description'=>'Master mixed conditionals, advanced vocabulary, and high-stakes professional conversation.','prerequisite_module_id'=>$prev,'order_index'=>1]);
        Material::create(['module_id'=>$m->id,'type'=>'vocab','content_data'=>['words'=>[
            ['word'=>'acumen','phonetic'=>'/ËˆÃ¦kjÊŠmÉ™n/','translation'=>'ketajaman pikiran/kecerdasan','example'=>'Her financial acumen impressed the board.'],
            ['word'=>'commensurate','phonetic'=>'/kÉ™ËˆmÉ›nÊƒÉ™rÉªt/','translation'=>'sebanding/setara','example'=>'The salary is commensurate with experience.'],
            ['word'=>'articulate','phonetic'=>'/É‘ËrËˆtÉªkjÊŠleÉªt/','translation'=>'mengutarakan dengan jelas','example'=>'He articulated his vision for the company clearly.'],
            ['word'=>'tenacious','phonetic'=>'/tÉªËˆneÉªÊƒÉ™s/','translation'=>'gigih/tekun','example'=>'A tenacious negotiator never accepts the first offer.'],
            ['word'=>'circumvent','phonetic'=>'/ËŒsÉœËrkÉ™mËˆvÉ›nt/','translation'=>'menghindari/menyiasati','example'=>'We found a way to circumvent the regulatory obstacles.'],
        ]]]);
        Material::create(['module_id'=>$m->id,'type'=>'grammar','content_data'=>[
            'title'=>'Mixed Conditionals & Subjunctive Mood',
            'explanation'=>'Mixed conditionals combine different time references. The subjunctive mood expresses wishes, suggestions, and hypothetical situations.',
            'structure'=>'Mixed: If + Past Perfect, would + base verb | Subjunctive: I suggest/recommend that + S + base verb',
            'rules'=>[
                ['rule'=>'Mixed Conditional (past cause â†’ present result)','example'=>'If I had studied law, I would be a partner by now.','translation'=>'Andai saya belajar hukum dulu, saya pasti sudah menjadi partner sekarang.'],
                ['rule'=>'Formal Subjunctive','example'=>'I recommend that she attend the leadership summit.','translation'=>'Saya merekomendasikan agar dia menghadiri puncak kepemimpinan tersebut.'],
                ['rule'=>'Inverted Conditional (formal writing)','example'=>'Had we known the risks, we would have proceeded differently.','translation'=>'Seandainya kami mengetahui risikonya, kami akan bertindak secara berbeda.'],
            ],
            'notes'=>'Inverted conditionals (Had/Were/Should) are common in formal legal and business writing. They replace "If" for a more sophisticated tone.',
        ]]);
        Material::create(['module_id'=>$m->id,'type'=>'pronounce','content_data'=>['phrases'=>[
            ['text'=>'Had we anticipated the market shift, we would have adjusted our strategy.','phonetic'=>'/hÃ¦d wiË Ã¦nËˆtÉªsÉªpeÉªtÉªd/','translation'=>'Andai kami mengantisipasi perubahan pasar, kami sudah menyesuaikan strategi.','tips'=>'Stress "HAD we" â€” this is inverted conditional. Avoid "If had we".'],
            ['text'=>'My compensation expectations are commensurate with my 10 years of experience.','phonetic'=>'/kÉ™ËˆmÉ›nÊƒÉ™rÉªt wÉªÃ°/','translation'=>'Ekspektasi kompensasi saya sebanding dengan 10 tahun pengalaman saya.','tips'=>'Pronounce commensurate: "kuh-MEN-shuh-rit", 4 syllables.'],
        ]]]);
        $q = Quiz::create(['module_id'=>$m->id,'passing_score'=>80,'title'=>'C1 Quiz â€” Advanced Conditionals & Corporate Language']);
        $this->addQ($q->id,[
            ['q'=>'Which is a correct Mixed Conditional?','type'=>'multiple_choice','options'=>['If I study harder, I will pass.','If I had taken that job, I would be richer now.','If I knew her, I would have called.','Had she studies more, she passes.'],'correct'=>'If I had taken that job, I would be richer now.','explanation'=>'Mixed Conditional: Past Perfect (had taken) + would + base verb (be). Mixes past cause with present result.'],
            ['q'=>'Formal subjunctive: "The committee recommends that she ___ the annual report."','type'=>'multiple_choice','options'=>['presents','present','presented','presenting'],'correct'=>'present','explanation'=>'After recommend/suggest/require + that, use the base form regardless of subject: "that she present".'],
            ['q'=>'Fill in the inverted conditional: "___ we received the funding, the project would have launched last year."','type'=>'fill_blank','options'=>null,'correct'=>'had','explanation'=>'Inverted conditional: "Had we received" replaces "If we had received" â€” used in formal/academic contexts.'],
            ['q'=>'Choose the most precise C1-level synonym for "smart business judgment":','type'=>'multiple_choice','options'=>['smartness','acumen','cleverness','intelligence'],'correct'=>'acumen','explanation'=>'"Acumen" specifically means sharp insight in a professional domain (e.g., financial acumen, business acumen).'],
        ]);
        $prev = $m->id;

        // â”€â”€ C2 â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
        $m = Module::create(['level_id'=>$lvl['CEFR C2']->id,'title'=>'Nuance, Idioms & Syntactic Inversion','description'=>'Command idiomatic expressions, literary devices, negative inversion, and native-like register shifts.','prerequisite_module_id'=>$prev,'order_index'=>1]);
        Material::create(['module_id'=>$m->id,'type'=>'vocab','content_data'=>['words'=>[
            ['word'=>'not only... but also','phonetic'=>'/nÉ’t ËˆoÊŠnli bÊŒt ËˆÉ”ËlsoÊŠ/','translation'=>'tidak hanya... tetapi juga (inversion)','example'=>'Not only did he finish first, but he also broke the record.'],
            ['word'=>'seldom','phonetic'=>'/ËˆsÉ›ldÉ™m/','translation'=>'jarang sekali','example'=>'Seldom have I witnessed such eloquence.'],
            ['word'=>'under no circumstances','phonetic'=>'/ËˆÊŒndÉ™r noÊŠ ËˆsÉœËrkÉ™mstÉ™nsÉªz/','translation'=>'bagaimanapun juga tidak (pernah)','example'=>'Under no circumstances should you disclose client data.'],
            ['word'=>'to beat around the bush','phonetic'=>'/tÉ™ biËt É™ËˆraÊŠnd Ã°É™ bÊŠÊƒ/','translation'=>'berputar-putar/tidak langsung ke inti','example'=>'Stop beating around the bush â€” what is your final offer?'],
            ['word'=>'to pull strings','phonetic'=>'/tÉ™ pÊŠl strÉªÅ‹z/','translation'=>'menggunakan pengaruh/koneksi','example'=>'He pulled strings to get the contract approved quickly.'],
        ]]]);
        Material::create(['module_id'=>$m->id,'type'=>'grammar','content_data'=>[
            'title'=>'Negative & Emphatic Inversion',
            'explanation'=>'Inversion (placing the auxiliary before the subject) is used for emphasis, formal register, and after negative adverbials. It is a hallmark of C2-level writing and speech.',
            'structure'=>'Negative Adverb/Phrase + Auxiliary + Subject + Main Verb',
            'rules'=>[
                ['rule'=>'Not only... but also','example'=>'Not only is she brilliant, but she is also humble.','translation'=>'Dia tidak hanya brilian, tetapi juga rendah hati.'],
                ['rule'=>'Never / Seldom','example'=>'Never have I seen such dedication.','translation'=>'Belum pernah saya melihat ketekunan seperti itu.'],
                ['rule'=>'Under no circumstances','example'=>'Under no circumstances will we compromise on quality.','translation'=>'Bagaimanapun juga kami tidak akan berkompromi soal kualitas.'],
                ['rule'=>'Hardly / Scarcely...when','example'=>'Hardly had she arrived when the meeting started.','translation'=>'Baru saja dia tiba, pertemuan pun dimulai.'],
                ['rule'=>'Only after / Only when','example'=>'Only after careful deliberation did we reach a consensus.','translation'=>'Hanya setelah pertimbangan matang kami mencapai konsensus.'],
            ],
            'notes'=>'IMPORTANT: Inversion always triggers auxiliary-subject inversion. "Never I have seen" is WRONG. It must be "Never HAVE I SEEN." The auxiliary verb moves before the subject.',
        ]]);
        Material::create(['module_id'=>$m->id,'type'=>'pronounce','content_data'=>['phrases'=>[
            ['text'=>'Not only did he refuse the offer, but he also demanded an apology.','phonetic'=>'/nÉ’t ËˆoÊŠnli dÉªd hiË rÉªËˆfjuËz/','translation'=>'Dia tidak hanya menolak tawaran itu, tetapi juga menuntut permintaan maaf.','tips'=>'Stress "NOT on-LY" and "BUT he AL-so" â€” the inversion "did he" sounds formal and deliberate.'],
            ['text'=>'Under no circumstances will this information be disclosed.','phonetic'=>'/ËˆÊŒndÉ™r noÊŠ ËˆsÉœËrkÉ™mstÉ™nsÉªz wÉªl/','translation'=>'Bagaimanapun juga informasi ini tidak akan diungkapkan.','tips'=>'Deliver slowly and firmly. Stress "NO" and "CIR-cum-stanc-es".'],
            ['text'=>'Seldom do we encounter a mind of such caliber.','phonetic'=>'/ËˆsÉ›ldÉ™m duË wiË ÉªnËˆkaÊŠntÉ™r/','translation'=>'Jarang sekali kita bertemu pikiran sekaliber itu.','tips'=>'Stress "SEL-dom" and "CA-li-ber".'],
        ]]]);
        $q = Quiz::create(['module_id'=>$m->id,'passing_score'=>80,'title'=>'C2 Quiz â€” Inversion, Nuance & Idioms']);
        $this->addQ($q->id,[
            ['q'=>'Which sentence uses emphatic inversion CORRECTLY?','type'=>'multiple_choice','options'=>['Never I have encountered such genius.','Seldom she has spoken so eloquently.','Not only did he win, but he also set a record.','Under no circumstances we will reveal the source.'],'correct'=>'Not only did he win, but he also set a record.','explanation'=>'"Not only did he" is correct inversion: negative phrase + auxiliary (did) + subject (he).'],
            ['q'=>'What does "to beat around the bush" mean?','type'=>'multiple_choice','options'=>['To physically hit bushes','To avoid coming to the main point','To complete a task very slowly','To search for hidden information'],'correct'=>'To avoid coming to the main point','explanation'=>'"Beat around the bush" means to avoid discussing the main topic directly â€” to be indirect or evasive.'],
            ['q'=>'Transform to inverted form: "I have never witnessed such eloquence."','type'=>'fill_blank','options'=>null,'correct'=>'never have i witnessed such eloquence','explanation'=>'Inversion with "never": move the auxiliary "have" before "I" â†’ "Never have I witnessed..."'],
            ['q'=>'In "Hardly had the ink dried when a new crisis emerged," what does "hardly...when" express?','type'=>'multiple_choice','options'=>['A contrast between two equal events','One event following almost immediately after another','A condition that must be met','A repeated habitual action'],'correct'=>'One event following almost immediately after another','explanation'=>'"Hardly...when" express two events happening in very rapid succession. It is a literary/formal device.'],
        ]);
    }

    // =========================================================================
    //  MANDARIN â€” Full HSK 1 â†’ 9
    // =========================================================================
    private function seedMandarin(Language $mandarin): void
    {
        $levelDefs = [
            ['name'=>'HSK 1','order'=>1,'desc'=>'150 words â€” basic phrases, greetings, and survival Mandarin'],
            ['name'=>'HSK 2','order'=>2,'desc'=>'300 words â€” daily life, simple wants and descriptions'],
            ['name'=>'HSK 3','order'=>3,'desc'=>'600 words â€” travel, workplace basics, æŠŠ (bÇŽ) construction'],
            ['name'=>'HSK 4','order'=>4,'desc'=>'1200 words â€” opinions, emotions, complex sentences'],
            ['name'=>'HSK 5','order'=>5,'desc'=>'2500 words â€” abstract topics, newspaper-level reading'],
            ['name'=>'HSK 6','order'=>6,'desc'=>'5000 words â€” near-native fluency, formal speech'],
            ['name'=>'HSK 7','order'=>7,'desc'=>'Advanced academic â€” research, literature, political texts'],
            ['name'=>'HSK 8','order'=>8,'desc'=>'Professional mastery â€” technical writing, debate, cultural nuance'],
            ['name'=>'HSK 9','order'=>9,'desc'=>'Native-level proficiency â€” classical Chinese, chengyu, rhetorical devices'],
        ];
        $lvl = [];
        foreach ($levelDefs as $l) {
            $lvl[$l['name']] = Level::create(['language_id'=>$mandarin->id,'name'=>$l['name'],'order_index'=>$l['order'],'description'=>$l['desc']]);
        }

        $prev = null;

        // â”€â”€ HSK 1 â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
        $m = Module::create(['level_id'=>$lvl['HSK 1']->id,'title'=>'Basic Greetings & Numbers','description'=>'Master essential Mandarin greetings, numbers 1-10, and self-introduction.','prerequisite_module_id'=>null,'order_index'=>1]);
        Material::create(['module_id'=>$m->id,'type'=>'vocab','content_data'=>['words'=>[
            ['word'=>'ä½ å¥½ (NÇ hÇŽo)','phonetic'=>'NÇ hÇŽo','translation'=>'Halo / Apa kabar?','example'=>'ä½ å¥½ï¼æˆ‘å«å°æ˜Žã€‚'],
            ['word'=>'è°¢è°¢ (XiÃ¨xiÃ¨)','phonetic'=>'XiÃ¨xiÃ¨','translation'=>'Terima kasih','example'=>'è°¢è°¢ä½ çš„å¸®åŠ©ã€‚'],
            ['word'=>'å†è§ (ZÃ ijiÃ n)','phonetic'=>'ZÃ ijiÃ n','translation'=>'Sampai jumpa','example'=>'å†è§ï¼æ˜Žå¤©è§ï¼'],
            ['word'=>'æˆ‘ (WÇ’)','phonetic'=>'WÇ’','translation'=>'Saya / Aku','example'=>'æˆ‘æ˜¯å­¦ç”Ÿã€‚'],
            ['word'=>'æ˜¯ (ShÃ¬)','phonetic'=>'ShÃ¬','translation'=>'Adalah (to be)','example'=>'ä»–æ˜¯è€å¸ˆã€‚'],
        ]]]);
        Material::create(['module_id'=>$m->id,'type'=>'grammar','content_data'=>['title'=>'æ˜¯ (ShÃ¬) â€” The Mandarin "to be"','explanation'=>'æ˜¯ (shÃ¬) links subject and noun. It does NOT change form based on the subject.','structure'=>'Subject + æ˜¯ (shÃ¬) + Noun','rules'=>[['rule'=>'Affirmative','example'=>'æˆ‘æ˜¯å­¦ç”Ÿã€‚','translation'=>'Saya adalah pelajar.'],['rule'=>'Negative â€” ä¸æ˜¯','example'=>'æˆ‘ä¸æ˜¯è€å¸ˆã€‚','translation'=>'Saya bukan guru.'],['rule'=>'Question â€” add å—','example'=>'ä½ æ˜¯å­¦ç”Ÿå—ï¼Ÿ','translation'=>'Apakah kamu pelajar?']],'notes'=>'æ˜¯ uses 4th tone (falling). ä¸ becomes 2nd tone before another 4th tone: ä¸æ˜¯ â†’ bÃº shÃ¬.']]);
        Material::create(['module_id'=>$m->id,'type'=>'pronounce','content_data'=>['phrases'=>[['text'=>'ä½ å¥½ï¼æˆ‘å« Budiã€‚æˆ‘æ˜¯å°åº¦å°¼è¥¿äºšäººã€‚','phonetic'=>'NÇ hÇŽo! WÇ’ jiÃ o Budi. WÇ’ shÃ¬ YÃ¬ndÃ¹nÃ­xÄ«yÇŽ rÃ©n.','translation'=>'Halo! Nama saya Budi. Saya orang Indonesia.','tips'=>'Two 3rd tones together: NÃ­ hÇŽo (first rises to 2nd tone).'],['text'=>'è°¢è°¢ï¼å†è§ï¼','phonetic'=>'XiÃ¨xiÃ¨! ZÃ ijiÃ n!','translation'=>'Terima kasih! Sampai jumpa!','tips'=>'Both syllables 4th tone (falling sharp).']]]]);
        $q = Quiz::create(['module_id'=>$m->id,'passing_score'=>80,'title'=>'HSK 1 Quiz â€” Basic Greetings']);
        $this->addQ($q->id,[
            ['q'=>'What does "è°¢è°¢ (XiÃ¨xiÃ¨)" mean?','type'=>'multiple_choice','options'=>['Hello','Goodbye','Thank you','Yes'],'correct'=>'Thank you','explanation'=>'"è°¢è°¢" means Thank you. One of the first essential Mandarin words.'],
            ['q'=>'How do you say "I am a student" in Mandarin?','type'=>'multiple_choice','options'=>['æˆ‘ä¸æ˜¯å­¦ç”Ÿã€‚','æˆ‘æ˜¯å­¦ç”Ÿã€‚','ä»–æ˜¯å­¦ç”Ÿã€‚','ä½ æ˜¯å­¦ç”Ÿå—ï¼Ÿ'],'correct'=>'æˆ‘æ˜¯å­¦ç”Ÿã€‚','explanation'=>'æˆ‘(I) + æ˜¯(am) + å­¦ç”Ÿ(student) = æˆ‘æ˜¯å­¦ç”Ÿã€‚'],
            ['q'=>'Fill in to make negative: "æˆ‘ ___ è€å¸ˆã€‚" (I am not a teacher)','type'=>'fill_blank','options'=>null,'correct'=>'ä¸æ˜¯','explanation'=>'Negate æ˜¯ with ä¸æ˜¯ (bÃº shÃ¬). æˆ‘ä¸æ˜¯è€å¸ˆ = I am not a teacher.'],
            ['q'=>'How do you form a yes/no question from "ä½ æ˜¯å­¦ç”Ÿã€‚"?','type'=>'multiple_choice','options'=>['ä½ æ˜¯å­¦ç”Ÿï¼Ÿ','ä½ æ˜¯å­¦ç”Ÿå—ï¼Ÿ','ä½ ä¸æ˜¯å­¦ç”Ÿã€‚','ä½ æ˜¯å­¦ç”Ÿå§ã€‚'],'correct'=>'ä½ æ˜¯å­¦ç”Ÿå—ï¼Ÿ','explanation'=>'Add å— (ma) at the end â€” word order does NOT change, unlike English.'],
        ]);
        $prev = $m->id;

        // â”€â”€ HSK 2 â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
        $m = Module::create(['level_id'=>$lvl['HSK 2']->id,'title'=>'Daily Life Vocabulary & æƒ³ (XiÇŽng)','description'=>'Expand vocabulary for daily activities; use æƒ³ to express desires and plans.','prerequisite_module_id'=>$prev,'order_index'=>1]);
        Material::create(['module_id'=>$m->id,'type'=>'vocab','content_data'=>['words'=>[['word'=>'åƒé¥­ (ChÄ« fÃ n)','phonetic'=>'ChÄ« fÃ n','translation'=>'Makan','example'=>'æˆ‘æƒ³åƒé¥­ã€‚'],['word'=>'å–æ°´ (HÄ“ shuÇ)','phonetic'=>'HÄ“ shuÇ','translation'=>'Minum air','example'=>'ä½ è¦å–æ°´å—ï¼Ÿ'],['word'=>'åŽ» (QÃ¹)','phonetic'=>'QÃ¹','translation'=>'Pergi','example'=>'æˆ‘åŽ»å­¦æ ¡ã€‚'],['word'=>'å•†åº— (ShÄngdiÃ n)','phonetic'=>'ShÄngdiÃ n','translation'=>'Toko','example'=>'é‚£ä¸ªå•†åº—å¾ˆå¤§ã€‚'],['word'=>'å¤šå°‘é’± (DuÅshÇŽo qiÃ¡n)','phonetic'=>'DuÅshÇŽo qiÃ¡n','translation'=>'Berapa harganya?','example'=>'è¿™ä¸ªå¤šå°‘é’±ï¼Ÿ']]]]);
        Material::create(['module_id'=>$m->id,'type'=>'grammar','content_data'=>['title'=>'æƒ³ (XiÇŽng) â€” Want to','explanation'=>'æƒ³ is a modal verb meaning "to want to". It precedes the main verb directly.','structure'=>'Subject + æƒ³ + Verb + Object','rules'=>[['rule'=>'Basic desire','example'=>'æˆ‘æƒ³åƒåŒ—äº¬çƒ¤é¸­ã€‚','translation'=>'Saya ingin makan Peking Duck.'],['rule'=>'Negative â€” ä¸æƒ³','example'=>'æˆ‘ä¸æƒ³åŽ»å­¦æ ¡ã€‚','translation'=>'Saya tidak ingin pergi ke sekolah.'],['rule'=>'Question â€” æƒ³...å—ï¼Ÿ','example'=>'ä½ æƒ³å–å’–å•¡å—ï¼Ÿ','translation'=>'Apakah kamu ingin minum kopi?']],'notes'=>'æƒ³ (4th tone) also means "to think/miss". Context determines: æˆ‘æƒ³ä½  = I miss you.']]);
        Material::create(['module_id'=>$m->id,'type'=>'pronounce','content_data'=>['phrases'=>[['text'=>'è¿™ä¸ªå¤šå°‘é’±ï¼Ÿ','phonetic'=>'ZhÃ¨ge duÅshÇŽo qiÃ¡n?','translation'=>'Berapa harga ini?','tips'=>'Essential shopping phrase. ZhÃ¨(4th) gÃ¨(neutral) duÅ(1st) shÇŽo(3rd) qiÃ¡n(2nd).'],['text'=>'æˆ‘æƒ³åŽ»åŒ—äº¬ã€‚','phonetic'=>'WÇ’ xiÇŽng qÃ¹ BÄ›ijÄ«ng.','translation'=>'Saya ingin pergi ke Beijing.','tips'=>'XiÇŽng(3rd) QÃ¹(4th). BÄ›ijÄ«ng: BÄ›i(3rd) jÄ«ng(1st).']]]]); 
        $q = Quiz::create(['module_id'=>$m->id,'passing_score'=>80,'title'=>'HSK 2 Quiz â€” Daily Life & æƒ³']);
        $this->addQ($q->id,[
            ['q'=>'What does "å¤šå°‘é’±" mean?','type'=>'multiple_choice','options'=>['Where is it?','How much does it cost?','What time is it?','How many people?'],'correct'=>'How much does it cost?','explanation'=>'å¤šå°‘ = how much/many, é’± = money. Together: How much does it cost?'],
            ['q'=>'Complete: "æˆ‘ ___ åŽ»å›¾ä¹¦é¦†ã€‚"','type'=>'multiple_choice','options'=>['æ˜¯','ä¸','æƒ³','æœ‰'],'correct'=>'æƒ³','explanation'=>'æƒ³ (xiÇŽng) is the modal verb meaning "want to".'],
            ['q'=>'Fill in: "ä½  ___ åƒé¢æ¡å—ï¼Ÿ"','type'=>'fill_blank','options'=>null,'correct'=>'æƒ³','explanation'=>'Structure: ä½  + æƒ³ + eat + noodles + å—?'],
            ['q'=>'What is the negative form of æƒ³?','type'=>'multiple_choice','options'=>['æ²¡æƒ³','ä¸æƒ³','æ²¡æœ‰æƒ³','åˆ«æƒ³äº†'],'correct'=>'ä¸æƒ³','explanation'=>'Negate æƒ³ with ä¸æƒ³ (bÃ¹ xiÇŽng) = do not want to.'],
        ]);
        $prev = $m->id;

        // â”€â”€ HSK 3 â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
        $m = Module::create(['level_id'=>$lvl['HSK 3']->id,'title'=>'Travel & Work â€” æŠŠ (BÇŽ) Construction','description'=>'Navigate real-world situations: asking directions, workplace dialogue, æŠŠ sentences.','prerequisite_module_id'=>$prev,'order_index'=>1]);
        Material::create(['module_id'=>$m->id,'type'=>'vocab','content_data'=>['words'=>[['word'=>'å·¦è¾¹/å³è¾¹','phonetic'=>'ZuÇ’ biÄn / YÃ²u biÄn','translation'=>'Sisi kiri / Sisi kanan','example'=>'é“¶è¡Œåœ¨ä½ çš„å·¦è¾¹ã€‚'],['word'=>'ç›´èµ° (ZhÃ­ zÇ’u)','phonetic'=>'ZhÃ­ zÇ’u','translation'=>'Jalan lurus','example'=>'ç›´èµ°ï¼Œç„¶åŽå·¦è½¬ã€‚'],['word'=>'ä¼šè®® (HuÃ¬yÃ¬)','phonetic'=>'HuÃ¬yÃ¬','translation'=>'Rapat','example'=>'æ˜Žå¤©ä¸Šåˆæœ‰ä¼šè®®ã€‚'],['word'=>'æŠ¥å‘Š (BÃ ogÃ o)','phonetic'=>'BÃ ogÃ o','translation'=>'Laporan','example'=>'æˆ‘éœ€è¦æäº¤æŠ¥å‘Šã€‚'],['word'=>'æŠŠ (BÇŽ)','phonetic'=>'BÇŽ','translation'=>'Partikel objek (dispositive)','example'=>'è¯·æŠŠæ–‡ä»¶å‘ç»™æˆ‘ã€‚']]]]);
        Material::create(['module_id'=>$m->id,'type'=>'grammar','content_data'=>['title'=>'æŠŠ (BÇŽ) Construction','explanation'=>'æŠŠ moves the object before the verb to emphasize what happens to it.','structure'=>'Subject + æŠŠ + Object + Verb + Complement','rules'=>[['rule'=>'Basic æŠŠ','example'=>'è¯·æŠŠè¿™ä»½æŠ¥å‘Šå‘ç»™æˆ‘ã€‚','translation'=>'Tolong kirim laporan ini kepada saya.'],['rule'=>'Result complement','example'=>'ä»–æŠŠä½œä¸šåšå®Œäº†ã€‚','translation'=>'Dia menyelesaikan pekerjaannya.'],['rule'=>'Directional complement','example'=>'æŠŠæ¤…å­æ¬è¿‡æ¥ã€‚','translation'=>'Bawa kursi ke sini.']],'notes'=>'The verb after æŠŠ MUST have a result/direction complement â€” it cannot stand alone.']]);
        Material::create(['module_id'=>$m->id,'type'=>'pronounce','content_data'=>['phrases'=>[['text'=>'è¯·é—®ï¼Œåœ°é“ç«™æ€Žä¹ˆèµ°ï¼Ÿ','phonetic'=>'QÇng wÃ¨n, dÃ¬tiÄ› zhÃ n zÄ›nme zÇ’u?','translation'=>'Permisi, bagaimana cara ke stasiun metro?','tips'=>'QÇng wÃ¨n = polite opener "May I ask / Excuse me".'],['text'=>'è¯·æŠŠæ–‡ä»¶å‘ç»™ç»ç†ã€‚','phonetic'=>'QÇng bÇŽ wÃ©njiÃ n fÄ gÄ›i jÄ«nglÇ.','translation'=>'Tolong kirim dokumen kepada manajer.','tips'=>'Object (æ–‡ä»¶) comes BEFORE the verb (å‘) in æŠŠ construction.']]]]); 
        $q = Quiz::create(['module_id'=>$m->id,'passing_score'=>80,'title'=>'HSK 3 Quiz â€” Travel & æŠŠ']);
        $this->addQ($q->id,[
            ['q'=>'In "è¯·æŠŠæŠ¥å‘Šäº¤ç»™æˆ‘", what is the function of æŠŠ?','type'=>'multiple_choice','options'=>['Marks the subject','Marks the object being disposed of','Time marker','Negates the sentence'],'correct'=>'Marks the object being disposed of','explanation'=>'æŠŠ (bÇŽ) moves the object (æŠ¥å‘Š) before the verb, showing it is being acted upon.'],
            ['q'=>'Which æŠŠ sentence is correct?','type'=>'multiple_choice','options'=>['ä»–æŠŠä¹¦çœ‹ã€‚','å¥¹æŠŠä½œä¸šåšå®Œäº†ã€‚','æˆ‘æŠŠåƒäº†é¥­ã€‚','ä½ æŠŠæ°´å–ï¼Ÿ'],'correct'=>'å¥¹æŠŠä½œä¸šåšå®Œäº†ã€‚','explanation'=>'"åšå®Œäº†" = verb + result complement (åš=do, å®Œ=finish, äº†=completion). æŠŠ requires a complement.'],
            ['q'=>'Fill in: "ç›´èµ°ï¼Œç„¶åŽ___è½¬ï¼Œå°±åˆ°äº†ã€‚"','type'=>'fill_blank','options'=>null,'correct'=>'å·¦','explanation'=>'å·¦(zuÇ’) = left. å³(yÃ²u) = right. å·¦è½¬ = turn left.'],
            ['q'=>'What does "ä¼šè®® (HuÃ¬yÃ¬)" mean?','type'=>'multiple_choice','options'=>['Report','Meeting','Deadline','Project'],'correct'=>'Meeting','explanation'=>'ä¼šè®® = meeting/conference. å¼€ä¼š (kÄi huÃ¬) = to have a meeting.'],
        ]);
        $prev = $m->id;

        // â”€â”€ HSK 4 â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
        $m = Module::create(['level_id'=>$lvl['HSK 4']->id,'title'=>'Opinions & è™½ç„¶...ä½†æ˜¯ Concession','description'=>'Express opinions and contrast ideas using concessive connectors and emotional vocabulary.','prerequisite_module_id'=>$prev,'order_index'=>1]);
        Material::create(['module_id'=>$m->id,'type'=>'vocab','content_data'=>['words'=>[['word'=>'è™½ç„¶...ä½†æ˜¯','phonetic'=>'SuÄ«rÃ¡n...dÃ nshÃ¬','translation'=>'Meskipun...tetapi','example'=>'è™½ç„¶å¾ˆç´¯ï¼Œä½†æ˜¯æˆ‘è¿˜è¦å·¥ä½œã€‚'],['word'=>'è®¤ä¸º (RÃ¨nwÃ©i)','phonetic'=>'RÃ¨nwÃ©i','translation'=>'Berpendapat / Menganggap','example'=>'æˆ‘è®¤ä¸ºè¿™ä¸ªè®¡åˆ’å¾ˆå¥½ã€‚'],['word'=>'æ‹…å¿ƒ (DÄnxÄ«n)','phonetic'=>'DÄnxÄ«n','translation'=>'Khawatir','example'=>'æˆ‘å¾ˆæ‹…å¿ƒä»–çš„å¥åº·ã€‚'],['word'=>'å»ºè®® (JiÃ nyÃ¬)','phonetic'=>'JiÃ nyÃ¬','translation'=>'Saran / Menyarankan','example'=>'æˆ‘å»ºè®®ä½ å¤šä¼‘æ¯ã€‚'],['word'=>'è¶Šæ¥è¶Š (YuÃ¨ lÃ¡i yuÃ¨)','phonetic'=>'YuÃ¨ lÃ¡i yuÃ¨','translation'=>'Semakin...semakin','example'=>'å¤©æ°”è¶Šæ¥è¶Šå†·äº†ã€‚']]]]);
        Material::create(['module_id'=>$m->id,'type'=>'grammar','content_data'=>['title'=>'è™½ç„¶...ä½†æ˜¯ & è¶Šæ¥è¶Š','explanation'=>'è™½ç„¶...ä½†æ˜¯ expresses concession (although...but). è¶Šæ¥è¶Š shows a progressive increase.','structure'=>'è™½ç„¶ + Clause A, ä½†æ˜¯ + Clause B | Subject + è¶Šæ¥è¶Š + Adj','rules'=>[['rule'=>'Concession','example'=>'è™½ç„¶ä»–å¾ˆå¿™ï¼Œä½†æ˜¯ä»–æ¯å¤©è¿åŠ¨ã€‚','translation'=>'Meskipun dia sibuk, tetapi dia berolahraga setiap hari.'],['rule'=>'Progressive change','example'=>'æˆ‘çš„ä¸­æ–‡è¶Šæ¥è¶Šå¥½äº†ã€‚','translation'=>'Bahasa Mandarin saya semakin baik.'],['rule'=>'Opinion','example'=>'æˆ‘è®¤ä¸ºå­¦ä¹ ä¸­æ–‡å¾ˆæœ‰æ„æ€ã€‚','translation'=>'Saya berpendapat belajar Mandarin sangat menarik.']],'notes'=>'In Mandarin, è™½ç„¶ appears in the FIRST clause but ä½†æ˜¯ still appears in the second â€” unlike English where "although" and "but" cannot both appear.']]);
        Material::create(['module_id'=>$m->id,'type'=>'pronounce','content_data'=>['phrases'=>[['text'=>'è™½ç„¶å¾ˆç´¯ï¼Œä½†æ˜¯æˆ‘è¿˜è¦ç»§ç»­ã€‚','phonetic'=>'SuÄ«rÃ¡n hÄ›n lÃ¨i, dÃ nshÃ¬ wÇ’ hÃ¡i yÃ o jÃ¬xÃ¹.','translation'=>'Meskipun sangat lelah, saya masih harus melanjutkan.','tips'=>'SuÄ«rÃ¡n pause dÃ nshÃ¬ â€” the pause between clauses is important.'],['text'=>'æˆ‘è¶Šæ¥è¶Šå–œæ¬¢åŒ—äº¬äº†ã€‚','phonetic'=>'WÇ’ yuÃ¨ lÃ¡i yuÃ¨ xÇhuÄn BÄ›ijÄ«ng le.','translation'=>'Saya semakin suka Beijing.','tips'=>'Stress each è¶Š equally: yuÃ¨ LÃI yuÃ¨ â€” rhythmic pattern.']]]]); 
        $q = Quiz::create(['module_id'=>$m->id,'passing_score'=>80,'title'=>'HSK 4 Quiz â€” Opinions & Complex Sentences']);
        $this->addQ($q->id,[
            ['q'=>'è™½ç„¶...ä½†æ˜¯ is equivalent to which English structure?','type'=>'multiple_choice','options'=>['Because...therefore','If...then','Although...but (concession)','Not only...but also'],'correct'=>'Although...but (concession)','explanation'=>'è™½ç„¶ = although/even though; ä½†æ˜¯ = but/however. Together they form a concessive pair.'],
            ['q'=>'Fill in: "æˆ‘çš„è‹±è¯­è¶Šæ¥è¶Š___äº†ã€‚"','type'=>'fill_blank','options'=>null,'correct'=>'å¥½','explanation'=>'è¶Šæ¥è¶Š + adjective = progressively more. å¥½ = good. è¶Šæ¥è¶Šå¥½ = better and better.'],
            ['q'=>'Which sentence correctly uses è®¤ä¸º?','type'=>'multiple_choice','options'=>['æˆ‘è®¤ä¸ºå¾ˆå¥½ã€‚','æˆ‘è®¤ä¸ºè¿™ä¸ªæ–¹æ³•å¾ˆæœ‰æ•ˆã€‚','è®¤ä¸ºæˆ‘å¾ˆå¿™ã€‚','æˆ‘è®¤ä¸ºåŽ»äº†ã€‚'],'correct'=>'æˆ‘è®¤ä¸ºè¿™ä¸ªæ–¹æ³•å¾ˆæœ‰æ•ˆã€‚','explanation'=>'è®¤ä¸º requires a full clause as its object: æˆ‘è®¤ä¸º + [this method is very effective].'],
            ['q'=>'What does å»ºè®® mean?','type'=>'multiple_choice','options'=>['Requirement','Suggestion/Advice','Decision','Order'],'correct'=>'Suggestion/Advice','explanation'=>'å»ºè®® (jiÃ nyÃ¬) = to suggest / recommendation. æˆ‘å»ºè®®ä½ ... = I suggest you...'],
        ]);
        $prev = $m->id;

        // â”€â”€ HSK 5 â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
        $m = Module::create(['level_id'=>$lvl['HSK 5']->id,'title'=>'Abstract Topics & è¿ž...éƒ½/ä¹Ÿ Emphasis','description'=>'Discuss abstract ideas; use è¿ž...éƒ½/ä¹Ÿ for emphasis; read newspaper-level vocabulary.','prerequisite_module_id'=>$prev,'order_index'=>1]);
        Material::create(['module_id'=>$m->id,'type'=>'vocab','content_data'=>['words'=>[['word'=>'çŽ¯å¢ƒ (HuÃ¡njÃ¬ng)','phonetic'=>'HuÃ¡njÃ¬ng','translation'=>'Lingkungan','example'=>'æˆ‘ä»¬åº”è¯¥ä¿æŠ¤çŽ¯å¢ƒã€‚'],['word'=>'ç»æµŽ (JÄ«ngjÃ¬)','phonetic'=>'JÄ«ngjÃ¬','translation'=>'Ekonomi','example'=>'ä¸­å›½ç»æµŽå‘å±•å¾ˆå¿«ã€‚'],['word'=>'å½±å“ (YÇngxiÇŽng)','phonetic'=>'YÇngxiÇŽng','translation'=>'Pengaruh / Mempengaruhi','example'=>'å¤©æ°”å½±å“äº†æˆ‘ä»¬çš„è®¡åˆ’ã€‚'],['word'=>'è¿ž...éƒ½/ä¹Ÿ','phonetic'=>'LiÃ¡n...dÅu/yÄ›','translation'=>'Bahkan...pun (penekanan)','example'=>'è¿žå°å­©éƒ½çŸ¥é“è¿™ä»¶äº‹ã€‚'],['word'=>'å°½ç®¡ (JÇnguÇŽn)','phonetic'=>'JÇnguÇŽn','translation'=>'Walaupun / Meskipun (formal)','example'=>'å°½ç®¡å›°éš¾ï¼Œä»–è¿˜æ˜¯åšæŒäº†ã€‚']]]]);
        Material::create(['module_id'=>$m->id,'type'=>'grammar','content_data'=>['title'=>'è¿ž...éƒ½/ä¹Ÿ â€” Emphatic "Even" Structure','explanation'=>'è¿ž...éƒ½/ä¹Ÿ emphasizes that even the most extreme/unexpected case is included.','structure'=>'è¿ž + [unexpected element] + éƒ½/ä¹Ÿ + Verb','rules'=>[['rule'=>'Basic emphasis','example'=>'ä»–è¿žé¥­éƒ½ä¸åƒäº†ã€‚','translation'=>'Dia bahkan tidak makan nasi pun.'],['rule'=>'Even a child knows','example'=>'è¿žå°å­©éƒ½çŸ¥é“è¿™ä¸ªé“ç†ã€‚','translation'=>'Bahkan anak kecil pun tahu prinsip ini.'],['rule'=>'With ä¹Ÿ','example'=>'æˆ‘è¿žä¸€åˆ†é’±ä¹Ÿæ²¡æœ‰ã€‚','translation'=>'Bahkan satu sen pun saya tidak punya.']],'notes'=>'è¿ž always appears BEFORE the emphasized element, and éƒ½/ä¹Ÿ comes right after that element before the verb.']]);
        Material::create(['module_id'=>$m->id,'type'=>'pronounce','content_data'=>['phrases'=>[['text'=>'è¿žä»–ä¹Ÿä¸çŸ¥é“è¿™ä»¶äº‹ã€‚','phonetic'=>'LiÃ¡n tÄ yÄ› bÃ¹ zhÄ«dÃ o zhÃ¨ jiÃ n shÃ¬.','translation'=>'Bahkan dia pun tidak tahu tentang hal ini.','tips'=>'LiÃ¡n(2nd) stress â€” it signals the emphatic element coming next.'],['text'=>'å°½ç®¡å›°éš¾é‡é‡ï¼Œæˆ‘ä»¬ä¸ä¼šæ”¾å¼ƒã€‚','phonetic'=>'JÇnguÇŽn kÃ¹nnan chÃ³ngchÃ³ng, wÇ’men bÃ¹ huÃ¬ fÃ ngqÃ¬.','translation'=>'Meskipun ada banyak kesulitan, kami tidak akan menyerah.','tips'=>'Formal register â€” appropriate for presentations and writing.']]]]); 
        $q = Quiz::create(['module_id'=>$m->id,'passing_score'=>80,'title'=>'HSK 5 Quiz â€” Emphasis & Abstract Vocabulary']);
        $this->addQ($q->id,[
            ['q'=>'è¿ž...éƒ½ is used to express:','type'=>'multiple_choice','options'=>['Progressive change','Emphatic inclusion (even...also)','Concession','Sequence of events'],'correct'=>'Emphatic inclusion (even...also)','explanation'=>'è¿ž...éƒ½/ä¹Ÿ highlights the most extreme or unexpected case to emphasize a point.'],
            ['q'=>'Fill in: "è¿žä»–çš„åå­—æˆ‘___è®°ä¸ä½ã€‚"','type'=>'fill_blank','options'=>null,'correct'=>'éƒ½','explanation'=>'è¿ž...éƒ½ pattern: è¿ž + emphasized element + éƒ½ + verb.'],
            ['q'=>'What does å½±å“ mean?','type'=>'multiple_choice','options'=>['Economy','Environment','Influence / Affect','Development'],'correct'=>'Influence / Affect','explanation'=>'å½±å“ (yÇngxiÇŽng) = influence (noun) or to affect/influence (verb).'],
            ['q'=>'Which sentence uses å°½ç®¡ correctly?','type'=>'multiple_choice','options'=>['å°½ç®¡ä»–å¾ˆåŠªåŠ›ï¼Œä»–æˆåŠŸäº†ã€‚','å°½ç®¡ä»–å¾ˆåŠªåŠ›ï¼Œä½†ä»–è¿˜æ˜¯å¤±è´¥äº†ã€‚','ä»–å°½ç®¡åŠªåŠ›å¤±è´¥äº†ã€‚','å°½ç®¡ï¼Œä»–åŠªåŠ›äº†ã€‚'],'correct'=>'å°½ç®¡ä»–å¾ˆåŠªåŠ›ï¼Œä½†ä»–è¿˜æ˜¯å¤±è´¥äº†ã€‚','explanation'=>'å°½ç®¡ (formal "although") is typically paired with ä½†/è¿˜æ˜¯/ä»ç„¶ in the second clause.'],
        ]);
        $prev = $m->id;

        // â”€â”€ HSK 6 â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
        $m = Module::create(['level_id'=>$lvl['HSK 6']->id,'title'=>'Formal Speech & æˆè¯­ (ChÃ©ngyÇ”) Introduction','description'=>'Master formal registers, 4-character idioms (æˆè¯­), and complex discourse connectors.','prerequisite_module_id'=>$prev,'order_index'=>1]);
        Material::create(['module_id'=>$m->id,'type'=>'vocab','content_data'=>['words'=>[['word'=>'ä¸€çŸ³äºŒé¸Ÿ','phonetic'=>'yÄ« shÃ­ Ã¨r niÇŽo','translation'=>'Sekali mendayung dua tiga pulau (idiom)','example'=>'è¿™ä¸ªè®¡åˆ’ä¸€çŸ³äºŒé¸Ÿï¼Œè§£å†³äº†ä¸¤ä¸ªé—®é¢˜ã€‚'],['word'=>'é©¬åˆ°æˆåŠŸ','phonetic'=>'mÇŽ dÃ o chÃ©ng gÅng','translation'=>'Sukses segera tiba (idiom selamat)','example'=>'ç¥ä½ é©¬åˆ°æˆåŠŸï¼'],['word'=>'ä¸è¨€è€Œå–»','phonetic'=>'bÃ¹ yÃ¡n Ã©r yÃ¹','translation'=>'Tidak perlu dikatakan â€” sudah jelas','example'=>'ä»–çš„æ‰åŽä¸è¨€è€Œå–»ã€‚'],['word'=>'å›ºç„¶ (GÃ¹rÃ¡n)','phonetic'=>'GÃ¹rÃ¡n','translation'=>'Memang benar / Tentu saja (formal)','example'=>'å›ºç„¶å›°éš¾ï¼Œä½†å¹¶éžä¸å¯èƒ½ã€‚'],['word'=>'ä½•å†µ (HÃ©kuÃ ng)','phonetic'=>'HÃ©kuÃ ng','translation'=>'Apalagi / Terlebih lagi','example'=>'å¤§äººéƒ½åšä¸åˆ°ï¼Œä½•å†µå­©å­ï¼Ÿ']]]]);
        Material::create(['module_id'=>$m->id,'type'=>'grammar','content_data'=>['title'=>'å›ºç„¶...ä½†æ˜¯ & ä½•å†µ â€” Advanced Discourse Connectors','explanation'=>'å›ºç„¶ acknowledges a concession formally; ä½•å†µ introduces a stronger case by analogy.','structure'=>'å›ºç„¶ + Clause A, ä½†/ä¹Ÿ + Clause B | Clause A, ä½•å†µ + Clause B','rules'=>[['rule'=>'å›ºç„¶ concession','example'=>'è¿™å›ºç„¶æ˜¯ä¸ªå¥½æ–¹æ³•ï¼Œä½†ä¹Ÿæœ‰å±€é™æ€§ã€‚','translation'=>'Ini memang metode yang baik, tapi ada keterbatasannya.'],['rule'=>'ä½•å†µ escalation','example'=>'è¿žä¸“å®¶éƒ½ä¸ç¡®å®šï¼Œä½•å†µæ™®é€šäººï¼Ÿ','translation'=>'Bahkan para ahli tidak yakin, apalagi orang biasa?'],['rule'=>'æˆè¯­ usage','example'=>'ä»–çš„æ¼”è®²ä¸€çŸ³äºŒé¸Ÿï¼Œæ—¢é¼“åŠ±äº†å›¢é˜Ÿï¼Œåˆè§£å†³äº†é—®é¢˜ã€‚','translation'=>'Pidatonya sekali mendayung dua tiga pulau â€” menyemangati tim sekaligus memecahkan masalah.']],'notes'=>'æˆè¯­ (4-character idioms) are extremely common in formal Chinese writing. Each has a classical story. Learn them as fixed units.']]);
        Material::create(['module_id'=>$m->id,'type'=>'pronounce','content_data'=>['phrases'=>[['text'=>'è¿™ä¸ªæ–¹æ¡ˆå›ºç„¶æœ‰ä¼˜ç‚¹ï¼Œä½†ä¹Ÿä¸æ˜¯æ²¡æœ‰é£Žé™©ã€‚','phonetic'=>'ZhÃ¨ge fÄngÃ n gÃ¹rÃ¡n yÇ’u yÅudiÇŽn, dÃ n yÄ› bÃº shÃ¬ mÃ©iyÇ’u fÄ“ngxiÇŽn.','translation'=>'Rencana ini memang punya kelebihan, tapi bukan tanpa risiko.','tips'=>'å›ºç„¶ signals acknowledgment â€” pause after it. Formal business/academic register.'],['text'=>'ä¸€çŸ³äºŒé¸Ÿï¼Œè¿™çœŸæ˜¯ä¸ªå¥½ä¸»æ„ï¼','phonetic'=>'YÄ« shÃ­ Ã¨r niÇŽo, zhÃ¨ zhÄ“n shÃ¬ gÃ¨ hÇŽo zhÇ”yÃ¬!','translation'=>'Sekali jalan dua masalah selesai â€” ini benar-benar ide bagus!','tips'=>'æˆè¯­ are spoken as a set unit â€” no pauses between characters.']]]]); 
        $q = Quiz::create(['module_id'=>$m->id,'passing_score'=>80,'title'=>'HSK 6 Quiz â€” Formal Speech & æˆè¯­']);
        $this->addQ($q->id,[
            ['q'=>'What does the æˆè¯­ "ä¸€çŸ³äºŒé¸Ÿ" mean?','type'=>'multiple_choice','options'=>['One stone, two birds â€” to kill two birds with one stone','One rock, two mountains â€” to overcome double obstacles','One arrow, two targets â€” to aim twice','One fish, two hooks â€” to bait twice'],'correct'=>'One stone, two birds â€” to kill two birds with one stone','explanation'=>'ä¸€çŸ³äºŒé¸Ÿ = achieving two goals with one action â€” equivalent to "kill two birds with one stone".'],
            ['q'=>'ä½•å†µ is used to:','type'=>'multiple_choice','options'=>['Introduce a weaker case','Introduce a stronger case by analogy','Concede a point','Contrast two equal ideas'],'correct'=>'Introduce a stronger case by analogy','explanation'=>'ä½•å†µ escalates the argument: if the first case is already extreme, the second (following ä½•å†µ) is even more so.'],
            ['q'=>'Fill in: "ä»–çš„æ‰åŽ___ã€‚"','type'=>'fill_blank','options'=>null,'correct'=>'ä¸è¨€è€Œå–»','explanation'=>'ä¸è¨€è€Œå–» = self-evident / goes without saying.'],
            ['q'=>'What is the correct use of å›ºç„¶?','type'=>'multiple_choice','options'=>['å›ºç„¶ä»–æ¥äº†ã€‚','è¿™å›ºç„¶é‡è¦ï¼Œä½†è¿˜æœ‰å…¶ä»–å› ç´ ã€‚','ä»–å›ºç„¶ï¼ŒæˆåŠŸäº†ã€‚','å›ºç„¶ï¼šä»–å¾ˆèªæ˜Žã€‚'],'correct'=>'è¿™å›ºç„¶é‡è¦ï¼Œä½†è¿˜æœ‰å…¶ä»–å› ç´ ã€‚','explanation'=>'å›ºç„¶ follows the subject and precedes the predicate. It must be followed by a concessive second clause.'],
        ]);
        $prev = $m->id;

        // â”€â”€ HSK 7 â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
        $m = Module::create(['level_id'=>$lvl['HSK 7']->id,'title'=>'Academic Writing & è¢«åŠ¨å¥ (BÃ¨idÃ²ng jÃ¹)','description'=>'Master academic passive constructions, abstract nouns, and research-level discourse.','prerequisite_module_id'=>$prev,'order_index'=>1]);
        Material::create(['module_id'=>$m->id,'type'=>'vocab','content_data'=>['words'=>[['word'=>'è¢« (BÃ¨i)','phonetic'=>'BÃ¨i','translation'=>'Oleh / Kalimat pasif','example'=>'è¿™æœ¬ä¹¦è¢«å¾ˆå¤šäººè¯»è¿‡ã€‚'],['word'=>'æŽ¢è®¨ (TÃ ntÇŽo)','phonetic'=>'TÃ ntÇŽo','translation'=>'Mengeksplorasi / Mendiskusikan','example'=>'æœ¬æ–‡æŽ¢è®¨äº†è¿™ä¸ªé—®é¢˜çš„æ ¹æœ¬åŽŸå› ã€‚'],['word'=>'é˜è¿° (ChÇŽnshÃ¹)','phonetic'=>'ChÇŽnshÃ¹','translation'=>'Menjelaskan / Menguraikan','example'=>'ä½œè€…é˜è¿°äº†è‡ªå·±çš„è§‚ç‚¹ã€‚'],['word'=>'è¡¨æ˜Ž (BiÇŽomÃ­ng)','phonetic'=>'BiÇŽomÃ­ng','translation'=>'Menunjukkan / Mengindikasikan','example'=>'æ•°æ®è¡¨æ˜Žï¼Œè¯¥æ–¹æ³•æ›´æœ‰æ•ˆã€‚'],['word'=>'ç»¼ä¸Šæ‰€è¿°','phonetic'=>'ZÅng shÃ ng suÇ’ shÃ¹','translation'=>'Berdasarkan uraian di atas (kesimpulan)','example'=>'ç»¼ä¸Šæ‰€è¿°ï¼Œæˆ‘ä»¬å¾—å‡ºä»¥ä¸‹ç»“è®ºã€‚']]]]);
        Material::create(['module_id'=>$m->id,'type'=>'grammar','content_data'=>['title'=>'è¢« (BÃ¨i) â€” Mandarin Passive Voice','explanation'=>'è¢« marks passive constructions in Mandarin. Unlike English passive, è¢« sentences often imply an undesirable or significant outcome.','structure'=>'Subject + è¢« + Agent + Verb + Complement','rules'=>[['rule'=>'Basic è¢« passive','example'=>'èŠ±ç“¶è¢«æ‰“ç ´äº†ã€‚','translation'=>'Vas bunga itu (telah) dipecahkan.'],['rule'=>'With agent','example'=>'è¿™æœ¬ä¹¦è¢«è€å¸ˆæŽ¨èäº†ã€‚','translation'=>'Buku ini direkomendasikan oleh guru.'],['rule'=>'Academic passive','example'=>'è¿™ä¸€çŽ°è±¡è¢«å¹¿æ³›ç ”ç©¶ã€‚','translation'=>'Fenomena ini telah diteliti secara luas.']],'notes'=>'In academic Chinese, è¢« is used formally (without negative connotation). In everyday speech, è¢« often implies something bad happened to the subject.']]);
        Material::create(['module_id'=>$m->id,'type'=>'pronounce','content_data'=>['phrases'=>[['text'=>'ç»¼ä¸Šæ‰€è¿°ï¼Œæœ¬ç ”ç©¶å¾—å‡ºä»¥ä¸‹ç»“è®ºã€‚','phonetic'=>'ZÅng shÃ ng suÇ’ shÃ¹, bÄ›n yÃ¡njiÅ« dÃ© chÅ« yÇxiÃ  jiÃ©lÃ¹n.','translation'=>'Berdasarkan uraian di atas, penelitian ini menghasilkan kesimpulan berikut.','tips'=>'Standard academic conclusion opener. Memorize as a set phrase for thesis writing.'],['text'=>'æ•°æ®è¡¨æ˜Žè¿™ç§æ–¹æ³•æ›´ä¸ºæœ‰æ•ˆã€‚','phonetic'=>'ShÃ¹jÃ¹ biÇŽomÃ­ng zhÃ¨ zhÇ’ng fÄngfÇŽ gÃ¨ng wÃ©i yÇ’uxiÃ o.','translation'=>'Data menunjukkan metode ini lebih efektif.','tips'=>'è¡¨æ˜Ž + clause = "indicates that..." â€” core academic reporting verb.']]]]); 
        $q = Quiz::create(['module_id'=>$m->id,'passing_score'=>80,'title'=>'HSK 7 Quiz â€” Academic Passive & Research Language']);
        $this->addQ($q->id,[
            ['q'=>'Which sentence uses è¢« correctly?','type'=>'multiple_choice','options'=>['æˆ‘è¢«åŽ»äº†åŒ—äº¬ã€‚','è¿™ä¸ªé—®é¢˜è¢«ä¸“å®¶ä»¬æ·±å…¥ç ”ç©¶äº†ã€‚','ä»–è¢«å¾ˆèªæ˜Žã€‚','è¢«æˆ‘å–œæ¬¢è¿™æœ¬ä¹¦ã€‚'],'correct'=>'è¿™ä¸ªé—®é¢˜è¢«ä¸“å®¶ä»¬æ·±å…¥ç ”ç©¶äº†ã€‚','explanation'=>'è¢« passive: Subject(è¿™ä¸ªé—®é¢˜) + è¢« + Agent(ä¸“å®¶ä»¬) + Verb+complement(æ·±å…¥ç ”ç©¶äº†). Correct structure.'],
            ['q'=>'What is "ç»¼ä¸Šæ‰€è¿°" used for?','type'=>'multiple_choice','options'=>['Introducing a new topic','Concluding a discussion based on prior points','Asking a rhetorical question','Refuting an argument'],'correct'=>'Concluding a discussion based on prior points','explanation'=>'ç»¼ä¸Šæ‰€è¿° = "In summary of the above" â€” standard Chinese academic conclusion phrase.'],
            ['q'=>'Fill in: "æ•°æ®___ï¼Œè¯¥æ–¹æ¡ˆå¯è¡Œã€‚"','type'=>'fill_blank','options'=>null,'correct'=>'è¡¨æ˜Ž','explanation'=>'è¡¨æ˜Ž (biÇŽomÃ­ng) = to indicate/show. æ•°æ®è¡¨æ˜Ž = "Data indicates" â€” standard academic reporting verb.'],
            ['q'=>'What is the everyday connotation of è¢« in colloquial speech?','type'=>'multiple_choice','options'=>['Neutral â€” no special connotation','Often implies something undesirable happened to the subject','Indicates a voluntary action','Always formal and positive'],'correct'=>'Often implies something undesirable happened to the subject','explanation'=>'In colloquial Mandarin, è¢« often implies misfortune: è¢«éª— = got cheated, è¢«æ‰¹è¯„ = got criticized.'],
        ]);
        $prev = $m->id;

        // â”€â”€ HSK 8 â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
        $m = Module::create(['level_id'=>$lvl['HSK 8']->id,'title'=>'Debate, Rhetoric & ä¸Žå…¶...ä¸å¦‚','description'=>'Master debate language, rhetorical devices, and technical/professional written Chinese.','prerequisite_module_id'=>$prev,'order_index'=>1]);
        Material::create(['module_id'=>$m->id,'type'=>'vocab','content_data'=>['words'=>[['word'=>'è¯šç„¶ (ChÃ©ngrÃ¡n)','phonetic'=>'ChÃ©ngrÃ¡n','translation'=>'Memang benar / Tentu saja (formal)','example'=>'è¯šç„¶ï¼Œè¿™ä¸€è§‚ç‚¹æœ‰å…¶åˆç†ä¹‹å¤„ã€‚'],['word'=>'ä¸Žå…¶...ä¸å¦‚','phonetic'=>'YÇ”qÃ­...bÃ¹rÃº','translation'=>'Daripada...lebih baik','example'=>'ä¸Žå…¶æŠ±æ€¨ï¼Œä¸å¦‚é‡‡å–è¡ŒåŠ¨ã€‚'],['word'=>'å›ºæ­¥è‡ªå°','phonetic'=>'GÃ¹ bÃ¹ zÃ¬ fÄ“ng','translation'=>'Berpuas diri / Tidak mau berkembang (æˆè¯­)','example'=>'ä¼ä¸šä¸èƒ½å›ºæ­¥è‡ªå°ï¼Œè¦å‹‡äºŽåˆ›æ–°ã€‚'],['word'=>'æ¯‹åº¸ç½®ç–‘','phonetic'=>'WÃº yÅng zhÃ¬ yÃ­','translation'=>'Tidak perlu diragukan lagi','example'=>'ä»–çš„èƒ½åŠ›æ¯‹åº¸ç½®ç–‘ã€‚'],['word'=>'å¾ªåºæ¸è¿›','phonetic'=>'XÃºn xÃ¹ jiÃ n jÃ¬n','translation'=>'Bertahap dan sistematis','example'=>'å­¦ä¹ è¯­è¨€éœ€è¦å¾ªåºæ¸è¿›ã€‚']]]]);
        Material::create(['module_id'=>$m->id,'type'=>'grammar','content_data'=>['title'=>'ä¸Žå…¶...ä¸å¦‚ & Rhetorical Debate Structures','explanation'=>'ä¸Žå…¶...ä¸å¦‚ makes a preference argument. Debate Chinese also uses åé—®å¥ (rhetorical questions).','structure'=>'ä¸Žå…¶ + [less preferred], ä¸å¦‚ + [preferred]','rules'=>[['rule'=>'Preference structure','example'=>'ä¸Žå…¶åœ¨å®¶å‘æ„ï¼Œä¸å¦‚å‡ºåŽ»æƒ³æƒ³åŠžæ³•ã€‚','translation'=>'Daripada khawatir di rumah, lebih baik keluar dan cari solusi.'],['rule'=>'Rhetorical question (åé—®å¥)','example'=>'éš¾é“æˆ‘ä»¬å°±è¿™æ ·æ”¾å¼ƒå—ï¼Ÿ','translation'=>'Masa kita menyerah begitu saja? (= We must not give up!)'],['rule'=>'Formal debate concession','example'=>'è¯šç„¶ï¼ŒæŠ€æœ¯æœ‰å…¶å±€é™ï¼Œä½†åˆ›æ–°æ‰æ˜¯å…³é”®ã€‚','translation'=>'Memang benar teknologi punya batasan, tapi inovasilah yang menjadi kunci.']],'notes'=>'åé—®å¥ (rhetorical questions) are powerful in debate â€” they imply their own answer. "éš¾é“...å—ï¼Ÿ" = "Surely not...?"']]);
        Material::create(['module_id'=>$m->id,'type'=>'pronounce','content_data'=>['phrases'=>[['text'=>'ä¸Žå…¶ç­‰å¾…æœºä¼šï¼Œä¸å¦‚ä¸»åŠ¨åˆ›é€ æœºä¼šã€‚','phonetic'=>'YÇ”qÃ­ dÄ›ngdÃ i jÄ«huÃ¬, bÃ¹rÃº zhÇ”dÃ²ng chuÃ ngzÃ o jÄ«huÃ¬.','translation'=>'Daripada menunggu kesempatan, lebih baik aktif menciptakannya.','tips'=>'Stress ä¸Žå…¶ and ä¸å¦‚ equally for emphasis.'],['text'=>'éš¾é“æˆ‘ä»¬å°±åè§†ä¸ç®¡å—ï¼Ÿ','phonetic'=>'NÃ¡ndÃ o wÇ’men jiÃ¹ zuÃ²shÃ¬ bÃ¹guÇŽn ma?','translation'=>'Masa kita hanya diam saja tanpa berbuat apa-apa?','tips'=>'éš¾é“...å— = rhetorical question implying "of course not!" â€” rising intonation at å—.']]]]); 
        $q = Quiz::create(['module_id'=>$m->id,'passing_score'=>80,'title'=>'HSK 8 Quiz â€” Debate & Rhetoric']);
        $this->addQ($q->id,[
            ['q'=>'"ä¸Žå…¶...ä¸å¦‚" is used to express:','type'=>'multiple_choice','options'=>['A concession then rebuttal','A preference for one option over another','An emphasis on the unexpected','A sequence of events'],'correct'=>'A preference for one option over another','explanation'=>'ä¸Žå…¶ = "rather than"; ä¸å¦‚ = "it is better to". Together: "Rather than X, better to Y."'],
            ['q'=>'The æˆè¯­ "å›ºæ­¥è‡ªå°" describes someone who:','type'=>'multiple_choice','options'=>['Works hard and persists','Refuses to progress or innovate, stuck in old ways','Adapts quickly to change','Solves problems step by step'],'correct'=>'Refuses to progress or innovate, stuck in old ways','explanation'=>'å›ºæ­¥è‡ªå° literally = "guarding one\'s own steps and sealing oneself". Means being complacent and resistant to change.'],
            ['q'=>'Fill in: "___ï¼Œè¿™ä¸€è§‚ç‚¹æœ‰ä¸€å®šé“ç†ï¼Œä½†å¹¶ä¸å…¨é¢ã€‚"','type'=>'fill_blank','options'=>null,'correct'=>'è¯šç„¶','explanation'=>'è¯šç„¶ = "admittedly / it is true that" â€” used in formal debate to concede a point before a rebuttal.'],
            ['q'=>'What is a åé—®å¥?','type'=>'multiple_choice','options'=>['A literal question requiring an answer','A rhetorical question that implies its own answer','A tag question','A yes/no question with å—'],'correct'=>'A rhetorical question that implies its own answer','explanation'=>'åé—®å¥ = rhetorical question. Example: éš¾é“ä½ ä¸çŸ¥é“å—ï¼Ÿ= implying "You must know!"'],
        ]);
        $prev = $m->id;

        // â”€â”€ HSK 9 â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
        $m = Module::create(['level_id'=>$lvl['HSK 9']->id,'title'=>'Classical Chinese & æˆè¯­ Mastery','description'=>'Achieve native-like fluency: classical Chinese allusions, advanced chengyu, literary devices, and cultural nuance.','prerequisite_module_id'=>$prev,'order_index'=>1]);
        Material::create(['module_id'=>$m->id,'type'=>'vocab','content_data'=>['words'=>[['word'=>'ç‰©æžå¿…å','phonetic'=>'WÃ¹ jÃ­ bÃ¬ fÇŽn','translation'=>'Sesuatu yang mencapai puncak pasti berbalik (Taoisme)','example'=>'ç‰©æžå¿…åï¼Œè¿‡åº¦çš„åŽ‹åŠ›ç»ˆç©¶ä¼šå½±å“æ•ˆçŽ‡ã€‚'],['word'=>'éŸ¬å…‰å…»æ™¦','phonetic'=>'TÄo guÄng yÇŽng huÃ¬','translation'=>'Menyembunyikan kemampuan dan bersabar (strategi)','example'=>'ä»–é€‰æ‹©éŸ¬å…‰å…»æ™¦ï¼Œç­‰å¾…æœ€ä½³æ—¶æœºã€‚'],['word'=>'æ¬²é€Ÿåˆ™ä¸è¾¾','phonetic'=>'YÃ¹ sÃ¹ zÃ© bÃ¹ dÃ¡','translation'=>'Tergesa-gesa tidak sampai tujuan (Konfusius)','example'=>'å­¦è¯­è¨€æ¬²é€Ÿåˆ™ä¸è¾¾ï¼Œè¦æŒä¹‹ä»¥æ’ã€‚'],['word'=>'é‰´å¾€çŸ¥æ¥','phonetic'=>'JiÃ n wÇŽng zhÄ« lÃ¡i','translation'=>'Dengan bercermin pada masa lalu, kita dapat mengetahui masa depan','example'=>'åŽ†å²å‘Šè¯‰æˆ‘ä»¬ï¼Œé‰´å¾€çŸ¥æ¥ï¼Œæ–¹èƒ½é¿å…é‡è¹ˆè¦†è¾™ã€‚'],['word'=>'æ–‡ä»¥è½½é“','phonetic'=>'WÃ©n yÇ zÃ i dÃ o','translation'=>'Tulisan sebagai wahana menyampaikan kebenaran (klasik)','example'=>'ä¸­å›½å¤ä»£æ–‡äººä¿¡å¥‰æ–‡ä»¥è½½é“çš„å†™ä½œè§‚å¿µã€‚']]]]);
        Material::create(['module_id'=>$m->id,'type'=>'grammar','content_data'=>['title'=>'Classical Chinese Patterns & Literary Devices','explanation'=>'HSK 9 includes classical (æ–‡è¨€æ–‡) allusions, parallelism (å¯¹ä»—), and philosophical æˆè¯­ derived from classical texts.','structure'=>'Classical allusion in modern syntax | å¯¹ä»—: parallel structure A1+B1 / A2+B2','rules'=>[['rule'=>'Philosophical æˆè¯­','example'=>'ç‰©æžå¿…åï¼Œæˆ‘ä»¬ä¸èƒ½ä¸€å‘³è¿½æ±‚å¢žé•¿ã€‚','translation'=>'Extremes always reverse â€” we cannot blindly pursue growth.'],['rule'=>'Classical parallelism (å¯¹ä»—)','example'=>'å…ˆå¤©ä¸‹ä¹‹å¿§è€Œå¿§ï¼ŒåŽå¤©ä¸‹ä¹‹ä¹è€Œä¹ã€‚','translation'=>'Worry before the world worries; enjoy after the world enjoys. (Fan Zhongyan, 1046 CE)'],['rule'=>'Confucian proverb','example'=>'å­æ›°ï¼š"æ¬²é€Ÿåˆ™ä¸è¾¾ï¼Œè§å°åˆ©åˆ™å¤§äº‹ä¸æˆã€‚"','translation'=>'Confucius said: "Haste makes waste; seeing only small gains, great things cannot be accomplished."']],'notes'=>'HSK 9 mastery requires knowledge of classical source texts: è®ºè¯­ (Analects), é“å¾·ç» (Tao Te Ching), å­™å­å…µæ³• (Art of War), å²è®° (Records of the Grand Historian).']]);
        Material::create(['module_id'=>$m->id,'type'=>'pronounce','content_data'=>['phrases'=>[['text'=>'ç‰©æžå¿…åï¼Œå‡¡äº‹è¿‡çŠ¹ä¸åŠã€‚','phonetic'=>'WÃ¹ jÃ­ bÃ¬ fÇŽn, fÃ¡nshÃ¬ guÃ² yÃ³u bÃ¹ jÃ­.','translation'=>'Hal yang berlebihan pasti berbalik; terlalu berlebih sama buruknya dengan kurang.','tips'=>'Two classical æˆè¯­ in one sentence â€” speak slowly with equal emphasis on each character.'],['text'=>'æ¬²é€Ÿåˆ™ä¸è¾¾ï¼Œå­¦ä¹ è¯­è¨€éœ€è¦å¾ªåºæ¸è¿›ã€‚','phonetic'=>'YÃ¹ sÃ¹ zÃ© bÃ¹ dÃ¡, xuÃ©xÃ­ yÇ”yÃ¡n xÅ«yÃ o xÃºn xÃ¹ jiÃ n jÃ¬n.','translation'=>'Haste makes waste â€” belajar bahasa harus dilakukan secara bertahap dan sistematis.','tips'=>'Classical proverb + modern application. Contrast between classical and modern style is intentional at HSK 9.']]]]); 
        $q = Quiz::create(['module_id'=>$m->id,'passing_score'=>80,'title'=>'HSK 9 Quiz â€” Classical Chinese & æˆè¯­ Mastery']);
        $this->addQ($q->id,[
            ['q'=>'The æˆè¯­ "ç‰©æžå¿…å" comes from Taoist philosophy. What principle does it describe?','type'=>'multiple_choice','options'=>['Continuous linear progress','Cyclical reversal â€” extremes always turn into their opposite','The importance of patience over haste','The value of hiding one\'s talents'],'correct'=>'Cyclical reversal â€” extremes always turn into their opposite','explanation'=>'ç‰©æžå¿…å is rooted in Taoist (é“å®¶) philosophy â€” extreme conditions naturally reverse. ç‰©=things, æž=extreme, å¿…=certainly, å=reverse.'],
            ['q'=>'"éŸ¬å…‰å…»æ™¦" in modern usage refers to:','type'=>'multiple_choice','options'=>['Being lazy and unambitious','Strategically lying low while building strength for the right moment','Openly displaying one\'s weakness','A military retreat tactic'],'correct'=>'Strategically lying low while building strength for the right moment','explanation'=>'éŸ¬å…‰å…»æ™¦ = to conceal capabilities and bide one\'s time. Became internationally known as part of Chinese foreign policy discourse in the 1990s.'],
            ['q'=>'Fill in Confucius\'s saying: "æ¬²é€Ÿ___ï¼Œè§å°åˆ©åˆ™å¤§äº‹ä¸æˆã€‚"','type'=>'fill_blank','options'=>null,'correct'=>'åˆ™ä¸è¾¾','explanation'=>'Full proverb: æ¬²é€Ÿåˆ™ä¸è¾¾ = "If you want speed, you won\'t arrive." (Haste makes waste.) From è®ºè¯­Â·å­è·¯.'],
            ['q'=>'"å…ˆå¤©ä¸‹ä¹‹å¿§è€Œå¿§ï¼ŒåŽå¤©ä¸‹ä¹‹ä¹è€Œä¹" is an example of which literary device?','type'=>'multiple_choice','options'=>['éšå–» (Metaphor)','å¯¹ä»— (Antithetical parallelism)','å¤¸å¼  (Hyperbole)','åé—® (Rhetorical question)'],'correct'=>'å¯¹ä»— (Antithetical parallelism)','explanation'=>'å¯¹ä»— = antithetical parallelism â€” two clauses with mirrored grammatical structure and contrasting meaning. "å…ˆ...å¿§ / åŽ...ä¹" are perfectly parallel. From Fan Zhongyan\'s å²³é˜³æ¥¼è®° (1046 CE).'],
        ]);
    }

    // =========================================================================
    //  Helper: Add Questions to a Quiz
    // =========================================================================
    private function addQ(int $quizId, array $questions): void
    {
        foreach ($questions as $idx => $q) {
            Question::create([
                'quiz_id'        => $quizId,
                'question_text'  => $q['q'],
                'type'           => $q['type'],
                'options'        => $q['options'],
                'correct_answer' => $q['correct'],
                'explanation'    => $q['explanation'],
                'points'         => 25,
                'order_index'    => $idx + 1,
            ]);
        }
    }
}

