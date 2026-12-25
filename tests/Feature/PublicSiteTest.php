<?php

namespace Tests\Feature;

use App\Models\ClassSession;
use App\Models\Reservation;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    private const PAGES = ['/', '/programs', '/schedule', '/schedule?day=saturday&program=fundamentals-gi', '/coaches', '/contact', '/trial-booking'];

    public function test_pages_load_without_any_content(): void
    {
        foreach (self::PAGES as $page) {
            $this->get($page)->assertOk();
        }
    }

    public function test_pages_load_with_content(): void
    {
        $this->seed(DemoSeeder::class);

        foreach ([...self::PAGES, '/programs/fundamentals-gi'] as $page) {
            $this->get($page)->assertOk();
        }
    }

    public function test_day_filter_only_shows_that_day(): void
    {
        $this->seed(DemoSeeder::class);

        $days = $this->get('/schedule?day=wednesday')->viewData('sessions')
            ->map(fn ($s) => $s->starts_at->timezone('Africa/Addis_Ababa')->format('l'))->unique()->values()->all();

        $this->assertSame(['Wednesday'], $days);
    }

    public function test_a_guest_can_book_a_trial(): void
    {
        $this->seed(DemoSeeder::class);
        $session = ClassSession::where('starts_at', '>', now())->get()->first(fn ($s) => $s->availableSeats() > 0);

        $response = $this->post('/trial-booking', [
            'class_session_id' => $session->id, 'full_name' => 'Test Guest', 'email' => 'guest@example.com',
            'phone' => '+251911000000', 'guest_terms' => '1',
        ]);

        $booking = Reservation::where('guest_email', 'guest@example.com')->sole();
        $response->assertRedirect(route('trial.success', $booking));
        $this->get(route('trial.success', $booking))->assertOk()->assertSee($booking->booking_reference);
    }
}
