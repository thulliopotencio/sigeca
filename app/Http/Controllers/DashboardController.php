<?php

namespace App\Http\Controllers;

use App\Models\Familia;
use App\Models\Pessoa;
use App\Models\Atendimento;
use App\Models\Mantimento;

class DashboardController extends Controller
{
    public function index()
    {
        $totalFamilias = Familia::count();
        $totalPessoas = Pessoa::count();
        $totalAtendimentos = Atendimento::count();
        $totalEventos = 0;

        // Total de mantimentos ativos cadastrados.
        $totalMantimentos = Mantimento::where('ativo', true)->count();

        return view('dashboard.index', compact(
            'totalFamilias',
            'totalPessoas',
            'totalAtendimentos',
            'totalEventos',
            'totalMantimentos'
        ));
    }
}
