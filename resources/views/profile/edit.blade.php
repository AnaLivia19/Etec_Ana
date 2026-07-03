@extends('layouts.app')

@section('title', 'Meu Perfil')

@section('content')

<section class="max-w-5xl mx-auto py-12 px-6">

    <div class="mb-10">

        <h1 class="text-4xl font-bold text-red-700">
            Meu Perfil
        </h1>

        <p class="text-gray-600 mt-2">
            Atualize suas informações pessoais, altere sua senha ou gerencie sua conta.
        </p>

    </div>

    <div class="space-y-8">

        <div class="bg-white rounded-xl shadow-lg p-8">

            <h2 class="text-2xl font-bold text-red-700 mb-6">
                👤 Informações Pessoais
            </h2>

            @include('profile.partials.update-profile-information-form')

        </div>

        <div class="bg-white rounded-xl shadow-lg p-8">

            <h2 class="text-2xl font-bold text-red-700 mb-6">
                🔒 Alterar Senha
            </h2>

            @include('profile.partials.update-password-form')

        </div>

        <div class="bg-white rounded-xl shadow-lg border-l-4 border-red-700 p-8">

            <h2 class="text-2xl font-bold text-red-700 mb-6">
                ⚠️ Excluir Conta
            </h2>

            @include('profile.partials.delete-user-form')

        </div>

    </div>

</section>

@endsection