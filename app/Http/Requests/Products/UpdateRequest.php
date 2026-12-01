<?php
namespace App\Http\Requests\Products;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'        => [
                'required',
                'string',
                'max:255',
                Rule::unique('products', 'name')->ignore($this->product),
            ],
            'price'       => ['bail', 'required', 'numeric', 'min:0'],
            'promo_price'     => ['bail', 'nullable', 'integer', 'min:0', 'lt:price'],
            'promo_starts_at' => ['bail', 'nullable', 'date'],
            'promo_ends_at'   => ['bail', 'nullable', 'date', 'after_or_equal:promo_starts_at'],
            'category_id' => ['bail', 'required', 'integer', 'exists:categories,id'],
            'img'         => ['bail', 'nullable', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:4096', 'dimensions:ratio=1/1'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'img.dimensions' => 'L’image doit être carrée : recadrez-la avant l’envoi.',
            'promo_price.lt' => 'Le prix promo doit être inférieur au prix.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'promo_price'     => 'prix promo',
            'promo_starts_at' => 'début de la promo',
            'promo_ends_at'   => 'fin de la promo',
        ];
    }
}
