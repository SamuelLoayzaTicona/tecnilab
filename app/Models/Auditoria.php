<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Auditoria extends Model
{
    protected $table = 'auditoria';
    protected $primaryKey = 'id_auditoria';
    public $timestamps = false;
    
    protected $fillable = ['id_usuario', 'accion', 'tabla_afectada', 'registro_id', 'valor_anterior', 'valor_nuevo', 'ip_address', 'fecha'];
    
    protected $casts = [
        'fecha' => 'datetime',
    ];
    
    // Relaciones
    public function usuario()
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id_usuario');
    }
    
    // Scope por tabla afectada
    public function scopePorTabla($query, $tabla)
    {
        return $query->where('tabla_afectada', $tabla);
    }
    
    // Scope por acción
    public function scopePorAccion($query, $accion)
    {
        return $query->where('accion', $accion);
    }
    
    // Scope por usuario
    public function scopePorUsuario($query, $usuarioId)
    {
        return $query->where('id_usuario', $usuarioId);
    }
    
    // Scope por fecha
    public function scopePorFecha($query, $fecha)
    {
        return $query->whereDate('fecha', $fecha);
    }
    
    // Obtener descripción legible
    public function getDescripcionLegibleAttribute()
    {
        return "{$this->accion} en {$this->tabla_afectada} (ID: {$this->registro_id}) - {$this->fecha->format('d/m/Y H:i:s')}";
    }
}