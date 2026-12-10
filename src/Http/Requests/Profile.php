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
        return \Auth::check();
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
            'email' => 'required|email|unique:users,email,'.\Auth::id(),
            'password' => 'nullable|confirmed|min:8',
            // A borrowed session should not be enough to take over the account for good
            'current_password' => [
                \Illuminate\Validation\Rule::requiredIf(fn() => $this->filled('password') || $this->email !== $this->user()->email),
                'nullable',
                'current_password',
            ],
        ];
    }
}
