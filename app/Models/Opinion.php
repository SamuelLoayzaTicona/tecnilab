<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Opinion extends Model
{
    protected $table = 'opinion';
    protected $primaryKey = 'id_opinion';
    public $timestamps = false;
    
    protected $fillable = ['id_cliente', 'id_negocio', 'calificacion', 'comentario', 'fecha'];
    
    protected $casts = [
        'fecha' => 'date',
    ];
    
    // Relaciones
    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'id_cliente', 'id_cliente');
    }
    
    public function negocio()
    {
        return $this->belongsTo(Negocio::class, 'id_negocio', 'id_negocio');
    }
}