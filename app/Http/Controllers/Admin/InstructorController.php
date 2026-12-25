<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Instructor;
use App\Models\User;
use App\Support\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/** Coaches. Each has a user record for the name, but coaches do not log in. */
class InstructorController extends Controller
{
    public function index()
    {
        return view('admin.instructors.index', [
            'instructors' => Instructor::with('user')->get()->sortBy('user.name'),
        ]);
    }

    public function create()
    {
        return view('admin.instructors.form', ['instructor' => new Instructor(['is_active' => true])]);
    }

    public function store(Request $request)
    {
        return $this->save($request, new Instructor);
    }

    public function edit(Instructor $instructor)
    {
        return view('admin.instructors.form', compact('instructor'));
    }

    public function update(Request $request, Instructor $instructor)
    {
        return $this->save($request, $instructor);
    }

    private function save(Request $request, Instructor $instructor)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'belt_rank' => ['required', 'string', 'max:60'],
            'years_experience' => ['nullable', 'integer', 'between:0,80'],
            'specialization' => ['nullable', 'string', 'max:255'],
            'biography' => ['nullable', 'string', 'max:2000'],
            'is_active' => ['required', 'boolean'],
            'photo' => Photo::RULES,
        ]);
        $name = $data['name'];
        unset($data['name'], $data['photo']);

        DB::transaction(function () use ($request, $instructor, $data, $name) {
            if ($instructor->exists) {
                $instructor->user->update(['name' => $name]);
            } else {
                $instructor->user_id = User::forceCreate([
                    'name' => $name, 'password' => Str::random(40), 'role' => 'instructor',
                ])->id;
            }

            $instructor->photo_path = Photo::replace($request->file('photo'), $instructor->photo_path);
            $instructor->fill($data)->save();
        });

        return redirect()->route('admin.instructors.index')->with('success', "{$name} is saved.");
    }
}
