<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ItemKit extends Model
{
    use HasFactory;

    protected $table = 'itens_kit';

    protected $fillable = [
        'kit_id',
        'mantimento_id',
        'quantidade',
    ];

    protected $casts = [
        'quantidade' => 'decimal:3',
    ];

    public function kit(): BelongsTo
    {
        return $this->belongsTo(Kit::class, 'kit_id');
    }

    public function mantimento(): BelongsTo
    {
        return $this->belongsTo(Mantimento::class, 'mantimento_id');
    }
}
