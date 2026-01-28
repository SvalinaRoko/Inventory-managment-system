@extends('layouts.default')

@section('title','Create new product')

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
<h2 class="heading-secondary">Create</h2>
<p class="description-text">Add a new product</p>
@endsection

@section('features')
  <div class="create-form-containter"> 
  <form class="create-form" action="{{route('products.store')}}" method="POST">
    @csrf
    <label class="create-input-label">
      Name: 
      <input class="create-input" type="text" name="name" value="{{old('name')}}">
      @error('name')
        <p class="error">{{$message}}</p>
      @enderror
    </label>
    <label class="create-input-label">
      Description:
      <textarea class="create-input description" name="description">{{old('description')}}</textarea>
      @error('description')
        <p class="error">{{$message}}</p>
      @enderror
    </label>
    <label class="create-input-label">
      Quantity:
      <input class="create-input" type="text" name="quantity" value="{{old('quantity')}}">
      @error('quantity')
        <p class="error">{{$message}}</p>
      @enderror
    </label>
    <label class="create-input-label">
      Price:
      <input class="create-input" type="text" name="price" value="{{old('price')}}">
      @error('price')
        <p class="error">{{$message}}</p>
      @enderror
    </label>
    <label class="create-input-label">
      Code:
      <input class="create-input" type="text" name="code" value="{{old('code')}}" placeholder="#">
      @error('code')
        <p class="error">{{$message}}</p>
      @enderror
    </label>
    <label class="create-input-label">
      Size:
      <select class="create-input" name="size_id" id="size">
        <option value="" selected disabled hidden>Choose here</option>
      @foreach ($sizes as $size)
        <option value="{{$size->id }}"
        {{ old('size_id') == $size->id ? 'selected' : '' }}>
        {{ $size->name}}</option>
        @endforeach
</select>
      @error('size')
        <p class="error">{{$message}}</p>
      @enderror
    </label>
    <label class="create-input-label">
      Category:
      <select class="create-input" name="category_id" id="category">
        <option value="" selected disabled hidden>Choose here</option>
      @foreach ($categories as $category)
        <option value="{{$category->id }}"
        {{ old('category_id') == $category->id ? 'selected' : '' }}>
        {{ $category->name}}</option>
        @endforeach
</select>
      @error('category_id')
        <p class="error">{{$message}}</p>
      @enderror
    </label>
    <label class="create-input-label">
      Supplier: 
      <select class="create-input" name="supplier_id" id="supplier">
          <option value="" selected disabled hidden>Choose here</option>
          @foreach ($suppliers as $supplier)
        <option value="{{ $supplier->id }}"
        {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
        {{ $supplier->name }}</option>
        @endforeach
</select>
      @error('supplier_id')
        <p class="error">{{$message}}</p>
      @enderror
    </label>
    <input class="submit-btn" type="submit" value="Submit">
  </form>
</div>
@endsection