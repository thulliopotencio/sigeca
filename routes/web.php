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
| Rotas autenticadas
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Famílias
    |--------------------------------------------------------------------------
    */

    Route::resource('familias', FamiliaController::class);

});

/*
|--------------------------------------------------------------------------
| Demais rotas autenticadas
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Perfil do usuário
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | Pessoas
    |--------------------------------------------------------------------------
    */

    Route::get('/pessoas/buscar-para-distribuicao', [
        DistribuicaoKitController::class,
        'buscarPessoas'
    ])->name('distribuicoes-kits.buscar-pessoas');

    Route::resource('pessoas', PessoaController::class);

    /*
    |--------------------------------------------------------------------------
    | Tratamento Espiritual (novo módulo)
    |--------------------------------------------------------------------------
    */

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

    /*
    |--------------------------------------------------------------------------
    | Atendimentos (mantido apenas por compatibilidade histórica)
    |--------------------------------------------------------------------------
    */

    Route::resource('atendimentos', AtendimentoController::class);

    /*
    |--------------------------------------------------------------------------
    | Eventos
    |--------------------------------------------------------------------------
    */

    Route::resource('eventos', EventoController::class);

    Route::patch('/eventos/{evento}/anotacoes', [
        EventoController::class,
        'salvarAnotacoes'
    ])->name('eventos.anotacoes.update');

    /*
    | Chamada e Separação de Kits do Evento
    */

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

    /*
    |--------------------------------------------------------------------------
    | Cursos
    |--------------------------------------------------------------------------
    */

    Route::resource('cursos', CursoController::class);

    Route::patch('/cursos/{curso}/finalizar-semestre', [
        CursoController::class,
        'finalizarSemestre'
    ])->name('cursos.finalizarSemestre');

    /*
    |--------------------------------------------------------------------------
    | Matrículas
    |--------------------------------------------------------------------------
    */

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

    /*
    |--------------------------------------------------------------------------
    | Aulas
    |--------------------------------------------------------------------------
    */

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

    /*
    |--------------------------------------------------------------------------
    | Frequência / Chamada
    |--------------------------------------------------------------------------
    */

    Route::get('/aulas/{aula}/chamada', [
        AulaController::class,
        'chamada'
    ])->name('aulas.chamada');

    Route::post('/aulas/{aula}/chamada', [
        AulaController::class,
        'salvarFrequencia'
    ])->name('aulas.frequencia.store');

    /*
    |--------------------------------------------------------------------------
    | Mantimentos
    |--------------------------------------------------------------------------
    */

    Route::resource('mantimentos', MantimentoController::class);

    Route::delete('/mantimentos/{mantimento}', [
        MantimentoController::class,
        'destroy'
    ])->name('mantimentos.destroy');

    Route::delete('/mantimentos/{mantimento}/excluir', [
        MantimentoController::class,
        'excluir'
    ])->name('mantimentos.excluir');

    /*
    |--------------------------------------------------------------------------
    | Movimentação de estoque
    |--------------------------------------------------------------------------
    */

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

    /*
    |--------------------------------------------------------------------------
    | Kits
    |--------------------------------------------------------------------------
    */

    Route::resource('kits', KitController::class);

    Route::delete('/kits/{kit}/excluir', [
        KitController::class,
        'excluir'
    ])->name('kits.excluir');

    /*
    |--------------------------------------------------------------------------
    | Montagem de kits
    |--------------------------------------------------------------------------
    */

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

    /*
    |--------------------------------------------------------------------------
    | Distribuição de kits
    |--------------------------------------------------------------------------
    */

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

    /*
    |--------------------------------------------------------------------------
    | Central de Relatórios
    |--------------------------------------------------------------------------
    */

    Route::get('/relatorios', [
        RelatorioController::class,
        'index'
    ])->name('relatorios.index');

    /*
    | Semestres finalizados (histórico arquivado)
    */

    Route::get('/relatorios/semestres', [
        RelatorioController::class,
        'semestres'
    ])->name('relatorios.semestres');

    Route::get('/relatorios/semestres/{semestre}', [
        RelatorioController::class,
        'showSemestre'
    ])->name('relatorios.semestres.show');

    /*
    | Relatório por pessoa
    */

    Route::get('/relatorios/pessoas', [
        RelatorioController::class,
        'pessoas'
    ])->name('relatorios.pessoas');

    /*
    | Exportação do relatório por pessoa - Excel
    */

    Route::get('/relatorios/pessoas/excel', [
        RelatorioController::class,
        'exportarPessoasExcel'
    ])->name('relatorios.pessoas.excel');

    /*
    | Relatório por tipo de kit
    */

    Route::get('/relatorios/kits', [
        RelatorioController::class,
        'kits'
    ])->name('relatorios.kits');

    /*
    | Exportação do relatório por tipo de kit - Excel
    */

    Route::get('/relatorios/kits/excel', [
        RelatorioController::class,
        'exportarKitsExcel'
    ])->name('relatorios.kits.excel');

    /*
    | Exportação do relatório por família - Excel
    */

    Route::get('/relatorios/distribuicoes-familias/excel', [
        RelatorioController::class,
        'exportarFamiliasExcel'
    ])->name('relatorios.familias.excel');

});

/*
|--------------------------------------------------------------------------
| Autenticação
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';