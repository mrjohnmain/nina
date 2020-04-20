<?php

namespace MrJohnMain\Nina\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class User extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return $this->user()->admin;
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
            'email' => 'required|email|unique:users,email,' . $this->id
        ];

        if(trim($this->password1) && trim($this->password2)) {
            $rules['password1'] = 'same:password2';
        }

        return $rules;
    }
}
            'reference' => 'required|unique:text,reference,' . $this->id
