<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventario extends Model
{
    protected $table = 'inventario';
    protected $primaryKey = 'id_inventario';
    public $timestamps = false;
    
    protected $fillable = ['id_producto', 'id_negocio', 'precio', 'stock', 'fecha_actualizacion'];
    
    protected $casts = [
        'fecha_actualizacion' => 'datetime',
    ];
    
    // Relaciones
    public function producto()
    {
        return $this->belongsTo(Producto::class, 'id_producto', 'id_producto');
    }
    
    public function negocio()
    {
        return $this->belongsTo(Negocio::class, 'id_negocio', 'id_negocio');
    }
    
    public function promociones()
    {
        return $this->hasMany(Promocion::class, 'id_inventario', 'id_inventario');
    }
    
    // Mutator para precio final con descuento
    public function getPrecioFinalAttribute()
    {
        $promocionActiva = $this->promociones()
            ->where('fecha_ini', '<=', now())
            ->where('fecha_fin', '>=', now())
            ->first();
            
        if ($promocionActiva) {
            return $this->precio - ($this->precio * $promocionActiva->descuento / 100);
        }
        
        return $this->precio;
    }
    
    public function getDisponibilidadAttribute()
    {
        return $this->stock > 0 ? 'Disponible' : 'Agotado';
    }
}