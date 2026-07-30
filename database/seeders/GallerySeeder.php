<?php

namespace Database\Seeders;

use App\Models\GalleryItem;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $items = [
            [
                'title' => 'حفل زفاف فاخر',
                'description' => 'أجواء رومانسية في حفل زفاف مع ديكور كلاسيكي فاخر',
                'imageUrl' => 'https://images.unsplash.com/photo-1519741497674-611481863552?w=800',
                'category' => 'wedding',
                'isPopular' => true,
            ],
            [
                'title' => 'حفل خطوبة أنيق',
                'description' => 'لحظات مميزة في حفل خطوبة بتصميم عصري',
                'imageUrl' => 'https://images.unsplash.com/photo-1518893883800-45cd0954574b?w=800',
                'category' => 'engagement',
                'isPopular' => true,
            ],
            [
                'title' => 'عيد ميلاد سعيد',
                'description' => 'احتفال بعيد الميلاد مع ديكور ممتع وملون',
                'imageUrl' => 'https://images.unsplash.com/photo-1464349095431-e9a21285b5f3?w=800',
                'category' => 'birthday',
                'isPopular' => false,
            ],
            [
                'title' => 'حفل تخرج',
                'description' => 'احتفال بالتخرج مع ديكور أكاديمي مميز',
                'imageUrl' => 'https://images.unsplash.com/photo-1523050854058-8df90110c7f1?w=800',
                'category' => 'graduation',
                'isPopular' => false,
            ],
            [
                'title' => 'مناسبة VIP',
                'description' => 'حفل خاص لكبار الشخصيات بأفخم الديكورات',
                'imageUrl' => 'https://images.unsplash.com/photo-1530103862676-de8c9debad1d?w=800',
                'category' => 'special',
                'isPopular' => true,
            ],
            [
                'title' => 'مؤتمر شركة',
                'description' => 'تنظيم مؤتمر رسمي مع أحدث التقنيات',
                'imageUrl' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=800',
                'category' => 'corporate',
                'isPopular' => false,
            ],
        ];

        foreach ($items as $item) {
            GalleryItem::firstOrCreate(
                ['imageUrl' => $item['imageUrl']],
                $item
            );
        }
    }
}
