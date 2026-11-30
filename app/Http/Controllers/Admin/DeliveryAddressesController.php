<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\DeliveryAddresses\StoreRequest;
use App\Http\Requests\DeliveryAddresses\UpdateRequest;
use App\Models\DeliveryAddress;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Attributes\Controllers\Middleware;

class DeliveryAddressesController extends Controller
{
    #[Middleware('permission:delivery_addresses.view')]
    public function index(): View
    {
        return view('pages.admin.settings.delivery_addresses');
    }

    #[Middleware('permission:delivery_addresses.create')]
    public function store(StoreRequest $request): RedirectResponse
    {
        DeliveryAddress::create($request->validated());

        return back()->with('success', __('messages.deliveryAddresses.created'));
    }

    #[Middleware('permission:delivery_addresses.update')]
    public function update(UpdateRequest $request, string $id): RedirectResponse
    {
        $deliveryAddress = DeliveryAddress::find($id);

        if (! $deliveryAddress) {
            return back()->with('error', __('messages.deliveryAddresses.notFound'));
        }

        $deliveryAddress->update($request->validated());

        return back()->with('success', __('messages.deliveryAddresses.updated'));
    }

    #[Middleware('permission:delivery_addresses.delete')]
    public function destroy(string $id): RedirectResponse
    {
        $deliveryAddress = DeliveryAddress::find($id);

        if (! $deliveryAddress) {
            return back()->with('error', __('messages.deliveryAddresses.notFound'));
        }

        $deliveryAddress->delete();

        return back()->with('success', __('messages.deliveryAddresses.deleted'));
    }
}
