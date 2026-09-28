<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DoctorProfileSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        if ($users->isEmpty()) {
            return;
        }

        foreach ($users as $user) {
            $user->update([
                'name' => $user->name ?: 'أ/ شيماء سليم',
                'title' => $user->title ?: 'كاتبة ومعالجة نفسية',
                'specialty' => $user->specialty ?: 'متخصصة في الصحة النفسية وتعديل السلوك',
                'academic_degree' => $user->academic_degree ?: 'خريجة كلية الآداب - قسم علم النفس',
                'experience_years' => $user->experience_years ?: 5,
                'doctor_quote' => $user->doctor_quote ?: 'نؤمن بأن كل إنسان يمتلك القدرة على التعافي والتجاوز عندما تتوافر له البيئة الآمنة، والأدوات العلمية الدقيقة لفهم أفكاره ومشاعره دون خوف أو خجل.',
                'bio' => $user->bio ?: 'خريجة كلية الآداب قسم علم النفس، بخبرة تمتد لأكثر من خمس سنوات في مجال العلاج النفسي، والدعم الإكلينيكي والاستشارات الفردية والأسرية.',
                'avatar_url' => $user->avatar_url ?: 'doctor/avatars/doctor-shaimaa.jpg',
            'modalities' => [
                [
                    'title' => 'CBT العلاج المعرفي السلوكي',
                    'category' => 'علاج وتعديل الأفكار',
                    'icon' => '🧠',
                    'description' => 'تعديل الأفكار التلقائية غير المتزنة وعلاج القلق والمخاوف والوساوس.',
                ],
                [
                    'title' => 'EFT العلاج المتمركز حول المشاعر',
                    'category' => 'فردي • زواجي • أسري',
                    'icon' => '🤍',
                    'description' => 'دعم فردي، زواجي وأسري لتعزيز الروابط العاطفية والتواصل الصحي.',
                ],
                [
                    'title' => 'EMDR إزالة التحسس بحركات العين',
                    'category' => 'علاج الصدمات والذكريات المؤلمة',
                    'icon' => '👁️',
                    'description' => 'علاج الصدمات النفسية والذكريات المؤلمة واضطراب ما بعد الصدمة.',
                ],
            ],
            'books' => [
                [
                    'title' => 'كتاب «هِيَ مِن هُو»',
                    'subtitle' => 'توازن الأدوار • سر العلاقة الناجحة',
                    'description' => 'دليل نفسي متخصص لفهم التكامل الطبيعي بين الرجل والمرأة، وإعادة ترتيب الأدوار والمسؤوليات داخل العلاقة للوصول إلى شراكة حياة قائمة على المودة والاتزان.',
                    'cover_image' => 'books/covers/heya-men-howa.jpg',
                    'publisher' => 'دار ليان للنشر والتوزيع',
                    'availability' => 'متاح ورقي ورقمي',
                ],
                [
                    'title' => 'كتاب «فوبيا العلاقات»',
                    'subtitle' => 'التعافي من مخاوف الارتباط',
                    'description' => '«الخوف شبح ميصرفوش غير قلوب مُحبة، بتعرف تحب وتطمن» — رحلة علاجية لتفكيك عقدة الخوف من القرب، التعلق المرضي، واستعادة الثقة بالنفس والآخرين بعد الخذلان.',
                    'cover_image' => 'books/covers/phobia-alalaqat.jpg',
                    'publisher' => 'دار ليان للنشر والتوزيع',
                    'availability' => 'متاح ورقي ورقمي',
                ],
                [
                    'title' => 'رواية «امرأة أفسدها الحب»',
                    'subtitle' => 'رواية نفسية واجتماعية',
                    'description' => 'غوص أدبي ونفسي في كواليس المشاعر المعقدة، والتحولات التي تطرأ على النفس حينما تعيش تجارب حب غير متوازنة، وكيف يمكن للروح أن تنهض وتتعافى من جديد.',
                    'cover_image' => 'books/covers/imraah-afsadaha-alhub.jpg',
                    'publisher' => 'دار ليان للنشر والتوزيع',
                    'availability' => 'متاح ورقي ورقمي',
                ],
            ],
        ]);
        }
    }
}
