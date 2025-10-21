<?php

namespace App\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int                 $id
 * @property int                 $service_variant_id
 * @property Carbon              $time_from
 * @property Carbon              $time_to
 * @property string              $client_name
 * @property string              $client_phone
 * @property Carbon|null         $created_at
 * @property Carbon|null         $updated_at
 * @property-read ServiceVariant $serviceVariant
 * @method static Builder<static>|Booking newModelQuery()
 * @method static Builder<static>|Booking newQuery()
 * @method static Builder<static>|Booking query()
 * @method static Builder<static>|Booking whereClientName($value)
 * @method static Builder<static>|Booking whereClientPhone($value)
 * @method static Builder<static>|Booking whereCreatedAt($value)
 * @method static Builder<static>|Booking whereId($value)
 * @method static Builder<static>|Booking whereServiceVariantId($value)
 * @method static Builder<static>|Booking whereTimeFrom($value)
 * @method static Builder<static>|Booking whereTimeTo($value)
 * @method static Builder<static>|Booking whereUpdatedAt($value)
 * @mixin Eloquent
 */
class Booking extends Model
{
    protected $casts = [
        'time_from' => 'datetime',
        'time_to'   => 'datetime',
    ];

    public function serviceVariant(): BelongsTo
    {
        return $this->belongsTo(ServiceVariant::class);
    }
}
