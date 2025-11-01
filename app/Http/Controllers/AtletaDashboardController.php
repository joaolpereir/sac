<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Agendamento;
use App\Models\Arena;
use App\Models\Empresa;

class AtletaDashboardController extends Controller
{
    public function index(Request $request)
    {
        $atleta = Auth::guard('atleta')->user();

        $campeonatos = $atleta->campeonatos()->whereDate('data', '>=', now())->get();

        $nomeArena = $request->get('nome');
        $modalidade = $request->get('modalidade');
        $estado = $request->get('estado');
        $empresaId = $request->get('empresa');

        $agendamentosQuery = Agendamento::with('arena.empresa')
            ->where('atleta_id', $atleta->id)
            ->whereDate('data', '>=', now());

        if($nomeArena) {
            $agendamentosQuery->whereHas('arena', function($q) use ($nomeArena) {
                $q->where('nome', 'like', "%$nomeArena%");
            });
        }

        if($modalidade) {
            $agendamentosQuery->whereHas('arena', function($q) use ($modalidade) {
                $q->where('modalidade', $modalidade);
            });
        }

        if($estado) {
            $agendamentosQuery->whereHas('arena', function($q) use ($estado) {
                $q->where('cidade_estado', $estado);
            });
        }

        if($empresaId) {
            $agendamentosQuery->whereHas('arena', function($q) use ($empresaId) {
                $q->where('empresa_id', $empresaId);
            });
        }

        $agendamentos = $agendamentosQuery->orderBy('data')->paginate(6)->withQueryString();

        $empresas = Empresa::orderBy('nome_empresa')->get();
        $estados = Arena::select('cidade_estado')->distinct()->orderBy('cidade_estado')->pluck('cidade_estado');

        return view('atleta.dashboard', compact(
            'atleta', 'campeonatos', 'agendamentos', 'empresas', 'estados'
        ));
    }
}
