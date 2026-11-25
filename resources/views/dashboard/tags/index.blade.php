@extends('layouts.dashboard')

@section('title', 'Kelola Tag Berita')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h4 fw-bold text-white mb-1">Tag Berita</h1>
            <p class="text-secondary small mb-0">Kelola kata kunci topik teknologi &amp; keamanan siber.</p>
        </div>
        <a href="{{ route('dashboard.tags.create') }}" class="btn btn-spotify btn-sm px-3">
            <i class="bi bi-plus-lg me-1"></i>Tambah Tag
        </a>
    </div>

    <div class="cp-card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="small text-secondary border-bottom border-secondary-subtle">
                    <tr>
                        <th class="ps-3">Nama Tag</th>
                        <th>Slug</th>
                        <th>Digunakan di Berita</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="small">
                    @forelse ($tags as $tag)
                        <tr>
                            <td class="ps-3 fw-semibold text-white">#{{ $tag->name }}</td>
                            <td><code>{{ $tag->slug }}</code></td>
                            <td>
                                <span class="badge rounded-pill cp-badge-category">{{ $tag->articles_count }} artikel</span>
                            </td>
                            <td class="text-end text-nowrap pe-3">
                                <a href="{{ route('dashboard.tags.edit', $tag) }}" class="btn btn-outline-success btn-sm">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('dashboard.tags.destroy', $tag) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus tag ini?');">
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
                            <td colspan="4" class="text-center py-4 text-secondary">Belum ada tag.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($tags->hasPages())
            <div class="p-3 border-top border-secondary-subtle d-flex justify-content-center">
                {{ $tags->links() }}
            </div>
        @endif
    </div>
@endsection
