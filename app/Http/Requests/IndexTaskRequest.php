<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Override;

class IndexTaskRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    #[Override]
    protected function prepareForValidation(): void
    {
        if (! in_array($this->query('status'), ['completed', 'pending'], true)) {
            $this->merge(['status' => null]);
        }
    }


    public function rules(): array
    {
        return [
            'status' => ['nullable', Rule::in(['completed', 'pending'])],
        ];
    }
}
