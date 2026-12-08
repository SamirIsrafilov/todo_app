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

        $data = [];

        if (! in_array($this->query('status'), ['completed', 'pending'], true)) {
            $data['status'] = null;
        }

        if (! in_array($this->query('sort'), ['newst', 'oldest'], true)) {
            $data['sort'] = null;
        }


        $data['search'] = mb_substr(trim((string) $this->query('search')), 0, 100);
        $this->merge($data);
    }


    public function rules(): array
    {
        return [
            'status' => ['nullable', Rule::in(['completed', 'pending'])],
            'sort' => ['nullable', Rule::in(['newst', 'oldest'])],
            'search' => ['nullable', 'string', 'max:100'],
        ];
    }
}
