@extends('layouts.portfolio')

@section('title', 'Banana - Product Page')

@section('content')

    <!-- ================= HERO SECTION ================= -->
    <section id="hero" class="hero-section fade-in">
        <div class="container">
            <!-- Banana Image -->
            <img 
                src="https://sites.psu.edu/siowfa15/wp-content/uploads/sites/29639/2015/10/Bananas.jpg" 
                alt="Banana" 
                class="profile-img"
            >

            <!-- Intro -->
            <h1 class="hero-name">Banana</h1>
            <h3 class="hero-title">Nature’s Energy Snack</h3>
            <p class="hero-bio">
                Bananas are one of the most popular fruits in the world. They are rich in potassium, vitamin B6, 
                vitamin C, and fiber, making them an excellent source of natural energy. With their natural sweetness, 
                they can be eaten fresh, blended into smoothies, or baked into delicious desserts. Bananas are also 
                convenient — they come with their own biodegradable peel, making them the perfect snack on the go.
            </p>
        </div>
    </section>

    <!-- Buy Button -->
    <div class="text-center my-8">
        <a href="#" class="btn-primary">🍌 Buy Now</a>
    </div>

@endsection
