<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Administrador extends Model
{
    protected $table = 'administrador';
    protected $primaryKey = 'id_administrador';
    public $timestamps = false;
    
    protected $fillable = ['id_usuario', 'rol', 'nivel_acceso'];
    
    // Relaciones
    public function usuario()
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id_usuario');
    }
    
    public function negociosGestionados()
    {
        return $this->belongsToMany(Negocio::class, 'gestiona', 'id_administrador', 'id_negocio')
                    ->withPivot('fecha_asignacion');
    }
}