<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademyClass;
use App\Models\Instructor;
use App\Models\Program;
use Illuminate\Http\Request;

/** Classes describe what is taught. Dates and times are added in the schedule. */
class AcademyClassController extends Controller
{
    public const LEVELS = ['all_levels' => 'All levels', 'beginner' => 'Beginner', 'intermediate' => 'Intermediate', 'advanced' => 'Advanced'];

    public function index()
    {
        return view('admin.classes.index', [
            'classes' => AcademyClass::with(['program', 'instructor.user'])->orderBy('title')->get(),
        ]);
    }

    public function create()
    {
        return $this->form(new AcademyClass([
            'is_active' => true, 'default_capacity' => 20, 'duration_minutes' => 60, 'skill_level' => 'all_levels',
        ]));
    }

    public function store(Request $request)
    {
        return $this->save($request, new AcademyClass);
    }

    public function edit(AcademyClass $class)
    {
        return $this->form($class);
    }

    public function update(Request $request, AcademyClass $class)
    {
        return $this->save($request, $class);
    }

    private function form(AcademyClass $class)
    {
        return view('admin.classes.form', [
            'class' => $class,
            'programs' => Program::orderBy('name')->pluck('name', 'id'),
            'coaches' => Instructor::options(),
        ]);
    }

    private function save(Request $request, AcademyClass $class)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'program_id' => ['required', 'exists:programs,id'],
            'instructor_id' => ['nullable', 'exists:instructors,id'],
            'skill_level' => ['required', 'in:'.implode(',', array_keys(self::LEVELS))],
            'default_capacity' => ['required', 'integer', 'between:1,500'],
            'duration_minutes' => ['required', 'integer', 'between:10,480'],
            'description' => ['nullable', 'string', 'max:2000'],
            'is_active' => ['required', 'boolean'],
        ]);
        $class->fill($data)->save();

        return redirect()->route('admin.classes.index')->with('success', "{$class->title} is saved. Add its times in the schedule.");
    }
}
