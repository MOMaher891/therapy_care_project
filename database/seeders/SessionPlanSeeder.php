<?php

namespace Database\Seeders;

use App\Models\SessionPlan;
use Illuminate\Database\Seeder;

class SessionPlanSeeder extends Seeder
{
    public function run(): void
    {
        if (SessionPlan::count() > 0) {
            return;
        }

        $plans = [
            [
                'name' => 'جلسة تقييم وكشف نفسي أولى',
                'price' => 700.00,
                'original_price' => 800.00,
                'duration_minutes' => 60,
                'sessions_count' => 1,
                'description' => 'جلسة استكشافية متكاملة للتشخيص الأولي، دراسة الحالة، وتحديد الخطة العلاجية المناسبة للمريض.',
                'features' => [
                    'تشخيص نفسي شامل ودراسة التاريخ المرضي',
                    'تحديد الخطة العلاجية والخطوات القادمة',
                    'روشتة طبية معتمدة عند الحاجة',
                ],
                'is_active' => true,
                'is_featured' => false,
                'sort_order' => 1,
            ],
            [
                'name' => 'جلسة علاج نفسي فردي (متابعة)',
                'price' => 500.00,
                'original_price' => null,
                'duration_minutes' => 45,
                'sessions_count' => 1,
                'description' => 'جلسة علاج معرفي سلوكي (CBT) فردية للتعامل مع القلق، الاكتئاب، والضغوط الحياتية.',
                'features' => [
                    'تطبيق تقنيات العلاج المعرفي السلوكي',
                    'متابعة التطور والواجبات العلاجية',
                    'دعم مستمر خلال الجلسة',
                ],
                'is_active' => true,
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'جلسة استشارة زوجية وأسرية',
                'price' => 800.00,
                'original_price' => 950.00,
                'duration_minutes' => 60,
                'sessions_count' => 1,
                'description' => 'جلسة متخصصة للزوجين أو أفراد الأسرة لحل النزاعات وتحسين التواصل وبناء بيئة أسرية متوازنة.',
                'features' => [
                    'حضور الطرفين معاً أو فردياً حسب الحالة',
                    'خطة تحسين التواصل وإدارة الضغوط الأسرية',
                    'تمارين عملية بين الجلسات',
                ],
                'is_active' => true,
                'is_featured' => false,
                'sort_order' => 3,
            ],
            [
                'name' => 'باقة الدعم النفسي الشهري (4 جلسات)',
                'price' => 1750.00,
                'original_price' => 2000.00,
                'duration_minutes' => 45,
                'sessions_count' => 4,
                'description' => 'باقة متكاملة بمعدل جلسة أسبوعية تتضمن متابعة دورية وخصم خاص للالتزام العلاجي.',
                'features' => [
                    '4 جلسات علاج نفسي فردي (45 دقيقة لكل جلسة)',
                    'أولوية حجز المواعيد في الأوقات المفضلة',
                    'متابعة هاتفية / واتساب أسبوعية لحالات الطوارئ',
                    'توفير 250 ج.م مقارنة بحجز الجلسات الفردية',
                ],
                'is_active' => true,
                'is_featured' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'باقة العلاج المكثف (8 جلسات)',
                'price' => 3200.00,
                'original_price' => 4000.00,
                'duration_minutes' => 45,
                'sessions_count' => 8,
                'description' => 'خطة علاجية ممتدة للحالات التي تحتاج تدخلاً علاجياً وسلوكياً عميقاً ومتابعة مستمرة.',
                'features' => [
                    '8 جلسات علاج نفسي مكثف ومتابعة متقدمة',
                    'تقرير تقييم دوري لنسبة التحسن والتعافي',
                    'مرونة كاملة في جدولة وتعديل المواعيد',
                    'توفير 800 ج.م (خصم 20%)',
                ],
                'is_active' => true,
                'is_featured' => false,
                'sort_order' => 5,
            ],
        ];

        foreach ($plans as $plan) {
            SessionPlan::create($plan);
        }
    }
}
