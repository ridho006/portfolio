@extends('admin.layout')
@section('content')
<h2 class="admin-heading">Dashboard</h2>
<div class="admin-grid">
    @foreach (config('portfolio.types') as $key => $t)
        <a class="admin-stat-card" href="{{ route('items.index', $key) }}">
            <span class="admin-stat-num">{{ $counts[$key] ?? 0 }}</span>
            <span>{{ $t['label'] }}</span>
        </a>
    @endforeach
    <a class="admin-stat-card" href="{{ route('messages.index') }}">
        <span class="admin-stat-num">{{ $messagesCount ?? 0 }}</span>
        <span>Pesan Masuk {{ ($unreadMessagesCount ?? 0) > 0 ? "({$unreadMessagesCount} baru)" : '' }}</span>
    </a>
    <a class="admin-stat-card" href="{{ route('comments.index') }}">
        <span class="admin-stat-num">{{ $commentsCount ?? 0 }}</span>
        <span>Komentar Publik</span>
    </a>
</div>
@endsection
