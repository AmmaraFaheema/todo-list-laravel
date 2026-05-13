@extends('layouts.app')
@section('title', 'Edit Tugas')

@section('content')
<div style="max-width:560px;margin:auto">
    <div style="margin-bottom:1.25rem">
        <a href="{{ route('tasks.index') }}" style="color:var(--muted);text-decoration:none;font-size:.875rem">← Kembali</a>
    </div>

    <div class="card" style="padding:2rem">
        <div style="font-family:var(--font-head);font-size:1.5rem;font-weight:800;letter-spacing:-0.5px;margin-bottom:1.75rem">
            Edit <span style="background:linear-gradient(135deg,var(--accent),var(--accent2));-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text">Tugas</span>
        </div>

        <form method="POST" action="{{ route('tasks.update', $task) }}">
            @csrf @method('PUT')

            <div class="form-group">
                <label for="title">Judul Tugas *</label>
                <input type="text" id="title" name="title"
                    value="{{ old('title', $task->title) }}"
                    class="{{ $errors->has('title') ? 'is-invalid' : '' }}">
                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label for="description">Deskripsi</label>
                <textarea id="description" name="description" rows="3"
                    class="{{ $errors->has('description') ? 'is-invalid' : '' }}">{{ old('description', $task->description) }}</textarea>
                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label>Prioritas</label>
                <div style="display:flex;gap:.6rem">
                    @foreach(['low'=>'Rendah','medium'=>'Sedang','high'=>'Tinggi'] as $val => $label)
                    <label style="flex:1;text-align:center;padding:.55rem;border-radius:9px;
                        border:1px solid {{ old('priority',$task->priority)===$val ? 'var(--accent)' : 'var(--border)' }};
                        cursor:pointer;font-size:.85rem;font-weight:500;transition:all .2s;
                        text-transform:uppercase;letter-spacing:.04em;
                        background:{{ old('priority',$task->priority)===$val ? 'rgba(124,106,255,.12)' : 'transparent' }};
                        color:{{ $val==='low' ? 'var(--green)' : ($val==='high' ? 'var(--accent2)' : 'var(--accent)') }}">
                        <input type="radio" name="priority" value="{{ $val }}"
                            {{ old('priority',$task->priority)===$val ? 'checked' : '' }}
                            style="display:none">
                        {{ $label }}
                    </label>
                    @endforeach
                </div>
            </div>

            <div class="form-group">
                <label>Status</label>
                <div style="display:flex;gap:.6rem">
                    @foreach([0=>'Belum Selesai', 1=>'Selesai'] as $val => $label)
                    <label style="flex:1;text-align:center;padding:.55rem;border-radius:9px;
                        border:1px solid {{ old('is_completed',(int)$task->is_completed)===$val ? 'var(--green)' : 'var(--border)' }};
                        cursor:pointer;font-size:.85rem;font-weight:500;
                        background:{{ old('is_completed',(int)$task->is_completed)===$val ? 'rgba(56,232,160,.1)' : 'transparent' }};
                        color:{{ old('is_completed',(int)$task->is_completed)===$val ? 'var(--green)' : 'var(--muted)' }}">
                        <input type="radio" name="is_completed" value="{{ $val }}"
                            {{ old('is_completed',(int)$task->is_completed)===$val ? 'checked' : '' }}
                            style="display:none">
                        {{ $label }}
                    </label>
                    @endforeach
                </div>
            </div>

            <div style="display:flex;gap:.75rem;margin-top:1.75rem">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('input[type="radio"]').forEach(radio => {
    radio.addEventListener('change', () => {
        const name = radio.name;
        document.querySelectorAll(`input[name="${name}"]`).forEach(r => {
            const lbl = r.parentElement;
            const isStatus = name === 'is_completed';
            if (r.checked) {
                lbl.style.borderColor = isStatus ? 'var(--green)' : 'var(--accent)';
                lbl.style.background  = isStatus ? 'rgba(56,232,160,.1)' : 'rgba(124,106,255,.12)';
                lbl.style.color       = isStatus ? 'var(--green)' : (r.value==='high' ? 'var(--accent2)' : r.value==='low' ? 'var(--green)' : 'var(--accent)');
            } else {
                lbl.style.borderColor = 'var(--border)';
                lbl.style.background  = 'transparent';
                lbl.style.color       = isStatus ? 'var(--muted)' : (r.value==='high' ? 'var(--accent2)' : r.value==='low' ? 'var(--green)' : 'var(--accent)');
            }
        });
    });
});
</script>
@endpush