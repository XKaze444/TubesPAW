@use('App\Enums\TicketStatus')

@php
    // Tiket yang baru diambil (dijemput) harus Dikerjakan dulu sebelum bisa Selesai
    $isDiambil = $ticket->status === TicketStatus::Diambil;
    $canFinish = ! $isDiambil
        && (! $ticket->isPenitipan() || $ticket->check_out_date->lte(today()));
@endphp

<form method="POST" action="{{ route('todo.status', $ticket) }}" class="todo-status-form">
    @csrf
    @method('PATCH')

    <select name="status" class="todo-select" aria-label="Ubah status tiket">
        <option value="{{ TicketStatus::Dikerjakan->value }}" selected>
            {{ $isDiambil ? 'Mulai dikerjakan (kucing sudah tiba)' : 'Dikerjakan' }}
        </option>
        @if ($canFinish)
            <option value="{{ TicketStatus::Selesai->value }}">Selesai</option>
        @endif
        <option value="{{ TicketStatus::Ditolak->value }}">Batalkan tiket</option>
    </select>

    <input type="text" name="rejection_reason" class="todo-input"
           placeholder="Alasan pembatalan" maxlength="500" hidden>

    <button type="submit" class="todo-btn todo-btn-primary">Simpan</button>
</form>