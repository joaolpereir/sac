@extends('layouts.app')

@section('content')
<section id="inicio" class="h-screen flex flex-col justify-center items-center text-center bg-gradient-to-b from-black to-gray-900 px-6">
    <h2 class="text-4xl md:text-6xl font-bold mb-6">
        Conectando <span class="text-red-600">Atletas</span> e <span class="text-red-600">Empresas</span>
    </h2>
    <p class="text-lg md:text-xl max-w-2xl mb-8 text-gray-300">
        A plataforma que une quem organiza e quem participa. Cadastre arenas, crie eventos e participe de competições esportivas em um só lugar.
    </p>

    <div class="flex flex-col md:flex-row gap-6 mt-4">
        <a href="{{ route('register.empresa.form') }}" class="px-8 py-4 bg-red-600 rounded-xl hover:bg-red-700 transition text-lg font-semibold">
            Sou Empresa
        </a>
        <a href="{{ route('register.atleta.form') }}" class="px-8 py-4 bg-white text-black rounded-xl hover:bg-gray-200 transition text-lg font-semibold">
            Sou Atleta
        </a>
    </div>
</section>

<section id="sobre" class="py-20 px-6 text-center bg-black">
    <h3 class="text-3xl font-bold text-red-600 mb-6">Sobre a SAC</h3>
    <p class="max-w-3xl mx-auto text-gray-300 text-lg mb-8">
        A <span class="font-semibold">Search Academy and Competitions (SAC)</span> é uma plataforma digital criada para aproximar atletas de empresas e academias esportivas.
        Nossa missão é facilitar a conexão entre quem busca treinar e competir, e quem oferece as melhores estruturas e eventos.
    </p>

    <div class="grid md:grid-cols-3 gap-10 max-w-6xl mx-auto mt-10">
        <div class="p-6 bg-gray-800 rounded-2xl shadow-lg">
            <h4 class="text-xl font-bold text-red-500 mb-2">Missão</h4>
            <p class="text-gray-300 text-sm">Promover o esporte e o bem-estar, conectando atletas e empresas em um ambiente digital moderno e eficiente.</p>
        </div>
        <div class="p-6 bg-gray-800 rounded-2xl shadow-lg">
            <h4 class="text-xl font-bold text-red-500 mb-2">Visão</h4>
            <p class="text-gray-300 text-sm">Ser a maior plataforma de conexão esportiva da América Latina até 2030, apoiando talentos e incentivando o crescimento do esporte.</p>
        </div>
        <div class="p-6 bg-gray-800 rounded-2xl shadow-lg">
            <h4 class="text-xl font-bold text-red-500 mb-2">Valores</h4>
            <p class="text-gray-300 text-sm">Respeito, transparência, colaboração, inovação e paixão pelo esporte.</p>
        </div>
    </div>
</section>

<section id="como-funciona" class="py-20 px-6 bg-gradient-to-b from-gray-900 to-black text-center">
    <h3 class="text-3xl font-bold text-red-600 mb-10">Como Funciona</h3>
    <div class="grid md:grid-cols-2 gap-12 max-w-5xl mx-auto">
        <div id="empresa" class="p-8 bg-gray-800 rounded-2xl shadow-lg">
            <h4 class="text-2xl font-bold text-white mb-4">Para Empresas</h4>
            <ul class="text-gray-300 text-left space-y-3">
                <li>🏟️ Cadastre arenas esportivas e gerencie reservas</li>
                <li>📅 Crie e administre eventos com facilidade</li>
                <li>📊 Acompanhe inscrições, resultados e relatórios</li>
                <li>🤝 Faça parcerias e divulgue sua marca</li>
            </ul>
            <a href="{{ route('register.empresa.form') }}" class="mt-6 inline-block px-6 py-3 bg-red-600 rounded-lg hover:bg-red-700 transition font-semibold">
                Cadastrar Minha Empresa
            </a>
        </div>

        <div id="atleta" class="p-8 bg-gray-800 rounded-2xl shadow-lg">
            <h4 class="text-2xl font-bold text-white mb-4">Para Atletas</h4>
            <ul class="text-gray-300 text-left space-y-3">
                <li>🏅 Participe de competições de diferentes modalidades</li>
                <li>📍 Encontre arenas e eventos próximos a você</li>
                <li>📝 Inscreva-se de forma rápida e segura</li>
                <li>📈 Acompanhe seu histórico e conquistas</li>
            </ul>
            <a href="{{ route('register.atleta.form') }}" class="mt-6 inline-block px-6 py-3 bg-white text-black rounded-lg hover:bg-gray-200 transition font-semibold">
                Criar Conta de Atleta
            </a>
        </div>
    </div>
