<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use  SoftDeletes;

    protected $fillable = [
        'order_number', 'client_id', 'order_date', 'discount_amount',
        'tax_amount', 'shipping_cost', 'total_amount', 'status',
        'payment_status', 'estimated_delivery', 'actual_delivery',
        'tracking_number', 'notes'
    ];

    protected $casts = [
        'order_date' => 'datetime',
        'estimated_delivery' => 'datetime',
        'actual_delivery' => 'datetime',
        'discount_amount' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'shipping_cost' => 'decimal:2',
        'total_amount' => 'decimal:2'
    ];

    // Una orden pertenece a un cliente
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    // Una orden contiene muchos productos
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class)
            ->withPivot('quantity', 'unit_price', 'subtotal')
            ->withTimestamps();
    }

    // Una orden puede tener muchas facturas
    public function bills(): HasMany
    {
        return $this->hasMany(Bill::class);
    }
}
