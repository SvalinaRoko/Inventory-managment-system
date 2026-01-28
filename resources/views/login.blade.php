@extends('layouts.default')

@section('title','Login')

@push('styles')
<link href="{{ asset('css/login.css')}}" rel="stylesheet">
<link href="{{ asset('css/defaults.css')}}" rel="stylesheet">
@endpush

@section('nav-links')
<li><a class="nav-link" href="{{route('about')}}">About us</a></li>
<li><a class="nav-link" href="{{route('welcome')}}">Home</a></li>
<li><a class="nav-link" href="{{route('register')}}">Register</a></li>
@endsection

@section('hero')
<h2 class="heading-secondary">Log in</h2>
@endsection
@section('features')
<div class="login-form-container">
    <form class="login-form " action="{{ route ('process') }}" method="POST">
        @csrf
        <div>
            <label>Email
                <input type="email" name="email" id="email" value="{{old ('email')}}" maxlength="40">
            </label>
            @error('email')
            <p class="error">{{$message}}</p>
            @enderror
        </div>
        <div>
            <label>Password
                <input type="password" name="password" id="password">
            </label>
                @error('password')
                <p class="error">{{$message}}</p>
                @enderror
        </div>
        <input class="submit-btn" type="submit" value="Submit">
    </form>
</div>
@endsection