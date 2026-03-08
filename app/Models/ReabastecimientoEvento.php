<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReabastecimientoEvento extends Model
{
    protected $table = 'reabastecimiento_eventos';

    protected $fillable = [
        'reabastecimiento_id',
        'estado',
        'descripcion',
        'admin_id',
    ];

    public function reabastecimiento()
    {
        return $this->belongsTo(Reabastecimiento::class, 'reabastecimiento_id');
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
