<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Wash;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    private const RANGES = [
        'today' => 'Hari ini',
        'month' => 'Bulan ini',
        'year' => 'Tahun ini',
    ];

    public function index(Request $request)
    {
        $range = $request->string('range')->toString();
        if (! isset(self::RANGES[$range])) {
            $range = 'month';
        }

        $user = $request->user();
        $isStaff = $user->hasRole(User::ROLE_ADMIN, User::ROLE_PEKERJA);

        // Pengguna hanya melihat cucian miliknya, admin dan pekerja melihat semua.
        $base = Wash::query();
        if (! $isStaff) {
            $base->where('user_id', $user->id);
        }

        $start = match ($range) {
            'today' => now()->startOfDay(),
            'month' => now()->startOfMonth(),
            'year' => now()->startOfYear(),
        };

        $counts = (clone $base)
            ->where('created_at', '>=', $start)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $tickets = (clone $base)->with('user')->latest()->limit(8)->get();

        return view('dashboard', [
            'range' => $range,
            'ranges' => self::RANGES,
            'labels' => Wash::labels(),
            'counts' => $counts,
            'total' => $counts->sum(),
            'tickets' => $tickets,
            'isStaff' => $isStaff,
        ]);
    }
}