@extends('atleta.layout')

@section('content')
<h2 class="text-2xl font-bold text-red-500 mb-6">Meus Campeonatos</h2>

@php
    use Carbon\Carbon;

    $hoje = Carbon::today();

    $modalidadeSelecionada = request('modalidade');
    $dataInicial = request('data_inicial');
    $dataFinal = request('data_final');

    $query = $atleta->inscricoes()
        ->with('campeonato.empresa')
        ->whereHas('campeonato', function($q) use ($modalidadeSelecionada, $dataInicial, $dataFinal, $hoje) {
            if ($modalidadeSelecionada) {
                $q->where('modalidade', $modalidadeSelecionada);
            }
            if ($dataInicial) {
                $q->whereDate('data', '>=', Carbon::parse($dataInicial));
            }
            if ($dataFinal) {
                $q->whereDate('data', '<=', Carbon::parse($dataFinal));
            }
            // campeonatos ativos (sem data ou futura)
            $q->where(function($sub) use ($hoje) {
                $sub->whereNull('data')
                    ->orWhereDate('data', '>=', $hoje);
            });
        });

    // pagina todas as inscrições encontradas
    $inscricoes = $query->paginate(6, ['*'], 'campeonatos_page');

    // substitui a coleção interna do paginator apenas pelos campeonatos
    $campeonatosAtivos = $inscricoes->setCollection(
        $inscricoes->getCollection()->map(function($inscricao) {
            return $inscricao->campeonato;
        })
    );
@endphp


{{-- Filtros --}}
<form method="GET" class="mb-6 flex flex-wrap items-center gap-4">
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

@if($campeonatosAtivos->count() == 0)
    <p class="text-gray-400">Você não está inscrito em nenhum campeonato ativo.</p>
