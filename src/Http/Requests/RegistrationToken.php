<?php

namespace MrJohnMain\Nina\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegistrationToken extends FormRequest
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
            'email' => 'required|email',
            'expires_at' => 'required|date',
            'level' => 'sometimes|integer|min:0|max:' . (int) $this->user()->level,
        ];
    }

    /** 
     * Extend the default getValidatorInstance method
     * so fields can be modified or added before validation
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function getValidatorInstance()
    {
        if($this->expires_at && strpos($this->expires_at, '/')) {
            $this->merge(['expires_at' => \Carbon::createFromFormat('d/m/Y', $this->expires_at)]);
        }

        return parent::getValidatorInstance();
    }
}
