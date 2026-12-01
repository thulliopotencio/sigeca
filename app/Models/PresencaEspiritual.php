<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PresencaEspiritual extends Model
{
    use HasFactory;

    protected $table = 'presencas_espirituais';

    protected $fillable = [
        'tratamento_id',
        'assistido_id',
        'data_presenca',
        'tipo',
        'ordem_quarta',
        'status',
    ];

    protected $casts = [
        'data_presenca' => 'date',
    ];

    public function tratamento()
    {
        return $this->belongsTo(TratamentoEspiritual::class, 'tratamento_id');
    }

    public function assistido()
    {
        return $this->belongsTo(AssistidoEspiritual::class, 'assistido_id');
    }
}