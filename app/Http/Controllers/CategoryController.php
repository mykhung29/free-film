<?php


namespace App\Http\Controllers;


use App\Models\Category;
use App\Models\Movie;
use App\Models\Country;
use Illuminate\Http\Request;



class CategoryController extends Controller
{
    public function index(Request $request, $category)
    {   
        // Tìm category từ slug (route binding hoặc query)
        $category = Category::where('slug', $category)->firstOrFail();

        // Query gốc
        $query = Movie::query();
        $categories = Category::all();
        $countries  = Country::all();

        // Lọc theo nhiều thể loại (categories_slug có dạng slug1,slug2,…)
        if ($request->has('categories')) {
            $categories = explode(',', $request->categories);
            $query->where(function ($q) use ($categories) {
                foreach ($categories as $cat) {
                    $q->orWhereRaw("FIND_IN_SET(?, categories_slug)", [$cat]);
                }
            });
        } else {
            // Nếu chỉ lọc theo category chính trong URL
            $query->whereRaw("FIND_IN_SET(?, categories_slug)", [$category->slug]);
        }

        // Lọc theo năm (có thể truyền 1 hoặc nhiều năm, ngăn cách bằng dấu phẩy)
        if ($request->has('year')) {
            $years = explode(',', $request->year);
            $query->whereIn('year', $years);
        }

        // Lọc theo chất lượng (tuỳ chọn)
        if ($request->has('quality')) {
            $query->where('quality', $request->quality);
        }

        // Lọc theo quốc gia (tuỳ chọn)
        if ($request->has('country')) {
            $query->where('countries_slug', $request->country);
        }

        // Sắp xếp mới nhất
        $movies = $query->paginate(24)
            ->appends($request->query()); // giữ query trên URL khi phân trang
        return view('categories.show', compact('category', 'movies', 'categories', 'countries'));
    }
}
