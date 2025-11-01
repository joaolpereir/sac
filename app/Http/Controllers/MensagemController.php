<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Mensagem;
use App\Models\Campeonato;

class MensagemController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'campeonato_id' => 'required|exists:campeonatos,id',
            'conteudo' => 'required|string|max:1000',
        ]);

        $campeonato = \App\Models\Campeonato::findOrFail($request->campeonato_id);

        if (Auth::guard('empresa')->check()) {
            $mensagem = \App\Models\Mensagem::create([
                'campeonato_id' => $campeonato->id,
                'empresa_id' => Auth::guard('empresa')->id(),
                'atleta_id' => $request->atleta_id,
                'remetente_tipo' => 'empresa',
                'conteudo' => $request->conteudo,
            ]);
        } else {
            $mensagem = \App\Models\Mensagem::create([
                'campeonato_id' => $campeonato->id,
                'empresa_id' => $campeonato->empresa_id,
                'atleta_id' => Auth::guard('atleta')->id(),
                'remetente_tipo' => 'atleta',
                'conteudo' => $request->conteudo,
            ]);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'id' => $mensagem->id,
                'conteudo' => $mensagem->conteudo,
                'remetente_tipo' => $mensagem->remetente_tipo,
                'data_formatada' => $mensagem->created_at->format('d/m H:i'),
            ]);
        }

        return back()->with('success', 'Mensagem enviada!');
    }


    // Exibir histórico entre empresa e atleta
    public function historico($campeonato_id, $atleta_id)
    {
        $mensagens = Mensagem::where('campeonato_id', $campeonato_id)
            ->where('atleta_id', $atleta_id)
            ->with('atleta')
            ->orderBy('created_at', 'asc')
            ->get();

        return view('empresa.campeonatos.chat', compact('mensagens', 'campeonato_id', 'atleta_id'));
    }

    public function historicoJson($campeonato_id, $atleta_id)
    {
        $mensagens = \App\Models\Mensagem::where('campeonato_id', $campeonato_id)
            ->where('atleta_id', $atleta_id)
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function ($msg) {
                return [
                    'id' => $msg->id,
                    'conteudo' => $msg->conteudo,
                    'remetente_tipo' => $msg->remetente_tipo,
                    'data_formatada' => $msg->created_at->format('d/m H:i'),
                ];
            });

        return response()->json($mensagens);
    }

}
