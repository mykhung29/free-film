@extends('layouts.app')

@section('title', 'Trang chủ')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/index_styles.css') }}">
@endsection

@section('content')
    <div class="mx-auto px-2 py-6">
        <div class="grid grid-cols-12 gap-6">
            <!-- Left Sidebar (2 columns) -->
            <div class="col-span-12 2xl:col-span-2">
                <div class="grid grid-cols-1 md:grid-cols-3 2xl:grid-cols-1 gap-6">
                    <!-- Trending Movies Widget -->
                    <div class="widget">
                        <div class="widget-title">
                            <i class="fas fa-fire text-accent"></i>
                            Phim Thịnh Hành
                        </div>
                        <div class="space-y-3">
                            @foreach ($popularMovies as $movie)
                                <a href="{{ route('movie.detail', $movie['slug']) }}" class="trending-item block">
                                    <img src="{{ $movie['poster_url'] ?? 'đang thiếu' }}" 
                                        alt="{{ $movie['name'] ?? 'đang thiếu' }}"
                                        class="w-12 aspect-[3/4] object-cover rounded" />

                                    <div>
                                        <h4 class="text-sm font-semibold text-primary">
                                            {{ $movie['name'] ?? 'đang thiếu' }}
                                        </h4>
                                        <p class="text-xs text-gray-400">
                                            ★ {{ $movie['vote_average'] ?? 'đang thiếu' }} • {{ $movie['year'] ?? 'đang thiếu' }}
                                        </p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                        <button
                            class="w-full mt-4 bg-primary text-black py-2 rounded-lg text-sm font-semibold hover:bg-yellow-400 transition-colors">
                            Xem Tất Cả
                        </button>
                    </div>

                    <!-- Newsletter Widget -->
                    <div class="widget">
                        <div class="widget-title">
                            <i class="fas fa-bell text-primary"></i>
                            Nhận Thông Báo
                        </div>
                        <p class="text-sm text-gray-300 mb-4">
                            Đăng ký để nhận thông báo về phim mới nhất!
                        </p>
                        <div class="space-y-3">
                            <input type="email" placeholder="Email của bạn"
                                class="w-full bg-dark-bg border border-gray-600 rounded-lg px-3 py-2 text-sm text-white placeholder-gray-400 focus:outline-none focus:border-primary" />
                            <button
                                class="w-full bg-primary text-black py-2 rounded-lg text-sm font-semibold hover:bg-yellow-400 transition-colors">
                                <i class="fas fa-paper-plane mr-2"></i>Đăng Ký
                            </button>
                        </div>
                    </div>

                    <!-- Quick Stats Widget -->
                    <div class="widget">
                        <div class="widget-title">
                            <i class="fas fa-chart-bar text-accent"></i>
                            Thống Kê
                        </div>
                        <div class="space-y-3">
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-300">Tổng phim:</span>
                                <span class="text-primary font-bold">12,456</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-300">Phim mới:</span>
                                <span class="text-primary font-bold">234</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-300">Người dùng:</span>
                                <span class="text-primary font-bold">89,123</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-300">Đánh giá:</span>
                                <span class="text-primary font-bold">456,789</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content (8 columns) -->
            <div class="col-span-12 2xl:col-span-8">
                <!-- Hero Slider with Swiper -->
                <div class="hero-slider">
                    <div class="swiper hero-swiper">
                        <div class="swiper-wrapper">

                            @foreach ($sliderMovies as $movie)
                                <div class="swiper-slide">
                                    <div class="absolute inset-0 bg-gradient-to-r from-black/80 to-transparent z-10"></div>
                                    <img src="{{ $movie['thumb_url'] ?? 'đang thiếu' }}"
                                        alt="{{ $movie['name'] ?? 'đang thiếu' }}" class="w-full h-full object-cover" />

                                    <div class="absolute inset-0 z-20 flex items-center">
                                        <div class="px-8 absolute bottom-0 text-start pb-10">
                                            <!-- Tên phim -->
                                            <h1 class="text-4xl font-bold mb-4 text-primary">
                                                {{ $movie['name'] ?? 'đang thiếu' }}</h1>

                                            <!-- Nhóm: Quốc gia, năm, thời lượng -->
                                            <div class="flex flex-wrap gap-3 text-sm text-gray-300 mb-3">
                                                <span class="bg-black/40 px-3 py-1 rounded-full">🇻🇳
                                                    {{ $movie['countries'] ?? 'đang thiếu' }}</span>
                                                <span class="bg-black/40 px-3 py-1 rounded-full">📅
                                                    {{ $movie['year'] ?? 'đang thiếu' }}</span>
                                                <span class="bg-black/40 px-3 py-1 rounded-full">⏱
                                                    {{ $movie['episode_current'] ?? 'đang thiếu' }}</span>
                                            </div>

                                            <!-- Nhóm: Thể loại -->
                                            <div class="flex flex-wrap gap-3 text-sm text-gray-300 mb-3">
                                                <span
                                                    class="bg-black/40 px-3 py-1 rounded-full">{{ $movie['categories'] ?? 'đang thiếu' }}</span>
                                            </div>

                                            <!-- Nhóm: Đánh giá -->
                                            <div class="flex items-center gap-2 text-yellow-400 text-sm mb-6">
                                                <i class="fas fa-star"></i>
                                                <span
                                                    class="font-semibold">{{ $movie['vote_average'] ?? 'đang thiếu' }}</span>
                                                <span class="text-gray-300">({{ $movie['vote_count'] ?? 'đang thiếu' }}
                                                    lượt đánh giá)</span>
                                            </div>

                                            <!-- Mô tả -->
                                            <p class="text-lg mb-6 text-gray-300 max-w-xl line-clamp-3">
                                                {!! $movie['content'] ?? 'đang thiếu' !!}
                                            </p>

                                            <!-- Nút hành động -->
                                            <div class="flex space-x-4">
                                                <a href="{{ url('xem/' . $movie['slug'] . '/' . ($movie['first_chap'] ?? 'tap-01')) }}"
                                                    class="bg-accent hover:bg-red-600 px-6 py-3 rounded-lg font-semibold transition-colors">
                                                    <i class="fas fa-play mr-2"></i>Xem Ngay
                                                </a>
                                                <a href="{{ url('chi-tiet/' . $movie['slug']) }}"
                                                    class="bg-primary text-black hover:bg-yellow-400 px-6 py-3 rounded-lg font-semibold transition-colors">
                                                    <i class="fas fa-info-circle mr-2"></i>Chi Tiết
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach



                        </div>
                        <div class="swiper-pagination"></div>
                        <div class="swiper-button-next"></div>
                        <div class="swiper-button-prev"></div>
                    </div>
                </div>

                <!-- Advanced Search -->
                <div class="widget mb-6">
                    <div class="widget-title">
                        <i class="fas fa-search text-primary"></i>
                        Tìm Kiếm Nâng Cao
                    </div>
                    <div class="grid md:grid-cols-4 gap-4">
                        <select
                            class="bg-dark-bg border border-gray-600 rounded-lg px-3 py-2 text-white focus:outline-none focus:border-primary">
                            <option>Tất cả thể loại</option>
                            <option>Hành động</option>
                            <option>Kinh dị</option>
                            <option>Lãng mạn</option>
                            <option>Hài kịch</option>
                        </select>
                        <select
                            class="bg-dark-bg border border-gray-600 rounded-lg px-3 py-2 text-white focus:outline-none focus:border-primary">
                            <option>Tất cả quốc gia</option>
                            <option>Hàn Quốc</option>
                            <option>Nhật Bản</option>
                            <option>Trung Quốc</option>
                            <option>Thái Lan</option>
                        </select>
                        <select
                            class="bg-dark-bg border border-gray-600 rounded-lg px-3 py-2 text-white focus:outline-none focus:border-primary">
                            <option>Tất cả năm</option>
                            <option>2024</option>
                            <option>2023</option>
                            <option>2022</option>
                            <option>2021</option>
                        </select>
                        <button
                            class="bg-primary text-black px-4 py-2 rounded-lg font-semibold hover:bg-yellow-400 transition-colors">
                            <i class="fas fa-filter mr-2"></i>Lọc
                        </button>
                    </div>
                </div>

                <!-- Top 10 Movies with Swiper -->
                <div class="widget mb-6">

                    <div class="widget-title flex items-center justify-between">
                        <a href="category.html" class="flex items-center text-md text-primary">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-trophy text-primary mr-2"></i>
                                Top 10 Phim Hot Nhất
                                <i class="fas fa-angle-right ml-1 text-md text-primary"></i>
                            </div>
                        </a>
                    </div>

                    <div class="swiper top10-swiper">
                        <div class="swiper-wrapper">
                            @foreach ($topRatedMovies as $index => $movie)
                                <div class="swiper-slide">
                                    <div class="top-movie-card">
                                        <div class="relative bg-dark-bg rounded-lg overflow-hidden h-full">
                                            <div class="top-movie-number">{{ $index + 1 }}</div>
                                            <div
                                                class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent z-10">
                                            </div>

                                            <img src="{{ $movie['poster_url'] ?? 'đang thiếu' }}"
                                                alt="{{ $movie['name'] ?? 'đang thiếu' }}"
                                                class="w-full aspect-[3/4] object-cover" />

                                            <div class="p-2 relative z-20 text-start">
                                                <div class="flex justify-between items-center mb-2">
                                                    <h3 class="font-bold text-base text-primary line-clamp-1">
                                                        {{ $movie['name'] ?? 'đang thiếu' }}
                                                    </h3>
                                                    {{-- <span class="text-primary font-bold text-sm">★
                                                        {{ $movie['vote_average'] ?? 'đang thiếu' }}</span> --}}
                                                </div>

                                                <p class="text-xs text-gray-300 mb-3">
                                                    {{ $movie['year'] ?? 'đang thiếu' }} •
                                                    {{ $movie['countries'] ?? 'đang thiếu' }} •
                                                    {{ $movie['episode_current'] ?? 'đang thiếu' }}
                                                </p>

                                                {{-- <p class="text-sm text-gray-400 mb-4 line-clamp-2">
                                                    {!! $movie['content'] ?? 'đang thiếu' !!}
                                                </p> --}}

                                                <div class="flex justify-between items-center">
                                                    <div class="flex space-x-2">
                                                        <button
                                                            class="like-btn text-gray-400 hover:text-accent transition-colors">
                                                            <i class="fas fa-heart"></i>
                                                        </button>
                                                        <button
                                                            class="save-btn text-gray-400 hover:text-primary transition-colors">
                                                            <i class="fas fa-bookmark"></i>
                                                        </button>
                                                        <button
                                                            class="text-gray-400 hover:text-blue-400 transition-colors">
                                                            <i class="fas fa-share"></i>
                                                        </button>
                                                    </div>
                                                    <div class="flex space-x-2">
                                                        <a href="{{ url('xem/' . $movie['slug'] . '/' . ($movie['first_chap'] ?? 'tap-01')) }}"
                                                            class="bg-accent hover:bg-red-600 px-3 py-1 rounded text-sm transition-colors">
                                                            <i class="fas fa-play mr-1"></i>Xem
                                                        </a>
                                                        <a href="{{ url('chi-tiet/' . $movie['slug']) }}"
                                                            class="bg-primary text-black hover:bg-yellow-400 px-3 py-1 rounded text-sm transition-colors">
                                                            Chi tiết
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach



                        </div>
                        <div class="swiper-button-next"></div>
                        <div class="swiper-button-prev"></div>
                    </div>
                </div>

                <!-- Categories Grid -->
                <div class="grid md:grid-cols-2 gap-6 mb-6">
                    <!-- Phim Bộ -->
                    <div class="widget">
                        <div class="widget-title flex items-center justify-between">
                            <a href="category.html" class="flex items-center text-md text-primary">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-tv text-primary"></i>
                                    <span>Phim Bộ Mới Nhất</span>
                                    <i class="fas fa-angle-right ml-1 text-md text-primary"></i>
                                </div>
                            </a>
                        </div>

                        <div class="space-y-3">
                            @foreach ($latestSeries as $movie)
                                <div
                                    class="flex items-center space-x-3 p-3 bg-dark-bg rounded-lg hover:bg-gray-800 transition-colors">
                                    <img src="{{ $movie['poster_url'] ?? 'đang thiếu' }}"
                                        alt="{{ $movie['name'] ?? 'đang thiếu' }}"
                                        class="w-16 aspect-[3/4] object-cover rounded" />

                                    <div class="flex-1">
                                        <h4 class="font-semibold text-primary line-clamp-1">
                                            {{ $movie['name'] ?? 'đang thiếu' }}
                                        </h4>
                                        <p class="text-sm text-gray-400">
                                            {{ $movie['year'] ?? 'đang thiếu' }} •
                                            {{ $movie['episode_current'] ?? 'đang thiếu' }}
                                        </p>
                                        <div class="flex space-x-2 mt-2">
                                            <a href="{{ url('xem/' . $movie['slug'] . '/' . ($movie['first_chap'] ?? 'tap-01')) }}"
                                                class="bg-accent hover:bg-red-600 px-2 py-1 rounded text-xs transition-colors">
                                                Xem
                                            </a>
                                            <a href="{{ url('chi-tiet/' . $movie['slug']) }}"
                                                class="bg-primary text-black hover:bg-yellow-400 px-2 py-1 rounded text-xs transition-colors">
                                                Chi tiết
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Phim Lẻ -->
                    <div class="widget">
                        <div class="widget-title flex items-center justify-between">
                            <a href="category.html" class="flex items-center text-md text-primary">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-film text-primary mr-2"></i>
                                    Phim Lẻ Hay Nhất
                                    <i class="fas fa-angle-right ml-1 text-md text-primary"></i>
                                </div>
                            </a>
                        </div>
                        <div class="space-y-3">
                            @foreach ($latestMovies as $movie)
                                <div
                                    class="flex items-center space-x-3 p-3 bg-dark-bg rounded-lg hover:bg-gray-800 transition-colors">
                                    <img src="{{ $movie['poster_url'] ?? 'đang thiếu' }}"
                                        alt="{{ $movie['name'] ?? 'đang thiếu' }}"
                                        class="w-16 aspect-[3/4] object-cover rounded" />

                                    <div class="flex-1">
                                        <h4 class="font-semibold text-primary line-clamp-1">
                                            {{ $movie['name'] ?? 'đang thiếu' }}
                                        </h4>
                                        <p class="text-sm text-gray-400">
                                            {{ $movie['year'] ?? 'đang thiếu' }} • {{ $movie['time'] ?? 'đang thiếu' }}
                                        </p>
                                        <div class="flex space-x-2 mt-2">
                                            <a href="{{ url('xem/' . $movie['slug'] . '/' . ($movie['first_chap'] ?? 'tap-01')) }}"
                                                class="bg-accent hover:bg-red-600 px-2 py-1 rounded text-xs transition-colors">
                                                Xem
                                            </a>
                                            <a href="{{ url('chi-tiet/' . $movie['slug']) }}"
                                                class="bg-primary text-black hover:bg-yellow-400 px-2 py-1 rounded text-xs transition-colors">
                                                Chi tiết
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach

                        </div>
                    </div>
                </div>

                <!-- Horror Movies Section with Swiper -->
                <div class="widget mb-6">
                    <div class="widget-title flex items-center justify-between">
                        <a href="category.html" class="flex items-center text-md text-primary">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-ghost text-primary-500 mr-2"></i>
                                Phim Kinh Dị
                                <i class="fas fa-angle-right ml-1 text-md text-primary"></i>
                            </div>
                        </a>
                    </div>

                    <div class="swiper genre-swiper">
                        <div class="swiper-wrapper">

                            @foreach ($latestHorrorMovies as $movie)
                                <div class="swiper-slide">
                                    <div class="movie-card bg-dark-card rounded-lg overflow-hidden h-full">
                                        <div class="relative">
                                            <a href="{{ url('chi-tiet/' . $movie['slug']) }}">
                                                <img src="{{ $movie['poster_url'] ?? 'đang thiếu' }}"
                                                    alt="{{ $movie['name'] ?? 'đang thiếu' }}"
                                                    class="w-full aspect-[3/4] object-cover" />
                                            </a>
                                            <div
                                                class="absolute top-2 right-2 bg-red-600 text-white px-2 py-1 rounded text-xs">
                                                {{ $movie['categories'] ?? 'đang thiếu' }}
                                            </div>
                                        </div>
                                        <div class="p-2">
                                            <h3 class="font-semibold text-primary text-base line-clamp-1">
                                                {{ $movie['name'] ?? 'đang thiếu' }}
                                            </h3>
                                            <p class="text-xs text-gray-400 mb-2">
                                                {{ $movie['year'] ?? 'đang thiếu' }} •
                                                {{ $movie['countries'] ?? 'đang thiếu' }}
                                            </p>
                                            <div class="flex justify-between items-center mb-3">
                                                <span class="text-primary">★
                                                    {{ $movie['vote_average'] ?? 'đang thiếu' }}</span>
                                                <div class="flex space-x-1">
                                                    <button
                                                        class="like-btn text-gray-400 hover:text-accent transition-colors">
                                                        <i class="fas fa-heart"></i>
                                                    </button>
                                                    <button
                                                        class="save-btn text-gray-400 hover:text-primary transition-colors">
                                                        <i class="fas fa-bookmark"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="flex space-x-2">
                                                <a href="{{ url('xem/' . $movie['slug'] . '/' . ($movie['first_chap'] ?? 'tap-01')) }}"
                                                    class="bg-accent hover:bg-red-600 px-3 py-1 rounded text-sm transition-colors">
                                                    Xem
                                                </a>
                                                <a href="{{ url('chi-tiet/' . $movie['slug']) }}"
                                                    class="bg-primary text-black hover:bg-yellow-400 px-3 py-1 rounded text-sm transition-colors">
                                                    Chi tiết
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach



                        </div>
                        <div class="swiper-button-next"></div>
                        <div class="swiper-button-prev"></div>
                    </div>
                </div>

                <!-- Action Movies Section with Swiper -->
                <div class="widget mb-6">

                    <div class="widget-title flex items-center justify-between">
                        <a href="category.html" class="flex items-center text-md text-primary">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-fist-raised text-primary-500 mr-2"></i>
                                Phim Hành Động
                                <i class="fas fa-angle-right ml-1 text-md text-primary"></i>
                            </div>
                        </a>
                    </div>
                    <div class="swiper genre-swiper">
                        <div class="swiper-wrapper">

                            @foreach ($latestActionMovies as $movie)
                                <div class="swiper-slide">
                                    <div class="movie-card bg-dark-card rounded-lg overflow-hidden h-full">
                                        <div class="relative">
                                            <a href="{{ url('chi-tiet/' . $movie['slug']) }}">
                                                <img src="{{ $movie['poster_url'] ?? 'đang thiếu' }}"
                                                    alt="{{ $movie['name'] ?? 'đang thiếu' }}"
                                                    class="w-full aspect-[3/4] object-cover" />
                                            </a>
                                            <div
                                                class="absolute top-2 right-2 bg-orange-600 text-white px-2 py-1 rounded text-xs">
                                                {{ $movie['categories'] ?? 'đang thiếu' }}
                                            </div>
                                        </div>
                                        <div class="p-2">
                                            <h3 class="font-semibold text-primary text-base line-clamp-1">
                                                {{ $movie['name'] ?? 'đang thiếu' }}
                                            </h3>
                                            <p class="text-xs text-gray-400 mb-2">
                                                {{ $movie['year'] ?? 'đang thiếu' }} •
                                                {{ $movie['countries'] ?? 'đang thiếu' }}
                                            </p>
                                            <div class="flex justify-between items-center mb-3">
                                                <span class="text-primary">★
                                                    {{ $movie['vote_average'] ?? 'đang thiếu' }}</span>
                                                <div class="flex space-x-1">
                                                    <button
                                                        class="like-btn text-gray-400 hover:text-accent transition-colors">
                                                        <i class="fas fa-heart"></i>
                                                    </button>
                                                    <button
                                                        class="save-btn text-gray-400 hover:text-primary transition-colors">
                                                        <i class="fas fa-bookmark"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="flex space-x-2">
                                                <a href="{{ url('xem/' . $movie['slug'] . '/' . ($movie['first_chap'] ?? 'tap-01')) }}"
                                                    class="bg-accent hover:bg-red-600 px-3 py-1 rounded text-sm transition-colors">
                                                    Xem
                                                </a>
                                                <a href="{{ url('chi-tiet/' . $movie['slug']) }}"
                                                    class="bg-primary text-black hover:bg-yellow-400 px-3 py-1 rounded text-sm transition-colors">
                                                    Chi tiết
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach



                        </div>
                        <div class="swiper-button-next"></div>
                        <div class="swiper-button-prev"></div>
                    </div>
                </div>

                <!-- Cinema Movies Section with Swiper -->
                <div class="widget mb-6">
                    <div class="widget-title flex items-center justify-between">
                        <a href="category.html" class="flex items-center text-md text-primary">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-ticket-alt text-primary mr-2"></i>
                                Phim Chiếu Rạp
                                <i class="fas fa-angle-right ml-1 text-md text-primary"></i>
                            </div>
                        </a>
                    </div>

                    <div class="swiper cinema-swiper">
                        <div class="swiper-wrapper">
                            @foreach ($latestTheaterMovies as $movie)
                                <div class="swiper-slide">
                                    <div class="cinema-movie-card">
                                        <div class="cinema-poster relative">
                                            <!-- Ảnh -->
                                            <img src="{{ $movie['thumb_url'] ?? 'đang thiếu' }}"
                                                alt="{{ $movie['name'] ?? 'đang thiếu' }}"
                                                class="w-full aspect-[9/16] object-cover" />

                                            <!-- Lớp overlay tối -->
                                            <div
                                                class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/40 to-transparent z-10">
                                            </div>

                                            <!-- Badge -->
                                            <div class="cinema-badge bg-blue-600 text-white absolute z-20 w-fit">
                                                {{ $movie['quality'] ?? 'đang thiếu' }}
                                            </div>

                                            <!-- Nội dung chữ đè lên overlay -->
                                            <div class="cinema-details absolute bottom-0 left-0 w-full p-4 z-20">
                                                <h3 class="text-xl font-bold text-white">
                                                    {{ $movie['name'] ?? 'đang thiếu' }}
                                                </h3>
                                                <div class="flex items-center justify-between mb-2">
                                                    <span class="text-sm text-gray-300">
                                                        {{ $movie['year'] ?? 'đang thiếu' }} •
                                                        {{ $movie['time'] ?? 'đang thiếu' }}
                                                    </span>
                                                    <span class="text-yellow-400 font-bold">
                                                        ★ {{ $movie['vote_average'] ?? 'đang thiếu' }}
                                                    </span>
                                                </div>
                                                <p class="text-sm text-gray-400 mb-3 line-clamp-2">
                                                    {!! $movie['content'] ?? 'đang thiếu' !!}
                                                </p>

                                                {{-- <!-- Lịch chiếu (mock vì dataset chưa có) -->
                                                <div class="cinema-schedule mb-3">
                                                    <div class="cinema-time inline-block mr-2">đang thiếu</div>
                                                </div> --}}

                                                <div class="flex justify-between items-center">
                                                    <div class="flex space-x-2">
                                                        <button
                                                            class="like-btn text-gray-400 hover:text-accent transition-colors">
                                                            <i class="fas fa-heart"></i>
                                                        </button>
                                                        <button
                                                            class="save-btn text-gray-400 hover:text-primary transition-colors">
                                                            <i class="fas fa-bookmark"></i>
                                                        </button>
                                                    </div>
                                                    <div class="flex space-x-2">
                                                        <a href="{{ url('xem/' . $movie['slug'] . '/' . ($movie['first_chap'] ?? 'tap-01')) }}"
                                                            class="bg-accent hover:bg-red-600 px-3 py-1 rounded text-sm transition-colors">
                                                            <i class="fas fa-ticket-alt mr-1"></i>Xem
                                                        </a>
                                                        <a href="{{ url('chi-tiet/' . $movie['slug']) }}"
                                                            class="bg-primary text-black hover:bg-yellow-400 px-3 py-1 rounded text-sm transition-colors">
                                                            Chi tiết
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach



                        </div>
                        <div class="swiper-button-next"></div>
                        <div class="swiper-button-prev"></div>
                    </div>
                </div>

                <!-- School Movies Section with Swiper -->
                <div class="widget mb-6">
                    <div class="widget-title flex items-center justify-between">
                        <a href="category.html" class="flex items-center text-md text-primary">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-graduation-cap text-primary-500 mr-2"></i>
                                Phim Học Đường
                                <i class="fas fa-angle-right ml-1 text-md text-primary"></i>
                            </div>
                        </a>
                    </div>

                    <div class="swiper genre-swiper">
                        <div class="swiper-wrapper">
                            @foreach ($latestSchoolMovies as $movie)
                                <div class="swiper-slide">
                                    <div class="movie-card bg-dark-card rounded-lg overflow-hidden h-full">
                                        <div class="relative">
                                            <a href="{{ url('chi-tiet/' . $movie['slug']) }}">
                                                <img src="{{ $movie['poster_url'] ?? 'đang thiếu' }}"
                                                    alt="{{ $movie['name'] ?? 'đang thiếu' }}"
                                                    class="w-full aspect-[3/4] object-cover" />
                                            </a>
                                            <div
                                                class="absolute top-2 right-2 bg-red-600 text-white px-2 py-1 rounded text-xs">
                                                {{ $movie['categories'] ?? 'đang thiếu' }}
                                            </div>
                                        </div>
                                        <div class="p-2">
                                            <h3 class="font-semibold text-primary text-base line-clamp-1">
                                                {{ $movie['name'] ?? 'đang thiếu' }}
                                            </h3>
                                            <p class="text-xs text-gray-400 mb-2">
                                                {{ $movie['year'] ?? 'đang thiếu' }} •
                                                {{ $movie['countries'] ?? 'đang thiếu' }}
                                            </p>
                                            <div class="flex justify-between items-center mb-3">
                                                <span class="text-primary">★
                                                    {{ $movie['vote_average'] ?? 'đang thiếu' }}</span>
                                                <div class="flex space-x-1">
                                                    <button
                                                        class="like-btn text-gray-400 hover:text-accent transition-colors">
                                                        <i class="fas fa-heart"></i>
                                                    </button>
                                                    <button
                                                        class="save-btn text-gray-400 hover:text-primary transition-colors">
                                                        <i class="fas fa-bookmark"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="flex space-x-2">
                                                <a href="{{ url('xem/' . $movie['slug'] . '/' . ($movie['first_chap'] ?? 'tap-01')) }}"
                                                    class="bg-accent hover:bg-red-600 px-3 py-1 rounded text-sm transition-colors">
                                                    Xem
                                                </a>
                                                <a href="{{ url('chi-tiet/' . $movie['slug']) }}"
                                                    class="bg-primary text-black hover:bg-yellow-400 px-3 py-1 rounded text-sm transition-colors">
                                                    Chi tiết
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="swiper-button-next"></div>
                        <div class="swiper-button-prev"></div>
                    </div>
                </div>

                <!-- Comady Movies Section with Swiper -->
                <div class="widget mb-6">

                    <div class="widget-title flex items-center justify-between">
                        <a href="category.html" class="flex items-center text-md text-primary">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-laugh text-primary-500 mr-2"></i>
                                Phim Hài Hước
                                <i class="fas fa-angle-right ml-1 text-md text-primary"></i>
                            </div>
                        </a>
                    </div>
                    <div class="swiper genre-swiper">
                        <div class="swiper-wrapper">
                            @foreach ($latestComedyMovies as $movie)
