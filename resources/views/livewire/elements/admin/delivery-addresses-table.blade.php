@extends('livewire.elements.admin.data-table')

@section('new-entry')
    @can('delivery_addresses.create')
        <button type="button" class="btn btn-alt-primary" data-toggle="modal" data-target="#create-form-modal">
            Nouveau lieu de livraison
        </button>
    @endcan
@endsection

@section('tbody-content')
    @forelse ($this->items as $deliveryAddress)
        <tr>
            <td>{{ $deliveryAddress->name }}</td>
            <td class="text-nowrap">{{ number_format((float) $deliveryAddress->fee, 0, ',', ' ') }} FCFA</td>
            <td>{{ $deliveryAddress->created_at->format('d-m-Y') }}</td>
            <td>{{ $deliveryAddress->updated_at->format('d-m-Y') }}</td>
            <td>
                <div>
                    @can('delivery_addresses.update')
                        <x-delivery-addresses.edit-modal :delivery-address="$deliveryAddress" />
                    @endcan
                    @can('delivery_addresses.delete')
                        <x-delivery-addresses.delete-modal :delivery-address="$deliveryAddress" />
                    @endcan
                    @cannot('delivery_addresses.update')
                        @cannot('delivery_addresses.delete')
                            <span>-</span>
                        @endcannot
                    @endcannot
                </div>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="5" class="text-center">Aucun lieu de livraison trouvé</td>
        </tr>
    @endforelse
@endsection
