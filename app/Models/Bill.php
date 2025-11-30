<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Bill extends Model
{
    use  SoftDeletes;

    protected $fillable = [
        'invoice_number', 'order_id', 'bill_date', 'due_date', 'paid_date',
        'tax_rate', 'tax_value', 'discount_applied', 'total_amount',
        'payment_method', 'status', 'notes'
    ];

    protected $casts = [
        'bill_date' => 'datetime',
        'due_date' => 'datetime',
        'paid_date' => 'datetime',
        'tax_rate' => 'decimal:2',
        'tax_value' => 'decimal:2',
        'discount_applied' => 'decimal:2',
        'total_amount' => 'decimal:2'
    ];

    // Una factura pertenece a una orden
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
