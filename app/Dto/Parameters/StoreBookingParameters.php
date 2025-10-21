<?php

namespace App\Dto\Parameters;

use App\Http\Requests\StoreBookingRequest;
use Illuminate\Support\Carbon;

class StoreBookingParameters
{
    public function __construct(
        public int $serviceVariantId,
        public Carbon $date,
        public Carbon $time,
        public string $clientName,
        public string $clientPhone
    ) {
    }

    public static function fromRequest(StoreBookingRequest $request): static
    {
        $data = $request->validated();

        return new static(
            serviceVariantId: $data['service_variant_id'],
            date: Carbon::parse($data['date']),
            time: Carbon::parse($data['time']),
            clientName: $data['client_name'],
            clientPhone: $data['client_phone']
        );
    }
}
