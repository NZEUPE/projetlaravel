<x-layouts::app :title="__('Ajouter une chambre')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 p-6">

        <div class="flex items-center gap-4">
            <flux:button variant="ghost" href="{{ route('rooms.index') }}" icon="arrow-left">Retour</flux:button>
            <flux:heading size="xl">Ajouter une chambre</flux:heading>
        </div>

        <div class="max-w-2xl rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-900">

            @if($errors->any())
                <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 dark:border-red-800 dark:bg-red-900/20 dark:text-red-300">
                    <ul class="list-inside list-disc space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('rooms.store') }}" class="space-y-5">
                @csrf

                <flux:input label="Nom de la chambre" name="name" value="{{ old('name') }}" placeholder="ex. Chambre 101" required />

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <flux:select label="Type" name="type">
                            <option value="">Sélectionner un type</option>
                            @foreach(\App\Models\Room::types() as $type)
                                <option value="{{ $type }}" @selected(old('type') === $type)>{{ ucfirst($type) }}</option>
                            @endforeach
                        </flux:select>
                        @error('type')<p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <flux:select label="Statut" name="status">
                            @foreach(\App\Models\Room::statuses() as $status)
                                <option value="{{ $status }}" @selected(old('status', 'available') === $status)>
                                    {{ match($status) { 'available' => 'Disponible', 'occupied' => 'Occupée', 'maintenance' => 'Maintenance' } }}
                                </option>
                            @endforeach
                        </flux:select>
                        @error('status')<p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <flux:input label="Prix par nuit (€)" name="price_per_night" type="number" step="0.01" min="1" value="{{ old('price_per_night') }}" placeholder="ex. 85.00" required />
                        @error('price_per_night')<p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <flux:input label="Capacité (personnes)" name="capacity" type="number" min="1" max="20" value="{{ old('capacity', 1) }}" required />
                        @error('capacity')<p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div>
                    <flux:textarea label="Description" name="description" rows="3" placeholder="Description de la chambre...">{{ old('description') }}</flux:textarea>
                    @error('description')<p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <flux:button type="submit" variant="primary">Enregistrer la chambre</flux:button>
                    <flux:button variant="ghost" href="{{ route('rooms.index') }}">Annuler</flux:button>
                </div>
            </form>
        </div>

    </div>
</x-layouts::app>
