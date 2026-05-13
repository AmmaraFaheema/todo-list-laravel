@extends('layouts.app')
@section('title', 'Daftar Tugas')

@push('styles')
<style>
    .page-header {
        display: flex; align-items: flex-end; justify-content: space-between;
        margin-bottom: 2rem;
    }
    .page-header h1 {
        font-family: var(--font-head);
        font-size: 2rem; font-weight: 800;
        letter-spacing: -1px; line-height: 1;
    }
    .page-header h1 span {
        background: linear-gradient(135deg, var(--accent), var(--accent2));
        -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .page-header p { color: var(--muted); font-size: .875rem; margin-top: .35rem; }

    .stats-row {
        display: grid; grid-template-columns: repeat(3, 1fr); gap: .85rem;
        margin-bottom: 1.75rem;
    }
    .stat-box {
        background: var(--card); border: 1px solid var(--border);
        border-radius: var(--radius); padding: 1rem 1.2rem;
        display: flex; flex-direction: column; gap: .25rem;
    }
    .stat-box .val {
        font-family: var(--font-head); font-size: 1.75rem; font-weight: 800;
        line-height: 1;
    }
    .stat-box .lbl { font-size: .75rem; color: var(--muted); font-weight: 500; letter-spacing: .04em; text-transform: uppercase; }
    .stat-box { box-shadow: var(--shadow); }
    .stat-box.green .val { color: var(--green); }
    .stat-box.purple .val { color: var(--accent); }
    .stat-box.pink .val   { color: var(--accent2); }

    .filter-bar {
        display: flex; gap: .5rem; margin-bottom: 1.25rem; flex-wrap: wrap;
    }
    .filter-btn {
        padding: .35rem .9rem; border-radius: 999px;
        font-size: .8rem; font-weight: 500; cursor: pointer;
        background: #fff; border: 1.5px solid var(--border);
        color: var(--muted); text-decoration: none; transition: all .2s;
        box-shadow: 0 1px 4px rgba(99,102,241,.06);
    }
    .filter-btn:hover, .filter-btn.active {
        background: var(--accent); border-color: var(--accent); color: #fff;
        box-shadow: 0 2px 10px rgba(99,102,241,.22);
    }

    .task-list { display: flex; flex-direction: column; gap: .6rem; }

    .task-item {
        background: #fff; border: 1.5px solid var(--border);
        border-radius: var(--radius); padding: 1rem 1.2rem;
        display: flex; align-items: center; gap: 1rem;
        box-shadow: var(--shadow);
        transition: border-color .2s, transform .15s, box-shadow .2s;
        animation: slideIn .3s ease both;
    }
    .task-item:hover { border-color: var(--accent); transform: translateX(3px); box-shadow: var(--shadow-md); }
    .task-item.done  { opacity: .65; background: #fafbff; }

    @keyframes slideIn {
        from { opacity: 0; transform: translateY(8px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .task-check form { display: inline; }
    .check-btn {
        width: 22px; height: 22px; border-radius: 6px;
        border: 2px solid var(--border); background: #f8f9fe;
        cursor: pointer; display: flex; align-items: center; justify-content: center;
        transition: all .2s; flex-shrink: 0;
    }
    .task-item.done .check-btn { background: var(--green); border-color: var(--green); }
    .check-btn svg { display: none; }
    .task-item.done .check-btn svg { display: block; }

    .task-body { flex: 1; min-width: 0; }
    .task-title {
        font-weight: 600; font-size: .9375rem;
        white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }
    .task-item.done .task-title { text-decoration: line-through; color: var(--muted); }
    .task-meta { font-size: .75rem; color: var(--muted); margin-top: .2rem; }

    .task-priority {
        font-size: .7rem; font-weight: 700; letter-spacing: .06em;
        text-transform: uppercase; padding: .2rem .65rem; border-radius: 999px;
    }
    .priority-high   { background: #fff1f5; color: #db2777; border: 1px solid #fca5c0; }
    .priority-medium { background: #eef0fb; color: var(--accent); border: 1px solid #c7d2fe; }
    .priority-low    { background: #ecfdf5; color: #059669; border: 1px solid #6ee7b7; }

    .task-actions { display: flex; gap: .4rem; flex-shrink: 0; }

    .empty-state {
        text-align: center; padding: 4rem 1rem;
        color: var(--muted);
    }
    .empty-state .icon { font-size: 3rem; margin-bottom: 1rem; }
    .empty-state h3 { font-family: var(--font); font-size: 1.25rem; color: var(--text); margin-bottom: .5rem; }

    .guest-banner {
        background: linear-gradient(135deg, rgba(99,102,241,.07), rgba(244,63,142,.05));
        border: 1.5px solid rgba(99,102,241,.18);
        border-radius: var(--radius); padding: 1.1rem 1.4rem;
        margin-bottom: 1.75rem;
        display: flex; align-items: center; justify-content: space-between; gap: 1rem;
        box-shadow: var(--shadow);
    }
    .guest-banner p { font-size: .875rem; color: var(--muted); }
    .guest-banner strong { color: var(--text); }
</style>
@endpush

@section('content')
<div class="page-header">
    <div>
        <h1><span>Daftar Tugas</span></h1>
        <p>{{ now()->translatedFormat('l, d F Y') }}</p>
    </div>
    @auth
        <a href="{{ route('tasks.create') }}" class="btn btn-primary">+ Tugas Baru</a>
    @endauth
</div>

@guest
<div class="guest-banner">
    <p><strong>Hanya melihat?</strong> Masuk untuk menambah, mengedit, dan menghapus tugas.</p>
    <div style="display:flex;gap:.5rem">
        <a href="{{ route('login') }}"    class="btn btn-secondary btn-sm">Masuk</a>
        <a href="{{ route('register') }}" class="btn btn-primary   btn-sm">Daftar</a>
    </div>
</div>
@endguest

@php
    $total     = $tasks->count();
    $done      = $tasks->where('is_completed', true)->count();
    $pending   = $total - $done;
@endphp
<div class="stats-row">
    <div class="stat-box purple"><span class="val">{{ $total }}</span><span class="lbl">Total Tugas</span></div>
    <div class="stat-box green"><span class="val">{{ $done }}</span><span class="lbl">Selesai</span></div>
    <div class="stat-box pink"><span class="val">{{ $pending }}</span><span class="lbl">Belum Selesai</span></div>
</div>

<div class="filter-bar">
    <a href="{{ route('tasks.index') }}"              class="filter-btn {{ !request('filter') ? 'active' : '' }}">Semua</a>
    <a href="{{ route('tasks.index', ['filter'=>'pending']) }}"   class="filter-btn {{ request('filter')==='pending'   ? 'active' : '' }}">Belum Selesai</a>
    <a href="{{ route('tasks.index', ['filter'=>'completed']) }}" class="filter-btn {{ request('filter')==='completed' ? 'active' : '' }}">Selesai</a>
    <a href="{{ route('tasks.index', ['filter'=>'high']) }}"      class="filter-btn {{ request('filter')==='high'      ? 'active' : '' }}">Prioritas Tinggi</a>
</div>

@if($tasks->isEmpty())
    <div class="empty-state">
        <div class="icon">📋</div>
        <h3>Belum ada tugas</h3>
        <p>@auth Klik "+ Tugas Baru" untuk mulai. @else Belum ada tugas yang ditambahkan. @endauth</p>
    </div>
@else
    <div class="task-list">
        @foreach($tasks as $task)
        <div class="task-item {{ $task->is_completed ? 'done' : '' }}">
            <div class="task-check">
                @auth
                <form method="POST" action="{{ route('tasks.toggle', $task) }}">
                    @csrf @method('PATCH')
                    <button type="submit" class="check-btn" title="Toggle selesai">
                        <svg width="12" height="12" viewBox="0 0 12 12" fill="none">
                            <path d="M2 6l3 3 5-5" stroke="#0d0f14" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </button>
                </form>
                @else
                <div class="check-btn" style="cursor:default">
                    @if($task->is_completed)
                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none">
                        <path d="M2 6l3 3 5-5" stroke="#0d0f14" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                    @endif
                </div>
                @endauth
            </div>

            <div class="task-body">
                <div class="task-title">{{ $task->title }}</div>
                @if($task->description)
                    <div class="task-meta">{{ Str::limit($task->description, 60) }}</div>
                @endif
                <div class="task-meta">Dibuat {{ $task->created_at->diffForHumans() }}</div>
            </div>

            <span class="task-priority priority-{{ $task->priority }}">{{ ucfirst($task->priority) }}</span>

            @auth
            <div class="task-actions">
                <a href="{{ route('tasks.edit', $task) }}" class="btn btn-secondary btn-sm">Edit</a>
                <form method="POST" action="{{ route('tasks.destroy', $task) }}" onsubmit="return confirm('Hapus tugas ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </div>
            @endauth
        </div>
        @endforeach
    </div>
@endif
@endsection