<?php

namespace Database\Seeders;

use App\Models\Decoration;
use App\Models\DecorationImage;
use App\Models\EventType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DecorationSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $decorations = [
            'wedding' => [
                [
                    'name' => 'ديكور كلاسيك فاخر',
                    'description' => 'ديكور كلاسيكي فاخر مع لمسات ذهبية وبيضاء',
                    'price' => 150000,
                    'images' => [
                        ['url' => 'https://images.unsplash.com/photo-1519741497674-611481863552?w=800', 'isPrimary' => true],
                        ['url' => 'https://images.unsplash.com/photo-1511795409834-ef04bbd61622?w=800', 'isPrimary' => false],
                    ],
                ],
                [
                    'name' => 'ديكور عصري أنيق',
                    'description' => 'ديكور عصري بألوان هادئة وتصميمات مبتكرة',
                    'price' => 200000,
                    'images' => [
                        ['url' => 'https://images.unsplash.com/photo-1465495976277-4387d4b0b4c6?w=800', 'isPrimary' => true],
                        ['url' => 'https://images.unsplash.com/photo-1510076857177-7470076d4098?w=800', 'isPrimary' => false],
                    ],
                ],
                [
                    'name' => 'ديكور زهري رومانسي',
                    'description' => 'ديكور مليء بالورود الطبيعية بألوان رومانسية',
                    'price' => 180000,
                    'images' => [
                        ['url' => 'https://images.unsplash.com/photo-1478146059778-4f4e3f1c6c9a?w=800', 'isPrimary' => true],
                        ['url' => 'https://images.unsplash.com/photo-1508615039623-a25605d2b022?w=800', 'isPrimary' => false],
                    ],
                ],
            ],
            'engagement' => [
                [
                    'name' => 'ديكور وردي',
                    'description' => 'ديكور باللون الوردي الناعم مع إضاءة دافئة',
                    'price' => 120000,
                    'images' => [
                        ['url' => 'https://images.unsplash.com/photo-1518893883800-45cd0954574b?w=800', 'isPrimary' => true],
                        ['url' => 'https://images.unsplash.com/photo-1518893883800-45cd0954574b?w=800', 'isPrimary' => false],
                    ],
                ],
                [
                    'name' => 'ديكور ذهبي',
                    'description' => 'ديكور فاخر باللون الذهبي مع لمسات أنيقة',
                    'price' => 150000,
                    'images' => [
                        ['url' => 'https://images.unsplash.com/photo-1518893883800-45cd0954574b?w=800', 'isPrimary' => true],
                        ['url' => 'https://images.unsplash.com/photo-1518893883800-45cd0954574b?w=800', 'isPrimary' => false],
                    ],
                ],
            ],
            'birthday' => [
                [
                    'name' => 'ديكور أطفال',
                    'description' => 'ديكور ممتع وملون مناسب لأعياد الأطفال',
                    'price' => 80000,
                    'images' => [
                        ['url' => 'https://images.unsplash.com/photo-1464349095431-e9a21285b5f3?w=800', 'isPrimary' => true],
                        ['url' => 'https://images.unsplash.com/photo-1574607383476-5178c8a5b6e1?w=800', 'isPrimary' => false],
                    ],
                ],
                [
                    'name' => 'ديكور كرتوني',
                    'description' => 'ديكور بشخصيات كرتونية محببة للأطفال',
                    'price' => 100000,
                    'images' => [
                        ['url' => 'https://images.unsplash.com/photo-1558618666-fcd25c85f82e?w=800', 'isPrimary' => true],
                        ['url' => 'https://images.unsplash.com/photo-1545696563-af8f6bd229e2?w=800', 'isPrimary' => false],
                    ],
                ],
            ],
            'graduation' => [
                [
                    'name' => 'ديكور أكاديمي',
                    'description' => 'ديكور رسمي بألوان أكاديمية ومنصة تكريم',
                    'price' => 100000,
                    'images' => [
                        ['url' => 'https://images.unsplash.com/photo-1523050854058-8df90110c7f1?w=800', 'isPrimary' => true],
                        ['url' => 'https://images.unsplash.com/photo-1587825140708-dfaf72ae4b04?w=800', 'isPrimary' => false],
                    ],
                ],
                [
                    'name' => 'ديكور عصري',
                    'description' => 'ديكور حديث بتصميمات عصرية مميزة',
                    'price' => 130000,
                    'images' => [
                        ['url' => 'https://images.unsplash.com/photo-1587825140708-dfaf72ae4b04?w=800', 'isPrimary' => true],
                        ['url' => 'https://images.unsplash.com/photo-1523050854058-8df90110c7f1?w=800', 'isPrimary' => false],
                    ],
                ],
            ],
            'special' => [
                [
                    'name' => 'ديكور VIP',
                    'description' => 'ديكور حصري لكبار الشخصيات بأعلى المواصفات',
                    'price' => 250000,
                    'images' => [
                        ['url' => 'https://images.unsplash.com/photo-1530103862676-de8c9debad1d?w=800', 'isPrimary' => true],
                        ['url' => 'https://images.unsplash.com/photo-1505236858219-8359eb29e329?w=800', 'isPrimary' => false],
                    ],
                ],
                [
                    'name' => 'ديكور فاخر',
                    'description' => 'ديكور فاخر بأفخم المواد والإضاءة',
                    'price' => 300000,
                    'images' => [
                        ['url' => 'https://images.unsplash.com/photo-1505236858219-8359eb29e329?w=800', 'isPrimary' => true],
                        ['url' => 'https://images.unsplash.com/photo-1530103862676-de8c9debad1d?w=800', 'isPrimary' => false],
                    ],
                ],
            ],
            'corporate' => [
                [
                    'name' => 'ديكور رسمي',
                    'description' => 'ديكور رسمي مناسب للمؤتمرات والاجتماعات',
                    'price' => 200000,
                    'images' => [
                        ['url' => 'https://images.unsplash.com/photo-1505373877841-8d25f7d46678?w=800', 'isPrimary' => true],
                        ['url' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=800', 'isPrimary' => false],
                    ],
                ],
                [
                    'name' => 'ديكور حديث',
                    'description' => 'ديكور حديث بتقنيات عرض متطورة',
                    'price' => 250000,
                    'images' => [
                        ['url' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=800', 'isPrimary' => true],
                        ['url' => 'https://images.unsplash.com/photo-1505373877841-8d25f7d46678?w=800', 'isPrimary' => false],
                    ],
                ],
            ],
        ];

        foreach ($decorations as $slug => $items) {
            $eventType = EventType::where('slug', $slug)->first();
            if (!$eventType) {
                continue;
            }

            foreach ($items as $index => $item) {
                $decoration = Decoration::firstOrCreate(
                    ['name' => $item['name'], 'event_type_id' => $eventType->id],
                    [
                        'description' => $item['description'],
                        'price' => $item['price'],
                        'category' => 'general',
                        'event_type_id' => $eventType->id,
                        'isActive' => true,
                        'sortOrder' => $index + 1,
                    ]
                );

                foreach ($item['images'] as $img) {
                    DecorationImage::firstOrCreate(
                        ['decoration_id' => $decoration->id, 'url' => $img['url']],
                        [
                            'decoration_id' => $decoration->id,
                            'url' => $img['url'],
                            'isPrimary' => $img['isPrimary'],
                        ]
                    );
                }
            }
        }
    }
}
