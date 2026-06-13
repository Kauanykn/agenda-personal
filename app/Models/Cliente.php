<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $fillable = [
        'nome',
        'telefone',
        'observacoes',
    ];

    // Um cliente tem muitos agendamentos
    public function agendamentos()
    {
        return $this->hasMany(Agendamento::class);
    }
}
