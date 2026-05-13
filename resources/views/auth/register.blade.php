@extends('layouts.app')
@section('title', 'Daftar Akun')

@push('styles')
<style>
    .auth-wrap { max-width: 420px; margin: 2.5rem auto; }
    .auth-card { background: #fff; border: 1.5px solid var(--border); border-radius: var(--radius); padding: 2.25rem; box-shadow: var(--shadow-md); }
    .auth-logo { text-align: center; margin-bottom: 2rem; }
    .auth-logo .icon { font-size: 2.5rem; display: block; margin-bottom: .5rem; }
    .auth-logo h2 {
        font-family: var(--font); font-size: 1.5rem; font-weight: 800;
        background: linear-gradient(135deg, var(--accent), var(--accent2));
        -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
    }
    .auth-logo p { color: var(--muted); font-size: .875rem; margin-top: .25rem; }
    .auth-footer { text-align: center; margin-top: 1.25rem; font-size: .875rem; color: var(--muted); }
    .auth-footer a { color: var(--accent); text-decoration: none; font-weight: 600; }
    .auth-footer a:hover { text-decoration: underline; }
    .btn-block { width: 100%; justify-content: center; padding: .75rem; font-size: 1rem; }
</style>
@endpush

@section('content')
<div class="auth-wrap">
    <div class="auth-card">
        <div class="auth-logo">
            <span class="icon">⬡</span>
            <h2>TaskFlow</h2>
            <p>Buat akun baru</p>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <input type="text" id="name" name="name"
                    value="{{ old('name') }}"
                    class="{{ $errors->has('name') ? 'is-invalid' : '' }}"
                    placeholder="Nama Anda">
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email"
                    value="{{ old('email') }}"
                    class="{{ $errors->has('email') ? 'is-invalid' : '' }}"
                    placeholder="nama@email.com">
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label for="password">Kata Sandi</label>
                <input type="password" id="password" name="password"
                    class="{{ $errors->has('password') ? 'is-invalid' : '' }}"
                    placeholder="Min. 8 karakter">
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Kata Sandi</label>
                <input type="password" id="password_confirmation" name="password_confirmation"
                    placeholder="Ulangi kata sandi">
            </div>

            <button type="submit" class="btn btn-primary btn-block" style="margin-top:.5rem">Buat Akun</button>
        </form>
    </div>

    <div class="auth-footer">
        Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
    </div>
</div>
@endsection