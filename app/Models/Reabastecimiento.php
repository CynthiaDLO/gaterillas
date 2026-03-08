<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reabastecimiento extends Model
{
    protected $table = 'reabastecimientos';

    protected $fillable = [
        'materia_prima_id',
        'proveedor_id',
        'admin_id',
        'cantidad_solicitada',
        'stock_antes',
        'stock_despues',
        'tipo_reabastecimiento',
        'motivo',
        'motivo_otro',
        'estado',
        'programado_para',
        'entregado_en',
        'nota'
    ];

    protected $casts = [
        'programado_para' => 'datetime',
        'entregado_en' => 'datetime',
    ];

    public function materiaPrima()
    {
        return $this->belongsTo(MateriaPrima::class, 'materia_prima_id');
    }

    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class, 'proveedor_id');
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function eventos()
    {
        return $this->hasMany(ReabastecimientoEvento::class, 'reabastecimiento_id')
            ->orderBy('created_at', 'asc');
    }
}
