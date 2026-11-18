
@use('App\Enums\TicketStatus')

<div class="actions">
    @if (! in_array($ticket->status, [
        TicketStatus::Selesai,
        TicketStatus::Ditolak,
    ], true))
        <a href="{{ route('todo.edit', $ticket) }}" class="btn">
            Edit
        </a>
    @endif

    <form method="POST"
          action="{{ route('todo.destroy', $ticket) }}"
          onsubmit="return confirm('Hapus tiket {{ $ticket->code }}?')">
        @csrf
        @method('DELETE')

        <button type="submit" class="btn btn-delete">
            Delete
        </button>
    </form>
</div>
