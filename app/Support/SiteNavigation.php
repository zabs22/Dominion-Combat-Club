<?php

namespace App\Support;

use Illuminate\Support\Facades\Route;

/**
 * Resolves the public navigation from config/academy.php for the header and footer.
 */
class SiteNavigation
{
    /**
     * @return array<int, array{label: string, url: ?string, active: bool}>
     */
    public static function primary(): array
    {
        return collect(config('academy.navigation'))
            ->map(fn (array $item) => self::resolve(
                $item['label'],
                $item['route'],
                $item['match'] ?? null,
            ))
            ->all();
    }

    /**
     * @return array{label: string, url: ?string, active: bool}
     */
    public static function item(string $label, string $route, ?string $match = null): array
    {
        return self::resolve($label, $route, $match);
    }

    /**
     * @return array{label: string, url: ?string, active: bool}
     */
    private static function resolve(string $label, string $route, ?string $match = null): array
    {
        $exists = Route::has($route);

        return [
            'label' => $label,
            'url' => $exists ? route($route) : null,
            'active' => request()->routeIs($match ?? $route),
        ];
    }
}
