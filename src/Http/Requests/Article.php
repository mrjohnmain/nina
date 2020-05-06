<?php

namespace MrJohnMain\Nina\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class Article extends FormRequest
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
            'name' => 'required',
            'reference' => 'required',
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
        if($this->published_at && strpos($this->published_at, '/')) {
            $this->merge(['published_at' => \Carbon::createFromFormat('d/m/Y', $this->published_at)]);
        }

        return parent::getValidatorInstance();
    }
}
