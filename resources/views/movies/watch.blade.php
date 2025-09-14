@extends('layouts.app')

@section('title', $movie->name . ' - ' . $episode->name)


@section('styles')
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/watch_styles.css') }}">
@endsection


@section('content')
    <!-- Main Container -->
<div class="container px-4 py-6 mx-auto">
    
    <!-- Breadcrumb -->
    <nav class="flex items-center mb-6 space-x-2">
       <!-- Nút quay lại -->
            <div class="absolute top-0 left-0 right-0 z-30 flex items-center justify-between p-4">
                <a href="detail.html" class="flex items-center gap-2">
                    <i class="fas fa-arrow-left"></i>
                    <span>Quay lại</span>
                </a>
            </div>
    </nav>

    <div class="grid gap-6 lg:grid-cols-4">
        
        <!-- Main Video Section -->
        <div class="lg:col-span-3">
            
            <!-- Video Player -->
            <div class="p-0 overflow-hidden widget">
                <div class="video-container">
                    <!-- Video Player -->
                    <iframe 
                        class="video-player" 
                        src="{{ $episode->link_embed ?? 'đang thiếu' }}"
                        allowfullscreen>
                    </iframe>
                    
                    <!-- Custom Video Controls -->
                    <!-- <div class="video-controls">
                        <div class="progress-bar" onclick="seekVideo(event)">
                            <div class="progress-fill"></div>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-4">
                                <button class="text-white transition-colors hover:text-primary" onclick="togglePlay()">
                                    <i class="text-xl fas fa-play" id="playBtn"></i>
                                </button>
                                <button class="text-white transition-colors hover:text-primary" onclick="toggleMute()">
                                    <i class="text-lg fas fa-volume-up" id="volumeBtn"></i>
                                </button>
                                <span class="text-sm">25:30 / 54:12</span>
                            </div>
                            <div class="flex items-center space-x-3">
                                <select class="text-sm quality-selector">
                                    <option value="1080p">1080p HD</option>
                                    <option value="720p">720p HD</option>
                                    <option value="480p">480p</option>
                                    <option value="360p">360p</option>
                                </select>
                                <button class="text-white transition-colors hover:text-primary" onclick="toggleFullscreen()">
                                    <i class="text-lg fas fa-expand"></i>
                                </button>
                            </div>
                        </div>
                    </div> -->
                </div>
            </div>

            <!-- Movie Info & Actions -->
            <div class="widget">
                <div class="flex flex-col gap-4 xl:flex-row lg:items-center lg:justify-between">
                    <div class="flex-1">
                        <!-- Tên phim -->
                        <h1 class="mb-2 text-2xl font-semibold lg:text-2xl text-primary">
                            {{ $detail->name ?? 'đang thiếu' }} - {{ $detail->origin_name ?? 'đang thiếu' }}
                        </h1>

                        <!-- Nội dung -->
                        <p class="mb-4 text-gray-400">
                            {{ $detail->content ?? 'đang thiếu' }}
                        </p>
                        
                        <div class="flex flex-wrap items-center gap-4 text-sm">
                            <!-- Rating -->
                            <div class="flex items-center">
                                <i class="mr-1 fas fa-star text-primary"></i>
                                <span class="font-bold text-primary">{{ $detail->vote_average ?? 'đang thiếu' }}</span>
                                <span class="ml-1 text-gray-400">({{ $detail->vote_count ?? 'đang thiếu' }} lượt đánh giá)</span>
                            </div>

                            <!-- Thời lượng -->
                            <div class="flex items-center text-gray-400">
                                <i class="mr-1 fas fa-clock"></i>
                                <span>{{ $detail->time ?? 'đang thiếu' }}</span>
                            </div>

                            <!-- Năm phát hành -->
                            <div class="flex items-center text-gray-400">
                                <i class="mr-1 fas fa-calendar"></i>
                                <span>{{ $detail->year ?? 'đang thiếu' }}</span>
                            </div>

                            <!-- Lượt xem -->
                            <div class="flex items-center text-gray-400">
                                <i class="mr-1 fas fa-eye"></i>
                                <span>{{ $detail->view ?? 'đang thiếu' }} lượt xem</span>
                            </div>
                        </div>
                    </div>

                    
                    <!-- Action Buttons -->
                    <div class="flex flex-wrap gap-3">
                        <button class="px-4 py-2 transition-colors bg-gray-700 rounded-lg action-btn hover:bg-gray-600" onclick="toggleLike(this)">
                            <i class="mr-2 fas fa-heart"></i>Thích
                        </button>
                        <button class="px-4 py-2 transition-colors bg-gray-700 rounded-lg action-btn hover:bg-gray-600" onclick="toggleSave(this)">
                            <i class="mr-2 fas fa-bookmark"></i>Lưu
                        </button>
                        <button class="px-4 py-2 transition-colors bg-gray-700 rounded-lg action-btn hover:bg-gray-600" onclick="shareMovie()">
                            <i class="mr-2 fas fa-share"></i>Chia sẻ
                        </button>
                        <button class="px-4 py-2 transition-colors bg-gray-700 rounded-lg action-btn hover:bg-gray-600" onclick="downloadMovie()">
                            <i class="mr-2 fas fa-download"></i>Tải về
                        </button>
                        <button class="px-4 py-2 transition-colors bg-gray-700 rounded-lg action-btn hover:bg-gray-600" onclick="reportMovie()">
                            <i class="mr-2 fas fa-flag"></i>Báo lỗi
                        </button>
                    </div>
                </div>
            </div>

            <!-- Server Selection -->
            <div class="widget">
                <div class="widget-title">
                    <i class="fas fa-server text-accent"></i>
                    Chọn Server
                </div>
                <div class="flex flex-wrap gap-3">
                    <button class="server-tab active" onclick="switchServer(this, 'server1')">
                        <i class="mr-2 fas fa-play-circle"></i>Server 1
                    </button>
                    <button class="server-tab" onclick="switchServer(this, 'server2')">
                        <i class="mr-2 fas fa-play-circle"></i>Server 2
                    </button>
                    <button class="server-tab" onclick="switchServer(this, 'server3')">
                        <i class="mr-2 fas fa-play-circle"></i>Server 3
                    </button>
                    <button class="server-tab" onclick="switchServer(this, 'backup')">
                        <i class="mr-2 fas fa-shield-alt"></i>Server Dự Phòng
                    </button>
                </div>
            </div>

            <!-- Episode List -->
            <div class="widget">
                <div class="widget-title">
                    <i class="fas fa-list text-accent"></i>
                    Danh sách tập phim
                </div>
                {{-- <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3"> --}}
                    
                    <div id="episodes" class="tab-content active">
                        <div class="grid gap-2 md:grid-cols-5 lg:grid-cols-6">
                            @foreach ($episodes as $ep)
                                <a href="{{ url('xem/' . ($ep->movie_slug ?? 'dang-thieu') . '/' . ($ep->episode_slug ?? 'dang-thieu')) }}"
                                class="block p-3 text-sm font-semibold rounded 
                                        {{ (isset($episode) && $episode->episode_slug === $ep->episode_slug) 
                                            ? 'bg-accent text-black active' 
                                            : 'bg-dark-bg text-primary hover:bg-gray-800' }}">
                                    
                                    {{ $ep->name ?? 'đang thiếu' }}

                                    {{-- @if (isset($episode) && $episode->episode_slug === $ep->episode_slug)
                                        <span class="ml-2 text-xs font-bold text-black px-2 py-1 rounded bg-yellow-400">
                                            Đang xem
                                        </span>
                                    @endif --}}
                                </a>
                            @endforeach
                        </div>
                    </div>

                {{-- </div> --}}
            </div>

            <!-- Comments Section -->
            <div class="widget">
                <div class="widget-title">
                    <i class="fas fa-comments text-accent"></i>
                    Bình luận (234)
                </div>
                
                <!-- Comment Form -->
                <div class="p-4 mb-6 rounded-lg bg-dark-bg">
                    <div class="flex items-start space-x-3">
                        <img src="images/author.jpg" alt="User Avatar" class="object-cover w-10 h-10 rounded-full">
                        <div class="flex-1">
                            <textarea placeholder="Chia sẻ cảm nhận của bạn về tập phim này..." class="w-full px-4 py-3 text-white placeholder-gray-400 border border-gray-600 rounded-lg resize-none bg-dark-card focus:outline-none focus:border-primary" rows="3"></textarea>
                            <div class="flex items-center justify-between mt-3">
                                <div class="flex items-center space-x-2">
                                    <span class="text-sm text-gray-400">Đánh giá:</span>
                                    <div class="flex space-x-1">
                                        <i class="text-gray-400 cursor-pointer fas fa-star hover:text-primary rating-star" data-rating="1"></i>
                                        <i class="text-gray-400 cursor-pointer fas fa-star hover:text-primary rating-star" data-rating="2"></i>
                                        <i class="text-gray-400 cursor-pointer fas fa-star hover:text-primary rating-star" data-rating="3"></i>
                                        <i class="text-gray-400 cursor-pointer fas fa-star hover:text-primary rating-star" data-rating="4"></i>
                                        <i class="text-gray-400 cursor-pointer fas fa-star hover:text-primary rating-star" data-rating="5"></i>
                                    </div>
                                </div>
                                <button class="px-4 py-2 font-semibold text-black transition-colors rounded-lg bg-primary hover:bg-yellow-400">
                                    Gửi bình luận
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Comments List -->
                <div class="space-y-4">
                    <div class="p-4 rounded-lg comment-item">
                        <div class="flex items-start space-x-3">
                            <img src="images/author1.jpg" alt="User Avatar" class="object-cover w-10 h-10 rounded-full">
                            <div class="flex-1">
                                <div class="flex items-center mb-2 space-x-2">
                                    <h4 class="font-semibold text-primary">MovieFan2023</h4>
                                    <div class="flex text-sm text-primary">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                    </div>
                                    <span class="text-xs text-gray-500">1 giờ trước</span>
                                </div>
                                <p class="mb-3 text-gray-300">Tập đầu tiên thực sự ấn tượng! Cách xây dựng nhân vật và bối cảnh rất tuyệt vời.</p>
                                <div class="flex items-center space-x-4 text-sm">
                                    <button class="text-gray-400 transition-colors hover:text-primary">
                                        <i class="mr-1 fas fa-thumbs-up"></i>Thích (15)
                                    </button>
                                    <button class="text-gray-400 transition-colors hover:text-primary">
                                        <i class="mr-1 fas fa-reply"></i>Trả lời
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 rounded-lg comment-item">
                        <div class="flex items-start space-x-3">
                            <img src="images/author2.jpg" alt="User Avatar" class="object-cover w-10 h-10 rounded-full">
                            <div class="flex-1">
                                <div class="flex items-center mb-2 space-x-2">
                                    <h4 class="font-semibold text-primary">KDramaLover</h4>
                                    <div class="flex text-sm text-primary">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="far fa-star"></i>
                                    </div>
                                    <span class="text-xs text-gray-500">2 giờ trước</span>
                                </div>
                                <p class="mb-3 text-gray-300">Diễn xuất của Lee Jung-jae thật tuyệt vời. Cảm xúc được truyền tải rất chân thực.</p>
                                <div class="flex items-center space-x-4 text-sm">
                                    <button class="text-gray-400 transition-colors hover:text-primary">
                                        <i class="mr-1 fas fa-thumbs-up"></i>Thích (8)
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
        </div>

        <!-- Right Sidebar -->
        <div class="lg:col-span-1">
            
            <!-- Movie Information -->
            <div class="widget">
                <div class="widget-title">
                    <i class="fas fa-info-circle text-accent"></i>
                    Thông tin phim
                </div>
                <div class="space-y-4">
                    <!-- Poster -->
                    <div class="flex justify-center mb-4">
                        <img src="{{ $detail->poster_url ?? 'đang thiếu' }}" 
                            alt="{{ $detail->name ?? 'đang thiếu' }}" 
                            class="object-cover w-32 rounded-lg h-44">
                    </div>
                    
                    <!-- Tên phim -->
                    <div>
                        <h3 class="mb-2 font-semibold text-primary">
                            {{ $detail->name ?? 'đang thiếu' }}
                        </h3>
                        <p class="mb-3 text-sm text-gray-400">
                            {{ $detail->origin_name ?? 'đang thiếu' }}
                        </p>
                    </div>
                    
                    <!-- Thông tin -->
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-400">Đánh giá:</span>
                            <span class="font-bold text-primary">★ {{ $detail->vote_average ?? 'đang thiếu' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-400">Năm:</span>
                            <span class="text-white">{{ $detail->year ?? 'đang thiếu' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-400">Số tập:</span>
                            <span class="text-white">{{ $detail->episode_current ?? 'đang thiếu' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-400">Quốc gia:</span>
                            <span class="text-white">{{ $detail->country_name ?? 'đang thiếu' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-400">Thể loại:</span>
                            <span class="text-white">{{ $detail->category_name ?? 'đang thiếu' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-400">Chất lượng:</span>
                            <span class="text-white">{{ $detail->quality ?? 'đang thiếu' }}</span>
                        </div>
                    </div>
                    
                    <!-- Nút -->
                    <div class="pt-4">
                        <a href="{{ route('movie.detail', $detail->slug) }}" 
                        class="flex items-center justify-center w-full px-4 py-2 font-semibold text-black transition-colors rounded-lg bg-primary hover:bg-yellow-400">
                            <i class="mr-2 fas fa-info"></i>Chi tiết phim
                        </a>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="widget">
                <div class="widget-title">
                    <i class="fas fa-bolt text-accent"></i>
                    Thao tác nhanh
                </div>
                <div class="space-y-3">
                    <!-- Tập trước -->
                    @if ($prevEpisode)
                        <a href="{{ route('movie.watch', ['movie' => $movie->slug, 'episode' => $prevEpisode->episode_slug]) }}"
                        class="flex items-center justify-center w-full px-4 py-3 transition-colors bg-gray-700 rounded-lg hover:bg-gray-600">
                            <i class="mr-2 fas fa-step-backward"></i>Tập trước
                        </a>
                    @else
                        <button disabled
                        class="flex items-center justify-center w-full px-4 py-3 bg-gray-800 rounded-lg opacity-50 cursor-not-allowed">
                        <i class="mr-2 fas fa-step-backward"></i>Tập trước
                        </button>
                    @endif

                    <!-- Tập tiếp theo -->
                    @if ($nextEpisode)
                        <a href="{{ route('movie.watch', ['movie' => $movie->slug, 'episode' => $nextEpisode->episode_slug]) }}"
                        class="flex items-center justify-center w-full px-4 py-3 transition-colors rounded-lg bg-accent hover:bg-red-600">
                            <i class="mr-2 fas fa-step-forward"></i>Tập tiếp theo
                        </a>
                    @else
                        <button disabled
                        class="flex items-center justify-center w-full px-4 py-3 bg-gray-800 rounded-lg opacity-50 cursor-not-allowed">
                        <i class="mr-2 fas fa-step-forward"></i>Tập tiếp theo
                        </button>
                    @endif

                    <!-- Tập ngẫu nhiên -->
                    <a href="{{ route('movie.watch', ['movie' => $movie->slug, 'episode' => $randomEpisode->episode_slug]) }}"
                    class="flex items-center justify-center w-full px-4 py-3 font-semibold text-black transition-colors rounded-lg bg-primary hover:bg-yellow-400">
                        <i class="mr-2 fas fa-random"></i>Tập ngẫu nhiên
                    </a>
                </div>
            </div>

            <!-- Related Movies -->
            <div class="widget">
                <div class="widget-title">
                    <i class="fas fa-film text-accent"></i>
                    Phim liên quan
                </div>
                <div class="space-y-3">
                    @foreach ($relatedMovies as $rel)
                        <a href="{{ route('movie.detail', $rel['slug']) }}" 
                        class="flex items-center p-3 space-x-3 rounded-lg related-movie bg-dark-bg hover:bg-gray-800 transition-colors">

                            <!-- Poster -->
                            <img src="{{ $rel['poster_url'] ?? 'đang thiếu' }}" 
                                alt="{{ $rel['name'] ?? 'đang thiếu' }}" 
                                class="object-cover w-12 h-16 rounded">

                            <div class="flex-1">
                                <!-- Tên phim -->
                                <h4 class="text-sm font-semibold text-primary">
                                    {{ $rel['name'] ?? 'đang thiếu' }}
                                </h4>

                                <!-- Rating + năm -->
                                <p class="text-xs text-gray-400">
                                    ★ {{ $rel['vote_average'] ?? 'đang thiếu' }} • {{ $rel['year'] ?? 'đang thiếu' }}
                                </p>

                                <!-- Thể loại -->
                                <p class="text-xs text-gray-500">
                                    {{ $rel['categories'] ?? 'đang thiếu' }}
                                </p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
    <script src="{{ asset('js/layout.js') }}"></script>
    <script src="{{ asset('js/watch.js') }}"></script>
@endsection