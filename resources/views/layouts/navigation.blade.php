<nav class="bg-red-700 shadow-lg">

    <div class="max-w-7xl mx-auto px-6">

        <div class="flex justify-between items-center h-20">

            <a href="{{ route('home') }}" class="text-white text-2xl font-bold">

                Portal ETEC

            </a>

            <div class="hidden md:flex items-center gap-8">

                <a href="{{ route('home') }}" class="text-white hover:text-yellow-300">
                    Home
                </a>

                <a href="{{ route('sobre') }}" class="text-white hover:text-yellow-300">
                    Sobre
                </a>

                <a href="{{ route('cursos') }}" class="text-white hover:text-yellow-300">
                    Cursos
                </a>

                <a href="{{ route('eventos') }}" class="text-white hover:text-yellow-300">
                    Eventos
                </a>

                <a href="{{ route('contato') }}" class="text-white hover:text-yellow-300">
                    Contato
                </a>

            </div>

            <div>

@guest

<a href="{{ route('login') }}"
    class="bg-white text-red-700 px-5 py-2 rounded-lg">

    Entrar

</a>

@else

<div class="flex items-center gap-4">

    <a href="{{ route('dashboard') }}"
        class="text-white">

        Área do Aluno

    </a>

    <a href="{{ route('profile.edit') }}"
        class="text-white">

        Perfil

    </a>

    <form method="POST" action="{{ route('logout') }}">

        @csrf

        <button
            class="bg-white text-red-700 px-4 py-2 rounded-lg">

            Sair

        </button>

    </form>

</div>

@endguest



            </div>

        </div>

    </div>

</nav>