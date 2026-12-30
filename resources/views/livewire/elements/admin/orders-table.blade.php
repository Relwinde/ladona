@extends('livewire.elements.admin.data-table')

{{-- Refresh the list periodically so new orders and status changes show up without reloading. --}}
@section('root-attributes', 'wire:poll.15s')

@section('alerts')
    @if ($alert)
        <div @class([
            'mb-3 alert',
            'alert-success' => $alert['type'] === 'success',
            'alert-danger' => $alert['type'] === 'error',
        ]) role="alert">
            <button type="button" class="close" aria-label="Fermer" wire:click="dismissAlert">
                <span aria-hidden="true">&times;</span>
            </button>
            <p class="mb-0">{{ $alert['message'] }}</p>
            @if (! empty($alert['whatsapp_url']))
                <a href="{{ $alert['whatsapp_url'] }}" target="_blank" rel="noopener" class="mt-2 btn btn-sm btn-success">
                    <i class="fab fa-whatsapp"></i>
                    <span>Prévenir sur WhatsApp</span>
                </a>
            @endif
        </div>
    @endif
@endsection

@section('new-entry')
    <select class="form-control mt-2 mt-sm-0 ml-sm-2" style="max-width: 240px;" wire:model.live="status"
        aria-label="Filtrer par statut">
        <option value="">Tous les statuts</option>
        @foreach (\App\Enums\OrderStatus::cases() as $case)
            <option value="{{ $case->value }}">{{ $case->render() }}</option>
        @endforeach
    </select>
@endsection

@section('tbody-content')
    @forelse ($this->items as $order)
        <tr wire:key="order-{{ $order->id }}">
            <td class="font-w600">{{ $order->reference }}</td>
            <td>
                <div>{{ $order->customer_name }}</div>
                <a href="{{ $order->whatsappUrl() }}" target="_blank" rel="noopener" class="text-success">
                    <i class="fab fa-whatsapp"></i>
                    <span>{{ $order->customer_whatsapp }}</span>
                </a>
            </td>
            <td>{{ $order->fulfillment->render() }}</td>
            <td class="text-nowrap">{{ number_format($order->total, 0, ',', ' ') }} FCFA</td>
            <td>
                <span class="badge badge-{{ $order->status->badge() }}">{{ $order->status->render() }}</span>
            </td>
            <td class="text-nowrap">{{ $order->created_at->format('d-m-Y H:i') }}</td>
            <td>
                <button type="button" class="mt-1 btn btn-sm btn-alt-info mr-1"
                    wire:click="showOrder('{{ $order->id }}')">
                    <i class="fa fa-eye"></i>
                    <span>Détail</span>
                </button>
                <x-orders.delivery-slip-button :order="$order" class="mt-1 mr-1" />
                <x-orders.transition-buttons :order="$order" />
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="7" class="text-center">Aucune commande trouvée</td>
        </tr>
    @endforelse
@endsection

