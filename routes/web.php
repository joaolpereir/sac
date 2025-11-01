<?php

use App\Http\Controllers\AtletaController;
use App\Http\Controllers\AtletaDashboardController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmpresaController;
use App\Http\Controllers\CampeonatoController;
use App\Http\Controllers\EmpresaDashboardController;
use App\Http\Controllers\InscricaoController;
use App\Http\Controllers\MensagemController;
use App\Http\Controllers\ArenaController;

Route::get('/', [HomeController::class, 'index'])->name('home');



Route::get('/', function () {
    return view('home/index');
})->name('home');

Route::post('/fale-conosco', [AtletaController::class, 'enviarMensagem'])->name('home.fale-conosco');


// Login
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login.form');
Route::post('/login', [AuthController::class, 'login'])->name('login');

// Cadastro - Empresa
Route::get('/register/empresa', [AuthController::class, 'showEmpresaRegisterForm'])->name('register.empresa.form');
Route::post('/register/empresa', [AuthController::class, 'registerEmpresa'])->name('register.empresa');

// Cadastro - Atleta
Route::get('/register/atleta', [AuthController::class, 'showAtletaRegisterForm'])->name('register.atleta.form');
Route::post('/register/atleta', [AuthController::class, 'registerAtleta'])->name('register.atleta');

// Formularios de login
Route::get('/login/empresa', [LoginController::class, 'empresaForm'])->name('login.empresa.form');
Route::get('/login/atleta', [LoginController::class, 'atletaForm'])->name('login.atleta.form');

// Login POST
Route::post('/login/empresa', [AuthController::class, 'loginEmpresa'])->name('login.empresa.post');
Route::post('/login/atleta', [AuthController::class, 'loginAtleta'])->name('login.atleta.post');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

//empresa logada
Route::middleware('auth:empresa')->group(function () {
    Route::get('/empresa/dashboard', [EmpresaDashboardController::class, 'index'])
        ->name('empresa.dashboard');
});


Route::get('/empresa/meus-dados', [EmpresaController::class, 'meusDados'])->name('empresa.meus-dados');
Route::post('/empresa/atualizar-dados', [EmpresaController::class, 'atualizarDados'])->name('empresa.atualizar-dados');
Route::post('/empresa/atualizar-senha', [EmpresaController::class, 'atualizarSenha'])->name('empresa.atualizar-senha');
Route::post('/empresa/fale-conosco', [EmpresaController::class, 'enviarMensagem'])->name('empresa.fale-conosco');
Route::post('/empresa/avaliacoes', [EmpresaController::class, 'enviarAvaliacao'])->name('empresa.enviar-avaliacao');

// Campeonatos
Route::get('empresa/campeonatos', [CampeonatoController::class, 'index'])->name('campeonatos.index');
Route::get('empresa/campeonatos/create', [CampeonatoController::class, 'create'])->name('campeonatos.create');
Route::post('empresa/campeonatos', [CampeonatoController::class, 'store'])->name('campeonatos.store');
Route::get('empresa/campeonatos/{id}', [CampeonatoController::class, 'show'])->name('campeonatos.show');
Route::get('empresa/campeonatos/{id}/edit', [CampeonatoController::class, 'edit'])->name('campeonatos.edit');
Route::put('empresa/campeonatos/{id}', [CampeonatoController::class, 'update'])->name('campeonatos.update');
Route::delete('empresa/campeonatos/{id}', [CampeonatoController::class, 'destroy'])->name('campeonatos.destroy');

// Arenas
// Rotas para empresas
Route::middleware(['auth:empresa'])->prefix('empresa')->name('arenas.')->group(function () {
    Route::get('/', [ArenaController::class, 'index'])->name('index'); // lista arenas empresa
    Route::get('/create', [ArenaController::class, 'create'])->name('create');
    Route::post('/', [ArenaController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [ArenaController::class, 'edit'])->name('edit');
    Route::put('/{id}', [ArenaController::class, 'update'])->name('update');
    Route::delete('/{id}', [ArenaController::class, 'destroy'])->name('destroy');
});

// Rotas para atletas
Route::middleware(['auth:atleta'])->prefix('atleta')->name('atleta.')->group(function () {
    Route::get('/arenas', [ArenaController::class, 'arenasAtleta'])->name('arenas.index');
});
Route::post('/atleta/arenas/agendar', [ArenaController::class, 'agendar'])
    ->name('atleta.agendar')
    ->middleware('auth:atleta');



//atleta logado
Route::middleware('auth:atleta')->group(function () {
    Route::get('/atleta/dashboard', [AtletaDashboardController::class, 'index'])
        ->name('atleta.dashboard');
});

Route::get('/atleta/meus-dados', [AtletaController::class, 'meusDados'])->name('atleta.meus-dados');
Route::post('/atleta/atualizar-dados', [AtletaController::class, 'atualizarDados'])->name('atleta.atualizar-dados');
Route::post('/atleta/atualizar-senha', [AtletaController::class, 'atualizarSenha'])->name('atleta.atualizar-senha');
Route::post('/atleta/fale-conosco', [AtletaController::class, 'enviarMensagem'])->name('atleta.fale-conosco');
Route::post('/atleta/avaliacoes', [AtletaController::class, 'enviarAvaliacao'])->name('atleta.enviar-avaliacao');

Route::get('atleta/campeonatos', [InscricaoController::class, 'index'])->name('campeonatos');
Route::post('atleta/campeonatos/{campeonato}/inscrever', [InscricaoController::class, 'inscrever'])->name('campeonatos.inscrever');
Route::delete('atleta/campeonatos/{campeonato}/cancelar', [InscricaoController::class, 'cancelar'])->name('campeonatos.cancelar');
Route::post('/empresa/inscricao/{inscricao}/status', [InscricaoController::class, 'marcarPresenca'])
    ->name('inscricao.marcarPresenca');


Route::post('/mensagens/enviar', [MensagemController::class, 'store'])
    ->name('mensagens.store');

Route::middleware('auth:empresa')->get('/empresa/campeonatos/{campeonato_id}/chat/{atleta_id}', [MensagemController::class, 'historicoJson']);
