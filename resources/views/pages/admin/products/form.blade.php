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

            <div class="form-group">
                <label for="price">Stock <span class="text-danger">*</span></label>
                <input type="number" id="stock" name="stock" min="0" step="1" required
                    class="form-control @error('stock') is-invalid @enderror"
                    value="{{ old('stock', $product?->stock) }}">
                @error('stock')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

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
                <small class="form-text text-muted">Image JPG, PNG, GIF ou WebP, 4 Mo maximum.</small>
                @error('img')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>

            <div class="form-group d-flex justify-content-between border-top pt-3">
                <a href="{{ route('products.index') }}" class="btn btn-alt-secondary">Annuler</a>
                <button type="submit" class="btn btn-primary" @disabled($categories->isEmpty())>{{ $submitLabel }}</button>
            </div>
        </form>
    </div>
</div>
