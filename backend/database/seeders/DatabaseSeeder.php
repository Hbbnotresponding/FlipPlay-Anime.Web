<?php

namespace Database\Seeders;

use App\Models\Media;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $catalog = [
            ['title' => 'Cyber Samurai 2077', 'release_year' => 2025, 'genre' => 'Sci-Fi, Action', 'episodes' => 12, 'aura' => 'High Energy', 'type' => 'anime'],
            ['title' => 'Shadow Monarch', 'release_year' => 2024, 'genre' => 'Fantasy, Adventure', 'episodes' => 24, 'aura' => 'Binge Mode', 'type' => 'manga'],
            ['title' => 'Tokyo Nights', 'release_year' => 2023, 'genre' => 'Romance, Drama', 'episodes' => 10, 'aura' => 'Melancholy', 'type' => 'drama'],
            ['title' => 'Re:Zero Kingdom', 'release_year' => 2025, 'genre' => 'Isekai, Magic', 'episodes' => 12, 'aura' => 'Binge Mode', 'type' => 'novel'],
        ];

        foreach ($catalog as $item) {
            Media::firstOrCreate(['title' => $item['title']], $item);
        }
    }
}
