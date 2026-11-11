<?php

namespace MrJohnMain\Nina\Http\Requests\Version;

use Illuminate\Foundation\Http\FormRequest;

class Release extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return $this->user()->isMega();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'tag' => 'required'
        ];
    }
}
