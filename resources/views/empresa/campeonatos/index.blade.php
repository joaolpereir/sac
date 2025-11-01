@extends('empresa.layout')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-red-500">Meus Campeonatos</h1>
    <a href="{{ route('campeonatos.create') }}"
       class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg shadow-md transition inline-block">
        <i class="fas fa-plus mr-2"></i> Cadastrar Campeonato
    </a>
</div>

{{-- Filtro por modalidade e data --}}
<form method="GET" action="{{ route('campeonatos.index') }}" class="mb-6 flex flex-wrap items-center gap-4">
    <label class="text-gray-300 font-semibold">Filtrar por modalidade:</label>
    <select name="modalidade" onchange="this.form.submit()"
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
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;

$hoje = \Carbon\Carbon::today();

$campeonatosAtivos = $campeonatos->filter(function($c) use ($hoje) {
    return !$c->data || \Carbon\Carbon::parse($c->data)->gte($hoje);
});

$campeonatosEncerrados = $campeonatos->filter(function($c) use ($hoje) {
    return $c->data && \Carbon\Carbon::parse($c->data)->lt($hoje);
    });
if(request('modalidade')) {
    $campeonatosAtivos = $campeonatosAtivos->filter(function($c) {
        return $c->modalidade == request('modalidade');
    });

    $campeonatosEncerrados = $campeonatosEncerrados->filter(function($c) {
        return $c->modalidade == request('modalidade');
    });
}

$dataInicial = request('data_inicial') ? \Carbon\Carbon::parse(request('data_inicial')) : null;
$dataFinal = request('data_final') ? \Carbon\Carbon::parse(request('data_final')) : null;

if($dataInicial || $dataFinal) {
    $campeonatosAtivos = $campeonatosAtivos->filter(function($c) use ($dataInicial, $dataFinal) {
        if (!$c->data) return true;
        $dataCampeonato = \Carbon\Carbon::parse($c->data);
        if ($dataInicial && $dataCampeonato->lt($dataInicial)) return false;
        if ($dataFinal && $dataCampeonato->gt($dataFinal)) return false;
        return true;
    });

    $campeonatosEncerrados = $campeonatosEncerrados->filter(function($c) use ($dataInicial, $dataFinal) {
        $dataCampeonato = \Carbon\Carbon::parse($c->data);
        if ($dataInicial && $dataCampeonato->lt($dataInicial)) return false;
        if ($dataFinal && $dataCampeonato->gt($dataFinal)) return false;
        return true;
    });
}

function paginateCollection($items, $perPage = 6, $page = null, $options = []) {
    $pageName = $options['pageName'] ?? 'page';
    $page = $page ?: Paginator::resolveCurrentPage($pageName);
    $items = $items instanceof Collection ? $items : collect($items);

    $paginatedItems = new LengthAwarePaginator(
        $items->forPage($page, $perPage),
        $items->count(),
        $perPage,
        $page,
        array_merge($options, ['path' => LengthAwarePaginator::resolveCurrentPath()])
    );

    $paginatedItems->withPath(request()->url());
    $paginatedItems->appends(request()->query());

    return $paginatedItems;
}


$campeonatosAtivos = paginateCollection($campeonatosAtivos, 6, null, ['pageName' => 'ativos_page']);
$campeonatosEncerrados = paginateCollection($campeonatosEncerrados, 6, null, ['pageName' => 'encerrados_page']);
@endphp

<h2 class="text-xl font-semibold text-white mb-4">Campeonatos Ativos</h2>
@if($campeonatosAtivos->isEmpty())
    <p class="text-gray-400">Nenhum campeonato ativo no momento.</p>
