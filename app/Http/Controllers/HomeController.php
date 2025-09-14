<?php


namespace App\Http\Controllers;


use App\Models\Movie;


class HomeController extends Controller
{
    public function index()
    {
       
        //lấy các phim làm slider, lấy 5 phim mới nhất
        $sliderMovies = Movie::query()
            ->latest('id')
            ->limit(5)
            ->get();    

        //lấy các film thịnh hành là phim nhiều lượt vote
        $popularMovies = Movie::query()
            ->where('vote_count', '>', 100)
            ->latest('id')
            ->limit(20)
            ->get();

        //10 phim hot nhất dựa trên trung bình điểm
        $topRatedMovies = Movie::query()
            ->where('vote_count', '>', 100)
            ->orderBy('vote_average', 'desc')
            ->limit(10)
            ->get();

        //phim bộ mới nhất
        $latestSeries = Movie::query()
            ->where('type', 'series')
            ->latest('id')
            ->limit(10)
            ->get();

        //phim lẻ mới nhất
        $latestMovies = Movie::query()
            ->where('type', 'single')
            ->latest('id')
            ->limit(10)
            ->get();

        //phim kinh dị, 
        $latestHorrorMovies = Movie::query()
            ->where('categories_slug', 'kinh-di')
            ->latest('id')
            ->limit(10)
            ->get();

        //phim hành động
        $latestActionMovies = Movie::query()
            ->where('categories_slug', 'hanh-dong')
            ->latest('id')
            ->limit(10)
            ->get();
        
        //phim chiếu rạp
        $latestTheaterMovies = Movie::query()
            ->where('chieurap', '1')
            ->latest('id')
            ->limit(10)
            ->get();

        //phim học đường
        $latestSchoolMovies = Movie::query()
            ->where('categories_slug', 'hoc-duong')
            ->latest('id')
            ->limit(10)
            ->get();

        //phim hài
        $latestComedyMovies = Movie::query()
            ->where('categories_slug', 'hai-huoc')
            ->latest('id')
            ->limit(10)
            ->get();

        return view('home', 
        compact(
        'sliderMovies',
        'latestMovies', 
        'popularMovies', 
        'topRatedMovies',
        'latestSeries',
        'latestMovies',
        'latestHorrorMovies',
        'latestActionMovies',
        'latestTheaterMovies',
        'latestSchoolMovies',
        'latestComedyMovies'));
    }
}
