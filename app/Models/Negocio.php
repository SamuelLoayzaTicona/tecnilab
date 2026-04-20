<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Negocio extends Model
{
    protected $table = 'negocio';
    protected $primaryKey = 'id_negocio';
    public $timestamps = false;
    
    protected $fillable = ['nombre', 'telefono', 'direccion', 'latitud', 'longitud', 'horario_atencion', 'id_ubicacion', 'id_comerciante'];
    
    // Relaciones
    public function comerciante()
    {
        return $this->belongsTo(Comerciante::class, 'id_comerciante', 'id_comerciante');
    }
    
    public function ubicacion()
    {
        return $this->belongsTo(Ubicacion::class, 'id_ubicacion', 'id_ubicacion');
    }
    
    public function inventarios()
    {
        return $this->hasMany(Inventario::class, 'id_negocio', 'id_negocio');
    }
    
    public function productos()
    {
        return $this->belongsToMany(Producto::class, 'inventario', 'id_negocio', 'id_producto')
                    ->withPivot('precio', 'stock', 'fecha_actualizacion');
    }
    
    public function opiniones()
    {
        return $this->hasMany(Opinion::class, 'id_negocio', 'id_negocio');
    }
    
    public function administradores()
    {
        return $this->belongsToMany(Administrador::class, 'gestiona', 'id_negocio', 'id_administrador')
                    ->withPivot('fecha_asignacion');
    }
    
    public function usuariosGestionan()
    {
        return $this->belongsToMany(User::class, 'gestiona', 'id_negocio', 'id_usuario')
                    ->withPivot('tipo_gestion', 'fecha_asignacion');
    }
}