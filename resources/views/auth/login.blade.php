@extends('layout')
@section('title', 'Login Admin')
@section('body')
<div class="home-page-container" style="display:grid;place-items:center;padding:24px;">
    <div id="isobar-bg" class="isobar-background" aria-hidden="true"></div>
    <main class="admin-panel" style="width:min(440px,100%);position:relative;z-index:2;">
        <h2 class="admin-heading" style="margin-top:0;">Login Admin</h2>
        <form method="post" action="{{ route('login') }}" class="contact-actual-form">
            @csrf
            <div class="contact-form-field">
                <label for="login-email">Email</label>
                <input id="login-email" type="email" name="email" value="{{ old('email') }}" required autofocus>
            </div>
            <div class="contact-form-field">
                <label for="login-password">Password</label>
                <input id="login-password" type="password" name="password" required>
            </div>
            @error('email')
                <p class="admin-error" style="margin-top:0;">{{ $message }}</p>
            @enderror
            <button type="submit" class="contact-submit-btn">Masuk</button>
        </form>
    </main>
</div>
@endsection
