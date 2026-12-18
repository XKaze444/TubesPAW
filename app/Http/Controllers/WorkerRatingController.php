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

        // Statistik rating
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

        // Daftar ulasan yang diterima pekerja
        $reviews = (clone $query)
            ->with(['user', 'ticket.service'])
            ->latest()
            ->paginate(10);

        return view('pekerja.ratings.index', compact(
            'reviews',
            'totalReviews',
            'averageRating',
            'distribution',
            'fiveStarPercentage'
        ));
    }
}