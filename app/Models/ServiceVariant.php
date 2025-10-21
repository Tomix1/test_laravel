<?php

namespace App\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int                           $id
 * @property int                           $service_id
 * @property int                           $duration_in_minutes
 * @property float                         $price
 * @property Carbon|null                   $created_at
 * @property Carbon|null                   $updated_at
 * @property-read Collection<int, Booking> $bookings
 * @property-read int|null                 $bookings_count
 * @property-read Service                  $service
 * @method static Builder<static>|ServiceVariant newModelQuery()
 * @method static Builder<static>|ServiceVariant newQuery()
 * @method static Builder<static>|ServiceVariant query()
 * @method static Builder<static>|ServiceVariant whereCreatedAt($value)
 * @method static Builder<static>|ServiceVariant whereDurationInMinutes($value)
 * @method static Builder<static>|ServiceVariant whereId($value)
 * @method static Builder<static>|ServiceVariant wherePrice($value)
 * @method static Builder<static>|ServiceVariant whereServiceId($value)
 * @method static Builder<static>|ServiceVariant whereUpdatedAt($value)
 * @mixin Eloquent
 */
class ServiceVariant extends Model
{
    protected $casts = [
        'price' => 'float',
    ];

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
