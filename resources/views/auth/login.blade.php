@extends('layouts.app')

@section('title', 'Login')

@section('content')

<div class="max-w-md mx-auto my-16 bg-white shadow-xl rounded-xl p-8">

    <h2 class="text-3xl font-bold text-center text-red-700 mb-2">
        Entrar
    </h2>

    <p class="text-center text-gray-600 mb-8">
        Acesse sua Área do Aluno.
    </p>

    @if(session('status'))

        <div class="mb-6 p-3 bg-green-100 text-green-700 rounded-lg">

            {{ session('status') }}

        </div>

    @endif

    <form method="POST" action="{{ route('login') }}">

        @csrf

        <div class="mb-5">

            <label for="email" class="block font-semibold mb-2">
                E-mail
            </label>

            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                class="w-full"
            >

            @error('email')

                <p class="text-red-600 text-sm mt-2">

                    {{ $message }}

                </p>

            @enderror

        </div>

        <div class="mb-5">

            <label for="password" class="block font-semibold mb-2">
                Senha
            </label>

            <input
                id="password"
                type="password"
                name="password"
                required
                class="w-full"
            >

            @error('password')

                <p class="text-red-600 text-sm mt-2">

                    {{ $message }}

                </p>

            @enderror

        </div>

        <div class="flex items-center mb-8">

            <input
                type="checkbox"
                name="remember"
                id="remember"
                class="mr-2">

            <label for="remember">

                Lembrar de mim

            </label>

        </div>

        <button
            type="submit"
            class="w-full bg-red-700 hover:bg-red-800 text-white py-3 font-semibold rounded-lg">

            Entrar

        </button>

        <div class="text-center mt-6">

            <p class="text-gray-600">

                Ainda não possui uma conta?

            </p>

            <a
                href="{{ route('register') }}"
                class="inline-block mt-3 bg-gray-200 hover:bg-gray-300 text-red-700 px-6 py-2 rounded-lg font-semibold">

                Criar Conta

            </a>

        </div>

    </form>

</div>

@endsection