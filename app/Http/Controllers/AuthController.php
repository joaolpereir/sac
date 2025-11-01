<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Repositories\EmpresaRepository;
use App\Repositories\AtletaRepository;
use App\Repositories\AuthRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    protected $empresaRepo;
    protected $atletaRepo;
    protected $authRepository;

    public function __construct(EmpresaRepository $empresaRepo, AtletaRepository $atletaRepo, AuthRepository $authRepository)
    {
        $this->empresaRepo = $empresaRepo;
        $this->atletaRepo = $atletaRepo;
        $this->authRepository = $authRepository;
    }

    public function showLoginForm()
    {
        return view('home.index');
    }

    public function showEmpresaRegisterForm()
    {
        return view('auth.register_empresa');
    }

    public function showAtletaRegisterForm()
    {
        return view('auth.register_atleta');
    }

    public function registerEmpresa(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nome_empresa' => 'required|string|max:255',
            'email' => 'required|email|unique:empresas,email',
            'cnpj' => 'required|regex:/^\d{2}\.\d{3}\.\d{3}\/\d{4}-\d{2}$/|unique:empresas,cnpj',
            'password' => 'required|min:6|confirmed',
        ], [
            'nome_empresa.required' => 'O nome da empresa é obrigatório.',
            'email.required' => 'O e-mail é obrigatório.',
            'cnpj.required' => 'O CNPJ é obrigatório.',
            'password.required' => 'A senha é obrigatória.',
            // demais mensagens
        ]);

        if ($validator->fails()) {
            return back()->with('error', $validator->errors()->first())->withInput();
        }

        try {
            $this->empresaRepo->create($request->all());

            return redirect()->route('login.empresa.form')->with('success', 'Cadastro realizado com sucesso!');
        } catch (\Exception $e) {
            return back()->with('error', 'Ocorreu um erro ao cadastrar a empresa.')->withInput();
        }
    }

    public function registerAtleta(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nome' => 'required|string|max:255',
            'email' => 'required|email|unique:atletas,email',
            'cpf' => 'required|regex:/^\d{3}\.\d{3}\.\d{3}-\d{2}$/|unique:atletas,cpf',
            'password' => 'required|min:6|confirmed',
        ], [
            'nome.required' => 'O nome do atleta é obrigatório.',
            'email.required' => 'O e-mail é obrigatório.',
            'cpf.required' => 'O CPF é obrigatório.',
            'password.required' => 'A senha é obrigatória.',
            // demais mensagens
        ]);

        if ($validator->fails()) {
            return back()->with('error', $validator->errors()->first())->withInput();
        }

        try {
            $this->atletaRepo->create($request->all());

            return redirect()->route('login.atleta.form')->with('success', 'Cadastro de atleta realizado com sucesso!');
        } catch (\Exception $e) {
            return back()->with('error', 'Ocorreu um erro ao cadastrar o atleta.')->withInput();
        }
    }

    public function loginEmpresa(Request $request)
    {
        // Validação personalizada
        $validator = Validator::make($request->all(), [
            'email'    => 'required|email',
            'password' => 'required',
        ], [
            'email.required'    => 'O e-mail é obrigatório.',
            'email.email'       => 'O e-mail deve ser válido.',
            'password.required' => 'A senha é obrigatória.',
        ]);

        if ($validator->fails()) {
            return back()->with('error', $validator->errors()->first())->withInput();
        }

        try {
            // Busca a empresa pelo e-mail
            $empresa = $this->empresaRepo->findByEmail($request->email);

            // Verifica se a empresa existe e se a senha confere
            if (!$empresa || !Hash::check($request->password, $empresa->password)) {
                return back()->with('error', 'Credenciais inválidas.')->withInput();
            }

            // Loga a empresa usando o guard 'empresa'
            Auth::guard('empresa')->login($empresa);

            return redirect()->route('empresa.dashboard')->with('success', 'Login realizado com sucesso!');
        } catch (\Exception $e) {
            return back()->with('error', 'Erro ao tentar logar.')->withInput();
        }
    }

    public function loginAtleta(Request $request)
    {
        // Validação personalizada
        $validator = Validator::make($request->all(), [
            'email'    => 'required|email',
            'password' => 'required',
        ], [
            'email.required'    => 'O e-mail é obrigatório.',
            'email.email'       => 'O e-mail deve ser válido.',
            'password.required' => 'A senha é obrigatória.',
        ]);
        if ($validator->fails()) {
            return back()->with('error', $validator->errors()->first())->withInput();
        }

        try {
            // Busca a atleta pelo e-mail
            $atleta = $this->atletaRepo->findByEmail($request->email);

            // Verifica se a atleta existe e se a senha confere
            if (!$atleta || !Hash::check($request->password, $atleta->password)) {
                return back()->with('error', 'Credenciais inválidas.')->withInput();
            }

            // Loga a atleta usando o guard 'atleta'
            Auth::guard('atleta')->login($atleta);

            return redirect()->route('atleta.dashboard')->with('success', 'Login realizado com sucesso!');
        } catch (\Exception $e) {
            return back()->with('error', 'Erro ao tentar logar.')->withInput();
        }
    }


    public function logout(): RedirectResponse
    {
        $this->authRepository->logout();

        return redirect()->route('login')->with('success', 'Logout realizado com sucesso.');
    }

}
