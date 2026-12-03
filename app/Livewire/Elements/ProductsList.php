<?php
namespace App\Livewire\Elements;

use App\Enums\Fulfillment;
use App\Exceptions\InsufficientStockException;
use App\Exceptions\InvalidCouponException;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\DeliveryAddress;
use App\Models\Product;
use App\Services\CartService;
use App\Services\CouponService;
use App\Services\ProductSuggestions;
use App\Support\Phone;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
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

    #[Url( as : 'q')]
    public ?string $search = null;

    public string $category = 'all';

    public int $step_number = 1;

    // Checkout form (step 2)
    public string $customer_name = '';
    public string $customer_whatsapp = '';
    public ?string $customer_phone = null;
    public string $fulfillment = 'pickup';
    public ?string $delivery_address_id = null;
    public ?string $notes = null;

    // Promo code: the field, and the code accepted by applyCoupon() (re-checked when the order is placed).
    public string $coupon_input = '';
    #[Locked]
    public ?string $coupon_code = null;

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

    /**
     * Back to pickup: forget the zone so its fee is no longer applied.
     */
    public function updatedFulfillment(): void
    {
        if ($this->fulfillment !== Fulfillment::DELIVERY->value) {
            $this->delivery_address_id = null;
        }
    }

    public function render()
    {
        $categories = Category::all();
        return view('livewire.elements.products-list', [
            'categories' => $categories,
            'fulfillments' => Fulfillment::cases(),
            'delivery_addresses' => DeliveryAddress::orderBy('name')->get(),
        ]);
    }

    #[Computed]
    public function products(): LengthAwarePaginator
    {
        return Product::with('category')
            ->where('name', 'like', "%{$this->search}%")
            ->when($this->category !== 'all', fn($q) => $q->where('category_id', $this->category))
            // Products in stock first, out-of-stock ones at the end; by name within each group.
            ->orderByRaw('CASE WHEN stock > 0 THEN 0 ELSE 1 END')
            ->orderBy('name', 'ASC')
            ->paginate(24);
    }

    #[Computed]
    public function cart(): ?Cart
    {
        return app(CartService::class)->find();
    }

    /**
     * Suggestion cards (shop and checkout step), see ProductSuggestions for the order.
     */
    #[Computed]
    public function suggestions(): Collection
    {
        // 6 for a full row on large screens in the shop; the checkout step shows the first 4.
        return app(ProductSuggestions::class)->for($this->cart, 6);
    }

    #[Computed]
    public function amount(): int
    {
        return $this->cart?->total() ?? 0;
    }

    /**
     * Fee of the chosen delivery zone, 0 for a pickup or while no zone is selected.
     * Display only: the order's fee is recomputed by CartService::checkout().
     */
    #[Computed]
    public function deliveryFee(): int
    {
        if ($this->fulfillment !== Fulfillment::DELIVERY->value || ! $this->delivery_address_id) {
            return 0;
        }

        return (int) round(DeliveryAddress::find($this->delivery_address_id)?->fee ?? 0);
    }

    #[Computed]
    public function coupon(): ?Coupon
    {
        return $this->coupon_code ? app(CouponService::class)->find($this->coupon_code) : null;
    }

    /**
     * Display only: the order's discount is recomputed by CartService::checkout().
     */
    #[Computed]
    public function discount(): int
    {
        return $this->coupon
            ? app(CouponService::class)->discountFor($this->coupon, $this->amount, $this->deliveryFee)
            : 0;
    }

    #[Computed]
    public function orderTotal(): int
    {
        return $this->amount + $this->deliveryFee - $this->discount;
    }

    public function applyCoupon(CouponService $coupons): void
    {
        $this->resetErrorBag('coupon_input');

        try {
            // Logged-in customers only. The WhatsApp number may not be typed yet: checked again when the order is placed.
            $coupon = $coupons->resolve($this->coupon_input, null, Auth::user());
        } catch (InvalidCouponException $e) {
            $this->addError('coupon_input', $e->getMessage());
            return;
        }

        $this->coupon_code = $coupon->code;
        $this->coupon_input = '';
        unset($this->coupon, $this->discount, $this->orderTotal);
    }

    public function removeCoupon(): void
    {
        $this->coupon_code = null;
        unset($this->coupon, $this->discount, $this->orderTotal);
    }

    /**
     * Promo codes need an account: send the guest to log in / sign up, then back to the shop
     * (their cart is attached to the account at login).
     */
    public function loginForCoupon(): void
    {
        session()->put('url.intended', route('shop'));
        $this->redirect(route('auth.login.view'));
    }

    public function registerForCoupon(): void
    {
        session()->put('url.intended', route('shop'));
        $this->redirect(route('auth.register.view'));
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
            $this->goToStep(2);
        }
    }

    /**
     * Step changed from the browser ($set('step_number', …)).
     */
    public function updatedStepNumber(): void
    {
        $this->dispatch('shop-step-changed');
    }

    public function placeOrder(CartService $carts): void
    {
        $this->customer_whatsapp = Phone::normalize($this->customer_whatsapp);
        $this->customer_phone = $this->customer_phone ? Phone::normalize($this->customer_phone) : null;

        $international = Phone::internationalMessage();

        $data = $this->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_whatsapp' => ['required', Phone::INTERNATIONAL_RULE],
            'customer_phone' => ['nullable', Phone::INTERNATIONAL_RULE],
            'fulfillment' => ['required', Rule::enum(Fulfillment::class)],
            'delivery_address_id' => [Rule::requiredIf($this->fulfillment === Fulfillment::DELIVERY->value), 'nullable', Rule::exists('delivery_addresses', 'id')],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'customer_whatsapp.regex' => $international,
            'customer_phone.regex' => $international,
        ], [
            'customer_name' => 'nom',
            'customer_whatsapp' => 'numéro WhatsApp',
            'customer_phone' => 'téléphone',
            'delivery_address_id' => 'adresse de livraison',
        ]);

        $cart = $this->cart;
        if (! $cart || $cart->items->isEmpty()) {
            $this->goToStep(1);
            return;
        }

        try {
            $order = $carts->checkout($cart, [...$data, 'coupon_code' => $this->coupon_code]);
        } catch (InsufficientStockException $e) {
            $this->addError('cart', $e->getMessage());
            return;
        } catch (InvalidCouponException $e) {
            $this->removeCoupon();
            $this->addError('coupon_input', $e->getMessage());
            return;
        }

        // The order has its own page: it can be reloaded, shared and paid later.
        $this->redirect($order->trackingUrl());
    }

    /**
     * Switch checkout step and let the page scroll back to the top of the shop,
     * since the new step is usually much shorter than the product grid.
     */
    private function goToStep(int $step): void
    {
        $this->step_number = $step;
        $this->dispatch('shop-step-changed');
    }

    private function cartChanged(): void
    {
        unset($this->cart, $this->amount, $this->discount, $this->orderTotal, $this->suggestions);
        $this->dispatch('cart-updated', count: $this->cart?->itemsCount() ?? 0);
    }
}
