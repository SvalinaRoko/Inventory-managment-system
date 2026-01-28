@extends('layouts.default')

@section ('title' , 'Suppliers')

@push('styles')
<link href="{{ asset('css/defaults.css') }}" rel="stylesheet">
@endpush

@section('nav-links')
@auth
<li><a class="nav-link" href="{{ route('auth') }}">Home</a></li>
<li><a class="nav-link" href="{{ route('about') }}">About us</a></li>
<li><a class="nav-link" href="{{route('product.create')}}">Create product</a></li>
<li><a class="nav-link" href="{{route('products')}}">Products</a></li>
@endauth
@endsection