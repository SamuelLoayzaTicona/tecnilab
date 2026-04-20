<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table = 'cliente';
    protected $primaryKey = 'id_cliente';
    public $timestamps = false;
    
    protected $fillable = ['id_usuario', 'edad', 'genero', 'telefono'];
    
    // Relaciones
    public function usuario()
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id_usuario');
    }
    
    public function opiniones()
    {
        return $this->hasMany(Opinion::class, 'id_cliente', 'id_cliente');
    }
    
    public function consultas()
    {
        return $this->hasMany(Consulta::class, 'id_cliente', 'id_cliente');
    }
}