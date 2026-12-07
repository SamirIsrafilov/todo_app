<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Override;

class StoreTaskRequest extends FormRequest
{
  
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return 
             [
                'title' => 'required|string|max:255',
                'description' => 'nullable|string|max:1000',
            ];
                
    }

    public function messages(): array
    {
    return  [
                'title.required' => 'Başlıq mütləq daxil edilməlidir.',
                'title.max' => 'Başlıq 255 simvoldan çox ola bilməz.',
                'description.max' => 'Təsvir 1000 simvoldan çox ola bilməz.'
            ] ;
    }
}
