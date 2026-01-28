@extends('layouts.default')

@section('title', 'Products')

@push('styles')
<link href="{{ asset('css/products.css') }}" rel="stylesheet">
<link href="{{ asset('css/defaults.css') }}" rel="stylesheet">
@endpush

@section('nav-links')
@auth
<li><a class="nav-link" href="{{ route('auth') }}">Home</a></li>
<li><a class="nav-link" href="{{ route('about') }}">About us</a></li>
<li><a class="nav-link" href="{{route('product.create')}}">Create product</a></li>
@can('admin')
<li><a class="nav-link" href="{{route('suppliers')}}">Suppliers</a></li>
@endcan
@endauth
@endsection

@section('hero')
<h2 class="heading-secondary">Products</h2>
<p class="description-text">List of products</p>
@endsection

@section('features')
<section class="products-section">
    @forelse($products as $product)
    <div class="info-products-container">
        <div class="info">
            <div class="info-item" id="name">
                <p class="bold-text">Name:</h4>
                <p class="info-text">{{ $product->name }}</p>
            </div>
            <div class="info-item" id="desription">
                <h4 class="bold-text">Description:</h4>
                <p class="info-text description" id="description">{{ $product->description }}</p>
            </div>
            <div class="info-item" id="quantity">
                <h4 class="bold-text">Quantity:</h4>
                <p class="info-text">{{ $product->quantity }}</p>
            </div>
            <div class="info-item" id="price">
                <h4 class="bold-text">Price:</h4>
                <p class="info-text">{{ $product->price }}&euro;</p>
            </div>
            <div class="info-item" id="code">
                <h4 class="bold-text">Code:</h4>
                <p class="info-text">&#35;{{ $product->code }}</p>
            </div>
            <div class="info-item">
                <h4 class="bold-text">Size:</h4>
                <p class="info-text">{{ ($product->size)->name ?? 'No size' }}</p>
            </div>
            <div class="info-item">
                <h4 class="bold-text">Category:</h4>
                <p class="info-text">{{ ($product->category)->name ?? 'Unknown category' }}</p>
            </div>
            <div class="info-item">
                <h4 class="bold-text">Supplier:</h4>
                <p class="info-text">{{ ($product->supplier)->name ?? 'Unknown supplier' }}</p>
            </div>
            <div class="info-item">
                <h4 class="bold-text">Created by:</h4>
                <p class="info-text">{{ ($product->user)->name ?? 'Unknown user' }}  {{($product->user)->surname ?? 'Unkown user'}}</p>
            </div>
            <div class="info-item">
                <h4 class="bold-text">Created at:</h4>
                <p class="info-text">{{ $product->created_at->format('d-m-Y H:i') ?? 'Unknown' }}</p>
            </div>
            <div>
                <div class="product-buttons">
                    @can ('edit.product', $product)
                    <a href="{{ route('products.edit', $product->id) }}" class="edit-product">Edit</a>
                    @endcan
                    @can ('admin')
                    <form action="{{route('products.destroy', $product->id)}}" method="POST">
                        @csrf
                        @method('DELETE')
                        <input class="delete-btn" type="submit" value="Delete">
                    </form>
                    @endcan
                </div>
            </div>
        </div>
        <!-- <div class="product-img">
            <img class="placeholder" src="{{ asset('images/products-placeholder/placeholder.jpg') }}" alt="Placeholder image"  width="1200" height="1200"/>
        </div> -->
    </div>
        @empty
            <p class="err-no-products">No products available.</p>
        @endforelse
</section>
@endsection
