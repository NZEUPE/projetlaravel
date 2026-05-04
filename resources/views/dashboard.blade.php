<x-layouts::app :title="__('Tableau de bord')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 p-6">

        {{-- Header --}}
        <div class="flex items-center justify-between">
            <div>
                <flux:heading size="xl">Tableau de bord</flux:heading>
                <flux:text class="mt-1 text-zinc-500 dark:text-zinc-400">Vue d'ensemble de votre établissement</flux:text>
            </div>
            <flux:button variant="primary" href="{{ route('bookings.create') }}" icon="plus">
                Nouvelle réservation
            </flux:button>
        </div>

        {{-- Flash message --}}
        @if(session('success'))
            <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800 dark:border-green-800 dark:bg-green-900/20 dark:text-green-300">
                {{ session('success') }}
            </div>
        @endif

        {{-- KPI Cards --}}
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
                <div class="flex items-center justify-between">
                    <flux:text class="text-xs font-semibold uppercase tracking-widest text-zinc-500">Chambres</flux:text>
                    <flux:icon name="building-office-2" class="size-5 text-zinc-400" />
                </div>
                <p class="mt-2 text-3xl font-bold text-zinc-900 dark:text-zinc-100">{{ $stats['total_rooms'] }}</p>
                <p class="mt-1 text-xs text-zinc-500">
                    <span class="text-green-600 dark:text-green-400">{{ $stats['available_rooms'] }} disponibles</span>
                    &middot; {{ $stats['occupied_rooms'] }} occupées
                </p>
            </div>

            <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
                <div class="flex items-center justify-between">
                    <flux:text class="text-xs font-semibold uppercase tracking-widest text-zinc-500">Clients</flux:text>
                    <flux:icon name="users" class="size-5 text-zinc-400" />
                </div>
                <p class="mt-2 text-3xl font-bold text-zinc-900 dark:text-zinc-100">{{ $stats['total_customers'] }}</p>
                <p class="mt-1 text-xs text-zinc-500">Clients enregistrés</p>
            </div>

            <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
                <div class="flex items-center justify-between">
                    <flux:text class="text-xs font-semibold uppercase tracking-widest text-zinc-500">Réservations</flux:text>
                    <flux:icon name="calendar-days" class="size-5 text-zinc-400" />
                </div>
                <p class="mt-2 text-3xl font-bold text-zinc-900 dark:text-zinc-100">{{ $stats['total_bookings'] }}</p>
                <p class="mt-1 text-xs text-zinc-500">
                    <span class="text-amber-600 dark:text-amber-400">{{ $stats['pending_bookings'] }} en attente</span>
                </p>
            </div>

            <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
                <div class="flex items-center justify-between">
                    <flux:text class="text-xs font-semibold uppercase tracking-widest text-zinc-500">Revenus</flux:text>
                    <flux:icon name="banknotes" class="size-5 text-zinc-400" />
                </div>
                <p class="mt-2 text-3xl font-bold text-zinc-900 dark:text-zinc-100">{{ number_format($stats['total_revenue'], 0, ',', ' ') }} €</p>
                <p class="mt-1 text-xs text-zinc-500">
                    <span class="text-red-500">{{ $stats['unpaid_invoices'] }} facture(s) impayée(s)</span>
                </p>
            </div>
        </div>

        {{-- Occupancy + Upcoming check-ins --}}
        <div class="grid gap-4 lg:grid-cols-3">
            {{-- Occupancy rate --}}
            <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
                <flux:heading size="sm" class="mb-4">Taux d'occupation</flux:heading>
                <div class="flex items-center gap-4">
                    <div class="relative flex size-24 items-center justify-center">
                        <svg class="size-24 -rotate-90" viewBox="0 0 36 36">
                            <circle cx="18" cy="18" r="15.9" fill="none" stroke="currentColor" stroke-width="2.5" class="text-zinc-200 dark:text-zinc-700" />
                            <circle cx="18" cy="18" r="15.9" fill="none" stroke="currentColor" stroke-width="2.5"
                                stroke-dasharray="{{ $occupancyRate }}, 100"
                                stroke-linecap="round"
                                class="{{ $occupancyRate >= 80 ? 'text-red-500' : ($occupancyRate >= 50 ? 'text-amber-500' : 'text-green-500') }}" />
                        </svg>
                        <span class="absolute text-lg font-bold text-zinc-900 dark:text-zinc-100">{{ $occupancyRate }}%</span>
                    </div>
                    <div class="space-y-1 text-sm">
                        <div class="flex items-center gap-2">
                            <span class="size-2 rounded-full bg-green-500"></span>
                            <span class="text-zinc-500">Disponibles : {{ $stats['available_rooms'] }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="size-2 rounded-full bg-red-500"></span>
                            <span class="text-zinc-500">Occupées : {{ $stats['occupied_rooms'] }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="size-2 rounded-full bg-amber-500"></span>
                            <span class="text-zinc-500">Maintenance : {{ $stats['maintenance_rooms'] }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Upcoming check-ins --}}
            <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900 lg:col-span-2">
                <flux:heading size="sm" class="mb-4">Arrivées prévues</flux:heading>
                @if($upcomingCheckIns->isEmpty())
                    <flux:text class="text-zinc-400">Aucune arrivée prévue.</flux:text>
                @else
                    <div class="space-y-2">
                        @foreach($upcomingCheckIns as $booking)
                            <div class="flex items-center justify-between rounded-lg bg-zinc-50 px-3 py-2 dark:bg-zinc-800">
                                <div>
                                    <p class="text-sm font-medium text-zinc-900 dark:text-zinc-100">{{ $booking->customer->name }}</p>
                                    <p class="text-xs text-zinc-500">{{ $booking->room->name }} &middot; {{ $booking->check_in_date->format('d/m/Y') }}</p>
                                </div>
                                <flux:badge :color="$booking->statusColor()">{{ ucfirst($booking->status) }}</flux:badge>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- Recent bookings --}}
        <div class="rounded-xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900">
            <div class="flex items-center justify-between border-b border-zinc-100 px-5 py-4 dark:border-zinc-700">
                <flux:heading size="sm">Dernières réservations</flux:heading>
                <flux:button variant="ghost" size="sm" href="{{ route('bookings.index') }}">Voir tout</flux:button>
            </div>
            @if($recentBookings->isEmpty())
                <div class="px-5 py-8 text-center">
                    <flux:text class="text-zinc-400">Aucune réservation pour le moment.</flux:text>
                </div>
            @else
                <flux:table>
                    <flux:table.columns>
                        <flux:table.column>Client</flux:table.column>
                        <flux:table.column>Chambre</flux:table.column>
                        <flux:table.column>Check-in</flux:table.column>
                        <flux:table.column>Check-out</flux:table.column>
                        <flux:table.column>Montant</flux:table.column>
                        <flux:table.column>Statut</flux:table.column>
                    </flux:table.columns>
                    <flux:table.rows>
                        @foreach($recentBookings as $booking)
                            <flux:table.row>
                                <flux:table.cell>
                                    <a href="{{ route('bookings.show', $booking) }}" class="font-medium text-zinc-900 hover:underline dark:text-zinc-100">
                                       {{ $booking->customer->name ?? 'Aucun client' }}
                                    </a>
                                </flux:table.cell>
                                <flux:table.cell class="text-zinc-500">{{ $booking->room->name }}</flux:table.cell>
                                <flux:table.cell class="text-zinc-500">{{ $booking->check_in_date->format('d/m/Y') }}</flux:table.cell>
                                <flux:table.cell class="text-zinc-500">{{ $booking->check_out_date->format('d/m/Y') }}</flux:table.cell>
                                <flux:table.cell class="font-medium">{{ number_format($booking->total_price, 2, ',', ' ') }} €</flux:table.cell>
                                <flux:table.cell><flux:badge :color="$booking->statusColor()">{{ ucfirst($booking->status) }}</flux:badge></flux:table.cell>
                            </flux:table.row>
                        @endforeach
                    </flux:table.rows>
                </flux:table>
            @endif
        </div>

    </div>
</x-layouts::app>
