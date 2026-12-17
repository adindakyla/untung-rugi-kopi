@extends('layout')
@section('content')
<style>
    .login {
        max-width: 380px;
        margin: 32px auto;
    }
    .login-judul {
        text-align: center;
        margin-bottom: 16px;
    }
    .login-ikon {
        width: 72px;
        height: 72px;
        margin: 0 auto 8px;
        display: grid;
        place-items: center;
        font-size: 36px;
        border-radius: 50%;
        background: #fff;
        box-shadow: 0 6px 18px #3b2a1f26;
    }
    .login-judul h1 { margin: 0; }
    .login-judul p { margin: 4px 0 0; color: #8a7565; }
    .login form.card {
        flex-direction: column;
        align-items: stretch;
        padding: 24px;
    }
    .login label {
        font-weight: 600;
        font-size: 14px;
    }
    .login form.card > input {
        flex: none;
        width: 100%;
        margin-bottom: 6px;
    }
    .login button {
        width: 100%;
        padding: 12px;
        margin-top: 6px;
    }
</style>

<div class="login">
    <div class="login-judul">
        <div class="login-ikon">
    <svg width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="#6f4e37" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M4 9h13v6a5 5 0 0 1-5 5H9a5 5 0 0 1-5-5z"/>
        <path d="M17 11h1a3 3 0 0 1 0 6h-1.5"/>
        <path d="M8 3v3M12 3v3"/>
    </svg>
</div>
        <h1>Selamat datang</h1>
        <p>Masuk untuk melihat untung rugi kedaimu</p>
    </div>

    <form method="post" action="/login" class="card">
        @csrf
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="username" required autofocus>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Masukkan password" autocomplete="current-password" required>

        <button>Masuk</button>
    </form>
</div>
@endsection