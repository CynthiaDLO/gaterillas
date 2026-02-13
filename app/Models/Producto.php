<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $fillable = [
        'nombre',
        'descripcion',
        'tipo',
        'imagen',
        'activo'
    ];

    public function variantes()
    {
        return $this->hasMany(ProductoVariante::class);
    }

    public function variantesActivas()
    {
        return $this->hasMany(ProductoVariante::class)->where('activo', true);
    }
}
