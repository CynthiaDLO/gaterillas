<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromoLog extends Model
{
    protected $fillable = [
        'vendedor_id',
        'cliente_id',
        'canal',
        'asunto',
        'mensaje',
        'opened_at',
    ];
}
