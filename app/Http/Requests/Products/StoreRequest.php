<?php
namespace App\Http\Requests\Products;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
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
            'name'        => ['bail', 'required', 'string', 'max:255', 'unique:products,name'],
            'price'       => ['bail', 'required', 'numeric', 'min:0'],
            'stock'       => ['bail', 'required', 'integer', 'min:0'],
            'category_id' => ['bail', 'required', 'integer', 'exists:categories,id'],
            'img'         => ['bail', 'required', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:4096', 'dimensions:ratio=1/1'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'img.dimensions' => 'L’image doit être carrée : recadrez-la avant l’envoi.',
        ];
    }
}
