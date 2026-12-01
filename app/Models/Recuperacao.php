<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recuperacao extends Model
{
    use HasFactory;

    protected $fillable = [
        'matricula_id',
        'aula_id',
        'faltas_zeradas',
        'data_recuperacao',
        'observacoes',
    ];

    protected $casts = [
        'data_recuperacao' => 'date',
        'faltas_zeradas' => 'integer',
    ];

    public function matricula()
    {
        return $this->belongsTo(Matricula::class);
    }

    public function aula()
    {
        return $this->belongsTo(Aula::class);
    }
}
