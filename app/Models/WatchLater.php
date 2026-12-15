<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WatchLater extends Model
{
    protected $table = 'watch_later';
    protected $fillable = ['user_id', 'movie_id'];
}
