@extends('atleta.layout')

@section('content')
<h2 class="text-2xl font-bold text-red-500 mb-6">Meus Dados</h2>
@php
    $camposObrigatorios = ['telefone', 'data_nascimento', 'cep', 'endereco', 'numero', 'cidade', 'estado'];
    $cadastroIncompleto = false;
    foreach ($camposObrigatorios as $campo) {
        if (empty($atleta->$campo)) {
            $cadastroIncompleto = true;
            break;
        }
    }
@endphp
@if ($cadastroIncompleto)
    <div class="mb-6 p-4 rounded-xl bg-red-900/40 border border-red-600 text-red-400 flex items-center gap-3">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M12 9v2m0 4h.01M4.93 4.93a10.97 10.97 0 0115.54 0 10.97 10.97 0 010 15.54 10.97 10.97 0 01-15.54 0 10.97 10.97 0 010-15.54z" />
        </svg>
        <span class="font-semibold text-sm sm:text-base">
            Atenção: seus dados cadastrais não estão completos. Por favor, completo suas informações.
        </span>
    </div>
@endif

<div class="space-y-8 max-w-4xl mx-auto">

<!-- Informações Pessoais -->
    <div class="bg-gray-800 rounded-2xl shadow-lg p-6 border border-gray-700 transition">
        <h3 class="text-gray-300 font-semibold mb-4">Informações Pessoais</h3>
        <form action="{{ route('atleta.atualizar-dados') }}" method="POST" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="text-gray-400 mb-1 block">Nome</label>
                    <input type="text" name="nome" value="{{ $atleta->nome }}"
                        class="w-full p-3 rounded-xl bg-gray-900 text-gray-200 border border-gray-700
                        focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none">
                </div>

                <div>
                    <label class="text-gray-400 mb-1 block">E-mail</label>
                    <input type="email" name="email" value="{{ $atleta->email }}"
                        class="w-full p-3 rounded-xl bg-gray-900 text-gray-200 border border-gray-700
                        focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none">
                </div>

                <div>
                    <label class="text-gray-400 mb-1 block">CPF</label>
                    <input type="text" name="cpf" id="cpf" value="{{ $atleta->cpf }}"
                        class="w-full p-3 rounded-xl bg-gray-900 text-gray-200 border border-gray-700
                        focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none">
                </div>

                <div>
                    <label class="text-gray-400 mb-1 block">Telefone</label>
                    <input type="text" name="telefone" id="telefone" value="{{ $atleta->telefone ?? '' }}"
                        class="w-full p-3 rounded-xl bg-gray-900 text-gray-200 border border-gray-700
                        focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none"
                        placeholder="(00) 00000-0000">
                </div>

                <div>
                    <label class="text-gray-400 mb-1 block">Data de Nascimento</label>
                    <input type="date" name="data_nascimento" value="{{ $atleta->data_nascimento ?? '' }}"
                        class="w-full p-3 rounded-xl bg-gray-900 text-gray-200 border border-gray-700
                        focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none">
                </div>
            </div>

            <hr class="border-gray-700 my-4">

            <!-- Endereço -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="md:col-span-1">
                    <label class="text-gray-400 mb-1 block">CEP</label>
                    <input type="text" name="cep" id="cep" value="{{ $atleta->cep ?? '' }}"
                        placeholder="00000-000"
                        class="w-full p-3 rounded-xl bg-gray-900 text-gray-200 border border-gray-700
                        focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none">
                </div>

                <div class="md:col-span-2">
                    <label class="text-gray-400 mb-1 block">Endereço</label>
                    <input type="text" name="endereco" id="endereco" value="{{ $atleta->endereco ?? '' }}"
                        class="w-full p-3 rounded-xl bg-gray-900 text-gray-200 border border-gray-700
                        focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none">
                </div>

                <div>
                    <label class="text-gray-400 mb-1 block">Número</label>
                    <input type="text" name="numero" id="numero" value="{{ $atleta->numero ?? '' }}"
                        placeholder="Ex: 123"
                        class="w-full p-3 rounded-xl bg-gray-900 text-gray-200 border border-gray-700
                        focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none">
                </div>

                <div>
                    <label class="text-gray-400 mb-1 block">Cidade</label>
                    <input type="text" name="cidade" id="cidade" value="{{ $atleta->cidade ?? '' }}"
                        class="w-full p-3 rounded-xl bg-gray-900 text-gray-200 border border-gray-700
                        focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none">
                </div>

                <div>
                    <label class="text-gray-400 mb-1 block">Estado</label>
                    <input type="text" name="estado" id="estado" value="{{ $atleta->estado ?? '' }}"
                        class="w-full p-3 rounded-xl bg-gray-900 text-gray-200 border border-gray-700
                        focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none">
                </div>
            </div>


            <div class="flex justify-end pt-4">
                <button type="submit"
                    class="bg-red-500 hover:bg-red-600 text-white font-semibold py-3 px-8 rounded-xl shadow-md transition">
                    Atualizar Dados
                </button>
            </div>
        </form>
    </div>
    <!-- Trocar Senha -->
    <div class="bg-gray-800 rounded-2xl shadow-lg p-6 border border-gray-700 transition">
        <h3 class="text-gray-300 font-semibold mb-4">Trocar Senha</h3>
        <form action="{{ route('atleta.atualizar-senha') }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="text-gray-400 mb-1 block">Senha Atual</label>
                    <input type="password" name="senha_atual"
                        class="w-full p-3 rounded-xl bg-gray-900 text-gray-200 border border-gray-700
                        focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none">
                </div>

                <div>
                    <label class="text-gray-400 mb-1 block">Nova Senha</label>
                    <input type="password" name="nova_senha"
                        class="w-full p-3 rounded-xl bg-gray-900 text-gray-200 border border-gray-700
                        focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none">
                </div>

                <div>
                    <label class="text-gray-400 mb-1 block">Confirmar Senha</label>
                    <input type="password" name="nova_senha_confirmation"
                        class="w-full p-3 rounded-xl bg-gray-900 text-gray-200 border border-gray-700
                        focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none">
                </div>
            </div>

            <div class="flex justify-end mt-4">
                <button type="submit"
                    class="bg-red-500 hover:bg-red-600 text-white font-semibold py-2 px-6 rounded-xl transition">
                    Atualizar Senha
                </button>
            </div>
        </form>
    </div>
    <div class="bg-gray-800 rounded-2xl shadow-lg border border-gray-700 transition">
        <button id="togglePanel" class="w-full text-left p-6 flex justify-between items-center hover:bg-gray-700 transition">
            <span class="text-gray-300 font-semibold text-lg">Avaliações e Fale Conosco</span>
            <svg id="arrowIcon" class="w-6 h-6 text-gray-400 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
        </button>

        <div id="panelContent" class="px-6 pb-6 hidden">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Avaliações do Site -->
                <div class="bg-gray-900 rounded-xl shadow-inner p-6 border border-gray-700 transition hover:border-red-500">
                    <h3 class="text-gray-300 font-semibold mb-4">Avaliações do Site</h3>
                    <form action="{{ route('atleta.enviar-avaliacao') }}" method="POST" class="space-y-4">
                        @csrf
                        <div class="flex items-center gap-4 mb-2">
                            <label class="text-gray-400">Nota:</label>
                            <div id="starRating" class="flex gap-1 cursor-pointer">
                                @for($i=1; $i<=5; $i++)
                                    <svg data-value="{{ $i }}" class="star w-8 h-8 text-gray-500 hover:text-yellow-400 transition" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.963a1 1 0 00.95.69h4.184c.969 0 1.371 1.24.588 1.81l-3.39 2.464a1 1 0 00-.364 1.118l1.287 3.963c.3.921-.755 1.688-1.54 1.118l-3.39-2.464a1 1 0 00-1.175 0l-3.39 2.464c-.784.57-1.838-.197-1.539-1.118l1.287-3.963a1 1 0 00-.364-1.118L2.044 9.39c-.783-.57-.38-1.81.588-1.81h4.184a1 1 0 00.95-.69l1.286-3.963z"/>
                                    </svg>
                                @endfor
                            </div>
                            <input type="hidden" name="nota" id="nota">
                        </div>
                        <div>
                            <label class="text-gray-400 mb-1 block">Comentário (opcional)</label>
                            <textarea name="comentario" rows="3" class="w-full p-3 rounded-xl bg-gray-900 text-gray-200 border border-gray-700"></textarea>
                        </div>
                        <div class="flex justify-end">
                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-semibold py-2 px-6 rounded-xl transition">
                                Enviar Avaliação
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Fale Conosco -->
                <div class="bg-gray-900 rounded-xl shadow-inner p-6 border border-gray-700 transition hover:border-red-500">
                    <h3 class="text-gray-300 font-semibold mb-4">Fale Conosco</h3>
                    <form action="{{ route('atleta.fale-conosco') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="text-gray-400 mb-1 block">Nome</label>
                            <input type="text" name="nome" class="w-full p-3 rounded-xl bg-gray-900 text-gray-200 border border-gray-700" required>
                        </div>
                        <div>
                            <label class="text-gray-400 mb-1 block">E-mail</label>
                            <input type="email" name="email" class="w-full p-3 rounded-xl bg-gray-900 text-gray-200 border border-gray-700">
                        </div>
                        <div>
                            <label class="text-gray-400 mb-1 block">Mensagem</label>
                            <textarea name="mensagem" rows="4" class="w-full p-3 rounded-xl bg-gray-900 text-gray-200 border border-gray-700" required></textarea>
                        </div>
                        <div class="flex justify-end">
                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-semibold py-2 px-6 rounded-xl transition">
                                Enviar Mensagem
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>

