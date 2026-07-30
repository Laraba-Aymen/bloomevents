<?php

namespace Database\Seeders;

use App\Models\Language;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LanguageSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $languages = [
            [
                'code' => 'ar',
                'name' => 'Arabic',
                'nativeName' => 'العربية',
                'isRtl' => true,
                'isActive' => true,
                'isDefault' => true,
            ],
            [
                'code' => 'fr',
                'name' => 'French',
                'nativeName' => 'Français',
                'isRtl' => false,
                'isActive' => true,
                'isDefault' => false,
            ],
            [
                'code' => 'en',
                'name' => 'English',
                'nativeName' => 'English',
                'isRtl' => false,
                'isActive' => true,
                'isDefault' => false,
            ],
        ];

        foreach ($languages as $lang) {
            Language::firstOrCreate(
                ['code' => $lang['code']],
                $lang
            );
        }
    }
}
