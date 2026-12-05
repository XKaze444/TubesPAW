<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CatRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // otorisasi ditangani Policy di controller
    }

    public function rules(): array
    {
        return [
            'name'          => ['required', 'string', 'max:100'],
            'breed'         => ['nullable', 'string', 'max:100'],
            'birth_date'    => ['nullable', 'date', 'before_or_equal:today'],
            'gender'        => ['nullable', 'string', 'in:jantan,betina'],
            'weight'        => ['nullable', 'numeric', 'gte:0', 'max:999.99'], 
            'special_notes' => ['nullable', 'string', 'max:500'],
        ];
    }
}