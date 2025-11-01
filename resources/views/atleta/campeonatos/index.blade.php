@extends('atleta.layout')

@section('content')
<h2 class="text-2xl font-bold text-red-500 mb-6">Campeonatos Ativos</h2>

{{-- Filtro por modalidade e data --}}
<form method="GET" action="{{ route('campeonatos') }}" class="mb-6 flex flex-wrap items-center gap-4">
    <label class="text-gray-300 font-semibold">Filtrar por modalidade:</label>
    <select name="modalidade" onchange="this.form.submit()"
            class="p-2 rounded-lg bg-gray-900 text-gray-200 border border-gray-700 focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none">
        <option value="">Todas</option>
        @php
            $modalidades = ['Futebol', 'Vôlei', 'Basquete','Futevôlei', 'Natação', 'Handebol'];
        @endphp
        @foreach($modalidades as $modalidade)
            <option value="{{ $modalidade }}" {{ request('modalidade') == $modalidade ? 'selected' : '' }}>
                {{ $modalidade }}
            </option>
        @endforeach
    </select>

    <label class="text-gray-300 font-semibold">Data inicial:</label>
    <input type="date" name="data_inicial" value="{{ request('data_inicial') }}"
           class="p-2 rounded-lg bg-gray-900 text-gray-200 border border-gray-700 focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none">

    <label class="text-gray-300 font-semibold">Data final:</label>
    <input type="date" name="data_final" value="{{ request('data_final') }}"
           class="p-2 rounded-lg bg-gray-900 text-gray-200 border border-gray-700 focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none">

    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition">
        Filtrar
    </button>
</form>
@php
use Carbon\Carbon;

$hoje = Carbon::today();

// Query base
$query = \App\Models\Campeonato::with('empresa');

// Filtro modalidade
if(request('modalidade')) {
    $query->where('modalidade', request('modalidade'));
}

// Filtro datas
if(request('data_inicial')) {
    $query->whereDate('data', '>=', Carbon::parse(request('data_inicial')));
}
if(request('data_final')) {
    $query->whereDate('data', '<=', Carbon::parse(request('data_final')));
}

// Campeonatos Ativos (sem data ou futura)
$campeonatosAtivos = (clone $query)
    ->where(function($q) use ($hoje) {
        $q->whereNull('data')->orWhereDate('data', '>=', $hoje);
    })
    ->paginate(6, ['*'], 'ativos_page');

// Campeonatos Encerrados (data passada)
$campeonatosEncerrados = (clone $query)
    ->whereNotNull('data')
    ->whereDate('data', '<', $hoje)
    ->paginate(6, ['*'], 'encerrados_page');
@endphp

@if($campeonatos->isEmpty())
    <p class="text-gray-400">Não há campeonatos disponíveis no momento.</p>
