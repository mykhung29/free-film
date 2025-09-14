@extends('layouts.app')

@section('title', 'Đăng nhập')

@section('content')
    <h1>Đăng nhập</h1>

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div>
            <label>Email:</label>
            <input type="email" name="email" value="{{ old('email') }}" required>
            @error('email')
                <div>{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label>Mật khẩu:</label>
            <input type="password" name="password" required>
            @error('password')
                <div>{{ $message }}</div>
            @enderror
        </div>

        <div>
            <input type="checkbox" name="remember"> Ghi nhớ đăng nhập
        </div>

        <button type="submit">Đăng nhập</button>
    </form>
@endsection
