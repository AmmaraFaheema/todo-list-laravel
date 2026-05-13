<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TaskFlow') — To-Do List</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:        #f0f4ff;
            --surface:   #ffffff;
            --card:      #ffffff;
            --border:    #dde3f5;
            --accent:    #6366f1;
            --accent2:   #f43f8e;
            --green:     #10b981;
            --text:      #1e2440;
            --muted:     #7b82a0;
            --radius:    14px;
            --font:      'Poppins', sans-serif;
            --shadow:    0 2px 16px rgba(99,102,241,.08);
            --shadow-md: 0 4px 24px rgba(99,102,241,.13);
        }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: var(--font);
            font-size: 15px;
            min-height: 100vh;
            line-height: 1.6;
        }

        body::before, body::after {
            content: '';
            position: fixed;
            border-radius: 50%;
            pointer-events: none;
            z-index: 0;
        }
        body::before {
            width: 520px; height: 520px;
            top: -160px; left: -160px;
            background: radial-gradient(circle, rgba(99,102,241,.12) 0%, transparent 70%);
        }
        body::after {
            width: 420px; height: 420px;
            bottom: -120px; right: -100px;
            background: radial-gradient(circle, rgba(244,63,142,.10) 0%, transparent 70%);
        }

        /* ── NAV ── */
        nav {
            position: sticky; top: 0; z-index: 50;
            background: rgba(255,255,255,.82);
            backdrop-filter: blur(18px);
            border-bottom: 1px solid var(--border);
            box-shadow: 0 1px 12px rgba(99,102,241,.07);
            padding: 0 2rem;
            display: flex; align-items: center; justify-content: space-between;
            height: 62px;
        }
        .nav-brand {
            font-family: var(--font);
            font-size: 1.2rem; font-weight: 800;
            letter-spacing: -0.5px;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            background-clip: text;
            text-decoration: none;
        }
        .nav-links { display: flex; align-items: center; gap: 0.4rem; }
        .nav-links a, .nav-links form button {
            background: none; border: none; cursor: pointer;
            font-family: var(--font); font-size: .875rem; font-weight: 500;
            color: var(--muted); text-decoration: none;
            padding: 0.4rem 0.9rem; border-radius: 8px;
            transition: color .2s, background .2s;
        }
        .nav-links a:hover, .nav-links form button:hover {
            color: var(--accent); background: rgba(99,102,241,.08);
        }
        .nav-links .btn-nav-primary {
            background: linear-gradient(135deg, var(--accent), #818cf8);
            color: #fff; padding: 0.42rem 1.15rem; border-radius: 9px;
            font-weight: 600; box-shadow: 0 2px 10px rgba(99,102,241,.25);
            transition: all .2s;
        }
        .nav-links .btn-nav-primary:hover {
            opacity: .9; background: linear-gradient(135deg, var(--accent), #818cf8);
            color: #fff; transform: translateY(-1px);
            box-shadow: 0 4px 16px rgba(99,102,241,.32);
        }

        /* ── MAIN ── */
        main {
            position: relative; z-index: 1;
            max-width: 820px; margin: 0 auto;
            padding: 2.5rem 1.5rem 5rem;
        }

        /* ── FLASH ── */
        .flash {
            padding: .8rem 1.2rem; border-radius: var(--radius);
            margin-bottom: 1.5rem; font-size: .875rem; font-weight: 500;
            display: flex; align-items: center; gap: .6rem;
        }
        .flash-success { background: #ecfdf5; border: 1px solid #6ee7b7; color: #065f46; }
        .flash-error   { background: #fff1f5; border: 1px solid #fca5c0; color: #be185d; }

        /* ── BUTTONS ── */
        .btn {
            display: inline-flex; align-items: center; gap: .4rem;
            padding: .55rem 1.3rem; border-radius: 9px;
            font-family: var(--font); font-size: .875rem; font-weight: 600;
            cursor: pointer; border: none; text-decoration: none;
            transition: all .2s;
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--accent), #818cf8);
            color: #fff; box-shadow: 0 2px 10px rgba(99,102,241,.22);
        }
        .btn-primary:hover { opacity: .9; transform: translateY(-1px); box-shadow: 0 4px 16px rgba(99,102,241,.3); }
        .btn-secondary { background: #eef0fb; color: var(--text); border: 1px solid var(--border); }
        .btn-secondary:hover { background: #e2e5f7; }
        .btn-danger { background: #fff1f5; color: #e11d72; border: 1px solid #fca5c0; }
        .btn-danger:hover { background: #ffe4ef; }
        .btn-sm { padding: .32rem .8rem; font-size: .78rem; }

        /* ── CARD ── */
        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        /* ── FORM ── */
        label {
            display: block; font-size: .78rem; font-weight: 600;
            color: var(--muted); margin-bottom: .4rem;
            letter-spacing: .05em; text-transform: uppercase;
        }
        input[type=text], input[type=email], input[type=password], textarea, select {
            width: 100%; background: #f8f9fe;
            border: 1.5px solid var(--border); border-radius: 9px;
            color: var(--text); font-family: var(--font); font-size: .9375rem;
            padding: .65rem 1rem; outline: none;
            transition: border-color .2s, box-shadow .2s;
        }
        input:focus, textarea:focus, select:focus {
            border-color: var(--accent);
            background: #fff;
            box-shadow: 0 0 0 3px rgba(99,102,241,.12);
        }
        .form-group { margin-bottom: 1.25rem; }
        .invalid-feedback { color: var(--accent2); font-size: .8rem; margin-top: .35rem; }
        input.is-invalid, textarea.is-invalid { border-color: var(--accent2); }
    </style>
    @stack('styles')
</head>
<body>

<nav>
    <a class="nav-brand" href="{{ route('tasks.index') }}">TaskFlow</a>
    <div class="nav-links">
        @auth
            <a href="{{ route('tasks.create') }}" class="btn-nav-primary">+ Tambah</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Keluar</button>
            </form>
        @else
            <a href="{{ route('login') }}">Masuk</a>
            <a href="{{ route('register') }}" class="btn-nav-primary">Daftar</a>
        @endauth
    </div>
</nav>

<main>
    @if(session('success'))
        <div class="flash flash-success">✓ {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="flash flash-error">✕ {{ session('error') }}</div>
    @endif

    @yield('content')
</main>

@stack('scripts')
</body>
</html>