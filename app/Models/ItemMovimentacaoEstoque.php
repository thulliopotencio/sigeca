<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ItemMovimentacaoEstoque extends Model
{
    use HasFactory;

    protected $table = 'itens_movimentacao_estoque';

    protected $fillable = [
        'movimentacao_id',
        'mantimento_id',
        'quantidade',
        'lote',
        'validade',
    ];

    protected $casts = [
        'quantidade' => 'decimal:3',
        'validade' => 'date',
    ];

    public function movimentacao(): BelongsTo
    {
        return $this->belongsTo(MovimentacaoEstoque::class, 'movimentacao_id');
    }

    public function mantimento(): BelongsTo
    {
        return $this->belongsTo(Mantimento::class);
    }
}
