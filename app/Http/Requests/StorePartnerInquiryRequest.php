<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePartnerInquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'partner_type' => ['required', 'string', Rule::in(['overseas-importer', 'private-label', 'distributor', 'horeca'])],
            'name' => ['required', 'string', 'max:120'],
            'company' => ['required', 'string', 'max:160'],
            'email' => ['required', 'email', 'max:160'],
            'country' => ['required', 'string', 'max:120'],
            'product' => ['required', 'string', 'max:160'],
            'volume' => ['required', 'string', Rule::in([
                'Sample / Trial Order',
                '1-3 Containers / Quarter',
                '4+ Containers / Quarter',
                'Domestic Wholesale / HoReCa',
            ])],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => __('site.partner.validation.required'),
            'email' => __('site.partner.validation.email'),
            'max' => __('site.partner.validation.max'),
            'in' => __('site.partner.validation.in'),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return __('site.partner.attributes');
    }
}
