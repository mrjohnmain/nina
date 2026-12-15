<?php

namespace MrJohnMain\Nina\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class Calendar extends FormRequest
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
        $google = fn() => $this->boolean('google');

        return [
            'name' => 'required',
            'google' => 'boolean',
            'google_calendar_id' => [\Illuminate\Validation\Rule::requiredIf($google), 'nullable', 'string', 'max:255'],
            // The site's own key, in nina.calendar.google-api-key, serves when a calendar has none
            'google_api_key' => [\Illuminate\Validation\Rule::requiredIf(fn() => $google() && !config('nina.calendar.google-api-key')), 'nullable', 'string', 'max:255'],
        ];
    }
}
