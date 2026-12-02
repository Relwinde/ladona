<?php

namespace App\Services;

use App\Enums\CouponType;
use App\Exceptions\InvalidCouponException;
use App\Models\Coupon;
use App\Models\User;

/**
 * Promo code rules. A use only counts once the order is paid, so the limits are
 * checked when the code is applied, when the order is placed, and again right
 * before the Orange Money debit.
 */
class CouponService
{
    public function find(?string $code): ?Coupon
    {
        $code = Coupon::normalize((string) $code);

        return $code === '' ? null : Coupon::where('code', $code)->first();
    }

    /**
     * The coupon matching the code, or an exception explaining why it can't be used.
     * Promo codes are reserved to logged-in customers. Without a WhatsApp number,
     * the "once per customer" rule only checks the account.
     *
     * @throws InvalidCouponException
     */
    public function resolve(?string $code, ?string $whatsapp, ?User $user): Coupon
    {
        if (! $user) {
            throw new InvalidCouponException(__('Connectez-vous ou créez un compte pour utiliser un code promo.'));
        }

        $coupon = $this->find($code);

        if (! $coupon) {
            throw new InvalidCouponException(__('Ce code promo n’existe pas.'));
        }

        if ($error = $this->errorFor($coupon, $whatsapp, $user)) {
            throw new InvalidCouponException($error);
        }

        return $coupon;
    }

    /**
     * Why the coupon can't be used now, or null if it can.
     */
    public function errorFor(Coupon $coupon, ?string $whatsapp = null, ?User $user = null): ?string
    {
        $now = now();

        if (! $coupon->is_active) {
            return __('Ce code promo n’est pas valable.');
        }

        if ($coupon->starts_at && $coupon->starts_at->gt($now)) {
            return __('Ce code promo n’est pas encore actif.');
        }

        if ($coupon->ends_at && $coupon->ends_at->lt($now)) {
            return __('Ce code promo a expiré.');
        }

        if ($coupon->max_uses !== null && $coupon->paidUsesCount() >= $coupon->max_uses) {
            return __('Ce code promo a atteint son nombre maximum d’utilisations.');
        }

        // Same customer = same account or same WhatsApp number.
        if ($coupon->once_per_customer && ($whatsapp || $user)
            && $coupon->orders()
                ->whereNotNull('paid_at')
                ->where(fn ($q) => $q
                    ->when($whatsapp, fn ($q) => $q->orWhere('customer_whatsapp', $whatsapp))
                    ->when($user, fn ($q) => $q->orWhere('user_id', $user->id)))
                ->exists()) {
            return __('Vous avez déjà utilisé ce code promo.');
        }

        return null;
    }

    /**
     * Amount taken off the order: a percentage of the products, or the delivery fee.
     */
    public function discountFor(Coupon $coupon, int $subtotal, int $deliveryFee): int
    {
        return match ($coupon->type) {
            CouponType::PERCENTAGE => (int) round($subtotal * min((int) $coupon->value, 100) / 100),
            CouponType::FREE_DELIVERY => $deliveryFee,
        };
    }
}
