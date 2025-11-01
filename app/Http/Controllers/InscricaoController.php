<?php

namespace App\Http\Controllers;

use App\Models\Campeonato;
use App\Repositories\InscricaoRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InscricaoController extends Controller
{
    protected $repository;

    public function __construct(InscricaoRepository $repository)
    {
        $this->repository = $repository;
    }

    public function index()
    {
        $atleta = Auth::guard('atleta')->user();

        $campeonatos = Campeonato::whereNull('data')
            ->orWhere('data', '>=', now())
            ->orderBy('data', 'asc')
            ->get();

        $campeonatosEncerrados = Campeonato::where('data', '<', now())
            ->whereHas('inscricoes', function ($q) use ($atleta) {
                $q->where('atleta_id', $atleta->id);
            })
            ->orderByDesc('data')
            ->get();

        $inscricoes = $atleta->inscricoes->pluck('campeonato_id')->toArray();

        return view('atleta.campeonatos.index', compact(
            'campeonatos',
            'inscricoes',
            'campeonatosEncerrados',
            'atleta'
        ));
    }

    public function inscrever(Campeonato $campeonato)
    {
        $atleta = Auth::guard('atleta')->user();

        $this->repository->create([
            'atleta_id' => $atleta->id,
            'campeonato_id' => $campeonato->id,
        ]);

        return redirect()->back()->with('success', 'Inscrição realizada com sucesso!');
    }

    public function marcarPresenca(Request $request, $inscricaoId)
    {
        $status = $request->status;
        $inscricao = $this->repository->updateStatus($inscricaoId, $status);

        return response()->json([
            'success' => true,
            'message' => $status === 'presente'
                ? 'Atleta marcado como presente!'
                : 'Atleta marcado como ausente!',
            'status' => $inscricao->status
        ]);
    }


    public function cancelar(Campeonato $campeonato)
    {
        $atleta = Auth::guard('atleta')->user();

        $this->repository->deleteByAtletaECampeonato($atleta->id, $campeonato->id);

        return redirect()->back()->with('success', 'Inscrição cancelada.');
    }
}
