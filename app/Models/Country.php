<?php


namespace App\Models;


use Illuminate\Database\Eloquent\Model;


class Country extends Model
{
    protected $table = 'free_countries';
    protected $fillable = ['name', 'slug'];


    public function getRouteKeyName(): string
    {
        return 'slug';
    }


    public function movies()
    {
        return $this->belongsToMany(Movie::class);
    }
}