<div class="swiper-slide">
    <div class="movie-card bg-dark-card rounded-lg overflow-hidden h-full">
        <div class="relative">
            <a href="{{ url('chi-tiet/' . $movie['slug']) }}">
                <img src="{{ $movie['poster_url'] ?? 'đang thiếu' }}" 
                     alt="{{ $movie['name'] ?? 'đang thiếu' }}"
                     class="w-full aspect-[3/4] object-cover" />
            </a>
            <div class="absolute top-2 right-2 bg-orange-600 text-white px-2 py-1 rounded text-xs">
                {{ $movie['categories'] ?? 'đang thiếu' }}
            </div>
        </div>
        <div class="p-2">
            <h3 class="font-semibold text-primary line-clamp-1">
                {{ $movie['name'] ?? 'đang thiếu' }}
            </h3>
            <p class="text-xs text-gray-400 mb-2">
                {{ $movie['year'] ?? 'đang thiếu' }} • {{ $movie['countries'] ?? 'đang thiếu' }}
            </p>
            <div class="flex justify-between items-center mb-3">
                <span class="text-primary">★ {{ $movie['vote_average'] ?? 'đang thiếu' }}</span>
                <div class="flex space-x-1">
                    <button class="like-btn text-gray-400 hover:text-accent transition-colors">
                        <i class="fas fa-heart"></i>
                    </button>
                    <button class="save-btn text-gray-400 hover:text-primary transition-colors">
                        <i class="fas fa-bookmark"></i>
                    </button>
                </div>
            </div>
            <div class="flex space-x-2">
                <a href="{{ url('xem/' . $movie['slug'] . '/' . ($movie['first_chap'] ?? 'tap-01')) }}"
                   class="bg-accent hover:bg-red-600 px-3 py-1 rounded text-sm transition-colors">
                    Xem
                </a>
                <a href="{{ url('chi-tiet/' . $movie['slug']) }}"
                   class="bg-primary text-black hover:bg-yellow-400 px-3 py-1 rounded text-sm transition-colors">
                    Chi tiết
                </a>
            </div>
        </div>
    </div>
