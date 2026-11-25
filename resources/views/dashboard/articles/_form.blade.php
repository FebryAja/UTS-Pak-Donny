<div class="row g-4">
    <div class="col-lg-8">
        <div class="mb-3">
            <label for="title" class="form-label fw-semibold small text-secondary">Judul Berita <span class="text-danger">*</span></label>
            <input type="text"
                   id="title"
                   name="title"
                   value="{{ old('title', $article->title ?? '') }}"
                   class="form-control @error('title') is-invalid @enderror"
                   placeholder="Masukkan judul berita teknologi atau cybersecurity"
                   required>
            @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="excerpt" class="form-label fw-semibold small text-secondary">Ringkasan (Excerpt) <span class="text-danger">*</span></label>
            <textarea id="excerpt"
                      name="excerpt"
                      rows="3"
                      class="form-control @error('excerpt') is-invalid @enderror"
                      placeholder="Ringkasan singkat berita untuk tampil di halaman beranda..."
                      required>{{ old('excerpt', $article->excerpt ?? '') }}</textarea>
            @error('excerpt')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="content" class="form-label fw-semibold small text-secondary">Isi Berita <span class="text-danger">*</span></label>
            <textarea id="content"
                      name="content"
                      rows="12"
                      class="form-control @error('content') is-invalid @enderror"
                      placeholder="Tuliskan isi lengkap berita di sini..."
                      required>{{ old('content', $article->content ?? '') }}</textarea>
            @error('content')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-lg-4">
        <div class="cp-card p-3 mb-3" style="background-color: #202020;">
            <div class="mb-3">
                <label for="category_id" class="form-label fw-semibold small text-secondary">Kategori <span class="text-danger">*</span></label>
                <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ (string) old('category_id', $article->category_id ?? '') === (string) $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="status" class="form-label fw-semibold small text-secondary">Status Publikasi <span class="text-danger">*</span></label>
                <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                    <option value="draft" {{ old('status', $article->status ?? 'draft') === 'draft' ? 'selected' : '' }}>Draft (Simpan sebagai draf)</option>
                    <option value="published" {{ old('status', $article->status ?? '') === 'published' ? 'selected' : '' }}>Published (Terbitkan)</option>
                </select>
                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-check form-switch mb-3">
                <input class="form-check-input" type="checkbox" role="switch" id="is_featured" name="is_featured" value="1"
                       {{ old('is_featured', $article->is_featured ?? false) ? 'checked' : '' }}>
                <label class="form-check-label small fw-semibold text-white" for="is_featured">Jadikan Sorotan Utama</label>
            </div>

            <div class="mb-3">
                <label for="thumbnail" class="form-label fw-semibold small text-secondary">Gambar Sampul (Opsional)</label>
                <input type="file"
                       id="thumbnail"
                       name="thumbnail"
                       accept="image/*"
                       class="form-control form-control-sm @error('thumbnail') is-invalid @enderror">
                <div class="form-text text-secondary">Format JPG, PNG, atau WEBP maksimal 2 MB.</div>
                @error('thumbnail')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                @if (isset($article) && $article->thumbnail_url)
                    <div class="mt-2">
                        <img src="{{ $article->thumbnail_url }}" alt="Preview" class="img-fluid rounded border border-secondary-subtle mb-2" style="max-height: 140px;">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remove_thumbnail" value="1" id="remove_thumbnail">
                            <label class="form-check-label small text-danger" for="remove_thumbnail">Hapus gambar sampul</label>
                        </div>
                    </div>
                @endif
            </div>

            <div>
                <label class="form-label fw-semibold small text-secondary">Tag Berita</label>
                @php
                    $checkedTags = old('tags', $selectedTagIds ?? []);
                @endphp
                <div class="d-flex flex-wrap gap-2">
                    @foreach ($tags as $tag)
                        <div class="form-check">
                            <input class="form-check-input"
                                   type="checkbox"
                                   name="tags[]"
                                   value="{{ $tag->id }}"
                                   id="tag_{{ $tag->id }}"
                                   {{ in_array($tag->id, $checkedTags) ? 'checked' : '' }}>
                            <label class="form-check-label small text-secondary" for="tag_{{ $tag->id }}">
                                #{{ $tag->name }}
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="d-grid gap-2">
            <button type="submit" class="btn btn-spotify">
                <i class="bi bi-save me-1"></i>{{ $submitLabel }}
            </button>
            <a href="{{ route('dashboard.articles.index') }}" class="btn btn-spotify-outline">Batal</a>
        </div>
    </div>
</div>
