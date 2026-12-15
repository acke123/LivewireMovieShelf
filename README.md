# 🎬 MovieShelf

MovieShelf is a movie browsing app built with **Laravel 12** and **Livewire 4**.
Search movies, view details, save them to your *Watch later* list and leave comments.
Movie data comes from **The Movie Database (TMDB) API**.

## Features

- Search movies by title (your last search is remembered in a cookie for 60 min)
- Movie details: poster, tagline, genres, runtime, rating, overview
- Watch later list (add / remove), only for logged-in users
- Comments: read (everyone), write and delete your own (logged-in users)
- Authentication with Laravel Breeze (Volt): register, login, password reset, profile edit, account delete

## Tech stack

- PHP 8.2+, Laravel 12
- Livewire 4 + Volt
- MySQL
- Bootstrap 5 + Bootstrap Icons (CDN)
- Tailwind + Vite (Breeze auth pages)
- TMDB API

## Requirements

- PHP >= 8.2 (with `pdo_mysql`, `mbstring`, `openssl`, `curl` extensions)
- Composer
- Node.js >= 18 and npm
- MySQL server
- A free TMDB API key: https://www.themoviedb.org/settings/api

## Installation

### 1. Clone the repository

```bash
git clone https://github.com/acke123/LivewireMovieShelf.git
cd LivewireMovieShelf
```

### 2. Install dependencies

```bash
composer install
npm install
```

### 3. Create the `.env` file

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Configure the database

Create an empty MySQL database (e.g. `movieshelf`), then edit `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=movieshelf
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Add the TMDB API settings

Add these lines to `.env`:

```env
GET_MOVIES=https://api.themoviedb.org
TMDB_API_KEY=your_tmdb_api_key_here
```

### 6. Run migrations

```bash
php artisan migrate
```

This creates the `users`, `sessions`, `cache`, `jobs`, `watch_later` and `comments` tables.

### 7. Build front-end assets

```bash
npm run build
```

### 8. Start the app

```bash
php artisan serve
```

Open http://127.0.0.1:8000 in your browser.

> During development you can run `npm run dev` in a second terminal instead of `npm run build`.

## Usage

| Action | Guest | Logged in |
|---|:---:|:---:|
| Search movies | ✅ | ✅ |
| View movie details | ✅ | ✅ |
| Read comments | ✅ | ✅ |
| Add / remove Watch later | ❌ | ✅ |
| View Watch later list | ❌ | ✅ |
| Write comments | ❌ | ✅ |
| Delete comments | ❌ | own only |
| Edit profile / delete account | ❌ | own only |

Guests who try a protected action are redirected to the login page.

## Project structure (main files)

```
app/Services/TmdbMovieService.php                  # TMDB API calls (search, movie by id)
app/Models/WatchLater.php, Comment.php, User.php   # Eloquent models
resources/views/components/⚡movie-search.blade.php # Livewire search component
resources/views/components/⚡detail-movie.blade.php # Livewire movie details + comments
resources/views/components/⚡watch-later.blade.php  # Livewire watch later list
resources/views/viewParts/                         # layout, navbar, footer
routes/web.php                                     # app routes
routes/auth.php                                    # Breeze/Volt auth routes
```

## Troubleshooting

- **No search results / error**: check `GET_MOVIES` and `TMDB_API_KEY` in `.env`, then run `php artisan config:clear`.
- **`Vite manifest not found`**: run `npm run build`.
- **Database errors**: make sure the database exists and the `.env` credentials are correct, then run `php artisan migrate`.

## License

This project is made for learning purposes.
