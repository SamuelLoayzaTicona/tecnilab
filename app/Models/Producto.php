<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $table = 'producto';
    protected $primaryKey = 'id_producto';
    public $timestamps = false;
    
    protected $fillable = ['nombre', 'marca', 'precio', 'descripcion', 'id_categoria'];
    
    // Relaciones
    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'id_categoria', 'id_categoria');
    }
    
    public function inventarios()
    {
        return $this->hasMany(Inventario::class, 'id_producto', 'id_producto');
    }
    
    public function negocios()
    {
        return $this->belongsToMany(Negocio::class, 'inventario', 'id_producto', 'id_negocio')
                    ->withPivot('precio', 'stock', 'fecha_actualizacion');
    }
    
    public function consultas()
    {
        return $this->hasMany(Consulta::class, 'id_producto', 'id_producto');
    }
}