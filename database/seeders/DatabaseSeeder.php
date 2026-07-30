<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            EventTypeSeeder::class,
            DecorationSeeder::class,
            WilayaSeeder::class,
            DayAvailabilitySeeder::class,
            HeaderFooterSeeder::class,
            LanguageSeeder::class,
            GallerySeeder::class,
            HomeSectionSeeder::class,
        ]);
    }
}
