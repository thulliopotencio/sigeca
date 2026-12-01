<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pessoa extends Model
{
    use HasFactory;

    protected $fillable = [
        'familia_id',
        'nome',
        'cpf',
        'rg',
        'data_nascimento',
        'sexo',
        'parentesco',
        'local_atendimento',
        'telefone',
        'email',
        'estado_civil',
        'escolaridade',
        'profissao',
        'renda',
        'observacoes',
    ];

    protected $casts = [
        'data_nascimento' => 'date',
        'renda' => 'decimal:2',
    ];

    public function familia()
    {
        return $this->belongsTo(Familia::class);
    }

    public function atendimentos()
    {
        return $this->hasMany(Atendimento::class);
    }

    public function matriculas()
    {
        return $this->hasMany(Matricula::class);
    }
}
