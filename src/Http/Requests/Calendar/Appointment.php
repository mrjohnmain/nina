<?php

namespace MrJohnMain\Nina\Http\Requests\Calendar;

use Illuminate\Foundation\Http\FormRequest;

class Appointment extends FormRequest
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
            'start_at' => 'required',
            'end_at' => 'required',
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
        if($this->start_at && strpos($this->start_at, '/')) {
            $this->merge(['start_at' => \Carbon::createFromFormat('d/m/Y H:i', $this->start_at)]);
        }

        if($this->end_at && strpos($this->end_at, '/')) {
            $this->merge(['end_at' => \Carbon::createFromFormat('d/m/Y H:i', $this->end_at)]);
        }

        return parent::getValidatorInstance();
    }
}
