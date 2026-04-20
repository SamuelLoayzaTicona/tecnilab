<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promocion extends Model
{
    protected $table = 'promociones';
    protected $primaryKey = 'id_promocion';
    public $timestamps = false;
    
    protected $fillable = ['id_inventario', 'descuento', 'fecha_ini', 'fecha_fin'];
    
    protected $casts = [
        'fecha_ini' => 'date',
        'fecha_fin' => 'date',
    ];
    
    // Relaciones
    public function inventario()
    {
        return $this->belongsTo(Inventario::class, 'id_inventario', 'id_inventario');
    }
    
    // Scope para promociones activas
    public function scopeActivas($query)
    {
        return $query->where('fecha_ini', '<=', now())
                     ->where('fecha_fin', '>=', now());
    }
    
    // Verificar si está activa
    public function getIsActivaAttribute()
    {
        return $this->fecha_ini <= now() && $this->fecha_fin >= now();
    }
}