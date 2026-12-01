<?php

namespace App\Http\Controllers;

use App\Services\CatApiService;
use Illuminate\Support\Facades\Cache;

class ArticleController extends Controller
{
    public function index(CatApiService $cat)
    {
        $breeds = Cache::remember(
            'article_cat_breeds',
            3600,
            fn () => $cat->breeds(100)
        );

        return view('article', compact('breeds'));
    }
}