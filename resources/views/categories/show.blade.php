@extends('layouts.app')

@section('title', $category->name)

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/category_styles.css') }}">
@endsection

@section('content')
    <!-- Main Container -->
    <div class="container px-4 py-6 mx-auto">

        <!-- Breadcrumb -->
        <nav class="flex items-center mb-6 space-x-2">
            <div class="absolute top-0 left-0 right-0 z-30 flex items-center justify-between p-4">
                <a href="index.html" class="flex items-center gap-2">
                    <i class="fas fa-arrow-left"></i>
                    <span>Quay lại</span>
                </a>
            </div>
        </nav>

        <!-- Search Results Header -->
        <div class="search-results-header" id="searchResultsHeader" style="display: none;">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="mb-2 text-xl font-bold text-primary">Kết quả tìm kiếm</h2>
                    <p class="text-gray-300" id="searchResultsText">Tìm thấy 0 kết quả cho ""</p>
                </div>
                <button onclick="clearSearch()"
                    class="px-4 py-2 transition-colors bg-gray-700 rounded-lg hover:bg-gray-600">
                    <i class="mr-2 fas fa-times"></i>Xóa tìm kiếm
                </button>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-12">
            <!-- Filter Sidebar -->
            <div class="lg:col-span-2">
                <!-- Mobile Filter Toggle -->
                <button class="w-full px-4 py-3 mb-4 font-semibold text-black rounded-lg mobile-filter-toggle bg-primary"
                    onclick="toggleMobileFilter()">
                    <i class="mr-2 fas fa-filter"></i>Bộ lọc
                </button>

                <form method="GET" action="{{ route('category.show', $category->slug) }}" class="filter-sidebar"
                    id="filterSidebar">
                    <!-- Close button for mobile -->
                    <button type="button" class="absolute text-white lg:hidden top-4 right-4"
                        onclick="toggleMobileFilter()">
                        <i class="text-xl fas fa-times"></i>
                    </button>

                    <!-- Genre Filter -->
                    <div class="filter-section">
                        <h3 class="widget-title">
                            <i class="fas fa-tags text-accent"></i> Thể loại
                        </h3>
                        <div class="space-y-2  max-h-96 overflow-y-auto">
                            @foreach ($categories as $cat)
                                <label class="filter-checkbox">
                                    <input type="checkbox" name="genres[]" value="{{ $cat->slug }}"
                                        {{ in_array($cat->slug, request('genres', [])) ? 'checked' : '' }}>
                                    {{ $cat->name }}
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Country Filter -->
                    <div class="filter-section">
                        <h3 class="widget-title"><i class="fas fa-globe text-accent"></i> Quốc gia</h3>
                        <div class="space-y-2 max-h-96 overflow-y-auto">
                            @foreach ($countries as $c)
                                <label class="filter-checkbox">
                                    <input type="checkbox" name="countries[]" value="{{ $c->slug }}"
                                        {{ in_array($c->slug, request('countries', [])) ? 'checked' : '' }}>
                                    {{ $c->name }}
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Year Filter -->
                    <div class="filter-section">
                        <h3 class="widget-title"><i class="fas fa-calendar text-accent"></i> Năm phát hành</h3>
                        <div class="space-y-2 max-h-60 overflow-y-auto">
                            @for ($y = now()->year; $y >= 2018; $y--)
                                <label class="filter-checkbox">
                                    <input type="checkbox" name="years[]" value="{{ $y }}"
                                        {{ in_array($y, request('years', [])) ? 'checked' : '' }}>
                                    {{ $y }}
                                </label>
                            @endfor
                            <label class="filter-checkbox">
                                <input type="checkbox" name="years[]" value="older"
                                    {{ in_array('older', request('years', [])) ? 'checked' : '' }}>
                                Trước 2018
                            </label>
                        </div>
                    </div>

                    <!-- Type Filter -->
                    <div class="filter-section">
                        <h3 class="widget-title"><i class="fas fa-film text-accent"></i> Loại phim</h3>
                        <div class="space-y-2">
                            <label class="filter-checkbox">
                                <input type="checkbox" name="types[]" value="series"
                                    {{ in_array('series', request('types', [])) ? 'checked' : '' }}>
                                Phim bộ
                            </label>
                            <label class="filter-checkbox">
                                <input type="checkbox" name="types[]" value="movie"
                                    {{ in_array('movie', request('types', [])) ? 'checked' : '' }}>
                                Phim lẻ
                            </label>
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="space-y-3">
                        <button type="submit"
                            class="w-full px-4 py-3 font-semibold text-black transition-colors rounded-lg bg-primary hover:bg-yellow-400">
                            <i class="mr-2 fas fa-filter"></i>Lọc phim
                        </button>
                        <a href="{{ route('category.show', $category->slug) }}"
                            class="flex items-center justify-center w-full px-4 py-3 transition-colors bg-gray-700 rounded-lg hover:bg-gray-600">
                            <i class="mr-2 fas fa-eraser"></i>Xóa bộ lọc
                        </a>
                    </div>
                </form>
            </div>

            <!-- Main Content -->
            <div class="lg:col-span-10">

                <!-- Results Header & Controls -->
                <div class="flex flex-col gap-4 mb-6 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <h1 class="mb-2 text-2xl font-bold lg:text-3xl text-primary" id="pageTitle">Phim
                            {{ $category->name }}</h1>
                        <p class="text-gray-400" id="resultsCount">
                            Hiển thị {{ $movies->firstItem() ?? 0 }}-{{ $movies->lastItem() ?? 0 }}
                            trong {{ $movies->total() }} kết quả
                        </p>
                    </div>

                    <div class="flex items-center gap-4">
                        <!-- Sort Options -->
                        <select class="w-auto filter-select" onchange="applySorting()" id="sortFilter">
                            <option value="newest">Mới nhất</option>
                            <option value="oldest">Cũ nhất</option>
                            <option value="rating">Đánh giá cao</option>
                            <option value="popular">Phổ biến</option>
                            <option value="name">Tên A-Z</option>
                        </select>

                        {{-- <!-- View Toggle -->
                        <div class="view-toggle">
                            <button class="active" onclick="toggleView('grid')" id="gridViewBtn">
                                <i class="fas fa-th"></i>
                            </button>
                            <button onclick="toggleView('list')" id="listViewBtn">
                                <i class="fas fa-list"></i>
                            </button>
                        </div> --}}
                    </div>
                </div>

                <!-- Loading State -->
                <div id="loadingState" style="display: none;">
                    <div class="grid grid-cols-2 gap-6 md:grid-cols-3 lg:grid-cols-4">
                        <div class="rounded-lg loading-skeleton h-80"></div>
                        <div class="rounded-lg loading-skeleton h-80"></div>
                        <div class="rounded-lg loading-skeleton h-80"></div>
                        <div class="rounded-lg loading-skeleton h-80"></div>
                    </div>
                </div>

                <!-- Movies Grid -->
                <div class="grid grid-cols-2 gap-3 md:grid-cols-4 lg:grid-cols-6" id="moviesGrid">

                    @foreach ($movies as $movie)
                        <div class="movie-card" data-genres="{{ $movie->categories ?? 'đang thiếu' }}"
                            data-country="{{ $movie->countries_slug ?? 'đang thiếu' }}"
                            data-year="{{ $movie->year ?? 'đang thiếu' }}"
                            data-rating="{{ $movie->vote_average ?? 'đang thiếu' }}"
                            data-type="{{ $movie->type ?? 'đang thiếu' }}">

                            <!-- Poster -->
                            <div class="movie-poster relative">
                                <img src="{{ $movie->poster_url ?? asset('images/placeholder.png') }}"
                                    alt="{{ $movie->name ?? 'đang thiếu' }}" class="w-full aspect-[3/4] object-cover">

                                <!-- Overlay -->
                                <div
                                    class="movie-overlay absolute inset-0 flex items-center justify-center opacity-0 hover:opacity-100 bg-black/70 transition">
                                    <a href="{{ route('movie.detail', $movie->slug) }}"
                                        class="px-4 py-2 font-semibold text-black transition-colors rounded-lg bg-primary hover:bg-yellow-400">
                                        <i class="mr-2 fas fa-play"></i>Xem ngay
                                    </a>
                                </div>

                                <!-- Quality -->
                                <div class="absolute px-2 py-1 text-xs font-bold rounded top-3 left-3 bg-accent">
                                    {{ $movie->quality ?? 'đang thiếu' }}
                                </div>

                                <!-- Episode -->
                                <div class="absolute px-2 py-1 text-xs bg-black rounded top-3 right-3 bg-opacity-70">
                                    {{ $movie->episode_current ?? 'đang thiếu' }}
                                </div>
                            </div>

                            <!-- Info -->
                            <div class="p-2">
                                <h3 class="mb-2 font-semibold text-white line-clamp-1 text-sm text-center">
                                    {{ $movie->name ?? 'đang thiếu' }}
                                </h3>

                                {{-- <div class="flex items-center justify-between mb-2">
                                    <span class="rating-stars">★ {{ $movie->vote_average ?? 'đang thiếu' }}</span>
                                    <span class="text-sm text-gray-400">{{ $movie->year ?? 'đang thiếu' }}</span>
                                </div> --}}

                                {{-- <div class="flex flex-wrap gap-1">
                                    @foreach (explode(',', $movie->categories ?? '') as $cat)
                                        <span class="genre-tag">{{ trim($cat) }}</span>
                                    @endforeach
                                </div> --}}
                            </div>
                        </div>
                    @endforeach

                </div>

                <!-- No Results -->
                <div id="noResults" style="display: none;" class="py-20 text-center">
                    <i class="mb-4 text-6xl text-gray-600 fas fa-search"></i>
                    <h3 class="mb-2 text-xl font-semibold text-gray-400">Không tìm thấy kết quả</h3>
                    <p class="mb-6 text-gray-500">Thử thay đổi bộ lọc hoặc từ khóa tìm kiếm</p>
                    <button onclick="clearAllFilters()"
                        class="px-6 py-3 font-semibold text-black transition-colors rounded-lg bg-primary hover:bg-yellow-400">
                        Xóa tất cả bộ lọc
                    </button>
                </div>

                <!-- Pagination -->
                <div class="pagination my-6">
                    {{ $movies->links('vendor.pagination.custom') }}
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Overlay for Mobile -->
    <div class="filter-overlay" id="filterOverlay" onclick="toggleMobileFilter()"></div>
@endsection


@section('scripts')
    <script src="{{ asset('js/layout.js') }}"></script>
    <script src="{{ asset('js/category.js') }}"></script>
@endsection
