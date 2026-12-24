@extends('admin.layout')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;margin:2rem 0 1.25rem;">
    <h2 class="admin-heading" style="margin:0;">{{ config("portfolio.types.{$type}.label") }}</h2>
    <a class="admin-btn" href="{{ route('items.create', $type) }}">+ Tambah Data</a>
</div>

@forelse ($items as $item)
    <div class="admin-row">
        <div style="display:flex;align-items:center;gap:14px;min-width:0;">
            @if ($item->file && ! str_ends_with(strtolower($item->file), '.pdf'))
                <img src="{{ \App\Support\PortfolioPresenter::uploadUrl($item->file) }}" alt="{{ $item->title }}" style="width:52px;height:52px;object-fit:cover;border-radius:10px;flex:none;">
            @endif
            <div style="min-width:0;">
                <h3 style="margin:0 0 4px;font-size:1.05rem;">{{ $item->title }}</h3>
                <small style="color:#94a3b8;">{{ $item->subtitle }} {{ $item->period ? '• '.$item->period : '' }}</small>
            </div>
        </div>
        <div style="display:flex;align-items:center;flex:none;">
            <a class="admin-link" href="{{ route('items.edit', [$type, $item]) }}">Edit</a>
            <form method="post" action="{{ route('items.destroy', [$type, $item]) }}" onsubmit="return confirm('Hapus data ini?')">
                @csrf @method('delete')
                <button type="submit" class="admin-link danger">Hapus</button>
            </form>
        </div>
    </div>
@empty
    <p style="color:#94a3b8;">Belum ada data. Klik "+ Tambah Data" untuk mulai.</p>
@endforelse
@endsection