@else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($campeonatosAtivos as $campeonato)
            <div x-data="{ open: false, chatAberto: false }" class="bg-gray-800 rounded-xl shadow-lg p-4 border border-gray-700 cursor-pointer">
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
                    <div class="mt-2">
                        <button type="button"
                                class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded-lg text-sm transition"
                                @click.stop="open = true">Ver detalhes</button>
                    </div>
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
                        <p class="text-gray-300 mb-1"><strong>Empresa:</strong> {{ $campeonato->empresa->nome_empresa ?? 'Não informada' }}</p>
                        <p class="text-gray-300 mb-1"><strong>Local:</strong> {{ $campeonato->local ?? 'Não informado' }}</p>
                        <p class="text-gray-300 mb-1"><strong>Data:</strong> {{ $campeonato->data ? \Carbon\Carbon::parse($campeonato->data)->format('d/m/Y') : 'A definir' }}</p>
                        <p class="text-gray-300 mb-1"><strong>Modalidade:</strong> {{ $campeonato->modalidade ?? '-' }}</p>
                        <p class="text-gray-300 mb-1"><strong>Premiação:</strong> {{ $campeonato->premiacao ?? '-' }}</p>
                        <p class="text-gray-300 mt-2"><strong>Descrição:</strong> {{ $campeonato->descricao ?? '-' }}</p>

                        <div class="mt-6 text-center">
                            <button @click="chatAberto = true"
                                class="bg-red-600 hover:bg-red-700 text-white px-5 py-2 rounded-lg font-semibold transition">
                                <i class="fas fa-comments mr-2"></i> Enviar Mensagem
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Modal do chat -->
                <div x-show="chatAberto" x-transition class="fixed inset-0 flex items-center justify-center z-[60] bg-black bg-opacity-60">
                    <div @click.away="chatAberto = false" class="bg-gray-800 rounded-2xl shadow-xl max-w-lg w-full p-6 flex flex-col h-[80vh] relative">
                        <button @click="chatAberto = false" class="absolute top-4 right-4 text-gray-400 hover:text-white">
                            <i class="fas fa-times text-xl"></i>
                        </button>

                        <h2 class="text-xl font-bold text-red-500 mb-4">Chat com a Empresa</h2>

                        <!-- Histórico de mensagens -->
                        <div class="flex-1 overflow-y-auto bg-gray-900 p-3 rounded-lg space-y-3">
                            @php
                                $mensagens = \App\Models\Mensagem::where('campeonato_id', $campeonato->id)
                                    ->where('atleta_id', Auth::guard('atleta')->id())
                                    ->orderBy('created_at', 'asc')
                                    ->get();
                            @endphp

                            @foreach($mensagens as $msg)
                                <div class="flex {{ $msg->remetente_tipo === 'atleta' ? 'justify-end' : 'justify-start' }}">
                                    <div class="{{ $msg->remetente_tipo === 'atleta' ? 'bg-red-600' : 'bg-gray-700' }} text-white p-2 rounded-lg max-w-xs">
                                        {{ $msg->conteudo }}
                                        <div class="text-xs text-gray-300 mt-1">{{ $msg->created_at->format('d/m H:i') }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Formulário para enviar nova mensagem -->
                        <form action="{{ route('mensagens.store') }}" method="POST" class="mt-4 flex space-x-2">
                            @csrf
                            <input type="hidden" name="campeonato_id" value="{{ $campeonato->id }}">
                            <textarea name="conteudo" rows="1"
                                class="flex-1 p-2 rounded-lg bg-gray-900 text-gray-200 border border-gray-700 focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none resize-none"
                                placeholder="Digite sua mensagem..."></textarea>
                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 rounded-lg">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="mt-8 flex justify-center">
        {{ $campeonatosAtivos->appends(request()->query())->links() }}
    </div>

@endif

<h2 class="text-2xl font-bold text-red-500 mt-12 mb-6">Meus Agendamentos de Arena</h2>

{{-- Filtros --}}
<form method="GET" class="mb-6 flex flex-wrap items-center gap-4">
    <label class="text-gray-300 font-semibold">Nome da Arena:</label>
    <input type="text" name="nome" value="{{ request('nome') }}"
           class="p-2 rounded-lg bg-gray-900 text-gray-200 border border-gray-700 focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none">

    <label class="text-gray-300 font-semibold">Modalidade:</label>
    <select name="modalidade" class="p-2 rounded-lg bg-gray-900 text-gray-200 border border-gray-700 focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none">
        <option value="">Todas</option>
        @php
            $modalidades = ['Futebol', 'Vôlei', 'Basquete',  'Natação', 'Handebol', 'Futevôlei'];
        @endphp
        @foreach($modalidades as $m)
            <option value="{{ $m }}" {{ request('modalidade') == $m ? 'selected' : '' }}>{{ $m }}</option>
        @endforeach
    </select>

    <label class="text-gray-300 font-semibold">Estado:</label>
    <select name="estado" class="p-2 rounded-lg bg-gray-900 text-gray-200 border border-gray-700 focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none">
        <option value="">Todos</option>
        @foreach($estados as $e)
            <option value="{{ $e }}" {{ request('estado') == $e ? 'selected' : '' }}>{{ $e }}</option>
        @endforeach
    </select>

    <label class="text-gray-300 font-semibold">Empresa:</label>
    <select name="empresa" class="p-2 rounded-lg bg-gray-900 text-gray-200 border border-gray-700 focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none">
        <option value="">Todas</option>
        @foreach($empresas as $empresa)
            <option value="{{ $empresa->id }}" {{ request('empresa') == $empresa->id ? 'selected' : '' }}>{{ $empresa->nome_empresa }}</option>
        @endforeach
    </select>

    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition">Filtrar</button>
</form>

@if($agendamentos->count() == 0)
    <p class="text-gray-400">Você não possui agendamentos futuros.</p>
@else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($agendamentos as $agendamento)
            @php $arena = $agendamento->arena; @endphp
            <div x-data="{ open: false }" class="bg-gray-800 rounded-xl shadow-lg p-4 border border-gray-700 cursor-pointer">
                <div @click="open = true">
                    @if($arena->imagem)
                        <img src="{{ asset($arena->imagem) }}" alt="{{ $arena->nome }}" class="rounded-xl mb-3 h-40 w-full object-cover">
                    @endif
                    <h3 class="text-lg font-semibold text-white">{{ $arena->nome }}</h3>
                    <p class="text-sm text-gray-400"><strong>Data:</strong> {{ \Carbon\Carbon::parse($agendamento->data)->format('d/m/Y') }}</p>
                    <p class="text-sm text-gray-400"><strong>Horário:</strong> {{ $agendamento->horario }}</p>
                    <p class="text-sm text-gray-400"><strong>Modalidade:</strong> {{ $arena->modalidade ?? '-' }}</p>
                    <div class="mt-2">
                        <button type="button"
                                class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded-lg text-sm transition"
                                @click.stop="open = true">Ver detalhes</button>
                    </div>
                </div>

                {{-- Modal Arena --}}
                <div x-show="open" x-transition class="fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-50">
                    <div @click.away="open = false" class="bg-gray-900 rounded-2xl shadow-2xl max-w-lg w-full p-6 relative">
                        <button @click="open = false" class="absolute top-4 right-4 text-gray-400 hover:text-white">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                        @if($arena->imagem)
                            <img src="{{ asset($arena->imagem) }}" alt="{{ $arena->nome }}" class="w-full h-64 object-cover rounded-xl mb-4">
                        @endif
                        <h2 class="text-2xl font-bold text-red-500 mb-2">{{ $arena->nome }}</h2>
                        <p class="text-gray-300 mb-1"><strong>Empresa:</strong>  {{ $arena->empresa->nome_empresa ?? 'Não informada' }}</p>
                        <p class="text-gray-300 mb-1"><strong>Estado:</strong> {{ $arena->cidade_estado ?? '-' }}</p>
                        <p class="text-gray-300 mb-1"><strong>Modalidade:</strong> {{ $arena->modalidade ?? '-' }}</p>
                        <p class="text-gray-300 mb-1"><strong>Descrição:</strong> {{ $arena->descricao ?? '-' }}</p>
                        <p class="text-gray-300 mb-1"><strong>Endereço:</strong> {{ $arena->endereco ?? '-' }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="mt-8 flex justify-center">
        {{ $agendamentos->appends(request()->query())->links() }}
    </div>
@endif


@endsection
