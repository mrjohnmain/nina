<?php

namespace MrJohnMain\Nina\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class Qr extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return $this->user()->isAuthor();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'url' => ['required', 'url:http,https'],
            'style' => Rule::in(['square', 'dot', 'round']),
            'eye' => Rule::in(['square', 'circle']),
            'logo' => 'boolean',
            'gradient' => 'boolean',
        ];
    }
}