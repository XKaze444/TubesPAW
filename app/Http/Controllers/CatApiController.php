<?php

namespace App\Http\Controllers;

use App\Services\CatApiService;
use Illuminate\Support\Facades\Cache;

class CatApiController extends Controller
{
    public function index(CatApiService $cat)
    {
        $images = Cache::remember('cat_images', 600, fn () => $cat->randomImages(6));
        $breeds = Cache::remember('cat_breeds', 3600, fn () => $cat->breeds(12));

        return view('pengguna.cat-api.index', compact('images', 'breeds'));
    }

    public function breed(string $id, CatApiService $cat)
    {
        $images = $cat->imagesByBreed($id, 6);

        return view('pengguna.cat-api.breed', compact('images'));
    }
}