@extends('livewire.elements.admin.data-table')

@section('alerts')
    @if (session('success'))
        <div class="mb-3 alert alert-success" role="alert">
            <p class="mb-0">{{ session('success') }}</p>
        </div>
    @endif

    <div class="mb-3 d-flex align-items-center">
        <span class="mr-2">Stock actuel :</span>
        <span @class([
            'badge font-size-base',
            'badge-danger' => $this->product->stock <= 0,
            'badge-warning' => $this->product->stock > 0 && $this->product->stock <= 5,
            'badge-success' => $this->product->stock > 5,
        ])>{{ $this->product->stock }}</span>
        @if ($this->product->stock < 0)
            <small class="ml-2 text-danger">
                Stock négatif : des commandes payées attendent un réapprovisionnement.
            </small>
        @endif
    </div>
@endsection

@section('new-entry')
    @can('stock.update')
        <div class="mt-2 mt-sm-0 ml-sm-2 text-nowrap">
            <button type="button" class="btn btn-alt-success mr-1" wire:click="openForm('supply')">
                <i class="fa fa-plus"></i> Approvisionner
            </button>
            <button type="button" class="btn btn-alt-warning" wire:click="openForm('withdrawal')">
                <i class="fa fa-minus"></i> Puiser
            </button>
        </div>
    @endcan
@endsection

@section('tbody-content')
    @forelse ($this->items as $movement)
        <tr wire:key="movement-{{ $movement->id }}">
            <td class="text-nowrap">{{ $movement->created_at->format('d-m-Y H:i') }}</td>
            <td><span class="badge badge-{{ $movement->type->badge() }}">{{ $movement->type->render() }}</span></td>
            <td @class(['font-w600', 'text-success' => $movement->quantity > 0, 'text-danger' => $movement->quantity < 0])>
                {{ $movement->quantity > 0 ? '+' : '' }}{{ $movement->quantity }}
            </td>
            <td>{{ $movement->stock_after }}</td>
            <td>
                @if ($movement->order)
                    Commande <a href="{{ route('orders.index', ['q' => $movement->order->reference]) }}">{{ $movement->order->reference }}</a>
                @endif
                {{ $movement->reason }}
                @if (! $movement->order && ! $movement->reason)
                    —
                @endif
            </td>
            <td>{{ $movement->user ? $movement->user->firstname . ' ' . $movement->user->lastname : ($movement->order ? 'Client' : '—') }}</td>
        </tr>
    @empty
        <tr>
            <td colspan="6" class="text-center">Aucun mouvement de stock</td>
        </tr>
    @endforelse
@endsection

@section('modals')
    @can('stock.update')
        <div class="modal" id="stock-form-modal" tabindex="-1" role="dialog" aria-labelledby="stock-form-title"
            aria-hidden="true" wire:ignore.self x-data
            x-on:stock-form-open.window="jQuery($el).modal('show')"
            x-on:stock-saved.window="jQuery($el).modal('hide')">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="block block-rounded block-themed block-transparent mb-0">
                        <div class="block-header bg-primary-dark">
                            <h3 class="block-title" id="stock-form-title">
                                {{ $movementType === 'withdrawal' ? 'Puiser dans le stock' : 'Approvisionner' }}
                            </h3>
                            <div class="block-options">
                                <button type="button" class="btn-block-option" data-dismiss="modal" aria-label="Fermer">
                                    <i class="fa fa-fw fa-times"></i>
                                </button>
                            </div>
                        </div>
                        <form wire:submit="save">
                            <div class="block-content">
                                <p class="text-muted">
                                    {{ $this->product->name }} — stock actuel : {{ $this->product->stock }}
                                </p>

                                <div class="form-group">
                                    <label for="stock-quantity">Quantité <span class="text-danger">*</span></label>
                                    <input type="number" id="stock-quantity" min="1" step="1" required
                                        class="form-control @error('quantity') is-invalid @enderror"
                                        wire:model="quantity">
                                    @error('quantity')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="stock-reason">
                                        Motif
                                        @if ($movementType === 'withdrawal')
                                            <span class="text-danger">*</span>
                                        @endif
                                    </label>
                                    <input type="text" id="stock-reason" maxlength="255"
                                        class="form-control @error('reason') is-invalid @enderror"
                                        placeholder="{{ $movementType === 'withdrawal' ? 'Perte, casse, consommation…' : 'Livraison fournisseur, production…' }}"
                                        wire:model="reason">
                                    @error('reason')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="block-content block-content-full d-flex justify-content-between align-items-center border-top">
                                <button type="button" class="btn btn-alt-primary" data-dismiss="modal">Fermer</button>
                                <button type="submit" wire:loading.attr="disabled" @class([
                                    'btn',
                                    'btn-warning' => $movementType === 'withdrawal',
                                    'btn-success' => $movementType !== 'withdrawal',
                                ])>
                                    {{ $movementType === 'withdrawal' ? 'Retirer du stock' : 'Ajouter au stock' }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endcan
@endsection
