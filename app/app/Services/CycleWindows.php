<?php

namespace App\Services;

use App\Http\Controllers\NominationController;
use App\Models\AwardProgram;
use Illuminate\Support\Facades\Cache;

class CycleWindows
{
    public const PHASES = ['nominations', 'judging', 'voting'];

    /**
     * The 2027 program. With no connection given, this is the one in whichever
     * region the request's middleware has selected.
     */
    public static function program(?string $connection = null): ?AwardProgram
    {
        return AwardProgram::on($connection)->where('name', NominationController::PROGRAM_NAME)->first();
    }

    /**
     * As program(), for pages that cover every region: an unreachable region
     * counts as having no program, so the page still opens.
     */
    public static function regionProgram(array $region): ?AwardProgram
    {
        try {
            return static::program($region['connection'] ?? 'mysql');
        } catch (\Throwable $e) {
            report($e);

            return null;
        }
    }

    /**
     * For menus and buttons only, as it can be a minute out of date. Anything
     * that accepts a submission must check the program itself.
     */
    public static function anyOpen(string $phase): bool
    {
        $open = Cache::remember('cycle.open_phases', 60, function () {
            $programs = array_filter(array_map([static::class, 'regionProgram'], config('regions', [])));

            return array_values(array_filter(
                self::PHASES,
                fn ($phase) => collect($programs)->contains(fn ($program) => $program->isOpen($phase))
            ));
        });

        return in_array($phase, $open, true);
    }

    public static function flush(): void
    {
        Cache::forget('cycle.open_phases');
    }
}
