<?php

namespace Database\Seeders;

use App\Models\EventType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EventTypeSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $types = [
            [
                'nameAr' => 'العرس',
                'nameFr' => 'Mariage',
                'nameEn' => 'Wedding',
                'slug' => 'wedding',
                'icon' => '💍',
                'basePrice' => 500000,
                'isActive' => true,
                'sortOrder' => 1,
            ],
            [
                'nameAr' => 'الخطوبة',
                'nameFr' => 'Fiançailles',
                'nameEn' => 'Engagement',
                'slug' => 'engagement',
                'icon' => '💑',
                'basePrice' => 300000,
                'isActive' => true,
                'sortOrder' => 2,
            ],
            [
                'nameAr' => 'عيد الميلاد',
                'nameFr' => 'Anniversaire',
                'nameEn' => 'Birthday',
                'slug' => 'birthday',
                'icon' => '🎂',
                'basePrice' => 150000,
                'isActive' => true,
                'sortOrder' => 3,
            ],
            [
                'nameAr' => 'التخرج',
                'nameFr' => 'Diplomation',
                'nameEn' => 'Graduation',
                'slug' => 'graduation',
                'icon' => '🎓',
                'basePrice' => 200000,
                'isActive' => true,
                'sortOrder' => 4,
            ],
            [
                'nameAr' => 'المناسبات الخاصة',
                'nameFr' => 'Événements Spéciaux',
                'nameEn' => 'Special Events',
                'slug' => 'special',
                'icon' => '✨',
                'basePrice' => 400000,
                'isActive' => true,
                'sortOrder' => 5,
            ],
            [
                'nameAr' => 'الشركات',
                'nameFr' => 'Entreprise',
                'nameEn' => 'Corporate',
                'slug' => 'corporate',
                'icon' => '🏢',
                'basePrice' => 600000,
                'isActive' => true,
                'sortOrder' => 6,
            ],
        ];

        foreach ($types as $type) {
            EventType::firstOrCreate(
                ['slug' => $type['slug']],
                $type
            );
        }
    }
}
