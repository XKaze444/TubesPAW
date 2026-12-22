<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $user   = $request->user();
        $filter = $request->query('filter') === 'unread' ? 'unread' : 'all';

        $notifications = ($filter === 'unread' ? $user->unreadNotifications() : $user->notifications())
            ->simplePaginate(15)
            ->withQueryString();

        return view('notifications.index', [
            'notifications' => $notifications,
            'filter'        => $filter,
            'unreadCount'   => $user->unreadNotifications()->count(),
        ]);
    }

    // Klik notifikasi: tandai dibaca, lalu ke detail tiket sesuai role
    public function open(Request $request, string $id)
    {
        $user         = $request->user();
        $notification = $user->notifications()->findOrFail($id); // milik orang lain -> 404

        $notification->markAsRead();

        $ticket = Ticket::find($notification->data['ticket_id'] ?? null); // soft-deleted -> null

        // Notifikasi lama dari tiket yang belum dibayar tidak boleh membuka halaman staff
        if (! $ticket || ($user->hasAnyRole(['admin', 'pekerja']) && ! $ticket->sudahMasuk())) {
            return redirect()->route('notifications.index')
                ->with('error', 'Tiket ini sudah tidak tersedia.');
        }

        return redirect()->to(
            $user->hasAnyRole(['admin', 'pekerja'])
                ? route('todo.show', $ticket)
                : route('pengguna.tickets.show', $ticket)
        );
    }

    public function read(Request $request, string $id)
    {
        $request->user()->notifications()->findOrFail($id)->markAsRead();

        return back();
    }

    public function readAll(Request $request)
    {
        $request->user()->unreadNotifications->markAsRead();

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }

    public function latest(Request $request)
{
    $user = $request->user();

    return response()->json([
        'unread_count' => $user->unreadNotifications()->count(),
        'items' => $user->notifications()->limit(5)->get()->map(fn ($n) => [
            'title'  => $n->data['title'] ?? 'Notifikasi',
            'time'   => $n->created_at->locale('id')->diffForHumans(),
            'unread' => is_null($n->read_at),
            'url'    => route('notifications.open', $n->id),
        ]),
    ]);
}
}