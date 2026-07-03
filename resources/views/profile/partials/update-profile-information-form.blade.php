<section>

    <header class="mb-6">

        <h2 class="text-2xl font-bold text-red-700">
            Informações da Conta
        </h2>

        <p class="text-gray-600 mt-2">
            Atualize seu nome e endereço de e-mail.
        </p>

    </header>

    <form id="send-verification" method="POST" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="POST" action="{{ route('profile.update') }}" class="space-y-6">

        @csrf
        @method('PATCH')

        <div>

            <x-input-label for="name" value="Nome" />

            <x-text-input
                id="name"
                name="name"
                type="text"
                class="mt-2 block w-full"
                :value="old('name', $user->name)"
                required
                autofocus
            />

            <x-input-error :messages="$errors->get('name')" class="mt-2"/>

        </div>

        <div>

            <x-input-label for="email" value="E-mail" />

            <x-text-input
                id="email"
                name="email"
                type="email"
                class="mt-2 block w-full"
                :value="old('email', $user->email)"
                required
            />

            <x-input-error :messages="$errors->get('email')" class="mt-2"/>

        </div>

        <div class="flex items-center gap-4">

            <x-primary-button>

                Salvar Alterações

            </x-primary-button>

            @if(session('status')==='profile-updated')

                <span class="text-green-600">

                    Alterações salvas com sucesso!

                </span>

            @endif

        </div>

    </form>

</section>