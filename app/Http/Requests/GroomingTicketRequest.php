<?php

namespace App\Http\Requests;

use App\Enums\PickupMethod;
use App\Enums\ServiceType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GroomingTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // otorisasi ditangani Policy di controller
    }

    public function rules(): array
    {
        return [
            'cat_id' => [
                'required',
                Rule::exists('cats', 'id')->where('user_id', $this->user()->id),
            ],
            'service_id' => [
                'required',
                Rule::exists('services', 'id')
                    ->where('type', ServiceType::Grooming->value)
                    ->where('is_active', true),
            ],
            'contact_name'  => ['required', 'string', 'max:100'],
            'contact_phone' => ['required', 'string', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'pickup_method' => ['required', Rule::enum(PickupMethod::class)],
            'address'       => ['required_if:pickup_method,' . PickupMethod::Dijemput->value, 'nullable', 'string', 'max:500'],
            'notes'         => ['nullable', 'string', 'max:500'],
        ];
    }
}