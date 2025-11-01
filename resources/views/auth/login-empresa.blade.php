@extends('layouts.app')

@section('content')
<div class="flex justify-center items-center min-h-screen bg-black text-white px-4">
    <div class="w-full max-w-lg bg-gray-900 p-10 rounded-2xl shadow-2xl">
        <h2 class="text-3xl font-bold text-center mb-8 text-red-500">Login - Empresa</h2>
        <form action="{{ route('login.empresa.post') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label class="block text-sm mb-2">E-mail</label>
                <input type="email" name="email" class="w-full px-4 py-3 rounded-xl bg-gray-800 border border-gray-700 focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none text-white" placeholder="Digite seu e-mail" required>
            </div>

            <div>
                <label class="block text-sm mb-2">Senha</label>
                <input type="password" name="password" class="w-full px-4 py-3 rounded-xl bg-gray-800 border border-gray-700 focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none text-white" placeholder="Digite sua senha" required>
            </div>

            <button type="submit" class="w-full bg-yellow-500 text-black py-3 rounded-xl font-semibold hover:bg-yellow-600 transition">
                Entrar
            </button>
        </form>
    </div>
</div>
@endsection
