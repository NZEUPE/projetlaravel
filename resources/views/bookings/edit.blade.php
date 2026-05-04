<x-layouts::app :title="__('Modifier la réservation')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 p-6">

        <div class="flex items-center gap-4">
            <flux:button variant="ghost" href="{{ route('bookings.show', $booking) }}" icon="arrow-left">Retour</flux:button>
            <flux:heading size="xl">Modifier la réservation #{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</flux:heading>
        </div>

        <div class="max-w-2xl rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-900">

            @if($errors->any())
                <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 dark:border-red-800 dark:bg-red-900/20 dark:text-red-300">
                    <ul class="list-inside list-disc space-y-1">
                        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('bookings.update', $booking) }}" class="space-y-5">
                @csrf @method('PUT')

                <div>
                    <flux:select label="Client" name="customer_id">
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}" @selected(old('customer_id', $booking->customer_id) == $customer->id)>
                                {{ $customer->name }} — {{ $customer->email }}
                            </option>
                        @endforeach
                    </flux:select>
                    @error('customer_id')<p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                </div>

                <div>
                    <flux:select label="Chambre" name="room_id">
                        @foreach($rooms as $room)
                            <option value="{{ $room->id }}" @selected(old('room_id', $booking->room_id) == $room->id)>
                                {{ $room->name }} — {{ ucfirst($room->type) }} — {{ number_format($room->price_per_night, 2, ',', ' ') }} €/nuit
                            </option>
                        @endforeach
                    </flux:select>
                    @error('room_id')<p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <flux:input label="Date d'arrivée" name="check_in_date" type="date" value="{{ old('check_in_date', $booking->check_in_date->format('Y-m-d')) }}" required />
                        @error('check_in_date')<p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <flux:input label="Date de départ" name="check_out_date" type="date" value="{{ old('check_out_date', $booking->check_out_date->format('Y-m-d')) }}" required />
                        @error('check_out_date')<p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div>
                    <flux:select label="Statut" name="status">
                        @foreach(\App\Models\Booking::statuses() as $status)
                            <option value="{{ $status }}" @selected(old('status', $booking->status) === $status)>
                                {{ match($status) {
                                    'pending'     => 'En attente',
                                    'confirmed'   => 'Confirmée',
                                    'checked_in'  => 'Arrivée enregistrée',
                                    'checked_out' => 'Départ effectué',
                                    'cancelled'   => 'Annulée',
                                } }}
                            </option>
                        @endforeach
                    </flux:select>
                    @error('status')<p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                </div>

                <div>
                    <flux:textarea label="Notes" name="notes" rows="3">{{ old('notes', $booking->notes) }}</flux:textarea>
                    @error('notes')<p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <flux:button type="submit" variant="primary">Mettre à jour</flux:button>
                    <flux:button variant="ghost" href="{{ route('bookings.show', $booking) }}">Annuler</flux:button>
                </div>
            </form>
        </div>

    </div>
</x-layouts::app>
