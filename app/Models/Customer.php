<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    /** @use HasFactory<\Database\Factories\CustomerFactory> */
    use HasFactory;

    protected $fillable = [
        'surname',
        'initial',
        'location',
        'source',
    ];

    protected function casts(): array
    {
        return [
            'source' => \App\Enums\CustomerSource::class,
        ];
    }

    /** @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Order, $this> */
    public function orders(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Order::class);
    }
}
