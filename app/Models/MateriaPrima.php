<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MateriaPrima extends Model
{
    protected $table = 'materias_primas';

    protected $fillable = [
        'nombre',
        'categoria',
        'unidad',
        'cantidad_actual',
        'minimo',
        'maximo',
        'costo_unitario',
        'ubicacion',
        'sku',
        'caducidad',
        'proveedor_id',
        'tipo_reabastecimiento',
        'activo',
        'descripcion'
    ];

    protected $casts = [
        'caducidad' => 'datetime',
    ];

    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class, 'proveedor_id');
    }
}
