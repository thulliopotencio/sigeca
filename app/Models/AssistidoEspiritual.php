<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssistidoEspiritual extends Model
{
    use HasFactory;

    protected $table = 'assistidos_espirituais';

    protected $fillable = [
        'nome',
        'telefone',
        'data_nascimento',
        'observacoes',
    ];

    protected $casts = [
        'data_nascimento' => 'date',
    ];

    public function tratamentos()
    {
        return $this->hasMany(TratamentoEspiritual::class, 'assistido_id');
    }

    public function presencas()
    {
        return $this->hasMany(PresencaEspiritual::class, 'assistido_id');
    }
}