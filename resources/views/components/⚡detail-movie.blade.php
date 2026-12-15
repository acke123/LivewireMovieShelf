<?php

use App\Models\WatchLater;
use App\Services\TmdbMovieService;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;

new class extends Component {
    public int $id;
    public array $movie = [];
    public bool $isWatchLater = false;

    public function mount(int $id, TmdbMovieService $tmdb)
    {
        $this->id = $id;
        $this->movie = $tmdb->getMovieById($id);
        $this->isWatchLater = Auth::check() && WatchLater::where('user_id', Auth::id())
                ->where('movie_id', $id)
                ->exists();
    }

    public function addToWatchLater()
    {
        if (!Auth::check()) {
            return redirect('login');
        }

        WatchLater::firstOrCreate([
            'user_id' => Auth::id(),
            'movie_id' => $this->id
        ]);
        $this->isWatchLater = true;
    }

    public function removeFromWatchLater()
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        WatchLater::where('user_id', Auth::id())
            ->where('movie_id', $this->id)
            ->delete();

        $this->isWatchLater = false;
    }
};
?>

<main class="container my-5 flex-grow-1">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card movie-card text-light">
                <div class="row g-0">
                    <div class="col-md-4">
                        @if(!empty($movie['poster_path']))
                            <img src="https://image.tmdb.org/t/p/w500{{ $movie['poster_path'] }}"
                                 alt="{{ $movie['title'] }}" class="rounded-start">
                        @endif
                    </div>

                    <div class="col-md-8">
                        <div class="card-body p-4">
                            <h2 class="card-title mb-1">{{ $movie['title'] }}</h2>

                            @if(!empty($movie['tagline']))
                                <p class="fst-italic text-secondary">{{ $movie['tagline'] }}</p>
                            @endif

                            <p class="text-secondary small">
                                {{ substr($movie['release_date'] ?? '', 0, 4) }}
                                @if(!empty($movie['runtime']))
                                    · {{ $movie['runtime'] }} min
                                @endif
                            </p>

                            <div class="mb-3">
                                @foreach($movie['genres'] ?? [] as $genre)
                                    <span class="badge rounded-pill text-bg-secondary">{{ $genre['name'] }}</span>
                                @endforeach
                            </div>

                            <p class="mb-3">
                                <span class="text-warning fs-5">
                                    <i class="bi bi-star-fill"></i> {{ number_format($movie['vote_average'], 1) }}
                                </span>
                                <small class="text-secondary">/ 10 ({{ $movie['vote_count'] }} votes)</small>
                            </p>

                            <p style="white-space: pre-line;">{{ $movie['overview'] ?: 'No description.' }}</p>

                            <div class="d-flex gap-2 mt-4">
                                @if($isWatchLater)
                                    <button class="btn btn-outline-danger" wire:click="removeFromWatchLater">
                                        <i class="bi bi-bookmark-fill"></i> Remove from watch later
                                    </button>
                                @else
                                    <button class="btn btn-accent" wire:click="addToWatchLater">
                                        <i class="bi bi-bookmark"></i> Watch later
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <a href="{{ url()->previous() }}" class="btn btn-outline-secondary mt-3">Back</a>

            {{--            {{todo comments}}--}}
            <div class="card movie-card text-light mt-3">
                <div class="card-body">
                    <h5 class="card-title mb-3">Leave a comment</h5>
                    <form action="" method="POST">
                        <div class="mb-3">
                <textarea class="form-control" name="comment" rows="3" maxlength="1000"
                          placeholder="Write a comment..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-send"></i> Post comment
                        </button>
                    </form>
                </div>
            </div>
            <div class="card movie-card text-light mt-3">
                <div class="card-body">
                    <h5 class="card-title mb-3">Comments</h5>
                    <p class="text-secondary mb-0">No comments yet.</p>
                </div>
            </div>

        </div>
    </div>
</main>
