<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderLine extends Model
{
    /** @use HasFactory<\Database\Factories\OrderLineFactory> */
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'cylinder_tag_id',
        'unit_price',
        'quantity',
        'returned_at',
    ];

    protected function casts(): array
    {
        return [
            'unit_price' => 'decimal:2',
            'returned_at' => 'datetime',
        ];
    }

    /** @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Order, $this> */
    public function order(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /** @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Product, $this> */
    public function product(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /** @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\CylinderTag, $this> */
    public function cylinderTag(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(CylinderTag::class);
    }

    /** @param \Illuminate\Database\Eloquent\Builder<static> $query */
    public function scopeOutstanding(\Illuminate\Database\Eloquent\Builder $query): void
    {
        $query->whereNull('returned_at')
            ->whereNotNull('cylinder_tag_id');
    }

    public function markAsReturned(): void
    {
        $this->update(['returned_at' => now()]);

        if ($this->cylinder_tag_id) {
            $this->cylinderTag->update(['status' => \App\Enums\TagStatus::Available]);
        }
    }

    public function markAsDisposed(): void
    {
        $this->update(['returned_at' => now()]);

        if ($this->cylinder_tag_id) {
            $this->cylinderTag->update(['status' => \App\Enums\TagStatus::Retired]);
        }
    }
}
