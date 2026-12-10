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
            'name' => 'required|min:2',
            'email' => 'required|email|unique:users,email,' . $this->id,
            'password' => 'nullable|confirmed|min:8',
            'level' => 'sometimes|integer|min:0|max:' . (int) \Auth::user()->level,
        ];
    }
}