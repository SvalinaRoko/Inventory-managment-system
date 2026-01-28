@extends('layouts.default')

@section('title','Edit listing')

@section('nav-links')
@auth
<li><a class="nav-link" href="{{ route('auth') }}">Home</a></li>
<li><a class="nav-link" href="{{ route('about') }}">About us</a></li>
<li><a class="nav-link" href="{{route('products')}}">Products</a></li>
@can('admin')
<li><a class="nav-link" href="{{route('suppliers')}}">Suppliers</a></li>
@endcan
@endauth
@endsection

@push('styles')
<link href="{{asset('css/productsCreate.css')}}" rel="stylesheet">
<link href="{{ asset('css/defaults.css')}}" rel="stylesheet">
@endpush

@section('hero')
<h2 class="heading-secondary">Edit</h2>
<p class="description-text">Edit your listing</p>
@endsection

@section('features')
  <div class="create-form-containter"> 
    <form class="create-form" action="{{ route('products.update', $product->id) }}" method="POST">
      @csrf
      @method('PUT') 
      
      <!-- Product Name -->
      <label class="create-input-label">
        Name: 
        <input class="create-input" type="text" name="name" value="{{ old('name', $product->name) }}">
        @error('name')
          <p class="error">{{ $message }}</p>
        @enderror
      </label>
      
      <!-- Product Description -->
      <label class="create-input-label">
        Description:
        <textarea class="create-input description" name="description">{{ old('description', $product->description) }}</textarea>
        @error('description')
          <p class="error">{{ $message }}</p>
        @enderror
      </label>

      <!-- Product Quantity -->
      <label class="create-input-label">
        Quantity:
        <input class="create-input" type="text" name="quantity" value="{{ old('quantity', $product->quantity) }}">
        @error('quantity')
          <p class="error">{{ $message }}</p>
        @enderror
      </label>

      <!-- Product Price -->
      <label class="create-input-label">
        Price:
        <input class="create-input" type="text" name="price" value="{{ old('price', $product->price) }}">
        @error('price')
          <p class="error">{{ $message }}</p>
        @enderror
      </label>

      <!-- Price code -->
      <label class="create-input-label">
      Code:
      <input class="create-input" type="text" name="code" value="{{old('code', $product->code)}}" placeholder="#">
      @error('code')
        <p class="error">{{$message}}</p>
      @enderror
    </label>

      <!-- Category -->
      <label class="create-input-label">
        Category:
        <select class="create-input" name="category_id" id="category">
          <option value="" selected disabled hidden>Choose here</option>
          @foreach ($categories as $category)
            <option value="{{ $category->id }}" 
            {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
              {{ $category->name }}
            </option>
          @endforeach
        </select>
        @error('category_id')
          <p class="error">{{ $message }}</p>
        @enderror
      </label>

      <!-- Supplier -->
      <label class="create-input-label">
        Supplier: 
        <select class="create-input" name="supplier_id" id="supplier">
          <option value="" selected disabled hidden>Choose here</option>
          @foreach ($suppliers as $supplier)
            <option value="{{ $supplier->id }}"
            {{ old('supplier_id', $product->supplier_id) == $supplier->id ? 'selected' : '' }}>
              {{ $supplier->name }}
            </option>
          @endforeach
        </select>
        @error('supplier_id')
          <p class="error">{{ $message }}</p>
        @enderror
      </label>

      <!-- Submit Button -->
      <input class="submit-btn" type="submit" value="Submit">
    </form>
  </div>
@endsection
