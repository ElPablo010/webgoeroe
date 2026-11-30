<?php

use App\Models\Setting;
use App\Support\LandingPages;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Landingspagina's verhuizen van de site-instelling `landing_pages` (lijst pagina-ID's) naar het
 * vinkje `pages.is_landing` van de core (0.63). De lijst blijft ongewijzigd bewaard, zodat er niets
 * verloren gaat; down() zet de lijst terug uit het vinkje.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Normaal maakt de core de kolom (migratie 2026_11_30_110000); hier enkel als vangnet.
        if (! Schema::hasColumn('pages', 'is_landing')) {
            Schema::table('pages', function (Blueprint $table) {
                $table->boolean('is_landing')->default(false);
            });
        }

        $ids = LandingPages::ids();

        if ($ids !== []) {
            DB::table('pages')->whereIn('id', $ids)->update(['is_landing' => true]);
        }
    }

    public function down(): void
    {
        if (! Schema::hasColumn('pages', 'is_landing')) {
            return;
        }

        $ids = DB::table('pages')->where('is_landing', true)->pluck('id')->map(fn ($id): int => (int) $id)->all();

        Setting::set(LandingPages::KEY, array_values(array_unique([...LandingPages::ids(), ...$ids])));
    }
};
