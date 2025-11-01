<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Agendamento;
use App\Models\Arena;
use App\Models\Empresa;
use App\Repositories\AgendamentoRepository;
use App\Repositories\ArenaRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ArenaController extends Controller
{
    protected $repo;
    protected $agendamento_repo;

    public function __construct(ArenaRepository $repo,AgendamentoRepository $agendamento_repo)
    {
        $this->repo = $repo;
        $this->agendamento_repo = $agendamento_repo;
    }

    public function index(Request $request)
    {
        $empresaId = Auth::guard('empresa')->id();

        $query = Arena::where('empresa_id', $empresaId);

        if ($request->filled('nome')) {
            $query->where('nome', 'like', '%' . $request->nome . '%');
        }

        if ($request->filled('modalidade')) {
            $query->where('modalidade', $request->modalidade);
        }

        $arenas = $query->paginate(6);

        return view('empresa.arenas.index', compact('arenas'));
    }

    public function arenasAtleta(Request $request)
    {
        $query = Arena::with('empresa');

        if ($request->filled('nome')) {
            $query->where('nome', 'like', '%' . $request->nome . '%');
        }

        if ($request->filled('modalidade')) {
            $query->where('modalidade', $request->modalidade);
        }

        if ($request->filled('estado')) {
            $query->where('cidade_estado', $request->estado);
        }

        if ($request->filled('empresa')) {
            $query->where('empresa_id', $request->empresa);
        }

        $arenas = $query->paginate(6)->withQueryString();

        $empresas = Empresa::orderBy('nome_empresa')->get();

        $estados = Arena::select('cidade_estado')->distinct()->orderBy('cidade_estado')->pluck('cidade_estado');

        $agendamentosAtleta = Agendamento::where('atleta_id', Auth::guard('atleta')->id())
            ->get()
            ->groupBy('arena_id');

        return view('atleta.arenas.index', compact('arenas', 'empresas', 'estados', 'agendamentosAtleta'));
    }

    public function agendar(Request $request)
    {
        $request->validate([
            'arena_id' => 'required|exists:arenas,id',
            'data' => 'required|date|after_or_equal:today',
            'horario' => 'required',
        ]);

        $data = $request->only('arena_id', 'data', 'horario');
        $data['atleta_id'] = Auth::guard('atleta')->id();

        if ($this->agendamento_repo->exists($data)) {
            return back()->with('error', 'Este horário já está reservado para essa arena.');
        }

        $this->agendamento_repo->create($data);

        return back()->with('success', 'Agendamento realizado com sucesso!');
    }




    public function create()
    {
        return view('empresa.arenas.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'nome' => 'required|string',
                'endereco' => 'required|string',
                'cidade_estado' => 'required|string',
                'modalidade' => 'required|string',
                'descricao' => 'nullable|string',
                'imagem' => 'nullable',
            ],
            [
                'nome.required' => 'O campo Nome é obrigatório.',
                'endereco.required' => 'O campo Endereço é obrigatório.',
                'cidade_estado.required' => 'O campo Cidade/Estado é obrigatório.',
                'modalidade.required' => 'A modalidade é obrigatória.',
            ]
        );

        if ($validator->fails()) {
            return back()->with('error', $validator->errors()->first())->withInput();
        }

        $data = $request->all();

        if ($request->hasFile('imagem')) {
            $file = $request->file('imagem');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/arenas'), $filename);
            $data['imagem'] = 'images/arenas/' . $filename;
        }

        $data['empresa_id'] = Auth::guard('empresa')->id();

        $this->repo->create($data);

        return redirect()->route('arenas.index')->with('success', 'Arena cadastrada com sucesso!');
    }

    public function show($id)
    {
    }

    public function edit($id)
    {
        $arena = $this->repo->find($id);
        return view('empresa.arenas.create', compact('arena'));
    }

    public function update(Request $request, $id)
    {
        $arena = $this->repo->find($id);

        $validator = Validator::make(
            $request->all(),
            [
                'nome' => 'required|string',
                'endereco' => 'required|string',
                'cidade_estado' => 'required|string',
                'modalidade' => 'required|string',
                'descricao' => 'nullable|string',
                'imagem' => 'nullable',
            ]
        );

        if ($validator->fails()) {
            return back()->with('error', $validator->errors()->first())->withInput();
        }

        $data = $request->all();

        if ($request->hasFile('imagem')) {
            $file = $request->file('imagem');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/arenas'), $filename);
            $data['imagem'] = 'images/arenas/' . $filename;
        }

        $this->repo->update($arena, $data);

        return redirect()->route('arenas.index')->with('success', 'Arena atualizada com sucesso!');
    }

    public function destroy($id)
    {
        $arena = $this->repo->find($id);
        $this->repo->delete($arena);

        return redirect()->route('arenas.index')->with('success', 'Arena removida com sucesso!');
    }
}
