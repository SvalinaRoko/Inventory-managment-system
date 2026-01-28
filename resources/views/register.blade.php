@extends('layouts.default')

@section('title','Register')

@push('styles')
<link href="{{ asset('css/register.css')}}" rel="stylesheet">
<link href="{{ asset('css/defaults.css')}}" rel="stylesheet">
@endpush

@section('nav-links')
<li><a class="nav-link" href="{{route('about')}}">About us</a></li>
<li><a class="nav-link" href="{{route('welcome')}}">Home</a></li>
@endsection

@section('hero')
<h2 class="heading-secondary">Register</h2>
@endsection
@section('features')
<div class="register-form-container">
    <form class="register-form " action="{{ route('create') }}" method="POST">
        @csrf
        <div>
            <label>Name
                <input type="text" name="name" id="name" value="{{ old('name')}}" maxlength="20">
            </label>
            @error('name')
            <p class="error">{{$message}}</p>
            @enderror
        </div>
        <div>
            <label>Surname
                <input type="surname" name="surname" id="surname" value="{{ old('surname')}}" maxlength="30">
            </label>
            @error('surname')
            <p class="error">{{$message}}</p>
            @enderror
        </div>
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