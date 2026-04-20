<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Consulta extends Model
{
    protected $table = 'consulta';
    protected $primaryKey = 'id_consulta';
    public $timestamps = false;
    
    protected $fillable = ['id_cliente', 'id_producto', 'opcion', 'fecha_consulta'];
    
    protected $casts = [
        'fecha_consulta' => 'datetime',
    ];
    
    // Relaciones
    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'id_cliente', 'id_cliente');
    }
    
    public function producto()
    {
        return $this->belongsTo(Producto::class, 'id_producto', 'id_producto');
    }
}