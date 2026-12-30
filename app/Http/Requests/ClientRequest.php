<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Override;

class ClientRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email',
            'note' => 'nullable|string|max:5000',
        ];
    }

    #[Override]
    public function attributes()
    {
        return [
            'name' => 'имя',
            'phone' => 'телефон',
            'email' => 'почта',
            'note' => 'заметки',
        ];
    }
}
