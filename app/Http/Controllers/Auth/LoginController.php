<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Repositories\EmpresaRepository;
use App\Repositories\AtletaRepository;

class LoginController extends Controller
{
    protected $empresaRepo;
    protected $atletaRepo;

    public function __construct(EmpresaRepository $empresaRepo, AtletaRepository $atletaRepo)
    {
        $this->empresaRepo = $empresaRepo;
        $this->atletaRepo = $atletaRepo;
    }

    public function empresaForm()
    {
        return view('auth.login-empresa');
    }

    public function atletaForm()
    {
        return view('auth.login-atleta');
    }

    public function empresaLogin(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::guard('empresa')->attempt($credentials)) {
            return redirect()->route('empresa.dashboard')
                             ->with('success', 'Login efetuado com sucesso!');
        }

        return back()->with('error', 'Email ou senha incorretos!');
    }

    public function atletaLogin(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::guard('atleta')->attempt($credentials)) {
            return redirect()->route('atleta.dashboard')
                             ->with('success', 'Login efetuado com sucesso!');
        }

        return back()->with('error', 'Email ou senha incorretos!');
    }

    public function logout(Request $request)
    {
        Auth::guard()->logout();
        $request->session()->invalidate();
        return redirect()->route('home');
    }
}
