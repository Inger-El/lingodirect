<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

// ─── ROOT REDIRECT ────────────────────────────────────────────────────────────
Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('student.dashboard');
    }
    return redirect()->route('login');
});

// ─── AUTHENTICATION ────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',    [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login',   [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

Route::post('/logout', [LoginController::class, 'logout'])
     ->middleware('auth')
     ->name('logout');

// ─── ADMIN ROUTES ─────────────────────────────────────────────────────────────
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Languages CRUD
    Route::get('/languages',             [AdminController::class, 'languagesIndex'])->name('languages.index');
    Route::get('/languages/create',      [AdminController::class, 'languagesCreate'])->name('languages.create');
    Route::post('/languages',            [AdminController::class, 'languagesStore'])->name('languages.store');
    Route::get('/languages/{language}/edit',   [AdminController::class, 'languagesEdit'])->name('languages.edit');
    Route::put('/languages/{language}',  [AdminController::class, 'languagesUpdate'])->name('languages.update');
    Route::delete('/languages/{language}', [AdminController::class, 'languagesDestroy'])->name('languages.destroy');

    // Levels CRUD
    Route::get('/levels',              [AdminController::class, 'levelsIndex'])->name('levels.index');
    Route::get('/levels/create',       [AdminController::class, 'levelsCreate'])->name('levels.create');
    Route::post('/levels',             [AdminController::class, 'levelsStore'])->name('levels.store');
    Route::get('/levels/{level}/edit', [AdminController::class, 'levelsEdit'])->name('levels.edit');
    Route::put('/levels/{level}',      [AdminController::class, 'levelsUpdate'])->name('levels.update');
    Route::delete('/levels/{level}',   [AdminController::class, 'levelsDestroy'])->name('levels.destroy');

    // Modules CRUD
    Route::get('/modules',               [AdminController::class, 'modulesIndex'])->name('modules.index');
    Route::get('/modules/create',        [AdminController::class, 'modulesCreate'])->name('modules.create');
    Route::post('/modules',              [AdminController::class, 'modulesStore'])->name('modules.store');
    Route::get('/modules/{module}/edit', [AdminController::class, 'modulesEdit'])->name('modules.edit');
    Route::put('/modules/{module}',      [AdminController::class, 'modulesUpdate'])->name('modules.update');
    Route::delete('/modules/{module}',   [AdminController::class, 'modulesDestroy'])->name('modules.destroy');

    // Materials CRUD
    Route::get('/materials',                 [AdminController::class, 'materialsIndex'])->name('materials.index');
    Route::get('/materials/create',          [AdminController::class, 'materialsCreate'])->name('materials.create');
    Route::post('/materials',                [AdminController::class, 'materialsStore'])->name('materials.store');
    Route::get('/materials/{material}/edit', [AdminController::class, 'materialsEdit'])->name('materials.edit');
    Route::put('/materials/{material}',      [AdminController::class, 'materialsUpdate'])->name('materials.update');
    Route::delete('/materials/{material}',   [AdminController::class, 'materialsDestroy'])->name('materials.destroy');

    // Users Management
    Route::get('/users',             [AdminController::class, 'usersIndex'])->name('users.index');
    Route::get('/users/create',      [AdminController::class, 'usersCreate'])->name('users.create');
    Route::post('/users',            [AdminController::class, 'usersStore'])->name('users.store');
    Route::delete('/users/{user}',   [AdminController::class, 'usersDestroy'])->name('users.destroy');
});

// ─── STUDENT ROUTES ────────────────────────────────────────────────────────────
Route::middleware(['auth', 'student'])->name('student.')->group(function () {
    Route::get('/dashboard',                       [StudentController::class, 'dashboard'])->name('dashboard');
    Route::get('/curriculum/{language}',           [StudentController::class, 'curriculum'])->name('curriculum');
    Route::get('/module/{module}',                 [StudentController::class, 'showModule'])->name('module.show');
    Route::get('/module/{module}/quiz',            [StudentController::class, 'showQuiz'])->name('module.quiz');
    Route::post('/module/{module}/quiz',           [StudentController::class, 'submitQuiz'])->name('module.quiz.submit');
    Route::get('/conversation',                    [StudentController::class, 'conversationRoom'])->name('conversation');
});
