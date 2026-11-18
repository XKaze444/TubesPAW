@use('App\Enums\PaymentStatus')

@if ($ticket->payment_status === PaymentStatus::Dibayar)
    <span class="todo-pay todo-pay-paid">
        <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
            <path fill-rule="evenodd" clip-rule="evenodd"
                  d="M16.7 5.3a1 1 0 0 1 0 1.4l-7.5 7.5a1 1 0 0 1-1.4 0L3.3 9.7a1 1 0 1 1 1.4-1.4l3.8 3.8 6.8-6.8a1 1 0 0 1 1.4 0Z"/>
        </svg>
        Dibayar
    </span>
@else
    <span class="todo-pay">{{ $ticket->payment_status->label() }}</span>
@endif