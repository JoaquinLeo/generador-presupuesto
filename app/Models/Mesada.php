<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mesada extends Model
{
    use HasFactory;

    protected $table  = 'mesadas';
    protected $fillable = [
        'cantidad',
        'largo',
        'ancho',
        'total_mc',
        'material_id',
        'presupuesto_id',
    ];
}
