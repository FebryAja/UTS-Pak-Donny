@extends('layouts.dashboard')

@section('title', 'Moderasi Komentar')

@section('content')
    <div class="mb-4">
        <h1 class="h4 fw-bold text-white mb-1">Moderasi Komentar</h1>
        <p class="text-secondary small mb-0">Tinjau, sunting status tampil, atau hapus komentar pembaca CyberPost.</p>
    </div>

    <div class="cp-card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="small text-secondary border-bottom border-secondary-subtle">
                    <tr>
                        <th class="ps-3">Pengirim</th>
                        <th>Komentar</th>
                        <th>Berita</th>
                        <th>Status</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="small">
                    @forelse ($comments as $comment)
                        <tr>
                            <td class="ps-3">
                                <div class="fw-semibold text-white">{{ $comment->author_name }}</div>
                                <div class="text-secondary" style="font-size: 0.78rem;">{{ $comment->author_email }}</div>
                            </td>
                            <td class="text-secondary" style="max-width: 320px;">
                                {{ Str::limit($comment->body, 100) }}
                            </td>
                            <td>
                                @if ($comment->article)
                                    <a href="{{ route('articles.show', $comment->article) }}" target="_blank" class="text-decoration-none">
                                        {{ Str::limit($comment->article->title, 40) }}
                                    </a>
                                @else
                                    <span class="text-secondary">-</span>
                                @endif
                            </td>
                            <td>
                                @if ($comment->is_approved)
                                    <span class="badge rounded-pill cp-badge-category">Tampil</span>
                                @else
                                    <span class="badge rounded-pill bg-warning bg-opacity-25 text-warning">Disembunyikan</span>
                                @endif
                            </td>
                            <td class="text-end text-nowrap pe-3">
                                <a href="{{ route('dashboard.comments.edit', $comment) }}" class="btn btn-outline-success btn-sm" title="Edit / Moderasi">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('dashboard.comments.destroy', $comment) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus komentar ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-secondary">Belum ada komentar masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($comments->hasPages())
            <div class="p-3 border-top border-secondary-subtle d-flex justify-content-center">
                {{ $comments->links() }}
            </div>
        @endif
    </div>
@endsection
