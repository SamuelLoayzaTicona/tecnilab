<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ubicacion extends Model
{
    protected $table = 'ubicacion';
    protected $primaryKey = 'id_ubicacion';
    public $timestamps = false;
    
    protected $fillable = ['calle', 'zona', 'municipio', 'referencias'];
    
    // Relaciones
    public function negocios()
    {
        return $this->hasMany(Negocio::class, 'id_ubicacion', 'id_ubicacion');
    }
}