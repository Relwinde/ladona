<?php

namespace App\Http\Requests\Coupons;

use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Unique;
use Override;

class UpdateRequest extends StoreRequest
{
    #[Override]
    protected function uniqueCode(): Unique
    {
        return Rule::unique('coupons', 'code')->ignore($this->coupon);
    }

    #[Override]
    protected function targetModal(): string
    {
        return 'update-form-modal-' . $this->coupon;
    }
}
