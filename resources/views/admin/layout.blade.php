@extends('layout')
@section('title', 'Admin Portfolio')
@section('body')
<div class="home-page-container">
    <div class="admin-shell">
        <header class="admin-nav">
            <a href="{{ route('dashboard') }}" class="admin-nav-brand">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#60a5fa" stroke-width="2.2"><polyline points="4 17 10 11 4 5"/><line x1="12" x2="20" y1="19" y2="19"/></svg>
                <span>Admin Panel</span>
            </a>
            <nav>
                <a href="{{ route('profile') }}" class="{{ request()->routeIs('profile') ? 'is-active' : '' }}">Profil</a>
                @foreach (config('portfolio.types') as $key => $t)
                    <a href="{{ route('items.index', $key) }}" class="{{ request()->is("admin/{$key}*") ? 'is-active' : '' }}">{{ $t['label'] }}</a>
                @endforeach
                <a href="{{ route('messages.index') }}" class="{{ request()->routeIs('messages.index') ? 'is-active' : '' }}">Pesan</a>
                <a href="{{ route('comments.index') }}" class="{{ request()->routeIs('comments.index') ? 'is-active' : '' }}">Komentar</a>
                <a href="{{ route('home') }}" target="_blank">Lihat situs ↗</a>
                <form method="post" action="{{ route('logout') }}" style="display:inline;">
                    @csrf
                    <button type="submit" style="color:#f87171;">Keluar</button>
                </form>
            </nav>
        </header>

        <main>
            @if (session('ok'))
                <div class="admin-ok">{{ session('ok') }}</div>
            @endif
            @if ($errors->any())
                <div class="admin-error">
                    @foreach ($errors->all() as $e)
                        <p style="margin:2px 0;">{{ $e }}</p>
                    @endforeach
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
@endsection
