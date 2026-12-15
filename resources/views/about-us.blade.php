@extends('viewParts.layout')

@section('title')
    About Us
@endsection

@section('content')
    <main class="container my-5 flex-grow-1 text-light">
        <div class="p-4 p-md-5 mb-5 rounded-3 border movie-card">
            <h1 class="display-6 fw-bold mb-3"><i class="bi bi-film me-1"></i> About MovieShelf</h1>
            <p class="lead mb-2">
                MovieShelf is a movie browsing app built with <strong>Laravel 12</strong> and <strong>Livewire 4</strong>.
                Search any movie, see its details, save it to your <em>Watch later</em> list and discuss it with others.
            </p>
            <p class="text-secondary mb-0">
                Movie data comes live from <strong>The Movie Database (TMDB) API</strong>. The app shows practical use of
                Livewire components, Laravel Breeze (Volt) authentication, the HTTP client, a service class,
                cookies, Eloquent models and migrations.
            </p>
        </div>

        <h2 class="h4 mb-3">What can you do here?</h2>
        <div class="row g-3 mb-5">
            <div class="col-md-6 col-lg-4">
                <div class="card movie-card h-100 text-light">
                    <div class="card-body">
                        <h3 class="h6 card-title"><i class="bi bi-search"></i> Search</h3>
                        <ul class="small mb-0">
                            <li>Search movies by title (2–100 characters).</li>
                            <li>Results show poster, short description and rating.</li>
                            <li>Your last search is remembered for 60 minutes (cookie).</li>
                            <li>Clicking the logo resets the search.</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card movie-card h-100 text-light">
                    <div class="card-body">
                        <h3 class="h6 card-title"><i class="bi bi-info-circle"></i> Movie details</h3>
                        <ul class="small mb-0">
                            <li>Poster, tagline, year and runtime.</li>
                            <li>Genres, rating and number of votes.</li>
                            <li>Full movie overview.</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card movie-card h-100 text-light">
                    <div class="card-body">
                        <h3 class="h6 card-title"><i class="bi bi-bookmark"></i> Watch later</h3>
                        <ul class="small mb-0">
                            <li>Add or remove a movie with one click.</li>
                            <li>See all saved movies on one page.</li>
                            <li>Remove movies directly from the list.</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card movie-card h-100 text-light">
                    <div class="card-body">
                        <h3 class="h6 card-title"><i class="bi bi-chat-dots"></i> Comments</h3>
                        <ul class="small mb-0">
                            <li>Read comments on every movie.</li>
                            <li>Write a comment (up to 1000 characters).</li>
                            <li>Delete your own comments.</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card movie-card h-100 text-light">
                    <div class="card-body">
                        <h3 class="h6 card-title"><i class="bi bi-person-check"></i> Account</h3>
                        <ul class="small mb-0">
                            <li>Register and log in (Laravel Breeze + Volt).</li>
                            <li>Reset a forgotten password.</li>
                            <li>Edit name, email and password.</li>
                            <li>Delete your own account.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <h2 class="h4 mb-3"><i class="bi bi-people"></i> Guest vs. logged-in user</h2>
        <div class="table-responsive mb-5">
            <table class="table table-dark table-bordered table-hover align-middle text-center">
                <thead>
                <tr>
                    <th class="text-start">Action</th>
                    <th>Guest</th>
                    <th>Logged in</th>
                </tr>
                </thead>
                <tbody>
                @php
                    $yes = '<i class="bi bi-check-circle-fill text-success"></i>';
                    $no  = '<i class="bi bi-x-circle-fill text-danger"></i>';
                    $own = '<span class="badge text-bg-warning">own only</span>';
                    $permissions = [
                        ['Search movies', $yes, $yes],
                        ['View movie details', $yes, $yes],
                        ['Read comments', $yes, $yes],
                        ['Add / remove Watch later', $no, $yes],
                        ['View Watch later list', $no, $yes],
                        ['Write comments', $no, $yes],
                        ['Delete comments', $no, $own],
                        ['Edit profile / delete account', $no, $own],
                    ];
                @endphp
                @foreach ($permissions as $row)
                    <tr>
                        <td class="text-start">{{ $row[0] }}</td>
                        <td>{!! $row[1] !!}</td>
                        <td>{!! $row[2] !!}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            <p class="text-secondary small">If a guest tries a protected action, they are redirected to the login page.</p>
        </div>

        <h2 class="h4 mb-3"><i class="bi bi-gear-wide-connected"></i> How it works under the hood</h2>
        <div class="mb-3">
            <span class="badge text-bg-dark">Laravel 12</span>
            <span class="badge text-bg-dark">PHP 8.2</span>
            <span class="badge text-bg-danger">Livewire 4</span>
            <span class="badge text-bg-dark">Volt</span>
            <span class="badge text-bg-dark">Laravel Breeze</span>
            <span class="badge text-bg-dark">MySQL</span>
            <span class="badge text-bg-info">TMDB API</span>
            <span class="badge text-bg-primary">Bootstrap 5</span>
        </div>

        <div class="accordion" id="techAccordion">
            <div class="accordion-item">
                <h3 class="accordion-header">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#techLivewire">
                        <i class="bi bi-lightning-charge me-2"></i> Livewire components
                    </button>
                </h3>
                <div id="techLivewire" class="accordion-collapse collapse show" data-bs-parent="#techAccordion">
                    <div class="accordion-body">
                        <p>Pages are built from single-file Livewire components, so actions run without a full page reload:</p>
                        <ul class="mb-0">
                            <li><code>movie-search</code> &ndash; search form with validation and a loading state (<code>wire:loading</code>).</li>
                            <li><code>detail-movie</code> &ndash; movie details, Watch later toggle and comments.</li>
                            <li><code>watch-later</code> &ndash; list of saved movies with remove button.</li>
                            <li>Used directives: <code>wire:submit</code>, <code>wire:model</code>, <code>wire:click</code>,
                                <code>wire:confirm</code>, <code>wire:key</code>.</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h3 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#techTmdb">
                        <i class="bi bi-cloud-download me-2"></i> TMDB API &amp; service class
                    </button>
                </h3>
                <div id="techTmdb" class="accordion-collapse collapse" data-bs-parent="#techAccordion">
                    <div class="accordion-body">
                        <p><code>TmdbMovieService</code> uses Laravel's <code>Http</code> client and is injected into components:</p>
                        <ul class="mb-0">
                            <li><code>getMovies($query)</code> &ndash; calls <code>/3/search/movie</code>.</li>
                            <li><code>getMovieById($id)</code> &ndash; calls <code>/3/movie/{id}</code>.</li>
                            <li>API URL and key are stored in <code>.env</code>.</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h3 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#techCookies">
                        <i class="bi bi-cookie me-2"></i> Cookies
                    </button>
                </h3>
                <div id="techCookies" class="accordion-collapse collapse" data-bs-parent="#techAccordion">
                    <div class="accordion-body mb-0">
                        After a successful search the query is saved with <code>Cookie::queue('query', ..., 60)</code>.
                        When you come back to the home page, <code>mount()</code> reads the cookie and shows the same
                        results again. Clicking the logo sends <code>?reset=1</code>, which removes the cookie
                        with <code>Cookie::forget('query')</code>.
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h3 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#techAuth">
                        <i class="bi bi-shield-lock me-2"></i> Authentication
                    </button>
                </h3>
                <div id="techAuth" class="accordion-collapse collapse" data-bs-parent="#techAccordion">
                    <div class="accordion-body">
                        <ul class="mb-0">
                            <li>Laravel Breeze with <strong>Volt</strong> pages: register, login, forgot/reset password, email verification.</li>
                            <li><code>auth</code> middleware protects the profile page and logout.</li>
                            <li>Components check <code>Auth::check()</code> and redirect guests to login.</li>
                            <li>Sessions are stored in the database (<code>SESSION_DRIVER=database</code>).</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h3 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#techDb">
                        <i class="bi bi-diagram-3 me-2"></i> Database &amp; Eloquent
                    </button>
                </h3>
                <div id="techDb" class="accordion-collapse collapse" data-bs-parent="#techAccordion">
                    <div class="accordion-body">
                        <p>Tables: <code>users</code>, <code>watch_later</code>, <code>comments</code> (created with migrations).</p>
                        <ul class="mb-0">
                            <li><code>WatchLater</code> &ndash; stores <code>user_id</code> and TMDB <code>movie_id</code>;
                                <code>firstOrCreate()</code> prevents duplicates.</li>
                            <li><code>Comment</code> &ndash; <code>belongsTo</code> User, linked to a movie by <code>movie_id</code>.</li>
                            <li>Movies themselves are not stored &ndash; only their TMDB IDs.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
