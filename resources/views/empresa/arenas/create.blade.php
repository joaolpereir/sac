@extends('empresa.layout')

@section('content')
<h2 class="text-2xl font-bold text-red-500 mb-6">
    {{ isset($arena) ? 'Editar Arena' : 'Cadastrar Arena' }}
</h2>

<div class="space-y-8 max-w-4xl mx-auto">
    <div class="bg-gray-800 rounded-2xl shadow-lg p-6 border border-gray-700">
        <form action="{{ isset($arena) ? route('arenas.update', $arena->id) : route('arenas.store') }}"
              method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @if(isset($arena)) @method('PUT') @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="text-gray-400 mb-1 block">Nome</label>
                    <input type="text" name="nome" value="{{ old('nome', $arena->nome ?? '') }}"
                        class="w-full p-3 rounded-xl bg-gray-900 text-gray-200 border border-gray-700">
                </div>

                <div>
                    <label class="text-gray-400 mb-1 block">Endereço</label>
                    <input type="text" name="endereco" value="{{ old('endereco', $arena->endereco ?? '') }}"
                        class="w-full p-3 rounded-xl bg-gray-900 text-gray-200 border border-gray-700">
                </div>

                <div>
                    <label class="text-gray-400 mb-1 block">Cidade/Estado</label>
                    <input type="text" name="cidade_estado" value="{{ old('cidade_estado', $arena->cidade_estado ?? '') }}"
                        class="w-full p-3 rounded-xl bg-gray-900 text-gray-200 border border-gray-700">
                </div>

                <div>
                    <label class="text-gray-400 mb-1 block">Modalidade</label>
                    <select name="modalidade"
                        class="w-full p-3 rounded-xl bg-gray-900 text-gray-200 border border-gray-700">
                        @php
                            $modalidades = ['Futebol', 'Vôlei', 'Basquete', 'Futevôlei', 'Natação', 'Handebol', 'Outro'];
                        @endphp
                        @foreach($modalidades as $modalidade)
                            <option value="{{ $modalidade }}"
                                {{ old('modalidade', $arena->modalidade ?? '') == $modalidade ? 'selected' : '' }}>
                                {{ $modalidade }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="text-gray-400 mb-1 block">Descrição</label>
                <textarea name="descricao" rows="4" class="w-full p-3 rounded-xl bg-gray-900 text-gray-200 border border-gray-700">{{ old('descricao', $arena->descricao ?? '') }}</textarea>
            </div>

            <div>
                <label class="text-gray-400 mb-1 block">Imagem</label>
                <input type="file" name="imagem"
                    class="w-full p-2 rounded-xl bg-gray-900 text-gray-200 border border-gray-700
                    focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none">
            </div>

            <div class="flex justify-end mt-4">
                <button type="submit"
                    class="bg-red-500 hover:bg-red-600 text-white font-semibold py-2 px-6 rounded-xl transition">
                    <i class="fas fa-save mr-2"></i> {{ isset($arena) ? 'Atualizar' : 'Salvar' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
