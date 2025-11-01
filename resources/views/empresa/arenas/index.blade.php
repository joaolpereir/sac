@extends('empresa.layout')

@section('content')
<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-3xl font-bold text-red-500">Minhas Arenas</h1>
        <p class="text-gray-400 text-sm mt-1">Gerencie suas arenas cadastradas e mantenha tudo organizado.</p>
    </div>
    <a href="{{ route('arenas.create') }}"
       class="bg-red-600 hover:bg-red-700 text-white px-5 py-2 rounded-xl shadow-lg transition flex items-center">
        <i class="fas fa-plus mr-2"></i> Nova Arena
    </a>
</div>
<form method="GET" action="{{ route('arenas.index') }}" class="mb-6 flex flex-wrap items-center gap-4">
    <label class="text-gray-300 font-semibold">Filtrar por nome:</label>
        <input type="text" name="nome" placeholder="Pesquisar por nome" value="{{ request('nome') }}"
            class="p-2 rounded-lg bg-gray-900 text-gray-200 border border-gray-700 focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none">

    <label class="text-gray-300 font-semibold">Modalidade:</label>
    <select name="modalidade" value="{{ request('modalidade') }}"
            class="p-2 rounded-lg bg-gray-900 text-gray-200 border border-gray-700 focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none">
        <option value="">Todas</option>
        @php
            $modalidades = ['Futebol', 'Vôlei', 'Basquete', 'Futevôlei', 'Natação', 'Handebol'];
        @endphp
        @foreach($modalidades as $modalidade)
            <option value="{{ $modalidade }}" {{ request('modalidade') == $modalidade ? 'selected' : '' }}>
                {{ $modalidade }}
            </option>
        @endforeach
    </select>

    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition">
        Filtrar
    </button>
</form>


@if($arenas->isEmpty())
    <div class="text-center py-16 text-gray-400">
        <i class="fas fa-futbol text-5xl text-red-500 mb-4"></i>
        <p class="text-lg">Nenhuma arena encontrada.</p>
        <p class="text-sm mt-1">Clique em <strong>Nova Arena</strong> para cadastrar a primeira!</p>
    </div>
@else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($arenas as $arena)
            <div x-data="{ open: false }"
                class="group bg-gray-800 rounded-2xl overflow-hidden shadow-lg border border-gray-700 hover:shadow-red-500/30 transition cursor-pointer">

                {{-- Card --}}
                <div @click="open = true">
                    <div class="relative overflow-hidden">
                        @if($arena->imagem)
                            <img src="{{ asset($arena->imagem) }}"
                                 alt="{{ $arena->nome }}"
                                 class="w-full h-48 object-cover group-hover:scale-110 transition duration-500">
                        @else
                            <div class="w-full h-48 bg-gray-700 flex items-center justify-center text-gray-400">
                                <i class="fas fa-image text-4xl"></i>
                            </div>
                        @endif
                        <span class="absolute top-2 right-2 bg-red-600 text-white text-xs px-3 py-1 rounded-full">
                            {{ $arena->modalidade ?? 'N/A' }}
                        </span>
                    </div>

                    <div class="p-5">
                        <h3 class="text-xl font-bold text-red-500 mb-1">{{ $arena->nome }}</h3>
                        <p class="text-gray-400 text-sm flex items-center">
                            <i class="fas fa-map-marker-alt mr-1"></i> {{ $arena->cidade_estado }}
                        </p>
                        <p class="text-gray-300 mt-3 line-clamp-2">{{ $arena->descricao }}</p>
                    </div>
                </div>

                {{-- Modal --}}
                <div x-show="open" x-transition
                    class="fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-70">
                    <div @click.away="open = false"
                        class="bg-gray-900 rounded-2xl shadow-2xl max-w-2xl w-full p-6 relative overflow-y-auto max-h-[90vh]">

                        <button @click="open = false"
                                class="absolute top-4 right-4 text-gray-400 hover:text-white">
                            <i class="fas fa-times text-2xl"></i>
                        </button>

                        @if($arena->imagem)
                            <img src="{{ asset($arena->imagem) }}"
                                alt="{{ $arena->nome }}"
                                class="w-full h-72 object-cover rounded-xl mb-6">
                        @endif

                        <h2 class="text-3xl font-bold text-red-500 mb-4">{{ $arena->nome }}</h2>

                        <ul class="space-y-2 text-gray-300 mb-6">
                            <li><strong>Cidade/Estado:</strong> {{ $arena->endereco ?? '-' }}, {{ $arena->cidade_estado ?? '-' }}</li>
                            <li><strong>Modalidade:</strong> {{ $arena->modalidade ?? '-' }}</li>
                            <li><strong>Descrição:</strong> {{ $arena->descricao ?? '-' }}</li>
                            @if($arena->empresa)
                                <li><strong>Empresa:</strong> {{ $arena->empresa->nome_empresa }}</li>
                            @endif
                        </ul>

                        <h3 class="text-xl font-bold text-white mb-3">Atletas Agendados</h3>

                        @if($arena->agendamentos->isEmpty())
                            <p class="text-gray-400">Nenhum agendamento registrado.</p>
                        @else
                            <ul class="space-y-2 max-h-64 overflow-y-auto">
                                @foreach($arena->agendamentos->sortBy('data') as $agendamento)
                                    <li class="bg-gray-800 rounded-lg p-3 flex justify-between items-center">
                                        <span class="text-gray-200 font-semibold">{{ $agendamento->atleta->nome ?? 'Atleta não informado' }}</span>
                                        <span class="text-gray-400 text-sm">{{ \Carbon\Carbon::parse($agendamento->data)->format('d/m/Y') }} às {{ $agendamento->horario }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif

                        {{-- Ações --}}
                        <div class="mt-6 flex justify-end gap-4">
                            <a href="{{ route('arenas.edit', $arena->id) }}"
                            class="bg-yellow-500 hover:bg-yellow-600 text-white px-5 py-2 rounded-lg shadow-md flex items-center">
                                <i class="fas fa-edit mr-2"></i> Editar
                            </a>

                            <form method="POST" action="{{ route('arenas.destroy', $arena->id) }}"
                                onsubmit="return confirm('Tem certeza que deseja excluir esta arena?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="bg-red-600 hover:bg-red-700 text-white px-5 py-2 rounded-lg shadow-md flex items-center">
                                    <i class="fas fa-trash mr-2"></i> Excluir
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="mt-6 flex justify-center">
        {{ $arenas->appends(request()->query())->links() }}
    </div>
@endif
@endsection
