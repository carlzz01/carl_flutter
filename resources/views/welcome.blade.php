@extends('layouts.app')

@section('title', 'Welcome to Pilipino Desserts')

@section('content')
<div class="container">
    <div class="hero-section">
        <div class="hero-content">
            <h1>Welcome to Pilipino Desserts</h1>
            <p>Your one-stop shop for delicious Filipino desserts.</p>
            <a href="{{ route('products') }}" class="btn">View Products</a>
        </div>
    </div>
</div>
@endsection