@else
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8 items-start">
    @foreach($campeonatosAtivos as $campeonato)
        <div x-data="{ open: false }"
             class="bg-gray-800 rounded-xl shadow-lg p-4 border border-gray-700 cursor-pointer">
                <div @click="open = true">
                    @if($campeonato->imagem)
                        <img src="{{ asset($campeonato->imagem) }}" alt="{{ $campeonato->nome }}" class="rounded-xl mb-3 h-40 w-full object-cover">
                    @endif
                    <h3 class="text-lg font-semibold text-white">{{ $campeonato->nome }}</h3>
                    <p class="text-sm text-gray-400"><strong>Empresa:</strong>  {{ $campeonato->empresa->nome_empresa ?? 'Não informada' }}</p>
                    <p class="text-sm text-gray-400">Local: {{ $campeonato->local ?? 'Não informado' }}</p>
                    <p class="text-sm text-gray-400">Data: {{ $campeonato->data ? \Carbon\Carbon::parse($campeonato->data)->format('d/m/Y') : 'A definir' }}</p>
                    <p class="text-sm text-gray-400">Modalidade: {{ $campeonato->modalidade ?? '-' }}</p>
                    <p class="text-sm text-gray-400">Premiação: {{ $campeonato->premiacao ?? '-' }}</p>
                </div>

                <div class="mt-4 flex space-x-2">
                    @if(in_array($campeonato->id, $inscricoes))
                        <form action="{{ route('campeonatos.cancelar', $campeonato->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition">
                                Cancelar
                            </button>
                        </form>
                        <button class="bg-red-600 text-white px-4 py-2 rounded-lg cursor-not-allowed" disabled>Inscrito</button>
                    @else
                        <form action="{{ route('campeonatos.inscrever', $campeonato->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition">
                                Inscrever-se
                            </button>
                        </form>
                    @endif
                </div>

                <!-- Modal -->
                <div x-show="open" x-transition class="fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-50">
                    <div @click.away="open = false" class="bg-gray-800 rounded-2xl shadow-xl max-w-lg w-full p-6 relative">
                        <button @click="open = false" class="absolute top-4 right-4 text-gray-400 hover:text-white">
                            <i class="fas fa-times text-xl"></i>
                        </button>

                        @if($campeonato->imagem)
                            <img src="{{ asset($campeonato->imagem) }}" alt="{{ $campeonato->nome }}" class="w-full h-64 object-cover rounded-xl mb-4">
                        @endif
                        <h2 class="text-2xl font-bold text-red-500 mb-2">{{ $campeonato->nome }}</h2>
                        <p class="text-gray-300 mb-1"><strong>Empresa:</strong>  {{ $campeonato->empresa->nome_empresa ?? 'Não informada' }}</p>
                        <p class="text-gray-300 mb-1"><strong>Local:</strong> {{ $campeonato->local ?? 'Não informado' }}</p>
                        <p class="text-gray-300 mb-1"><strong>Data:</strong> {{ $campeonato->data ? \Carbon\Carbon::parse($campeonato->data)->format('d/m/Y') : 'A definir' }}</p>
                        <p class="text-gray-300 mb-1"><strong>Modalidade:</strong> {{ $campeonato->modalidade ?? '-' }}</p>
                        <p class="text-gray-300 mb-1"><strong>Premiação:</strong> {{ $campeonato->premiacao ?? '-' }}</p>
                        <p class="text-gray-300 mt-2"><strong>Descrição:</strong> {{ $campeonato->descricao ?? '-' }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="mt-6 flex justify-center">
        {{ $campeonatosAtivos->appends(request()->query())->withQueryString()->links() }}
    </div>
@endif

<!-- Campeonatos Encerrados -->
<h2 class="text-2xl font-bold text-red-500 mb-6 mt-12">Campeonatos Encerrados</h2>

@if($campeonatosEncerrados->isEmpty())
    <p class="text-gray-400">Você não participou de nenhum campeonato encerrado.</p>
@else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        @foreach($campeonatosEncerrados as $campeonato)
            <div x-data="{ open: false }" class="bg-gray-800 rounded-xl shadow-lg p-4 border border-gray-700 cursor-pointer">
                <div @click="open = true">
                    @if($campeonato->imagem)
                        <img src="{{ asset($campeonato->imagem) }}" alt="{{ $campeonato->nome }}" class="rounded-xl mb-3 h-40 w-full object-cover">
                    @endif
                    <h3 class="text-lg font-semibold text-gray-300">{{ $campeonato->nome }}</h3>
                    <p class="text-sm text-gray-400"><strong>Empresa:</strong>  {{ $campeonato->empresa->nome_empresa ?? 'Não informada' }}</p>
                    <p class="text-sm text-gray-400">Local: {{ $campeonato->local ?? 'Não informado' }}</p>
                    <p class="text-sm text-gray-400">Data: {{ $campeonato->data ? \Carbon\Carbon::parse($campeonato->data)->format('d/m/Y') : 'A definir' }}</p>
                    <p class="text-sm text-gray-400">Modalidade: {{ $campeonato->modalidade ?? '-' }}</p>
                    <p class="text-sm text-gray-400">Premiação: {{ $campeonato->premiacao ?? '-' }}</p>
                </div>

                <!-- Modal -->
                <div x-show="open" x-transition class="fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-50">
                    <div @click.away="open = false" class="bg-gray-800 rounded-2xl shadow-xl max-w-lg w-full p-6 relative">
                        <button @click="open = false" class="absolute top-4 right-4 text-gray-400 hover:text-white">
                            <i class="fas fa-times text-xl"></i>
                        </button>

                        @if($campeonato->imagem)
                            <img src="{{ asset($campeonato->imagem) }}" alt="{{ $campeonato->nome }}" class="w-full h-64 object-cover rounded-xl mb-4">
                        @endif
                        <h2 class="text-2xl font-bold text-red-500 mb-2">{{ $campeonato->nome }}</h2>
                        <p class="text-gray-300 mb-1"><strong>Empresa:</strong>  {{ $campeonato->empresa->nome_empresa ?? 'Não informada' }}</p>
                        <p class="text-gray-300 mb-1"><strong>Local:</strong> {{ $campeonato->local ?? 'Não informado' }}</p>
                        <p class="text-gray-300 mb-1"><strong>Data:</strong> {{ $campeonato->data ? \Carbon\Carbon::parse($campeonato->data)->format('d/m/Y') : 'A definir' }}</p>
                        <p class="text-gray-300 mb-1"><strong>Modalidade:</strong> {{ $campeonato->modalidade ?? '-' }}</p>
                        <p class="text-gray-300 mb-1"><strong>Premiação:</strong> {{ $campeonato->premiacao ?? '-' }}</p>
                        <p class="text-gray-300 mt-2"><strong>Descrição:</strong> {{ $campeonato->descricao ?? '-' }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="mt-6 flex justify-center">
        {{ $campeonatosEncerrados->appends(request()->query())->withQueryString()->links() }}
    </div>
@endif

@endsection
