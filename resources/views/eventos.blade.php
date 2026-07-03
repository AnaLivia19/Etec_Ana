
@php
use Illuminate\Support\Str;
@endphp

@extends('layouts.app')

@section('title','Eventos')

@section('content')

<section class="max-w-7xl mx-auto py-16 px-6">

    <h1 class="text-4xl font-bold text-red-700 mb-10">

        Eventos

    </h1>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">

        @forelse($eventos as $evento)

<div class="bg-white rounded-xl shadow p-6">

    <h2 class="text-2xl font-bold">

        {{ $evento->titulo }}

    </h2>

    <p class="mt-3">

        @guest

            {{ Str::limit($evento->descricao,80) }}

        @else

            {{ $evento->descricao }}

            <br><br>

            <strong>Data:</strong>

            {{ $evento->data }}

        @endguest

    </p>

    @guest

        <a href="{{ route('login') }}"
            class="inline-block mt-6 text-red-700 font-semibold">

            Faça login para visualizar mais detalhes →

        </a>

    @endguest

</div>

@empty

<p>Nenhum evento cadastrado.</p>

@endforelse

    </div>

</section>

@endsection