<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Repositories\EmpresaRepository;
use Illuminate\Support\Facades\Validator;
use App\Repositories\MensagemSiteRepository;
use App\Repositories\AvaliacaoSiteRepository;

class EmpresaController extends Controller
{
    protected EmpresaRepository $empresaRepo;
    protected $mensagemRepo;
    protected $avaliacaoRepo;

    public function __construct(EmpresaRepository $empresaRepo, MensagemSiteRepository $mensagemRepo, AvaliacaoSiteRepository $avaliacaoRepo)
    {
        $this->empresaRepo = $empresaRepo;
        $this->mensagemRepo = $mensagemRepo;
        $this->avaliacaoRepo = $avaliacaoRepo;

    }

    public function meusDados()
    {
        $empresa = Auth::guard('empresa')->user();

        if (!$empresa) {
            return redirect()->route('login.empresa.form')->with('error', 'Faça login para acessar.');
        }

        return view('empresa.meus-dados', compact('empresa'));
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
            'nome_empresa' => 'required|string|max:255',
            'email'        => 'required|email',
            'cnpj'         => 'required',
        ], [
            'nome_empresa.required' => 'O nome da empresa é obrigatório.',
            'email.required'        => 'O e-mail é obrigatório.',
            'email.email'           => 'O e-mail deve ser válido.',
            'cnpj.required'         => 'O CNPJ é obrigatório.',
        ]);

        if ($validator->fails()) {
            return back()->with('error', $validator->errors()->first())->withInput();
        }

        try {
            $empresaId = Auth::guard('empresa')->id();

            if (!$empresaId) {
                return back()->with('error', 'Empresa não autenticada.');
            }

            $this->empresaRepo->updateDados($empresaId, $request->only([
                'nome_empresa',
                'email',
                'cnpj',
                'telefone',
                'cep',
                'endereco',
                'numero',
                'cidade',
                'estado',
                'instagram',
                'descricao'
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
            $empresa = Auth::guard('empresa')->user();

            if (!$empresa) {
                return back()->with('error', 'Empresa não autenticada.');
            }

            if (!Hash::check($request->senha_atual, $empresa->password)) {
                return back()->with('error', 'Senha atual incorreta.');
            }

            $this->empresaRepo->updateSenha($empresa->id, $request->nova_senha);

            return back()->with('success', 'Senha atualizada com sucesso!');
        } catch (\Exception $e) {
            return back()->with('error', 'Ocorreu um erro ao atualizar a senha: ' . $e->getMessage());
        }
    }
}
