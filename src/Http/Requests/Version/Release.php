<?php

namespace MrJohnMain\Nina\Http\Requests\Version;

use Illuminate\Foundation\Http\FormRequest;

class Release extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isMega() ?? false;
    }

    public function rules(): array
    {
        return [
            'tag' => ['required', 'string', 'max:100'],
        ];
    }
}
