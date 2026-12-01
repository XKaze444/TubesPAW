<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class CatApiService
{
    protected function client()
    {
        return Http::baseUrl(config('services.catapi.url'))
            ->withHeaders(['x-api-key' => config('services.catapi.key')])
            ->timeout(10);
    }

    // Gambar kucing random
    public function randomImages(int $limit = 6)
    {
        return $this->client()
            ->get('/images/search', [
                'limit' => $limit,
                'size' => 'med',
                'mime_types' => 'jpg,png',
            ])
            ->throw()
            ->json();
    }

    // Daftar breed
    public function breeds(int $limit = 12, int $page = 0)
    {
        return $this->client()
            ->get('/breeds', ['limit' => $limit, 'page' => $page])
            ->throw()
            ->json();
    }

    // Gambar berdasarkan breed
    public function imagesByBreed(string $breedId, int $limit = 5)
    {
        return $this->client()
            ->get('/images/search', [
                'breed_ids' => $breedId,
                'limit' => $limit,
            ])
            ->throw()
            ->json();
    }
}