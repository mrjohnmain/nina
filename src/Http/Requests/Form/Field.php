<?php

namespace MrJohnMain\Nina\Http\Requests\Form;

use Illuminate\Foundation\Http\FormRequest;

class Field extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return $this->user()->isAdmin();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required',
            'reference' => 'required',
            'type' => 'required|in:text,textarea,checkbox',
        ];
    }
}
