<?php

namespace App\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int                                  $id
 * @property string                               $title
 * @property Carbon                               $time_from
 * @property Carbon                               $time_to
 * @property Carbon|null                          $created_at
 * @property Carbon|null                          $updated_at
 * @property-read Collection<int, ServiceVariant> $variants
 * @property-read int|null                        $variants_count
 * @method static Builder<static>|Service newModelQuery()
 * @method static Builder<static>|Service newQuery()
 * @method static Builder<static>|Service query()
 * @method static Builder<static>|Service whereCreatedAt($value)
 * @method static Builder<static>|Service whereId($value)
 * @method static Builder<static>|Service whereTimeFrom($value)
 * @method static Builder<static>|Service whereTimeTo($value)
 * @method static Builder<static>|Service whereTitle($value)
 * @method static Builder<static>|Service whereUpdatedAt($value)
 * @mixin Eloquent
 */
class Service extends Model
{
    protected $casts = [
        'time_from' => 'datetime:H:i',
        'time_to'   => 'datetime:H:i',
    ];

    public function variants(): HasMany
    {
        return $this->hasMany(ServiceVariant::class);
    }
}
