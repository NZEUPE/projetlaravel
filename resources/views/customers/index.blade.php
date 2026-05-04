<x-layouts::app :title="__('Clients')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 p-6">

        <div class="flex items-center justify-between">
            <div>
                <flux:heading size="xl">Clients</flux:heading>
                <flux:text class="mt-1 text-zinc-500">Gestion de la clientèle</flux:text>
            </div>
            <flux:button variant="primary" href="{{ route('customers.create') }}" icon="plus">
                Ajouter un client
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
                    <flux:table.column>Nom</flux:table.column>
                    <flux:table.column>Email</flux:table.column>
                    <flux:table.column>Téléphone</flux:table.column>
                    <flux:table.column>N° ID</flux:table.column>
                    <flux:table.column>Réservations</flux:table.column>
                    <flux:table.column>Actions</flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    @forelse($customers as $customer)
                        <flux:table.row>
                            <flux:table.cell>
                                <a href="{{ route('customers.show', $customer) }}" class="font-medium text-zinc-900 hover:underline dark:text-zinc-100">
                                    {{ $customer->name }}
                                </a>
                            </flux:table.cell>
                            <flux:table.cell class="text-zinc-500">{{ $customer->email }}</flux:table.cell>
                            <flux:table.cell class="text-zinc-500">{{ $customer->phone ?? '—' }}</flux:table.cell>
                            <flux:table.cell class="text-zinc-500">{{ $customer->id_number ?? '—' }}</flux:table.cell>
                            <flux:table.cell>
                                <flux:badge color="zinc">{{ $customer->bookings_count }}</flux:badge>
                            </flux:table.cell>
                            <flux:table.cell>
                                <div class="flex items-center gap-2">
                                    <flux:button size="sm" variant="ghost" href="{{ route('customers.edit', $customer) }}" icon="pencil">Modifier</flux:button>
                                    <form method="POST" action="{{ route('customers.destroy', $customer) }}" onsubmit="return confirm('Supprimer ce client ?')">
                                        @csrf @method('DELETE')
                                        <flux:button size="sm" variant="danger" type="submit" icon="trash">Supprimer</flux:button>
                                    </form>
                                </div>
                            </flux:table.cell>
                        </flux:table.row>
                    @empty
                        <flux:table.row>
                            <flux:table.cell colspan="6" class="py-10 text-center text-zinc-400">
                                Aucun client enregistré.
                            </flux:table.cell>
                        </flux:table.row>
                    @endforelse
                </flux:table.rows>
            </flux:table>

            @if($customers->hasPages())
                <div class="border-t border-zinc-100 px-5 py-4 dark:border-zinc-700">
                    {{ $customers->links() }}
                </div>
            @endif
        </div>

    </div>
</x-layouts::app>
