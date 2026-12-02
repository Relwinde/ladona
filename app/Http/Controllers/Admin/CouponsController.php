<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Coupons\StoreRequest;
use App\Http\Requests\Coupons\UpdateRequest;
use App\Models\Coupon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Attributes\Controllers\Middleware;

class CouponsController extends Controller
{
    #[Middleware('permission:coupons.view')]
    public function index(): View
    {
        return view('pages.admin.settings.coupons');
    }

    #[Middleware('permission:coupons.create')]
    public function store(StoreRequest $request): RedirectResponse
    {
        Coupon::create($request->validated());

        return back()->with('success', __('messages.coupons.created'));
    }

    #[Middleware('permission:coupons.update')]
    public function update(UpdateRequest $request, string $id): RedirectResponse
    {
        $coupon = Coupon::find($id);

        if (! $coupon) {
            return back()->with('error', __('messages.coupons.notFound'));
        }

        $coupon->update($request->validated());

        return back()->with('success', __('messages.coupons.updated'));
    }

    /**
     * Past orders keep their code and discount (copied on the order).
     */
    #[Middleware('permission:coupons.delete')]
    public function destroy(string $id): RedirectResponse
    {
        $coupon = Coupon::find($id);

        if (! $coupon) {
            return back()->with('error', __('messages.coupons.notFound'));
        }

        $coupon->delete();

        return back()->with('success', __('messages.coupons.deleted'));
    }
}
