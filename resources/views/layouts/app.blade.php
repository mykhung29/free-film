<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Film Website')</title>
     <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <!-- Icon -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    {{-- ///cnd taiwind scripts --}}
    {{-- <script src="https://cdn.tailwindcss.com"></script> --}}

    @yield('styles')

</head>
<body>
    @include('components.header')

    <main class="container">
        @yield('content')
    </main>

    @include('components.footer')
    @yield('scripts')
    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
