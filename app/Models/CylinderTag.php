<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CylinderTag extends Model
{
    /** @use HasFactory<\Database\Factories\CylinderTagFactory> */
    use HasFactory;

    protected $fillable = [
        'tag_number',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => \App\Enums\TagStatus::class,
        ];
    }

    /** @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\OrderLine, $this> */
    public function orderLines(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(OrderLine::class, 'cylinder_tag_id');
    }

    /** @param \Illuminate\Database\Eloquent\Builder<static> $query */
    public function scopeAvailable(\Illuminate\Database\Eloquent\Builder $query): void
    {
        $query->where('status', \App\Enums\TagStatus::Available);
    }
}
