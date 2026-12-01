<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Familia extends Model
{
    use HasFactory;

    protected $fillable = [
        'responsavel',
        'cpf',
        'telefone',
        'whatsapp',
        'cep',
        'endereco',
        'numero',
        'bairro',
        'cidade',
        'uf',
        'situacao',
        'observacoes',
    ];

    public function pessoas()
    {
        return $this->hasMany(Pessoa::class);
    }

    public function atendimentos()
    {
        return $this->hasMany(Atendimento::class);
    }
}