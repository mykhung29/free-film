@extends('layouts.app')

@section('title', $country->name)

@section('content')
    <h1>Quốc gia: {{ $country->name }}</h1>
    <ul>
        @foreach ($movies as $movie)
            <li><a href="{{ route('movie.detail', $movie) }}">{{ $movie->title }}</a></li>
        @endforeach
    </ul>

    {{ $movies->links() }}
@endsection
