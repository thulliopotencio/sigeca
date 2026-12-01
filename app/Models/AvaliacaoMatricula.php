<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

class AvaliacaoMatricula extends Model
{
    protected $table = 'avaliacoes_matriculas';

    protected $fillable = [
        'matricula_id',
        'user_id',
        'situacao',
        'justificativa',
        'data_avaliacao',
    ];

    protected $casts = [
        'data_avaliacao' => 'date',
    ];

    /**
     * Protege o histórico contra alterações e exclusões.
     */
    protected static function booted(): void
    {
        static::updating(function () {
            throw new LogicException(
                'Avaliações registradas não podem ser alteradas. Registre uma nova avaliação.'
            );
        });

        static::deleting(function () {
            throw new LogicException(
                'Avaliações registradas não podem ser excluídas.'
            );
        });
    }

    public function matricula(): BelongsTo
    {
        return $this->belongsTo(Matricula::class);
    }

    public function professor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
