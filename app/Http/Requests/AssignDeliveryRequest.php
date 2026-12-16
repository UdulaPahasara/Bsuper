<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AssignDeliveryRequest extends FormRequest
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
            'delivery_person_id' => ['nullable', 'integer', 'exists:users,id'],
            'delivery_person_name' => ['nullable', 'string', 'max:120'],
            'delivery_person_phone' => ['nullable', 'string', 'max:30'],
            'status' => ['nullable', 'string', 'in:packed,out_for_delivery,delivered'],
            'note' => ['nullable', 'string', 'max:255'],
        ];
    }
}

