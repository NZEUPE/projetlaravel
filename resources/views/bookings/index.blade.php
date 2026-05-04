<x-layouts::app :title="__('Réservations')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 p-6">

        <div class="flex items-center justify-between">
            <div>
                <flux:heading size="xl">Réservations</flux:heading>
                <flux:text class="mt-1 text-zinc-500">Calendrier et suivi des réservations</flux:text>
            </div>
            <flux:button variant="primary" href="{{ route('bookings.create') }}" icon="plus">
                Nouvelle réservation
            </flux:button>
        </div>

        @if(session('success'))
            <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800 dark:border-green-800 dark:bg-green-900/20 dark:text-green-300">
                {{ session('success') }}
            </div>
        @endif

        <div class="rounded-xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900">
            <flux:table>
                <flux:table.columns>
                    <flux:table.column>Référence</flux:table.column>
                    <flux:table.column>Client</flux:table.column>
                    <flux:table.column>Chambre</flux:table.column>
                    <flux:table.column>Check-in</flux:table.column>
                    <flux:table.column>Check-out</flux:table.column>
                    <flux:table.column>Nuits</flux:table.column>
                    <flux:table.column>Montant</flux:table.column>
                    <flux:table.column>Statut</flux:table.column>
                    <flux:table.column>Actions</flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    @forelse($bookings as $booking)
                        <flux:table.row>
                            <flux:table.cell>
                                <a href="{{ route('bookings.show', $booking) }}" class="font-mono text-sm font-medium text-zinc-900 hover:underline dark:text-zinc-100">
                                    #{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}
                                </a>
                            </flux:table.cell>
                            <flux:table.cell class="font-medium text-zinc-900 dark:text-zinc-100">{{ $booking->customer->name ?? 'Aucun client' }}</flux:table.cell>
                            <flux:table.cell class="text-zinc-500">{{ $booking->room->name }}</flux:table.cell>
                            <flux:table.cell class="text-zinc-500">{{ $booking->check_in_date->format('d/m/Y') }}</flux:table.cell>
                            <flux:table.cell class="text-zinc-500">{{ $booking->check_out_date->format('d/m/Y') }}</flux:table.cell>
                            <flux:table.cell class="text-zinc-500">{{ $booking->nights }}</flux:table.cell>
                            <flux:table.cell class="font-medium">{{ number_format($booking->total_price, 2, ',', ' ') }} €</flux:table.cell>
                            <flux:table.cell><flux:badge :color="$booking->statusColor()">{{ ucfirst($booking->status) }}</flux:badge></flux:table.cell>
                            <flux:table.cell>
                                <div class="flex items-center gap-2">
                                    <flux:button size="sm" variant="ghost" href="{{ route('bookings.edit', $booking) }}" icon="pencil">Modifier</flux:button>
                                    <form method="POST" action="{{ route('bookings.destroy', $booking) }}" onsubmit="return confirm('Supprimer cette réservation ?')">
                                        @csrf @method('DELETE')
                                        <flux:button size="sm" variant="danger" type="submit" icon="trash">Supprimer</flux:button>
                                    </form>
                                </div>
                            </flux:table.cell>
                        </flux:table.row>
                    @empty
                        <flux:table.row>
                            <flux:table.cell colspan="9" class="py-10 text-center text-zinc-400">
                                Aucune réservation enregistrée.
                            </flux:table.cell>
                        </flux:table.row>
                    @endforelse
                </flux:table.rows>
            </flux:table>

            @if($bookings->hasPages())
                <div class="border-t border-zinc-100 px-5 py-4 dark:border-zinc-700">
                    {{ $bookings->links() }}
                </div>
            @endif
        </div>

    </div>
</x-layouts::app>