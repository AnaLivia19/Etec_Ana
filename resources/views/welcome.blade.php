@extends('layouts.app')

@section('title', 'Portal das ETECs')

@section('content')

<!-- Banner -->
<section class="home-banner bg-red-700 text-white">
                <div class="max-w-7xl mx-auto py-24 px-6">

        <h1 class="text-5xl md:text-6xl font-bold">
            Portal das ETECs
        </h1>

        <p class="mt-6 text-xl max-w-3xl">
            Conheça os cursos técnicos, eventos e oportunidades oferecidos pelas Escolas Técnicas Estaduais do Centro Paula Souza.
        </p>

        <a href="{{ route('cursos') }}"
            class="inline-block mt-8 bg-white text-red-700 px-8 py-4 rounded-lg font-bold hover:bg-gray-200">
            Conheça os Cursos
        </a>

    </div>
</section>

<!-- Centro Paula Souza -->
<section class="py-20 bg-white">

    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">

        <div>
            <h2 class="text-4xl font-bold text-red-700 mb-6">
                Centro Paula Souza
            </h2>

            <p class="text-gray-700 leading-8 text-justify">
                O Centro Paula Souza é uma instituição pública vinculada ao Governo do Estado de São Paulo,
                responsável pela administração das Escolas Técnicas Estaduais (ETECs) e das Faculdades de Tecnologia (FATECs).
                Seu objetivo é oferecer ensino gratuito e de qualidade, preparando estudantes para o mercado de trabalho
                e para os desafios da sociedade.
            </p>
        </div>

<div class="flex justify-center">

    <img
        src="{{ asset('imagens/logo/Logo_CPS-01.png') }}"
        style="width:250px;height:auto;">

</div>


    </div>

</section>

<!-- ETECs -->
<section class="py-20 bg-gray-100">

    <div class="max-w-7xl mx-auto px-6 text-center">

        <h2 class="text-4xl font-bold text-red-700 mb-8">
            Conheça as ETECs
        </h2>

        <p class="text-gray-700 max-w-4xl mx-auto leading-8">
            As Escolas Técnicas Estaduais oferecem cursos técnicos gratuitos em diversas áreas do conhecimento,
            formando profissionais preparados para atuar no mercado de trabalho e continuar sua formação acadêmica.
        </p>

        
    </br>
    
        <div class="flex justify-center">

    <img
        src="{{ asset('imagens/logo/logo etec.jpg') }}"
        style="width:250px;height:auto;">

</div>


    </div>

</section>


@endsection