@extends('layouts.app')

@section('title', 'Contato')

@section('content')

<section class="max-w-5xl mx-auto py-16 px-6">

    <h1 class="text-5xl font-bold text-red-700 mb-6">
        Fale Conosco
    </h1>

    <p class="text-gray-700 mb-10">
        Utilize o formulário abaixo para enviar dúvidas, sugestões ou comentários sobre o Portal das ETECs.
    </p>

    <form class="bg-white shadow-lg rounded-xl p-8">

        <div class="grid md:grid-cols-2 gap-6">

            <div>
                <label class="font-semibold">Nome</label>

                <input
                    type="text"
                    class="w-full border rounded-lg p-3 mt-2"
                    placeholder="Digite seu nome">
            </div>

            <div>
                <label class="font-semibold">E-mail</label>

                <input
                    type="email"
                    class="w-full border rounded-lg p-3 mt-2"
                    placeholder="Digite seu e-mail">
            </div>

        </div>

        <div class="mt-6">

            <label class="font-semibold">
                Assunto
            </label>

            <input
                type="text"
                class="w-full border rounded-lg p-3 mt-2"
                placeholder="Assunto">

        </div>

        <div class="mt-6">

            <label class="font-semibold">
                Mensagem
            </label>

            <textarea
                rows="6"
                class="w-full border rounded-lg p-3 mt-2"
                placeholder="Digite sua mensagem"></textarea>

        </div>

        <button
            class="mt-8 bg-red-700 text-white px-8 py-3 rounded-lg hover:bg-red-800">

            Enviar

        </button>

    </form>

</section>

@endsection