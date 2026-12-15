<?php

namespace App\Http\Controllers;

use App\Enums\ServiceType;
use App\Enums\TicketStatus;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class HistoryController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Ticket::class);

        $search = trim($request->query('search', ''));
        $status = $request->query('status', '');
        $jenis = $request->query('jenis', '');

        $tickets = Ticket::with(['cat', 'service', 'worker', 'review'])
            ->where('user_id', auth()->id())
            ->history()

            // Filter status
            ->when(
                TicketStatus::tryFrom($status),
                fn ($query, $value) => $query->where('status', $value->value)
            )

            // Filter jenis layanan
            ->when(
                ServiceType::tryFrom($jenis),
                fn ($query, $value) => $query->where('type', $value->value)
            )

            // Search kode tiket, nama kucing, dan layanan
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('code', 'like', "%{$search}%")
                        ->orWhereHas('cat', function ($cat) use ($search) {
                            $cat->where('name', 'like', "%{$search}%");
                        })
                        ->orWhereHas('service', function ($service) use ($search) {
                            $service->where('name', 'like', "%{$search}%");
                        });
                });
            })

            ->latest('updated_at')
            ->paginate(10)
            ->withQueryString();

        return view('pengguna.history.index', compact(
            'tickets',
            'search',
            'status',
            'jenis'
        ));
    }
}