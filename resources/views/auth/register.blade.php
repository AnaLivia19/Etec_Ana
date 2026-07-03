@extends('layouts.app')

@section('title', 'Cadastro')

@section('content')

<div class="max-w-md mx-auto my-16 bg-white shadow-xl rounded-xl p-8">

    <h2 class="text-3xl font-bold text-center text-red-700 mb-2">
        Criar Conta
    </h2>

    <p class="text-center text-gray-600 mb-8">
        Cadastre-se para acessar a Área do Aluno.
    </p>

    <form method="POST" action="{{ route('register') }}">

        @csrf

        <div class="mb-5">

            <label for="name" class="block font-semibold mb-2">

                Nome

            </label>

            <input
                id="name"
                type="text"
                name="name"
                value="{{ old('name') }}"
                required
                autofocus
                class="w-full">

            @error('name')

                <p class="text-red-600 text-sm mt-2">

                    {{ $message }}

                </p>

            @enderror

        </div>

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
                class="w-full">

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
                class="w-full">

            @error('password')

                <p class="text-red-600 text-sm mt-2">

                    {{ $message }}

                </p>

            @enderror

        </div>

        <div class="mb-8">

            <label for="password_confirmation" class="block font-semibold mb-2">

                Confirmar Senha

            </label>

            <input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                required
                class="w-full">

        </div>

        <button
            type="submit"
            class="w-full bg-red-700 hover:bg-red-800 text-white py-3 rounded-lg font-semibold">

            Criar Conta

        </button>

        <div class="text-center mt-6">

            <p class="text-gray-600">

                Já possui uma conta?

            </p>

            <a
                href="{{ route('login') }}"
                class="inline-block mt-3 bg-gray-200 hover:bg-gray-300 text-red-700 px-6 py-2 rounded-lg font-semibold">

                Entrar

            </a>

        </div>

    </form>

</div>

@endsection