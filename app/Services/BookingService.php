<?php

namespace App\Services;

use App\Dto\Parameters\StoreBookingParameters;
use App\Models\Booking;
use App\Models\ServiceVariant;
use Exception;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class BookingService
{
    public function createBooking(StoreBookingParameters $parameters): Booking
    {
        return DB::transaction(function () use ($parameters) {
            $serviceVariant = ServiceVariant::findOrFail($parameters->serviceVariantId);

            $timeFrom = $parameters->date->copy()->setTimeFromTimeString($parameters->time);
            $timeTo   = $timeFrom->copy()->addMinutes($serviceVariant->duration_in_minutes);

            $isAvailable = $this->isTimeSlotAvailable(
                $parameters->serviceVariantId,
                $timeFrom,
                $timeTo
            );

            if (!$isAvailable) {
                throw new Exception('Это время уже занято. Пожалуйста, выберите другое время.');
            }

            $booking = new Booking();
            $booking->service_variant_id = $parameters->serviceVariantId;
            $booking->time_from          = $timeFrom;
            $booking->time_to            = $timeTo;
            $booking->client_name        = $parameters->clientName;
            $booking->client_phone       = $parameters->clientPhone;

            $booking->saveOrFail();

            return $booking;
        });
    }

    public function getAvailableSlots(int $serviceVariantId, \Carbon\Carbon $date): array
    {
        $serviceVariant = ServiceVariant::with('service')->findOrFail($serviceVariantId);
        $service        = $serviceVariant->service;

        if ($date->isPast() && !$date->isToday()) {
            return [];
        }

        $slots       = [];
        $currentTime = $date->copy()->setTimeFromTimeString($service->time_from);
        $endTime     = $date->copy()->setTimeFromTimeString($service->time_to);

        if ($date->isToday()) {
            $now = Carbon::now()->addMinutes(30);
            if ($currentTime->lt($now)) {
                $currentTime = $now->copy()->startOfMinute();
            }
        }

        $slotDuration = $serviceVariant->duration_in_minutes + 30;

        while ($currentTime->copy()->addMinutes($slotDuration) <= $endTime) {
            $slotStart = $currentTime->copy();
            $slotEnd   = $currentTime->copy()->addMinutes($serviceVariant->duration_in_minutes);

            $isAvailable = $this->isTimeSlotAvailable(
                $serviceVariant->id,
                $slotStart,
                $slotEnd
            );

            if ($isAvailable) {
                $slots[] = $slotStart->format('H:i');
            }

            $currentTime->addMinutes($slotDuration);
        }

        return $slots;
    }

    public function validateBookingTime(int $serviceVariantId, Carbon $date, string $time): bool
    {
        $serviceVariant = ServiceVariant::with('service')->findOrFail($serviceVariantId);
        $service        = $serviceVariant->service;

        $timeFrom = $date->copy()->setTimeFromTimeString($time);
        $timeTo   = $timeFrom->copy()->addMinutes($serviceVariant->duration_in_minutes);

        $workStart = $date->copy()->setTimeFromTimeString($service->time_from);
        $workEnd   = $date->copy()->setTimeFromTimeString($service->time_to);

        if ($timeFrom->lt($workStart) || $timeTo->gt($workEnd)) {
            return false;
        }

        if ($timeFrom->isPast()) {
            return false;
        }

        return true;
    }

    private function isTimeSlotAvailable(int $serviceVariantId, Carbon $timeFrom, Carbon $timeTo): bool
    {
        $existingBooking = DB::table('bookings')
                             ->where('service_variant_id', $serviceVariantId)
                             ->where(function ($query) use ($timeFrom, $timeTo) {
                                 $query->whereBetween('time_from', [$timeFrom, $timeTo])
                                       ->orWhereBetween('time_to', [$timeFrom, $timeTo])
                                       ->orWhere(function ($q) use ($timeFrom, $timeTo) {
                                           $q->where('time_from', '<=', $timeFrom)
                                             ->where('time_to', '>=', $timeTo);
                                       });
                             })
                             ->lockForUpdate()
                             ->exists();

        return !$existingBooking;
    }
}