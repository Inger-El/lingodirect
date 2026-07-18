<?php

namespace App\Http\Controllers;

use App\Models\Language;
use App\Models\Level;
use App\Models\Material;
use App\Models\Module;
use App\Models\User;
use App\Models\UserProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AdminController extends Controller
{
    // ─── DASHBOARD ────────────────────────────────────────────────────────────
    public function dashboard()
    {
        $stats = [
            'totalStudents'  => User::where('role', 'student')->count(),
            'totalLanguages' => Language::count(),
            'totalLevels'    => Level::count(),
            'totalModules'   => Module::count(),
            'totalMaterials' => Material::count(),
            'completions'    => UserProgress::where('is_completed', true)->count(),
        ];
        $recentUsers = User::where('role', 'student')->latest()->take(5)->get();
        return view('admin.dashboard', compact('stats', 'recentUsers'));
    }

    // ─── LANGUAGES ────────────────────────────────────────────────────────────
    public function languagesIndex()
    {
        $languages = Language::withCount('levels')->get();
        return view('admin.languages.index', compact('languages'));
    }

    public function languagesCreate()
    {
        return view('admin.languages.create');
    }

    public function languagesStore(Request $request)
    {
        $data = $request->validate([
            'name'       => 'required|string|max:100|unique:languages',
            'code'       => 'nullable|string|max:10',
            'flag_emoji' => 'nullable|string|max:10',
        ]);
        Language::create($data);
        return redirect()->route('admin.languages.index')
                         ->with('success', 'Bahasa berhasil ditambahkan!');
    }

    public function languagesEdit(Language $language)
    {
        return view('admin.languages.edit', compact('language'));
    }

    public function languagesUpdate(Request $request, Language $language)
    {
        $data = $request->validate([
            'name'       => 'required|string|max:100|unique:languages,name,' . $language->id,
            'code'       => 'nullable|string|max:10',
            'flag_emoji' => 'nullable|string|max:10',
        ]);
        $language->update($data);
        return redirect()->route('admin.languages.index')
                         ->with('success', 'Bahasa berhasil diperbarui!');
    }

    public function languagesDestroy(Language $language)
    {
        $language->delete();
        return redirect()->route('admin.languages.index')
                         ->with('success', 'Bahasa berhasil dihapus!');
    }

    // ─── LEVELS ───────────────────────────────────────────────────────────────
    public function levelsIndex()
    {
        $levels = Level::with('language')->orderBy('language_id')->orderBy('order_index')->get();
        return view('admin.levels.index', compact('levels'));
    }

    public function levelsCreate()
    {
        $languages = Language::all();
        return view('admin.levels.create', compact('languages'));
    }

    public function levelsStore(Request $request)
    {
        $data = $request->validate([
            'language_id' => 'required|exists:languages,id',
            'name'        => 'required|string|max:100',
            'order_index' => 'required|integer|min:0',
            'description' => 'nullable|string|max:255',
        ]);
        Level::create($data);
        return redirect()->route('admin.levels.index')
                         ->with('success', 'Level berhasil ditambahkan!');
    }

    public function levelsEdit(Level $level)
    {
        $languages = Language::all();
        return view('admin.levels.edit', compact('level', 'languages'));
    }

    public function levelsUpdate(Request $request, Level $level)
    {
        $data = $request->validate([
            'language_id' => 'required|exists:languages,id',
            'name'        => 'required|string|max:100',
            'order_index' => 'required|integer|min:0',
            'description' => 'nullable|string|max:255',
        ]);
        $level->update($data);
        return redirect()->route('admin.levels.index')
                         ->with('success', 'Level berhasil diperbarui!');
    }

    public function levelsDestroy(Level $level)
    {
        $level->delete();
        return redirect()->route('admin.levels.index')
                         ->with('success', 'Level berhasil dihapus!');
    }

    // ─── MODULES ──────────────────────────────────────────────────────────────
    public function modulesIndex()
    {
        $modules = Module::with(['level.language', 'prerequisite'])->orderBy('level_id')->orderBy('order_index')->get();
        return view('admin.modules.index', compact('modules'));
    }

    public function modulesCreate()
    {
        $levels   = Level::with('language')->get();
        $modules  = Module::with('level')->get(); // for prerequisite selector
        return view('admin.modules.create', compact('levels', 'modules'));
    }

    public function modulesStore(Request $request)
    {
        $data = $request->validate([
            'level_id'               => 'required|exists:levels,id',
            'title'                  => 'required|string|max:200',
            'description'            => 'nullable|string',
            'prerequisite_module_id' => 'nullable|exists:modules,id',
            'order_index'            => 'required|integer|min:0',
        ]);
        Module::create($data);
        return redirect()->route('admin.modules.index')
                         ->with('success', 'Modul berhasil ditambahkan!');
    }

    public function modulesEdit(Module $module)
    {
        $levels  = Level::with('language')->get();
        $modules = Module::with('level')->where('id', '!=', $module->id)->get();
        return view('admin.modules.edit', compact('module', 'levels', 'modules'));
    }

    public function modulesUpdate(Request $request, Module $module)
    {
        $data = $request->validate([
            'level_id'               => 'required|exists:levels,id',
            'title'                  => 'required|string|max:200',
            'description'            => 'nullable|string',
            'prerequisite_module_id' => 'nullable|exists:modules,id',
            'order_index'            => 'required|integer|min:0',
        ]);
        $module->update($data);
        return redirect()->route('admin.modules.index')
                         ->with('success', 'Modul berhasil diperbarui!');
    }

    public function modulesDestroy(Module $module)
    {
        $module->delete();
        return redirect()->route('admin.modules.index')
                         ->with('success', 'Modul berhasil dihapus!');
    }

    // ─── MATERIALS ────────────────────────────────────────────────────────────
    public function materialsIndex()
    {
        $materials = Material::with('module.level.language')->latest()->paginate(20);
        return view('admin.materials.index', compact('materials'));
    }

    public function materialsCreate()
    {
        $modules = Module::with('level.language')->get();
        return view('admin.materials.create', compact('modules'));
    }

    public function materialsStore(Request $request)
    {
        $request->validate([
            'module_id'    => 'required|exists:modules,id',
            'type'         => 'required|in:grammar,vocab,pronounce',
            'content_data' => 'required|string',
        ]);

        // Validate JSON
        $decoded = json_decode($request->content_data, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return back()->withErrors(['content_data' => 'Format konten harus berupa JSON yang valid.'])->withInput();
        }

        Material::create([
            'module_id'    => $request->module_id,
            'type'         => $request->type,
            'content_data' => $decoded,
        ]);

        return redirect()->route('admin.materials.index')
                         ->with('success', 'Materi berhasil ditambahkan!');
    }

    public function materialsEdit(Material $material)
    {
        $modules = Module::with('level.language')->get();
        return view('admin.materials.edit', compact('material', 'modules'));
    }

    public function materialsUpdate(Request $request, Material $material)
    {
        $request->validate([
            'module_id'    => 'required|exists:modules,id',
            'type'         => 'required|in:grammar,vocab,pronounce',
            'content_data' => 'required|string',
        ]);

        $decoded = json_decode($request->content_data, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return back()->withErrors(['content_data' => 'Format konten harus berupa JSON yang valid.'])->withInput();
        }

        $material->update([
            'module_id'    => $request->module_id,
            'type'         => $request->type,
            'content_data' => $decoded,
        ]);

        return redirect()->route('admin.materials.index')
                         ->with('success', 'Materi berhasil diperbarui!');
    }

    public function materialsDestroy(Material $material)
    {
        $material->delete();
        return redirect()->route('admin.materials.index')
                         ->with('success', 'Materi berhasil dihapus!');
    }

    // ─── USERS MANAGEMENT ─────────────────────────────────────────────────────
    public function usersIndex()
    {
        $users = User::latest()->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function usersCreate()
    {
        return view('admin.users.create');
    }

    public function usersStore(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'password' => ['required', Password::min(8)],
            'role'     => 'required|in:admin,student',
        ]);
        User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'role'     => $data['role'],
        ]);
        return redirect()->route('admin.users.index')->with('success', 'User berhasil dibuat!');
    }

    public function usersDestroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak bisa menghapus akun Anda sendiri!');
        }
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User berhasil dihapus!');
    }
}
