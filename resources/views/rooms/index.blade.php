<x-layouts::app :title="__('Chambres')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 p-6">

        <div class="flex items-center justify-between">
            <div>
                <flux:heading size="xl">Chambres</flux:heading>
                <flux:text class="mt-1 text-zinc-500">Gestion des chambres de l'établissement</flux:text>
            </div>
            <flux:button variant="primary" href="{{ route('rooms.create') }}" icon="plus">
                Ajouter une chambre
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
                    <flux:table.column>Chambre</flux:table.column>
                    <flux:table.column>Type</flux:table.column>
                    <flux:table.column>Capacité</flux:table.column>
                    <flux:table.column>Prix / nuit</flux:table.column>
                    <flux:table.column>Statut</flux:table.column>
                    <flux:table.column>Actions</flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    @forelse($rooms as $room)
                        <flux:table.row>
                            <flux:table.cell>
                                <div>
                                    <a href="{{ route('rooms.show', $room) }}" class="font-medium text-zinc-900 hover:underline dark:text-zinc-100">{{ $room->name }}</a>
                                    @if($room->description)
                                        <p class="text-xs text-zinc-400 truncate max-w-xs">{{ Str::limit($room->description, 60) }}</p>
                                    @endif
                                </div>
                            </flux:table.cell>
                            <flux:table.cell class="capitalize text-zinc-600 dark:text-zinc-400">{{ $room->type }}</flux:table.cell>
                            <flux:table.cell class="text-zinc-600 dark:text-zinc-400">{{ $room->capacity }} pers.</flux:table.cell>
                            <flux:table.cell class="font-medium">{{ number_format($room->price_per_night, 2, ',', ' ') }} €</flux:table.cell>
                            <flux:table.cell>
                                @php
                                    $color = match($room->status) {
                                        'available'   => 'lime',
                                        'occupied'    => 'red',
                                        'maintenance' => 'amber',
                                        default       => 'zinc',
                                    };
                                    $label = match($room->status) {
                                        'available'   => 'Disponible',
                                        'occupied'    => 'Occupée',
                                        'maintenance' => 'Maintenance',
                                        default       => $room->status,
                                    };
                                @endphp
                                <flux:badge :color="$color">{{ $label }}</flux:badge>
                            </flux:table.cell>
                            <flux:table.cell>
                                <div class="flex items-center gap-2">
                                    <flux:button size="sm" variant="ghost" href="{{ route('rooms.edit', $room) }}" icon="pencil">Modifier</flux:button>
                                    <form method="POST" action="{{ route('rooms.destroy', $room) }}" onsubmit="return confirm('Supprimer cette chambre ?')">
                                        @csrf @method('DELETE')
                                        <flux:button size="sm" variant="danger" type="submit" icon="trash">Supprimer</flux:button>
                                    </form>
                                </div>
                            </flux:table.cell>
                        </flux:table.row>
                    @empty
                        <flux:table.row>
                            <flux:table.cell colspan="6" class="py-10 text-center text-zinc-400">
                                Aucune chambre enregistrée.
                            </flux:table.cell>
                        </flux:table.row>
                    @endforelse
                </flux:table.rows>
            </flux:table>

            @if($rooms->hasPages())
                <div class="border-t border-zinc-100 px-5 py-4 dark:border-zinc-700">
                    {{ $rooms->links() }}
                </div>
            @endif
        </div>

    </div>
</x-layouts::app>
