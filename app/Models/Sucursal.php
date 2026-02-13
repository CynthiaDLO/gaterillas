<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sucursal extends Model
{
    protected $table = 'sucursales';
    protected $fillable = ['nombre', 'direccion', 'telefono', 'activo'];

    public function pedidos()
    {
        return $this->hasMany(Pedido::class);
    }
}
