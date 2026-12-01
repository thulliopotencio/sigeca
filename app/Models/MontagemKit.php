<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MontagemKit extends Model
{
    use HasFactory;

    protected $table = 'montagens_kits';

    protected $fillable = [
        'kit_id',
        'movimentacao_id',
        'quantidade',
        'data_montagem',
        'user_id',
    ];

    protected $casts = [
        'quantidade' => 'integer',
        'data_montagem' => 'date',
    ];

    public function kit(): BelongsTo
    {
        return $this->belongsTo(Kit::class);
    }

    public function movimentacao(): BelongsTo
    {
        return $this->belongsTo(
            MovimentacaoEstoque::class,
            'movimentacao_id'
        );
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
