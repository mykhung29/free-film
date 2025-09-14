@extends('layouts.app')

@section('title', 'Tìm kiếm: ' . $q)

@section('content')
    <h1>Kết quả tìm kiếm cho: {{ $q }}</h1>

    <form action="{{ route('search') }}" method="get">
        <input type="text" name="q" value="{{ $q }}" placeholder="Nhập từ khóa...">
        <button type="submit">Tìm</button>
    </form>

    <ul>
        @forelse ($movies as $movie)
            <li><a href="{{ route('movie.detail', $movie) }}">{{ $movie->title }}</a></li>
        @empty
            <li>Không tìm thấy phim nào.</li>
        @endforelse
    </ul>

    {{ $movies->links() }}
@endsection
