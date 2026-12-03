@use('App\Enums\OrderStatus')
@php
    $order = $this->order;
    $current = array_search($order->status, $steps, true);
@endphp

<div>
    <div class="breadcumb-wrapper breadcumb-compact" data-bg-src="{{ asset('assets/img/breadcumb/breadcumb-bg-2.jpg') }}">
        <div class="container">
            <div class="breadcumb-content">
                <h2 class="breadcumb-title">Ma commande</h2>
                <div class="breadcumb-menu-wrapper">
                    <ul class="breadcumb-menu">
                        <li><a href="/">Acceuil</a></li>
                        <li><a href="{{ route('shop') }}">Shop</a></li>
                        <li>{{ $order->reference }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <section class="shop-products-section space-extra-bottom">
        <div class="th-cart-wrapper">
            <div class="container">
                <div class="woocommerce-notices-wrapper">
                    <div class="woocommerce-message">
                        @if ($order->status === OrderStatus::CANCELLED)
                            Votre commande <strong>{{ $order->reference }}</strong> a été annulée.
                        @else
                            Merci {{ $order->customer_name }} ! Votre commande <strong>{{ $order->reference }}</strong> est enregistrée.
                            Nous vous contacterons sur WhatsApp au {{ $order->customer_whatsapp }}.
                        @endif
                    </div>
                </div>

                <div class="mb-4">
                    <p class="mb-2">
                        Statut :
                        <span class="badge bg-{{ $order->status->badge() }}">{{ $order->status->render() }}</span>
                        <small class="text-muted ms-2">Passée le {{ $order->created_at->format('d/m/Y à H:i') }}</small>
                    </p>
                    @if ($order->status !== OrderStatus::CANCELLED)
                        <ol class="d-flex flex-wrap gap-3 list-unstyled mb-0">
                            @foreach ($steps as $index => $step)
                                @php $done = $current !== false && $index <= $current; @endphp
                                <li @class(['text-muted' => ! $done, 'fw-bold' => $done])
                                    @if ($index === $current) aria-current="step" @endif>
                                    <i @class(['fa-solid fa-circle-check' => $done, 'fa-regular fa-circle' => ! $done])></i>
                                    {{ $step->render() }}
                                </li>
                            @endforeach
                        </ol>
                    @endif
                </div>

                <div class="row justify-content-between">
                    <div class="col-md-6">
                        <h2 class="h4 summary-title">Récapitulatif</h2>
                        <table class="cart_totals">
                            <tbody>
                                @foreach ($order->items as $line)
                                    <tr wire:key="order-line-{{ $line->id }}">
                                        <td>{{ $line->product_name }} × {{ $line->quantity }}</td>
                                        <td><span class="amount"><bdi>{{ number_format($line->line_total, 0, ',', ' ') }}<span> FCFA</span></bdi></span></td>
                                    </tr>
                                @endforeach
                                <tr>
                                    <td>Sous-total</td>
                                    <td><span class="amount"><bdi>{{ number_format($order->subtotal, 0, ',', ' ') }}<span> FCFA</span></bdi></span></td>
                                </tr>
                                <tr>
                                    <td>Mode</td>
                                    <td>{{ $order->fulfillment->render() }}@if ($order->delivery_address) : {{ $order->delivery_address }}@endif</td>
                                </tr>
                                @if ($order->delivery_fee > 0)
                                    <tr>
                                        <td>Frais de livraison</td>
                                        <td><span class="amount"><bdi>{{ number_format($order->delivery_fee, 0, ',', ' ') }}<span> FCFA</span></bdi></span></td>
                                    </tr>
                                @endif
                                @if ($order->discount > 0)
                                    <tr>
                                        <td>Code promo ({{ $order->coupon_code }})</td>
                                        <td><span class="amount coupon-discount"><bdi>-{{ number_format($order->discount, 0, ',', ' ') }}<span> FCFA</span></bdi></span></td>
                                    </tr>
                                @endif
                            </tbody>
                            <tfoot>
                                <tr class="order-total">
                                    <td>Total</td>
                                    <td><strong><span class="amount"><bdi>{{ number_format($order->total, 0, ',', ' ') }}<span> FCFA</span></bdi></span></strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="col-md-6 col-lg-5">
                        <h2 class="h4 summary-title">Paiement Orange Money</h2>
                        @if ($order->isPaid())
                            <div class="woocommerce-message">Commande payée. Merci !</div>
                            @if ($paid = $order->successfulPayment())
                                <table class="cart_totals">
                                    <tbody>
                                        <tr>
                                            <td>Référence commande</td>
                                            <td><code style="user-select: all;">{{ $order->reference }}</code></td>
                                        </tr>
                                        <tr>
                                            <td>Référence transaction</td>
                                            <td><code style="user-select: all;">{{ $paid->transaction_id }}</code></td>
                                        </tr>
                                        @if ($paid->provider_reference)
                                            <tr>
                                                <td>Référence Orange Money</td>
                                                <td><code style="user-select: all;">{{ $paid->provider_reference }}</code></td>
                                            </tr>
                                        @endif
                                        <tr>
                                            <td>Montant</td>
                                            <td><span class="amount"><bdi>{{ number_format($paid->amount, 0, ',', ' ') }}<span> FCFA</span></bdi></span></td>
                                        </tr>
                                        @if ($paid->paid_at)
                                            <tr>
                                                <td>Payé le</td>
                                                <td>{{ $paid->paid_at->format('d/m/Y H:i') }}</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                                <p class="small text-muted">Conservez ces références : elles vous seront demandées en cas de réclamation.</p>
                            @endif
                        @elseif ($this->pendingPayment)
                            <div class="woocommerce-message">
                                Votre paiement est en attente de confirmation par Orange Money.
                                Ne refaites pas de paiement : vérifiez son statut dans quelques instants.
                            </div>
                            <button type="button" wire:click="checkPayment" wire:loading.attr="disabled" class="th-btn">
                                <span wire:loading.remove wire:target="checkPayment">Vérifier le paiement</span>
                                <span wire:loading wire:target="checkPayment">Vérification…</span>
                            </button>
                        @elseif (! $order->isPayable())
                            <p>Cette commande a été annulée : elle ne peut plus être payée. Contactez-nous sur WhatsApp pour toute question.</p>
                        @elseif (! $payments_available)
                            <p>Le paiement Orange Money en ligne n'est pas encore disponible. Nous vous contacterons sur WhatsApp pour le règlement.</p>
                        @else
                            @if ($payment_error)
                                <div class="alert alert-danger">{{ $payment_error }}</div>
                            @endif
                            <ol class="mb-3">
                                <li>Sur votre téléphone Orange, composez <strong>{{ str_replace('{montant}', $order->total, config('services.orange_money.otp_ussd')) }}</strong> pour générer votre code OTP.</li>
                                <li>Saisissez ci-dessous votre numéro Orange Money et le code OTP reçu.</li>
                            </ol>
                            <form wire:submit="payOrder">
                                <div class="form-group mb-3">
                                    <label for="payer_phone">Numéro Orange Money (Burkina Faso) *</label>
                                    <div class="input-group">
                                        <span class="input-group-text">+226</span>
                                        <input wire:model="payer_phone" id="payer_phone" type="tel" inputmode="numeric" class="form-control" placeholder="70 00 00 00">
                                    </div>
                                    @error('payer_phone') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                                <div class="form-group mb-3">
                                    <label for="otp">Code OTP *</label>
                                    <input wire:model="otp" id="otp" type="text" inputmode="numeric" autocomplete="one-time-code" class="form-control">
                                    @error('otp') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                                <button type="submit" class="th-btn" wire:loading.attr="disabled" wire:target="payOrder">
                                    <span wire:loading.remove wire:target="payOrder">Payer {{ number_format($order->total, 0, ',', ' ') }} FCFA</span>
                                    <span wire:loading wire:target="payOrder">Paiement en cours…</span>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                <div class="mt-4">
                    <a href="{{ route('shop') }}" class="th-btn style2">Retour à la boutique</a>
                </div>
            </div>
        </div>
    </section>
</div>
