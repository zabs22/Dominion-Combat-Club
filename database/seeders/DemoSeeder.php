<?php

namespace Database\Seeders;

use App\Models\AcademyClass;
use App\Models\ClassSession;
use App\Models\Instructor;
use App\Models\Program;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Sample programs, coaches and two weeks of classes for local previews.
 *
 *   php artisan db:seed --class=DemoSeeder
 *
 * Safe to run again: it adds the next two weeks and never duplicates.
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            $this->command?->error('DemoSeeder is for local previews and does not run in production.');

            return;
        }

        $programs = collect([
            ['Fundamentals Gi', 'adults', 16, null, 'fundamentals', 'Learn how to fall, hold, escape and finish. Every class starts from the basics, so you can join in any week.'],
            ['No-Gi Brazilian Jiu-Jitsu', 'adults', 16, null, 'nogi', 'No jacket to grab. Learn to control with body position, timing and movement in shorts and a rash guard.'],
            ['Kids & Teens', 'kids', 5, 15, 'kids', 'Games, falls and safe grappling that teach children to stay calm, listen and look after a partner.'],
            ["Women's Brazilian Jiu-Jitsu", 'women', 16, null, 'women', 'Women training with women. Practical technique and self-defence, for complete beginners and experienced students.'],
        ])->map(fn (array $p, int $i) => Program::firstOrCreate(['slug' => Str::slug($p[0])], [
            'name' => $p[0], 'audience' => $p[1], 'minimum_age' => $p[2], 'maximum_age' => $p[3],
            'image_path' => "images/demo/{$p[4]}.jpg", 'description' => $p[5], 'sort_order' => $i,
        ]));

        // Stock photos show real people, so sample coaches are not given invented names.
        $coaches = collect([
            ['Black belt', 14, 'Gi fundamentals'],
            ['Brown belt', 9, "Women's program"],
            ['Black belt', 12, 'No-Gi'],
            ['Purple belt', 6, 'Kids and teens'],
        ])->map(function (array $c, int $i) {
            $n = $i + 1;
            $user = User::firstWhere('email', "demo-coach-{$n}@example.com") ?? User::forceCreate([
                'name' => "Sample coach {$n}", 'email' => "demo-coach-{$n}@example.com",
                'password' => Str::random(40), 'role' => 'instructor',
            ]);

            return Instructor::firstOrCreate(['user_id' => $user->id], [
                'belt_rank' => $c[0], 'years_experience' => $c[1], 'specialization' => $c[2],
                'biography' => 'Sample profile. Replace it with your coach\'s name, photo and story.',
                'photo_path' => "images/demo/coach-{$n}.jpg",
            ]);
        });

        // [program, coach, title, level, capacity, minutes, weekdays (ISO), local time]
        $plan = [
            [0, 0, 'Morning fundamentals', 'beginner', 20, 60, [1, 3, 5], '06:30'],
            [0, 0, 'Evening fundamentals', 'beginner', 20, 75, [1, 2, 4], '18:00'],
            [1, 2, 'No-Gi rounds', 'intermediate', 16, 75, [2, 4], '19:30'],
            [2, 3, 'Kids and teens', 'beginner', 14, 50, [3, 6], '16:00'],
            [3, 1, "Women's class", 'beginner', 16, 60, [3, 6], '18:00'],
            [0, 2, 'Open mat', 'all', 30, 90, [6], '10:00'],
        ];

        foreach ($plan as $c => [$p, $coach, $title, $level, $capacity, $minutes, $days, $time]) {
            $class = AcademyClass::firstOrCreate(['program_id' => $programs[$p]->id, 'title' => $title], [
                'instructor_id' => $coaches[$coach]->id, 'skill_level' => $level,
                'default_capacity' => $capacity, 'duration_minutes' => $minutes,
            ]);

            foreach (range(0, 13) as $offset) {
                $start = now('Africa/Addis_Ababa')->addDays($offset)->setTimeFromTimeString($time)
                    ->setTimezone(config('app.timezone'));
                if (! in_array($start->copy()->tz('Africa/Addis_Ababa')->dayOfWeekIso, $days, true)) {
                    continue;
                }

                $session = ClassSession::firstOrCreate(['class_id' => $class->id, 'starts_at' => $start], [
                    'instructor_id' => $coaches[$coach]->id, 'ends_at' => $start->copy()->addMinutes($minutes),
                    'capacity' => $capacity, 'status' => 'scheduled',
                ]);

                if ($session->wasRecentlyCreated) {
                    $taken = min($capacity, ($offset * 5 + $c * 7 + 3) % ($capacity + 3));
                    foreach (range(1, max(1, $taken)) as $seat) {
                        Reservation::create([
                            'class_session_id' => $session->id, 'booking_reference' => "DEMO-{$session->id}-{$seat}",
                            'guest_name' => 'Demo guest', 'booking_type' => 'regular', 'status' => 'confirmed', 'booked_at' => now(),
                        ]);
                    }
                }
            }
        }
    }
}
