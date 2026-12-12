<?php

namespace MrJohnMain\Nina\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class Voucher extends FormRequest
{
    private const LARGEST_AMOUNT = 999.99;

    /** MySQL's timestamps end early in 2038 */
    private const LATEST_DATE = 'before:2038-01-01';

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
     * Codes are typed in by hand, so are kept in one case
     *
     * @return void
     */
    protected function prepareForValidation()
    {
        $this->merge(['reference' => strtoupper(trim((string) $this->reference))]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|max:255',
            'reference' => ['required', 'max:255', Rule::unique('vouchers')->ignore($this->route()->parameter('voucher'))->whereNull('deleted_at')],
            'percentage' => 'boolean',
            'value' => 'required|numeric|gt:0|max:' . ($this->boolean('percentage') ? 100 : self::LARGEST_AMOUNT),
            'start_at' => ['nullable', 'date', self::LATEST_DATE],
            'end_at' => array_merge(['nullable', 'date', self::LATEST_DATE], $this->filled('start_at') ? ['after:start_at'] : []),
            'max_uses' => 'required|integer|min:0',
        ];
    }
}
