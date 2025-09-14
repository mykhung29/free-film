<?php


namespace App\Http\Controllers;


use App\Models\Movie;
use App\Models\Episode;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;


class MovieController extends Controller
{
    //lấy phim theo thể loại
    public function indexByCategory($categorySlug)
    {
        $movies = Movie::query()
            ->where('categories_slug', $categorySlug)
            ->orderByDesc('updated_at')
            ->paginate(12);

        return view('movies.index', compact('movies'));
    }

    public function detail(Movie $movie)
    {
        // Lấy chi tiết phim từ bảng free_details dựa theo slug movie
        $detail = \DB::table('free_details')
            ->where('slug', $movie->slug)
            ->first();

        //danh sách tập
        $episodes = \DB::table('free_episodes')
            ->where('movie_slug', $movie->slug)
            ->get();

        //danh sách phim liên quan
        $relatedMovies = Movie::query()
            ->where('categories_slug', $detail->category_slug)
            ->where('id', '!=', $movie->id)
            ->inRandomOrder()
            ->limit(5)
            ->get();

        //top phim tuần
        $topMovies = DB::table('free_details')
            ->where('updated_at', '>=', Carbon::now()->subWeek()) // lọc trong 7 ngày gần đây
            ->orderByDesc('view') // sắp xếp theo lượt xem
            ->limit(5)
            ->get();

        return view('movies.detail', [
            'movie'   => $movie,
            'detail'  => $detail,
            'episodes' => $episodes,
            'relatedMovies' => $relatedMovies,
            'topMovies' => $topMovies,
        ]);
    }


    public function watch(Movie $movie, $episode)
    {
        // Lấy tập phim
        $episode = \DB::table('free_episodes')
            ->where('movie_slug', $movie->slug)
            ->where('episode_slug', $episode)
            ->first();

        // Lấy chi tiết phim từ bảng free_details dựa theo slug movie
        $detail = \DB::table('free_details')
            ->where('slug', $movie->slug)
            ->first();

        $episodes = \DB::table('free_episodes')
            ->where('movie_slug', $movie->slug)
            ->get();

        $relatedMovies = Movie::query()
            ->where('categories_slug', $detail->category_slug)
            ->where('id', '!=', $movie->id)
            ->inRandomOrder()
            ->limit(5)
            ->get();

        // Tập trước (id nhỏ hơn hiện tại)
        $prevEpisode = \DB::table('free_episodes')
            ->where('movie_slug', $movie->slug)
            ->where('id', '<', $episode->id)
            ->orderBy('id', 'desc')
            ->first();

        // Tập sau (id lớn hơn hiện tại)
        $nextEpisode = \DB::table('free_episodes')
            ->where('movie_slug', $movie->slug)
            ->where('id', '>', $episode->id)
            ->orderBy('id', 'asc')
            ->first();

        // Tập ngẫu nhiên
        $randomEpisode = \DB::table('free_episodes')
            ->where('movie_slug', $movie->slug)
            ->inRandomOrder()
            ->first();



        return view('movies.watch', compact('movie', 'episodes', 'detail', 'relatedMovies', 'episode', 'prevEpisode', 'nextEpisode', 'randomEpisode'));
    }
}
