<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Contact details: academy_settings table first, then config/academy.php,
 * then a sample value that is clearly marked as one.
 */
class Contact
{
    /**
     * @return array<string, array{label: string, value: string, sample: bool}>
     */
    public static function rows(): array
    {
        $settings = Cache::remember(
            'academy_settings',
            3600,
            fn () => DB::table('academy_settings')->pluck('value', 'key')->toArray(),
        );

        $rows = [
            'address' => ['Address', $settings['academy_address'] ?? config('academy.contact.address'), 'Addis Ababa, Ethiopia'],
            'phone' => ['Phone', $settings['academy_phone'] ?? config('academy.contact.phone'), '+251 11 123 4567'],
            'email' => ['Email', $settings['academy_email'] ?? config('academy.contact.email'), 'hello@bjjacademy.example'],
            'hours' => ['Open', $settings['opening_hours'] ?? null, 'Monday to Saturday, 6:00 AM to 9:00 PM'],
        ];

        return array_map(fn (array $row) => [
            'label' => $row[0],
            'value' => $row[1] ?: $row[2],
            'sample' => ! $row[1],
        ], $rows);
    }
}
