<?php

namespace App\Http\Controllers;

use App\Repositories\AtletaRepository;
use App\Repositories\AvaliacaoSiteRepository;
use App\Repositories\MensagemSiteRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AtletaController extends Controller
{
    protected AtletaRepository $altetaRepo;
    protected $mensagemRepo;
    protected $avaliacaoRepo;

    public function __construct(AtletaRepository $altetaRepo, MensagemSiteRepository $mensagemRepo, AvaliacaoSiteRepository $avaliacaoRepo)
    {
        $this->avaliacaoRepo = $avaliacaoRepo;
        $this->mensagemRepo = $mensagemRepo;
        $this->altetaRepo = $altetaRepo;

    }


    public function meusDados()
    {
        $atleta = Auth::guard('atleta')->user();

        if (!$atleta) {
            return redirect()->route('login.atleta.form')->with('error', 'Faça login para acessar.');
        }

        return view('atleta.meus-dados', compact('atleta'));
    }

    public function enviarMensagem(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'mensagem' => 'required|string',
        ]);

        $this->mensagemRepo->criar($request->all());

        return redirect()->back()->with('success', 'Mensagem enviada com sucesso!');
    }

    public function enviarAvaliacao(Request $request)
    {
        $request->validate([
            'nota' => 'required|integer|min:1|max:5',
            'comentario' => 'nullable|string',
        ]);

        $this->avaliacaoRepo->criar($request->all());

        return redirect()->back()->with('success', 'Avaliação enviada com sucesso!');
    }

    public function atualizarDados(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nome' => 'required|string|max:255',
            'email'        => 'required|email',
            'cpf'         => 'required',
        ], [
            'nome.required' => 'O nome do atleta é obrigatório.',
            'email.required'        => 'O e-mail é obrigatório.',
            'email.email'           => 'O e-mail deve ser válido.',
            'cpf.required'         => 'O CPF é obrigatório.',
        ]);

        if ($validator->fails()) {
            return back()->with('error', $validator->errors()->first())->withInput();
        }

        try {
            $atletaId = Auth::guard('atleta')->id();

            if (!$atletaId) {
                return back()->with('error', 'Atleta não autenticado.');
            }
            $this->altetaRepo->updateDados($atletaId, $request->only([
                'nome', 'email', 'cpf',
                'telefone', 'data_nascimento',
                'cep', 'endereco', 'numero', 'cidade', 'estado'
            ]));


            return back()->with('success', 'Dados atualizados com sucesso!');
        } catch (\Exception $e) {
            return back()->with('error', 'Ocorreu um erro ao atualizar os dados: ' . $e->getMessage());
        }
    }

    public function atualizarSenha(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'senha_atual' => 'required',
            'nova_senha'  => 'required|min:6|confirmed',
        ], [
            'senha_atual.required' => 'A senha atual é obrigatória.',
            'nova_senha.required'  => 'A nova senha é obrigatória.',
            'nova_senha.min'       => 'A nova senha deve ter no mínimo 6 caracteres.',
            'nova_senha.confirmed' => 'A confirmação da nova senha não confere.',
        ]);

        if ($validator->fails()) {
            return back()->with('error', $validator->errors()->first())->withInput();
        }

        try {
            $atleta = Auth::guard('atleta')->user();

            if (!$atleta) {
                return back()->with('error', 'Atleta não autenticada.');
            }

            if (!Hash::check($request->senha_atual, $atleta->password)) {
                return back()->with('error', 'Senha atual incorreta.');
            }

            $this->altetaRepo->updateSenha($atleta->id, $request->nova_senha);

            return back()->with('success', 'Senha atualizada com sucesso!');
        } catch (\Exception $e) {
            return back()->with('error', 'Ocorreu um erro ao atualizar a senha: ' . $e->getMessage());
        }
    }
}
