@extends('layouts.app')

@section('title',$curso->nome)

@section('content')

<section class="max-w-6xl mx-auto py-16 px-8">

<div class="bg-white rounded-xl shadow-lg px-10 pb-10 pt-16">

    <h1 class="text-5xl font-bold text-red-700 mb-8">
        {{ $curso->nome }}
    </h1>

        <p class="text-lg text-gray-700 leading-8">

            {{ $curso->descricao }}

        </p>

        <hr class="my-8">

        <h2 class="text-3xl font-bold text-red-700 mb-6">

            Matérias do Curso

        </h2>

        <div class="grid md:grid-cols-2 gap-4">

            @foreach($curso->materias as $materia)

                <div class="bg-gray-100 rounded-lg p-4 shadow-sm">

                 {{ $materia }}

                </div>

            @endforeach

        </div>

        <div class="mt-10">

            <a href="{{ route('cursos') }}"
               class="inline-block bg-red-700 hover:bg-red-800 text-white px-6 py-3 rounded-lg">

                ← Voltar para Cursos

            </a>

        </div>  

    </div>

</section>

@endsection