</div>

<script>
    const toggleButton = document.getElementById('togglePanel');
    const panelContent = document.getElementById('panelContent');
    const arrowIcon = document.getElementById('arrowIcon');

    toggleButton.addEventListener('click', () => {
        panelContent.classList.toggle('hidden');
        arrowIcon.classList.toggle('rotate-180');
    });

    const stars = document.querySelectorAll('#starRating .star');
    const notaInput = document.getElementById('nota');
    stars.forEach(star => {
        star.addEventListener('click', () => {
            const value = star.dataset.value;
            notaInput.value = value;
            stars.forEach(s => {
                s.classList.remove('text-yellow-400');
                s.classList.add('text-gray-500');
            });
            for(let i=0;i<value;i++){
                stars[i].classList.add('text-yellow-400');
            }
        });
    });


     // Máscara CPF
    const cpfInput = document.getElementById('cpf');
    cpfInput.addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        if (value.length > 11) value = value.slice(0, 11);
        value = value.replace(/(\d{3})(\d)/, '$1.$2');
        value = value.replace(/(\d{3})(\d)/, '$1.$2');
        value = value.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
        e.target.value = value;
    });

    // Máscara Telefone
    const telefoneInput = document.getElementById('telefone');
    telefoneInput.addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        if (value.length > 11) value = value.slice(0, 11);
        if (value.length > 6) {
            value = value.replace(/^(\d{2})(\d{5})(\d{0,4}).*/, '($1) $2-$3');
        } else if (value.length > 2) {
            value = value.replace(/^(\d{2})(\d{0,5}).*/, '($1) $2');
        } else {
            value = value.replace(/^(\d*)/, '($1');
        }
        e.target.value = value;
    });

    // Máscara CEP + Busca automática (ViaCEP)
    const cepInput = document.getElementById('cep');
    cepInput.addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        if (value.length > 8) value = value.slice(0, 8);
        if (value.length > 5) {
            value = value.replace(/^(\d{5})(\d{0,3})/, '$1-$2');
        }
        e.target.value = value;
    });

    cepInput.addEventListener('blur', function() {
        const cep = cepInput.value.replace(/\D/g, '');
        if (cep.length === 8) {
            fetch(`https://viacep.com.br/ws/${cep}/json/`)
                .then(res => res.json())
                .then(data => {
                    if (!data.erro) {
                        document.getElementById('endereco').value = data.logradouro || '';
                        document.getElementById('cidade').value = data.localidade || '';
                        document.getElementById('estado').value = data.uf || '';
                        // NÃO alteramos o campo 'numero' (o usuário deve preencher)
                    } else {
                        alert('CEP não encontrado.');
                    }
                })
                .catch(() => alert('Erro ao buscar o CEP.'));
        }
    });
</script>
@endsection
