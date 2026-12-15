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
            'start_at' => 'required|date',
            'end_at' => 'required|date|after_or_equal:start_at',
            'recur_weekly' => 'boolean',
            'recur_monthly' => 'boolean',
            'bookable' => 'boolean',
            'capacity' => 'nullable|integer|min:1',
        ];
    }

    /**
     * How it repeats cannot change once people have booked times still to come, as there is no knowing which
     * new time each booking would be for
     */
    public function withValidator($validator)
    {
        $validator->after(function($validator) {
            $appointment = \MrJohnMain\Nina\Models\Appointment::find($this->route()?->parameter('appointment'));
            $repeats = $this->boolean('recur_weekly') ? 'week' : ($this->boolean('recur_monthly') ? 'month' : null);

            if($appointment && $appointment->repeats !== $repeats && $appointment->bookings()->where('occurs_at', '>=', now())->exists()) {
                $validator->errors()->add('recur_weekly', __('nina::booking.repeats-booked'));
            }
        });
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