</section>

<section id="vantagens" class="py-20 px-6 bg-black text-center">
    <h3 class="text-3xl font-bold text-red-600 mb-10">Por que Escolher a SAC?</h3>
    <div class="grid md:grid-cols-3 gap-10 max-w-6xl mx-auto">
        <div class="p-6 bg-gray-800 rounded-2xl shadow-lg">
            <h4 class="text-xl font-bold text-white mb-2">✔ Plataforma Segura</h4>
            <p class="text-gray-300">Todos os dados são protegidos com segurança e criptografia de ponta.</p>
        </div>
        <div class="p-6 bg-gray-800 rounded-2xl shadow-lg">
            <h4 class="text-xl font-bold text-white mb-2">🚀 Simples e Rápido</h4>
            <p class="text-gray-300">Interface intuitiva para facilitar o cadastro e a gestão de eventos e atletas.</p>
        </div>
        <div class="p-6 bg-gray-800 rounded-2xl shadow-lg">
            <h4 class="text-xl font-bold text-white mb-2">🌎 Comunidade Ativa</h4>
            <p class="text-gray-300">Milhares de usuários conectados trocando experiências e oportunidades.</p>
        </div>
    </div>
</section>

<section id="depoimentos" class="py-20 px-6 bg-gradient-to-b from-gray-900 to-black text-center">
    <h3 class="text-3xl font-bold text-red-600 mb-10">O que dizem nossos usuários</h3>
    <div class="grid md:grid-cols-3 gap-10 max-w-6xl mx-auto">
        <div class="p-6 bg-gray-800 rounded-2xl shadow-lg">
            <p class="text-gray-300 italic">“Graças à SAC, consegui encontrar torneios incríveis e fazer novos amigos no esporte!”</p>
            <h4 class="text-red-500 mt-4 font-semibold">— Lucas Ferreira, Atleta</h4>
        </div>
        <div class="p-6 bg-gray-800 rounded-2xl shadow-lg">
            <p class="text-gray-300 italic">“Gerenciar eventos nunca foi tão fácil. A plataforma é prática e eficiente.”</p>
            <h4 class="text-red-500 mt-4 font-semibold">— Maria Souza, Gestora de Arena</h4>
        </div>
        <div class="p-6 bg-gray-800 rounded-2xl shadow-lg">
            <p class="text-gray-300 italic">“Excelente suporte e interface intuitiva. Recomendo a todos os profissionais do esporte!”</p>
            <h4 class="text-red-500 mt-4 font-semibold">— João Almeida, Empresário</h4>
        </div>
    </div>
</section>

<section id="faq" class="py-20 px-6 bg-black text-center">
    <h3 class="text-3xl font-bold text-red-600 mb-10">Perguntas Frequentes</h3>
    <div class="max-w-3xl mx-auto text-left text-gray-300 space-y-6">
        <div>
            <h4 class="font-semibold text-white">Como posso me cadastrar?</h4>
            <p>Basta escolher se você é <span class="text-red-500">atleta</span> ou <span class="text-red-500">empresa</span> e preencher o formulário de cadastro.</p>
        </div>
        <div>
            <h4 class="font-semibold text-white">Há custos para usar a plataforma?</h4>
            <p>O cadastro é totalmente gratuito. Algumas funcionalidades premium podem ser oferecidas futuramente.</p>
        </div>
        <div>
            <h4 class="font-semibold text-white">Posso participar de vários eventos?</h4>
            <p>Sim! Você pode se inscrever em quantos eventos desejar, sem limite.</p>
        </div>
    </div>
</section>

<section id="contato" class="py-20 px-6 text-center bg-gradient-to-b from-gray-900 to-black">
    <h3 class="text-3xl font-bold text-red-600 mb-6">Fale Conosco</h3>
    <p class="text-gray-300 mb-8">Tem dúvidas ou sugestões? Entre em contato conosco.</p>
    <form class="max-w-2xl mx-auto space-y-4" action="{{ route('home.fale-conosco') }}" method="POST">
        @csrf
        <input type="text" name="nome" placeholder="Seu Nome" class="w-full p-3 rounded-lg text-black" required>
        <input type="email" name="email" placeholder="Seu Email" class="w-full p-3 rounded-lg text-black">
        <textarea placeholder="Sua Mensagem" name="mensagem" class="w-full p-3 rounded-lg text-black h-32" required></textarea>
        <button type="submit" class="px-6 py-3 bg-red-600 rounded-lg hover:bg-red-700 transition font-semibold">
            Enviar
        </button>
    </form>
</section>
@endsection
