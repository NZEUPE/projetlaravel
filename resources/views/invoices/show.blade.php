<x-layouts::app :title="$invoice->invoice_number">
    <div class="flex h-full w-full flex-1 flex-col gap-6 p-6">

        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <flux:button variant="ghost" href="{{ route('invoices.index') }}" icon="arrow-left">Retour</flux:button>
                <div>
                    <flux:heading size="xl">{{ $invoice->invoice_number }}</flux:heading>
                    <flux:text class="mt-0.5 text-zinc-500">Émise le {{ $invoice->created_at->format('d/m/Y') }}</flux:text>
                </div>
            </div>
            <flux:badge :color="$invoice->isPaid() ? 'lime' : 'red'" size="lg">
                {{ $invoice->isPaid() ? 'Payée' : 'Impayée' }}
            </flux:badge>
        </div>

        @if(session('success'))
            <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800 dark:border-green-800 dark:bg-green-900/20 dark:text-green-300">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 dark:border-red-800 dark:bg-red-900/20 dark:text-red-300">
                {{ session('error') }}
            </div>
        @endif

        <div class="max-w-2xl space-y-4">
            {{-- Invoice document --}}
            <div class="rounded-xl border border-zinc-200 bg-white p-8 dark:border-zinc-700 dark:bg-zinc-900">
                {{-- Header --}}
                <div class="flex items-start justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-zinc-900 dark:text-zinc-100">FACTURE</h1>
                        <p class="font-mono text-zinc-500">{{ $invoice->invoice_number }}</p>
                    </div>
                    <div class="text-right text-sm text-zinc-500">
                        <p class="font-semibold text-zinc-900 dark:text-zinc-100">{{ config('app.name') }}</p>
                        <p>Hôtel / Maison d'hôtes</p>
                    </div>
                </div>

                <div class="my-6 border-t border-zinc-100 dark:border-zinc-700"></div>

                {{-- Client & booking info --}}
                <div class="grid gap-6 sm:grid-cols-2">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-widest text-zinc-400">Facturé à</p>
                        <p class="mt-1 font-semibold text-zinc-900 dark:text-zinc-100">{{ $invoice->booking->customer->name }}</p>
                        <p class="text-sm text-zinc-500">{{ $invoice->booking->customer->email }}</p>
                        <p class="text-sm text-zinc-500">{{ $invoice->booking->customer->phone }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-widest text-zinc-400">Réservation</p>
                        <p class="mt-1 font-semibold text-zinc-900 dark:text-zinc-100">{{ $invoice->booking->room->name }}</p>
                        <p class="text-sm text-zinc-500">Check-in : {{ $invoice->booking->check_in_date->format('d/m/Y') }}</p>
                        <p class="text-sm text-zinc-500">Check-out : {{ $invoice->booking->check_out_date->format('d/m/Y') }}</p>
                        <p class="text-sm text-zinc-500">Durée : {{ $invoice->booking->nights }} nuit(s)</p>
                    </div>
                </div>

                <div class="my-6 border-t border-zinc-100 dark:border-zinc-700"></div>

                {{-- Line items --}}
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-zinc-100 dark:border-zinc-700">
                            <th class="pb-2 text-left font-semibold text-zinc-500">Description</th>
                            <th class="pb-2 text-right font-semibold text-zinc-500">Quantité</th>
                            <th class="pb-2 text-right font-semibold text-zinc-500">Prix unit.</th>
                            <th class="pb-2 text-right font-semibold text-zinc-500">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b border-zinc-50 dark:border-zinc-800">
                            <td class="py-3 text-zinc-900 dark:text-zinc-100">
                                Séjour — {{ $invoice->booking->room->name }} ({{ ucfirst($invoice->booking->room->type) }})
                            </td>
                            <td class="py-3 text-right text-zinc-500">{{ $invoice->booking->nights }} nuit(s)</td>
                            <td class="py-3 text-right text-zinc-500">{{ number_format($invoice->booking->room->price_per_night, 2, ',', ' ') }} €</td>
                            <td class="py-3 text-right font-medium text-zinc-900 dark:text-zinc-100">{{ number_format($invoice->amount, 2, ',', ' ') }} €</td>
                        </tr>
                    </tbody>
                </table>

                {{-- Totals --}}
                <div class="ml-auto mt-4 w-64 space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-zinc-500">Sous-total</span>
                        <span>{{ number_format($invoice->amount, 2, ',', ' ') }} €</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-zinc-500">TVA (10%)</span>
                        <span>{{ number_format($invoice->tax_amount, 2, ',', ' ') }} €</span>
                    </div>
                    <div class="flex justify-between border-t border-zinc-200 pt-2 text-base font-bold dark:border-zinc-600">
                        <span>Total TTC</span>
                        <span>{{ number_format($invoice->total_amount, 2, ',', ' ') }} €</span>
                    </div>
                </div>

                @if($invoice->isPaid())
                    <div class="mt-6 rounded-lg bg-green-50 p-4 text-sm dark:bg-green-900/20">
                        <p class="font-semibold text-green-800 dark:text-green-300">✓ Paiement reçu</p>
                        <p class="text-green-700 dark:text-green-400">
                            Le {{ $invoice->paid_at->format('d/m/Y à H:i') }} — par {{ ucfirst($invoice->payment_method) }}
                        </p>
                    </div>
                @endif
            </div>

            {{-- Payment form --}}
            @if(! $invoice->isPaid())
                <div class="rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-900">
                    <flux:heading size="sm" class="mb-4">Enregistrer un paiement</flux:heading>

                    @if($errors->any())
                        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 dark:border-red-800 dark:bg-red-900/20 dark:text-red-300">
                            @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                        </div>
                    @endif

                    <form method="POST" action="{{ route('invoices.pay', $invoice) }}" class="flex items-end gap-4">
                        @csrf
                        <div class="flex-1">
                            <flux:select label="Mode de paiement" name="payment_method">
                                <option value="">Sélectionner</option>
                                <option value="cash" @selected(old('payment_method') === 'cash')>Espèces</option>
                                <option value="card" @selected(old('payment_method') === 'card')>Carte bancaire</option>
                                <option value="transfer" @selected(old('payment_method') === 'transfer')>Virement</option>
                                <option value="mobile" @selected(old('payment_method') === 'mobile')>Mobile Money</option>
                            </flux:select>
                            @error('payment_method')<p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                        </div>
                        <flux:button type="submit" variant="primary" icon="check-circle">
                            Confirmer le paiement
                        </flux:button>
                    </form>
                </div>
            @endif
        </div>

    </div>
</x-layouts::app>
