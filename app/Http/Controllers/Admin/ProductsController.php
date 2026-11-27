<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Http\Requests\Products\StoreRequest;
use App\Http\Requests\Products\UpdateRequest;
use App\Models\Category;
use App\Models\Product;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Routing\Attributes\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductsController extends Controller
{
    #[Middleware('permission:products.view')]
    public function index(): View
    {
        return view('pages.admin.products.index');
    }

    #[Middleware('permission:products.view')]
    public function stock(Product $product): View
    {
        return view('pages.admin.products.stock', ['product' => $product]);
    }

    #[Middleware('permission:products.create')]
    public function create(): View
    {
        return view('pages.admin.products.create', [
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    #[Middleware('permission:products.create')]
    public function store(StoreRequest $request, StockService $stock): RedirectResponse
    {
        $inputs         = $request->validated();
        $inputs['slug'] = $this->uniqueSlug($inputs['name']);
        $inputs['img']  = $this->storeImage($request->file('img'));
        $initialStock   = (int) $inputs['stock'];
        unset($inputs['stock']);

        DB::transaction(function () use ($inputs, $initialStock, $stock) {
            $product = Product::create($inputs);
            $stock->initialize($product, $initialStock, Auth::user());
        });

        return to_route('products.index')->with('success', __('messages.products.created'));
    }

    #[Middleware('permission:products.update')]
    public function edit(Product $product): View
    {
        return view('pages.admin.products.edit', [
            'product'    => $product,
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    #[Middleware('permission:products.update')]
    public function update(UpdateRequest $request, Product $product): RedirectResponse
    {
        $inputs   = $request->validated();
        $oldImage = null;

        if ($product->name !== $inputs['name']) {
            $inputs['slug'] = $this->uniqueSlug($inputs['name'], $product);
        }

        if ($request->hasFile('img')) {
            $newImage      = $this->storeImage($request->file('img'));
            $oldImage      = $product->img;
            $inputs['img'] = $newImage;
        }

        $product->update($inputs);
        if ($oldImage) {
            $this->deleteManagedImage($oldImage);
        }

        return to_route('products.index')->with('success', __('messages.products.updated'));
    }

    #[Middleware('permission:products.delete')]
    public function destroy(Product $product): RedirectResponse
    {
        $image = $product->img;
        $product->delete();
        $this->deleteManagedImage($image);

        return to_route('products.index')->with('success', __('messages.products.deleted'));
    }

    private function uniqueSlug(string $name, ?Product $product = null): string
    {
        $slug  = Str::slug($name);
        $query = Product::query()->where('slug', $slug);

        if ($product) {
            $query->whereKeyNot($product->getKey());
        }

        return $query->exists() ? $slug . '-' . Str::lower(Str::random(6)) : $slug;
    }

    private function storeImage(UploadedFile $image): string
    {
        $filename = 'product-' . Str::uuid() . '.' . $image->guessExtension();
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
