@extends('empresa.layout')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<h2 class="text-2xl font-bold text-red-500 mb-6">Dashboard</h2>

<!-- Filtro de mês/ano -->
<form method="GET" class="flex gap-4 mb-6">
    <select name="mes" class="bg-gray-800 text-white rounded p-2">
    @foreach(range(1,12) as $m)
        <option value="{{ $m }}" {{ $m == $mes ? 'selected' : '' }}>
            {{ \Carbon\Carbon::create()->month($m)->locale('pt_BR')->translatedFormat('F') }}
        </option>
    @endforeach
</select>

    <select name="ano" class="bg-gray-800 text-white rounded p-2">
        @foreach(range(date('Y'), date('Y')+1) as $y)
            <option value="{{ $y }}" {{ $y == $ano ? 'selected' : '' }}>{{ $y }}</option>
        @endforeach
    </select>
    <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded">Filtrar</button>
</form>

<!-- Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-gray-800 rounded-xl shadow-md p-6 hover:bg-gray-700 transition">
        <h3 class="text-gray-400 font-medium">Campeonatos do Mês</h3>
        <p class="text-3xl font-bold text-red-500 mt-2">{{ $totalCampeonatos }}</p>
    </div>

    <div class="bg-gray-800 rounded-xl shadow-md p-6 hover:bg-gray-700 transition">
        <h3 class="text-gray-400 font-medium">Inscrições no Mês</h3>
        <p class="text-3xl font-bold text-red-500 mt-2">{{ $totalInscricoes }}</p>
    </div>

    <div class="bg-gray-800 rounded-xl shadow-md p-6 hover:bg-gray-700 transition">
        <h3 class="text-gray-400 font-medium">Agendamentos do Mês</h3>
        <p class="text-3xl font-bold text-red-500 mt-2">{{ $totalAgendamentos }}</p>
    </div>
</div>

