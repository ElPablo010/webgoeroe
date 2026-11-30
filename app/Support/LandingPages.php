<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Verouderd: landingspagina's zijn sinds core 0.63 het vinkje `pages.is_landing`
 * (Page::isLanding(); Pagina's in de admin). Deze klasse bestaat enkel nog voor de
 * oude migraties die een pagina in de lijst `landing_pages` zetten; de migratie
 * `move_landing_pages_to_core` zet die lijst om naar het vinkje. Gebruik in nieuwe
 * code `$page->is_landing`.
 */
class LandingPages
{
    public const KEY = 'landing_pages';

    /**
     * @return list<int>
     */
    public static function ids(): array
    {
        $stored = Setting::get(self::KEY, []);

        return array_values(array_map('intval', is_array($stored) ? $stored : []));
    }

    public static function add(int $pageId): void
    {
        Setting::set(self::KEY, array_values(array_unique([...self::ids(), $pageId])));

        // Bestaat het vinkje van de core al (nieuwe installatie waar de oude migratie later loopt, of
        // een test die zo'n migratie los uitvoert), zet het dan meteen.
        if (Schema::hasColumn('pages', 'is_landing')) {
            DB::table('pages')->where('id', $pageId)->update(['is_landing' => true]);
        }
    }
}
