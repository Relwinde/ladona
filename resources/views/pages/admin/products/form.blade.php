<div class="block block-rounded">
    <div class="block-header block-header-default">
        <h3 class="block-title">Informations du produit</h3>
    </div>
    <div class="block-content">
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">Veuillez corriger les champs indiqués ci-dessous.</div>
        @endif

        @if ($categories->isEmpty())
            <div class="alert alert-warning" role="alert">
                Aucune catégorie n’est disponible. <a href="{{ route('categories.index') }}">Créer une catégorie</a> avant d’ajouter un produit.
            </div>
        @endif

        <form action="{{ $action }}" method="post" enctype="multipart/form-data">
            @csrf
            @if ($product)
                @method('PUT')
            @endif

            <div class="form-group">
                <label for="name">Nom du produit <span class="text-danger">*</span></label>
                <input type="text" id="name" name="name" maxlength="255" required
                    class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name', $product?->name) }}">
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label for="price">Prix (FCFA) <span class="text-danger">*</span></label>
                <input type="number" id="price" name="price" min="0" step="1" required
                    class="form-control @error('price') is-invalid @enderror"
                    value="{{ old('price', $product?->price) }}">
                @error('price')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <fieldset class="border rounded p-3 mb-4">
                <legend class="font-size-base font-w600 w-auto px-2 mb-0">Promotion</legend>
                <small class="form-text text-muted mb-3">Laissez le prix promo vide pour aucune promotion. Sans dates, la promo s’applique tout de suite et sans fin.</small>
                <div class="row">
                    <div class="col-md-4 form-group">
                        <label for="promo_price">Prix promo (FCFA)</label>
                        <input type="number" id="promo_price" name="promo_price" min="0" step="1"
                            class="form-control @error('promo_price') is-invalid @enderror"
                            value="{{ old('promo_price', $product?->promo_price) }}">
                        @error('promo_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4 form-group">
                        <label for="promo_starts_at">Début</label>
                        <input type="datetime-local" id="promo_starts_at" name="promo_starts_at"
                            class="form-control @error('promo_starts_at') is-invalid @enderror"
                            value="{{ old('promo_starts_at', $product?->promo_starts_at?->format('Y-m-d\TH:i')) }}">
                        @error('promo_starts_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4 form-group">
                        <label for="promo_ends_at">Fin</label>
                        <input type="datetime-local" id="promo_ends_at" name="promo_ends_at"
                            class="form-control @error('promo_ends_at') is-invalid @enderror"
                            value="{{ old('promo_ends_at', $product?->promo_ends_at?->format('Y-m-d\TH:i')) }}">
                        @error('promo_ends_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </fieldset>

            @if ($product)
                <div class="form-group">
                    <label for="stock">Stock</label>
                    <div class="input-group">
                        <input type="text" id="stock" class="form-control" value="{{ $product->stock }}" readonly>
                        <div class="input-group-append">
                            <a href="{{ route('products.stock', $product) }}" class="btn btn-alt-primary">
                                <i class="fa fa-boxes"></i> Gérer le stock
                            </a>
                        </div>
                    </div>
                    <small class="form-text text-muted">Le stock évolue par approvisionnements, sorties et commandes.</small>
                </div>
            @else
                <div class="form-group">
                    <label for="stock">Stock initial <span class="text-danger">*</span></label>
                    <input type="number" id="stock" name="stock" min="0" step="1" required
                        class="form-control @error('stock') is-invalid @enderror"
                        value="{{ old('stock', 0) }}">
                    @error('stock')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            @endif

            <div class="form-group">
                <label for="category_id">Catégorie <span class="text-danger">*</span></label>
                <select id="category_id" name="category_id" required
                    class="custom-select @error('category_id') is-invalid @enderror">
                    <option value="">Sélectionner une catégorie</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) old('category_id', $product?->category_id) === (string) $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            @if ($product)
                <div class="form-group">
                    <label>Image actuelle</label>
                    <div><img src="{{ asset('assets/img/product/' . $product->img) }}" alt="{{ $product->name }}"
                        style="width: 120px; height: 120px; object-fit: cover;"></div>
                </div>
            @endif

            <div class="form-group">
                <label for="img">{{ $product ? 'Remplacer l’image' : 'Image du produit' }} @unless($product)<span class="text-danger">*</span>@endunless</label>
                <input type="file" id="img" name="img" accept="image/*"
                    class="form-control-file @error('img') is-invalid @enderror" @required(!$product)>
                <small class="form-text text-muted">Image JPG, PNG, GIF ou WebP, 4 Mo maximum. Elle sera recadrée au format carré (800×800 px).</small>
                @error('img')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror

                <div id="img-crop-preview" class="d-none mt-2">
                    <div class="d-flex align-items-center">
                        <img src="" alt="Aperçu de l’image recadrée" style="width: 120px; height: 120px; object-fit: cover;" class="border rounded mr-3">
                        <a href="javascript:void(0)" id="img-crop-again">Recadrer à nouveau</a>
                    </div>
                </div>
            </div>

            <div class="form-group d-flex justify-content-between border-top pt-3">
                <a href="{{ route('products.index') }}" class="btn btn-alt-secondary">Annuler</a>
                <button type="submit" class="btn btn-primary" @disabled($categories->isEmpty())>{{ $submitLabel }}</button>
            </div>
        </form>
    </div>
</div>

{{-- Image cropping: the product image must be square (shop grid), see StoreRequest / UpdateRequest. --}}
<div class="modal" id="img-crop-modal" tabindex="-1" role="dialog" aria-labelledby="img-crop-title" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="block block-rounded block-themed block-transparent mb-0">
                <div class="block-header bg-primary-dark">
                    <h3 class="block-title" id="img-crop-title">Recadrer l’image</h3>
                    <div class="block-options">
                        <button type="button" class="btn-block-option" data-dismiss="modal" aria-label="Annuler">
                            <i class="fa fa-fw fa-times"></i>
                        </button>
                    </div>
                </div>
                <div class="block-content">
                    <div style="height: 60vh; background: #f1f1f1;">
                        <img id="img-crop-image" src="" alt="Image à recadrer" style="display: block; max-width: 100%;">
                    </div>
                    <div class="d-flex flex-wrap justify-content-center my-3">
                        <div class="btn-group mr-2 mb-2">
                            <button type="button" class="btn btn-alt-secondary" data-crop-action="zoom" data-crop-value="-0.1" title="Dézoomer"><i class="fa fa-search-minus"></i></button>
                            <button type="button" class="btn btn-alt-secondary" data-crop-action="zoom" data-crop-value="0.1" title="Zoomer"><i class="fa fa-search-plus"></i></button>
                        </div>
                        <div class="btn-group mr-2 mb-2">
                            <button type="button" class="btn btn-alt-secondary" data-crop-action="rotate" data-crop-value="-90" title="Pivoter à gauche"><i class="fa fa-undo"></i></button>
                            <button type="button" class="btn btn-alt-secondary" data-crop-action="rotate" data-crop-value="90" title="Pivoter à droite"><i class="fa fa-redo"></i></button>
                        </div>
                        <button type="button" class="btn btn-alt-secondary mb-2" data-crop-action="reset">Réinitialiser</button>
                    </div>
                </div>
                <div class="block-content block-content-full d-flex justify-content-between align-items-center border-top">
                    <button type="button" class="btn btn-alt-primary" data-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-primary" id="img-crop-validate">Valider le recadrage</button>
                </div>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="{{ asset('assets/admin/js/plugins/cropperjs/cropper.min.css') }}">
<script src="{{ asset('assets/admin/js/plugins/cropperjs/cropper.min.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var OUTPUT_SIZE = 800;

        var input = document.getElementById('img');
        var form = input.form;
        var modal = jQuery('#img-crop-modal');
        var image = document.getElementById('img-crop-image');
        var preview = document.getElementById('img-crop-preview');
        var previewImage = preview.querySelector('img');

        var cropper = null;
        var source = null;      // file picked by the user, kept to crop again
        var sourceUrl = null;
        var previewUrl = null;
        var cropped = false;    // the input currently holds the cropped file
        var validated = false;  // "Valider" clicked during this opening of the modal

        function openCropper() {
            if (sourceUrl) URL.revokeObjectURL(sourceUrl);
            sourceUrl = URL.createObjectURL(source);
            validated = false;

            // Decode the image first, then show the modal on a ready image.
            image.onload = function () {
                image.onload = null;
                window.focus();
                modal.modal('show');
            };
            image.src = sourceUrl;
        }

        // The "Open" file dialog is still closing when "change" fires: wait until the
        // browser window is active again, otherwise Windows hands the focus back to
        // the previously active application.
        function whenFocused(callback) {
            if (document.hasFocus()) {
                setTimeout(callback, 50);
                return;
            }

            var done = false;
            function run() {
                if (done) return;
                done = true;
                window.removeEventListener('focus', run);
                setTimeout(callback, 50);
            }
            window.addEventListener('focus', run);
            setTimeout(run, 1000); // fallback if no focus event arrives
        }

        input.addEventListener('change', function () {
            var file = input.files[0];
            cropped = false;
            preview.classList.add('d-none');

            if (!file || !file.type.startsWith('image/')) {
                source = null;
                return; // let the server validation explain the problem
            }

            source = file;
            whenFocused(openCropper);
        });

        modal.on('shown.bs.modal', function () {
            cropper = new Cropper(image, {
                aspectRatio: 1,
                viewMode: 1,
                autoCropArea: 1,
                dragMode: 'move',
            });
        });

        modal.on('hidden.bs.modal', function () {
            if (cropper) {
                cropper.destroy();
                cropper = null;
            }
            // Cancelled before any crop: never keep the original, uncropped file.
            if (!validated && !cropped) {
                input.value = '';
                source = null;
            }
        });

        document.querySelectorAll('[data-crop-action]').forEach(function (button) {
            button.addEventListener('click', function () {
                if (!cropper) return;
                var value = parseFloat(button.dataset.cropValue);
                switch (button.dataset.cropAction) {
                    case 'zoom': cropper.zoom(value); break;
                    case 'rotate': cropper.rotate(value); break;
                    case 'reset': cropper.reset(); break;
                }
            });
        });

        document.getElementById('img-crop-validate').addEventListener('click', function () {
            if (!cropper) return;

            cropper.getCroppedCanvas({
                width: OUTPUT_SIZE,
                height: OUTPUT_SIZE,
                fillColor: '#fff',
                imageSmoothingQuality: 'high',
            }).toBlob(function (blob) {
                var transfer = new DataTransfer();
                transfer.items.add(new File([blob], 'product.jpg', { type: 'image/jpeg' }));
                input.files = transfer.files;

                cropped = true;
                validated = true;

                if (previewUrl) URL.revokeObjectURL(previewUrl);
                previewUrl = URL.createObjectURL(blob);
                previewImage.src = previewUrl;
                preview.classList.remove('d-none');

                modal.modal('hide');
            }, 'image/jpeg', 0.9);
        });

        document.getElementById('img-crop-again').addEventListener('click', function () {
            if (source) openCropper();
        });

        form.addEventListener('submit', function (event) {
            if (input.files.length && !cropped && source) {
                event.preventDefault();
                openCropper();
            }
        });
    });
</script>
