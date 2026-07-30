<?php

namespace Database\Seeders;

use App\Models\FooterConfig;
use App\Models\HeaderConfig;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HeaderFooterSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        HeaderConfig::firstOrCreate(
            ['name' => 'الرئيسي'],
            [
                'name' => 'الرئيسي',
                'layout' => 'logo-left',
                'design' => json_encode(['backgroundColor' => '#ffffff', 'textColor' => '#333333']),
                'logo' => json_encode(['text' => 'BloomEvents', 'url' => null]),
                'menuItems' => json_encode([
                    ['label' => 'الرئيسية', 'url' => '/'],
                    ['label' => 'الخدمات', 'url' => '/#services'],
                    ['label' => 'حجز', 'url' => '/booking'],
                    ['label' => 'دخول', 'url' => '/login'],
                ]),
                'actions' => json_encode([
                    ['type' => 'login', 'label' => 'تسجيل الدخول', 'url' => '/login'],
                ]),
                'settings' => json_encode(['sticky' => true, 'transparent' => false]),
                'isActive' => true,
            ]
        );

        FooterConfig::firstOrCreate(
            ['name' => 'الرئيسي'],
            [
                'name' => 'الرئيسي',
                'design' => json_encode(['backgroundColor' => '#1a1a2e', 'textColor' => '#ffffff']),
                'columns' => json_encode([
                    [
                        'title' => 'BloomEvents',
                        'type' => 'about',
                        'content' => 'منصة متكاملة لتنظيم وحجز المناسبات في الجزائر. نوفر أفضل خدمات تنظيم الأعراس والحفلات.',
                    ],
                    [
                        'title' => 'روابط سريعة',
                        'type' => 'links',
                        'links' => [
                            ['label' => 'الرئيسية', 'url' => '/'],
                            ['label' => 'الخدمات', 'url' => '/#services'],
                            ['label' => 'حجز', 'url' => '/booking'],
                            ['label' => 'المعرض', 'url' => '/gallery'],
                            ['label' => 'اتصل بنا', 'url' => '/contact'],
                        ],
                    ],
                    [
                        'title' => 'معلومات الاتصال',
                        'type' => 'contact',
                        'info' => [
                            ['icon' => 'phone', 'text' => 'هاتف: 213 00 00 00 00+'],
                            ['icon' => 'email', 'text' => 'بريد: info@bloomevents.dz'],
                            ['icon' => 'address', 'text' => 'العنوان: الجزائر'],
                        ],
                    ],
                ]),
                'bottom' => json_encode(['text' => '© 2026 BloomEvents. جميع الحقوق محفوظة.']),
                'isActive' => true,
            ]
        );
    }
}
