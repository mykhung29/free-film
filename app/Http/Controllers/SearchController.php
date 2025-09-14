<?php


namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Movie;

class SearchController extends Controller
{
    // Trang kết quả tìm kiếm (URL sạch)
    public function index(Request $request, $q = null)
    {
        // Ưu tiên param trên URL /tim-kiem/{q}, fallback ?q=
        $q = urldecode($q ?? (string) $request->query('q', ''));

        $movies = Movie::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('origin_name', 'like', "%{$q}%")
                        ->orWhere('slug', 'like', "%{$q}%");
                });
            })
            ->latest('id')
            ->paginate(24)
            ->withQueryString();

        return view('search.index', compact('q', 'movies'));
    }

    // Live search (JSON cho autocomplete)
    public function live(Request $request)
    {
        $q = (string) $request->query('q', '');
        if ($q === '') {
            return response()->json([]);
        }

        $items = Movie::query()
            ->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('origin_name', 'like', "%{$q}%");
            })
            ->orderByDesc('id')
            ->limit(8)
            ->get(['slug', 'name', 'poster_url', 'year', 'vote_average']);

        
        return response()->json($items);
    }
}
