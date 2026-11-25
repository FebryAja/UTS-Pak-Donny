@extends('layouts.dashboard')

@section('title', 'Kelola Kategori')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h4 fw-bold text-white mb-1">Kategori Berita Teknologi</h1>
            <p class="text-secondary small mb-0">Atur rubrik teknologi &amp; keamanan siber (khusus Administrator).</p>
        </div>
        <a href="{{ route('dashboard.categories.create') }}" class="btn btn-spotify btn-sm px-3">
            <i class="bi bi-plus-lg me-1"></i>Tambah Kategori
        </a>
    </div>

    <div class="cp-card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="small text-secondary border-bottom border-secondary-subtle">
                    <tr>
                        <th class="ps-3">Nama Kategori</th>
                        <th>Slug</th>
                        <th>Deskripsi</th>
                        <th>Jumlah Berita</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="small">
                    @forelse ($categories as $category)
                        <tr>
                            <td class="ps-3 fw-semibold text-white">{{ $category->name }}</td>
                            <td><code>{{ $category->slug }}</code></td>
                            <td class="text-secondary">{{ Str::limit($category->description ?? '-', 60) }}</td>
                            <td>
                                <span class="badge rounded-pill cp-badge-category">{{ $category->articles_count }} berita</span>
                            </td>
                            <td class="text-end text-nowrap pe-3">
                                <a href="{{ route('dashboard.categories.edit', $category) }}" class="btn btn-outline-success btn-sm">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('dashboard.categories.destroy', $category) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kategori ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-secondary">Belum ada kategori.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($categories->hasPages())
            <div class="p-3 border-top border-secondary-subtle d-flex justify-content-center">
                {{ $categories->links() }}
            </div>
        @endif
    </div>
@endsection
