<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductsController extends Controller
{
    public function index(): View
    {
        return view('pages.admin.products.index');
    }

    public function create(): View
    {
        return view('pages.admin.products.create', [
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $inputs = $request->validated();
        $inputs['slug'] = $this->uniqueSlug($inputs['name']);
        $inputs['img'] = $this->storeImage($request->file('img'));

        Product::create($inputs);

        return to_route('products.index')->with('success', __('messages.products.created'));
    }

    public function edit(Product $product): View
    {
        return view('pages.admin.products.edit', [
            'product' => $product,
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $inputs = $request->validated();
        $oldImage = null;

        if ($product->name !== $inputs['name']) {
            $inputs['slug'] = $this->uniqueSlug($inputs['name'], $product);
        }

        if ($request->hasFile('img')) {
            $newImage = $this->storeImage($request->file('img'));
            $oldImage = $product->img;
            $inputs['img'] = $newImage;
        }

        $product->update($inputs);
        if ($oldImage) {
            $this->deleteManagedImage($oldImage);
        }

        return to_route('products.index')->with('success', __('messages.products.updated'));
    }

    public function destroy(Product $product): RedirectResponse
    {
        $image = $product->img;
        $product->delete();
        $this->deleteManagedImage($image);

        return to_route('products.index')->with('success', __('messages.products.deleted'));
    }

    private function uniqueSlug(string $name, ?Product $product = null): string
    {
        $slug = Str::slug($name);
        $query = Product::query()->where('slug', $slug);

        if ($product) {
            $query->whereKeyNot($product->getKey());
        }

        return $query->exists() ? $slug . '-' . Str::lower(Str::random(6)) : $slug;
    }

    private function storeImage(UploadedFile $image): string
    {
        $filename = 'admin-upload-' . Str::uuid() . '.' . $image->guessExtension();
        $image->move(public_path('assets/img/product'), $filename);

        return $filename;
    }

    private function deleteManagedImage(string $filename): void
    {
        if (str_starts_with($filename, 'admin-upload-')) {
            $path = public_path('assets/img/product/' . basename($filename));

            if (is_file($path)) {
                unlink($path);
            }
        }
    }
}
