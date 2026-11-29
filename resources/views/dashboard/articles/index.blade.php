@extends('layouts.dashboard')

@section('title', 'Kelola Berita')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h4 fw-bold text-white mb-1">Daftar Berita Teknologi</h1>
            <p class="text-secondary small mb-0">Kelola artikel cybersecurity, status publikasi, kategori, dan tag.</p>
        </div>
        <a href="{{ route('dashboard.articles.create') }}" class="btn btn-spotify btn-sm px-3">
            <span class="material-symbols-outlined fs-6 align-middle me-1" aria-hidden="true">add</span>
            Tulis Berita Baru
        </a>
    </div>

    <div class="cp-card p-3 mb-4">
        <form action="{{ route('dashboard.articles.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-6">
                <input type="search" name="q" value="{{ $search }}" class="form-control form-control-sm" placeholder="Cari judul atau ringkasan berita...">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="published" {{ $status === 'published' ? 'selected' : '' }}>Published (Terbit)</option>
                    <option value="draft" {{ $status === 'draft' ? 'selected' : '' }}>Draft (Draf)</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-spotify btn-sm flex-grow-1">Filter</button>
                <a href="{{ route('dashboard.articles.index') }}" class="btn btn-spotify-outline btn-sm">Reset</a>
            </div>
        </form>
    </div>

    <div class="cp-card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="small text-secondary border-bottom border-secondary-subtle">
                    <tr>
                        <th class="ps-3">Judul Berita</th>
                        <th>Kategori</th>
                        <th>Penulis</th>
                        <th>Status</th>
                        <th>Tayangan</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="small">
                    @forelse ($articles as $article)
                        <tr>
                            <td class="ps-3">
                                <div class="fw-semibold text-white">
                                    {{ $article->title }}
                                    @if ($article->is_featured)
                                        <span class="badge rounded-pill ms-1" style="background-color: var(--cp-green); color: #000;">Headline</span>
                                    @endif
                                    @if ($article->source_name)
                                        <span class="badge rounded-pill bg-info bg-opacity-25 text-info ms-1">API</span>
                                    @endif
                                </div>
                                <div class="text-secondary" style="font-size: 0.78rem;">
                                    {{ $article->created_at->format('d M Y H:i') }}
                                </div>
                            </td>
                            <td>
                                <span class="badge rounded-pill cp-badge-category">{{ $article->category->name }}</span>
                            </td>
                            <td class="text-secondary">{{ $article->author->name }}</td>
                            <td>
                                @if ($article->status === 'published')
                                    <span class="badge rounded-pill bg-success bg-opacity-25 text-success">Published</span>
                                @else
                                    <span class="badge rounded-pill bg-secondary bg-opacity-25 text-secondary">Draft</span>
                                @endif
                            </td>
                            <td class="text-white">{{ number_format($article->views) }}</td>
                            <td class="text-end text-nowrap pe-3">
                                <a href="{{ route('dashboard.articles.show', $article) }}" class="btn btn-outline-secondary btn-sm" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @can('update', $article)
                                    <a href="{{ route('dashboard.articles.edit', $article) }}" class="btn btn-outline-success btn-sm" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                @endcan
                                @can('delete', $article)
                                    <form action="{{ route('dashboard.articles.destroy', $article) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus berita ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-secondary">
                                Belum ada berita yang cocok dengan pencarian Anda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($articles->hasPages())
            <div class="p-3 border-top border-secondary-subtle d-flex justify-content-center">
                {{ $articles->links() }}
            </div>
        @endif
    </div>
@endsection
