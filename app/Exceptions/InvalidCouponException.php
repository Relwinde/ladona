<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * A promo code that can't be used; the message is shown to the customer.
 */
class InvalidCouponException extends RuntimeException
{
}
