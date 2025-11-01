<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SAC</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-black text-white font-sans flex items-center justify-center min-h-screen px-4">

    <div class="bg-gray-900 p-8 rounded-2xl shadow-lg w-full max-w-md">
        <h2 class="text-3xl font-bold text-center text-red-600 mb-6">Login</h2>

        <form id="loginForm" class="space-y-6">
            <!-- Email -->
            <div>
                <label class="block mb-2">Email</label>
                <input type="email" class="w-full p-3 rounded-lg text-black" placeholder="Digite seu email" required>
            </div>

            <!-- Senha -->
            <div>
                <label class="block mb-2">Senha</label>
                <div class="relative">
                    <input type="password" id="loginPassword" class="w-full p-3 rounded-lg text-black" placeholder="Digite sua senha" required>
                    <button type="button" onclick="togglePassword('loginPassword')" class="absolute right-3 top-3 text-gray-500">👁️</button>
                </div>
            </div>

            <!-- Botão -->
            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 transition p-3 rounded-lg font-semibold">Entrar</button>
        </form>

        <p class="text-center text-gray-400 mt-6">Não tem conta?
            <a href="/register" class="text-yellow-400 hover:underline">Cadastre-se</a>
        </p>
    </div>

    <script>
        function togglePassword(id) {
            const input = document.getElementById(id);
            input.type = input.type === "password" ? "text" : "password";
        }
    </script>
</body>
</html>
