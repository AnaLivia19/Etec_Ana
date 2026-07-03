<section>

    <header class="mb-6">

        <h2 class="text-2xl font-bold text-red-700">
            Alterar Senha
        </h2>

        <p class="text-gray-600 mt-2">
            Utilize uma senha forte para manter sua conta protegida.
        </p>

    </header>

    <form method="POST" action="{{ route('password.update') }}" class="space-y-6">

        @csrf
        @method('PUT')

        <div>

            <x-input-label
                for="update_password_current_password"
                value="Senha Atual"/>

            <x-text-input
                id="update_password_current_password"
                name="current_password"
                type="password"
                class="mt-2 block w-full"/>

            <x-input-error
                :messages="$errors->updatePassword->get('current_password')"
                class="mt-2"/>

        </div>

        <div>

            <x-input-label
                for="update_password_password"
                value="Nova Senha"/>

            <x-text-input
                id="update_password_password"
                name="password"
                type="password"
                class="mt-2 block w-full"/>

            <x-input-error
                :messages="$errors->updatePassword->get('password')"
                class="mt-2"/>

        </div>

        <div>

            <x-input-label
                for="update_password_password_confirmation"
                value="Confirmar Nova Senha"/>

            <x-text-input
                id="update_password_password_confirmation"
                name="password_confirmation"
                type="password"
                class="mt-2 block w-full"/>

            <x-input-error
                :messages="$errors->updatePassword->get('password_confirmation')"
                class="mt-2"/>

        </div>

        <x-primary-button>

            Alterar Senha

        </x-primary-button>

    </form>

</section>