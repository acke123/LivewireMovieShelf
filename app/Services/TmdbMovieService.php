<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class TmdbMovieService
{
    public function getMovies(string $query): array
    {
        $response = Http::get(env('GET_MOVIES'). '/3/search/movie',
        [
            'api_key' => env('TMDB_API_KEY'),
            'query' => $query,
            'include_adult' => true,
            'language' => 'en-US',
        ]);
        return $response->json('results', []);
    }

    public function getMovieById(int $movieId): array
    {
        $response = Http::get(env('GET_MOVIES') . '/3/movie/' . $movieId,
        [
            'api_key' => env('TMDB_API_KEY'),
            'language' => 'en-US',
        ]);
        return $response->json();
    }
}
