<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Http\Requests\Categories\StoreRequest;
use App\Http\Requests\Categories\UpdateRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Attributes\Controllers\Middleware;
use Illuminate\View\View;

class CategoriesController extends Controller
{
    #[Middleware('permission:categories.view')]
    public function index(): View
    {
        return view('pages.admin.categories');
    }

    #[Middleware('permission:categories.create')]
    public function store(StoreRequest $request): RedirectResponse
    {
        Category::create($request->validated());

        return back()->with('success', __('messages.categories.created'));
    }

    #[Middleware('permission:categories.update')]
    public function update(UpdateRequest $request, string $id): RedirectResponse
    {
        $category = Category::find($id);

        if (! $category) {
            return back()->with('error', __('messages.categories.notFound'));
        }

        $category->update($request->validated());

        return back()->with('success', __('messages.categories.updated'));
    }

    #[Middleware('permission:categories.delete')]
    public function destroy(string $id): RedirectResponse
    {
        $category = Category::find($id);

        if (! $category) {
            return back()->with('error', __('messages.categories.notFound'));
        }

        $category->delete();

        return back()->with('success', __('messages.categories.deleted'));
    }
}
