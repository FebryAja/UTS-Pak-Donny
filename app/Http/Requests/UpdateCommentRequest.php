<?php

namespace App\Http\Requests;

use App\Models\Comment;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Comment|null $comment */
        $comment = $this->route('comment');

        return $comment && ($this->user()?->can('moderate-comment', $comment) ?? false);
    }

    public function rules(): array
    {
        return [
            'author_name' => ['required', 'string', 'max:100'],
            'body' => ['required', 'string', 'min:5', 'max:1000'],
            'is_approved' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'author_name.required' => 'Nama pengirim wajib diisi.',
            'body.required' => 'Isi komentar tidak boleh kosong.',
            'body.min' => 'Isi komentar minimal :min karakter.',
        ];
    }
}
