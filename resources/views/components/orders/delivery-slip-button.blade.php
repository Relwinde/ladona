@props(['order'])

@if ($order->hasDeliverySlip())
    @can('orders.view')
        <a href="{{ route('orders.delivery-slip', $order) }}" target="_blank" rel="noopener"
            {{ $attributes->merge(['class' => 'btn btn-sm btn-alt-secondary']) }}>
            <i class="fa fa-print"></i>
            <span>Bordereau</span>
        </a>
    @endcan
@endif
