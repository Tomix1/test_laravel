<?php

namespace App\Http\Controllers;

use App\Dto\Parameters\StoreBookingParameters;
use App\Models\Service;
use App\Models\ServiceVariant;
use App\Services\BookingService;
use App\Http\Requests\GetAvailableSlotsRequest;
use App\Http\Requests\StoreBookingRequest;
use Exception;
use Illuminate\Http\JsonResponse;
use Inertia\Inertia;
use Inertia\Response;

class BookingController extends Controller
{
    public function __construct(private readonly BookingService $bookingService)
    {
    }

    public function index(): Response
    {
        $services = Service::with('variants')->get();

        return Inertia::render('Booking/Index', [
            'services' => $services->map(function ($service) {
                return [
                    'id'        => $service->id,
                    'title'     => $service->title,
                    'time_from' => $service->time_from,
                    'time_to'   => $service->time_to,
                    'variants'  => $service->variants->map(function (ServiceVariant $variant) {
                        return [
                            'id'                  => $variant->id,
                            'duration_in_minutes' => $variant->duration_in_minutes,
                            'price'               => $variant->price,
                        ];
                    }),
                ];
            }),
        ]);
    }

    public function getAvailableSlots(GetAvailableSlotsRequest $request): JsonResponse
    {
        $validated      = $request->validated();
        $serviceVariant = ServiceVariant::findOrFail($validated['service_variant_id']);

        $slots = $this->bookingService->getAvailableSlots($serviceVariant, $validated['date']);

        return response()->json(['slots' => $slots]);
    }

    public function store(StoreBookingRequest $request): JsonResponse
    {
        $parameters = StoreBookingParameters::fromRequest($request);

        if (!$this->bookingService->validateBookingTime(
            $parameters->serviceVariantId,
            $parameters->date,
            $parameters->time
        )) {
            return response()->json([
                'success' => false,
                'message' => 'Выбранное время недоступно для бронирования',
            ], 422);
        }

        try {
            $booking = $this->bookingService->createBooking($parameters);

            return response()->json([
                'success' => true,
                'booking' => $booking,
                'message' => 'Бронирование успешно создано!',
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}