</div>
@endforeach



                        </div>
                        <div class="swiper-button-next"></div>
                        <div class="swiper-button-prev"></div>
                    </div>
                </div>

                <!-- Comingsoon Movies Section with Swiper -->
                <div class="widget mb-6">

                    <div class="widget-title flex items-center justify-between">
                        <a href="category.html" class="flex items-center text-md text-primary">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-calendar-alt text-primary mr-2"></i>
                                Phim Sắp Chiếu
                                <i class="fas fa-angle-right ml-1 text-md text-primary"></i>
                            </div>
                        </a>
                    </div>
                    <div class="swiper genre-swiper">
                        <div class="swiper-wrapper">

                            <div class="swiper-slide">
                                <div class="relative rounded-lg overflow-hidden">
                                    <!-- Ảnh nền -->
                                    <img src="images/thumb1.webp" alt="Marvel's Hit-Monkey"
                                        class="w-full aspect-[16/9] object-cover">

                                    <!-- Overlay Gradient -->
                                    <div
                                        class="absolute bottom-0 left-0 w-full h-1/2 bg-gradient-to-t from-[#0f0f1b] to-transparent">
                                    </div>

                                    <!-- Nội dung -->
                                    <div class="absolute bottom-0 left-0 w-full p-4 text-white">
                                        <h3 class="text-base font-semibold line-clamp-1">Marvel's Hit-Monkey</h3>
                                        <p class="text-sm text-yellow-400 line-clamp-1">Marvel's Hit-Monkey</p>
                                    </div>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="relative rounded-lg overflow-hidden">
                                    <!-- Ảnh nền -->
                                    <img src="images/thumb17.webp" alt="Marvel's Hit-Monkey"
                                        class="w-full aspect-[16/9] object-cover">

                                    <!-- Overlay Gradient -->
                                    <div
                                        class="absolute bottom-0 left-0 w-full h-1/2 bg-gradient-to-t from-[#0f0f1b] to-transparent">
                                    </div>

                                    <!-- Nội dung -->
                                    <div class="absolute bottom-0 left-0 w-full p-4 text-white">
                                        <h3 class="text-base font-semibold line-clamp-1">Marvel's Hit-Monkey</h3>
                                        <p class="text-sm text-yellow-400 line-clamp-1">Marvel's Hit-Monkey</p>
                                    </div>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="relative rounded-lg overflow-hidden">
                                    <!-- Ảnh nền -->
                                    <img src="images/thumb15.webp" alt="Marvel's Hit-Monkey"
                                        class="w-full aspect-[16/9] object-cover">

                                    <!-- Overlay Gradient -->
                                    <div
                                        class="absolute bottom-0 left-0 w-full h-1/2 bg-gradient-to-t from-[#0f0f1b] to-transparent">
                                    </div>

                                    <!-- Nội dung -->
                                    <div class="absolute bottom-0 left-0 w-full p-4 text-white">
                                        <h3 class="text-base font-semibold line-clamp-1">Marvel's Hit-Monkey</h3>
                                        <p class="text-sm text-yellow-400 line-clamp-1">Marvel's Hit-Monkey</p>
                                    </div>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="relative rounded-lg overflow-hidden">
                                    <!-- Ảnh nền -->
                                    <img src="images/thumb5.webp" alt="Marvel's Hit-Monkey"
                                        class="w-full aspect-[16/9] object-cover">

                                    <!-- Overlay Gradient -->
                                    <div
                                        class="absolute bottom-0 left-0 w-full h-1/2 bg-gradient-to-t from-[#0f0f1b] to-transparent">
                                    </div>

                                    <!-- Nội dung -->
                                    <div class="absolute bottom-0 left-0 w-full p-4 text-white">
                                        <h3 class="text-base font-semibold line-clamp-1">Marvel's Hit-Monkey</h3>
                                        <p class="text-sm text-yellow-400 line-clamp-1">Marvel's Hit-Monkey</p>
                                    </div>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="relative rounded-lg overflow-hidden">
                                    <!-- Ảnh nền -->
                                    <img src="images/thumb7.webp" alt="Marvel's Hit-Monkey"
                                        class="w-full aspect-[16/9] object-cover">

                                    <!-- Overlay Gradient -->
                                    <div
                                        class="absolute bottom-0 left-0 w-full h-1/2 bg-gradient-to-t from-[#0f0f1b] to-transparent">
                                    </div>

                                    <!-- Nội dung -->
                                    <div class="absolute bottom-0 left-0 w-full p-4 text-white">
                                        <h3 class="text-base font-semibold line-clamp-1">Marvel's Hit-Monkey</h3>
                                        <p class="text-sm text-yellow-400 line-clamp-1">Marvel's Hit-Monkey</p>
                                    </div>
                                </div>
                            </div>


                        </div>
                        <div class="swiper-button-next"></div>
                        <div class="swiper-button-prev"></div>
                    </div>
                </div>
            </div>

            <!-- Right Sidebar (2 columns) -->
            <div class="col-span-12 2xl:col-span-2">
                <div class="grid grid-cols-1 md:grid-cols-3 2xl:grid-cols-1 gap-6">
                    <!-- Coming Soon Widget -->
                    <div class="widget">
                        <div class="widget-title">
                            <i class="fas fa-calendar-alt text-primary"></i>
                            Phim Sắp Ra Mắt
                        </div>
                        <div class="space-y-3">
                            <div class="notification-item">
                                <h4 class="text-sm font-semibold text-primary">
                                    Spider-Man: Across the Spider-Verse
                                </h4>
                                <p class="text-xs text-gray-400">15/06/2024</p>
                            </div>
                            <div class="notification-item">
                                <h4 class="text-sm font-semibold text-primary">Fast X</h4>
                                <p class="text-xs text-gray-400">20/06/2024</p>
                            </div>
                            <div class="notification-item">
                                <h4 class="text-sm font-semibold text-primary">
                                    Indiana Jones 5
                                </h4>
                                <p class="text-xs text-gray-400">30/06/2024</p>
                            </div>
                        </div>
                    </div>

                    <!-- Top Genres Widget -->
                    <div class="widget">
                        <div class="widget-title">
                            <i class="fas fa-tags text-accent"></i>
                            Thể Loại Phổ Biến
                        </div>
                        <div class="space-y-2">
                            <div class="flex justify-between items-center p-2 bg-dark-bg rounded-lg">
                                <span class="text-sm">Hành Động</span>
                                <span class="text-xs bg-accent px-2 py-1 rounded">2,456</span>
                            </div>
                            <div class="flex justify-between items-center p-2 bg-dark-bg rounded-lg">
                                <span class="text-sm">Kinh Dị</span>
                                <span class="text-xs bg-primary text-black px-2 py-1 rounded">1,892</span>
                            </div>
                            <div class="flex justify-between items-center p-2 bg-dark-bg rounded-lg">
                                <span class="text-sm">Lãng Mạn</span>
                                <span class="text-xs bg-pink-500 px-2 py-1 rounded">1,634</span>
                            </div>
                            <div class="flex justify-between items-center p-2 bg-dark-bg rounded-lg">
                                <span class="text-sm">Hài Kịch</span>
                                <span class="text-xs bg-green-500 px-2 py-1 rounded">1,423</span>
                            </div>
                        </div>
                    </div>

                    <!-- Social Media Widget -->
                    <div class="widget">
                        <div class="widget-title">
                            <i class="fas fa-share-alt text-primary"></i>
                            Theo Dõi Chúng Tôi
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <a href="#"
                                class="flex items-center justify-center p-3 bg-blue-600 rounded-lg hover:bg-blue-700 transition-colors">
                                <i class="fab fa-facebook text-xl"></i>
                            </a>
                            <a href="#"
                                class="flex items-center justify-center p-3 bg-blue-400 rounded-lg hover:bg-blue-500 transition-colors">
                                <i class="fab fa-twitter text-xl"></i>
                            </a>
                            <a href="#"
                                class="flex items-center justify-center p-3 bg-red-600 rounded-lg hover:bg-red-700 transition-colors">
                                <i class="fab fa-youtube text-xl"></i>
                            </a>
                            <a href="#"
                                class="flex items-center justify-center p-3 bg-pink-600 rounded-lg hover:bg-pink-700 transition-colors">
                                <i class="fab fa-instagram text-xl"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Recent Reviews Widget -->
                    <div class="widget">
                        <div class="widget-title">
                            <i class="fas fa-star text-primary"></i>
                            Đánh Giá Mới Nhất
                        </div>
                        <div class="space-y-3">
                            <div class="p-3 bg-dark-bg rounded-lg">
                                <div class="flex items-center space-x-2 mb-2">
                                    <img src="/placeholder.svg?height=24&width=24&text=User" alt="User"
                                        class="w-6 h-6 rounded-full object-cover" />
                                    <span class="text-sm font-semibold text-primary">MovieLover</span>
                                    <div class="text-xs text-primary">★★★★★</div>
                                </div>
                                <p class="text-xs text-gray-300">
                                    "Squid Game thật sự xuất sắc!"
                                </p>
                            </div>

                            <div class="p-3 bg-dark-bg rounded-lg">
                                <div class="flex items-center space-x-2 mb-2">
                                    <img src="/placeholder.svg?height=24&width=24&text=User" alt="User"
                                        class="w-6 h-6 rounded-full object-cover" />
                                    <span class="text-sm font-semibold text-primary">CinemaFan</span>
                                    <div class="text-xs text-primary">★★★★☆</div>
                                </div>
                                <p class="text-xs text-gray-300">
                                    "Kingdom có cốt truyện hấp dẫn"
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Links Widget -->
                    <div class="widget">
                        <div class="widget-title">
                            <i class="fas fa-link text-accent"></i>
                            Liên Kết Nhanh
                        </div>
                        <div class="space-y-2">
                            <a href="#"
                                class="block p-2 bg-dark-bg rounded-lg hover:bg-gray-800 transition-colors text-sm">
                                <i class="fas fa-question-circle mr-2 text-primary"></i>Hỗ Trợ
                            </a>
                            <a href="#"
                                class="block p-2 bg-dark-bg rounded-lg hover:bg-gray-800 transition-colors text-sm">
                                <i class="fas fa-shield-alt mr-2 text-primary"></i>Chính Sách
                            </a>
                            <a href="#"
                                class="block p-2 bg-dark-bg rounded-lg hover:bg-gray-800 transition-colors text-sm">
                                <i class="fas fa-envelope mr-2 text-primary"></i>Liên Hệ
                            </a>
                            <a href="#"
                                class="block p-2 bg-dark-bg rounded-lg hover:bg-gray-800 transition-colors text-sm">
                                <i class="fas fa-mobile-alt mr-2 text-primary"></i>Ứng Dụng
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('js/config.js') }}"></script>
    <script src="{{ asset('js/layout.js') }}"></script>
    <script src="{{ asset('js/index.js') }}"></script>
@endsection
