<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;


class User extends Authenticatable
{
    use HasFactory;
    
    protected $table = 'usuario';
    protected $primaryKey = 'id_usuario';
    public $timestamps = false;
    protected $authPasswordName = 'contrasena';
    
    protected $fillable = ['nombre', 'correo', 'contrasena', 'rol'];
    
    //protected $hidden = ['contrasena'];
    
    public function getAuthPassword()
    {
        return $this->contrasena;
    }
    
    public function getEmailAttribute()
    {
        return $this->correo;
    }
    
    // SOLO AGREGA ESTO - Lo demás no lo toques
    public function getAuthIdentifierName()
    {
        return 'correo';
    }
    
    // Relaciones (tus relaciones existentes)
    public function cliente()
    {
        return $this->hasOne(Cliente::class, 'id_usuario', 'id_usuario');
    }
    
    public function comerciante()
    {
        return $this->hasOne(Comerciante::class, 'id_usuario', 'id_usuario');
    }
    
    public function administrador()
    {
        return $this->hasOne(Administrador::class, 'id_usuario', 'id_usuario');
    }
    
    public function negociosGestionados()
    {
        return $this->belongsToMany(Negocio::class, 'gestiona', 'id_usuario', 'id_negocio')
                    ->withPivot('tipo_gestion', 'fecha_asignacion');
    }
    
    public function auditorias()
    {
        return $this->hasMany(Auditoria::class, 'id_usuario', 'id_usuario');
    }
}