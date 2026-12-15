<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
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
            'address_id' => ['required', 'integer', 'exists:customer_addresses,id'],
            'delivery_slot_id' => ['nullable', 'integer', 'exists:delivery_slots,id'],
            'promo_code' => ['nullable', 'string', 'max:50'],
            'payment_method' => ['required', 'string', 'in:cod,card,online_banking'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }
}

