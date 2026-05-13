@extends('layouts.app')
@section('title', 'Masuk')

@push('styles')
<style>
    .auth-wrap { max-width: 420px; margin: 3rem auto; }
    .auth-card {
        background: #fff; border: 1.5px solid var(--border);
        border-radius: var(--radius); padding: 2.25rem;
        box-shadow: var(--shadow-md);
    }
    .auth-logo { text-align: center; margin-bottom: 2rem; }
    .auth-logo .icon { font-size: 2.5rem; display: block; margin-bottom: .5rem; }
    .auth-logo h2 {
        font-family: var(--font); font-size: 1.5rem; font-weight: 800;
        background: linear-gradient(135deg, var(--accent), var(--accent2));
        -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .auth-logo p { color: var(--muted); font-size: .875rem; margin-top: .25rem; }
    .auth-footer { text-align: center; margin-top: 1.25rem; font-size: .875rem; color: var(--muted); }
    .auth-footer a { color: var(--accent); text-decoration: none; font-weight: 600; }
    .auth-footer a:hover { text-decoration: underline; }
    .btn-block { width: 100%; justify-content: center; padding: .75rem; font-size: 1rem; }
    .divider { border: none; border-top: 1px solid var(--border); margin: 1.5rem 0; }
</style>
@endpush

@section('content')
<div class="auth-wrap">
    <div class="auth-card">
        <div class="auth-logo">
            <span class="icon">⬡</span>
            <h2>TaskFlow</h2>
            <p>Masuk ke akun Anda</p>
        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email"
                    value="{{ old('email') }}" autocomplete="email"
                    class="{{ $errors->has('email') ? 'is-invalid' : '' }}"
                    placeholder="nama@email.com">
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label for="password">Kata Sandi</label>
                <input type="password" id="password" name="password"
                    class="{{ $errors->has('password') ? 'is-invalid' : '' }}"
                    placeholder="••••••••">
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.5rem">
                <label style="display:flex;align-items:center;gap:.5rem;cursor:pointer;text-transform:none;letter-spacing:0;font-size:.875rem;color:var(--muted)">
                    <input type="checkbox" name="remember" style="width:auto;accent-color:var(--accent)">
                    Ingat saya
                </label>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Masuk</button>
        </form>
    </div>

    <div class="auth-footer">
        Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
    </div>
</div>
@endsection