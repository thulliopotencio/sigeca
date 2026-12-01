<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TratamentoEspiritual extends Model
{
    use HasFactory;

    protected $table = 'tratamentos_espirituais';

    protected $fillable = [
        'assistido_id',
        'data_triagem',
        'quarta_1',
        'quarta_2',
        'quarta_3',
        'quarta_4',
        'status',
        'observacoes',
    ];

    protected $casts = [
        'data_triagem' => 'date',
        'quarta_1' => 'date',
        'quarta_2' => 'date',
        'quarta_3' => 'date',
        'quarta_4' => 'date',
    ];

    /**
     * Calcula as 3 quartas-feiras das 3 semanas iniciais a partir da triagem (2ª feira)
     * e a data de retorno na triagem (2ª feira da 4ª semana).
     */
    public static function calcularCronogramaCiclo(string|Carbon $dataTriagem): array
    {
        $base = $dataTriagem instanceof Carbon
            ? $dataTriagem->copy()->startOfDay()
            : Carbon::parse($dataTriagem)->startOfDay();

        // Semana 1: terça e quarta após a segunda da triagem
        $terca1 = $base->copy()->next(Carbon::TUESDAY);
        $quarta1 = $base->copy()->next(Carbon::WEDNESDAY);

        // Semana 2: terça e quarta
        $terca2 = $terca1->copy()->addWeek();
        $quarta2 = $quarta1->copy()->addWeek();

        // Semana 3: terça e quarta
        $terca3 = $terca2->copy()->addWeek();
        $quarta3 = $quarta2->copy()->addWeek();

        // Semana 4: retorno na triagem (segunda-feira da 4ª semana)
        $retornoSegunda = $base->copy()->addWeeks(3);

        return [
            'tercas' => [
                1 => $terca1->toDateString(),
                2 => $terca2->toDateString(),
                3 => $terca3->toDateString(),
            ],
            'quartas' => [
                1 => $quarta1->toDateString(),
                2 => $quarta2->toDateString(),
                3 => $quarta3->toDateString(),
            ],
            'retorno_triagem' => $retornoSegunda->toDateString(),
        ];
    }

    public function assistido()
    {
        return $this->belongsTo(AssistidoEspiritual::class, 'assistido_id');
    }

    public function presencas()
    {
        return $this->hasMany(PresencaEspiritual::class, 'tratamento_id');
    }

    public function getQuartasDatasAttribute(): array
    {
        return [
            1 => $this->quarta_1,
            2 => $this->quarta_2,
            3 => $this->quarta_3,
        ];
    }

    /**
     * Finaliza o ciclo quando o retorno da triagem na 4ª semana for registrado como presente.
     */
    public function atualizarStatusCiclo(): void
    {
        $retornoConcluido = $this->presencas()
            ->where('tipo', 'retorno_triagem')
            ->where('status', 'presente')
            ->exists();

        $novoStatus = $retornoConcluido ? 'finalizado' : 'em_tratamento';

        if ($this->status !== $novoStatus) {
            $this->update(['status' => $novoStatus]);
        }
    }
}