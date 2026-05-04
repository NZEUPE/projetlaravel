<x-layouts::app :title="__('Factures')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 p-6">

        <div class="flex items-center justify-between">
            <div>
                <flux:heading size="xl">Factures</flux:heading>
                <flux:text class="mt-1 text-zinc-500">Suivi de la facturation et des paiements</flux:text>
            </div>
        </div>

        @if(session('success'))
            <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800 dark:border-green-800 dark:bg-green-900/20 dark:text-green-300">
                {{ session('success') }}
            </div>
        @endif

        <div class="rounded-xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900">
            <flux:table>
                <flux:table.columns>
                    <flux:table.column>N° Facture</flux:table.column>
                    <flux:table.column>Client</flux:table.column>
                    <flux:table.column>Chambre</flux:table.column>
                    <flux:table.column>Sous-total</flux:table.column>
                    <flux:table.column>Taxe</flux:table.column>
                    <flux:table.column>Total TTC</flux:table.column>
                    <flux:table.column>Statut</flux:table.column>
                    <flux:table.column>Payé le</flux:table.column>
                    <flux:table.column>Action</flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    @forelse($invoices as $invoice)
                        <flux:table.row>
                            <flux:table.cell>
                                <a href="{{ route('invoices.show', $invoice) }}" class="font-mono text-sm font-medium text-zinc-900 hover:underline dark:text-zinc-100">
                                    {{ $invoice->invoice_number }}
                                </a>
                            </flux:table.cell>
                            <flux:table.cell class="font-medium text-zinc-900 dark:text-zinc-100">{{ $invoice->booking->customer->name ?? 'Aucun client' }}</flux:table.cell>
                            <flux:table.cell class="text-zinc-500">{{ $invoice->booking->room->name }}</flux:table.cell>
                            <flux:table.cell class="text-zinc-500">{{ number_format($invoice->amount, 2, ',', ' ') }} €</flux:table.cell>
                            <flux:table.cell class="text-zinc-500">{{ number_format($invoice->tax_amount, 2, ',', ' ') }} €</flux:table.cell>
                            <flux:table.cell class="font-bold">{{ number_format($invoice->total_amount, 2, ',', ' ') }} €</flux:table.cell>
                            <flux:table.cell>
                                <flux:badge :color="$invoice->isPaid() ? 'lime' : 'red'">
                                    {{ $invoice->isPaid() ? 'Payée' : 'Impayée' }}
                                </flux:badge>
                            </flux:table.cell>
                            <flux:table.cell class="text-zinc-500">
                                {{ $invoice->paid_at ? $invoice->paid_at->format('d/m/Y') : '—' }}
                            </flux:table.cell>
                            <flux:table.cell>
                                <flux:button size="sm" variant="ghost" href="{{ route('invoices.show', $invoice) }}" icon="eye">Voir</flux:button>
                            </flux:table.cell>
                        </flux:table.row>
                    @empty
                        <flux:table.row>
                            <flux:table.cell colspan="9" class="py-10 text-center text-zinc-400">
                                Aucune facture disponible.
                            </flux:table.cell>
                        </flux:table.row>
                    @endforelse
                </flux:table.rows>
            </flux:table>

            @if($invoices->hasPages())
                <div class="border-t border-zinc-100 px-5 py-4 dark:border-zinc-700">
                    {{ $invoices->links() }}
                </div>
            @endif
        </div>

    </div>
</x-layouts::app>
