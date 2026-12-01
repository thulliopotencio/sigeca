<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Atendimento extends Model
{
    use HasFactory;

    protected $fillable = [
        'familia_id',
        'pessoa_id',
        'data_atendimento',
        'tipo',
        'responsavel',
        'descricao',
        'encaminhamento',
        'observacoes',
    ];

    protected $casts = [
        'data_atendimento' => 'datetime',
    ];

    /**
     * Família relacionada ao atendimento.
     */
    public function familia()
    {
        return $this->belongsTo(Familia::class);
    }

    /**
     * Pessoa atendida, quando especificada.
     */
    public function pessoa()
    {
        return $this->belongsTo(Pessoa::class);
    }

    /**
     * Assistências registradas neste atendimento.
     */
    public function assistencias()
    {
        return $this->hasMany(AtendimentoAssistencia::class);
    }
}