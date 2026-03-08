<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SolicitudProveedor extends Model
{
    protected $table = 'solicitudes_proveedor';

    protected $fillable = [
        'proveedor_id',
        'materia_prima_id',
        'cantidad_solicitada',
        'estado',
        'enviada_en',
        'simulacion_restock_en',
        'solicitado_por',
        'canal',
        'nota'
    ];

    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class);
    }
    public function materiaPrima()
    {
        return $this->belongsTo(MateriaPrima::class);
    }
    public function solicitadoPor()
    {
        return $this->belongsTo(User::class, 'solicitado_por');
    }
}
