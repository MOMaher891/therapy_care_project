<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\DoctorAvailability;
use App\Models\DoctorTimeOff;
use App\Models\Patient;
use App\Services\AvailabilityService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AvailabilityServiceTest extends TestCase
{
    use RefreshDatabase;

    protected AvailabilityService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new AvailabilityService();
    }

    public function test_can_get_available_slots_for_normal_working_day(): void
    {
        // Set a fixed date: 2026-10-04 is a Sunday (dayOfWeek = 0)
        $date = Carbon::parse('2026-10-04');

        // Create availability: Sunday 10:00 to 12:00 (45m session, 15m break)
        DoctorAvailability::create([
            'day_of_week' => 0, // Sunday
            'start_time' => '10:00:00',
            'end_time' => '12:00:00',
            'session_duration_minutes' => 45,
            'break_duration_minutes' => 15,
            'is_active' => true,
        ]);

        $slots = $this->service->getAvailableSlots($date);

        $this->assertCount(2, $slots);
        $this->assertEquals([
            ['start_time' => '10:00', 'end_time' => '10:45'],
            ['start_time' => '11:00', 'end_time' => '11:45'],
        ], $slots);
    }

    public function test_returns_empty_when_no_active_availability_for_the_day(): void
    {
        // 2026-10-05 is Monday (dayOfWeek = 1)
        $date = Carbon::parse('2026-10-05');

        // Availability created for Tuesday (dayOfWeek = 2) or inactive
        DoctorAvailability::create([
            'day_of_week' => 2,
            'start_time' => '10:00:00',
            'end_time' => '12:00:00',
            'session_duration_minutes' => 60,
            'break_duration_minutes' => 0,
            'is_active' => true,
        ]);

        DoctorAvailability::create([
            'day_of_week' => 1,
            'start_time' => '10:00:00',
            'end_time' => '12:00:00',
            'session_duration_minutes' => 60,
            'break_duration_minutes' => 0,
            'is_active' => false, // inactive
        ]);

        $slots = $this->service->getAvailableSlots($date);

        $this->assertEmpty($slots);
    }

    public function test_handles_multiple_working_periods_in_the_same_day(): void
    {
        // 2026-10-04 is Sunday (dayOfWeek = 0)
        $date = Carbon::parse('2026-10-04');

        // Morning Shift: 09:00 - 11:00 (60m session, 0m break) -> 2 slots
        DoctorAvailability::create([
            'day_of_week' => 0,
            'start_time' => '09:00:00',
            'end_time' => '11:00:00',
            'session_duration_minutes' => 60,
            'break_duration_minutes' => 0,
            'is_active' => true,
        ]);

        // Evening Shift: 17:00 - 19:00 (60m session, 0m break) -> 2 slots
        DoctorAvailability::create([
            'day_of_week' => 0,
            'start_time' => '17:00:00',
            'end_time' => '19:00:00',
            'session_duration_minutes' => 60,
            'break_duration_minutes' => 0,
            'is_active' => true,
        ]);

        $slots = $this->service->getAvailableSlots($date);

        $this->assertCount(4, $slots);
        $this->assertEquals([
            ['start_time' => '09:00', 'end_time' => '10:00'],
            ['start_time' => '10:00', 'end_time' => '11:00'],
            ['start_time' => '17:00', 'end_time' => '18:00'],
            ['start_time' => '18:00', 'end_time' => '19:00'],
        ], $slots);
    }

    public function test_excludes_slots_booked_with_pending_or_confirmed_status(): void
    {
        $date = Carbon::parse('2026-10-04');

        DoctorAvailability::create([
            'day_of_week' => 0,
            'start_time' => '09:00:00',
            'end_time' => '12:00:00',
            'session_duration_minutes' => 60,
            'break_duration_minutes' => 0,
            'is_active' => true,
        ]);

        $patient = Patient::create([
            'name' => 'Ahmed Ali',
            'phone' => '01012345678',
        ]);

        // Book 09:00 - 10:00 as pending
        Appointment::create([
            'patient_id' => $patient->id,
            'date' => '2026-10-04',
            'start_time' => '09:00:00',
            'end_time' => '10:00:00',
            'status' => Appointment::STATUS_PENDING,
        ]);

        // Book 10:00 - 11:00 as confirmed
        Appointment::create([
            'patient_id' => $patient->id,
            'date' => '2026-10-04',
            'start_time' => '10:00:00',
            'end_time' => '11:00:00',
            'status' => Appointment::STATUS_CONFIRMED,
        ]);

        // 11:00 - 12:00 is cancelled appointment, so it SHOULD be available
        Appointment::create([
            'patient_id' => $patient->id,
            'date' => '2026-10-04',
            'start_time' => '11:00:00',
            'end_time' => '12:00:00',
            'status' => Appointment::STATUS_CANCELLED,
        ]);

        $slots = $this->service->getAvailableSlots($date);

        $this->assertCount(1, $slots);
        $this->assertEquals([
            ['start_time' => '11:00', 'end_time' => '12:00'],
        ], $slots);
    }

    public function test_excludes_all_slots_if_full_day_time_off_exists(): void
    {
        $date = Carbon::parse('2026-10-04');

        DoctorAvailability::create([
            'day_of_week' => 0,
            'start_time' => '09:00:00',
            'end_time' => '13:00:00',
            'session_duration_minutes' => 60,
            'break_duration_minutes' => 0,
            'is_active' => true,
        ]);

        // Full day time-off (null start/end time)
        DoctorTimeOff::create([
            'date' => '2026-10-04',
            'start_time' => null,
            'end_time' => null,
            'reason' => 'Annual Vacation',
        ]);

        $slots = $this->service->getAvailableSlots($date);

        $this->assertEmpty($slots);
    }

    public function test_excludes_partial_time_off_overlapping_slots(): void
    {
        $date = Carbon::parse('2026-10-04');

        DoctorAvailability::create([
            'day_of_week' => 0,
            'start_time' => '09:00:00',
            'end_time' => '13:00:00',
            'session_duration_minutes' => 60,
            'break_duration_minutes' => 0,
            'is_active' => true,
        ]);

        // Partial time-off from 10:00 to 12:00
        DoctorTimeOff::create([
            'date' => '2026-10-04',
            'start_time' => '10:00:00',
            'end_time' => '12:00:00',
            'reason' => 'Doctor Seminar',
        ]);

        $slots = $this->service->getAvailableSlots($date);

        $this->assertCount(2, $slots);
        $this->assertEquals([
            ['start_time' => '09:00', 'end_time' => '10:00'],
            ['start_time' => '12:00', 'end_time' => '13:00'],
        ], $slots);
    }

    public function test_excludes_past_slots_if_querying_for_today(): void
    {
        // Fix "now" to Sunday at 10:30 AM
        $now = Carbon::parse('2026-10-04 10:30:00');
        Carbon::setTestNow($now);

        DoctorAvailability::create([
            'day_of_week' => 0, // Sunday
            'start_time' => '09:00:00',
            'end_time' => '13:00:00',
            'session_duration_minutes' => 60,
            'break_duration_minutes' => 0,
            'is_active' => true,
        ]);

        // Slots would normally be: 09:00-10:00, 10:00-11:00, 11:00-12:00, 12:00-13:00
        // At 10:30, slot 09:00-10:00 (passed) and 10:00-11:00 (started in past) should be excluded
        $slots = $this->service->getAvailableSlots('2026-10-04');

        $this->assertCount(2, $slots);
        $this->assertEquals([
            ['start_time' => '11:00', 'end_time' => '12:00'],
            ['start_time' => '12:00', 'end_time' => '13:00'],
        ], $slots);

        Carbon::setTestNow(); // reset
    }
}
