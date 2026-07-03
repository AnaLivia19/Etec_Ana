@extends('layouts.app')

@php

use App\Models\Aviso;
use App\Models\Evento;

$avisos = Aviso::latest()->take(3)->get();
$eventos = Evento::orderBy('data')->take(3)->get();

@endphp

@section('title', 'Área do Aluno')

@section('content')

<section class="max-w-7xl mx-auto py-12 px-6">

    <h1 class="text-4xl font-bold text-red-700">
        Área do Aluno
    </h1>

    <p class="text-gray-600 mt-2">
        Bem-vindo(a),
        <strong>{{ Auth::user()->name }}</strong>!
    </p>

    <div class="grid md:grid-cols-2 gap-8 mt-10">

        {{-- Avisos --}}
        <div class="bg-white shadow rounded-xl p-6">

            <h2 class="text-2xl font-bold text-red-700 mb-4">
                📢 Últimos Avisos
            </h2>

            <ul class="space-y-4">

                @forelse($avisos as $aviso)

                    <li>

                        <strong>{{ $aviso->titulo }}</strong>

                        <p class="text-gray-600 mt-1">
                            {{ $aviso->descricao }}
                        </p>

                    </li>

                @empty

                    <li>Nenhum aviso cadastrado.</li>

                @endforelse

            </ul>

            <a href="{{ route('avisos') }}"
                class="inline-block mt-6 text-red-700 font-semibold hover:underline">

                Ver todos →

            </a>

        </div>

        {{-- Eventos --}}
        <div class="bg-white shadow rounded-xl p-6">

            <h2 class="text-2xl font-bold text-red-700 mb-4">
                📅 Próximos Eventos
            </h2>

            <ul class="space-y-4">

                @forelse($eventos as $evento)

                    <li>

                        <strong>{{ $evento->titulo }}</strong>

                        <p class="text-gray-600">

                            {{ \Carbon\Carbon::parse($evento->data)->format('d/m/Y') }}

                        </p>

                        <p class="text-gray-600">

                            {{ $evento->local }}

                        </p>

                    </li>

                @empty

                    <li>Nenhum evento cadastrado.</li>

                @endforelse

            </ul>

            <a href="{{ route('eventos') }}"
                class="inline-block mt-6 text-red-700 font-semibold hover:underline">

                Ver Eventos →

            </a>

        </div>

    </div>

</section>

@endsection