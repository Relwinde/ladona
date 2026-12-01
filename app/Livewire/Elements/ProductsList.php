<?php
namespace App\Livewire\Elements;

use App\Enums\Fulfillment;
use App\Enums\PaymentStatus;
use App\Exceptions\InsufficientStockException;
use App\Exceptions\InvalidCouponException;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\DeliveryAddress;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Services\CartService;
use App\Services\CouponService;
use App\Services\OrangeMoney\OrangeMoneyPayments;
use App\Services\ProductSuggestions;
use App\Services\StockService;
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

    // Any country, but the country code is mandatory (E.164: + then 8 to 15 digits),
    // so WhatsApp can reach the customer wherever they are.
    private const INTERNATIONAL_PHONE_RULE = 'regex:/^\+[1-9][0-9]{7,14}$/';

    // Orange Money payer number: always a Burkina Faso number, 8 digits once +226 is removed.
    private const BURKINA_PHONE_RULE = 'regex:/^[0-9]{8}$/';
    private const BURKINA_COUNTRY_CODE = '+226';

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

    // Order confirmation and Orange Money payment (step 3)
    #[Locked]
    public ?string $order_id = null;
    public string $payer_phone = '';
    public string $otp = '';
    public ?string $payment_error = null;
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
            'payments_available' => app(OrangeMoneyPayments::class)->isAvailable(),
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

    public function placeOrder(bool $payNow, CartService $carts): void
    {
        $this->customer_whatsapp = $this->normalizePhone($this->customer_whatsapp);
        $this->customer_phone = $this->customer_phone ? $this->normalizePhone($this->customer_phone) : null;

        $international = __('Saisissez le numéro avec l\'indicatif du pays, par exemple +226 70 00 00 00 ou +33 6 12 34 56 78.');

        $data = $this->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_whatsapp' => ['required', self::INTERNATIONAL_PHONE_RULE],
            'customer_phone' => ['nullable', self::INTERNATIONAL_PHONE_RULE],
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

        $this->coupon_code = null;

        $this->order_id = $order->id;
        // Pre-fill only when the WhatsApp number is from Burkina Faso.
        $this->payer_phone = str_starts_with($order->customer_whatsapp, self::BURKINA_COUNTRY_CODE)
            ? $this->toBurkinaLocal($order->customer_whatsapp)
            : '';
        $this->show_payment_form = $payNow;
        $this->goToStep(3);
        $this->cartChanged();
    }

    public function payOrder(OrangeMoneyPayments $payments, StockService $stock, CouponService $coupons): void
    {
        $this->payer_phone = $this->toBurkinaLocal($this->payer_phone);

        $this->validate([
            'payer_phone' => ['required', self::BURKINA_PHONE_RULE],
            'otp' => ['required', 'digits_between:4,8'],
        ], [
            'payer_phone.regex' => __('Le numéro Orange Money doit être un numéro burkinabè à 8 chiffres, par exemple 70 00 00 00.'),
        ], [
            'payer_phone' => 'numéro Orange Money',
            'otp' => 'code OTP',
        ]);

        $otp = $this->otp;
        // The OTP must not stay in the component state sent back to the browser.
        $this->reset('otp', 'payment_error');

        $order = $this->order;
        if (! $order || $order->isPaid() || ! $payments->isAvailable()) {
            return;
        }

        // Coupon uses only count once paid: it may have been used up since the order was placed.
        // Checked before the debit, since the OTP was generated for the discounted amount.
        if ($order->coupon && $coupons->errorFor($order->coupon, $order->customer_whatsapp, $order->user)) {
            $code = $order->coupon_code;
            $order->removeCoupon();
            unset($this->order);
            $this->payment_error = __('Le code :code n’est plus disponible : le montant de votre commande passe à :total FCFA. Générez un nouveau code OTP pour ce montant.', [
                'code' => $code,
                'total' => number_format($order->total, 0, ',', ' '),
            ]);
            return;
        }

        // Checked before the debit: once Orange has charged the customer, the order can't be refused.
        if ($shortages = $stock->orderShortages($order)) {
            $this->payment_error = (new InsufficientStockException($shortages))->getMessage()
                . ' ' . __('Aucun montant n\'a été débité. Contactez-nous sur WhatsApp pour modifier votre commande.');
            return;
        }

        $payment = $payments->pay($order, self::BURKINA_COUNTRY_CODE . $this->payer_phone, $otp);
        unset($otp, $this->order, $this->pendingPayment);

        if ($payment?->status === PaymentStatus::FAILED) {
            $this->payment_error = $payment->provider_message
                ? __('Le paiement a échoué : :message', ['message' => $payment->provider_message])
                : __('Le paiement a échoué. Vérifiez votre code OTP et votre solde, puis réessayez avec un nouveau code.');
        }
    }

    public function checkPayment(OrangeMoneyPayments $payments): void
    {
        if ($order = $this->order) {
            $payments->hasUnconfirmedPayment($order);
        }

        unset($this->order, $this->pendingPayment);
    }

    /**
     * Latest unconfirmed attempt that still blocks a new payment.
     */
    #[Computed]
    public function pendingPayment(): ?Payment
    {
        return $this->order?->payments
            ->where('status', PaymentStatus::PENDING)
            ->where('created_at', '>=', now()->subMinutes(OrangeMoneyPayments::BLOCKING_MINUTES))
            ->sortByDesc('created_at')
            ->first();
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

    /**
     * Strip spaces, dots, dashes and parentheses, and turn a leading 00 into +
     * ("00 33 6 12…" → "+33612…").
     */
    private function normalizePhone(string $phone): string
    {
        $phone = preg_replace('/[\s.\-()]/', '', trim($phone));

        return str_starts_with($phone, '00') ? '+' . substr($phone, 2) : $phone;
    }

    /**
     * "+226 70 00 00 00", "0022670000000", "22670000000" or "70 00 00 00" → "70000000".
     */
    private function toBurkinaLocal(string $phone): string
    {
        $phone = $this->normalizePhone($phone);

        if (str_starts_with($phone, self::BURKINA_COUNTRY_CODE)) {
            return substr($phone, strlen(self::BURKINA_COUNTRY_CODE));
        }

        return strlen($phone) === 11 && str_starts_with($phone, '226') ? substr($phone, 3) : $phone;
    }
}
