<?php

namespace App\Livewire;

use App\Models\Appointment;
use App\Models\DoctorAvailability;
use App\Models\DoctorTimeOff;
use App\Models\Patient;
use App\Models\User;
use App\Services\AvailabilityService;
use Carbon\Carbon;
use Filament\Notifications\Notification;
use Livewire\Attributes\Rule;
use Livewire\Component;

class BookingComponent extends Component
{
    // Step state: 1 = Pick Date & Slot, 2 = Enter Details & Review, 3 = Confirmation Success
    public int $step = 1;

    // Calendar & Slot selection
    public string $currentMonth;
    public ?string $selectedDate = null;
    public ?array $selectedSlot = null; // ['start_time' => '10:00', 'end_time' => '10:45']

    // Patient Form Details
    #[Rule('required|string|min:3|max:100', as: 'الاسم ثلاثي')]
    public string $name = '';

    #[Rule('required|string|min:10|max:20', as: 'رقم الهاتف')]
    public string $phone = '';

    #[Rule('nullable|email|max:150', as: 'البريد الإلكتروني')]
    public ?string $email = null;

    #[Rule('required|string|in:individual,couples,child', as: 'نوع الجلسة')]
    public string $sessionType = 'individual';

    #[Rule('nullable|string|max:1000', as: 'الملاحظات')]
    public ?string $notes = null;

    // Success record
    public ?Appointment $createdAppointment = null;
    public bool $isSuccess = false;

    // "My Appointments" Phone Lookup drawer/modal
    public bool $showMyAppointments = false;
    public string $lookupPhone = '';
    public array $patientAppointments = [];
    public bool $searchedAppointments = false;

    public function mount(): void
    {
        $this->currentMonth = Carbon::now()->format('Y-m');
        $this->selectedDate = Carbon::today()->format('Y-m-d');
        
        // Find first available day if today is off
        $activeDays = DoctorAvailability::where('is_active', true)->pluck('day_of_week')->toArray();
        if (!in_array(Carbon::today()->dayOfWeek, $activeDays)) {
            for ($i = 1; $i <= 7; $i++) {
                $futureDate = Carbon::today()->addDays($i);
                if (in_array($futureDate->dayOfWeek, $activeDays)) {
                    $this->selectedDate = $futureDate->format('Y-m-d');
                    break;
                }
            }
        }
    }

    public function getSessionTypesProperty(): array
    {
        $doctor = User::where('is_admin', true)->first();
        $basePrice = (float) ($doctor?->session_price ?? 500);

        return [
            'individual' => [
                'title' => 'جلسة دعم نفسي فردي',
                'badge' => 'الأكثر طلباً',
                'duration' => '45 دقيقة',
                'price' => $basePrice,
                'currency' => 'ج.م',
                'description' => 'جلسة علاجية متخصصة ومريحة تركز على علاج القلق، التوتر، الاكتئاب، وتطوير الذات.',
                'icon' => 'user',
            ],
            'couples' => [
                'title' => 'استشارة زوجية وأسرية',
                'badge' => 'جلسة مطولة',
                'duration' => '60 دقيقة',
                'price' => round($basePrice * 1.5),
                'currency' => 'ج.م',
                'description' => 'جلسة إرشادية متقدمة لحل النزاعات، تحسين مهارات التواصل، وإعادة بناء التفاهم والشغف.',
                'icon' => 'heart',
            ],
            'child' => [
                'title' => 'دعم نفسي للأطفال والمراهقين',
                'badge' => 'رعاية خاصة',
                'duration' => '45 دقيقة',
                'price' => round($basePrice * 0.9),
                'currency' => 'ج.م',
                'description' => 'تقييم سلوكي ودعم نفسي للأبناء في بيئة مطمئنة تجمع بين اللعب التعبيري والاستماع.',
                'icon' => 'sparkles',
            ],
        ];
    }

