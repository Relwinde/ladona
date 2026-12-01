@extends('livewire.elements.admin.data-table')

@section('new-entry')
    @can('products.create')
        <a href="{{ route('products.create') }}" class="btn btn-alt-primary">
            Nouveau produit
        </a>
    @endcan
@endsection

@section('tbody-content')
    @forelse ($this->items as $product)
        <tr>
            <td>
                <img src="{{ asset('assets/img/product/' . $product->img) }}" alt="{{ $product->name }}"
                    style="width: 56px; height: 56px; object-fit: cover;">
            </td>
            <td>{{ $product->name }}</td>
            <td>{{ $product->category?->name ?? '—' }}</td>
            <td class="text-nowrap">
                @if ($product->isOnPromo())
                    <del class="text-muted">{{ number_format((float) $product->price, 0, ',', ' ') }}</del>
                    {{ number_format($product->promo_price, 0, ',', ' ') }} FCFA
                    <span class="badge badge-success">Promo -{{ $product->discountPercent() }}%</span>
                @else
                    {{ number_format((float) $product->price, 0, ',', ' ') }} FCFA
                @endif
            </td>
            <td>
                <span @class([
                    'badge',
                    'badge-danger' => $product->stock <= 0,
                    'badge-warning' => $product->stock > 0 && $product->stock <= 5,
                    'badge-success' => $product->stock > 5,
                ])>{{ $product->stock }}</span>
            </td>
            <td>{{ $product->created_at->format('d-m-Y') }}</td>
            <td>
                <div>
                    <a href="{{ route('products.stock', $product) }}" class="mt-1 btn btn-sm btn-alt-success mr-2">
                        <i class="fa fa-boxes"></i>
                        <span>Stock</span>
                    </a>
                    
                    @can('products.update')
                        <a href="{{ route('products.edit', $product) }}" class="mt-1 btn btn-sm btn-alt-info mr-2">
                            <i class="fa fa-pen-alt"></i>
                            <span>Modifier</span>
                        </a>
                    @else
                        <span> - </span>
                    @endcan

                    @can('products.delete')
                        <x-products.delete-modal :product="$product" />
                    @else
                        <span> - </span>
                    @endcan
                </div>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="6" class="text-center">Aucun produit trouvé</td>
        </tr>
    @endforelse
@endsection
