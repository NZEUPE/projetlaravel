<x-layouts::app :title="__('Nouvelle réservation')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 p-6">

        <div class="flex items-center gap-4">
            <flux:button variant="ghost" href="{{ route('bookings.index') }}" icon="arrow-left">Retour</flux:button>
            <flux:heading size="xl">Nouvelle réservation</flux:heading>
        </div>

        <div class="max-w-2xl rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-900">

            @if($errors->any())
                <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 dark:border-red-800 dark:bg-red-900/20 dark:text-red-300">
                    <ul class="list-inside list-disc space-y-1">
                        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('bookings.store') }}" class="space-y-5">
                @csrf

                <div>
                    <flux:select label="Client" name="customer_id">
                        <option value="">Sélectionner un client</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}" @selected(old('customer_id', request('customer_id')) == $customer->id)>
                                {{ $customer->name }} — {{ $customer->email }}
                            </option>
                        @endforeach
                    </flux:select>
                    @error('customer_id')<p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                </div>

                <div>
                    <flux:select label="Chambre (disponibles)" name="room_id">
                        <option value="">Sélectionner une chambre</option>
                        @foreach($rooms as $room)
                            <option value="{{ $room->id }}" @selected(old('room_id') == $room->id)>
                                {{ $room->name }} — {{ ucfirst($room->type) }} — {{ number_format($room->price_per_night, 2, ',', ' ') }} €/nuit — {{ $room->capacity }} pers.
                            </option>
                        @endforeach
                    </flux:select>
                    @error('room_id')<p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <flux:input label="Date d'arrivée (check-in)" name="check_in_date" type="date"
                            value="{{ old('check_in_date') }}"
                            min="{{ date('Y-m-d') }}" required />
                        @error('check_in_date')<p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <flux:input label="Date de départ (check-out)" name="check_out_date" type="date"
                            value="{{ old('check_out_date') }}"
                            min="{{ date('Y-m-d', strtotime('+1 day')) }}" required />
                        @error('check_out_date')<p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div>
                    <flux:textarea label="Notes" name="notes" rows="3" placeholder="Informations complémentaires sur la réservation...">{{ old('notes') }}</flux:textarea>
                    @error('notes')<p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                </div>

                <div class="rounded-lg bg-zinc-50 p-4 text-sm text-zinc-600 dark:bg-zinc-800 dark:text-zinc-400">
                    <flux:icon name="information-circle" class="mb-1 inline size-4" />
                    Une facture sera générée automatiquement à la création de la réservation (taxe 10% incluse).
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <flux:button type="submit" variant="primary">Créer la réservation</flux:button>
                    <flux:button variant="ghost" href="{{ route('bookings.index') }}">Annuler</flux:button>
                </div>
            </form>
        </div>

    </div>
</x-layouts::app>
