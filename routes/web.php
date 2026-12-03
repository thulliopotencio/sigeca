<?php

use App\Http\Controllers\AtendimentoController;
use App\Http\Controllers\AulaController;
use App\Http\Controllers\CursoController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DistribuicaoKitController;
use App\Http\Controllers\EventoController;
use App\Http\Controllers\FamiliaController;
use App\Http\Controllers\KitController;
use App\Http\Controllers\MantimentoController;
use App\Http\Controllers\MatriculaController;
use App\Http\Controllers\MontagemKitController;
use App\Http\Controllers\MovimentacaoEstoqueController;
use App\Http\Controllers\PessoaController;
use App\Http\Controllers\PresencaEventoController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RelatorioController;
use App\Http\Controllers\TratamentoEspiritualController;
use App\Http\Controllers\UsuarioModuloController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rotas públicas
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('dashboard');
});

/*
|--------------------------------------------------------------------------
| Rotas autenticadas (perfil liberado para qualquer usuário logado)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */

    Route::middleware('modulo:dashboard')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');
    });

    /*
    |--------------------------------------------------------------------------
    | Famílias
    |--------------------------------------------------------------------------
    */

    Route::middleware('modulo:familias')->group(function () {
        Route::resource('familias', FamiliaController::class);
    });

    /*
    |--------------------------------------------------------------------------
    | Pessoas
    |--------------------------------------------------------------------------
    */

    Route::middleware('modulo:pessoas')->group(function () {
        Route::resource('pessoas', PessoaController::class);
    });

    Route::get('/pessoas/buscar-para-distribuicao', [
        DistribuicaoKitController::class,
        'buscarPessoas'
    ])->middleware('modulo:kits')->name('distribuicoes-kits.buscar-pessoas');

    /*
    |--------------------------------------------------------------------------
    | Tratamento Espiritual (e Atendimentos por compatibilidade)
    |--------------------------------------------------------------------------
    */

    Route::middleware('modulo:tratamento_espiritual')->group(function () {
        Route::prefix('tratamento-espiritual')
            ->name('tratamentos-espirituais.')
            ->group(function () {
                Route::get('/', [TratamentoEspiritualController::class, 'index'])
                    ->name('index');

                Route::get('/em-tratamento', [TratamentoEspiritualController::class, 'emTratamento'])
                    ->name('em-tratamento');

                Route::get('/relatorio-finalizados', [TratamentoEspiritualController::class, 'relatorioFinalizados'])
                    ->name('relatorio-finalizados');

                Route::get('/relatorio-finalizados/excel', [TratamentoEspiritualController::class, 'exportarRelatorioFinalizadosExcel'])
                    ->name('relatorio-finalizados.excel');

                Route::get('/assistidos', [TratamentoEspiritualController::class, 'assistidos'])
                    ->name('assistidos');

                Route::post('/assistidos', [TratamentoEspiritualController::class, 'storeAssistido'])
                    ->name('assistidos.store');

                Route::delete('/assistidos/{assistido}', [TratamentoEspiritualController::class, 'destroyAssistido'])
                    ->name('assistidos.destroy');

                Route::post('/triagens', [TratamentoEspiritualController::class, 'storeTriagem'])
                    ->name('triagens.store');

                Route::post('/{tratamento}/presencas', [TratamentoEspiritualController::class, 'registrarPresenca'])
                    ->name('presencas.store');

                Route::delete('/{tratamento}', [TratamentoEspiritualController::class, 'destroy'])
                    ->name('destroy');
            });

        Route::resource('atendimentos', AtendimentoController::class);
    });

    /*
    |--------------------------------------------------------------------------
    | Eventos
    |--------------------------------------------------------------------------
    */

    Route::middleware('modulo:eventos')->group(function () {
        Route::resource('eventos', EventoController::class);

        Route::patch('/eventos/{evento}/anotacoes', [
            EventoController::class,
            'salvarAnotacoes'
        ])->name('eventos.anotacoes.update');

        Route::prefix('eventos/{evento}/chamada')
            ->name('eventos.chamada.')
            ->group(function () {
                Route::get('/', [PresencaEventoController::class, 'index'])
                    ->name('index');

                Route::post('/presenca', [PresencaEventoController::class, 'store'])
                    ->name('store');

                Route::patch('/presenca/{presenca}/alternar-presenca', [PresencaEventoController::class, 'alternarPresenca'])
                    ->name('alternar-presenca');

                Route::patch('/presenca/{presenca}/separar-kit', [PresencaEventoController::class, 'marcarSeparado'])
                    ->name('separar-kit');

                Route::patch('/presenca/{presenca}/entregar-kit', [PresencaEventoController::class, 'marcarEntregue'])
                    ->name('entregar-kit');

                Route::delete('/presenca/{presenca}', [PresencaEventoController::class, 'destroy'])
                    ->name('destroy');

                Route::post('/separacao-lote', [PresencaEventoController::class, 'salvarSeparacaoLote'])
                    ->name('separacao-lote');
            });
    });

    /*
    |--------------------------------------------------------------------------
    | Cursos, Matrículas, Aulas e Frequência
    |--------------------------------------------------------------------------
    */

    Route::middleware('modulo:cursos')->group(function () {
        Route::resource('cursos', CursoController::class);

        Route::patch('/cursos/{curso}/finalizar-semestre', [
            CursoController::class,
            'finalizarSemestre'
        ])->name('cursos.finalizarSemestre');

        /* Matrículas */
        Route::get('/matriculas', [MatriculaController::class, 'index'])
            ->name('matriculas.index');

        Route::get('/matriculas/create', [MatriculaController::class, 'create'])
            ->name('matriculas.create');

        Route::post('/matriculas', [MatriculaController::class, 'store'])
            ->name('matriculas.store');

        Route::get('/matriculas/{matricula}/historico', [
            MatriculaController::class,
            'historico'
        ])->name('matriculas.historico');

        Route::get('/matriculas/{matricula}/avaliar', [
            MatriculaController::class,
            'avaliar'
        ])->name('matriculas.avaliar');

        Route::post('/matriculas/{matricula}/resultado', [
            MatriculaController::class,
            'resultado'
        ])->name('matriculas.resultado');

        Route::delete('/matriculas/{matricula}', [
            MatriculaController::class,
            'destroy'
        ])->name('matriculas.destroy');

        /* Aulas */
        Route::get('/cursos/{curso}/aulas', [AulaController::class, 'index'])
            ->name('cursos.aulas');

        Route::get('/aulas/create/{curso}', [AulaController::class, 'create'])
            ->name('aulas.create');

        Route::post('/aulas/curso/{curso}', [AulaController::class, 'store'])
            ->name('aulas.store');

        Route::get('/aulas/{aula}/edit', [AulaController::class, 'edit'])
            ->name('aulas.edit');

        Route::put('/aulas/{aula}', [AulaController::class, 'update'])
            ->name('aulas.update');

        Route::delete('/aulas/{aula}', [AulaController::class, 'destroy'])
            ->name('aulas.destroy');

        /* Frequência / Chamada */
        Route::get('/aulas/{aula}/chamada', [
            AulaController::class,
            'chamada'
        ])->name('aulas.chamada');

        Route::post('/aulas/{aula}/chamada', [
            AulaController::class,
            'salvarFrequencia'
        ])->name('aulas.frequencia.store');
    });

    /*
    |--------------------------------------------------------------------------
    | Mantimentos
    |--------------------------------------------------------------------------
    */

    Route::middleware('modulo:mantimentos')->group(function () {
        Route::resource('mantimentos', MantimentoController::class);

        Route::delete('/mantimentos/{mantimento}', [
            MantimentoController::class,
            'destroy'
        ])->name('mantimentos.destroy');

        Route::delete('/mantimentos/{mantimento}/excluir', [
            MantimentoController::class,
            'excluir'
        ])->name('mantimentos.excluir');
    });

    /*
    |--------------------------------------------------------------------------
    | Movimentação de estoque
    |--------------------------------------------------------------------------
    */

    Route::middleware('modulo:movimentacoes')->group(function () {
        Route::get('/movimentacoes-estoque', [
            MovimentacaoEstoqueController::class,
            'index'
        ])->name('movimentacoes-estoque.index');

        Route::get('/movimentacoes-estoque/create', [
            MovimentacaoEstoqueController::class,
            'create'
        ])->name('movimentacoes-estoque.create');

        Route::post('/movimentacoes-estoque', [
            MovimentacaoEstoqueController::class,
            'store'
        ])->name('movimentacoes-estoque.store');

        Route::get('/movimentacoes-estoque/{movimentacao}', [
            MovimentacaoEstoqueController::class,
            'show'
        ])->name('movimentacoes-estoque.show');
    });

    /*
    |--------------------------------------------------------------------------
    | Kits, Montagem e Distribuição
    |--------------------------------------------------------------------------
    */

    Route::middleware('modulo:kits')->group(function () {
        Route::resource('kits', KitController::class);

        Route::delete('/kits/{kit}/excluir', [
            KitController::class,
            'excluir'
        ])->name('kits.excluir');

        /* Montagem de kits */
        Route::get('/montagens-kits', [
            MontagemKitController::class,
            'index'
        ])->name('montagens-kits.index');

        Route::get('/montagens-kits/create', [
            MontagemKitController::class,
            'create'
        ])->name('montagens-kits.create');

        Route::post('/montagens-kits', [
            MontagemKitController::class,
            'store'
        ])->name('montagens-kits.store');

        Route::get('/montagens-kits/{montagem}', [
            MontagemKitController::class,
            'show'
        ])->name('montagens-kits.show');

        /* Distribuição de kits */
        Route::get('/distribuicoes-kits', [
            DistribuicaoKitController::class,
            'index'
        ])->name('distribuicoes-kits.index');

        Route::get('/distribuicoes-kits/create', [
            DistribuicaoKitController::class,
            'create'
        ])->name('distribuicoes-kits.create');

        Route::post('/distribuicoes-kits', [
            DistribuicaoKitController::class,
            'store'
        ])->name('distribuicoes-kits.store');

        Route::get('/distribuicoes-kits/relatorio-familias', [
            DistribuicaoKitController::class,
            'relatorioFamilias'
        ])->name('distribuicoes-kits.relatorio-familias');

        Route::delete('/distribuicoes-kits/relatorio-familias/{familiaId}/distribuicoes', [
            DistribuicaoKitController::class,
            'excluirDistribuicoesFamilia'
        ])->name('distribuicoes-kits.relatorio-familias.excluir');

        Route::get('/distribuicoes-kits/{distribuicao}', [
            DistribuicaoKitController::class,
            'show'
        ])->name('distribuicoes-kits.show');
    });

    /*
    |--------------------------------------------------------------------------
    | Central de Relatórios
    |--------------------------------------------------------------------------
    */

    Route::middleware('modulo:relatorios')->group(function () {
        Route::get('/relatorios', [
            RelatorioController::class,
            'index'
        ])->name('relatorios.index');

        Route::get('/relatorios/semestres', [
            RelatorioController::class,
            'semestres'
        ])->name('relatorios.semestres');

        Route::get('/relatorios/semestres/{semestre}', [
            RelatorioController::class,
            'showSemestre'
        ])->name('relatorios.semestres.show');

        Route::get('/relatorios/pessoas', [
            RelatorioController::class,
            'pessoas'
        ])->name('relatorios.pessoas');

        Route::get('/relatorios/pessoas/excel', [
            RelatorioController::class,
            'exportarPessoasExcel'
        ])->name('relatorios.pessoas.excel');

        Route::get('/relatorios/kits', [
            RelatorioController::class,
            'kits'
        ])->name('relatorios.kits');

        Route::get('/relatorios/kits/excel', [
            RelatorioController::class,
            'exportarKitsExcel'
        ])->name('relatorios.kits.excel');

        Route::get('/relatorios/distribuicoes-familias/excel', [
            RelatorioController::class,
            'exportarFamiliasExcel'
        ])->name('relatorios.familias.excel');
    });

    /*
    |--------------------------------------------------------------------------
    | Gestão de Usuários e Permissões (apenas admin)
    |--------------------------------------------------------------------------
    */

    Route::middleware('modulo:admin')
        ->prefix('usuarios')
        ->name('usuarios.')
        ->group(function () {
            Route::get('/', [UsuarioModuloController::class, 'index'])->name('index');
            Route::get('/novo', [UsuarioModuloController::class, 'create'])->name('create');
            Route::post('/', [UsuarioModuloController::class, 'store'])->name('store');
            Route::get('/{usuario}/editar', [UsuarioModuloController::class, 'edit'])->name('edit');
            Route::put('/{usuario}', [UsuarioModuloController::class, 'update'])->name('update');
        });

});

/*
|--------------------------------------------------------------------------
| Autenticação
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';