<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Program;
use App\Support\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProgramController extends Controller
{
    public const AUDIENCES = ['adults' => 'Adults', 'kids' => 'Kids and teens', 'women' => 'Women', 'all' => 'Everyone'];

    public function index()
    {
        return view('admin.programs.index', [
            'programs' => Program::withCount('academyClasses')->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.programs.form', ['program' => new Program(['is_active' => true, 'sort_order' => 0])]);
    }

    public function store(Request $request)
    {
        return $this->save($request, new Program);
    }

    public function edit(Program $program)
    {
        return view('admin.programs.form', compact('program'));
    }

    public function update(Request $request, Program $program)
    {
        return $this->save($request, $program);
    }

    private function save(Request $request, Program $program)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'audience' => ['required', 'in:'.implode(',', array_keys(self::AUDIENCES))],
            'minimum_age' => ['nullable', 'integer', 'between:1,100'],
            'maximum_age' => ['nullable', 'integer', 'between:1,100', $request->filled('minimum_age') ? 'gte:minimum_age' : 'integer'],
            'sort_order' => ['required', 'integer', 'between:0,999'],
            'is_active' => ['required', 'boolean'],
            'photo' => Photo::RULES,
        ]);
        unset($data['photo']);

        // The address keeps working when a program is renamed
        $program->slug ??= $this->slug($data['name']);
        $program->image_path = Photo::replace($request->file('photo'), $program->image_path);
        $program->fill($data)->save();

        return redirect()->route('admin.programs.index')->with('success', "{$program->name} is saved.");
    }

    private function slug(string $name): string
    {
        $base = Str::slug($name) ?: 'program';
        for ($slug = $base, $n = 2; Program::where('slug', $slug)->exists(); $n++) {
            $slug = "{$base}-{$n}";
        }

        return $slug;
    }
}
