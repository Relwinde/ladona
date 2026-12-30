<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\DeliverySlip;
use Illuminate\Http\Response;
use Illuminate\Routing\Attributes\Controllers\Middleware;
use Illuminate\View\View;

class OrdersController extends Controller
{
    #[Middleware('permission:orders.view')]
    public function index(): View
    {
        return view('pages.admin.orders');
    }

    /**
     * Delivery slip PDF (80 mm thermal roll), opened in the browser to be printed.
     */
    #[Middleware('permission:orders.view')]
    public function deliverySlip(Order $order, DeliverySlip $slip): Response
    {
        abort_unless($order->hasDeliverySlip(), 404);

        return response($slip->render($order), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="bordereau-' . $order->reference . '.pdf"',
        ]);
    }
}
