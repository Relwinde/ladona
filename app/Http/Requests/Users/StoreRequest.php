<?php
namespace App\Http\Requests\Users;

use App\Enums\Role;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Override;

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
            'role'      => ['required', Rule::enum(Role::class)],
            'firstname' => ['required', 'string', 'max:255'],
            'lastname'  => ['required', 'string', 'max:255'],
            'email'     => ['required', 'string', 'email', 'unique:users,email', 'max:255'],
            'phone'     => ['nullable', 'string', 'max:30'],
        ];
    }

    #[Override]
    protected function failedValidation(Validator $validator)
    {
        session()->flash('target_modal', 'create-form-modal');
        return parent::failedValidation($validator);
    }
}
