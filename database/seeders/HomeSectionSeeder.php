<?php

namespace Database\Seeders;

use App\Models\HomeSection;
use Illuminate\Database\Seeder;

class HomeSectionSeeder extends Seeder
{
    public function run(): void
    {
        $sections = [
            [
                'section_key' => 'hero',
                'title' => 'نصنع <span class="gold-text-gradient">الجمال</span><br>لمناسبتك',
                'subtitle' => '— ديكور الأفراح والمناسبات في الجزائر —',
                'content' => 'نقدم أفخم ديكورات الأفراح والمناسبات في الجزائر. من الزفاف إلى الخطوبة والتخرج — نصنع لحظاتك السعيدة بلمسة من الأناقة.',
                'button_text' => 'احجز ديكورك الآن',
                'button_url' => '/booking',
                'image' => null,
                'settings' => json_encode(['overlay_opacity' => 0.5, 'background_color' => '#1a1a2e']),
                'sort_order' => 1,
            ],
            [
                'section_key' => 'services',
                'title' => 'خدماتنا',
                'subtitle' => 'نقدم مجموعة متكاملة من خدمات تنظيم الحفلات والمناسبات',
                'sort_order' => 2,
            ],
            [
                'section_key' => 'about',
                'title' => 'شغف بالفن والتصميم<br>من الجزائر',
                'subtitle' => '— من نحن —',
                'content' => "انطلقنا في رحلة تقديم أفضل خدمات الديكور في الجزائر. ما بدأ كشغف بالفن والتصميم تحول إلى علامة متخصصة في تنظيم وتزيين الأفراح والمناسبات.\nنؤمن أن كل مناسبة تستحق لمسة جمالية فريدة. نعمل مع أفضل المصممين لنقدم لكم ديكورات عصرية بأناقة جزائرية أصيلة.",
                'additional_images' => [
                    ['icon' => '✦', 'title' => 'تصاميم حصرية', 'desc' => 'كل تصميم فريد من نوعه'],
                    ['icon' => '✦', 'title' => 'فريق محترف', 'desc' => 'أفضل المصممين في الجزائر'],
                    ['icon' => '✦', 'title' => 'أسعار منافسة', 'desc' => 'جودة عالية بسعر مناسب'],
                    ['icon' => '✦', 'title' => 'توصيل للولاية', 'desc' => 'نغطي جميع ولايات الجزائر'],
                ],
                'sort_order' => 3,
            ],
            [
                'section_key' => 'process',
                'title' => 'من الحجز إلى التنفيذ',
                'subtitle' => '— خطوات العمل —',
                'content' => 'نعمل معك خطوة بخطوة لتحقيق ديكور أحلامك',
                'additional_images' => [
                    ['number' => 1, 'title' => 'اختر ولايتك', 'desc' => 'اختر الولاية التي تريد تنظيم المناسبة فيها'],
                    ['number' => 2, 'title' => 'اختر الديكور', 'desc' => 'اختر نوع المناسبة والديكور المناسب لك'],
                    ['number' => 3, 'title' => 'اختر التاريخ', 'desc' => 'اختر تاريخ المناسبة المتاح وتحقق من توفره'],
                    ['number' => 4, 'title' => 'تواصل معنا', 'desc' => 'نحن نتواصل معك على إنستقرام لتأكيد التفاصيل'],
                ],
                'sort_order' => 4,
            ],
            [
                'section_key' => 'testimonials',
                'title' => 'ماذا قالوا عنا',
                'subtitle' => '— آراء العملاء —',
                'additional_images' => [
                    ['name' => 'سارة', 'text' => 'ديكور رائع وأنيق. كل الضيوف انبهرت بالجمال والذوق العالي. شكراً BloomEvents!', 'rating' => 5],
                    ['name' => 'أمينة', 'text' => 'تعاملت معاهم في حفل خطوبتي وكان الأداء احترافي جداً. أنصح الجميع.', 'rating' => 5],
                    ['name' => 'كريم', 'text' => 'أفضل منظم ديكور في الجزائر. العروض والأسعار مناسبة والنتيجة رائعة.', 'rating' => 5],
                    ['name' => 'نورة', 'text' => 'صراحة شيء خرافي. الديكور كان أحلى مما توقعت. ألف شكراً.', 'rating' => 5],
                ],
                'sort_order' => 5,
            ],
            [
                'section_key' => 'cta',
                'title' => 'احجز ديكور أحلامك اليوم',
                'subtitle' => '— لنبدأ —',
                'content' => 'دعنا نحول مناسبتك القادمة إلى ذكرى لا تُنسى. تواصل معنا على إنستقرام أو احجز مباشرة.',
                'button_text' => 'احجز الآن',
                'button_url' => '/booking',
                'sort_order' => 6,
            ],
        ];

        foreach ($sections as $section) {
            HomeSection::updateOrCreate(
                ['section_key' => $section['section_key']],
                $section
            );
        }
    }
}