@section('modals')
    @php($selected = $this->selectedOrder)

    <div class="modal" id="order-detail-modal" tabindex="-1" role="dialog" aria-labelledby="order-detail-title"
        aria-hidden="true" wire:ignore.self x-data x-on:order-detail-open.window="jQuery($el).modal('show')">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="block block-rounded block-themed block-transparent mb-0">
                    <div class="block-header bg-primary-dark">
                        <h3 class="block-title" id="order-detail-title">Commande {{ $selected?->reference }}</h3>
                        <div class="block-options">
                            <button type="button" class="btn-block-option" data-dismiss="modal" aria-label="Fermer">
                                <i class="fa fa-fw fa-times"></i>
                            </button>
                        </div>
                    </div>

                    @if ($selected)
                        <div class="block-content">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <h4 class="h6 text-uppercase text-muted mb-2">Client</h4>
                                    <p class="mb-1 font-w600">{{ $selected->customer_name }}</p>
                                    <p class="mb-1">
                                        <a href="{{ $selected->whatsappUrl() }}" target="_blank" rel="noopener"
                                            class="text-success">
                                            <i class="fab fa-whatsapp"></i> {{ $selected->customer_whatsapp }}
                                        </a>
                                    </p>
                                    @if ($selected->customer_phone)
                                        <p class="mb-1"><i class="fa fa-phone"></i> {{ $selected->customer_phone }}</p>
                                    @endif
                                </div>
                                <div class="col-md-6 mb-3">
                                    <h4 class="h6 text-uppercase text-muted mb-2">Commande</h4>
                                    <p class="mb-1">
                                        <span class="badge badge-{{ $selected->status->badge() }}">
                                            {{ $selected->status->render() }}
                                        </span>
                                    </p>
                                    <p class="mb-1">Passée le {{ $selected->created_at->format('d-m-Y H:i') }}</p>
                                    <p class="mb-1">
                                        {{ $selected->fulfillment->render() }}@if ($selected->delivery_address) : {{ $selected->delivery_address }}@endif
                                    </p>
                                    @if ($selected->paid_at)
                                        <p class="mb-1">Payée le {{ $selected->paid_at->format('d-m-Y H:i') }}</p>
                                    @endif
                                </div>
                            </div>

                            @if ($selected->notes)
                                <div class="alert alert-secondary">
                                    <strong>Notes :</strong> {{ $selected->notes }}
                                </div>
                            @endif

                            <h4 class="h6 text-uppercase text-muted mb-2">Articles</h4>
                            <div class="table-responsive">
                                <table class="table table-sm table-vcenter">
                                    <thead>
                                        <tr>
                                            <th>Produit</th>
                                            <th class="text-right">Prix unitaire</th>
                                            <th class="text-center">Qté</th>
                                            <th class="text-right">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($selected->items as $item)
                                            <tr>
                                                <td>{{ $item->product_name }}</td>
                                                <td class="text-right text-nowrap">
                                                    {{ number_format($item->unit_price, 0, ',', ' ') }} FCFA
                                                </td>
                                                <td class="text-center">{{ $item->quantity }}</td>
                                                <td class="text-right text-nowrap">
                                                    {{ number_format($item->line_total, 0, ',', ' ') }} FCFA
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="3" class="text-right">Sous-total</td>
                                            <td class="text-right text-nowrap">
                                                {{ number_format($selected->subtotal, 0, ',', ' ') }} FCFA
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="3" class="text-right">Frais de livraison</td>
                                            <td class="text-right text-nowrap">
                                                {{ number_format($selected->delivery_fee, 0, ',', ' ') }} FCFA
                                            </td>
                                        </tr>
                                        @if ($selected->discount > 0)
                                            <tr>
                                                <td colspan="3" class="text-right">Code promo ({{ $selected->coupon_code }})</td>
                                                <td class="text-right text-nowrap text-success">
                                                    -{{ number_format($selected->discount, 0, ',', ' ') }} FCFA
                                                </td>
                                            </tr>
                                        @endif
                                        <tr>
                                            <td colspan="3" class="text-right font-w600">Total</td>
                                            <td class="text-right text-nowrap font-w600">
                                                {{ number_format($selected->total, 0, ',', ' ') }} FCFA
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>

                            <h4 class="h6 text-uppercase text-muted mb-2">Paiements Orange Money</h4>
                            @if ($selected->payments->isEmpty())
                                <p class="text-muted">Aucune tentative de paiement.</p>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-sm table-vcenter">
                                        <thead>
                                            <tr>
                                                <th>Transaction</th>
                                                <th>Payeur</th>
                                                <th class="text-right">Montant</th>
                                                <th>Statut</th>
                                                <th>Réf. Orange</th>
                                                <th>Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($selected->payments as $payment)
                                                <tr>
                                                    <td class="font-size-sm">{{ $payment->transaction_id }}</td>
                                                    <td>{{ $payment->payer_phone }}</td>
                                                    <td class="text-right text-nowrap">
                                                        {{ number_format($payment->amount, 0, ',', ' ') }} {{ $payment->currency }}
                                                    </td>
                                                    <td>
                                                        <span @class([
                                                            'badge',
                                                            'badge-success' => $payment->status === \App\Enums\PaymentStatus::SUCCESS,
                                                            'badge-danger' => $payment->status === \App\Enums\PaymentStatus::FAILED,
                                                            'badge-warning' => $payment->status === \App\Enums\PaymentStatus::PENDING,
                                                        ])>{{ $payment->status->render() }}</span>
                                                    </td>
                                                    <td>{{ $payment->provider_reference ?? '—' }}</td>
                                                    <td class="text-nowrap">
                                                        {{ ($payment->paid_at ?? $payment->created_at)->format('d-m-Y H:i') }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>

                        <div class="block-content block-content-full d-flex justify-content-between align-items-center border-top">
                            <button type="button" class="btn btn-alt-primary" data-dismiss="modal">Fermer</button>
                            <div>
                                <x-orders.delivery-slip-button :order="$selected" class="mr-1" />
                                <x-orders.transition-buttons :order="$selected" />
                            </div>
                        </div>
                    @else
                        <div class="block-content block-content-full text-center text-muted">Chargement…</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
