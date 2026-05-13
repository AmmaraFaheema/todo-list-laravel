@extends('layouts.app')
@section('title', 'Tambah Tugas')

@push('styles')
<style>
    .form-card {
        background: #fff; border: 1.5px solid var(--border);
        border-radius: var(--radius); padding: 2rem;
        box-shadow: var(--shadow-md);
    }
    .form-title {
        font-family: var(--font); font-size: 1.5rem; font-weight: 800;
        letter-spacing: -0.5px; margin-bottom: 1.75rem; color: var(--text);
    }
    .form-title span {
        background: linear-gradient(135deg, var(--accent), var(--accent2));
        -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .form-actions { display: flex; gap: .75rem; margin-top: 1.75rem; }
    .priority-options { display: flex; gap: .6rem; }
    .priority-option { display: none; }
    .priority-label {
        flex: 1; text-align: center; padding: .55rem;
        border-radius: 9px; border: 1px solid var(--border);
        cursor: pointer; font-size: .85rem; font-weight: 500;
        transition: all .2s; text-transform: uppercase; letter-spacing: .04em;
    }
    #p-low:checked    ~ * .lbl-low,
    #p-medium:checked ~ * .lbl-medium,
    #p-high:checked   ~ * .lbl-high { border-color: var(--accent); background: rgba(124,106,255,.12); color: var(--accent); }
    .lbl-low    { color: var(--green);   }
    .lbl-medium { color: var(--accent);  }
    .lbl-high   { color: var(--accent2); }
</style>
@endpush

@section('content')
<div style="max-width:560px;margin:auto">
    <div style="margin-bottom:1.25rem">
        <a href="{{ route('tasks.index') }}" style="color:var(--muted);text-decoration:none;font-size:.875rem">← Kembali</a>
    </div>

    <div class="form-card">
        <div class="form-title">Tambah <span>Tugas Baru</span></div>

        <form method="POST" action="{{ route('tasks.store') }}">
            @csrf

            <div class="form-group">
                <label for="title">Judul Tugas *</label>
                <input type="text" id="title" name="title"
                    value="{{ old('title') }}"
                    class="{{ $errors->has('title') ? 'is-invalid' : '' }}"
                    placeholder="Contoh: Kerjakan laporan praktikum">
                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label for="description">Deskripsi</label>
                <textarea id="description" name="description" rows="3"
                    class="{{ $errors->has('description') ? 'is-invalid' : '' }}"
                    placeholder="Detail tambahan (opsional)…">{{ old('description') }}</textarea>
                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label>Prioritas</label>
                <div style="display:flex;gap:.6rem">
                    @foreach(['low'=>'Rendah','medium'=>'Sedang','high'=>'Tinggi'] as $val => $label)
                    <label style="flex:1;text-align:center;padding:.55rem;border-radius:9px;
                        border:1px solid {{ old('priority','medium')===$val ? 'var(--accent)' : 'var(--border)' }};
                        cursor:pointer;font-size:.85rem;font-weight:500;transition:all .2s;
                        text-transform:uppercase;letter-spacing:.04em;
                        background:{{ old('priority','medium')===$val ? 'rgba(124,106,255,.12)' : 'transparent' }};
                        color:{{ $val==='low' ? 'var(--green)' : ($val==='high' ? 'var(--accent2)' : 'var(--accent)') }}">
                        <input type="radio" name="priority" value="{{ $val }}"
                            {{ old('priority','medium')===$val ? 'checked' : '' }}
                            style="display:none" onchange="updatePriority()">
                        {{ $label }}
                    </label>
                    @endforeach
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan Tugas</button>
                <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('input[name="priority"]').forEach(radio => {
    radio.addEventListener('change', () => {
        document.querySelectorAll('input[name="priority"]').forEach(r => {
            const lbl = r.parentElement;
            if (r.checked) {
                lbl.style.borderColor = 'var(--accent)';
                lbl.style.background  = 'rgba(124,106,255,.12)';
            } else {
                lbl.style.borderColor = 'var(--border)';
                lbl.style.background  = 'transparent';
            }
        });
    });
});
</script>
@endpush