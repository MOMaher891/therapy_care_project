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
        // Clear and create exact accounts with single-hashed bcrypt password
        $hashedPassword = Hash::make('password');

        $users = [
            [
                'name' => 'د. محمد أحمد',
                'title' => 'استشاري الطب النفسي وعلاج الإدمان',
                'specialty' => 'العلاج المعرفي السلوكي، القلق، الاكتئاب، والاستشارات النفسية',
                'bio' => 'طبيب واستشاري متخصص في الطب النفسي والعلاج السلوكي بخبرة تزيد عن 12 عاماً في علاج اضطرابات المزاج، القلق، ونوبات الهلع وبناء التوازن النفسي.',
                'email' => 'doctor@therapycare.com',
                'phone' => '01012345678',
                'whatsapp' => '01012345678',
                'clinic_address' => 'الدقي - 15 شارع مصدق - الجيزة',
                'session_price' => 500.00,
                'social_facebook' => 'https://facebook.com',
                'social_instagram' => 'https://instagram.com',
                'social_linkedin' => 'https://linkedin.com',
                'password' => $hashedPassword,
                'is_admin' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'مدير النظام (Admin)',
                'email' => 'admin@therapycare.com',
                'password' => $hashedPassword,
                'is_admin' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'مدير النظام (Admin)',
                'email' => 'admin@alrahman.com',
                'role' => 'doctor',
                'is_active' => true,
                'password' => $hashedPassword,
                'is_admin' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'سارة أحمد (مساعد العيادة)',
                'email' => 'assistant@therapycare.com',
                'phone' => '01098765432',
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

        // 2. Default Working Availabilities (Sun to Thu: 10:00 AM - 06:00 PM)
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
