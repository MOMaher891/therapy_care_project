<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DoctorProfileSeeder extends Seeder
{
    public function run(): void
    {
        $doctor = User::where('email', 'doctor@therapycare.com')->first();
        if (! $doctor) {
            $doctor = User::where('role', User::ROLE_DOCTOR)->first();
        }

        if ($doctor) {
            $doctor->update([
                'name' => 'د. شيماء سليم',
                'title' => 'استشاري الطب النفسي وعلاج الإدمان',
                'specialty' => 'العلاج المعرفي السلوكي، القلق، الاكتئاب، والاستشارات النفسية',
                'academic_degree' => 'خريجة كلية الآداب - قسم علم النفس',
                'experience_years' => 5,
                'doctor_quote' => 'نؤمن بأن كل إنسان يمتلك القدرة على التعافي والتجاوز عندما تتوافر له البيئة الآمنة، والأدوات العلمية الدقيقة لفهم أفكاره ومشاعره دون خوف أو خجل.',
                'bio' => 'معالجة نفسية واستشارية متخصصة بخبرة تمتد لأكثر من 5 سنوات في مجال العلاج النفسي والدعم الإكلينيكي وعلاج اضطرابات القلق، الاكتئاب، وصدمات التعلق والطفولة وبناء التوازن النفسي والأسري.',
                'avatar_url' => 'doctor/avatars/01M3N38S6MD77Q0QE91D6NPCFH.jpg',
                'phone' => '01011520950',
                'whatsapp' => '01011520950',
                'clinic_address' => 'الدقي - 15 شارع مصدق - الجيزة',
                'social_facebook' => 'https://facebook.com',
                'social_instagram' => 'https://instagram.com',
                'social_linkedin' => 'https://linkedin.com',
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
