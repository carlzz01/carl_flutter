@extends('layouts.portfolio')

@section('title', 'Banana')

@section('content')

<!-- ===== HERO SECTION ===== -->
<section id="hero" class="hero-section fade-in">
    <div class="container">
        <!-- Banana Image -->
        <img src="https://sites.psu.edu/siowfa15/wp-content/uploads/sites/29639/2015/10/Bananas.jpg" 
             alt="Banana" 
             class="profile-img">

        <!-- Title -->
        <h1 class="hero-name">Banana</h1>
        <h3 class="hero-title">Nature’s Energy Snack</h3>
        <p class="hero-bio">
            Bananas are one of the most popular and widely consumed fruits in the world. 
            They are packed with potassium, vitamin B6, vitamin C, and dietary fiber — 
            making them a perfect fruit for energy and healthy digestion. 
            Their natural sweetness makes them great for smoothies, desserts, or as a quick snack anytime. 
            Plus, bananas are eco-friendly with their own biodegradable peel.
        </p>

        <!-- Button -->
        <div class="hero-buttons">
            <a href="#" class="btn-secondary">🍌 Buy Now</a>
        </div>
    </div>
</section>

<!-- ===== ABOUT BANANA ===== -->
<section id="about" class="section fade-in">
    <div class="container">
        <h2 class="section-title">About Banana</h2>
        <p>Bananas grow in tropical climates and are part of the Musa family. They are naturally sweet, 
           easy to eat, and can be enjoyed fresh, cooked, or baked. A versatile fruit loved worldwide!</p>
    </div>
</section>

<!-- ===== HEALTH BENEFITS ===== -->
<section id="health" class="section fade-in">
   <div class="container">
      <h2 class="section-title">Health Benefits</h2>
      <ul>
         <li>🍌 Rich in potassium for heart health</li>
         <li>⚡ Provides quick natural energy</li>
         <li>🌿 Supports digestion with fiber</li>
         <li>😊 Boosts mood with Vitamin B6</li>
      </ul>
   </div>
</section>

<!-- ===== POPULAR BANANA DISHES ===== -->
<section id="dishes" class="section fade-in">
   <div class="container">
      <h2 class="section-title">Popular Banana Dishes</h2>
      <div class="banana-dishes">

         <div class="dish-card">
             <img src="https://images.saymedia-content.com/.image/t_share/MTc3MDMwMTc4MDk3NzM1MTI4/minatamis-na-saba-philippine-bananas-in-syrup.jpg" alt="Minatamis na Saging">
             <h3>Minatamis na Saging</h3>
             <p>Traditional Filipino dessert made from saba bananas simmered in sugar syrup. Sweet, soft, and best served cold.</p>
         </div>

         <div class="dish-card">
             <img src="https://th.bing.com/th/id/OIP.UGTtkOd7hCRmJx0TAGyc_gHaE8?o=7&cb=12rm=3&rs=1&pid=ImgDetMain&o=7&rm=3" alt="Turon">
             <h3>Turon</h3>
             <p>A crispy snack made with sliced bananas (saba) wrapped in spring roll wrapper and deep-fried with caramelized sugar.</p>
         </div>

         <div class="dish-card">
             <img src="https://th.bing.com/th/id/R.080801dfb23f374783f80d7e9773a1a6?rik=BC%2f%2b2kNGGL%2f7Xw&pid=ImgRaw&r=0" alt="Banana Cake">
             <h3>Banana Cake</h3>
             <p>A soft, moist cake baked with ripe bananas. Perfect for merienda or dessert, often paired with coffee or tea.</p>
         </div>

      </div>
   </div>
</section>



<!-- ===== CONTACT / BUY ===== -->
<section id="contact" class="section fade-in">
    <div class="container">
        <h2 class="section-title">Order Banana</h2>
        <p>Want to enjoy fresh bananas? Contact us today!</p>
        <a href="#" class="btn-primary">📩 Order Now</a>
    </div>
</section>

<!-- DARK MODE TOGGLE -->
<div class="darkmode-container">
    <button id="theme-toggle" class="darkmode-btn">🌙</button>
</div>

@endsection
