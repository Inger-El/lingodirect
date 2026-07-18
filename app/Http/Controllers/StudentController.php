<?php

namespace App\Http\Controllers;

use App\Models\Language;
use App\Models\Module;
use App\Models\Quiz;
use App\Models\UserProgress;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // ─── DASHBOARD ────────────────────────────────────────────────────────────
    public function dashboard()
    {
        $languages = Language::withCount('levels')->get();
        $user      = auth()->user();

        // Get all PASSED module IDs for this user
        $passedModuleIds = UserProgress::where('user_id', $user->id)
                                       ->where('status', 'passed')
                                       ->pluck('module_id')
                                       ->toArray();

        // Progress per language
        $languageProgress = [];
        foreach ($languages as $lang) {
            $totalModules = Module::whereHas('level', fn($q) => $q->where('language_id', $lang->id))->count();
            $passed       = Module::whereIn('id', $passedModuleIds)
                                  ->whereHas('level', fn($q) => $q->where('language_id', $lang->id))
                                  ->count();

            $languageProgress[$lang->id] = [
                'total'   => $totalModules,
                'passed'  => $passed,
                'percent' => $totalModules > 0 ? round(($passed / $totalModules) * 100) : 0,
            ];
        }

        return view('student.dashboard', compact('languages', 'languageProgress'));
    }

    // ─── CURRICULUM (Level Map) ───────────────────────────────────────────────
    public function curriculum(Language $language)
    {
        $user   = auth()->user();
        $levels = $language->levels()->with(['modules' => function ($q) {
            $q->orderBy('order_index');
        }])->get();

        // Get all progress records for this user
        $progressRecords = UserProgress::where('user_id', $user->id)
                                       ->get()
                                       ->keyBy('module_id');

        $modulesStatus = [];
        foreach ($levels as $level) {
            foreach ($level->modules as $module) {
                $prog         = $progressRecords->get($module->id);
                $isAccessible = $module->isAccessibleByUser($user);
                $modulesStatus[$module->id] = [
                    'accessible' => $isAccessible,
                    'status'     => $prog ? $prog->status : 'not_started',
                    'quiz_score' => $prog ? $prog->quiz_score : null,
                    'attempts'   => $prog ? $prog->attempts : 0,
                ];
            }
        }

        return view('student.curriculum', compact('language', 'levels', 'modulesStatus'));
    }

    // ─── MODULE LEARNING PAGE ─────────────────────────────────────────────────
    public function showModule(Module $module)
    {
        $user = auth()->user();

        // 🔒 GATEWAY CHECK
        if (!$module->isAccessibleByUser($user)) {
            return redirect()->route('student.curriculum', $module->level->language_id)
                             ->with('error', '🔒 Modul Terkunci! Selesaikan kuis modul sebelumnya dengan skor ≥ 80 terlebih dahulu.');
        }

        // Load materials
        $vocabMaterial    = $module->materialByType('vocab');
        $grammarMaterial  = $module->materialByType('grammar');
        $pronounceMaterial = $module->materialByType('pronounce');

        // Progress record
        $progress = UserProgress::firstOrCreate(
            ['user_id' => $user->id, 'module_id' => $module->id],
            ['status' => 'studying', 'attempts' => 0]
        );

        // Quiz for this module
        $quiz = $module->quiz()->with('questions')->first();

        // Language code for TTS
        $langCode = $module->level->language->code ?? 'en-US';

        // Next module navigation (only if passed)
        $nextModule = null;
        if ($progress->isPassed()) {
            $nextModule = Module::where('level_id', $module->level_id)
                                ->where('order_index', '>', $module->order_index)
                                ->orderBy('order_index')
                                ->first();
            if (!$nextModule) {
                $nextLevel = $module->level->language->levels()
                                    ->where('order_index', '>', $module->level->order_index)
                                    ->orderBy('order_index')
                                    ->first();
                if ($nextLevel) {
                    $nextModule = $nextLevel->modules()->orderBy('order_index')->first();
                }
            }
        }

        return view('student.module', compact(
            'module', 'vocabMaterial', 'grammarMaterial', 'pronounceMaterial',
            'progress', 'langCode', 'nextModule', 'quiz'
        ));
    }

    // ─── SHOW QUIZ PAGE ───────────────────────────────────────────────────────
    public function showQuiz(Module $module)
    {
        $user = auth()->user();

        // Gateway check
        if (!$module->isAccessibleByUser($user)) {
            return redirect()->route('student.curriculum', $module->level->language_id)
                             ->with('error', '🔒 Anda belum bisa mengakses kuis ini. Selesaikan prasyarat terlebih dahulu.');
        }

        $quiz = $module->quiz()->with('questions')->first();
        if (!$quiz) {
            return redirect()->route('student.module.show', $module)
                             ->with('error', 'Kuis untuk modul ini belum tersedia.');
        }

        $progress = UserProgress::firstOrCreate(
            ['user_id' => $user->id, 'module_id' => $module->id],
            ['status' => 'studying', 'attempts' => 0]
        );

        return view('student.quiz', compact('module', 'quiz', 'progress'));
    }

    // ─── SUBMIT QUIZ (ASSESSMENT ENGINE) ─────────────────────────────────────
    public function submitQuiz(Request $request, Module $module)
    {
        $user = auth()->user();

        // Gateway check
        if (!$module->isAccessibleByUser($user)) {
            return redirect()->route('student.curriculum', $module->level->language_id)
                             ->with('error', '🔒 Akses tidak diizinkan.');
        }

        $quiz = $module->quiz()->with('questions')->first();
        if (!$quiz) {
            return redirect()->route('student.module.show', $module)
                             ->with('error', 'Kuis tidak ditemukan.');
        }

        // ── ASSESSMENT ENGINE ─────────────────────────────────────────────
        $answers     = $request->input('answers', []);  // [question_id => user_answer]
        $totalPoints = 0;
        $earnedPoints = 0;
        $results     = [];

        foreach ($quiz->questions as $question) {
            $userAnswer = $answers[$question->id] ?? '';
            $isCorrect  = $question->isCorrect($userAnswer);
            $totalPoints += $question->points;
            if ($isCorrect) {
                $earnedPoints += $question->points;
            }
            $results[] = [
                'question'    => $question->question_text,
                'type'        => $question->type,
                'user_answer' => $userAnswer,
                'correct'     => $question->correct_answer,
                'explanation' => $question->explanation,
                'is_correct'  => $isCorrect,
                'points'      => $question->points,
            ];
        }

        // Calculate score (0-100)
        $score  = $totalPoints > 0 ? (int) round(($earnedPoints / $totalPoints) * 100) : 0;
        $passed = $quiz->isPassed($score);

        // ── UPDATE PROGRESS ───────────────────────────────────────────────
        $progress = UserProgress::firstOrCreate(
            ['user_id' => $user->id, 'module_id' => $module->id],
            ['status' => 'studying', 'attempts' => 0]
        );

        $progress->update([
            'status'       => $passed ? 'passed' : 'failed',
            'quiz_score'   => $score,
            'attempts'     => $progress->attempts + 1,
            'completed_at' => $passed ? now() : $progress->completed_at,
        ]);

        // Pass results to result view
        return view('student.quiz_result', compact(
            'module', 'quiz', 'score', 'passed', 'results', 'progress'
        ));
    }

    // ─── AI CONVERSATION ROOM ─────────────────────────────────────────────────
    public function conversationRoom(Request $request)
    {
        $user         = auth()->user();
        $languages    = Language::all();
        $selectedLang = $request->get('lang', 'en-US');

        // Get user's highest passed module level for context-aware AI prompting
        $passedModuleIds = UserProgress::where('user_id', $user->id)
                                       ->where('status', 'passed')
                                       ->pluck('module_id')
                                       ->toArray();

        $highestPassedModule = Module::whereIn('id', $passedModuleIds)
                                     ->with('level.language')
                                     ->orderBy('order_index', 'desc')
                                     ->first();

        $userLevel = $highestPassedModule
                     ? $highestPassedModule->level->name
                     : 'Beginner (A1)';

        return view('student.conversation', compact('languages', 'selectedLang', 'userLevel'));
    }
}
