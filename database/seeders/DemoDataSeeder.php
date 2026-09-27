<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\SessionPlan;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        if (Patient::count() > 0) {
            return;
        }

        $patientsData = [
            ['name' => 'أحمد محمود العوضي', 'phone' => '01012345678', 'email' => 'ahmed.awadi@example.com', 'gender' => 'male', 'date_of_birth' => '1992-05-14'],
            ['name' => 'سارة إبراهيم الشناوي', 'phone' => '01198765432', 'email' => 'sara.shenawy@example.com', 'gender' => 'female', 'date_of_birth' => '1996-08-22'],
            ['name' => 'كريم عبد الرحمن', 'phone' => '01234567890', 'email' => 'karim.abdo@example.com', 'gender' => 'male', 'date_of_birth' => '1988-11-03'],
            ['name' => 'نيرة حسن مصطفى', 'phone' => '01555443322', 'email' => 'nayera.hassan@example.com', 'gender' => 'female', 'date_of_birth' => '1999-01-30'],
            ['name' => 'طارق كمال الدين', 'phone' => '01066778899', 'email' => 'tarek.kamal@example.com', 'gender' => 'male', 'date_of_birth' => '1985-04-18'],
        ];

        $patients = [];
        foreach ($patientsData as $p) {
            $patients[] = Patient::create($p);
        }

        $plans = SessionPlan::all();
        $plan1 = $plans->where('id', 1)->first() ?? $plans->first(); // تقييم 700
        $plan2 = $plans->where('id', 2)->first() ?? $plans->first(); // علاج فردي 500
        $plan3 = $plans->where('id', 3)->first() ?? $plans->first(); // استشارة زوجية 800
        $plan4 = $plans->where('id', 4)->first() ?? $plans->first(); // باقة 4 جلسات 1750

        // Create appointments for this week and month
        $appointments = [
            [
                'patient_id' => $patients[0]->id,
                'session_plan_id' => $plan1->id,
                'date' => today()->subDays(6)->format('Y-m-d'),
                'start_time' => '14:00',
                'end_time' => '15:00',
                'status' => Appointment::STATUS_COMPLETED,
                'payment_status' => Appointment::PAYMENT_STATUS_PAID,
                'payment_method' => Appointment::PAYMENT_METHOD_CASH,
                'amount' => $plan1->price,
                'notes' => 'جلسة تقييم أولي للمريض مع وضع الخطة العلاجية.',
            ],
            [
                'patient_id' => $patients[1]->id,
                'session_plan_id' => $plan4->id,
                'date' => today()->subDays(4)->format('Y-m-d'),
                'start_time' => '16:00',
                'end_time' => '16:45',
                'status' => Appointment::STATUS_COMPLETED,
                'payment_status' => Appointment::PAYMENT_STATUS_PAID,
                'payment_method' => Appointment::PAYMENT_METHOD_VODAFONE_CASH,
                'amount' => $plan4->price,
                'notes' => 'سداد باقة الدعم النفسي الشهري 4 جلسات.',
            ],
            [
                'patient_id' => $patients[2]->id,
                'session_plan_id' => $plan2->id,
                'date' => today()->subDays(2)->format('Y-m-d'),
                'start_time' => '17:30',
                'end_time' => '18:15',
                'status' => Appointment::STATUS_COMPLETED,
                'payment_status' => Appointment::PAYMENT_STATUS_PAID,
                'payment_method' => Appointment::PAYMENT_METHOD_CARD,
                'amount' => $plan2->price,
                'notes' => 'جلسة علاج معرفي سلوكي.',
            ],
            [
                'patient_id' => $patients[3]->id,
                'session_plan_id' => $plan3->id,
                'date' => today()->format('Y-m-d'),
                'start_time' => '19:00',
                'end_time' => '20:00',
                'status' => Appointment::STATUS_CONFIRMED,
                'payment_status' => Appointment::PAYMENT_STATUS_UNPAID,
                'payment_method' => null,
                'amount' => $plan3->price,
                'notes' => 'جلسة استشارة أسرية لموعد اليوم.',
            ],
            [
                'patient_id' => $patients[4]->id,
                'session_plan_id' => $plan2->id,
                'date' => today()->addDays(2)->format('Y-m-d'),
                'start_time' => '15:00',
                'end_time' => '15:45',
                'status' => Appointment::STATUS_PENDING,
                'payment_status' => Appointment::PAYMENT_STATUS_UNPAID,
                'payment_method' => null,
                'amount' => $plan2->price,
                'notes' => 'حجز موعد قادم قيد التأكيد.',
            ],
        ];

        foreach ($appointments as $appt) {
            Appointment::create($appt);
        }
    }
}
