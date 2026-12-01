<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SeparacaoKitEvento extends Model
{
    protected $table = 'separacoes_kits_evento';

    protected $fillable = [
        'evento_id',
        'kit_id',
        'quantidade_prevista',
        'quantidade_separada',
        'quantidade_entregue',
        'status',
        'separado_por',
        'separado_em',
    ];

    protected $casts = [
        'separado_em' => 'datetime',
    ];

    public function evento(): BelongsTo
    {
        return $this->belongsTo(Evento::class);
    }

    public function kit(): BelongsTo
    {
        return $this->belongsTo(Kit::class);
    }

    public function separador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'separado_por');
    }
}