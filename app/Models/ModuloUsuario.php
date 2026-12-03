<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModuloUsuario extends Model
{
    protected $table = 'modulo_usuario';

    protected $fillable = [
        'user_id',
        'modulo',
    ];

    public static function disponiveis(): array
    {
        return [
            'dashboard' => [
                'nome' => 'Dashboard',
                'descricao' => 'Visão geral e indicadores principais do sistema.',
                'icone' => 'bi-house-door-fill',
            ],
            'familias' => [
                'nome' => 'Famílias',
                'descricao' => 'Cadastro e acompanhamento das famílias atendidas.',
                'icone' => 'bi-people-fill',
            ],
            'pessoas' => [
                'nome' => 'Pessoas',
                'descricao' => 'Cadastro individual de assistidos e participantes.',
                'icone' => 'bi-person-vcard-fill',
            ],
            'tratamento_espiritual' => [
                'nome' => 'Tratamento Espiritual',
                'descricao' => 'Atendimentos, encaminhamentos e registros espirituais.',
                'icone' => 'bi-heart-fill',
            ],
            'eventos' => [
                'nome' => 'Eventos',
                'descricao' => 'Agenda de eventos, chamadas e separação de kits.',
                'icone' => 'bi-calendar-event-fill',
            ],
            'cursos' => [
                'nome' => 'Global Kardec (Cursos)',
                'descricao' => 'Turmas, aulas, matrículas e chamadas de estudo.',
                'icone' => 'bi-journal-bookmark-fill',
            ],
            'mantimentos' => [
                'nome' => 'Mantimentos',
                'descricao' => 'Controle de itens e estoque de alimentos/mantimentos.',
                'icone' => 'bi-box-seam-fill',
            ],
            'kits' => [
                'nome' => 'Kits e Distribuições',
                'descricao' => 'Montagem de kits e entrega às famílias.',
                'icone' => 'bi-bag-heart-fill',
            ],
            'relatorios' => [
                'nome' => 'Relatórios',
                'descricao' => 'Consultas gerenciais e semestres finalizados.',
                'icone' => 'bi-bar-chart-fill',
            ],
            'movimentacoes' => [
                'nome' => 'Movimentações',
                'descricao' => 'Entradas, saídas e histórico de estoque.',
                'icone' => 'bi-arrow-left-right',
            ],
        ];
    }
}
