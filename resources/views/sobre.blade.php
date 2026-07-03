@extends('layouts.app')

@section('title','Sobre as ETECs')

@section('content')

<section class="max-w-7xl mx-auto py-16 px-6">

    <h1 class="text-5xl font-bold text-red-700 text-center mb-14">
        Sobre as ETECs
    </h1>

    <div class="grid gap-8">

        <div class="bg-white rounded-xl shadow-md p-8">

            <h2 class="text-3xl font-bold text-red-700 mb-5">
                O que são as ETECs?
            </h2>

            <p class="text-gray-700 leading-8 text-justify">
                As Escolas Técnicas Estaduais (ETECs) são instituições públicas de ensino
                administradas pelo Centro Paula Souza. Elas oferecem cursos técnicos,
                Ensino Médio integrado ao Técnico e outras modalidades de ensino,
                proporcionando formação de qualidade e preparando os estudantes para
                o mercado de trabalho e para o ensino superior.
            </p>

        </div>

        <div class="bg-white rounded-xl shadow-md p-8">

            <h2 class="text-3xl font-bold text-red-700 mb-5">
                Como surgiram?
            </h2>

            <p class="text-gray-700 leading-8 text-justify">
                O Centro Paula Souza foi criado em 1969 com o objetivo de ampliar
                a educação profissional no Estado de São Paulo. Ao longo dos anos,
                expandiu sua rede de escolas técnicas e faculdades tecnológicas,
                tornando-se referência nacional em ensino público de qualidade.
            </p>

        </div>

        <div class="bg-white rounded-xl shadow-md p-8">

            <h2 class="text-3xl font-bold text-red-700 mb-5">
                Missão
            </h2>

            <p class="text-gray-700 leading-8 text-justify">
                Promover educação pública profissional e tecnológica de excelência,
                contribuindo para o desenvolvimento social, científico e econômico.
            </p>

        </div>

        <div class="bg-white rounded-xl shadow-md p-8">

            <h2 class="text-3xl font-bold text-red-700 mb-5">
                Objetivos
            </h2>

            <ul class="list-disc ml-6 text-gray-700 leading-8">

                <li>Oferecer ensino técnico gratuito e de qualidade.</li>

                <li>Formar profissionais qualificados.</li>

                <li>Incentivar inovação e empreendedorismo.</li>

                <li>Contribuir para o desenvolvimento da sociedade.</li>

            </ul>

        </div>

    </div>

</section>

@endsection