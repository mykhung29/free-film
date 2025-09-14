<?php


namespace App\Models;


use Illuminate\Database\Eloquent\Model;


class Movie extends Model
{
    // Nếu bảng không phải 'movies' thì bật dòng dưới và sửa tên
    protected $table = 'free_movies';


    protected $fillable = ['title', 'slug', 'poster', 'year', 'description'];


    public function getRouteKeyName(): string
    {
        return 'slug';
    }


   
}
