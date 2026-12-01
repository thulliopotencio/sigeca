<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Curso extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome',
        'ordem',
        'descricao',
        'responsavel',
        'data_inicio',
        'data_fim',
        'horario',
        'local',
        'situacao',
        'periodo',
        'observacoes',
    ];

    protected $casts = [
        'data_inicio' => 'date',
        'data_fim' => 'date',
    ];

    public function matriculas()
    {
        return $this->hasMany(Matricula::class);
    }

    public function aulas()
    {
        return $this->hasMany(Aula::class);
    }
}