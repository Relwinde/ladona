@props(['deliveryAddress'])

<button type="button" class="mt-1 btn btn-sm btn-alt-info mr-2" data-toggle="modal"
    data-target="#update-form-modal-{{ $deliveryAddress->id }}">
    <i class="fa fa-pen-alt"></i>
    <span>Modifier</span>
</button>

<div class="modal" id="update-form-modal-{{ $deliveryAddress->id }}" tabindex="-1" role="dialog"
    aria-labelledby="update-form-modal-{{ $deliveryAddress->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="form">
        <div class="modal-content">
            <div class="block block-rounded block-themed block-transparent mb-0">
                <div class="block-header bg-primary-dark">
                    <h3 class="block-title">Modifier le lieu de livraison</h3>
                    <div class="block-options">
                        <button type="button" class="btn-block-option" data-dismiss="modal" aria-label="Close">
                            <i class="fa fa-fw fa-times"></i>
                        </button>
                    </div>
                </div>
                <form action="{{ route('delivery_addresses.update', $deliveryAddress->id) }}" method="post">
                    @csrf
                    @method('PUT')
                    <div class="block-content">
                        <div class="form-group mb-4">
                            <label for="name-{{ $deliveryAddress->id }}">Nom du lieu <span class="text-danger">*</span></label>
                            <input type="text" id="name-{{ $deliveryAddress->id }}" name="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $deliveryAddress->name) }}" maxlength="255" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group mb-4">
                            <label for="fee-{{ $deliveryAddress->id }}">Frais de livraison (FCFA) <span class="text-danger">*</span></label>
                            <input type="number" id="fee-{{ $deliveryAddress->id }}" name="fee" min="0" step="any"
                                class="form-control @error('fee') is-invalid @enderror"
                                value="{{ old('fee', $deliveryAddress->fee) }}" required>
                            @error('fee')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="block-content block-content-full d-flex justify-content-between align-items-center border-top">
                        <button type="button" class="w-full btn btn-alt-primary mr-1" data-dismiss="modal">Fermer</button>
                        <button type="submit" class="w-full btn btn-primary">Appliquer les modifications</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
