<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Client extends Model
{
    use  SoftDeletes;

    protected $fillable = [
        'document_type', 'document_number', 'name', 'email', 'phone',
        'phone_secondary', 'email_secondary', 'address', 'city',
        'birth_date', 'gender', 'credit_limit', 'notes', 'is_active'
    ];

    protected $casts = [
        'birth_date' => 'date',
        'credit_limit' => 'decimal:2',
        'is_active' => 'boolean'
    ];

    // Un cliente tiene muchas órdenes
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
