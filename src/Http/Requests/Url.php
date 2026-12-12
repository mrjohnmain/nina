<?php

namespace MrJohnMain\Nina\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class Url extends FormRequest
{
    /** The urls table's string columns. */
    private const MAX_LENGTH = 255;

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
     * Codes are stored in capitals, so must be compared that way
     */
    protected function prepareForValidation()
    {
        if($this->filled('code')) {
            $this->merge(['code' => strtoupper($this->input('code'))]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'url' => ['required', 'url:http,https', 'max:' . self::MAX_LENGTH],
            'code' => ['nullable', 'alpha_dash', 'max:' . self::MAX_LENGTH, Rule::unique('urls', 'code')->ignore($this->route()->parameter('url'))],
        ];
    }
}
