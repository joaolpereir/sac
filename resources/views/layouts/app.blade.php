<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SAC - Search Academy and Competitions</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-pbS99jR2xX2Fj4v0I5K3z2HgQ0hZoI0u+B/0g5lqXavqY1fHQQbGJ+8FK9S+UoIVy/1Ue20Bf9lVh6wT/TTxZQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body class="bg-black text-white font-sans">

    <header class="flex justify-between items-center px-6 py-4 bg-black shadow-md fixed w-full z-10">
        <h1>
            <a href="{{ route('home') }}" class="text-2xl font-bold text-red-600">SAC</a>
        </h1>

        <nav class="space-x-6 hidden md:flex">
            <a href="{{ route('home') }}#inicio" class="hover:text-red-500 transition">Início</a>
            <a href="{{ route('home') }}#sobre" class="hover:text-red-500 transition">Sobre</a>
            <a href="{{ route('home') }}#como-funciona" class="hover:text-red-500 transition">Como Funciona</a>
            <a href="{{ route('home') }}#contato" class="hover:text-red-500 transition">Contato</a>
        </nav>

        <div class="space-x-3 hidden md:flex">
            <div x-data="{ open: false }" class="relative inline-block">
                <button @click="open = !open" class="px-4 py-2 bg-red-600 rounded-lg hover:bg-red-700 transition flex items-center gap-1">
                    Login ▾
                </button>

                <div x-show="open" @click.outside="open = false"
                    x-transition
                    class="absolute bg-white text-black rounded-lg shadow-lg mt-2 w-40 right-0 z-50">
                    <a href="{{ route('login.empresa.form') }}" class="block px-4 py-2 hover:bg-gray-100">Empresa</a>
                    <a href="{{ route('login.atleta.form') }}" class="block px-4 py-2 hover:bg-gray-100">Atleta</a>
                </div>
            </div>


            <div x-data="{ open: false }" class="relative inline-block">
                <button @click="open = !open" class="px-4 py-2 bg-white text-black rounded-lg hover:bg-gray-200 transition flex items-center gap-1">
                    Cadastrar ▾
                </button>

                <div x-show="open" @click.outside="open = false"
                    x-transition
                    class="absolute bg-white text-black rounded-lg shadow-lg mt-2 w-40 right-0 z-50">
                    <a href="{{ route('register.empresa.form') }}" class="block px-4 py-2 hover:bg-gray-100">Empresa</a>
                    <a href="{{ route('register.atleta.form') }}" class="block px-4 py-2 hover:bg-gray-100">Atleta</a>
                </div>
            </div>
        </div>

        <button class="md:hidden text-white" id="menu-btn" aria-label="Abrir menu">☰</button>
    </header>

    <main class="pt-20">
        @yield('content')
    </main>

    <footer class="bg-black text-center py-6 border-t border-gray-700 mt-10">
        <p class="text-gray-400">&copy; 2025 SAC - Search Academy and Competitions</p>
    </footer>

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

    <script>
        const btn = document.getElementById('menu-btn');
        btn && btn.addEventListener('click', () => {
            let menu = document.getElementById('mobile-menu');
            if (!menu) {
                menu = document.createElement('div');
                menu.id = 'mobile-menu';
                menu.className = 'absolute top-16 left-0 right-0 bg-black p-4 md:hidden flex flex-col space-y-3 z-20';
                menu.innerHTML = `
                    <a href="{{ route('home') }}#inicio" class="block">Início</a>
                    <a href="{{ route('home') }}#sobre" class="block">Sobre</a>
                    <a href="{{ route('home') }}#como-funciona" class="block">Como Funciona</a>
                    <a href="{{ route('home') }}#contato" class="block">Contato</a>
                    <a href="{{ route('login.empresa.form') }}" class="block mt-2">Login Empresa</a>
                    <a href="{{ route('login.atleta.form') }}" class="block mt-2">Login Atleta</a>
                    <a href="{{ route('register.empresa.form') }}" class="block">Cadastrar Empresa</a>
                    <a href="{{ route('register.atleta.form') }}" class="block">Cadastrar Atleta</a>
                `;
                document.body.appendChild(menu);
            } else {
                menu.remove();
            }
        });
    </script>
</body>
</html>
