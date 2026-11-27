<?php
namespace App\Http\Requests\Roles;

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
            'name'        => ['bail', 'required', 'string', 'min:2', 'max:255', Rule::unique('roles', 'name')->ignore($this->role)],
            'permissions' => ['bail', 'required', 'array'],
        ];
    }

    #[Override]
    public function messages()
    {
        return [
            ...parent::messages(),
            'permissions.required' => __('Vous dévez assigner au moins une permission à ce rôle'),
        ];
    }
    
    #[Override]
    public function failedValidation(Validator $validator)
    {
        session()->flash('target_modal', 'update-form-modal-' . $this->role);
        return parent::failedValidation($validator);
    }
}
