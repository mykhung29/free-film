<?php


namespace App\Models;


use Illuminate\Database\Eloquent\Model;


class Episode extends Model
{
    protected $table = 'free_episodes';
    protected $fillable = ['movie_slug', 'episode_slug', 'name', 'number', 'link_embed', 'link_m3u8'];


    public function getRouteKeyName(): string
    {
        return 'slug';
    }


    public function movie()
    {
        return $this->belongsTo(Movie::class);
    }
}
