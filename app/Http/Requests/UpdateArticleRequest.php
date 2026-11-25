<?php

namespace App\Http\Requests;

use App\Models\Article;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Article|null $article */
        $article = $this->route('article');

        return $article && ($this->user()?->can('update', $article) ?? false);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'category_id' => ['required', 'exists:categories,id'],
            'excerpt' => ['required', 'string', 'max:500'],
            'content' => ['required', 'string', 'min:20'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_thumbnail' => ['nullable', 'boolean'],
            'status' => ['required', Rule::in([Article::STATUS_DRAFT, Article::STATUS_PUBLISHED])],
            'is_featured' => ['nullable', 'boolean'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['exists:tags,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul berita wajib diisi.',
            'category_id.required' => 'Silakan pilih kategori berita.',
            'excerpt.required' => 'Ringkasan berita wajib diisi.',
            'content.required' => 'Isi berita wajib diisi.',
            'content.min' => 'Isi berita minimal :min karakter.',
            'thumbnail.image' => 'File sampul harus berupa gambar.',
            'thumbnail.max' => 'Ukuran gambar sampul maksimal 2 MB.',
        ];
    }
}
