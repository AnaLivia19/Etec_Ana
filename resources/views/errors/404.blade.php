@extends('layouts.app')

@section('title','Página não encontrada')

@section('content')

<section class="min-h-[70vh] flex items-center justify-center">

    <div class="text-center">

        <h1 class="text-8xl font-bold text-red-700">
            404
        </h1>

        <h2 class="text-3xl font-semibold mt-4">
            Página não encontrada
        </h2>

        <p class="text-gray-600 mt-4">
            A página que você tentou acessar não existe ou foi movida.
        </p>

        <a href="{{ route('home') }}"
            class="inline-block mt-8 bg-red-700 text-white px-8 py-3 rounded-lg hover:bg-red-800">

            Voltar para Home

        </a>

    </div>

</section>

@endsection