<?php
namespace App\Http\Requests\DeliveryAddresses;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Override;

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
            'name' => [
                'bail', 'required', 'string', 'min:4', 'max:255',
                Rule::unique('delivery_addresses', 'name')
                    ->ignore($this->delivery_address),
            ],
            'fee'  => ['bail', 'required', 'numeric', 'min:0'],
        ];
    }

    #[Override]
    protected function failedValidation(Validator $validator)
    {
        session()->flash('target_modal', 'update-form-modal-' . $this->delivery_address);

        return parent::failedValidation($validator);
    }
}
