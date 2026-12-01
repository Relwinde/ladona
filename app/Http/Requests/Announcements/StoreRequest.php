<?php

namespace App\Http\Requests\Announcements;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class StoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * An unchecked checkbox is not sent: treat it as "inactive".
     */
    #[Override]
    protected function prepareForValidation(): void
    {
        $this->merge(['is_active' => $this->boolean('is_active')]);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'message'   => ['bail', 'required', 'string', 'min:3', 'max:255'],
            'starts_at' => ['bail', 'nullable', 'date'],
            'ends_at'   => ['bail', 'nullable', 'date', 'after_or_equal:starts_at'],
            'is_active' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'starts_at' => 'début',
            'ends_at'   => 'fin',
        ];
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