    public function getSelectedSessionProperty(): array
    {
        return $this->sessionTypes[$this->sessionType] ?? $this->sessionTypes['individual'];
    }

    public function getCalendarDaysProperty(): array
    {
        $current = Carbon::parse($this->currentMonth . '-01');
        $daysInMonth = $current->daysInMonth;
        $startOfWeek = $current->copy()->startOfMonth()->dayOfWeek; // 0 = Sunday
        $todayStr = Carbon::today()->format('Y-m-d');

        $activeDayOfWeeks = DoctorAvailability::where('is_active', true)->pluck('day_of_week')->toArray();
        $fullDayOffs = DoctorTimeOff::whereNull('start_time')
            ->whereDate('date', '>=', $current->copy()->startOfMonth())
            ->whereDate('date', '<=', $current->copy()->endOfMonth())
            ->pluck('date')
            ->map(fn($d) => Carbon::parse($d)->format('Y-m-d'))
            ->toArray();

        $days = [];

        // Leading empty slots for calendar alignment (starting Sunday)
        for ($i = 0; $i < $startOfWeek; $i++) {
            $days[] = null;
        }

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $date = Carbon::parse($this->currentMonth . '-' . sprintf('%02d', $day));
            $dateStr = $date->format('Y-m-d');
            $isPast = $dateStr < $todayStr;
            $hasAvailability = in_array($date->dayOfWeek, $activeDayOfWeeks);
            $isTimeOff = in_array($dateStr, $fullDayOffs);

            $isAvailable = !$isPast && $hasAvailability && !$isTimeOff;

            $days[] = [
                'day' => $day,
                'date' => $dateStr,
                'day_name' => $date->locale('ar')->translatedFormat('D'),
                'is_today' => $dateStr === $todayStr,
                'is_available' => $isAvailable,
                'is_selected' => $dateStr === $this->selectedDate,
            ];
        }

