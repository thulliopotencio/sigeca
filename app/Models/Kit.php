<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kit extends Model
{
    use HasFactory;

    protected $table = 'kits';

    protected $fillable = [
        'nome',
        'descricao',
        'ativo',
    ];

    protected $casts = [
        'ativo' => 'boolean',
    ];

    public function itens(): HasMany
    {
        return $this->hasMany(ItemKit::class, 'kit_id');
    }

    public function montagens(): HasMany
    {
        return $this->hasMany(MontagemKit::class, 'kit_id');
    }

    public function distribuicoes(): HasMany
    {
        return $this->hasMany(DistribuicaoKit::class, 'kit_id');
    }
}
