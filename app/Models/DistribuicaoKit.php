<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DistribuicaoKit extends Model
{
    use HasFactory;

    protected $table = 'distribuicoes_kits';

    protected $fillable = [
        'kit_id',
        'pessoa_id',
        'familia_id',
        'quantidade',
        'data_distribuicao',
        'user_id',
        'observacao',
    ];

    protected $casts = [
        'quantidade' => 'integer',
        'data_distribuicao' => 'date',
    ];

    public function kit(): BelongsTo
    {
        return $this->belongsTo(Kit::class);
    }

    public function pessoa(): BelongsTo
    {
        return $this->belongsTo(Pessoa::class);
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
