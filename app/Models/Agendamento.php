<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agendamento extends Model
{
 protected $fillable = [
        'cliente_id',
        'data',
        'hora',
        'tipo_treino',
        'status',
        'observacoes',
    ];

    protected $casts = [
        'data' => 'date',
    ];

    // Um agendamento pertence a um cliente
    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }
}
