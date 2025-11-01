<?php

namespace App\Http\Controllers;

use App\Models\Campeonato;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Repositories\CampeonatoRepository;

class CampeonatoController extends Controller
{
    protected $repository;

    public function __construct(CampeonatoRepository $repository)
    {
        $this->repository = $repository;
    }

    public function index()
    {
        $empresaId = Auth::guard('empresa')->id();

        if (request()->is('empresa/*')) {
            $campeonatos = $this->repository->allByEmpresa($empresaId);
            return view('empresa.campeonatos.index', compact('campeonatos'));
        }

        return response()->json($this->repository->all());
    }

    public function create()
    {
        if (request()->is('empresa/*')) {
            return view('empresa.campeonatos.create');
        }

        return response()->json(['error' => 'Método não suportado pela API'], 405);
    }

    public function store(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'nome' => 'required|string',
                'local' => 'nullable|string',
                'data' => 'nullable|date',
                'premiacao' => 'nullable|string',
                'descricao' => 'nullable|string',
                'imagem' => 'nullable|image',
            ],
            [
                'nome.required'   => 'O campo Nome é obrigatório.',
                'nome.string'     => 'O campo Nome deve ser um texto válido.',
                'local.string'    => 'O campo Local deve ser um texto válido.',
                'data.date'       => 'O campo Data deve estar em um formato válido.',
                'premiacao.string' => 'O campo Premiação deve ser um texto válido.',
                'descricao.string' => 'O campo Descrição deve ser um texto válido.',
                'imagem.image'    => 'O arquivo enviado deve ser uma imagem válida.',
            ]
        );

        if ($validator->fails()) {
            return back()->with('error', $validator->errors()->first())->withInput();
        }

        $data = $request->all();

        if (request()->is('empresa/*')) {
            $data['empresa_id'] = Auth::guard('empresa')->id();
        }

        if ($request->hasFile('imagem')) {
            $file = $request->file('imagem');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/campeonatos'), $filename);
            $data['imagem'] = 'images/campeonatos/' . $filename;
        }

        $campeonato = $this->repository->create($data);

        if (request()->is('empresa/*')) {
            return redirect()->route('campeonatos.index')
                ->with('success', 'Campeonato cadastrado com sucesso!');
        }

        return response()->json($campeonato, 201);
    }

    public function edit($id)
    {
        $campeonato = $this->repository->find($id);

        if ($campeonato->empresa_id != Auth::guard('empresa')->id()) {
            return redirect()->route('empresa.campeonatos.index')
                             ->with('error', 'Você não tem permissão para editar este campeonato.');
        }

        return view('empresa.campeonatos.create', compact('campeonato'));
    }

    public function update(Request $request, $id)
    {
        $campeonato = $this->repository->find($id);
        if ($campeonato->empresa_id != Auth::guard('empresa')->id()) {
            return redirect()->route('empresa.campeonatos.index')
            ->with('error', 'Você não tem permissão para atualizar este campeonato.');
        }


        $validator = Validator::make(
            $request->all(),
            [
                'nome' => 'required|string',
                'local' => 'nullable|string',
                'data' => 'nullable|date',
                'premiacao' => 'nullable|string',
                'descricao' => 'nullable|string',
                'imagem' => 'nullable',
            ],
            [
                'nome.required'   => 'O campo Nome é obrigatório.',
                'nome.string'     => 'O campo Nome deve ser um texto válido.',
                'local.string'    => 'O campo Local deve ser um texto válido.',
                'data.date'       => 'O campo Data deve estar em um formato válido.',
                'premiacao.string' => 'O campo Premiação deve ser um texto válido.',
                'descricao.string' => 'O campo Descrição deve ser um texto válido.',
            ]
        );
        if ($validator->fails()) {
            return back()->with('error', $validator->errors()->first())->withInput();
        }

        $data = $request->all();

        if ($request->hasFile('imagem')) {
            $file = $request->file('imagem');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/campeonatos'), $filename);
            $data['imagem'] = 'images/campeonatos/' . $filename;
        }

        $this->repository->update($campeonato, $data);

        return redirect()->route('campeonatos.index')
                         ->with('success', 'Campeonato atualizado com sucesso!');
    }

    public function destroy($id)
    {
        $campeonato = $this->repository->find($id);

        if ($campeonato->empresa_id != Auth::guard('empresa')->id()) {
            return redirect()->route('campeonatos.index')
                             ->with('error', 'Você não tem permissão para excluir este campeonato.');
        }

        $campeonato->inscricoes()->delete();
        $this->repository->delete($campeonato);

        return redirect()->route('campeonatos.index')
                         ->with('success', 'Campeonato excluído com sucesso!');
    }
}
