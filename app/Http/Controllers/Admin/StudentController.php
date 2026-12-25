<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Services\ClientService;
use App\Support\Phone;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

/** Client accounts: look up, add, pause, or set a new password when one is forgotten. */
class StudentController extends Controller
{
    public function index()
    {
        return view('admin.students.index', [
            'students' => Student::with('user')->whereHas('user')->orderBy('first_name')->simplePaginate(30),
        ]);
    }

    public function create()
    {
        return view('admin.students.form', ['student' => new Student]);
    }

    public function store(Request $request, ClientService $clients)
    {
        Phone::prepare($request);
        $user = $clients->create($request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => Phone::rules(),
            'password' => ['required', 'string', Password::min(8)],
        ]));

        return redirect()->route('admin.students.index')->with('success', "{$user->name} can now log in with {$user->phone}.");
    }

    public function edit(Student $student)
    {
        abort_unless((bool) $student->user, 404);

        return view('admin.students.form', compact('student'));
    }

    public function update(Request $request, Student $student, ClientService $clients)
    {
        abort_unless((bool) $student->user, 404);

        Phone::prepare($request);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => Phone::rules($student->user_id),
            'password' => ['nullable', 'string', Password::min(8)],
            'is_active' => ['required', 'boolean'],
        ]);
        $clients->update($student->user, array_filter($data, fn ($value) => $value !== null));

        return redirect()->route('admin.students.index')->with('success', "{$data['name']} is saved.");
    }
}
