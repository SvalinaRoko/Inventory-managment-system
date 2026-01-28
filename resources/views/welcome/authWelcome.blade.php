@extends('layouts.default')

@section('title', 'RabbitTrack')

@push('styles')
<link href="{{ asset('css/welcome.css') }}" rel="stylesheet">
<link href="{{ asset('css/defaults.css') }}" rel="stylesheet">
@endpush

@section('nav-links')
<li><a class="nav-link" href="{{route('about')}}">About us</a></li>
<li><a class="nav-link" href="{{route('products')}}">Products</a></li>
<li><a class="nav-link" href="{{route('product.create')}}">Create product</a></li>
@can('admin')
<li><a class="nav-link" href="{{route('suppliers')}}">Suppliers</a></li>
@endcan
@endsection

@section('hero')
@auth
<h1 class="heading-primary noselect">Welcome </h1>
<h1 class="heading-primary noselect"><span class=" user-name-cont">{{ Auth::user()->name }}</span></h1>
@endauth
@endsection