@props(['order'])

@can('orders.update')
    @foreach ($order->status->nextStatuses() as $next)
        @php($isCancel = $next === \App\Enums\OrderStatus::CANCELLED)
        <button type="button" wire:click="transition('{{ $order->id }}', '{{ $next->value }}')"
            wire:loading.attr="disabled"
            @if ($isCancel) wire:confirm="Annuler la commande {{ $order->reference }} ?" @endif
            @class([
                'mt-1 btn btn-sm mr-1',
                'btn-alt-danger' => $isCancel,
                'btn-alt-success' => ! $isCancel,
            ])>
            {{ $next->actionLabel() }}
        </button>
    @endforeach
@endcan
