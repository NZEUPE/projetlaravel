<x-layouts::app :title="$customer->name">
    <div class="flex h-full w-full flex-1 flex-col gap-6 p-6">

        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <flux:button variant="ghost" href="{{ route('customers.index') }}" icon="arrow-left">Retour</flux:button>
                <flux:heading size="xl">{{ $customer->name }}</flux:heading>
            </div>
            <div class="flex items-center gap-2">
                <flux:button variant="ghost" href="{{ route('customers.edit', $customer) }}" icon="pencil">Modifier</flux:button>
                <flux:button variant="primary" href="{{ route('bookings.create') }}?customer_id={{ $customer->id }}" icon="plus">Nouvelle réservation</flux:button>
            </div>
        </div>

        <div class="grid gap-4 lg:grid-cols-3">
            {{-- Client details --}}
            <div class="rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-900">
                <flux:heading size="sm" class="mb-4">Informations client</flux:heading>
                <dl class="space-y-3 text-sm">
                    <div>
                        <dt class="text-zinc-500">Email</dt>
                        <dd class="font-medium text-zinc-900 dark:text-zinc-100">{{ $customer->email }}</dd>
                    </div>
                    <div>
                        <dt class="text-zinc-500">Téléphone</dt>
                        <dd class="font-medium text-zinc-900 dark:text-zinc-100">{{ $customer->phone ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-zinc-500">N° pièce d'identité</dt>
                        <dd class="font-medium text-zinc-900 dark:text-zinc-100">{{ $customer->id_number ?? '—' }}</dd>
                    </div>
                    @if($customer->preferences)
                        <div>
                            <dt class="mb-1 text-zinc-500">Préférences</dt>
                            <dd class="text-zinc-700 dark:text-zinc-300">{{ $customer->preferences }}</dd>
                        </div>
                    @endif
                    <div class="border-t border-zinc-100 pt-3 dark:border-zinc-700">
                        <dt class="text-zinc-500">Client depuis</dt>
                        <dd class="font-medium text-zinc-900 dark:text-zinc-100">{{ $customer->created_at->format('d/m/Y') }}</dd>
                    </div>
                </dl>
            </div>

            {{-- Booking history --}}
            <div class="rounded-xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900 lg:col-span-2">
                <div class="border-b border-zinc-100 px-5 py-4 dark:border-zinc-700">
                    <flux:heading size="sm">Historique des réservations</flux:heading>
                </div>
                @if($bookings->isEmpty())
                    <div class="px-5 py-8 text-center">
                        <flux:text class="text-zinc-400">Aucune réservation pour ce client.</flux:text>
                    </div>
                @else
                    <flux:table>
                        <flux:table.columns>
                            <flux:table.column>Chambre</flux:table.column>
                            <flux:table.column>Check-in</flux:table.column>
                            <flux:table.column>Check-out</flux:table.column>
                            <flux:table.column>Montant</flux:table.column>
                            <flux:table.column>Statut</flux:table.column>
                            <flux:table.column>Facture</flux:table.column>
                        </flux:table.columns>
                        <flux:table.rows>
                            @foreach($bookings as $booking)
                                <flux:table.row>
                                    <flux:table.cell>
                                        <a href="{{ route('bookings.show', $booking) }}" class="font-medium text-zinc-900 hover:underline dark:text-zinc-100">
                                            {{ $booking->room->name }}
                                        </a>
                                    </flux:table.cell>
                                    <flux:table.cell class="text-zinc-500">{{ $booking->check_in_date->format('d/m/Y') }}</flux:table.cell>
                                    <flux:table.cell class="text-zinc-500">{{ $booking->check_out_date->format('d/m/Y') }}</flux:table.cell>
                                    <flux:table.cell class="font-medium">{{ number_format($booking->total_price, 2, ',', ' ') }} €</flux:table.cell>
                                    <flux:table.cell><flux:badge :color="$booking->statusColor()">{{ ucfirst($booking->status) }}</flux:badge></flux:table.cell>
                                    <flux:table.cell>
                                        @if($booking->invoice)
                                            <flux:button size="sm" variant="ghost" href="{{ route('invoices.show', $booking->invoice) }}" icon="receipt-percent">
                                                {{ $booking->invoice->invoice_number }}
                                            </flux:button>
                                        @else
                                            <span class="text-zinc-400">—</span>
                                        @endif
                                    </flux:table.cell>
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
