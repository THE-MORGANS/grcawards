<?php

namespace App\Services;

use App\Models\AwardProgram;

class PhotoGalleries
{
    /** Every edition with photos, newest first, keyed by year. */
    public static function all(): array
    {
        $galleries = [];

        foreach (config('photo_galleries', []) as $year => $gallery) {
            $galleries[$year] = self::blank((string) $year, $gallery);
            foreach ($gallery['photos'] as $file => $alt) {
                $galleries[$year]['photos'][] = ['url' => asset("assets/images/galleries/{$gallery['folder']}/{$file}"), 'alt' => $alt];
            }
        }

        // Admin uploads live in the main database, whichever region a visitor has chosen.
        $programmes = !config('site.show_uploaded_photos') ? [] : AwardProgram::on('mysql')
            ->with(['gallery' => fn ($query) => $query->where('type', 'image')->orderBy('id')])
            ->whereHas('gallery', fn ($query) => $query->where('type', 'image'))
            ->get();

        foreach ($programmes as $programme) {
            $year = $programme->year;
            $galleries[$year] = $galleries[$year] ?? self::blank($year);
            foreach ($programme->gallery as $photo) {
                $galleries[$year]['photos'][] = [
                    'url' => $photo->path,
                    'alt' => "{$year} awards, photo " . (count($galleries[$year]['photos']) + 1),
                ];
            }
        }

        krsort($galleries);

        return $galleries;
    }

    private static function blank(string $year, array $gallery = []): array
    {
        return [
            'title' => $gallery['title'] ?? "{$year} awards",
            'text' => $gallery['text'] ?? "Photos from the {$year} GRC & Financial Crime Prevention Awards.",
            'photos' => [],
        ];
    }
}
