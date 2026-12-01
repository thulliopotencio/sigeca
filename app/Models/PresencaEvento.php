<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PresencaEvento extends Model
{
    protected $table = 'presencas_evento';

    protected $fillable = [
        'evento_id',
        'pessoa_id',
        'familia_id',
        'presente',
        'kit_separado',
        'kit_entregue',
        'quantidade_kits',
        'registrado_em',
        'registrado_por',
    ];

    protected $casts = [
        'presente' => 'boolean',
        'kit_separado' => 'boolean',
        'kit_entregue' => 'boolean',
        'registrado_em' => 'datetime',
    ];

    public function evento(): BelongsTo
    {
        return $this->belongsTo(Evento::class);
    }

    public function pessoa(): BelongsTo
    {
        return $this->belongsTo(Pessoa::class);
    }

    public function familia(): BelongsTo
    {
        return $this->belongsTo(Familia::class);
    }

    public function registrador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registrado_por');
    }
}