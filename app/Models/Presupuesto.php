<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Presupuesto extends Model
{
    use HasFactory;
    protected $table  = 'presupuestos';
    protected $primaryKey = 'id';
    protected $fillable = [
        'material_id',
        'mesada',
        'zocalo',
        'frente',
        'tipo_frente',
        'bacha',
        'colocacion',
        'extras',
        'precio_total_presos',
        'precio_total_dolar'
    ];

    public function materialPresupuesto() {
        return $this->belongsTo(Material::class, 'material_id');
    }
}
