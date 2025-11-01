@extends('layouts.app')

@section('content')
<div class="flex justify-center items-center min-h-screen bg-black text-white px-4">
    <div class="w-full max-w-lg bg-gray-900 p-10 rounded-2xl shadow-2xl">
        <h2 class="text-3xl font-bold text-center mb-8 text-red-500">Cadastro - Empresa</h2>
        <form action="{{ route('register.empresa') }}" method="POST" class="space-y-6" id="form-empresa">
            @csrf

            <!-- Nome da Empresa -->
            <div>
                <label class="block text-sm mb-2">Nome da Empresa</label>
                <input type="text" name="nome_empresa" class="w-full px-4 py-3 rounded-xl bg-gray-800 border border-gray-700 focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none text-white" placeholder="Digite o nome da empresa" required>
            </div>

            <!-- E-mail -->
            <div>
                <label class="block text-sm mb-2">E-mail</label>
                <input type="email" name="email" class="w-full px-4 py-3 rounded-xl bg-gray-800 border border-gray-700 focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none text-white" placeholder="Digite seu e-mail" required>
            </div>

            <!-- CNPJ -->
            <div>
                <label class="block text-sm mb-2">CNPJ</label>
                <input type="text" name="cnpj" id="cnpj" maxlength="18" class="w-full px-4 py-3 rounded-xl bg-gray-800 border border-gray-700 focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none text-white" placeholder="00.000.000/0000-00" required>
                <p id="error-cnpj" class="text-red-500 text-xs mt-1 hidden">CNPJ inválido</p>
            </div>

            <!-- Senha -->
            <div>
                <label class="block text-sm mb-2">Senha</label>
                <input type="password" name="password" id="password" class="w-full px-4 py-3 rounded-xl bg-gray-800 border border-gray-700 focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none text-white" placeholder="Digite sua senha" required>
            </div>

            <!-- Confirmar Senha -->
            <div>
                <label class="block text-sm mb-2">Confirmar Senha</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="w-full px-4 py-3 rounded-xl bg-gray-800 border border-gray-700 focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none text-white" placeholder="Repita a senha" required>
                <p id="error-password" class="text-red-500 text-xs mt-1 hidden">As senhas não coincidem</p>
            </div>

            <button type="submit" class="w-full bg-yellow-500 text-black py-3 rounded-xl font-semibold hover:bg-yellow-600 transition">
                Cadastrar Empresa
            </button>
        </form>
    </div>
</div>

<script>
    // Máscara CNPJ
    const cnpjInput = document.getElementById('cnpj');
    cnpjInput.addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        if (value.length > 14) value = value.slice(0, 14);
        value = value.replace(/^(\d{2})(\d)/, '$1.$2');
        value = value.replace(/^(\d{2})\.(\d{3})(\d)/, '$1.$2.$3');
        value = value.replace(/\.(\d{3})(\d)/, '.$1/$2');
        value = value.replace(/(\d{4})(\d{1,2})$/, '$1-$2');
        e.target.value = value;
    });

    // Validação de senha e CNPJ
    document.getElementById("form-empresa").addEventListener("submit", function(e){
        const senha = document.getElementById("password").value;
        const confirmar = document.getElementById("password_confirmation").value;
        const errorPass = document.getElementById("error-password");
        const cnpj = document.getElementById("cnpj").value.replace(/\D/g, '');
        const errorCnpj = document.getElementById("error-cnpj");
        let valid = true;

        if(senha !== confirmar){
            errorPass.classList.remove("hidden");
            valid = false;
        } else { errorPass.classList.add("hidden"); }

        if(cnpj.length !== 14){
            errorCnpj.classList.remove("hidden");
            valid = false;
        } else { errorCnpj.classList.add("hidden"); }

        if(!valid) e.preventDefault();
    });
</script>
@endsection
