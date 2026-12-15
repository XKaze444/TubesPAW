<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CatRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

public function rules(): array
{
    return [
        'name' => ['required', 'string', 'max:255'],
        'breed' => ['nullable', 'string', 'max:255'],
        'gender' => ['required', 'in:Jantan,Betina'],
        'weight' => ['nullable', 'numeric', 'min:0.01', 'max:999.99'],
        'birth_date' => ['required', 'date', 'before_or_equal:today'],
        'special_notes' => ['nullable', 'string'],
        'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
    ];
}

public function messages(): array
{
    return [
        'birth_date.required' => 'Tanggal lahir kucing wajib diisi.',
        'birth_date.date' => 'Format tanggal lahir tidak valid.',
        'birth_date.before_or_equal' => 'Kucingnya belum lahir?',
        'gender.required' => 'Silakan pilih jenis kelamin kucing.',
        'gender.in' => 'Jenis kelamin yang dipilih tidak valid.',
        'photo.image' => 'File harus berupa gambar.',
        'photo.mimes' => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
        'photo.max' => 'Ukuran foto maksimal 2 MB.',
    ];
}
}