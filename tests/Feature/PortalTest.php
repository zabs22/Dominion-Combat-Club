<?php

namespace Tests\Feature;

use App\Models\AcademyClass;
use App\Models\ClassSession;
use App\Models\Instructor;
use App\Models\Program;
use App\Models\Reservation;
use App\Services\ReservationService;
use App\Models\User;
use App\Services\ClientService;
use App\Support\Phone;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortalTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::forceCreate(['name' => 'Admin', 'phone' => '+251911000001', 'password' => 'admin-password', 'role' => 'admin'])->fresh();
    }

    private function client(string $phone = '+251911000002'): User
    {
        return app(ClientService::class)->create(['name' => 'Test Client', 'phone' => $phone, 'password' => 'client-password'])->fresh();
    }

    /** Starts a clean session, because a session belongs to one person. */
    private function visitAs(User $user): static
    {
        $this->flushSession();

        return $this->actingAs($user);
    }

    private function openSession(): ClassSession
    {
        return ClassSession::where('starts_at', '>', now())->orderBy('starts_at')->get()->first(fn ($s) => $s->availableSeats() > 0);
    }

    public function test_phone_numbers_are_stored_one_way(): void
    {
        foreach (['0911 234 567', '911234567', '+251 911-234-567', '00251911234567', '251911234567'] as $typed) {
            $this->assertSame('+251911234567', Phone::normalize($typed));
        }
        $this->assertSame('+14155550123', Phone::normalize('+1 415 555 0123'));
        foreach (['', 'abc', '12345', '0111234567', null] as $typed) {
            $this->assertNull(Phone::normalize($typed));
        }
    }

    public function test_each_role_logs_in_to_its_own_pages_only(): void
    {
        $this->admin();
        $this->client();

        $this->post('/login', ['phone' => '0911000001', 'password' => 'admin-password'])->assertRedirect(route('admin.dashboard'));
        $this->get('/admin/dashboard')->assertOk();
        $this->get('/student/dashboard')->assertForbidden();
        $this->get('/login')->assertRedirect(route('admin.dashboard'));
        $this->post('/logout')->assertRedirect(route('home'));
        $this->assertGuest();

        $this->post('/login', ['phone' => '0911 000 002', 'password' => 'client-password'])->assertRedirect(route('student.dashboard'));
        foreach (['dashboard', 'programs', 'instructors/create', 'classes', 'sessions', 'students'] as $page) {
            $this->get("/admin/{$page}")->assertForbidden();
        }
        $this->post('/admin/programs', [])->assertForbidden();
    }

    public function test_guests_are_sent_to_the_login_page(): void
    {
        foreach (['/admin/dashboard', '/admin/sessions', '/student/dashboard'] as $page) {
            $this->get($page)->assertRedirect(route('login'));
        }
    }

    public function test_wrong_passwords_inactive_accounts_and_coaches_cannot_log_in(): void
    {
        $client = $this->client();
        $this->post('/login', ['phone' => $client->phone, 'password' => 'wrong'])->assertSessionHasErrors('phone');

        $client->forceFill(['is_active' => false])->save();
        $this->post('/login', ['phone' => $client->phone, 'password' => 'client-password'])->assertSessionHasErrors('phone');

        User::forceCreate(['name' => 'Coach', 'phone' => '+251911000009', 'password' => 'coach-password', 'role' => 'instructor']);
        $this->post('/login', ['phone' => '0911000009', 'password' => 'coach-password'])->assertSessionHasErrors('phone');
        $this->assertGuest();
    }

    public function test_repeated_wrong_passwords_are_blocked(): void
    {
        $client = $this->client();
        foreach (range(1, 5) as $try) {
            $this->post('/login', ['phone' => $client->phone, 'password' => 'wrong']);
        }

        $this->post('/login', ['phone' => '0911000002', 'password' => 'client-password'])->assertSessionHasErrors('phone');
        $this->assertGuest();
    }

    public function test_deactivating_a_client_ends_the_visit(): void
    {
        $client = $this->client();
        $client->forceFill(['is_active' => false])->save();

        $this->visitAs($client)->get('/student/dashboard')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_sign_up_creates_a_client_and_never_an_admin(): void
    {
        $form = ['name' => 'Abebe Bekele', 'phone' => '0922 333 444', 'password' => 'long-enough', 'password_confirmation' => 'long-enough', 'role' => 'admin'];
        $this->post('/register', $form)->assertRedirect(route('student.dashboard'));

        $user = User::firstWhere('phone', '+251922333444');
        $this->assertSame('student', $user->role);
        $this->assertSame(['Abebe', 'Bekele'], [$user->student->first_name, $user->student->last_name]);
        $this->get('/student/dashboard')->assertOk()->assertSee('Hello, Abebe')->assertSee('not registered in a class yet');

        $this->post('/logout');
        $this->post('/register', ['phone' => '+251922333444'] + $form)->assertSessionHasErrors('phone');
        $this->post('/register', ['phone' => '123'] + $form)->assertSessionHasErrors('phone');
    }

    /** Saves the client form with these classes ticked. */
    private function register(User $client, array $classes)
    {
        return $this->visitAs(User::firstWhere('role', 'admin') ?? $this->admin())->put("/admin/students/{$client->student->id}", [
            'name' => $client->name, 'phone' => $client->phone, 'is_active' => 1, 'classes' => ['', ...$classes],
        ]);
    }

    private function places(User $client): int
    {
        return $client->student->reservations()->upcoming()->count();
    }

    public function test_a_registered_client_sees_their_class_schedule_and_payments_only(): void
    {
        $this->seed(DemoSeeder::class);
        $client = $this->client();
        $other = $this->client('+251911000003');
        $class = $this->openSession()->academyClass;
        $coming = ClassSession::where('class_id', $class->id)->where('starts_at', '>', now())->count();

        $this->register($client, [$class->id])->assertSessionHasNoErrors();
        $this->assertSame($coming, $this->places($client));
        $this->register($client, [$class->id])->assertSessionHasNoErrors();
        $this->assertSame($coming, $this->places($client));

        $payment = ['description' => 'Test plan', 'amount' => '1500', 'paid_on' => now()->format('Y-m-d'), 'ends_on' => now()->addMonth()->format('Y-m-d')];
        $this->post("/admin/students/{$client->student->id}/payments", $payment)->assertSessionHasNoErrors();
        $this->post("/admin/students/{$client->student->id}/payments", ['amount' => '-5', 'ends_on' => '2020-01-01'] + $payment)
            ->assertSessionHasErrorsIn('payment', ['amount', 'ends_on']);
        $this->get("/admin/students/{$client->student->id}/edit")->assertOk()->assertSee('1,500 birr');

        $this->visitAs($client)->get('/student/dashboard')->assertOk()
            ->assertSee($class->title)->assertSee('Test plan')->assertSee('1,500 birr')
            ->assertDontSee('Remove')->assertDontSee('Cancel booking');
        $this->get('/schedule')->assertSee('You are in this class')->assertDontSee('Book class');
        $this->post('/student/reservations', ['class_session_id' => 1])->assertNotFound();
        $this->post("/admin/students/{$client->student->id}/payments", $payment)->assertForbidden();
        $this->visitAs($other)->get('/student/dashboard')->assertDontSee('1,500 birr')->assertDontSee('Test plan');

        $id = $client->student->payments()->sole()->id;
        $this->visitAs(User::firstWhere('role', 'admin'))->delete("/admin/students/{$other->student->id}/payments/{$id}")->assertNotFound();
        $this->delete("/admin/students/{$client->student->id}/payments/{$id}")->assertSessionHas('success');
        $this->assertSame(0, $client->student->payments()->count());
    }

    public function test_leaving_a_class_frees_the_coming_places_but_keeps_a_trial(): void
    {
        $this->seed(DemoSeeder::class);
        $client = $this->client();
        $session = $this->openSession();
        app(ReservationService::class)->bookForStudent($session->id, $client->student, 'trial');

        $this->register($client, [$session->class_id])->assertSessionHasNoErrors();
        $this->register($client, []);
        $this->assertSame(0, $client->student->classes()->count());
        $this->assertSame('trial', $client->student->reservations()->upcoming()->sole()->booking_type);

        $this->register($client, [$session->class_id]);
        $this->assertGreaterThan(1, $this->places($client));
    }

    public function test_only_clients_without_a_class_can_book_a_trial(): void
    {
        $this->seed(DemoSeeder::class);
        $client = $this->client();
        $session = $this->openSession();
        $form = ['class_session_id' => $session->id, 'full_name' => 'Test Client', 'email' => 'client@example.com', 'phone' => $client->phone];

        $this->visitAs($client)->get('/trial-booking')->assertOk();
        $this->post('/trial-booking', $form)->assertSessionHasNoErrors();
        $this->assertSame('trial', $client->student->reservations()->sole()->booking_type);

        $member = $this->client('+251911000006');
        $member->student->classes()->attach($session->class_id);
        $this->visitAs($member)->get('/trial-booking')->assertRedirect(route('student.dashboard'));
        $this->post('/trial-booking', $form)->assertRedirect(route('student.dashboard'));
        $this->assertSame(0, $member->student->reservations()->count());
        $this->get('/student/dashboard')->assertSee('Free trials are for new visitors');
    }

    public function test_a_full_class_refuses_a_registration_without_changing_anything(): void
    {
        $this->seed(DemoSeeder::class);
        $client = $this->client();
        $session = $this->openSession();
        $session->update(['capacity' => max(1, $session->confirmedReservations()->count())]);
        if ($session->availableSeats()) {
            app(ReservationService::class)->bookForStudent($session->id, $this->client('+251911000004')->student);
        }

        $this->register($client, [$session->class_id])->assertSessionHasErrors('classes');
        $this->assertSame([0, 0], [$client->student->classes()->count(), $this->places($client)]);
    }

    public function test_new_times_give_registered_clients_a_place(): void
    {
        $this->seed(DemoSeeder::class);
        $client = $this->client();
        $class = AcademyClass::first();
        $this->register($client, [$class->id])->assertSessionHasNoErrors();
        $this->register($this->client('+251911000005'), [$class->id])->assertSessionHasNoErrors();
        $before = $this->places($client);

        $form = ['class_id' => $class->id, 'date' => now()->addDays(60)->format('Y-m-d'), 'time' => '05:10', 'weeks' => 2];
        $this->post('/admin/sessions', $form + ['capacity' => 1])->assertSessionHasErrors('capacity');
        $this->post('/admin/sessions', $form)->assertSessionHasNoErrors();
        $this->assertSame($before + 2, $this->places($client));
    }

    public function test_an_admin_builds_the_whole_schedule(): void
    {
        Storage::fake('public');
        $this->visitAs($this->admin());

        $this->post('/admin/programs', [
            'name' => 'Open Program', 'description' => 'About it', 'audience' => 'adults', 'sort_order' => 0, 'is_active' => 1,
            'photo' => UploadedFile::fake()->createWithContent('photo.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==')),
        ])->assertRedirect(route('admin.programs.index'));
        $program = Program::sole();
        $this->assertSame('open-program', $program->slug);
        Storage::disk('public')->assertExists($program->image_path);

        $this->post('/admin/instructors', ['name' => 'Test Coach', 'belt_rank' => 'Brown belt', 'is_active' => 1])->assertSessionHasNoErrors();
        $coach = Instructor::sole();

        $this->post('/admin/classes', [
            'title' => 'Evening class', 'program_id' => $program->id, 'instructor_id' => $coach->id, 'skill_level' => 'beginner',
            'default_capacity' => 12, 'duration_minutes' => 75, 'is_active' => 1,
        ])->assertSessionHasNoErrors();

        $date = now('Africa/Addis_Ababa')->addDays(3)->format('Y-m-d');
        $form = ['class_id' => AcademyClass::sole()->id, 'date' => $date, 'time' => '18:00', 'weeks' => 3];
        $this->post('/admin/sessions', $form)->assertSessionHasNoErrors();
        $this->assertSame(3, ClassSession::count());
        $this->post('/admin/sessions', $form)->assertSessionHasErrors('date');

        $first = ClassSession::orderBy('starts_at')->first();
        $this->assertSame("{$date} 18:00", $first->starts_at->timezone('Africa/Addis_Ababa')->format('Y-m-d H:i'));
        $this->assertEquals(75, $first->starts_at->diffInMinutes($first->ends_at));
        $this->assertSame([12, $coach->id], [$first->capacity, $first->instructor_id]);

        $this->get('/schedule')->assertSee('Evening class')->assertSee('Test Coach');
        $this->get('/coaches')->assertSee('Test Coach');
        $this->get('/programs')->assertSee('Open Program');

        foreach (['programs', 'instructors', 'classes', 'sessions', 'students'] as $page) {
            $this->get("/admin/{$page}")->assertOk();
            $this->get("/admin/{$page}/create")->assertOk();
        }
        $this->get('/admin/dashboard')->assertOk()->assertSee('Evening class');
        $this->get("/admin/programs/{$program->slug}/edit")->assertNotFound();
        foreach (["programs/{$program->id}", "instructors/{$coach->id}", "classes/{$first->class_id}", "sessions/{$first->id}"] as $page) {
            $this->get("/admin/{$page}/edit")->assertOk();
        }
    }

    public function test_an_admin_edits_and_cancels_a_session_without_losing_bookings(): void
    {
        $this->seed(DemoSeeder::class);
        $client = $this->client();
        $session = $this->openSession();
        $this->register($client, [$session->class_id])->assertSessionHasNoErrors();

        $form = ['date' => now('Africa/Addis_Ababa')->addDays(20)->format('Y-m-d'), 'time' => '07:30', 'capacity' => 0];
        $this->put("/admin/sessions/{$session->id}", $form)->assertSessionHasErrors('capacity');
        $this->put("/admin/sessions/{$session->id}", ['capacity' => 90, 'date' => '2020-01-01'] + $form)->assertSessionHasErrors('date');
        $this->put("/admin/sessions/{$session->id}", ['capacity' => 90] + $form)->assertSessionHasNoErrors();
        $this->assertSame('07:30', $session->fresh()->starts_at->timezone('Africa/Addis_Ababa')->format('H:i'));

        $this->patch("/admin/sessions/{$session->id}/cancel")->assertSessionHas('success');
        $this->get("/admin/sessions/{$session->id}/edit")->assertNotFound();
        $this->visitAs($client)->get('/student/dashboard')->assertSee('Class cancelled');
    }

    public function test_an_admin_sets_a_new_password_for_a_client(): void
    {
        $client = $this->client();
        $this->visitAs($this->admin());
        $form = ['name' => 'New Name', 'phone' => '0911000002', 'is_active' => 1];

        $this->put("/admin/students/{$client->student->id}", $form)->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('client-password', $client->fresh()->password));

        $this->put("/admin/students/{$client->student->id}", $form + ['password' => 'brand-new-one'])->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('brand-new-one', $client->fresh()->password));
        $this->assertSame('New', $client->student->fresh()->first_name);
    }

    public function test_the_admin_command_creates_an_admin(): void
    {
        $this->artisan('academy:admin')
            ->expectsQuestion('Phone number', '0933 444 555')
            ->expectsQuestion('Name', 'Owner')
            ->expectsQuestion('Password (at least 10 characters)', 'long-password')
            ->expectsQuestion('Password again', 'long-password')
            ->assertSuccessful();

        $this->assertSame('admin', User::firstWhere('phone', '+251933444555')->role);

        $this->client();
        $this->artisan('academy:admin')->expectsQuestion('Phone number', '0911000002')->assertFailed();
    }
}
