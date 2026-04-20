<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comerciante extends Model
{
    protected $table = 'comerciante';
    protected $primaryKey = 'id_comerciante';
    public $timestamps = false;
    
    protected $fillable = ['id_usuario', 'nombre_tienda', 'telefono_contacto'];
    
    // Relaciones
    public function usuario()
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id_usuario');
    }
    
    public function negocios()
    {
        return $this->hasMany(Negocio::class, 'id_comerciante', 'id_comerciante');
    }
}