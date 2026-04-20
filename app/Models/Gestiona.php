<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gestiona extends Model
{
    protected $table = 'gestiona';
    protected $primaryKey = 'id_gestion';
    public $timestamps = false;
    
    protected $fillable = ['id_usuario', 'id_negocio', 'tipo_gestion', 'fecha_asignacion'];
    
    protected $casts = [
        'fecha_asignacion' => 'datetime',
    ];
    
    // Relaciones
    public function usuario()
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id_usuario');
    }
    
    public function negocio()
    {
        return $this->belongsTo(Negocio::class, 'id_negocio', 'id_negocio');
    }
    
    // Scope para admins del sistema
    public function scopeAdminSistema($query)
    {
        return $query->where('tipo_gestion', 'admin_sistema');
    }
    
    // Scope para comerciantes
    public function scopeComerciantePropio($query)
    {
        return $query->where('tipo_gestion', 'comerciante_propio');
    }
}