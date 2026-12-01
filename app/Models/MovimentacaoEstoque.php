<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MovimentacaoEstoque extends Model
{
    use HasFactory;

    protected $table = 'movimentacoes_estoque';

    protected $fillable = [
        'tipo',
        'data_movimentacao',
        'familia_id',
        'user_id',
        'observacao',
    ];

    protected $casts = [
        'data_movimentacao' => 'date',
    ];

    public function itens(): HasMany
    {
        return $this->hasMany(ItemMovimentacaoEstoque::class, 'movimentacao_id');
    }

    public function familia(): BelongsTo
    {
        return $this->belongsTo(Familia::class);
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
