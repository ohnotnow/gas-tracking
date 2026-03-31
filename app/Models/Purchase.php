<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    /** @use HasFactory<\Database\Factories\PurchaseFactory> */
    use HasFactory;

    protected $fillable = [
        'purchase_order_number',
        'received_at',
    ];

    protected function casts(): array
    {
        return [
            'received_at' => 'date',
        ];
    }

    /** @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\PurchaseLine, $this> */
    public function lines(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(PurchaseLine::class);
    }
}
