<?php

namespace Tests\Feature;

use App\Models\ClassSession;
use App\Models\Reservation;
use App\Support\VideoSource;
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

    public function test_video_placeholders_never_reach_production(): void
    {
        $this->get('/')->assertSee('Video placeholder');

        $this->app['env'] = 'production';
        $this->get('/')->assertOk()->assertDontSee('videos-heading');
    }

    public function test_video_testimonials_accept_files_and_youtube_links(): void
    {
        config(['academy.video_testimonials' => [
            ['name' => 'File Student', 'video' => 'https://example.com/review.mp4', 'rank' => 'blue'],
            ['name' => 'Tube Student', 'video' => 'https://www.youtube.com/watch?v=abcdefghijk'],
            ['name' => 'Missing Student', 'video' => 'videos/missing.mp4'],
        ]]);

        $this->get('/')->assertSee('Video not found');

        $this->app['env'] = 'production';
        $this->get('/')
            ->assertSee('src="https://example.com/review.mp4"', false)
            ->assertSee('youtube-nocookie.com/embed/abcdefghijk')
            ->assertDontSee('Missing Student')
            ->assertDontSee('Video placeholder');
    }

    public function test_social_links_become_players(): void
    {
        foreach ([
            'https://www.instagram.com/reel/AbC_d-1/?igsh=x' => 'https://www.instagram.com/reel/AbC_d-1/embed/',
            'https://www.instagram.com/some.user/p/AbC123/' => 'https://www.instagram.com/reel/AbC123/embed/',
            'https://www.tiktok.com/@a.b/video/6718335390845095173?lang=en' => 'https://www.tiktok.com/player/v1/6718335390845095173?autoplay=1&rel=0',
            'https://vm.tiktok.com/ZM123/' => null,
        ] as $link => $player) {
            $this->assertSame($player, VideoSource::embed($link));
            $this->assertNull(VideoSource::file($link));
        }
    }

    public function test_phone_showcase_uses_real_screens_and_skips_missing_ones(): void
    {
        foreach (config('academy.showcase.screens') as $screen) {
            $this->assertFileExists(public_path($screen['image']));
        }

        config(['academy.showcase.screens.0.image' => 'images/app/missing.webp']);
        $this->get('/')->assertSee('App screenshot');

        $this->app['env'] = 'production';
        $this->get('/')->assertSee('showcase-heading')->assertDontSee('App screenshot')->assertDontSee('Set your age and how');

        config(['academy.showcase.screens' => []]);
        $this->get('/')->assertDontSee('showcase-heading');
    }

    public function test_pricing_shows_only_configured_plans_in_production(): void
    {
        $this->get('/')->assertSee('Placeholder, not a real offer');

        $this->app['env'] = 'production';
        $this->get('/')->assertDontSee('pricing-heading');

        config(['academy.pricing' => [
            ['name' => 'Test Plan', 'price' => '10 TEST', 'period' => 'per month', 'features' => ['Test feature'], 'recommended' => true],
        ]]);
        $this->get('/')->assertSee('Test Plan')->assertSee('10 TEST')->assertSee('Recommended')->assertDontSee('not a real offer');
    }
}
