<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mantimento extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome',
        'categoria',
        'unidade_medida',
        'descricao',
        'ativo',
    ];

    protected $casts = [
        'ativo' => 'boolean',
    ];

    public function itensMovimentacao(): HasMany
    {
        return $this->hasMany(
            ItemMovimentacaoEstoque::class,
            'mantimento_id'
        );
    }

    public function itensKit(): HasMany
    {
        return $this->hasMany(
            ItemKit::class,
            'mantimento_id'
        );
    }
}
