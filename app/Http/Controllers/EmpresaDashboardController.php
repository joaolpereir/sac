<?php

namespace App\Http\Controllers;

use App\Models\Campeonato;
use Illuminate\Http\Request;
use App\Repositories\DashboardRepository;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\Agendamento;

class EmpresaDashboardController extends Controller
{
    protected $repository;

    public function __construct(DashboardRepository $repository)
    {
        $this->repository = $repository;
    }

    public function index(Request $request)
    {
        $empresaId = Auth::guard('empresa')->id();
        $mes = $request->input('mes', Carbon::now()->month);
        $ano = $request->input('ano', Carbon::now()->year);

        $campeonatosMes = $this->repository->campeonatosDoMes($empresaId, $mes, $ano);
        $campeonatosProximo = $this->repository->campeonatosProximoMes($empresaId);

        $totalCampeonatos = $this->repository->totalCampeonatosDoMes($empresaId, $mes, $ano);
        $totalInscricoes = $this->repository->totalInscricoesDoMes($empresaId, $mes, $ano);

        $campeonatos = Campeonato::withCount('inscricoes')
            ->where('empresa_id', $empresaId)
            ->whereMonth('data', $mes)
            ->whereYear('data', $ano)
            ->get();

        $campeonatosNomes = $campeonatos->pluck('nome');
        $inscricoesCount = $campeonatos->pluck('inscricoes_count');

        $agendamentosMes = $this->repository->agendamentosDoMes($empresaId, $mes, $ano);
        $totalAgendamentos = $this->repository->totalAgendamentosDoMes($empresaId, $mes, $ano);

        return view('empresa.dashboard', compact(
            'campeonatosMes',
            'campeonatosProximo',
            'totalCampeonatos',
            'campeonatosNomes',
            'totalInscricoes',
            'inscricoesCount',
            'agendamentosMes',
            'totalAgendamentos',
            'mes',
            'ano'
        ));
    }
}
