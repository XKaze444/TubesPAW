@extends('layouts.app')

@section('title', 'Edit Tiket')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/wash.css') }}">
    <style>
        .form-group[hidden] { display: none; }
        .form-group select {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: white;
            color: var(--ink);
            font: inherit;
        }
        .todo-edit-info { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px 24px; margin: 0 0 28px; }
        .todo-edit-info dt { color: #64748b; font-size: 0.85rem; }
        .todo-edit-info dd { margin: 2px 0 0; font-weight: 700; overflow-wrap: anywhere; }
        @media (max-width: 600px) { .todo-edit-info { grid-template-columns: 1fr; } }
    </style>
@endpush

@section('content')
@php
    $currentStatus = old('status', $ticket->status->value);
    $currentWorker = old('worker_id', $ticket->worker_id);
@endphp

<div class="page">
    <div class="section-head">
        <h2>Edit Tiket {{ $ticket->code }}</h2>
    </div>

    @if ($errors->any())
        <div class="notice role-error" role="alert">{{ $errors->first() }}</div>
    @endif

    <div class="role-form-card">
        <dl class="todo-edit-info">
            <div>
                <dt>Pemilik</dt>
                <dd>{{ $ticket->user->name ?? '-' }}</dd>
            </div>
            <div>
                <dt>Kucing</dt>
                <dd>{{ $ticket->cat->name ?? '-' }}</dd>
            </div>
            <div>
                <dt>Layanan</dt>
                <dd>{{ $ticket->service->name ?? '-' }}</dd>
            </div>
            <div>
                <dt>Status saat ini</dt>
                <dd>{{ $ticket->status->name }}</dd>
            </div>
        </dl>

        <form action="{{ route('todo.update', $ticket) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="status">Status</label>
                <select name="status" id="status" required>
                    @foreach ($statuses as $s)
                        <option value="{{ $s->value }}" @selected($currentStatus === $s->value)>
                            {{ $s->name }}
                        </option>
                    @endforeach
                </select>
                @error('status') <small class="form-error">{{ $message }}</small> @enderror
            </div>

            <div class="form-group" id="workerGroup">
                <label for="worker_id">Pekerja</label>
                <select name="worker_id" id="worker_id">
                    <option value="">Belum ditugaskan</option>
                    @foreach ($workers as $w)
                        <option value="{{ $w->id }}" @selected((string) $currentWorker === (string) $w->id)>
                            {{ $w->name }}
                        </option>
                    @endforeach
                </select>
                <small>Wajib diisi untuk status Diambil, Dikerjakan, dan Selesai.</small>
                @error('worker_id') <small class="form-error">{{ $message }}</small> @enderror
            </div>

            <div class="form-group" id="rejectGroup" hidden>
                <label for="rejection_reason">Alasan Penolakan</label>
                <textarea name="rejection_reason" id="rejection_reason" rows="3">{{ old('rejection_reason', $ticket->rejection_reason) }}</textarea>
                @error('rejection_reason') <small class="form-error">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label for="notes">Catatan</label>
                <textarea name="notes" id="notes" rows="4">{{ old('notes', $ticket->notes) }}</textarea>
                @error('notes') <small class="form-error">{{ $message }}</small> @enderror
            </div>

            <div class="form-actions">
                <a href="{{ route('todo.index') }}" class="role-btn btn-cancel">Batal</a>
                <button type="submit" class="role-btn btn-edit">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const status = document.getElementById('status');
    const rejectGroup = document.getElementById('rejectGroup');
    const workerGroup = document.getElementById('workerGroup');

    const sync = () => {
        rejectGroup.hidden = status.value !== 'ditolak';
        workerGroup.hidden = status.value === 'menunggu';
    };

    status.addEventListener('change', sync);
    sync();
});
</script>
@endpush