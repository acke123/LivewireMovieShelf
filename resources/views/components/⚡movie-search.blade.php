<?php

use App\Services\TmdbMovieService;
use Livewire\Component;
use Illuminate\Support\Facades\Cookie;

new class extends Component
{
    public string $query = '';
    public array $results = [];
    public bool $searched = false;
    public ?string $error = null;

    public function mount()
    {
        $cookieQuery = request()->cookie('query');
        if ($cookieQuery) {
            $this->query = $cookieQuery;
            $tmdb = app(TmdbMovieService::class);
            $this->results = $tmdb->getMovies($this->query);
            $this->searched = true;
        }
    }

    public function search(TmdbMovieService $tmdb): void
    {
        $this->validate(['query' => 'required|min:2|max:100']);
        $this->error = null;
        try {
            $this->results = $tmdb->getMovies($this->query);
            $this->searched = true;
            Cookie::queue('query', $this->query, 60);
        } catch (\Throwable $e) {
            $this->results = [];
            $this->error = 'Search failed, please try again.';
        }
    }
};
?>

<div class="container py-4">
    <form wire:submit="search" class="input-group mb-2">
        <input type="text" wire:model="query" class="form-control" placeholder="Search movies...">
        <button type="submit" class="btn btn-accent">
            <span wire:loading.remove wire:target="search"><i class="bi bi-search"></i> Search</span>
            <span style="color: white" wire:loading wire:target="search">Searching...</span>
        </button>
    </form>

    @error('query') <div class="text-danger small mb-3">{{ $message }}</div> @enderror
    @if($error) <div class="alert alert-danger">{{ $error }}</div> @endif

    @if($searched && count($results) === 0)
        <p class="text-secondary mt-3">No results found.</p>
    @endif

    <div class="row g-4 mt-1">
        @foreach($results as $movie)
            <div class="col-6 col-md-4 col-lg-3" wire:key="movie-{{ $movie['id'] }}">
                <div class="card movie-card h-100">
                    @if(!empty($movie['poster_path']))
                        <img src="https://image.tmdb.org/t/p/w342{{ $movie['poster_path'] }}" alt="{{ $movie['title'] }}">
                    @endif
                    <div class="card-body">
                        <h6 class="card-title">
                            <a href="{{ route('detailMovie', ['id' => $movie['id']]) }}"
                               class="text-decoration-none text-light stretched-link">
                                {{ $movie['title'] }}
                            </a>
                        </h6>
                        <p class="card-text text-secondary small">{{ $movie['overview'] ?: 'No description.' }}</p>
                        <span class="text-warning">
                    <i class="bi bi-star-fill"></i> {{ number_format($movie['vote_average'], 1) }}
                </span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
