<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMovement extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'quantity',
        'user_id',
        'type',
        'reason',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

        // Cantidad con signo: las salidas restan, las entradas suman y los ajustes ya traen su signo
    public function getSignedQuantityAttribute(): int
    {
        return $this->type === 'salida' ? -$this->quantity : $this->quantity;
    }
}
