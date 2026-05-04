<x-layouts::app :title="__('Ajouter un client')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 p-6">

        <div class="flex items-center gap-4">
            <flux:button variant="ghost" href="{{ route('customers.index') }}" icon="arrow-left">Retour</flux:button>
            <flux:heading size="xl">Ajouter un client</flux:heading>
        </div>

        <div class="max-w-2xl rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-900">

            @if($errors->any())
                <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 dark:border-red-800 dark:bg-red-900/20 dark:text-red-300">
                    <ul class="list-inside list-disc space-y-1">
                        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('customers.store') }}" class="space-y-5">
                @csrf

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <flux:input label="Nom complet" name="name" value="{{ old('name') }}" required />
                        @error('name')<p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <flux:input label="Adresse email" name="email" type="email" value="{{ old('email') }}" required />
                        @error('email')<p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <flux:input label="Téléphone" name="phone" value="{{ old('phone') }}" placeholder="+237 699 000 000" />
                        @error('phone')<p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <flux:input label="Numéro de pièce d'identité" name="id_number" value="{{ old('id_number') }}" />
                        @error('id_number')<p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div>
                    <flux:textarea label="Préférences" name="preferences" rows="3" placeholder="Préférences particulières du client...">{{ old('preferences') }}</flux:textarea>
                    @error('preferences')<p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <flux:button type="submit" variant="primary">Enregistrer le client</flux:button>
                    <flux:button variant="ghost" href="{{ route('customers.index') }}">Annuler</flux:button>
                </div>
            </form>
        </div>

    </div>
</x-layouts::app>
