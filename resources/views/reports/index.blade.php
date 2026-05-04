<x-layouts::app :title="__('Rapports')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 p-6">

        <div>
            <flux:heading size="xl">Rapports & Statistiques</flux:heading>
            <flux:text class="mt-1 text-zinc-500">Analyse des performances de l'établissement</flux:text>
        </div>

        {{-- KPI Row --}}
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
                <flux:text class="text-xs font-semibold uppercase tracking-widest text-zinc-400">Taux d'occupation</flux:text>
                <p class="mt-2 text-4xl font-bold {{ $occupancyRate >= 80 ? 'text-red-500' : ($occupancyRate >= 50 ? 'text-amber-500' : 'text-green-500') }}">
                    {{ $occupancyRate }}%
                </p>
                <p class="mt-1 text-xs text-zinc-500">{{ $occupiedRooms }} / {{ $totalRooms }} chambres occupées</p>
            </div>

            <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
                <flux:text class="text-xs font-semibold uppercase tracking-widest text-zinc-400">Réservations totales</flux:text>
                <p class="mt-2 text-4xl font-bold text-zinc-900 dark:text-zinc-100">{{ $totalBookings }}</p>
                <p class="mt-1 text-xs text-zinc-500">{{ $bookingsThisMonth }} ce mois-ci</p>
            </div>

            <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
                <flux:text class="text-xs font-semibold uppercase tracking-widest text-zinc-400">Revenus totaux</flux:text>
                <p class="mt-2 text-4xl font-bold text-zinc-900 dark:text-zinc-100">{{ number_format($totalRevenue, 0, ',', ' ') }} €</p>
                <p class="mt-1 text-xs text-zinc-500">{{ number_format($revenueThisMonth, 0, ',', ' ') }} € ce mois-ci</p>
            </div>

            <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
                <flux:text class="text-xs font-semibold uppercase tracking-widest text-zinc-400">Chambres totales</flux:text>
                <p class="mt-2 text-4xl font-bold text-zinc-900 dark:text-zinc-100">{{ $totalRooms }}</p>
                <p class="mt-1 text-xs text-zinc-500">{{ $totalRooms - $occupiedRooms }} disponibles</p>
            </div>
        </div>

        <div class="grid gap-4 lg:grid-cols-2">
            {{-- Top rooms --}}
            <div class="rounded-xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900">
                <div class="border-b border-zinc-100 px-5 py-4 dark:border-zinc-700">
                    <flux:heading size="sm">Top 5 chambres (réservations)</flux:heading>
                </div>
                <div class="p-5 space-y-3">
                    @forelse($topRooms as $index => $room)
                        <div class="flex items-center gap-3">
                            <span class="flex size-7 shrink-0 items-center justify-center rounded-full bg-zinc-100 text-xs font-bold text-zinc-600 dark:bg-zinc-800 dark:text-zinc-300">
                                {{ $index + 1 }}
                            </span>
                            <div class="flex-1">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-medium text-zinc-900 dark:text-zinc-100">{{ $room->name }}</span>
                                    <span class="text-sm font-bold text-zinc-900 dark:text-zinc-100">{{ $room->bookings_count }}</span>
                                </div>
                                <div class="mt-1 h-1.5 w-full rounded-full bg-zinc-100 dark:bg-zinc-700">
                                    @php $max = $topRooms->first()->bookings_count ?: 1; @endphp
                                    <div class="h-1.5 rounded-full bg-zinc-800 dark:bg-zinc-200"
                                         style="width: {{ round(($room->bookings_count / $max) * 100) }}%"></div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <flux:text class="text-zinc-400">Aucune donnée disponible.</flux:text>
                    @endforelse
                </div>
            </div>

            {{-- Bookings per month --}}
            <div class="rounded-xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900">
                <div class="border-b border-zinc-100 px-5 py-4 dark:border-zinc-700">
                    <flux:heading size="sm">Réservations par mois (6 derniers mois)</flux:heading>
                </div>
                <div class="p-5 space-y-3">
                    @forelse($bookingsPerMonth as $item)
                        @php $maxMonth = $bookingsPerMonth->max('total') ?: 1; @endphp
                        <div class="flex items-center gap-3">
                            <span class="w-16 shrink-0 text-xs text-zinc-500">{{ \Carbon\Carbon::createFromFormat('Y-m', $item->month)->translatedFormat('M Y') }}</span>
                            <div class="flex-1">
                                <div class="flex items-center justify-between">
                                    <div class="h-2 flex-1 rounded-full bg-zinc-100 dark:bg-zinc-700 mr-3">
                                        <div class="h-2 rounded-full bg-zinc-700 dark:bg-zinc-300"
                                             style="width: {{ round(($item->total / $maxMonth) * 100) }}%"></div>
                                    </div>
                                    <span class="text-sm font-bold text-zinc-900 dark:text-zinc-100">{{ $item->total }}</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <flux:text class="text-zinc-400">Aucune réservation ces 6 derniers mois.</flux:text>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Room status table --}}
        <div class="rounded-xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900">
            <div class="border-b border-zinc-100 px-5 py-4 dark:border-zinc-700">
                <flux:heading size="sm">Statistiques par chambre</flux:heading>
            </div>
            <flux:table>
                <flux:table.columns>
                    <flux:table.column>Chambre</flux:table.column>
                    <flux:table.column>Type</flux:table.column>
                    <flux:table.column>Prix / nuit</flux:table.column>
                    <flux:table.column>Statut actuel</flux:table.column>
                    <flux:table.column>Total réservations</flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    @foreach($roomStats as $room)
                        <flux:table.row>
                            <flux:table.cell class="font-medium text-zinc-900 dark:text-zinc-100">{{ $room->name }}</flux:table.cell>
                            <flux:table.cell class="capitalize text-zinc-500">{{ $room->type }}</flux:table.cell>
                            <flux:table.cell class="text-zinc-500">{{ number_format($room->price_per_night, 2, ',', ' ') }} €</flux:table.cell>
                            <flux:table.cell>
                                @php
                                    $color = match($room->status) { 'available' => 'lime', 'occupied' => 'red', 'maintenance' => 'amber', default => 'zinc' };
                                    $label = match($room->status) { 'available' => 'Disponible', 'occupied' => 'Occupée', 'maintenance' => 'Maintenance', default => $room->status };
                                @endphp
                                <flux:badge :color="$color">{{ $label }}</flux:badge>
                            </flux:table.cell>
                            <flux:table.cell class="font-medium">{{ $room->bookings_count }}</flux:table.cell>
                        </flux:table.row>
                    @endforeach
                </flux:table.rows>
            </flux:table>
        </div>

    </div>
</x-layouts::app>
