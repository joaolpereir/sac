@extends('layouts.app')

@section('content')
<div class="flex justify-center items-center min-h-screen bg-black text-white px-4">
    <div class="w-full max-w-lg bg-gray-900 p-10 rounded-2xl shadow-2xl">
        <h2 class="text-3xl font-bold text-center mb-8 text-red-500">Cadastro - Atleta</h2>
        <form action="{{ route('register.atleta') }}" method="POST" class="space-y-6" id="form-atleta">
            @csrf

            <div>
                <label class="block text-sm mb-2">Nome do Atleta</label>
                <input type="text" name="nome" class="w-full px-4 py-3 rounded-xl bg-gray-800 border border-gray-700 focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none text-white" placeholder="Digite seu nome" required>
            </div>

            <div>
                <label class="block text-sm mb-2">E-mail</label>
                <input type="email" name="email" class="w-full px-4 py-3 rounded-xl bg-gray-800 border border-gray-700 focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none text-white" placeholder="Digite seu e-mail" required>
            </div>

            <div>
                <label class="block text-sm mb-2">CPF</label>
                <input type="text" name="cpf" id="cpf" maxlength="14" class="w-full px-4 py-3 rounded-xl bg-gray-800 border border-gray-700 focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none text-white" placeholder="000.000.000-00" required>
                <p id="error-cpf" class="text-red-500 text-xs mt-1 hidden">CPF inválido</p>
            </div>

            <div>
                <label class="block text-sm mb-2">Senha</label>
                <input type="password" name="password" id="password" class="w-full px-4 py-3 rounded-xl bg-gray-800 border border-gray-700 focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none text-white" placeholder="Digite sua senha" required>
            </div>

            <div>
                <label class="block text-sm mb-2">Confirmar Senha</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="w-full px-4 py-3 rounded-xl bg-gray-800 border border-gray-700 focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none text-white" placeholder="Repita a senha" required>
                <p id="error-password" class="text-red-500 text-xs mt-1 hidden">As senhas não coincidem</p>
            </div>

            <button type="submit" class="w-full bg-yellow-500 text-black py-3 rounded-xl font-semibold hover:bg-yellow-600 transition">
                Cadastrar Atleta
            </button>
        </form>
    </div>
</div>

<script>
    const cpfInput = document.getElementById('cpf');
    cpfInput.addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        if (value.length > 11) value = value.slice(0, 11);
        value = value.replace(/(\d{3})(\d)/, '$1.$2');
        value = value.replace(/(\d{3})(\d)/, '$1.$2');
        value = value.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
        e.target.value = value;
    });

    document.getElementById("form-atleta").addEventListener("submit", function(e){
        const senha = document.getElementById("password").value;
        const confirmar = document.getElementById("password_confirmation").value;
        const errorPass = document.getElementById("error-password");
        const cpf = document.getElementById("cpf").value.replace(/\D/g, '');
        const errorCpf = document.getElementById("error-cpf");
        let valid = true;

        if(senha !== confirmar){
            errorPass.classList.remove("hidden");
            valid = false;
        } else { errorPass.classList.add("hidden"); }

        if(cpf.length !== 11){
            errorCpf.classList.remove("hidden");
            valid = false;
        } else { errorCpf.classList.add("hidden"); }

        if(!valid) e.preventDefault();
    });
</script>
@endsection
