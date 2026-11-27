@props(['product'])

<button type="button" class="mt-1 btn btn-sm btn-alt-danger" data-toggle="modal"
    data-target="#delete-product-modal-{{ $product->id }}">
    <i class="fa fa-trash-alt"></i>
    <span>Supprimer</span>
</button>

<div class="modal fade" id="delete-product-modal-{{ $product->id }}" tabindex="-1" role="dialog"
    aria-labelledby="delete-product-modal-title-{{ $product->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-popout" role="form">
        <div class="modal-content">
            <div class="block block-rounded block-themed block-transparent mb-0">
                <div class="block-header bg-primary-dark">
                    <h3 class="block-title" id="delete-product-modal-title-{{ $product->id }}">Supprimer le produit
                    </h3>
                    <div class="block-options">
                        <button type="button" class="btn-block-option" data-dismiss="modal" aria-label="Fermer">
                            <i class="fa fa-fw fa-times"></i>
                        </button>
                    </div>
                </div>
                <form action="{{ route('products.destroy', $product) }}" method="post">
                    @csrf
                    @method('DELETE')
                    <div class="block-content">
                        <div class="mb-2 mx-auto text-warning text-center rounded-circle"
                            style="width: 80px; height: 80px; font-size: 50px; border: 4px solid #e5ae67;">
                            <i class="fa fa-exclamation"></i>
                        </div>
                        <div class="text-center">
                            <h3 class="h-3">Supprimer « {{ $product->name }} » ?</h3>
                            <p>Cette action est irréversible. Le produit sera retiré de la boutique.</p>
                        </div>
                    </div>
                    <div
                        class="block-content block-content-full d-flex justify-content-between align-items-center border-top">
                        <button type="button" class="w-full btn btn-alt-primary mr-1"
                            data-dismiss="modal">Annuler</button>
                        <button type="submit" class="w-full btn btn-danger">Confirmer la suppression</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
