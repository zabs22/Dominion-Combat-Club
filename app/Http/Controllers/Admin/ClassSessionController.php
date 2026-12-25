<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademyClass;
use App\Models\ClassSession;
use App\Models\Instructor;
use App\Services\RegistrationService;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/** The schedule: one session is one class on one date. */
class ClassSessionController extends Controller
{
    private const ZONE = 'Africa/Addis_Ababa';

    public function index()
    {
        return view('admin.sessions.index', [
            'sessions' => ClassSession::with(['academyClass', 'instructor.user'])
                ->withCount('confirmedReservations')
                ->where('starts_at', '>=', now())
                ->orderBy('starts_at')
                ->simplePaginate(20),
        ]);
    }

    public function create()
    {
        return view('admin.sessions.form', [
            'session' => new ClassSession,
            'classes' => AcademyClass::where('is_active', true)->orderBy('title')->pluck('title', 'id'),
            'coaches' => Instructor::options(),
        ]);
    }

    public function store(Request $request, RegistrationService $registrations)
    {
        $data = $request->validate([
            'class_id' => ['required', 'exists:academy_classes,id'],
            'weeks' => ['required', 'integer', 'between:1,26'],
            'capacity' => ['nullable', 'integer', 'between:1,500'],
        ] + $this->rules());

        $class = AcademyClass::findOrFail($data['class_id']);
        $first = $this->start($data);
        $capacity = $data['capacity'] ?? $class->default_capacity;

        if ($capacity < $registered = $class->students()->count()) {
            throw ValidationException::withMessages(['capacity' => "{$registered} clients are registered in this class, so there must be at least {$registered} places."]);
        }

        $added = DB::transaction(function () use ($data, $class, $first, $capacity, $registrations) {
            $added = 0;
            for ($week = 0; $week < $data['weeks']; $week++) {
                $start = $first->addWeeks($week);
                $session = ClassSession::firstOrCreate(['class_id' => $class->id, 'starts_at' => $start, 'status' => 'scheduled'], [
                    'instructor_id' => $data['instructor_id'] ?? $class->instructor_id,
                    'ends_at' => $start->addMinutes($class->duration_minutes),
                    'capacity' => $capacity,
                ]);
                if ($session->wasRecentlyCreated) {
                    $registrations->fill($session);
                    $added++;
                }
            }

            return $added;
        });

        if (! $added) {
            throw ValidationException::withMessages(['date' => 'This class is already on the schedule at that time.']);
        }

        return redirect()->route('admin.sessions.index')
            ->with('success', $added === 1 ? "{$class->title} is on the schedule." : "{$class->title} is on the schedule {$added} times.");
    }

    public function edit(ClassSession $session)
    {
        abort_unless($session->status === 'scheduled', 404);

        return view('admin.sessions.form', [
            'session' => $session,
            'classes' => null,
            'coaches' => Instructor::options(),
        ]);
    }

    public function update(Request $request, ClassSession $session)
    {
        abort_unless($session->status === 'scheduled', 404);

        $booked = $session->confirmedReservations()->count();
        $data = $request->validate(
            ['capacity' => ['required', 'integer', 'min:'.max(1, $booked), 'max:500']] + $this->rules(),
            ['capacity.min' => $booked ? "{$booked} people have booked, so there must be at least {$booked} places." : 'There must be at least one place.'],
        );

        $start = $this->start($data);
        $session->update([
            'starts_at' => $start,
            'ends_at' => $start->addMinutes((int) $session->starts_at->diffInMinutes($session->ends_at)),
            'instructor_id' => $data['instructor_id'] ?? null,
            'capacity' => $data['capacity'],
        ]);

        return redirect()->route('admin.sessions.index')->with('success', 'The schedule is updated.');
    }

    /** Bookings are kept, so clients see that their class is cancelled. */
    public function cancel(ClassSession $session)
    {
        $session->update(['status' => 'cancelled']);

        return redirect()->route('admin.sessions.index')->with('success', 'The class is cancelled. Clients in it see this in their schedule.');
    }

    private function rules(): array
    {
        return [
            'instructor_id' => ['nullable', 'exists:instructors,id'],
            'date' => ['required', 'date_format:Y-m-d'],
            'time' => ['required', 'date_format:H:i'],
        ];
    }

    /** Dates and times are typed in academy time. */
    private function start(array $data): CarbonImmutable
    {
        $start = CarbonImmutable::parse("{$data['date']} {$data['time']}", self::ZONE)->setTimezone(config('app.timezone'));

        if ($start->isPast()) {
            throw ValidationException::withMessages(['date' => 'Choose a date and time in the future.']);
        }

        return $start;
    }
}
