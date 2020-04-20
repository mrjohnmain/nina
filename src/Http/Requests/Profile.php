<?php

namespace MrJohnMain\Nina\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class Profile extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [
            'name' => 'required|min:5',
            'email' => 'required|email|unique:users,email,'.\Auth::id()
        ];

        if(trim($this->password1) && trim($this->password2)) {
            $rules['password1'] = 'same:password2';
        }

        return $rules;
    }
}
