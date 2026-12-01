<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Frequencia extends Model
{
    use HasFactory;

    protected $fillable = [
        'aula_id',
        'matricula_id',
        'situacao',
        'observacoes',
    ];

    public function aula()
    {
        return $this->belongsTo(Aula::class);
    }

    public function matricula()
    {
        return $this->belongsTo(Matricula::class);
    }
}
