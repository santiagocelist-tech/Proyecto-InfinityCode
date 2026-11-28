<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $table = 'producto';
    protected $primaryKey = 'id_producto';
    public $timestamps = false;

    protected $fillable = [
        'sku',
        'nombre',
        'descripcion',
        'precio_unitario',
        'stock_actual',
        'stock_minimo',
        'peso',
        'imagen_url',
        'id_categoria',
        'id_ubicacion',
        'id_medida'
    ];
}
