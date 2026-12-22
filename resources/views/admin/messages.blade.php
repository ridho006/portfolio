@extends('admin.layout')
@section('content')
<h2 class="admin-heading">Pesan Masuk</h2>
@forelse ($messages as $msg)
    <div class="admin-row" style="align-items:flex-start;">
        <div style="min-width:0;">
            <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:6px;">
                <strong>{{ $msg->name }}</strong>
                <a href="mailto:{{ $msg->email }}" style="color:#38bdf8;font-size:.86rem;">{{ $msg->email }}</a>
                <small style="color:#64748b;">{{ $msg->created_at->diffForHumans() }}</small>
            </div>
            <p style="margin:0;color:#cbd5e1;white-space:pre-line;font-size:.92rem;">{{ $msg->message }}</p>
        </div>
        <form method="post" action="{{ route('messages.destroy', $msg) }}" onsubmit="return confirm('Hapus pesan ini?')">
            @csrf @method('delete')
            <button type="submit" class="admin-link danger">Hapus</button>
        </form>
    </div>
@empty
    <p style="color:#94a3b8;">Belum ada pesan masuk dari pengunjung.</p>
@endforelse
@endsection
