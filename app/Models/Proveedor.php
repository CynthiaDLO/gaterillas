<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    protected $table = 'proveedores';

    protected $fillable = [
        'nombre',
        'razon_social',
        'rfc',
        'contacto',
        'email',
        'telefono',
        'whatsapp',
        'direccion',
        'ciudad',
        'estado',
        'codigo_postal',
        'condiciones_pago',
        'tiempo_entrega_dias',
        'calificacion',
        'activo',
        'notas'
    ];

    public function materiasPrimas()
    {
        return $this->hasMany(MateriaPrima::class, 'proveedor_id');
    }
}
