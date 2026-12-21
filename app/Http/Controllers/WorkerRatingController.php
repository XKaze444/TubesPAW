<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;

class WorkerRatingController extends Controller
{
    public function index(Request $request)
    {
        $workerId = $request->user()->id;

        $query = Review::where('worker_id', $workerId);

        // Statistik rating keseluruhan
        $totalReviews = (clone $query)->count();

        $averageRating = round(
            (float) (clone $query)->avg('rating'),
            1
        );

        $ratingCounts = (clone $query)
            ->selectRaw('rating, COUNT(*) as total')
            ->groupBy('rating')
            ->pluck('total', 'rating');

        // Distribusi bintang 1 sampai 5
        $distribution = [];

        for ($star = 5; $star >= 1; $star--) {
            $count = (int) ($ratingCounts[$star] ?? 0);

            $distribution[$star] = [
                'count' => $count,
                'percentage' => $totalReviews > 0
                    ? round(($count / $totalReviews) * 100)
                    : 0,
            ];
        }

        $fiveStarPercentage = $distribution[5]['percentage'];

        // Validasi filter
        $filters = $request->validate([
            'rating' => ['nullable', 'integer', 'between:1,5'],
            'service_type' => ['nullable', 'in:grooming,penitipan'],
            'sort' => ['nullable', 'in:latest,oldest'],
        ]);

        $reviewQuery = (clone $query)
            ->with(['user', 'ticket.service']);

        // Filter berdasarkan rating
        if (!empty($filters['rating'])) {
            $reviewQuery->where('rating', $filters['rating']);
        }

        // Filter berdasarkan jenis layanan
        if (!empty($filters['service_type'])) {
            $reviewQuery->whereHas('ticket', function ($ticketQuery) use ($filters) {
                $ticketQuery->where(
                    'type',
                    $filters['service_type']
                );
            });
        }

        // Sorting tanggal
        $sort = $filters['sort'] ?? 'latest';

        $reviews = $reviewQuery
            ->orderBy(
                'created_at',
                $sort === 'oldest' ? 'asc' : 'desc'
            )
            ->orderBy(
                'id',
                $sort === 'oldest' ? 'asc' : 'desc'
            )
            ->paginate(10)
            ->withQueryString();

        return view('pekerja.ratings.index', compact(
            'reviews',
            'totalReviews',
            'averageRating',
            'distribution',
            'fiveStarPercentage',
            'filters',
            'sort'
        ));
    }
}
