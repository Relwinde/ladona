@props(['coupon'])

<button type="button" class="mt-1 btn btn-sm btn-alt-danger" data-toggle="modal"
    data-target="#delete-form-modal-{{ $coupon->id }}">
    <i class="fa fa-trash-alt"></i>
    <span>Supprimer</span>
</button>

<div class="modal fade" id="delete-form-modal-{{ $coupon->id }}" tabindex="-1" role="dialog"
    aria-labelledby="delete-form-modal-{{ $coupon->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-popout" role="form">
        <div class="modal-content">
            <div class="block block-rounded block-themed block-transparent mb-0">
                <div class="block-header bg-primary-dark">
                    <h3 class="block-title">Supprimer le code promo</h3>
                    <div class="block-options">
                        <button type="button" class="btn-block-option" data-dismiss="modal" aria-label="Close">
                            <i class="fa fa-fw fa-times"></i>
                        </button>
                    </div>
                </div>
                <form action="{{ route('coupons.destroy', $coupon->id) }}" method="post">
                    @csrf
                    @method('DELETE')
                    <div class="block-content">
                        <div class="mb-2 mx-auto text-warning text-center rounded-circle"
                            style="width: 80px; height: 80px; font-size: 50px; border: 4px solid #e5ae67;">
                            <i class="fa fa-exclamation"></i>
                        </div>
                        <div class="text-center">
                            <h3 class="h-3">Supprimer le code « {{ $coupon->code }} » ?</h3>
                            <p>Les commandes déjà passées avec ce code gardent leur réduction. Pour simplement l’arrêter, vous pouvez aussi le désactiver.</p>
                        </div>
                    </div>
                    <div class="block-content block-content-full d-flex justify-content-between align-items-center border-top">
                        <button type="button" class="w-full btn btn-alt-primary mr-1" data-dismiss="modal">Fermer</button>
                        <button type="submit" class="w-full btn btn-danger">Confirmer la suppression</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
