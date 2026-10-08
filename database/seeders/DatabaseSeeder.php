<?php

namespace Database\Seeders;

use App\Models\DoctorAvailability;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $hashedPassword = Hash::make('password');

        // Delete legacy/duplicate demo accounts if present
        DB::table('users')->where('email', 'admin@alrahman.com')->delete();

        $users = [
            [
                'name' => 'د. شيماء سليم',
                'title' => 'استشاري الطب النفسي وعلاج الإدمان',
                'specialty' => 'العلاج المعرفي السلوكي، القلق، الاكتئاب، والاستشارات النفسية',
                'academic_degree' => 'خريجة كلية الآداب - قسم علم النفس',
                'experience_years' => 5,
                'doctor_quote' => 'نؤمن بأن كل إنسان يمتلك القدرة على التعافي والتجاوز عندما تتوافر له البيئة الآمنة، والأدوات العلمية الدقيقة لفهم أفكاره ومشاعره دون خوف أو خجل.',
                'bio' => 'معالجة نفسية واستشارية متخصصة بخبرة تمتد لأكثر من 5 سنوات في مجال العلاج النفسي والدعم الإكلينيكي وعلاج اضطرابات القلق، الاكتئاب، وصدمات التعلق والطفولة وبناء التوازن النفسي والأسري.',
                'email' => 'doctor@therapycare.com',
                'phone' => '01011520950',
                'whatsapp' => '01011520950',
                'clinic_address' => 'الدقي - 15 شارع مصدق - الجيزة',
                'session_price' => 500.00,
                'social_facebook' => 'https://facebook.com',
                'social_instagram' => 'https://instagram.com',
                'social_linkedin' => 'https://linkedin.com',
                'role' => 'doctor',
                'is_active' => true,
                'password' => $hashedPassword,
                'is_admin' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'مدير النظام (Admin)',
                'title' => null,
                'specialty' => null,
                'academic_degree' => null,
                'experience_years' => null,
                'doctor_quote' => null,
                'bio' => null,
                'email' => 'admin@therapycare.com',
                'phone' => '01011520950',
                'whatsapp' => '01011520950',
                'role' => 'doctor',
                'is_active' => true,
                'password' => $hashedPassword,
                'is_admin' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'سارة أحمد (مساعد العيادة)',
                'title' => null,
                'specialty' => null,
                'academic_degree' => null,
                'experience_years' => null,
                'doctor_quote' => null,
                'bio' => null,
                'email' => 'assistant@therapycare.com',
                'phone' => '01011520950',
                'whatsapp' => '01011520950',
                'role' => 'assistant',
                'is_active' => true,
                'permissions' => json_encode(User::defaultAssistantPermissions()),
                'password' => $hashedPassword,
                'is_admin' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($users as $userData) {
            DB::table('users')->updateOrInsert(
                ['email' => $userData['email']],
                $userData
            );
        }

        // Call other seeders
        $this->call([
            SessionPlanSeeder::class,
            DoctorProfileSeeder::class,
        ]);

        // Default Working Availabilities (Sun to Thu: 10:00 AM - 06:00 PM)
        $workingDays = [0, 1, 2, 3, 4]; // Sunday to Thursday
        foreach ($workingDays as $day) {
            DoctorAvailability::firstOrCreate(
                [
                    'day_of_week' => $day,
                    'start_time' => '10:00:00',
                    'end_time' => '18:00:00',
                ],
                [
                    'session_duration_minutes' => 45,
                    'break_duration_minutes' => 15,
                    'is_active' => true,
                ]
            );
        }
    }
}
