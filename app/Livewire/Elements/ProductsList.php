<?php
namespace App\Livewire\Elements;

use App\Enums\Fulfillment;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class ProductsList extends Component
{
    use WithPagination;

    private const PHONE_RULE = 'regex:/^\+?[0-9 ]{8,20}$/';

    #[Url( as : 'q')]
    public ?string $search = null;

    public string $category = 'all';

    public int $step_number = 1;

    // Checkout form (step 2)
    public string $customer_name = '';
    public string $customer_whatsapp = '';
    public ?string $customer_phone = null;
    public string $fulfillment = 'pickup';
    public ?string $delivery_address = null;
    public ?string $notes = null;

    // Order confirmation and Orange Money payment (step 3)
    #[Locked]
    public ?string $order_id = null;
    public string $payer_phone = '';
    public string $otp = '';
    public ?string $payment_message = null;
    public bool $show_payment_form = true;

    public function mount(): void
    {
        if ($user = Auth::user()) {
            $this->customer_name = $user->fullname;
            $this->customer_whatsapp = (string) $user->phone;
        }
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedCategory(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $categories = Category::all();
        return view('livewire.elements.products-list', [
            'categories' => $categories,
            'fulfillments' => Fulfillment::cases(),
        ]);
    }

    #[Computed]
    public function products(): LengthAwarePaginator
    {
        return Product::with('category')
            ->where('name', 'like', "%{$this->search}%")
            ->when($this->category !== 'all', fn($q) => $q->where('category_id', $this->category))
            ->orderBy('name', 'ASC')->paginate(12);
    }

    #[Computed]
    public function cart(): ?Cart
    {
        return app(CartService::class)->find();
    }

    #[Computed]
    public function amount(): int
    {
        return $this->cart?->total() ?? 0;
    }

    #[Computed]
    public function order(): ?Order
    {
        return $this->order_id ? Order::with('items', 'payments')->find($this->order_id) : null;
    }

    public function addProduct(string $productId, CartService $carts): void
    {
        $carts->add(Product::findOrFail($productId));
        $this->cartChanged();
    }

    public function removeProduct(string $productId, CartService $carts): void
    {
        $carts->decrement(Product::findOrFail($productId));
        $this->cartChanged();
    }

    public function deleteProduct(string $productId, CartService $carts): void
    {
        $carts->remove(Product::findOrFail($productId));
        $this->cartChanged();
    }

    public function set_step_number(): void
    {
        if ($this->cart?->items->isNotEmpty()) {
            $this->step_number = 2;
        }
    }

    public function placeOrder(bool $payNow, CartService $carts): void
    {
        $data = $this->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_whatsapp' => ['required', self::PHONE_RULE],
            'customer_phone' => ['nullable', self::PHONE_RULE],
            'fulfillment' => ['required', Rule::enum(Fulfillment::class)],
            'delivery_address' => [Rule::requiredIf($this->fulfillment === Fulfillment::DELIVERY->value), 'nullable', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [], [
            'customer_name' => 'nom',
            'customer_whatsapp' => 'numéro WhatsApp',
            'customer_phone' => 'téléphone',
            'delivery_address' => 'adresse de livraison',
        ]);

        $cart = $this->cart;
        if (! $cart || $cart->items->isEmpty()) {
            $this->step_number = 1;
            return;
        }

        $data['customer_whatsapp'] = $this->normalizePhone($data['customer_whatsapp']);
        $data['customer_phone'] = $data['customer_phone'] ? $this->normalizePhone($data['customer_phone']) : null;

        $order = $carts->checkout($cart, $data);

        $this->order_id = $order->id;
        $this->payer_phone = $order->customer_whatsapp;
        $this->show_payment_form = $payNow;
        $this->step_number = 3;
        $this->cartChanged();
    }

    public function payOrder(): void
    {
        $this->validate([
            'payer_phone' => ['required', self::PHONE_RULE],
            'otp' => ['required', 'digits_between:4,8'],
        ], [], [
            'payer_phone' => 'numéro Orange Money',
            'otp' => 'code OTP',
        ]);

        $order = $this->order;
        if (! $order || $order->isPaid()) {
            $this->reset('otp');
            return;
        }

        $payment = $order->startPayment($this->normalizePhone($this->payer_phone));
        $otp = $this->otp;

        // The OTP must not stay in the component state sent back to the browser.
        $this->reset('otp');

        // TODO: send the payment to Orange Money with the OTP, then call
        // $payment->markAsSuccessful(...) or $payment->markAsFailed(...) with the response.
        unset($otp);

        $this->payment_message = __('Votre paiement est en cours de traitement.');
        unset($this->order);
    }

    private function cartChanged(): void
    {
        unset($this->cart, $this->amount);
        $this->dispatch('cart-updated', count: $this->cart?->itemsCount() ?? 0);
    }

    private function normalizePhone(string $phone): string
    {
        return str_replace(' ', '', $phone);
    }
}
