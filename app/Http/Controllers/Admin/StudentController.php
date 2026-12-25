<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademyClass;
use App\Models\Student;
use App\Services\ClientService;
use App\Services\RegistrationService;
use App\Support\Phone;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;

/** Client accounts: add, pause, set a new password, register in classes and record payments. */
class StudentController extends Controller
{
    public function index()
    {
        return view('admin.students.index', [
            'students' => Student::with(['user', 'classes'])->whereHas('user')->orderBy('first_name')->simplePaginate(30),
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

        return redirect()->route('admin.students.edit', $user->student)
            ->with('success', "{$user->name} can now log in with {$user->phone}. Next, choose their classes.");
    }

    public function edit(Student $student)
    {
        abort_unless((bool) $student->user, 404);

        $registered = $student->classes()->pluck('academy_classes.id')->all();

        return view('admin.students.form', [
            'student' => $student,
            'registered' => $registered,
            'classes' => AcademyClass::where('is_active', true)->orWhereIn('id', $registered)->orderBy('title')->pluck('title', 'id'),
            'payments' => $student->payments()->get(),
        ]);
    }

    public function update(Request $request, Student $student, ClientService $clients, RegistrationService $registrations)
    {
        abort_unless((bool) $student->user, 404);

        Phone::prepare($request);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => Phone::rules($student->user_id),
            'password' => ['nullable', 'string', Password::min(8)],
            'is_active' => ['required', 'boolean'],
            'classes' => ['sometimes', 'array'],
            'classes.*' => ['nullable', 'integer', 'exists:academy_classes,id'],
        ]);
        DB::transaction(function () use ($data, $student, $clients, $registrations) {
            $clients->update($student->user, array_filter(Arr::except($data, 'classes'), fn ($value) => $value !== null));
            if (isset($data['classes'])) {
                $registrations->sync($student, array_filter($data['classes']));
            }
        });

        return redirect()->route('admin.students.index')->with('success', "{$data['name']} is saved.");
    }
}
