<x-layouts::app :title="$room->name">
    <div class="flex h-full w-full flex-1 flex-col gap-6 p-6">

        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <flux:button variant="ghost" href="{{ route('rooms.index') }}" icon="arrow-left">Retour</flux:button>
                <flux:heading size="xl">{{ $room->name }}</flux:heading>
            </div>
            <flux:button variant="ghost" href="{{ route('rooms.edit', $room) }}" icon="pencil">Modifier</flux:button>
        </div>

        <div class="grid gap-4 lg:grid-cols-3">
            {{-- Room details --}}
            <div class="rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-900">
                <flux:heading size="sm" class="mb-4">Détails de la chambre</flux:heading>
                <dl class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-zinc-500">Type</dt>
                        <dd class="font-medium capitalize text-zinc-900 dark:text-zinc-100">{{ $room->type }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-zinc-500">Capacité</dt>
                        <dd class="font-medium text-zinc-900 dark:text-zinc-100">{{ $room->capacity }} personne(s)</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-zinc-500">Prix / nuit</dt>
                        <dd class="font-medium text-zinc-900 dark:text-zinc-100">{{ number_format($room->price_per_night, 2, ',', ' ') }} €</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-zinc-500">Statut</dt>
                        <dd>
                            @php
                                $color = match($room->status) { 'available' => 'lime', 'occupied' => 'red', 'maintenance' => 'amber', default => 'zinc' };
                                $label = match($room->status) { 'available' => 'Disponible', 'occupied' => 'Occupée', 'maintenance' => 'Maintenance', default => $room->status };
                            @endphp
                            <flux:badge :color="$color">{{ $label }}</flux:badge>
                        </dd>
                    </div>
                    @if($room->description)
                        <div class="pt-2">
                            <dt class="mb-1 text-zinc-500">Description</dt>
                            <dd class="text-zinc-700 dark:text-zinc-300">{{ $room->description }}</dd>
                        </div>
                    @endif
                </dl>
            </div>

            {{-- Bookings history --}}
            <div class="rounded-xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900 lg:col-span-2">
                <div class="border-b border-zinc-100 px-5 py-4 dark:border-zinc-700">
                    <flux:heading size="sm">Historique des réservations</flux:heading>
                </div>
                @if($bookings->isEmpty())
                    <div class="px-5 py-8 text-center">
                        <flux:text class="text-zinc-400">Aucune réservation pour cette chambre.</flux:text>
                    </div>
                @else
                    <flux:table>
                        <flux:table.columns>
                            <flux:table.column>Client</flux:table.column>
                            <flux:table.column>Check-in</flux:table.column>
                            <flux:table.column>Check-out</flux:table.column>
                            <flux:table.column>Nuits</flux:table.column>
                            <flux:table.column>Montant</flux:table.column>
                            <flux:table.column>Statut</flux:table.column>
                        </flux:table.columns>
                        <flux:table.rows>
                            @foreach($bookings as $booking)
                                <flux:table.row>
                                    <flux:table.cell>
                                        <a href="{{ route('bookings.show', $booking) }}" class="font-medium text-zinc-900 hover:underline dark:text-zinc-100">
                                            {{ $booking->customer->name }}
                                        </a>
                                    </flux:table.cell>
                                    <flux:table.cell class="text-zinc-500">{{ $booking->check_in_date->format('d/m/Y') }}</flux:table.cell>
                                    <flux:table.cell class="text-zinc-500">{{ $booking->check_out_date->format('d/m/Y') }}</flux:table.cell>
                                    <flux:table.cell class="text-zinc-500">{{ $booking->nights }}</flux:table.cell>
                                    <flux:table.cell class="font-medium">{{ number_format($booking->total_price, 2, ',', ' ') }} €</flux:table.cell>
                                    <flux:table.cell><flux:badge :color="$booking->statusColor()">{{ ucfirst($booking->status) }}</flux:badge></flux:table.cell>
                                </flux:table.row>
                            @endforeach
                        </flux:table.rows>
                    </flux:table>
                    @if($bookings->hasPages())
                        <div class="border-t border-zinc-100 px-5 py-4 dark:border-zinc-700">
                            {{ $bookings->links() }}
                        </div>
                    @endif
                @endif
            </div>
        </div>

    </div>
</x-layouts::app>
