<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AtendimentoAssistencia extends Model
{
    use HasFactory;

    protected $table = 'atendimento_assistencias';

    protected $fillable = [
        'atendimento_id',
        'tipo',
    ];

    public function atendimento()
    {
        return $this->belongsTo(Atendimento::class);
    }
}