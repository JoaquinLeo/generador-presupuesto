<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Frente extends Model
{
    use HasFactory;

    protected $table  = 'frentes';
    protected $fillable = [
        'cantidad',
        'largo',
        'metro_lineal',
        'material_id',
        'presupuesto_id',
    ];
}