@else
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($campeonatosAtivos as $campeonato)
            <div x-data="{ open: false }" class="group relative">
                {{-- Card --}}
                <div @click="open = true" class="cursor-pointer bg-gray-800 rounded-2xl shadow-lg border border-gray-700 overflow-hidden transform hover:scale-105 transition-all duration-300">
                    @if($campeonato->imagem)
                        <div class="h-48 w-full overflow-hidden">
                            <img src="{{ asset($campeonato->imagem) }}" alt="{{ $campeonato->nome }}"
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                        </div>
                    @endif
                    <div class="p-4">
                        <h2 class="text-lg font-semibold text-white mb-2">{{ $campeonato->nome }}</h2>
                        <p class="text-sm text-gray-400"><strong>Local:</strong> {{ $campeonato->local ?? 'Não informado' }}</p>
                        <p class="text-sm text-gray-400"><strong>Data:</strong> {{ $campeonato->data ? \Carbon\Carbon::parse($campeonato->data)->format('d/m/Y') : 'A definir' }}</p>
                        <p class="text-sm text-gray-400"><strong>Premiação:</strong> {{ $campeonato->premiacao ?? '-' }}</p>
                        <p class="text-sm text-gray-400"><strong>Modalidade:</strong> {{ $campeonato->modalidade ?? '-' }}</p>
                        <p class="text-sm text-gray-400"><strong>Inscritos:</strong>
                            {{ $campeonato->inscricoes->count() > 0 ? $campeonato->inscricoes->count() . ' inscritos' : 'Nenhum inscrito' }}
                        </p>
                    </div>
                </div>

                {{-- Modal --}}
                <div x-show="open" x-transition
                    class="fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-50">
                    <div @click.away="open = false"
                        class="bg-gray-800 rounded-2xl shadow-xl max-w-lg w-full p-6 relative overflow-y-auto max-h-[90vh]"
                        x-data="{ aba: 'participantes' }">

                        {{-- Botão Fechar --}}
                        <button @click="open = false"
                                class="absolute top-4 right-4 text-gray-400 hover:text-white">
                            <i class="fas fa-times text-xl"></i>
                        </button>

                        {{-- Imagem --}}
                        @if($campeonato->imagem)
                            <img src="{{ asset($campeonato->imagem) }}"
                                alt="{{ $campeonato->nome }}"
                                class="w-full h-64 object-cover rounded-xl mb-4">
                        @endif

                        {{-- Cabeçalho --}}
                        <h2 class="text-2xl font-bold text-red-500 mb-2">{{ $campeonato->nome }}</h2>
                        <p class="text-gray-300 mb-1"><strong>Local:</strong> {{ $campeonato->local ?? 'Não informado' }}</p>
                        <p class="text-gray-300 mb-1"><strong>Data:</strong> {{ $campeonato->data ? \Carbon\Carbon::parse($campeonato->data)->format('d/m/Y') : 'A definir' }}</p>
                        <p class="text-gray-300 mb-1"><strong>Premiação:</strong> {{ $campeonato->premiacao ?? '-' }}</p>
                        <p class="text-gray-300 mb-1"><strong>Modalidade:</strong> {{ $campeonato->modalidade ?? '-' }}</p>
                        <p class="text-gray-300 mb-1"><strong>Empresa:</strong> {{ $campeonato->empresa->nome_empresa ?? '-' }}</p>
                        <p class="text-gray-300 mt-2"><strong>Descrição:</strong> {{ $campeonato->descricao ?? '-' }}</p>

                        {{-- Abas --}}
                        <div class="mt-6 flex space-x-2 border-b border-gray-600">
                            <button @click="aba = 'participantes'"
                                    :class="aba === 'participantes' ? 'text-red-500 border-b-2 border-red-500' : 'text-gray-400'"
                                    class="px-3 py-2 font-semibold">
                                Participantes
                            </button>
                            <button @click="aba = 'mensagens'"
                                    :class="aba === 'mensagens' ? 'text-red-500 border-b-2 border-red-500' : 'text-gray-400'"
                                    class="px-3 py-2 font-semibold">
                                Mensagens
                            </button>
                        </div>

                        <div
                            x-data="{
                                statusAtletas: {
                                    @foreach($campeonato->inscricoes as $inscricao)
                                        {{ $inscricao->id }}: '{{ $inscricao->status }}',
                                    @endforeach
                                },

                                marcarPresenca(inscricaoId, tipo) {
                                    axios.post('{{ route('inscricao.marcarPresenca', ['inscricao' => '__ID__']) }}'.replace('__ID__', inscricaoId), {
                                        status: tipo
                                    }, {
                                        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                                    })
                                    .then(response => {
                                        if(response.data.success){
                                            this.statusAtletas[inscricaoId] = tipo;
                                            window.$toast && $toast.open({
                                                message: response.data.message,
                                                type: 'success',
                                            });
                                        } else {
                                            alert('Erro ao atualizar status.');
                                        }
                                    })
                                    .catch(error => console.error(error));
                                }
                            }"
                            x-show="aba === 'participantes'"
                            class="mt-4"
                        >
                            <h3 class="text-gray-300 font-semibold mb-2">Atletas Inscritos</h3>

                            @if($campeonato->inscricoes->isEmpty())
                                <p class="text-gray-400">Nenhum inscrito ainda.</p>
                            @else
                                <ul class="space-y-2 max-h-96 overflow-y-auto">
                                    @foreach($campeonato->inscricoes as $inscricao)
                                        <li class="flex items-center justify-between bg-gray-700 rounded-lg p-3 hover:bg-gray-600 transition shadow-sm">
                                            <div>
                                                <span class="font-semibold text-gray-100">{{ $inscricao->atleta->nome }}</span>
                                                <span class="text-gray-300 ml-2">{{ $inscricao->atleta->cpf }}</span>
                                            </div>

                                            <!-- Botões ou status -->
                                            <div class="flex items-center gap-1">
                                                <template x-if="!statusAtletas[{{ $inscricao->id }}]">
                                                    <div class="flex gap-1">
                                                        <button
                                                            class="bg-green-500 hover:bg-green-600 text-white rounded-full p-1 transition shadow"
                                                            @click="marcarPresenca({{ $inscricao->id }}, 'presente')"
                                                            title="Compareceu"
                                                        >
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                            </svg>
                                                        </button>

                                                        <button
                                                            class="bg-red-500 hover:bg-red-600 text-white rounded-full p-1 transition shadow"
                                                            @click="marcarPresenca({{ $inscricao->id }}, 'ausente')"
                                                            title="Não Compareceu"
                                                        >
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                            </svg>
                                                        </button>
                                                    </div>
                                                </template>

                                                <template x-if="statusAtletas[{{ $inscricao->id }}]">
                                                    <span
                                                        x-text="statusAtletas[{{ $inscricao->id }}] === 'presente' ? 'Presente' : 'Ausente'"
                                                        :class="statusAtletas[{{ $inscricao->id }}] === 'presente'
                                                            ? 'text-green-400 font-semibold'
                                                            : 'text-red-400 font-semibold'"
                                                    ></span>
                                                </template>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>

                        {{-- Painel Mensagens --}}
                        <div x-show="aba === 'mensagens'" class="mt-4" x-data="{ chatAberto: false, atletaSelecionado: null, mensagens: [] }">

                            <h3 class="text-gray-300 font-semibold mb-2">Conversas com Atletas</h3>
                            @php
                                $atletasComMensagens = \App\Models\Mensagem::where('campeonato_id', $campeonato->id)
                                    ->with('atleta')
                                    ->select('atleta_id')
                                    ->distinct()
                                    ->get();
                            @endphp

                            @if($atletasComMensagens->isEmpty())
                                <p class="text-gray-400">Nenhuma conversa iniciada ainda.</p>
                            @else
                                <ul class="space-y-2 max-h-64 overflow-y-auto">
                                    @foreach($atletasComMensagens as $item)
                                        <li>
                                            <button
                                                @click="
                                                    atletaSelecionado = {{ $item->atleta_id }};
                                                    chatAberto = true;
                                                    fetch('/empresa/campeonatos/{{ $campeonato->id }}/chat/{{ $item->atleta_id }}')
                                                        .then(res => res.json())
                                                        .then(data => mensagens = data);
                                                "
                                                class="w-full text-left bg-gray-700 hover:bg-gray-600 p-3 rounded-lg flex justify-between items-center text-white transition"
                                            >
                                                <span>{{ $item->atleta->nome }}</span>
                                                <i class="fas fa-comments"></i>
                                            </button>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif

                            {{-- MODAL DO CHAT --}}
                            <div
                                x-show="chatAberto"
                                x-transition
                                class="fixed inset-0 flex items-center justify-center z-[60] bg-black bg-opacity-60"
                            >
                                <div @click.away="chatAberto = false" class="bg-gray-800 rounded-2xl shadow-xl w-full max-w-lg p-6 flex flex-col h-[80vh] relative">
                                    <button @click="chatAberto = false" class="absolute top-4 right-4 text-gray-400 hover:text-white">
                                        <i class="fas fa-times text-xl"></i>
                                    </button>

                                    <h2 class="text-xl font-bold text-red-500 mb-4">Chat com Atleta</h2>

                                    {{-- Histórico de mensagens --}}
                                    <div class="flex-1 overflow-y-auto bg-gray-900 p-3 rounded-lg space-y-3">
                                        <template x-for="msg in mensagens" :key="msg.id">
                                            <div class="flex" :class="msg.remetente_tipo === 'empresa' ? 'justify-end' : 'justify-start'">
                                                <div class="p-2 rounded-lg max-w-xs"
                                                    :class="msg.remetente_tipo === 'empresa' ? 'bg-red-600 text-white' : 'bg-gray-700 text-gray-200'">
                                                    <span x-text="msg.conteudo"></span>
                                                    <div class="text-xs text-gray-300 mt-1" x-text="msg.data_formatada"></div>
                                                </div>
                                            </div>
                                        </template>
                                    </div>

                                    <form @submit.prevent="
                                        fetch('{{ route('mensagens.store') }}', {
                                            method: 'POST',
                                            credentials: 'same-origin',
                                            headers: {
                                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                                'Content-Type': 'application/json'
                                            },
                                            body: JSON.stringify({
                                                campeonato_id: {{ $campeonato->id }},
                                                atleta_id: atletaSelecionado,
                                                conteudo: $refs.conteudo.value
                                            })
                                        })
                                        .then(() => {
                                            window.location.reload(); // <- recarrega igual o atleta
                                        });" class="mt-4 flex space-x-2">
                                        <textarea x-ref="conteudo" rows="1"
                                            class="flex-1 p-2 rounded-lg bg-gray-900 text-gray-200 border border-gray-700 focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none resize-none"
                                            placeholder="Digite sua resposta..."></textarea>
                                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 rounded-lg">
                                            <i class="fas fa-paper-plane"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        {{-- Ações --}}
                        <div class="mt-6 flex justify-end space-x-2">
                            <a href="{{ route('campeonatos.edit', $campeonato->id) }}"
                            class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg shadow-md transition">
                                <i class="fas fa-edit mr-1"></i> Editar
                            </a>
                            <form action="{{ route('campeonatos.destroy', $campeonato->id) }}"
                                method="POST"
                                onsubmit="return confirm('Tem certeza que deseja excluir este campeonato?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg shadow-md transition">
                                    <i class="fas fa-trash mr-1"></i> Excluir
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="mt-6 flex justify-center">
        {{ $campeonatosAtivos->appends(request()->query())->links() }}
    </div>
