@props(['category'])

<button class="mt-1 btn btn-sm btn-alt-info mr-2" data-toggle="modal" data-target="#update-form-modal-{{ $category->id }}">
    <i class="fa fa-pen-alt"></i>
    <span>Modifier</span>
</button>

<div class="modal" id="update-form-modal-{{ $category->id }}" tabindex="-1" role="dialog"
    aria-labelledby="update-form-modal-{{ $category->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="form">
        <div class="modal-content">
            <div class="block block-rounded block-themed block-transparent mb-0">
                <div class="block-header bg-primary-dark">
                    <h3 class="block-title">Modifier la catégorie</h3>
                    <div class="block-options">
                        <button type="button" class="btn-block-option" data-dismiss="modal" aria-label="Close">
                            <i class="fa fa-fw fa-times"></i>
                        </button>
                    </div>
                </div>
                <form action="{{ route('categories.update', $category->id) }}" method="post">
                    @csrf
                    @method('PUT')
                    <div class="block-content">
                        <div class="form-group mb-4">
                            <label for="name-{{ $category->id }}">Nom de la catégorie <span
                                    class="text-danger">*</span></label>
                            <input type="text" id="name-{{ $category->id }}" name="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $category->name) }}" maxlength="255" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div
                        class="block-content block-content-full d-flex justify-content-between align-items-center border-top">
                        <button type="button" class="w-full btn btn-alt-primary mr-1"
                            data-dismiss="modal">Fermer</button>
                        <button type="submit" class="w-full btn btn-primary">Appliquer les modifications</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
