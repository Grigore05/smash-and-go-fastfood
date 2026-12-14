<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'delivery_type' => ['required', 'in:delivery,pickup'],
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_phone' => ['required', 'string', 'min:8', 'max:30'],
            'delivery_address' => ['required_if:delivery_type,delivery', 'nullable', 'string', 'max:255'],
            'payment_method' => ['required', 'in:card,cash'],
            'notes' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:50'],
            'items.*.option_ids' => ['nullable', 'array'],
            'items.*.option_ids.*' => ['integer', 'exists:product_options,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'customer_name.required' => 'Introdu numele tău.',
            'customer_phone.required' => 'Introdu numărul de telefon pentru curier.',
            'delivery_address.required_if' => 'Introdu adresa de livrare.',
            'items.required' => 'Coșul este gol.',
        ];
    }
}