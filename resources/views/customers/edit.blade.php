<x-layouts::app :title="__('Modifier le client')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 p-6">

        <div class="flex items-center gap-4">
            <flux:button variant="ghost" href="{{ route('customers.index') }}" icon="arrow-left">Retour</flux:button>
            <flux:heading size="xl">Modifier — {{ $customer->name }}</flux:heading>
        </div>

        <div class="max-w-2xl rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-900">

            @if($errors->any())
                <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 dark:border-red-800 dark:bg-red-900/20 dark:text-red-300">
                    <ul class="list-inside list-disc space-y-1">
                        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('customers.update', $customer) }}" class="space-y-5">
                @csrf @method('PUT')

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <flux:input label="Nom complet" name="name" value="{{ old('name', $customer->name) }}" required />
                        @error('name')<p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <flux:input label="Adresse email" name="email" type="email" value="{{ old('email', $customer->email) }}" required />
                        @error('email')<p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <flux:input label="Téléphone" name="phone" value="{{ old('phone', $customer->phone) }}" />
                        @error('phone')<p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <flux:input label="Numéro de pièce d'identité" name="id_number" value="{{ old('id_number', $customer->id_number) }}" />
                        @error('id_number')<p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div>
                    <flux:textarea label="Préférences" name="preferences" rows="3">{{ old('preferences', $customer->preferences) }}</flux:textarea>
                    @error('preferences')<p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <flux:button type="submit" variant="primary">Mettre à jour</flux:button>
                    <flux:button variant="ghost" href="{{ route('customers.show', $customer) }}">Annuler</flux:button>
                </div>
            </form>
        </div>

    </div>
</x-layouts::app>
