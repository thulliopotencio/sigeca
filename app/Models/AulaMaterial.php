<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AulaMaterial extends Model
{
    use HasFactory;

    protected $table = 'aula_materiais';

    protected $fillable = [
        'aula_id',
        'arquivo_path',
        'nome_original',
        'ordem',
    ];

    public function aula(): BelongsTo
    {
        return $this->belongsTo(Aula::class);
    }
}