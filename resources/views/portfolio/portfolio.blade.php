@extends('layouts.portfolio')

@section('title', 'Banana')

@section('content')

<!-- ===== HERO / HOMEPAGE ===== -->
<section id="hero" class="hero-section fade-in">
  <div class="container">
    <img src="https://sites.psu.edu/siowfa15/wp-content/uploads/sites/29639/2015/10/Bananas.jpg" 
         alt="Banana" class="profile-img">
    <h1 class="hero-name">Banana</h1>
    <h3 class="hero-title">Nature’s Energy Snack</h3>
    <p class="hero-bio">
      Bananas are sweet, nutritious fruits that give you quick natural energy and support digestion.
    </p>
  </div>
</section>

<!-- ===== PRICE DETAILS ===== -->
<section id="pricing" class="section fade-in">
  <div class="container">
    <h2 class="section-title">Price Details</h2>
    <div class="banana-dishes">
      <div class="dish-card">
        <h3>₱15 / Piece</h3>
        <p>Single banana (ripe)</p>
      </div>
      <div class="dish-card">
        <h3>₱50 / Bundle</h3>
        <p>Fresh Cavendish</p>
      </div>
      <div class="dish-card">
        <h3>₱120 / Kilo</h3>
        <p>Organic Banana</p>
      </div>
      <div class="dish-card">
        <h3>₱250 / Box</h3>
        <p>Export Grade</p>
      </div>
    </div>
  </div>
</section>

<!-- ===== FEATURED PRODUCT ===== -->
<section id="featured" class="section fade-in">
  <div class="container">
    <h2 class="section-title">Featured Product</h2>
    <img src="https://th.bing.com/th/id/R.080801dfb23f374783f80d7e9773a1a6?rik=BC%2f%2b2kNGGL%2f7Xw&pid=ImgRaw&r=0" 
         alt="Banana Cake" style="width:100%; max-width:700px; border-radius:12px;">
    <p style="margin-top:20px;">
      Our finest organic bananas — naturally sweet and full of energy. 
      Perfect for smoothies, desserts, or your daily snack!
    </p>
  </div>
</section>

<!-- ===== FULL DETAILS ===== -->
<section id="details" class="section fade-in">
  <div class="container">
    <h2 class="section-title">About Banana</h2>
    <p>Bananas grow in tropical regions and are known for their creamy texture and rich nutrients.
       They are rich in potassium, fiber, and vitamin B6 — a true superfruit!</p>

    <h3 style="margin-top:30px;">Health Benefits</h3>
    <ul style="list-style:none; padding:0; margin-top:10px;">
      <li>🍌 Boosts energy and focus</li>
      <li>⚡ Helps maintain heart health</li>
      <li>🌿 Aids digestion with natural fiber</li>
      <li>😊 Lifts mood with Vitamin B6</li>
    </ul>
  </div>
</section>

<!-- ===== REVIEWS ===== -->
<section id="reviews" class="section fade-in">
  <div class="container">
    <h2 class="section-title">Reviews</h2>
    <div style="display:flex; justify-content:center; flex-wrap:wrap; gap:30px;">
      <div style="max-width:300px; text-align:center;">
        <img src="https://i.pravatar.cc/100?img=32" alt="User 1" style="border-radius:50%; width:80px; height:80px;">
        <p>"So fresh and delicious! My morning isn’t complete without my banana smoothie."</p>
        <strong>- Maria</strong>
      </div>
      <div style="max-width:300px; text-align:center;">
        <img src="https://i.pravatar.cc/100?img=14" alt="User 2" style="border-radius:50%; width:80px; height:80px;">
        <p>"Excellent quality and fast delivery! Highly recommend their organic bananas."</p>
        <strong>- Carlo</strong>
      </div>
    </div>
  </div>
</section>

<!-- ===== IMAGE PRODUCT GALLERY ===== -->
<section id="gallery" class="section fade-in">
  <div class="container">
    <h2 class="section-title">Banana Products</h2>
    <div class="banana-dishes">
      <div class="dish-card">
        <img src="https://images.saymedia-content.com/.image/t_share/MTc3MDMwMTc4MDk3NzM1MTI4/minatamis-na-saba-philippine-bananas-in-syrup.jpg" alt="Minatamis na Saging">
        <h3>Minatamis na Saging</h3>
      </div>
      <div class="dish-card">
        <img src="https://th.bing.com/th/id/OIP.UGTtkOd7hCRmJx0TAGyc_gHaE8" alt="Turon">
        <h3>Turon</h3>
      </div>
      <div class="dish-card">
        <img src="https://th.bing.com/th/id/R.080801dfb23f374783f80d7e9773a1a6?rik=BC%2f%2b2kNGGL%2f7Xw&pid=ImgRaw&r=0" alt="Banana Cake">
        <h3>Banana Cake</h3>
      </div>
    </div>
  </div>
</section>

<!-- ===== CONTACT FORM ===== -->
<section id="contact" class="section fade-in">
  <div class="container">
    <h2 class="section-title">Contact Us</h2>
    <form style="max-width:600px; margin:auto; text-align:left;">
      <label>Name</label><br>
      <input type="text" name="name" placeholder="Enter your name" style="width:100%; padding:10px; border-radius:8px; margin-bottom:10px;"><br>
      <label>Email</label><br>
      <input type="email" name="email" placeholder="Enter your email" style="width:100%; padding:10px; border-radius:8px; margin-bottom:10px;"><br>
      <label>Message</label><br>
      <textarea name="message" rows="5" placeholder="Your message..." style="width:100%; padding:10px; border-radius:8px;"></textarea><br><br>
      <button type="submit" class="btn-primary">Submit</button>
    </form>
  </div>
</section>

<!-- DARK MODE TOGGLE -->
<div class="darkmode-container">
  <button id="theme-toggle" class="darkmode-btn">🌙</button>
</div>

@endsection
