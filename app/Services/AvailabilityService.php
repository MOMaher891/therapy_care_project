<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\DoctorAvailability;
use App\Models\DoctorTimeOff;
use Carbon\Carbon;
use Carbon\CarbonInterface;

class AvailabilityService
{
    /**
     * Get available appointment slots for a given date.
     *
     * @param CarbonInterface|string $date
     * @return array<int, array{start_time: string, end_time: string}>
     */
    public function getAvailableSlots(CarbonInterface|string $date): array
    {
        $targetDate = is_string($date) ? Carbon::parse($date) : $date->copy();
        $dateString = $targetDate->format('Y-m-d');
        $dayOfWeek = $targetDate->dayOfWeek; // 0 = Sunday, 1 = Monday, ..., 6 = Saturday

        // 1. Check for full-day or partial time-offs for the date
        $timeOffs = DoctorTimeOff::whereDate('date', $dateString)->get();

        // If there's a full-day time off (null start or end time), no slots available
        foreach ($timeOffs as $timeOff) {
            if ($timeOff->isFullDay()) {
                return [];
            }
        }

        // 2. Fetch active availabilities for this day of week
        $availabilities = DoctorAvailability::where('day_of_week', $dayOfWeek)
            ->where('is_active', true)
            ->orderBy('start_time')
            ->get();

        if ($availabilities->isEmpty()) {
            return [];
        }

        // 3. Fetch existing booked/pending appointments for this date
        $bookedAppointments = Appointment::whereDate('date', $dateString)
            ->whereIn('status', [Appointment::STATUS_PENDING, Appointment::STATUS_CONFIRMED])
            ->get();

        $availableSlots = [];
        $now = Carbon::now($targetDate->timezone);
        $isToday = $targetDate->isSameDay($now);

        foreach ($availabilities as $availability) {
            $sessionDuration = (int) ($availability->session_duration_minutes ?: 45);
            $breakDuration = (int) ($availability->break_duration_minutes ?: 0);

            $periodStart = Carbon::parse($dateString . ' ' . $availability->start_time, $targetDate->timezone);
            $periodEnd = Carbon::parse($dateString . ' ' . $availability->end_time, $targetDate->timezone);

            $currentSlotStart = $periodStart->copy();

            while ($currentSlotStart->copy()->addMinutes($sessionDuration)->lte($periodEnd)) {
                $currentSlotEnd = $currentSlotStart->copy()->addMinutes($sessionDuration);

                $slotStartStr = $currentSlotStart->format('H:i');
                $slotEndStr = $currentSlotEnd->format('H:i');

                // 4. If date is today, exclude slots that have already passed
                if ($isToday && $currentSlotStart->lte($now)) {
                    $currentSlotStart->addMinutes($sessionDuration + $breakDuration);
                    continue;
                }

                // 5. Exclude slot if overlapping with partial time-off
                $conflictsWithTimeOff = false;
                foreach ($timeOffs as $timeOff) {
                    $offStart = Carbon::parse($dateString . ' ' . $timeOff->start_time, $targetDate->timezone)->format('H:i');
                    $offEnd = Carbon::parse($dateString . ' ' . $timeOff->end_time, $targetDate->timezone)->format('H:i');

                    // Overlap logic: slotStart < offEnd && slotEnd > offStart
                    if ($slotStartStr < $offEnd && $slotEndStr > $offStart) {
                        $conflictsWithTimeOff = true;
                        break;
                    }
                }

                if ($conflictsWithTimeOff) {
                    $currentSlotStart->addMinutes($sessionDuration + $breakDuration);
                    continue;
                }

                // 6. Exclude slot if overlapping with booked appointments
                $conflictsWithAppointment = false;
                foreach ($bookedAppointments as $appointment) {
                    $appStart = Carbon::parse($dateString . ' ' . $appointment->start_time, $targetDate->timezone)->format('H:i');
                    $appEnd = Carbon::parse($dateString . ' ' . $appointment->end_time, $targetDate->timezone)->format('H:i');

                    // Overlap logic: slotStart < appEnd && slotEnd > appStart
                    if ($slotStartStr < $appEnd && $slotEndStr > $appStart) {
                        $conflictsWithAppointment = true;
                        break;
                    }
                }

                if ($conflictsWithAppointment) {
                    $currentSlotStart->addMinutes($sessionDuration + $breakDuration);
                    continue;
                }

                // Slot is valid and available
                $availableSlots[] = [
                    'start_time' => $slotStartStr,
                    'end_time' => $slotEndStr,
                ];

                $currentSlotStart->addMinutes($sessionDuration + $breakDuration);
            }
        }

        return $availableSlots;
    }
}
