@extends('atleta.layout')

@section('content')
<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-3xl font-bold text-red-500">Arenas Disponíveis</h1>
        <p class="text-gray-400 text-sm mt-1">Confira as arenas disponíveis para agendamento e filtre por nome, empresa, estado ou modalidade.</p>
    </div>
</div>

{{-- Filtros --}}
<form method="GET" action="{{ route('atleta.arenas.index') }}" class="mb-6 flex flex-wrap items-center gap-4">
    <label class="text-gray-300 font-semibold">Nome:</label>
    <input type="text" name="nome" placeholder="Pesquisar por nome" value="{{ request('nome') }}"
           class="p-2 rounded-lg bg-gray-900 text-gray-200 border border-gray-700 focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none">

    <label class="text-gray-300 font-semibold">Modalidade:</label>
    <select name="modalidade" class="p-2 rounded-lg bg-gray-900 text-gray-200 border border-gray-700 focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none">
        <option value="">Todas</option>
        @php
            $modalidades = ['Futebol', 'Vôlei', 'Basquete',  'Futevôlei', 'Natação', 'Handebol'];
        @endphp
        @foreach($modalidades as $modalidade)
            <option value="{{ $modalidade }}" {{ request('modalidade') == $modalidade ? 'selected' : '' }}>
                {{ $modalidade }}
            </option>
        @endforeach
    </select>

    <label class="text-gray-300 font-semibold">Estado:</label>
    @php
        $estados = \App\Models\Arena::select('cidade_estado')
                    ->distinct()
                    ->orderBy('cidade_estado')
                    ->pluck('cidade_estado');
    @endphp
    <select name="estado" class="p-2 rounded-lg bg-gray-900 text-gray-200 border border-gray-700 focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none">
        <option value="">Todos</option>
        @foreach($estados as $estado)
            <option value="{{ $estado }}" {{ request('estado') == $estado ? 'selected' : '' }}>
                {{ $estado }}
            </option>
        @endforeach
    </select>

    <label class="text-gray-300 font-semibold">Empresa:</label>
    <select name="empresa" class="p-2 rounded-lg bg-gray-900 text-gray-200 border border-gray-700 focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none">
        <option value="">Todas</option>
        @foreach(\App\Models\Empresa::all() as $empresa)
            <option value="{{ $empresa->id }}" {{ request('empresa') == $empresa->id ? 'selected' : '' }}>
                {{ $empresa->nome_empresa }}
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
    </div>
@else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($arenas as $arena)
            <div x-data="{ detalheOpen: false, agendarOpen: false }"
                 class="group bg-gray-800 rounded-2xl overflow-hidden shadow-lg border border-gray-700 hover:shadow-red-500/30 transition cursor-pointer">

                {{-- Card --}}
                <div @click="detalheOpen = true">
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
                        <p class="text-gray-400 text-sm mt-1"><i class="fas fa-building mr-1"></i> {{ $arena->empresa->nome_empresa ?? '-' }}</p>
                        <p class="text-gray-300 mt-3 line-clamp-2">{{ $arena->descricao }}</p>
                    </div>
                </div>

                {{-- Modal Detalhes --}}
                <div x-show="detalheOpen" x-transition
                     class="fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-70">
                    <div @click.away="detalheOpen = false"
                         class="bg-gray-900 rounded-2xl shadow-2xl max-w-2xl w-full p-6 relative overflow-y-auto max-h-[90vh]">

                        <button @click="detalheOpen = false" class="absolute top-4 right-4 text-gray-400 hover:text-white">
                            <i class="fas fa-times text-2xl"></i>
                        </button>

                        @if($arena->imagem)
                            <img src="{{ asset($arena->imagem) }}"
                                 alt="{{ $arena->nome }}"
                                 class="w-full h-72 object-cover rounded-xl mb-6">
                        @endif

                        <h2 class="text-3xl font-bold text-red-500 mb-4">{{ $arena->nome }}</h2>

                        <ul class="space-y-2 text-gray-300">
                            <li><strong>Cidade/Estado:</strong> {{ $arena->endereco ?? '-' }}, {{ $arena->cidade_estado ?? '-' }}</li>
                            <li><strong>Modalidade:</strong> {{ $arena->modalidade ?? '-' }}</li>
                            <li><strong>Empresa:</strong> {{ $arena->empresa->nome_empresa ?? '-' }}</li>
                            <li><strong>Descrição:</strong> {{ $arena->descricao ?? '-' }}</li>
                        </ul>
                        @if(isset($agendamentosAtleta[$arena->id]))
                            <div class="mt-6">
                                <h3 class="text-xl font-bold text-red-500 mb-2">Meus Agendamentos</h3>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($agendamentosAtleta[$arena->id] as $agendamento)
                                        <div class="bg-red-500 text-white text-sm px-3 py-1 rounded-full shadow">
                                            {{ \Carbon\Carbon::parse($agendamento->data)->format('d/m/Y') }} - {{ $agendamento->horario }}
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                        <div class="mt-4 flex justify-end">
                            <button @click="agendarOpen = true"
                                    class="bg-red-500 hover:bg-red-600 text-white px-5 py-2 rounded-lg shadow-md flex items-center">
                                <i class="fas fa-calendar-alt mr-2"></i> Agendar
                            </button>
                        </div>

                        {{-- Modal Agendamento --}}
                        <div x-show="agendarOpen" x-transition
                             class="fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-70">
                            <div @click.away="agendarOpen = false"
                                 class="bg-gray-900 rounded-2xl shadow-2xl max-w-md w-full p-6 relative overflow-y-auto max-h-[90vh]">

                                <button @click="agendarOpen = false"
                                        class="absolute top-4 right-4 text-gray-400 hover:text-white">
                                    <i class="fas fa-times text-2xl"></i>
                                </button>

                                <h2 class="text-2xl font-bold text-red-500 mb-4">Agendar: {{ $arena->nome }}</h2>

                                <form method="POST" action="{{ route('atleta.agendar') }}">
                                    @csrf
                                    <input type="hidden" name="arena_id" value="{{ $arena->id }}">

                                    <div class="mb-4">
                                        <label class="text-gray-300 font-semibold">Data:</label>
                                        <input type="date" name="data"
                                               class="w-full p-2 rounded-lg bg-gray-800 text-gray-200 border border-gray-700 focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none"
                                               required min="{{ date('Y-m-d') }}">
                                    </div>

                                    <div class="mb-4">
                                        <label class="text-gray-300 font-semibold">Horário:</label>
                                        <input type="time" name="horario"
                                               class="w-full p-2 rounded-lg bg-gray-800 text-gray-200 border border-gray-700 focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none"
                                               required>
                                    </div>

                                    <div class="flex justify-end gap-3">
                                        <button type="submit"
                                                class="bg-red-500 hover:bg-red-600 text-white px-5 py-2 rounded-lg shadow-md">
                                            Confirmar
                                        </button>
                                        <button type="button" @click="agendarOpen = false"
                                                class="bg-gray-700 hover:bg-gray-600 text-white px-5 py-2 rounded-lg shadow-md">
                                            Cancelar
                                        </button>
                                    </div>
                                </form>

                            </div>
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
