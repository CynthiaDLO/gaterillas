<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    protected $fillable = [
        'user_id',
        'telefono',
        'direccion',
        'total',
        'propina',
        'estado',
        'prioridad',
        'tiempo_estimado_min',
        'metodo_pago',
        'sucursal',
        'sucursal_id',
        'navegador',
        'notas_internas',
        'completado_en',
    ];

    protected $casts = [
        'completado_en' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function sucursalRel()
    {
        return $this->belongsTo(\App\Models\Sucursal::class, 'sucursal_id');
    }

    public function sucursal()
    {
        return $this->belongsTo(Sucursal::class);
    }

    public function items()
    {
        return $this->hasMany(\App\Models\PedidoItem::class);
    }
}