@endif

<h2 class="text-xl font-semibold text-white mb-4 mt-8">Campeonatos Encerrados</h2>
@if($campeonatosEncerrados->isEmpty())
    <p class="text-gray-400">Nenhum campeonato ativo no momento.</p>
@else
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($campeonatosEncerrados as $campeonato)
            <div x-data="{ open: false }" class="group relative">
                {{-- Card --}}
                <div @click="open = true" class="cursor-pointer bg-gray-800 rounded-2xl shadow-lg border border-gray-700 overflow-hidden transform hover:scale-105 transition-all duration-300">
                    @if($campeonato->imagem)
                        <div class="h-48 w-full overflow-hidden">
                            <img src="{{ asset($campeonato->imagem) }}" alt="{{ $campeonato->nome }}"
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                        </div>
                    @endif
                    <div class="p-4">
                        <h2 class="text-lg font-semibold text-white mb-2">{{ $campeonato->nome }}</h2>
                        <p class="text-sm text-gray-400"><strong>Local:</strong> {{ $campeonato->local ?? 'Não informado' }}</p>
                        <p class="text-sm text-gray-400"><strong>Data:</strong> {{ $campeonato->data ? \Carbon\Carbon::parse($campeonato->data)->format('d/m/Y') : 'A definir' }}</p>
                        <p class="text-sm text-gray-400"><strong>Premiação:</strong> {{ $campeonato->premiacao ?? '-' }}</p>
                        <p class="text-sm text-gray-400"><strong>Modalidade:</strong> {{ $campeonato->modalidade ?? '-' }}</p>
                        <p class="text-sm text-gray-400"><strong>Inscritos:</strong>
                            {{ $campeonato->inscricoes->count() > 0 ? $campeonato->inscricoes->count() . ' inscritos' : 'Nenhum inscrito' }}
                        </p>
                        <span class="text-gray-400 font-semibold px-4 py-2 bg-gray-700 rounded-lg mt-2 inline-block">Encerrado</span>
                    </div>
                </div>

                {{-- Modal --}}
                <div x-show="open" x-transition
                    class="fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-50">
                    <div @click.away="open = false"
                        class="bg-gray-800 rounded-2xl shadow-xl max-w-lg w-full p-6 relative overflow-y-auto max-h-[90vh]"
                        x-data="{ aba: 'participantes' }">

                        {{-- Botão Fechar --}}
                        <button @click="open = false"
                                class="absolute top-4 right-4 text-gray-400 hover:text-white">
                            <i class="fas fa-times text-xl"></i>
                        </button>

                        {{-- Imagem --}}
                        @if($campeonato->imagem)
                            <img src="{{ asset($campeonato->imagem) }}"
                                alt="{{ $campeonato->nome }}"
                                class="w-full h-64 object-cover rounded-xl mb-4">
                        @endif

                        {{-- Cabeçalho --}}
                        <h2 class="text-2xl font-bold text-red-500 mb-2">{{ $campeonato->nome }}</h2>
                        <p class="text-gray-300 mb-1"><strong>Local:</strong> {{ $campeonato->local ?? 'Não informado' }}</p>
                        <p class="text-gray-300 mb-1"><strong>Data:</strong> {{ $campeonato->data ? \Carbon\Carbon::parse($campeonato->data)->format('d/m/Y') : 'A definir' }}</p>
                        <p class="text-gray-300 mb-1"><strong>Premiação:</strong> {{ $campeonato->premiacao ?? '-' }}</p>
                        <p class="text-gray-300 mb-1"><strong>Modalidade:</strong> {{ $campeonato->modalidade ?? '-' }}</p>
                        <p class="text-gray-300 mb-1"><strong>Empresa:</strong> {{ $campeonato->empresa->nome_empresa ?? '-' }}</p>
                        <p class="text-gray-300 mt-2"><strong>Descrição:</strong> {{ $campeonato->descricao ?? '-' }}</p>

                        {{-- Abas --}}
                        <div class="mt-6 flex space-x-2 border-b border-gray-600">
                            <button @click="aba = 'participantes'"
                                    :class="aba === 'participantes' ? 'text-red-500 border-b-2 border-red-500' : 'text-gray-400'"
                                    class="px-3 py-2 font-semibold">
                                Participantes
                            </button>
                            <button @click="aba = 'mensagens'"
                                    :class="aba === 'mensagens' ? 'text-red-500 border-b-2 border-red-500' : 'text-gray-400'"
                                    class="px-3 py-2 font-semibold">
                                Mensagens
                            </button>
                        </div>

                        {{-- Painel Participantes --}}
                        <div x-show="aba === 'participantes'" class="mt-4">
                            <h3 class="text-gray-300 font-semibold mb-2">Atletas Inscritos</h3>
                            @if($campeonato->inscricoes->isEmpty())
                                <p class="text-gray-400">Nenhum inscrito ainda.</p>
                            @else
                                <ul class="text-gray-300 list-disc list-inside max-h-64 overflow-y-auto">
                                    @foreach($campeonato->inscricoes as $inscricao)
                                        <li class="flex justify-between items-center">
                                            <span>{{ $inscricao->atleta->nome }} - {{ $inscricao->atleta->cpf }}</span>

                                            @if($inscricao->status === 'presente')
                                                <span class="text-green-400 font-semibold">Presente</span>
                                            @elseif($inscricao->status === 'ausente')
                                                <span class="text-red-400 font-semibold">Ausente</span>
                                            @else
                                                <span class="text-gray-400 font-semibold">—</span>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>


                        {{-- Painel Mensagens --}}
                        <div x-show="aba === 'mensagens'" class="mt-4">
                            <h3 class="text-gray-300 font-semibold mb-2">Mensagens dos Atletas</h3>
                            @php
                                $mensagens = \App\Models\Mensagem::where('campeonato_id', $campeonato->id)
                                    ->with('atleta')
                                    ->latest()
                                    ->get();
                            @endphp

                            @if($mensagens->isEmpty())
                                <p class="text-gray-400">Nenhuma mensagem recebida ainda.</p>
                            @else
                                <ul class="space-y-2 max-h-64 overflow-y-auto">
                                    @foreach($mensagens as $msg)
                                        <li class="bg-gray-700 p-3 rounded-lg text-gray-200">
                                            <strong>{{ $msg->atleta->nome }}</strong>:
                                            {{ $msg->conteudo }}
                                            <span class="block text-sm text-gray-400 mt-1">
                                                {{ $msg->created_at->format('d/m/Y H:i') }}
                                            </span>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="mt-6 flex justify-center">
        {{ $campeonatosEncerrados->appends(request()->query())->links() }}
    </div>
@endif
@endsection
