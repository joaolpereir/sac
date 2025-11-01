@extends('empresa.layout')

@section('content')
<h2 class="text-2xl font-bold text-red-500 mb-6">
    {{ isset($campeonato) ? 'Editar Campeonato' : 'Cadastrar Campeonato' }}
</h2>

<div class="space-y-8 max-w-4xl mx-auto">

    <!-- Formulário de Cadastro/Edição -->
    <div class="bg-gray-800 rounded-2xl shadow-lg p-6 border border-gray-700 transition">
        <h3 class="text-gray-300 font-semibold mb-4">Informações do Campeonato</h3>
        <form
            action="{{ isset($campeonato) ? route('campeonatos.update', $campeonato->id) : route('campeonatos.store') }}"
            method="POST"
            enctype="multipart/form-data"
            class="space-y-4"
        >
            @csrf
            @if(isset($campeonato))
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="text-gray-400 mb-1 block">Nome</label>
                    <input type="text" name="nome"
                        value="{{ old('nome', $campeonato->nome ?? '') }}"
                        class="w-full p-3 rounded-xl bg-gray-900 text-gray-200 border border-gray-700
                        focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none"
                        required>
                </div>

                <div>
                    <label class="text-gray-400 mb-1 block">Local</label>
                    <input type="text" name="local"
                        value="{{ old('local', $campeonato->local ?? '') }}"
                        class="w-full p-3 rounded-xl bg-gray-900 text-gray-200 border border-gray-700
                        focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none">
                </div>
                <div>
                    <label class="text-gray-400 mb-1 block">Modalidade</label>
                    <select name="modalidade"
                        class="w-full p-3 rounded-xl bg-gray-900 text-gray-200 border border-gray-700
                        focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none">
                        @php
                            $modalidades = ['Futebol', 'Vôlei', 'Basquete', 'Futevôlei', 'Natação', 'Handebol', 'Outro'];
                        @endphp
                        @foreach($modalidades as $modalidade)
                            <option value="{{ $modalidade }}"
                                {{ old('modalidade', $campeonato->modalidade ?? '') == $modalidade ? 'selected' : '' }}>
                                {{ $modalidade }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-gray-400 mb-1 block">Data</label>
                    <input type="date" name="data"
                        value="{{ old('data', isset($campeonato->data) ? \Carbon\Carbon::parse($campeonato->data)->format('Y-m-d') : '') }}"

                        class="w-full p-3 rounded-xl bg-gray-900 text-gray-200 border border-gray-700
                        focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none">
                </div>

                <div>
                    <label class="text-gray-400 mb-1 block">Premiação</label>
                    <input type="text" name="premiacao"
                        value="{{ old('premiacao', $campeonato->premiacao ?? '') }}"
                        class="w-full p-3 rounded-xl bg-gray-900 text-gray-200 border border-gray-700
                        focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none">
                </div>
            </div>

            <div>
                <label class="text-gray-400 mb-1 block">Descrição</label>
                <textarea name="descricao" rows="4"
                    class="w-full p-3 rounded-xl bg-gray-900 text-gray-200 border border-gray-700
                    focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none">{{ old('descricao', $campeonato->descricao ?? '') }}</textarea>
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
                    <i class="fas fa-save mr-2"></i> {{ isset($campeonato) ? 'Atualizar' : 'Salvar' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
