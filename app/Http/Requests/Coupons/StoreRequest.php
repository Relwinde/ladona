<?php

namespace App\Http\Requests\Coupons;

use App\Enums\CouponType;
use App\Models\Coupon;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Unique;
use Override;

class StoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Codes are stored uppercase; unchecked checkboxes are not sent.
     */
    #[Override]
    protected function prepareForValidation(): void
    {
        $this->merge([
            'code' => Coupon::normalize((string) $this->input('code')),
            'is_active' => $this->boolean('is_active'),
            'once_per_customer' => $this->boolean('once_per_customer'),
        ]);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'code'              => ['bail', 'required', 'string', 'min:3', 'max:30', 'alpha_dash:ascii', $this->uniqueCode()],
            'type'              => ['bail', 'required', Rule::enum(CouponType::class)],
            'value'             => ['bail', 'nullable', 'required_if:type,' . CouponType::PERCENTAGE->value, 'integer', 'min:1', 'max:100'],
            'starts_at'         => ['bail', 'nullable', 'date'],
            'ends_at'           => ['bail', 'nullable', 'date', 'after_or_equal:starts_at'],
            'max_uses'          => ['bail', 'nullable', 'integer', 'min:1'],
            'once_per_customer' => ['boolean'],
            'is_active'         => ['boolean'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    #[Override]
    public function validated($key = null, $default = null): mixed
    {
        $data = parent::validated($key, $default);

        // A free delivery code has no percentage.
        if ($key === null && ($data['type'] ?? null) === CouponType::FREE_DELIVERY->value) {
            $data['value'] = null;
        }

        return $data;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'code.alpha_dash' => 'Le code ne peut contenir que des lettres, des chiffres, des tirets et des underscores (sans espace ni accent).',
            'value.required_if' => 'Indiquez le pourcentage de réduction.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'code'      => 'code',
            'type'      => 'type de réduction',
            'value'     => 'pourcentage',
            'starts_at' => 'début',
            'ends_at'   => 'fin',
            'max_uses'  => 'nombre d’utilisations',
        ];
    }

    protected function uniqueCode(): Unique
    {
        return Rule::unique('coupons', 'code');
    }

    #[Override]
    protected function failedValidation(Validator $validator)
    {
        session()->flash('target_modal', $this->targetModal());

        return parent::failedValidation($validator);
    }

    protected function targetModal(): string
    {
        return 'create-form-modal';
    }
}