        return $days;
    }

    public function getAvailableSlotsProperty(AvailabilityService $availabilityService): array
    {
        if (!$this->selectedDate) {
            return [];
        }

        return $availabilityService->getAvailableSlots($this->selectedDate);
    }

    public function nextMonth(): void
    {
        $this->currentMonth = Carbon::parse($this->currentMonth . '-01')->addMonth()->format('Y-m');
    }

    public function previousMonth(): void
    {
        $prev = Carbon::parse($this->currentMonth . '-01')->subMonth();
        if ($prev->format('Y-m') >= Carbon::today()->format('Y-m')) {
            $this->currentMonth = $prev->format('Y-m');
        }
    }

    public function selectDate(string $date): void
    {
        $this->selectedDate = $date;
        $this->selectedSlot = null;
    }

    public function selectSlot(string $startTime, string $endTime): void
    {
        $this->selectedSlot = [
            'start_time' => $startTime,
            'end_time' => $endTime,
        ];
    }

    public function selectSessionType(string $type): void
    {
        if (array_key_exists($type, $this->sessionTypes)) {
            $this->sessionType = $type;
        }
    }

    public function proceedToDetails(): void
    {
        if (!$this->selectedDate || !$this->selectedSlot) {
            $this->addError('slot_selection', 'يرجى اختيار اليوم والموعد المناسب أولاً للمتابعة.');
            return;
        }

        $this->resetErrorBag('slot_selection');
        $this->step = 2;
    }

    public function backToDateTime(): void
    {
        $this->step = 1;
    }

    public function submitBooking(AvailabilityService $availabilityService): void
    {
        $this->validate();

        if (!$this->selectedDate || !$this->selectedSlot) {
            $this->step = 1;
            $this->addError('slot_selection', 'انتهت صلاحية الموعد المختار، يرجى إعادة اختياره.');
            return;
        }

        // Re-validate that slot is still available (concurrency check)
        $currentSlots = $availabilityService->getAvailableSlots($this->selectedDate);
        $isSlotStillAvailable = false;
        foreach ($currentSlots as $slot) {
            if ($slot['start_time'] === $this->selectedSlot['start_time'] && $slot['end_time'] === $this->selectedSlot['end_time']) {
                $isSlotStillAvailable = true;
                break;
            }
        }

        if (!$isSlotStillAvailable) {
            $this->step = 1;
            $this->selectedSlot = null;
            $this->addError('slot_selection', 'عذراً! تم حجز هذا الموعد للتو من قبل شخص آخر، يرجى اختيار موعد آخر متاح.');
            return;
        }

        // 1. Find or create patient by phone number
        $patient = Patient::firstOrCreate(
            ['phone' => trim($this->phone)],
            [
                'name' => trim($this->name),
                'email' => $this->email ? trim($this->email) : null,
                'notes' => 'تم التسجيل عبر بوابة الحجز الإلكترونية.',
            ]
        );

        // Update name/email if patient exists and updated
        if ($patient->name !== $this->name || ($this->email && $patient->email !== $this->email)) {
            $patient->update([
                'name' => trim($this->name),
                'email' => $this->email ? trim($this->email) : $patient->email,
            ]);
        }

        $sessionInfo = $this->selectedSession;

        // 2. Create Appointment record
        $this->createdAppointment = Appointment::create([
            'patient_id' => $patient->id,
            'date' => $this->selectedDate,
            'start_time' => $this->selectedSlot['start_time'] . ':00',
            'end_time' => $this->selectedSlot['end_time'] . ':00',
            'status' => Appointment::STATUS_PENDING,
            'payment_status' => Appointment::PAYMENT_STATUS_UNPAID,
            'amount' => $sessionInfo['price'],
            'notes' => "نوع الجلسة: " . $sessionInfo['title'] . ($this->notes ? "\nملاحظات المريض: " . $this->notes : ""),
        ]);

        // 3. Send notification to admin users if available
        try {
            $admins = User::where('is_admin', true)->get();
            if ($admins->isNotEmpty()) {
                Notification::make()
                    ->title('حجز جديد قيد الانتظار!')
                    ->body("حجز جديد باسم: {$patient->name} بتاريخ {$this->selectedDate} الساعة {$this->selectedSlot['start_time']}")
                    ->icon('heroicon-o-calendar')
                    ->iconColor('primary')
                    ->sendToDatabase($admins);
            }
        } catch (\Throwable $e) {
            // notification error should not block booking completion
        }

        $this->isSuccess = true;
        $this->step = 3;
    }

    public function resetBooking(): void
    {
        $this->reset(['selectedSlot', 'name', 'phone', 'email', 'notes', 'isSuccess', 'createdAppointment']);
        $this->sessionType = 'individual';
        $this->step = 1;
    }

    public function openMyAppointments(): void
    {
        $this->showMyAppointments = true;
        $this->patientAppointments = [];
        $this->searchedAppointments = false;
    }

    public function closeMyAppointments(): void
    {
        $this->showMyAppointments = false;
    }

    public function searchAppointments(): void
    {
        $phone = trim($this->lookupPhone);
        if (empty($phone)) {
            $this->addError('lookupPhone', 'يرجى كتابة رقم الهاتف.');
            return;
        }

        $patient = Patient::where('phone', $phone)->first();
        if (!$patient) {
            $this->patientAppointments = [];
            $this->searchedAppointments = true;
            return;
        }

        $this->patientAppointments = $patient->appointments()
            ->orderBy('date', 'desc')
            ->orderBy('start_time', 'desc')
            ->get()
            ->toArray();

        $this->searchedAppointments = true;
    }

    public function render()
    {
        return view('livewire.booking-component', [
            'calendarDays' => $this->calendarDays,
            'availableSlots' => $this->availableSlots,
            'sessionTypes' => $this->sessionTypes,
            'selectedSession' => $this->selectedSession,
            'currentMonthLabel' => Carbon::parse($this->currentMonth . '-01')->locale('ar')->translatedFormat('F Y'),
        ]);
    }
}
