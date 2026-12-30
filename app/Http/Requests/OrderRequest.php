<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Override;

class OrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'client' => 'required|string|max:255',
            'price' => 'required|integer|min:1',
            'status' => 'required|in:Не приступал,В работе,Готов',
        ];
    }

    #[Override]
    public function attributes()
    {
        return [
            'client' => 'клиент',
            'price' => 'цена',
            'status' => 'статус',
        ];
    }
}
