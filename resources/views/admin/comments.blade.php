@extends('admin.layout')
@section('content')
<h2 class="admin-heading">Moderasi Komentar</h2>
@forelse ($comments as $comment)
    <div class="admin-row" style="align-items:flex-start;">
        <div style="min-width:0;">
            <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:6px;">
                <strong>{{ $comment->name }}</strong>
                <small style="color:#64748b;">{{ $comment->created_at->diffForHumans() }} • {{ $comment->likes_count }} suka</small>
                @if ($comment->admin_liked)
                    <span style="color:#fda4af;font-size:.8rem;">❤ Disukai Pemilik</span>
                @endif
            </div>
            <p style="margin:0;color:#cbd5e1;font-size:.92rem;">{{ $comment->message }}</p>
        </div>
        <div style="display:flex;align-items:center;flex:none;">
            <form method="post" action="{{ route('comments.admin-like', $comment) }}">
                @csrf
                <button type="submit" class="admin-link">{{ $comment->admin_liked ? 'Batal Suka' : '❤ Sukai' }}</button>
            </form>
            <form method="post" action="{{ route('comments.destroy', $comment) }}" onsubmit="return confirm('Hapus komentar ini?')">
                @csrf @method('delete')
                <button type="submit" class="admin-link danger">Hapus</button>
            </form>
        </div>
    </div>
@empty
    <p style="color:#94a3b8;">Belum ada komentar publik.</p>
@endforelse
@endsection
