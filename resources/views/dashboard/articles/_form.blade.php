<div class="cp-card p-3 mb-4 d-flex flex-wrap justify-content-between align-items-center gap-2" style="background-color: #202020;">
    <div class="d-flex align-items-center gap-2">
        <span class="material-symbols-outlined cp-text-primary">translate</span>
        <div>
            <div class="small fw-bold text-white">Asisten Terjemahan Redaksi (ID ↔ EN)</div>
            <div id="editorTranslateInfo" class="text-secondary" style="font-size: 0.75rem;">Terjemahkan Judul, Ringkasan, dan Isi Berita secara otomatis sebelum diterbitkan.</div>
        </div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <button type="button" id="btnEditorTranslateToEn" class="btn btn-sm btn-cp-outline rounded-pill px-3">
            ID → English
        </button>
        <button type="button" id="btnEditorTranslateToId" class="btn btn-sm btn-cp-outline rounded-pill px-3">
            EN → Indonesia
        </button>
    </div>
</div>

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
                      class="form-control font-monospace @error('content') is-invalid @enderror"
                      placeholder="Tuliskan isi berita. Contoh: ### **Judul Bagian**"
                      required>{{ old('content', $article->content ?? '') }}</textarea>
            <div class="form-text text-secondary">
                Mendukung Markdown: <code>### Judul</code>, <code>**tebal**</code>, <code>*miring*</code>,
                <code>&gt; kutipan</code>, daftar, tautan, dan blok kode dengan tiga backtick.
            </div>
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const titleInput = document.getElementById('title');
    const excerptInput = document.getElementById('excerpt');
    const contentInput = document.getElementById('content');
    const infoEl = document.getElementById('editorTranslateInfo');
    const btnToEn = document.getElementById('btnEditorTranslateToEn');
    const btnToId = document.getElementById('btnEditorTranslateToId');

    async function translateEditorFields(targetLang) {
        const title = titleInput?.value.trim() || '';
        const excerpt = excerptInput?.value.trim() || '';
        const content = contentInput?.value.trim() || '';

        if (!title && !excerpt && !content) {
            infoEl.textContent = 'Isi judul, ringkasan, atau konten terlebih dahulu untuk diterjemahkan.';
            return;
        }

        btnToEn.disabled = true;
        btnToId.disabled = true;
        infoEl.textContent = targetLang === 'en'
            ? 'Menerjemahkan draf artikel ke Bahasa Inggris (EN)...'
            : 'Menerjemahkan draf artikel ke Bahasa Indonesia (ID)...';

        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const response = await fetch('{{ route("translate.text") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    source_lang: targetLang === 'en' ? 'id' : 'en',
                    target_lang: targetLang,
                    fields: { title, excerpt, content }
                })
            });

            if (!response.ok) throw new Error('Request failed');
            const data = await response.json();

            if (data.fields) {
                if (title && data.fields.title) titleInput.value = data.fields.title;
                if (excerpt && data.fields.excerpt) excerptInput.value = data.fields.excerpt;
                if (content && data.fields.content) contentInput.value = data.fields.content;
                infoEl.textContent = targetLang === 'en'
                    ? 'Berhasil diterjemahkan ke Bahasa Inggris (EN).'
                    : 'Berhasil diterjemahkan ke Bahasa Indonesia (ID).';
            }
        } catch (err) {
            infoEl.textContent = 'Gagal menerjemahkan draf artikel. Pastikan koneksi internet tersedia.';
        } finally {
            btnToEn.disabled = false;
            btnToId.disabled = false;
        }
    }

    btnToEn?.addEventListener('click', () => translateEditorFields('en'));
    btnToId?.addEventListener('click', () => translateEditorFields('id'));
});
</script>
@endpush
