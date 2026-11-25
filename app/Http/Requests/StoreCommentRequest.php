<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'author_name' => ['required', 'string', 'max:100'],
            'author_email' => ['required', 'email', 'max:150'],
            'body' => ['required', 'string', 'min:5', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'author_name.required' => 'Nama wajib diisi.',
            'author_email.required' => 'Email wajib diisi.',
            'author_email.email' => 'Format email tidak valid.',
            'body.required' => 'Isi komentar wajib diisi.',
            'body.min' => 'Komentar minimal :min karakter.',
        ];
    }
}
