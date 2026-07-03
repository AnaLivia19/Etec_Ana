@extends('layouts.app')

@section('title',$curso->nome)

@section('content')

<section class="max-w-7xl mx-auto py-16 px-6">

    <h1 class="text-5xl font-bold text-red-700">

        {{ $curso->nome }}

    </h1>

    <p class="mt-6 text-lg text-gray-700">

        {{ $curso->descricao }}

    </p>

    <div class="mt-10">

        <h2 class="text-2xl font-bold mb-4">

            Período

        </h2>

        @foreach($curso->periodo as $periodo)

            <span class="bg-red-700 text-white px-4 py-2 rounded mr-2">

                {{ $periodo }}

            </span>

        @endforeach

    </div>

    <div class="mt-10">

        <h2 class="text-2xl font-bold mb-4">

            Matérias

        </h2>

        <ul class="list-disc pl-6">

            @foreach($curso->materias as $materia)

                <li>{{ $materia }}</li>

            @endforeach

        </ul>

    </div>

</section>

@endsection