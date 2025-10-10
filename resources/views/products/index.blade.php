@extends('layouts.app')

@section('title', 'Eco-merce - Filipino Desserts')

@section('content')
<section id="homepage" class="section">
    <h2>Homepage</h2>
    <div class="projects">
        @foreach($products as $product)
            <div class="project-card">
                <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}">
                <h3>{{ $product['name'] }}</h3>
                <p><strong>Price:</strong> {{ $product['price'] }}</p>
                <p class="product-details">{{ $product['details'] }}</p>
            </div>
        @endforeach
    </div>
</section>

<section id="featured-product" class="section">
    <h2>Featured Product</h2>
    <div class="featured-product-banner">
        <img src="https://www.seriouseats.com/thmb/nd6_axYQypCofAHqnDIesglG6qI=/1500x0/filters:no_upscale():max_bytes(150000):strip_icc()/Filipino-Features-Sweets-209858febde24764a61e323d067c2b18.jpg" alt="Featured Product">
    </div>
</section>

<section id="more-details" class="section">
    <h2>Reviews</h2>
    <div class="reviews">
        <div class="review">
            <div class="review-avatar">
                <img src="https://lh3.googleusercontent.com/a-/ALV-UjU3Q1t8zMQcjrHSOwrNp_dkB-8tye4okjHzuPhpy_e6J5EXRvWz=s88-w88-h88-c-k-no" alt="Customer A">
            </div>
            <div class="review-content">
                <p>"This is the best Halo-Halo I've ever had!"</p>
                <span>- Customer A</span>
            </div>
        </div>
        <div class="review">
            <div class="review-avatar">
                <img src="https://lh3.googleusercontent.com/a-/ALV-UjVrplisE_wRMs2CZ_RFuXeMcupAwylWW9HMav1A2nlP6DJPJE4x=s88-w88-h88-c-k-no" alt="Customer B">
            </div>
            <div class="review-content">
                <p>"The Leche Flan is to die for!"</p>
                <span>- Customer B</span>
            </div>
        </div>
    </div>
    <div class="image-gallery">
        <img src="https://n5s3k8m4.delivery.rocketcdn.me/wp-content/uploads/2021/06/Halo-Halo-Aerial-scaled.jpg" alt="Image Product 1">
        <img src="https://thebakeologie.com/wp-content/uploads/2017/04/Creme-Caramel-Leche-Flan-54-4.jpg" alt="Image Product 2">
        <img src="https://www.recipesbynora.com/wp-content/uploads/2025/03/Biko-Recipe-featured-image.jpg" alt="Image Product 3">
    </div>
</section>

<section id="contact" class="section contact-section">
    <h2>Contact Details</h2>
    <form>
        <input type="text" placeholder="Name">
        <input type="email" placeholder="Email">
        <textarea placeholder="Message"></textarea>
        <button type="submit" class="btn">Submit</button>
    </form>
</section>
@endsection
