@extends('livewire.elements.admin.data-table')

@section('new-entry')
    @can('coupons.create')
        <button type="button" class="btn btn-alt-primary" data-toggle="modal" data-target="#create-form-modal">
            Nouveau code promo
        </button>
    @endcan
@endsection

@section('tbody-content')
    @forelse ($this->items as $coupon)
        <tr>
            <td><code class="font-w700">{{ $coupon->code }}</code></td>
            <td>
                {{ $coupon->label() }}
                @if ($coupon->once_per_customer)
                    <div class="font-size-sm text-muted">1 fois par client</div>
                @endif
            </td>
            <td class="text-nowrap">
                @if (! $coupon->starts_at && ! $coupon->ends_at)
                    Sans limite
                @else
                    {{ $coupon->starts_at?->format('d-m-Y H:i') ?? '…' }}
                    → {{ $coupon->ends_at?->format('d-m-Y H:i') ?? '…' }}
                @endif
            </td>
            <td class="text-nowrap">
                {{ $coupon->paid_uses_count }}{{ $coupon->max_uses ? ' / ' . $coupon->max_uses : '' }}
            </td>
            <td>
                @if (! $coupon->is_active)
                    <span class="badge badge-secondary">Désactivé</span>
                @elseif (! $coupon->isUsable())
                    <span class="badge badge-warning">Hors période</span>
                @elseif ($coupon->max_uses && $coupon->paid_uses_count >= $coupon->max_uses)
                    <span class="badge badge-dark">Épuisé</span>
                @else
                    <span class="badge badge-success">Actif</span>
                @endif
            </td>
            <td>
                <div>
                    @can('coupons.update')
                        <x-coupons.edit-modal :coupon="$coupon" />
                    @endcan
                    @can('coupons.delete')
                        <x-coupons.delete-modal :coupon="$coupon" />
                    @endcan
                    @cannot('coupons.update')
                        @cannot('coupons.delete')
                            <span>-</span>
                        @endcannot
                    @endcannot
                </div>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="6" class="text-center">Aucun code promo trouvé</td>
        </tr>
    @endforelse
@endsection
