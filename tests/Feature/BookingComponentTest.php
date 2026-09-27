<?php

namespace Tests\Feature;

use App\Livewire\BookingComponent;
use App\Models\Appointment;
use App\Models\DoctorAvailability;
use App\Models\DoctorTimeOff;
use App\Models\Patient;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class BookingComponentTest extends TestCase
{
    use RefreshDatabase;

    public function test_booking_page_renders_successfully(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSeeLivewire(BookingComponent::class);
    }

    public function test_can_select_date_and_slot_and_submit_appointment(): void
    {
        // 2026-10-04 is a Sunday (dayOfWeek = 0)
        $date = '2026-10-04';

        DoctorAvailability::create([
            'day_of_week' => 0, // Sunday
            'start_time' => '10:00:00',
            'end_time' => '12:00:00',
            'session_duration_minutes' => 45,
            'break_duration_minutes' => 15,
            'is_active' => true,
        ]);

        Livewire::test(BookingComponent::class)
            ->call('selectDate', $date)
            ->assertSet('selectedDate', $date)
            ->call('selectSlot', '10:00', '10:45')
            ->assertSet('selectedSlot', ['start_time' => '10:00', 'end_time' => '10:45'])
            ->call('proceedToDetails')
            ->assertSet('step', 2)
            ->set('name', 'سارة أحمد محمود')
            ->set('phone', '01012345678')
            ->set('email', 'sara@example.com')
            ->set('sessionType', 'individual')
            ->set('notes', 'استشارة بخصوص القلق والضغوط المهنية')
            ->call('submitBooking')
            ->assertSet('step', 3)
            ->assertSet('isSuccess', true)
            ->assertSee('تم استلام طلبك بنجاح');

        // Assert database records
        $this->assertDatabaseHas('patients', [
            'name' => 'سارة أحمد محمود',
            'phone' => '01012345678',
            'email' => 'sara@example.com',
        ]);

        $patient = Patient::where('phone', '01012345678')->first();

        $this->assertDatabaseHas('appointments', [
            'patient_id' => $patient->id,
            'date' => '2026-10-04',
            'start_time' => '10:00:00',
            'end_time' => '10:45:00',
            'status' => Appointment::STATUS_PENDING,
            'payment_status' => Appointment::PAYMENT_STATUS_UNPAID,
            'amount' => 500,
        ]);
    }

    public function test_validation_fails_if_required_fields_are_empty(): void
    {
        $date = '2026-10-04';

        DoctorAvailability::create([
            'day_of_week' => 0, // Sunday
            'start_time' => '10:00:00',
            'end_time' => '12:00:00',
            'session_duration_minutes' => 45,
            'break_duration_minutes' => 15,
            'is_active' => true,
        ]);

        Livewire::test(BookingComponent::class)
            ->call('selectDate', $date)
            ->call('selectSlot', '10:00', '10:45')
            ->set('step', 2)
            ->set('name', '')
            ->set('phone', '')
            ->call('submitBooking')
            ->assertHasErrors(['name', 'phone']);
    }

    public function test_can_search_my_appointments_by_phone(): void
    {
        $patient = Patient::create([
            'name' => 'محمد خالد',
            'phone' => '01122334455',
        ]);

        Appointment::create([
            'patient_id' => $patient->id,
            'date' => '2026-10-05',
            'start_time' => '11:00:00',
            'end_time' => '11:45:00',
            'status' => Appointment::STATUS_CONFIRMED,
            'payment_status' => Appointment::PAYMENT_STATUS_UNPAID,
            'amount' => 500,
        ]);

        Livewire::test(BookingComponent::class)
            ->call('openMyAppointments')
            ->assertSet('showMyAppointments', true)
            ->set('lookupPhone', '01122334455')
            ->call('searchAppointments')
            ->assertSet('searchedAppointments', true)
            ->assertCount('patientAppointments', 1)
            ->assertSee('مؤكد');
    }
}
