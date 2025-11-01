<!DOCTYPE html>
<html lang="pt-BR" x-data="{ open: false }" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Área da atleta - SAC</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
</head>
<body class="bg-gray-900 text-white h-full">

    @php
        $atleta = Auth::guard('atleta')->user();
        $camposObrigatorios = ['telefone', 'data_nascimento', 'cep', 'endereco', 'numero', 'cidade', 'estado'];
        $cadastroIncompleto = false;

        foreach ($camposObrigatorios as $campo) {
            if (empty($atleta->$campo)) {
                $cadastroIncompleto = true;
                break;
            }
        }
    @endphp

    <!-- Topbar -->
    <header class="flex items-center justify-between px-6 py-4 bg-gray-900 border-b border-gray-800 fixed top-0 left-0 right-0 z-40">
        <!-- Botão abre/fecha -->
        <button @click="open = !open" class="text-red-600 text-2xl focus:outline-none">
            <template x-if="!open">
                <i class="fas fa-bars"></i>
            </template>
            <template x-if="open">
                <i class="fas fa-times"></i>
            </template>
        </button>

        <!-- Nome do usuário logado -->
        <div class="text-sm md:text-base font-semibold text-white">
            {{ $atleta->nome ?? 'Usuário' }}
        </div>
    </header>

    <!-- Sidebar -->
    <aside
        class="fixed top-0 left-0 w-64 h-full bg-gray-900 shadow-xl transform transition-transform duration-300 z-50"
        :class="open ? 'translate-x-0' : '-translate-x-full'"
    >
        <div class="p-4 border-b border-gray-700">
            <h2 class="text-xl font-bold text-red-600">SAC - Atleta</h2>
        </div>

        <nav class="mt-6 flex flex-col space-y-4 px-4">
            <a href="{{ route('atleta.dashboard') }}" class="hover:text-red-500 flex items-center">
                <i class="fas fa-home mr-2"></i> Home
            </a>
            <a href="{{ route('atleta.arenas.index') }}" class="hover:text-red-500 flex items-center">
                <i class="fas fa-futbol mr-2"></i> Arenas
            </a>
            <a href="{{ route('campeonatos') }}" class="hover:text-red-500 flex items-center">
                <i class="fas fa-calendar mr-2"></i> Campeonatos
            </a>

            {{-- Link "Meus Dados" com alerta se cadastro estiver incompleto --}}
            <a href="{{ route('atleta.meus-dados') }}"
               class="flex items-center {{ $cadastroIncompleto ? 'text-red-500 font-semibold animate-pulse' : 'hover:text-red-500' }}">
                <i class="fas fa-user mr-2"></i>
                Meus Dados
                @if ($cadastroIncompleto)
                    <i class="fas fa-exclamation-circle ml-2 text-red-400"></i>
                @endif
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="hover:text-red-500 flex items-center">
                    <i class="fas fa-sign-out-alt mr-2"></i> Sair
                </button>
            </form>
        </nav>
    </aside>

    <!-- Overlay escuro atrás do menu -->
    <div
        x-show="open"
        @click="open = false"
        class="fixed inset-0 bg-black bg-opacity-50 z-40"
        x-transition.opacity
    ></div>

    <!-- Conteúdo principal -->
    <main class="pt-20 px-6">
        @yield('content')
    </main>

    <!-- Toastify -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>

    <script>
        @if(session('success'))
            Toastify({
                text: "{{ session('success') }}",
                duration: 3000,
                gravity: "top",
                position: "right",
                backgroundColor: "green",
            }).showToast();
        @endif

        @if(session('error'))
            Toastify({
                text: "{{ session('error') }}",
                duration: 3000,
                gravity: "top",
                position: "right",
                backgroundColor: "red",
            }).showToast();
        @endif
    </script>

</body>
</html>
