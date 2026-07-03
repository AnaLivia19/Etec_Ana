@php
    use Illuminate\Support\Str;
@endphp

@extends('layouts.app')

@section('title','Cursos')

@section('content')

<section class="max-w-7xl mx-auto py-12 px-6">

    <h1 class="text-4xl font-bold text-red-700 mb-10">
        Cursos Técnicos
    </h1>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">

        @foreach($cursos as $curso)

        <div class="bg-white rounded-xl shadow-lg overflow-hidden">

            <div class="p-6">

                <h2 class="text-2xl font-bold">

                    {{ $curso->nome }}

                </h2>

                <p class="text-gray-600 mt-3">

                    {{ Str::limit($curso->descricao,120) }}

                </p>

                <p class="mt-4">

                    <strong>Período:</strong>

                    {{ implode(', ', $curso->periodo) }}

                </p>

                <a href="{{ route('curso.show',$curso->slug) }}"
                   class="inline-block mt-6 bg-red-700 text-white px-5 py-2 rounded">

                    Saiba mais

                </a>

            </div>

        </div>

        @endforeach

    </div>

</section>

@endsection