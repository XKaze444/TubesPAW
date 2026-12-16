<?php

namespace App\Notifications;

use App\Models\Ticket;
use Illuminate\Notifications\Notification;

class TicketActivity extends Notification
{
    public function __construct(
        public Ticket $ticket,
        public string $title,
        public string $message,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'ticket_id'   => $this->ticket->id,
            'ticket_code' => $this->ticket->code,
            'title'       => $this->title,
            'message'     => $this->message,
        ];
    }
}