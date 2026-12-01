<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Matricula extends Model
{
    use HasFactory;

    protected $fillable = [
        'pessoa_id',
        'nome',
        'telefone',
        'curso_id',
        'data_inicio',
        'data_fim',
        'situacao',
        'data_resultado',
        'observacoes',
    ];

    protected $casts = [
        'data_inicio' => 'date',
        'data_fim' => 'date',
        'data_resultado' => 'date',
    ];

    public function pessoa()
    {
        return $this->belongsTo(Pessoa::class);
    }

    public function curso()
    {
        return $this->belongsTo(Curso::class);
    }

    public function frequencias()
    {
        return $this->hasMany(Frequencia::class);
    }

    public function recuperacoes()
    {
        return $this->hasMany(Recuperacao::class);
    }

    public function avaliacoes()
    {
        return $this->hasMany(AvaliacaoMatricula::class)
            ->with('professor')
            ->orderByDesc('data_avaliacao')
            ->orderByDesc('id');
    }

    /**
     * Retorna o nome do participante.
     */
    public function getNomeParticipanteAttribute()
    {
        return $this->nome
            ?: ($this->pessoa?->nome ?? 'Participante não identificado');
    }
}
