<x-layouts::app :title="'Réservation #' . str_pad($booking->id, 5, '0', STR_PAD_LEFT)">
    <div class="flex h-full w-full flex-1 flex-col gap-6 p-6">

        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <flux:button variant="ghost" href="{{ route('bookings.index') }}" icon="arrow-left">Retour</flux:button>
                <div>
                    <flux:heading size="xl">Réservation #{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</flux:heading>
                    <flux:text class="mt-0.5 text-zinc-500">Créée le {{ $booking->created_at->format('d/m/Y à H:i') }}</flux:text>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <flux:badge :color="$booking->statusColor()" size="lg">
                    {{ match($booking->status) {
                        'pending'     => 'En attente',
                        'confirmed'   => 'Confirmée',
                        'checked_in'  => 'Arrivée enregistrée',
                        'checked_out' => 'Départ effectué',
                        'cancelled'   => 'Annulée',
                        default       => $booking->status,
                    } }}
                </flux:badge>
                <flux:button variant="ghost" href="{{ route('bookings.edit', $booking) }}" icon="pencil">Modifier</flux:button>
            </div>
        </div>

        @if(session('success'))
            <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800 dark:border-green-800 dark:bg-green-900/20 dark:text-green-300">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid gap-4 lg:grid-cols-3">
            {{-- Booking summary --}}
            <div class="space-y-4 lg:col-span-2">
                <div class="rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-900">
                    <flux:heading size="sm" class="mb-4">Détails de la réservation</flux:heading>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="rounded-lg bg-zinc-50 p-4 dark:bg-zinc-800">
                            <p class="text-xs font-semibold uppercase tracking-widest text-zinc-400">Client</p>
                            <a href="{{ route('customers.show', $booking->customer) }}" class="mt-1 block font-semibold text-zinc-900 hover:underline dark:text-zinc-100">
                                {{ $booking->customer->name }}
                            </a>
                            <p class="text-sm text-zinc-500">{{ $booking->customer->email }}</p>
                            <p class="text-sm text-zinc-500">{{ $booking->customer->phone }}</p>
                        </div>
                        <div class="rounded-lg bg-zinc-50 p-4 dark:bg-zinc-800">
                            <p class="text-xs font-semibold uppercase tracking-widest text-zinc-400">Chambre</p>
                            <a href="{{ route('rooms.show', $booking->room) }}" class="mt-1 block font-semibold text-zinc-900 hover:underline dark:text-zinc-100">
                                {{ $booking->room->name }}
                            </a>
                            <p class="text-sm capitalize text-zinc-500">{{ $booking->room->type }} — {{ $booking->room->capacity }} pers.</p>
                            <p class="text-sm text-zinc-500">{{ number_format($booking->room->price_per_night, 2, ',', ' ') }} €/nuit</p>
                        </div>
                        <div class="rounded-lg bg-zinc-50 p-4 dark:bg-zinc-800">
                            <p class="text-xs font-semibold uppercase tracking-widest text-zinc-400">Check-in</p>
                            <p class="mt-1 text-lg font-bold text-zinc-900 dark:text-zinc-100">{{ $booking->check_in_date->format('d/m/Y') }}</p>
                            <p class="text-sm text-zinc-500">{{ $booking->check_in_date->translatedFormat('l') }}</p>
                        </div>
                        <div class="rounded-lg bg-zinc-50 p-4 dark:bg-zinc-800">
                            <p class="text-xs font-semibold uppercase tracking-widest text-zinc-400">Check-out</p>
                            <p class="mt-1 text-lg font-bold text-zinc-900 dark:text-zinc-100">{{ $booking->check_out_date->format('d/m/Y') }}</p>
                            <p class="text-sm text-zinc-500">{{ $booking->nights }} nuit(s)</p>
                        </div>
                    </div>

                    @if($booking->notes)
                        <div class="mt-4 rounded-lg border border-zinc-100 p-4 dark:border-zinc-700">
                            <p class="text-xs font-semibold uppercase tracking-widest text-zinc-400">Notes</p>
                            <p class="mt-1 text-sm text-zinc-700 dark:text-zinc-300">{{ $booking->notes }}</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Invoice panel --}}
            <div class="space-y-4">
                @if($booking->invoice)
                    <div class="rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-900">
                        <div class="flex items-center justify-between">
                            <flux:heading size="sm">Facture</flux:heading>
                            <flux:badge :color="$booking->invoice->isPaid() ? 'lime' : 'red'">
                                {{ $booking->invoice->isPaid() ? 'Payée' : 'Impayée' }}
                            </flux:badge>
                        </div>
                        <p class="mt-2 font-mono text-sm text-zinc-500">{{ $booking->invoice->invoice_number }}</p>

                        <dl class="mt-4 space-y-2 text-sm">
                            <div class="flex justify-between">
                                <dt class="text-zinc-500">Sous-total</dt>
                                <dd>{{ number_format($booking->invoice->amount, 2, ',', ' ') }} €</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-zinc-500">Taxe (10%)</dt>
                                <dd>{{ number_format($booking->invoice->tax_amount, 2, ',', ' ') }} €</dd>
                            </div>
                            <div class="flex justify-between border-t border-zinc-100 pt-2 font-bold dark:border-zinc-700">
                                <dt>Total</dt>
                                <dd>{{ number_format($booking->invoice->total_amount, 2, ',', ' ') }} €</dd>
                            </div>
                        </dl>

                        @if($booking->invoice->isPaid())
                            <div class="mt-4 rounded-lg bg-green-50 p-3 text-sm text-green-700 dark:bg-green-900/20 dark:text-green-300">
                                Payé le {{ $booking->invoice->paid_at->format('d/m/Y') }} par {{ ucfirst($booking->invoice->payment_method) }}
                            </div>
                        @else
                            <div class="mt-4">
                                <flux:button variant="primary" class="w-full" href="{{ route('invoices.show', $booking->invoice) }}" icon="credit-card">
                                    Procéder au paiement
                                </flux:button>
                            </div>
                        @endif

                        <div class="mt-2">
                            <flux:button variant="ghost" class="w-full" href="{{ route('invoices.show', $booking->invoice) }}" icon="receipt-percent">
                                Voir la facture
                            </flux:button>
                        </div>
                    </div>
                @endif
            </div>
        </div>

    </div>
</x-layouts::app>
