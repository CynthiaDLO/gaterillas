<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'provider',
        'provider_ref',
        'brand',
        'last4',
        'exp_month',
        'exp_year',
        'label',
        'is_default',
        'active',
    ];

    protected $casts = [
        'is_default' => 'boolean',
        'active' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function getDisplayNameAttribute(): string
    {
        if ($this->type === 'cash_pickup') return 'Efectivo al recoger';
        if ($this->type === 'card') {
            $brand = strtoupper($this->brand ?? 'TARJETA');
            $last4 = $this->last4 ?? '----';
            return "{$brand} •••• {$last4}";
        }
        if ($this->type === 'wallet') return 'Monedero';
        if ($this->type === 'transfer') return 'Transferencia';
        return ucfirst($this->type);
    }
}