<!-- Campeonatos do mês -->
<div class="bg-gray-800 rounded-xl shadow-md p-6 mb-8 hover:bg-gray-700 transition">
    <h3 class="text-gray-400 font-medium mb-4">Campeonatos deste mês</h3>
    @if($campeonatosMes->isEmpty())
        <p class="text-gray-400">Nenhum campeonato neste mês.</p>
    @else
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="text-gray-400 border-b border-gray-700">
                    <th class="py-2">Campeonato</th>
                    <th class="py-2">Data</th>
                    <th class="py-2">Local</th>
                    <th class="py-2">Modalidade</th>
                    <th class="py-2">Inscrições</th>
                </tr>
            </thead>
            <tbody class="text-gray-300">
                @foreach($campeonatosMes as $campeonato)
                    <tr class="border-b border-gray-700 hover:bg-gray-700">
                        <td class="py-2">{{ $campeonato->nome }}</td>
                        <td class="py-2">{{ \Carbon\Carbon::parse($campeonato->data)->format('d/m/Y') }}</td>
                        <td class="py-2">{{ $campeonato->local }}</td>
                        <td class="py-2">{{ $campeonato->modalidade }}</td>
                        <td class="py-2">{{ $campeonato->inscricoes->count() }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

<!-- Gráfico placeholder -->
<div class="bg-gray-800 rounded-xl shadow-md p-6 mb-8 hover:bg-gray-700 transition ">
    <h3 class="text-gray-400 font-medium mb-4">Gráfico de Inscrições por Campeonato</h3>
    <canvas id="inscricoesChart" style="width: 100%; height: 150px;"></canvas>
</div>


<!-- Próximos campeonatos -->
<div class="bg-gray-800 rounded-xl shadow-md p-6 mb-8 hover:bg-gray-700 transition">
    <h3 class="text-gray-400 font-medium mb-4">Campeonatos do próximo mês</h3>
    @if($campeonatosProximo->isEmpty())
        <p class="text-gray-400">Nenhum campeonato programado para o próximo mês.</p>
    @else
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="text-gray-400 border-b border-gray-700">
                    <th class="py-2">Campeonato</th>
                    <th class="py-2">Data</th>
                    <th class="py-2">Local</th>
                    <th class="py-2">Modalidade</th>
                    <th class="py-2">Inscrições</th>
                </tr>
            </thead>
            <tbody class="text-gray-300">
                @foreach($campeonatosProximo as $campeonato)
                    <tr class="border-b border-gray-700 hover:bg-gray-700">
                        <td class="py-2">{{ $campeonato->nome }}</td>
                        <td class="py-2">{{ \Carbon\Carbon::parse($campeonato->data)->format('d/m/Y') }}</td>
                        <td class="py-2">{{ $campeonato->local }}</td>
                        <td class="py-2">{{ $campeonato->modalidade }}</td>
                        <td class="py-2">{{ $campeonato->inscricoes->count() }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

<!-- Agendamentos do mês -->
@php
    $porPagina = 10;
    $paginaAtual = request()->get('pagina', 1);
    $total = $agendamentosMes->count();
    $inicio = ($paginaAtual - 1) * $porPagina;
    $paginas = ceil($total / $porPagina);

    $agendamentosPaginados = $agendamentosMes->slice($inicio, $porPagina);
@endphp

<div class="bg-gray-800 rounded-xl shadow-md p-6 mb-8 hover:bg-gray-700 transition">
    <h3 class="text-gray-400 font-medium mb-4">Agendamentos deste mês</h3>

    @if($agendamentosPaginados->isEmpty())
        <p class="text-gray-400">Nenhum agendamento neste mês.</p>
    @else
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="text-gray-400 border-b border-gray-700">
                    <th class="py-2">Arena</th>
                    <th class="py-2">Atleta</th>
                    <th class="py-2">Data</th>
                    <th class="py-2">Horário</th>
                </tr>
            </thead>
            <tbody class="text-gray-300">
                @foreach($agendamentosPaginados as $agendamento)
                    <tr class="border-b border-gray-700 hover:bg-gray-700">
                        <td class="py-2">{{ $agendamento->arena->nome ?? '-' }}</td>
                        <td class="py-2">{{ $agendamento->atleta->nome ?? '-' }}</td>
                        <td class="py-2">{{ \Carbon\Carbon::parse($agendamento->data)->format('d/m/Y') }}</td>
                        <td class="py-2">{{ \Carbon\Carbon::parse($agendamento->horario)->format('H:i') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4 flex justify-center space-x-1 text-sm">
            @if($paginaAtual > 1)
                <a href="{{ request()->fullUrlWithQuery(['pagina' => $paginaAtual - 1]) }}"
                class="px-3 py-1 rounded-md bg-gray-700 text-gray-300 hover:bg-gray-600">&laquo;</a>
            @endif

            @for($i = 1; $i <= $paginas; $i++)
                @if($i == 1 || $i == $paginas || ($i >= $paginaAtual - 1 && $i <= $paginaAtual + 1))
                    <a href="{{ request()->fullUrlWithQuery(['pagina' => $i]) }}"
                    class="px-3 py-1 rounded-md {{ $i == $paginaAtual ? 'bg-gray-600 text-white' : 'bg-gray-700 text-gray-300 hover:bg-gray-600' }}">
                        {{ $i }}
                    </a>
                @elseif($i == 2 && $paginaAtual > 3)
                    <span class="px-2 text-gray-400">...</span>
                @elseif($i == $paginas - 1 && $paginaAtual < $paginas - 2)
                    <span class="px-2 text-gray-400">...</span>
                @endif
            @endfor

            @if($paginaAtual < $paginas)
                <a href="{{ request()->fullUrlWithQuery(['pagina' => $paginaAtual + 1]) }}"
                class="px-3 py-1 rounded-md bg-gray-700 text-gray-300 hover:bg-gray-600">&raquo;</a>
            @endif
        </div>
    @endif
</div>

<script>
    const ctx = document.getElementById('inscricoesChart').getContext('2d');
    const inscricoesChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($campeonatosNomes),
            datasets: [{
                label: 'Inscrições',
                data: @json($inscricoesCount),
                backgroundColor: 'rgba(239, 68, 68, 0.7)',
                borderColor: 'rgba(239, 68, 68, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.parsed.y + ' inscritos';
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
</script>

@endsection
