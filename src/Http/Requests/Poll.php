<?php

namespace MrJohnMain\Nina\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class Poll extends FormRequest
{
    public function authorize()
    {
        return $this->user()->isAdmin();
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'reference' => ['required', 'string', 'max:255', \Illuminate\Validation\Rule::unique('polls', 'reference')->ignore($this->route()?->parameter('poll'))->whereNull('deleted_at')],
            'question' => 'required|string|max:255',
            'option_lines' => ['required', 'string', function($attribute, $value, $fail) {
                if(collect(preg_split('/\R/', $value))->map(fn($line) => trim($line))->filter()->unique()->count() < 2) {
                    $fail('Give at least two different answers, one on each line.');
                }
            }],
            'show_results' => 'boolean',
            'closes_at' => 'nullable|date',
        ];
    }
}
