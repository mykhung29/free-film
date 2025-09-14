@extends('layouts.app')

@section('title', $movie->title)

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/detail_styles.css') }}">
@endsection


@section('content')
    <!-- Thumbnail Section (ảnh nằm dưới, có hiệu ứng mờ dần) -->
    <div class="thumbnail-section relative h-60 md:h-72 lg:h-[1000px] overflow-hidden">
        <!-- Nút quay lại -->
        <div class="absolute top-0 left-0 right-0 z-30 flex items-center justify-between p-4">
            <a href="{{ url('/') }}" class="flex items-center gap-2">
                <i class="fas fa-arrow-left"></i>
                <span>Quay lại</span>
            </a>
        </div>

        <!-- Ảnh nền -->
        <img src="{{ $detail->thumb_url ?? ($detail->poster_url ?? 'đang thiếu') }}" alt="{{ $detail->name ?? 'đang thiếu' }}"
            class="absolute inset-0 z-0 object-cover w-full h-full">

        <!-- Overlay chấm bi -->
        <div
            class="absolute inset-0 z-10 pointer-events-none bg-[radial-gradient(gray_5px,transparent_5px)] bg-[length:10px_10px] opacity-15">
        </div>

        <!-- Overlay gradient mờ dần từ dưới lên -->
        <div class="absolute inset-0 z-20 bg-gradient-to-t from-black via-black/60 to-transparent"></div>
    </div>


    <!-- Movie Information (Left 3 columns) -->
    <div class="relative -mt-24 lg:-mt-[45rem] mb-8 z-20">
        <div class="mx-auto widget w-fit">
            <div class="bg-dark-card/90 backdrop-blur-sm rounded-xl pt-28 lg:pt-52">

                <!-- Mobile Layout -->
                <div class="block text-center lg:hidden">
                    <h2 class="mt-8 mb-4 text-xl font-bold text-primary">{{ $detail->name ?? 'đang thiếu' }}</h2>

                    <!-- Rating -->
                    <div class="flex items-center justify-center gap-2 mb-4">
                        <div class="text-lg text-primary">★★★★★</div>
                        <span class="text-lg font-bold text-primary">
                            {{ $detail->vote_average ?? 'đang thiếu' }}
                        </span>
                        <span class="text-sm text-gray-400">
                            ({{ $detail->vote_count ?? 'đang thiếu' }})
                        </span>
                    </div>

                    <!-- Tags -->
                    <div class="flex flex-wrap justify-center gap-2 mb-4">
                        <span class="px-3 py-1 text-xs rounded-full bg-accent">
                            {{ $detail->quality ?? 'đang thiếu' }}
                        </span>
                        <span class="px-3 py-1 text-xs bg-gray-700 rounded-full">
                            {{ $detail->year ?? 'đang thiếu' }}
                        </span>
                        <span class="px-3 py-1 text-xs bg-gray-700 rounded-full">
                            {{ $detail->episode_current ?? 'đang thiếu' }}
                        </span>
                        <span class="px-3 py-1 text-xs bg-gray-700 rounded-full">
                            {{ $detail->country_name ?? 'đang thiếu' }}
                        </span>
                    </div>

                    <!-- Genres -->
                    <div class="flex flex-wrap justify-center gap-2 mb-4">
                        @foreach (explode(',', $detail->category_name ?? 'đang thiếu') as $genre)
                            <span class="px-3 py-1 text-xs font-semibold text-black rounded-full bg-primary">
                                {{ trim($genre) }}
                            </span>
                        @endforeach
                    </div>

                    <!-- Description -->
                    <div class="mb-6 text-left">
                        <p class="mb-3 text-sm leading-relaxed text-gray-300" id="description-mobile">
                            {!! $detail->content ?? 'đang thiếu' !!}
                        </p>
                        <button onclick="toggleDescriptionMobile()"
                            class="text-sm font-semibold transition-colors text-primary hover:text-yellow-400"
                            id="toggleBtn-mobile">
                            Xem thêm <i class="ml-1 fas fa-chevron-down"></i>
                        </button>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex justify-center gap-3">
                        <a href="{{ url('xem/' . $detail->slug . '/' . ($detail->first_chap ?? 'tap-01')) }}"
                            class="flex items-center px-4 py-2 text-sm font-semibold transition-colors rounded-lg bg-accent hover:bg-red-600">
                            <i class="mr-2 fas fa-play"></i>Xem
                        </a>
                        <button
                            class="px-4 py-2 text-sm font-semibold text-black transition-colors rounded-lg bg-primary hover:bg-yellow-400">
                            <i class="mr-2 fas fa-plus"></i>List
                        </button>
                        <button class="px-3 py-2 transition-colors bg-gray-700 rounded-lg hover:bg-gray-600">
                            <i class="fas fa-heart"></i>
                        </button>
                        <button class="px-3 py-2 transition-colors bg-gray-700 rounded-lg hover:bg-gray-600">
                            <i class="fas fa-share"></i>
                        </button>
                    </div>
                </div>

                <!-- Desktop Layout -->
                <div class="hidden lg:block">
                    <div class="items-center gap-8">
                        <div class="flex flex-col items-center justify-center">
                            <h2 class="mb-4 text-3xl font-bold text-primary">{{ $detail->name ?? 'đang thiếu' }}</h2>

                            <!-- Action Buttons -->
                            <div class="flex flex-col flex-wrap gap-4">
                                <a href="{{ url('xem/' . $detail->slug . '/' . ($detail->first_chap ?? 'tap-01')) }}"
                                    class="flex items-center justify-center px-6 py-3 font-semibold transition-colors rounded-lg bg-accent hover:bg-red-600">
                                    <i class="mr-2 fas fa-play"></i>Xem Ngay
                                </a>
                                <div>
                                    <button
                                        class="px-4 py-3 transition-colors bg-gray-700 rounded-lg hover:bg-gray-600 hover:text-accent">
                                        <i class="fas fa-heart"></i>
                                    </button>
                                    <button
                                        class="px-4 py-3 transition-colors bg-gray-700 rounded-lg hover:bg-gray-600 hover:text-blue-400">
                                        <i class="fas fa-share"></i>
                                    </button>
                                    <button
                                        class="px-4 py-3 transition-colors bg-gray-700 rounded-lg hover:bg-gray-600 hover:text-green-400">
                                        <i class="fas fa-download"></i>
                                    </button>
                                    <button
                                        class="px-4 py-3 transition-colors bg-gray-700 rounded-lg hover:bg-gray-600 hover:text-primary">
                                        <i class="fas fa-bookmark"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Rating -->
                            <div class="flex items-center gap-4 my-2">
                                <div class="flex items-center">
                                    <div class="mr-3 text-2xl text-primary">★★★★★</div>
                                    <span class="text-2xl font-bold text-primary">
                                        {{ $detail->vote_average ?? 'đang thiếu' }}
                                    </span>
                                    <span class="ml-3 text-gray-400">
                                        ({{ $detail->vote_count ?? 'đang thiếu' }} đánh giá)
                                    </span>
                                </div>
                            </div>

                            <!-- Info Tags -->
                            <div class="flex flex-wrap gap-2 mb-2">
                                <span class="px-4 py-2 text-sm font-semibold rounded-full bg-accent">
                                    {{ $detail->quality ?? 'đang thiếu' }}
                                </span>
                                <span class="px-4 py-2 text-sm bg-gray-700 rounded-full">
                                    {{ $detail->year ?? 'đang thiếu' }}
                                </span>
                                <span class="px-4 py-2 text-sm bg-gray-700 rounded-full">
                                    {{ $detail->episode_current ?? 'đang thiếu' }}
                                </span>
                                <span class="px-4 py-2 text-sm bg-gray-700 rounded-full">
                                    {{ $detail->country_name ?? 'đang thiếu' }}
                                </span>
                            </div>

                            <!-- Genres -->
                            <div class="flex flex-wrap gap-2 mb-2">
                                @foreach (explode(',', $detail->category_name ?? 'đang thiếu') as $genre)
                                    <span class="px-4 py-2 text-sm font-semibold text-black rounded-full bg-primary">
                                        {{ trim($genre) }}
                                    </span>
                                @endforeach
                            </div>

                            <!-- Description -->
                            <div class="max-w-2xl mb-8 text-center">
                                <p class="mb-4 leading-relaxed text-gray-300" id="description-desktop">
                                    {!! $detail->content ?? 'đang thiếu' !!}
                                </p>
                                <button onclick="toggleDescriptionDesktop()"
                                    class="text-sm font-semibold transition-colors text-primary hover:text-yellow-400"
                                    id="toggleBtn-desktop">
                                    Xem thêm <i class="ml-1 fas fa-chevron-down"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Floating Movie Poster -->
            <div class="absolute top-0 z-20 transform -translate-x-1/2 -translate-y-1/2 left-1/2">
                <div class="w-48 movie-poster sm:w-56 lg:w-64 xl:w-72">
                    <img src="{{ $detail->poster_url ?? 'đang thiếu' }}" alt="{{ $detail->name ?? 'đang thiếu' }}"
                        class="w-full aspect-[3/4] rounded-xl shadow-2xl border-4 border-primary/20">
                </div>
            </div>
        </div>
    </div>


    <script>
        // Toggle description for mobile
        function toggleDescriptionMobile() {
            const description = document.getElementById('description-mobile');
            const fullDescription = document.getElementById('fullDescription-mobile');
            const toggleBtn = document.getElementById('toggleBtn-mobile');

            if (fullDescription.classList.contains('hidden')) {
                fullDescription.classList.remove('hidden');
                description.classList.add('hidden');
                toggleBtn.innerHTML = 'Thu gọn <i class="ml-1 fas fa-chevron-up"></i>';
            } else {
                fullDescription.classList.add('hidden');
                description.classList.remove('hidden');
                toggleBtn.innerHTML = 'Xem thêm <i class="ml-1 fas fa-chevron-down"></i>';
            }
        }

        // Toggle description for desktop
        function toggleDescriptionDesktop() {
            const description = document.getElementById('description-desktop');
            const fullDescription = document.getElementById('fullDescription-desktop');
            const toggleBtn = document.getElementById('toggleBtn-desktop');

            if (fullDescription.classList.contains('hidden')) {
                fullDescription.classList.remove('hidden');
                description.classList.add('hidden');
                toggleBtn.innerHTML = 'Thu gọn <i class="ml-1 fas fa-chevron-up"></i>';
            } else {
                fullDescription.classList.add('hidden');
                description.classList.remove('hidden');
                toggleBtn.innerHTML = 'Xem thêm <i class="ml-1 fas fa-chevron-down"></i>';
            }
        }
    </script>

    <!-- Main Container -->
    <div class="px-4 py-6 mx-auto">

        <!-- Bottom Section with Sidebars and Tabs -->
        <div class="grid gap-3 lg:grid-cols-8 xl:grid-cols-6">

            <!-- Left Sidebar - Top Phim Tuần -->
            <div class="lg:col-span-2 xl:col-span-1">
                <div class="widget">
                    <div class="widget-title">
                        <i class="fas fa-fire text-accent"></i>
                        Top Phim Tuần
                    </div>
                    <div class="space-y-3">
                        @foreach ($topMovies as $movie)
                            <a href="{{ route('movie.detail', $movie->slug) }}" class="trending-item block">
                                <!-- Ảnh -->
                                <img src="{{ $movie->poster_url ?? 'đang thiếu' }}" 
                                    alt="{{ $movie->name ?? 'đang thiếu' }}" 
                                    class="w-12 aspect-[3/4] object-cover rounded">

                                <div class="flex-1">
                                    <!-- Tên phim -->
                                    <h4 class="text-sm font-semibold text-primary">
                                        {{ $movie->name ?? 'đang thiếu' }}
                                    </h4>

                                    <!-- Rating -->
                                    <p class="text-xs text-gray-400">
                                        ★ {{ $movie->vote_average ?? 'đang thiếu' }}
                                    </p>
                                </div>

                                <!-- Thứ hạng -->
                                <span class="text-sm font-bold text-accent">#{{ $loop->iteration }}</span>
                            </a>
                        @endforeach

                    </div>
                </div>
            </div>

            <!-- Center Content - Tabs -->
            <div class="lg:col-span-4 xl:col-span-4">
                <div class="widget">
                    <!-- Tab Navigation -->
                    <div class="flex flex-wrap mb-6 border-b border-gray-600">
                        <button class="px-6 py-3 font-semibold border-b-2 tab-btn border-primary text-primary"
                            data-tab="episodes">
                            <i class="mr-2 fas fa-list"></i>Danh sách tập
                        </button>
                        <button
                            class="px-6 py-3 font-semibold text-gray-400 transition-colors border-b-2 border-transparent tab-btn hover:text-primary"
                            data-tab="comments">
                            <i class="mr-2 fas fa-comments"></i>Bình luận
                        </button>
                        <button
                            class="px-6 py-3 font-semibold text-gray-400 transition-colors border-b-2 border-transparent tab-btn hover:text-primary"
                            data-tab="gallery">
                            <i class="mr-2 fas fa-images"></i>Thư viện ảnh
                        </button>
                        <button
                            class="px-6 py-3 font-semibold text-gray-400 transition-colors border-b-2 border-transparent tab-btn hover:text-primary"
                            data-tab="cast">
                            <i class="mr-2 fas fa-users"></i>Diễn viên
                        </button>
                    </div>

                    <!-- Episodes Tab -->
                    <div id="episodes" class="tab-content active">
                        <div class="grid gap-2 md:grid-cols-2 lg:grid-cols-3">
                            @foreach ($episodes as $ep)
                                <a href="{{ url('xem/' . ($ep->movie_slug ?? 'dang-thieu') . '/' . ($ep->episode_slug ?? 'dang-thieu')) }}"
                                class="block p-3 text-sm font-semibold text-primary transition-colors rounded bg-dark-bg hover:bg-gray-800">
                                    {{ $ep->name ?? 'đang thiếu' }}
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <!-- Comments Tab -->
                    <div id="comments" class="tab-content">
                        <!-- Comment Form -->
                        <div class="p-6 mb-6 rounded-lg bg-dark-bg">
                            <h3 class="mb-4 text-lg font-semibold text-primary">Viết bình luận</h3>
                            <div class="flex items-start space-x-4">
                                <img src="images/author1.jpg" alt="User Avatar"
                                    class="object-cover w-10 h-10 rounded-full">
                                <div class="flex-1">
                                    <textarea placeholder="Chia sẻ cảm nhận của bạn về bộ phim..."
                                        class="w-full px-4 py-3 text-white placeholder-gray-400 border border-gray-600 rounded-lg resize-none bg-dark-card focus:outline-none focus:border-primary"
                                        rows="3"></textarea>
                                    <div class="flex items-center justify-between mt-3">
                                        <div class="flex items-center space-x-2">
                                            <span class="text-sm text-gray-400">Đánh giá:</span>
                                            <div class="flex space-x-1">
                                                <i class="text-gray-400 cursor-pointer fas fa-star hover:text-primary rating-star"
                                                    data-rating="1"></i>
                                                <i class="text-gray-400 cursor-pointer fas fa-star hover:text-primary rating-star"
                                                    data-rating="2"></i>
                                                <i class="text-gray-400 cursor-pointer fas fa-star hover:text-primary rating-star"
                                                    data-rating="3"></i>
                                                <i class="text-gray-400 cursor-pointer fas fa-star hover:text-primary rating-star"
                                                    data-rating="4"></i>
                                                <i class="text-gray-400 cursor-pointer fas fa-star hover:text-primary rating-star"
                                                    data-rating="5"></i>
                                            </div>
                                        </div>
                                        <button
                                            class="px-6 py-2 font-semibold text-black transition-colors rounded-lg bg-primary hover:bg-yellow-400">
                                            Gửi bình luận
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Comments List -->
                        <div class="space-y-4">
                            <div class="p-4 rounded-lg comment-item">
                                <div class="flex items-start space-x-4">
                                    <img src="images/author1.jpg" alt="User Avatar"
                                        class="object-cover w-10 h-10 rounded-full">
                                    <div class="flex-1">
                                        <div class="flex items-center mb-2 space-x-2">
                                            <h4 class="font-semibold text-primary">MovieLover2023</h4>
                                            <div class="flex text-sm text-primary">
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                            </div>
                                            <span class="text-xs text-gray-500">2 giờ trước</span>
                                        </div>
                                        <p class="mb-3 text-gray-300">Bộ phim thực sự xuất sắc! Cốt truyện hấp dẫn, diễn
                                            xuất tuyệt vời và thông điệp sâu sắc về xã hội hiện đại.</p>
                                        <div class="flex items-center space-x-4 text-sm">
                                            <button class="text-gray-400 transition-colors hover:text-primary">
                                                <i class="mr-1 fas fa-thumbs-up"></i>Thích (24)
                                            </button>
                                            <button class="text-gray-400 transition-colors hover:text-primary">
                                                <i class="mr-1 fas fa-reply"></i>Trả lời
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="p-4 rounded-lg comment-item">
                                <div class="flex items-start space-x-4">
                                    <img src="images/author2.jpg" alt="User Avatar"
                                        class="object-cover w-10 h-10 rounded-full">
                                    <div class="flex-1">
                                        <div class="flex items-center mb-2 space-x-2">
                                            <h4 class="font-semibold text-primary">CinemaFan</h4>
                                            <div class="flex text-sm text-primary">
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="far fa-star"></i>
                                            </div>
                                            <span class="text-xs text-gray-500">5 giờ trước</span>
                                        </div>
                                        <p class="mb-3 text-gray-300">Phim hay nhưng hơi bạo lực. Tuy nhiên, đó chính là
                                            điều làm nên sức hút của bộ phim.</p>
                                        <div class="flex items-center space-x-4 text-sm">
                                            <button class="text-gray-400 transition-colors hover:text-primary">
                                                <i class="mr-1 fas fa-thumbs-up"></i>Thích (12)
                                            </button>
                                            <button class="text-gray-400 transition-colors hover:text-primary">
                                                <i class="mr-1 fas fa-reply"></i>Trả lời
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="p-4 rounded-lg comment-item">
                                <div class="flex items-start space-x-4">
                                    <img src="images/author3.jpg" alt="User Avatar"
                                        class="object-cover w-10 h-10 rounded-full">
                                    <div class="flex-1">
                                        <div class="flex items-center mb-2 space-x-2">
                                            <h4 class="font-semibold text-primary">KDramaAddict</h4>
                                            <div class="flex text-sm text-primary">
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                            </div>
                                            <span class="text-xs text-gray-500">1 ngày trước</span>
                                        </div>
                                        <p class="mb-3 text-gray-300">Không thể tin được mình đã bỏ lỡ bộ phim này trong
                                            thời gian dài như vậy! Thực sự là một kiệt tác.</p>
                                        <div class="flex items-center space-x-4 text-sm">
                                            <button class="text-gray-400 transition-colors hover:text-primary">
                                                <i class="mr-1 fas fa-thumbs-up"></i>Thích (18)
                                            </button>
                                            <button class="text-gray-400 transition-colors hover:text-primary">
                                                <i class="mr-1 fas fa-reply"></i>Trả lời
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Load More Comments -->
                        <div class="mt-6 text-center">
                            <button class="px-6 py-3 transition-colors bg-gray-700 rounded-lg hover:bg-gray-600">
                                Xem thêm bình luận
                            </button>
                        </div>
                    </div>

                    <!-- Gallery Tab -->
                    <div id="gallery" class="tab-content">
                        <div class="grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-4">
                            <div class="gallery-item" onclick="openModal('images/movie1.webp')">
                                <img src="images/movie1.webp" alt="Behind the Scenes" class="object-cover w-full h-32">
                                <div class="gallery-overlay">
                                    <i class="text-2xl text-white fas fa-search-plus"></i>
                                </div>
                            </div>
                            <div class="gallery-item" onclick="openModal('images/movie12.webp')">
                                <img src="images/movie12.webp" alt="Behind the Scenes" class="object-cover w-full h-32">
                                <div class="gallery-overlay">
                                    <i class="text-2xl text-white fas fa-search-plus"></i>
                                </div>
                            </div>
                            <div class="gallery-item" onclick="openModal('images/thumb1.webp')">
                                <img src="images/thumb1.webp" alt="Character Poster" class="object-cover w-full h-32">
                                <div class="gallery-overlay">
                                    <i class="text-2xl text-white fas fa-search-plus"></i>
                                </div>
                            </div>
                            <div class="gallery-item" onclick="openModal('images/thumb2.webp')">
                                <img src="images/thumb2.webp" alt="Character Poster" class="object-cover w-full h-32">
                                <div class="gallery-overlay">
                                    <i class="text-2xl text-white fas fa-search-plus"></i>
                                </div>
                            </div>
                            <div class="gallery-item" onclick="openModal('images/thumb15.webp')">
                                <img src="images/thumb15.webp" alt="Set Photo" class="object-cover w-full h-32">
                                <div class="gallery-overlay">
                                    <i class="text-2xl text-white fas fa-search-plus"></i>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Cast Tab -->
                    <div id="cast" class="tab-content">
                        <div class="grid gap-6 md:grid-cols-2">
                            <div class="cast-member">
                                <img src="images/author1.jpg" alt="Lee Jung-jae"
                                    class="object-cover w-16 h-16 mr-4 rounded-full">
                                <div>
                                    <h4 class="text-lg font-semibold text-primary">Lee Jung-jae</h4>
                                    <p class="text-gray-400">Seong Gi-hun (Người chơi 456)</p>
                                    <p class="mt-1 text-sm text-gray-500">Diễn viên chính</p>
                                </div>
                            </div>

                            <div class="cast-member">
                                <img src="images/author2.jpg" alt="Park Hae-soo"
                                    class="object-cover w-16 h-16 mr-4 rounded-full">
                                <div>
                                    <h4 class="text-lg font-semibold text-primary">Park Hae-soo</h4>
                                    <p class="text-gray-400">Cho Sang-woo (Người chơi 218)</p>
                                    <p class="mt-1 text-sm text-gray-500">Diễn viên chính</p>
                                </div>
                            </div>

                            <div class="cast-member">
                                <img src="images/author3.jpg" alt="Wi Ha-jun"
                                    class="object-cover w-16 h-16 mr-4 rounded-full">
                                <div>
                                    <h4 class="text-lg font-semibold text-primary">Wi Ha-jun</h4>
                                    <p class="text-gray-400">Hwang Jun-ho</p>
                                    <p class="mt-1 text-sm text-gray-500">Diễn viên phụ</p>
                                </div>
                            </div>

                            <div class="cast-member">
                                <img src="images/author4.jpg" alt="Jung Ho-yeon"
                                    class="object-cover w-16 h-16 mr-4 rounded-full">
                                <div>
                                    <h4 class="text-lg font-semibold text-primary">Jung Ho-yeon</h4>
                                    <p class="text-gray-400">Kang Sae-byeok (Người chơi 067)</p>
                                    <p class="mt-1 text-sm text-gray-500">Diễn viên chính</p>
                                </div>
                            </div>


                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Sidebar - Phim Liên Quan -->
            <div class="lg:col-span-2 xl:col-span-1">
                <div class="widget">
                    <div class="widget-title">
                        <i class="fas fa-film text-accent"></i>
                        Phim Liên Quan
                    </div>
                    @foreach ($relatedMovies as $rel)
                        <a href="{{ route('movie.detail', $rel['slug']) }}" class="trending-item block">
                            <img src="{{ $rel['poster_url'] ?? 'đang thiếu' }}" 
                                alt="{{ $rel['name'] ?? 'đang thiếu' }}" 
                                class="object-cover w-12 h-16 rounded">

                            <div class="flex-1">
                                <!-- Tên phim -->
                                <h4 class="text-xs font-semibold text-primary">
                                    {{ $rel['name'] ?? 'đang thiếu' }}
                                </h4>

                                <!-- Rating + năm -->
                                <p class="text-xs text-gray-400">
                                    ★ {{ $rel['vote_average'] ?? 'đang thiếu' }} • {{ $rel['year'] ?? 'đang thiếu' }}
                                </p>
                            </div>
                        </a>
                    @endforeach

                </div>
            </div>
        </div>
    </div>

    <!-- Image Modal -->
    <div id="imageModal" class="modal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeModal()">&times;</span>
            <img id="modalImage" src="/placeholder.svg" alt="Gallery Image" class="max-w-full max-h-full">
        </div>
    </div>
@endsection


@section('scripts')
    <script src="{{ asset('js/layout.js') }}"></script>
    <script src="{{ asset('js/detail.js') }}"></script>
@endsection
