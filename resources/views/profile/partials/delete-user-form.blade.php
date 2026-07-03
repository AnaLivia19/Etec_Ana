<section>

    <header class="mb-6">

        <h2 class="text-2xl font-bold text-red-700">

            Excluir Conta

        </h2>

        <p class="text-gray-600 mt-2">

            Esta ação excluirá permanentemente sua conta e todos os dados cadastrados.

        </p>

    </header>

    <x-danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal','confirm-user-deletion')">

        Excluir Conta

    </x-danger-button>

    <x-modal
        name="confirm-user-deletion"
        :show="$errors->userDeletion->isNotEmpty()"
        focusable>

        <form
            method="POST"
            action="{{ route('profile.destroy') }}"
            class="p-6">

            @csrf
            @method('DELETE')

            <h2 class="text-xl font-bold text-red-700">

                Confirmar Exclusão

            </h2>

            <p class="mt-4 text-gray-600">

                Digite sua senha para confirmar a exclusão da conta.

            </p>

            <div class="mt-6">

                <x-input-label
                    for="password"
                    value="Senha"/>

                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-2 block w-full"/>

                <x-input-error
                    :messages="$errors->userDeletion->get('password')"
                    class="mt-2"/>

            </div>

            <div class="flex justify-end gap-3 mt-8">

                <x-secondary-button
                    x-on:click="$dispatch('close')">

                    Cancelar

                </x-secondary-button>

                <x-danger-button>

                    Excluir Conta

                </x-danger-button>

            </div>

        </form>

    </x-modal>

</section>