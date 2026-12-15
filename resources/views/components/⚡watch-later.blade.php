<?php

use App\Models\WatchLater;
use App\Services\TmdbMovieService;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

new class extends Component {

    public array $movies = [];

    public function mount(TmdbMovieService $tmdb)
    {
        $this->loadMovies();
    }

    public function loadMovies()
    {
        $tmdb = app(TmdbMovieService::class);

        $this->movies = [];

        $movieIds = WatchLater::where('user_id', Auth::id())->pluck('movie_id');

        foreach ($movieIds as $movieId) {
            $this->movies[] = $tmdb->getMovieById($movieId);
        }
    }

    public function removeFromWatchLater(int $id)
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        WatchLater::where('user_id', Auth::id())
            ->where('movie_id', $id)
            ->delete();

        $this->loadMovies();
    }
};
?>
<div class="container py-4">
    <div class="row g-4 mt-1">
        @foreach($movies as $movie)
            <div class="col-6 col-md-4 col-lg-3" wire:key="movie-{{ $movie['id'] }}">
                <div class="card movie-card h-100">
                    @if(!empty($movie['poster_path']))
                        <img src="https://image.tmdb.org/t/p/w342{{ $movie['poster_path'] }}"
                             alt="{{ $movie['title'] }}">
                    @endif

                    <div class="card-body">
                        <h6 class="card-title text-light">{{ $movie['title'] }}</h6>
                        <p class="card-text text-secondary small">
                            {{ \Illuminate\Support\Str::limit($movie['overview'] ?: 'No description.', 100) }}
                        </p>
                        <span class="text-warning">
                            <i class="bi bi-star-fill"></i> {{ number_format($movie['vote_average'], 1) }}
                        </span>
                    </div>

                    <div class="card-footer bg-transparent border-0 d-flex gap-2 pt-0 pb-3 px-3">
                        <a href="{{ route('detailMovie', ['id' => $movie['id']]) }}"
                           class="btn btn-accent btn-sm flex-fill">
                            <i class="bi bi-info-circle"></i> Details
                        </a>
                        <button class="btn btn-outline-danger btn-sm"
                                wire:click="removeFromWatchLater({{ $movie['id'] }})"
                                title="Remove from watch later">
                            <i class="bi bi-bookmark-x"></i>
                        </button>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
