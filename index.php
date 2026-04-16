<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Zivara Jewellery</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">


<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<link rel="stylesheet" href="style1.css">

</head>

<body>

<header>
  <div class="top-bar">
    
    <!-- Logo -->
    <div class="logo">
      <i class="fas fa-gem"></i> 
      <span>Zivara</span>
    </div>

    <!-- Search -->
    <div class="search-bar">
      <input type="text" placeholder="Search jewellery...">
      <i class="fas fa-search"></i>
    </div>

    <!-- Icons -->
    <div class="icons">
      
      <a href="#" onclick="requireLogin()"><i class="fas fa-shopping-bag"></i></a>
    
      <a href="login.php"><i class="fas fa-user"></i></a>
    </div>
  </div>

  <!-- NAVIGATION -->
  <nav>
    <a href="index.php" id="border">Home</a>
    <!-- Categories restricted -->
    <a href="#" onclick="requireLogin()">Categories</a> 
    <a href="About us.php">About Us</a>
  </nav>
</header>

<!-- HERO -->
<section class="hero">
    <div class="slides">
        <img src="images/image1.jpg" class="slide active">
        <img src="images/image2.jpg" class="slide">
        <img src="images/image23.jpg" class="slide">
    </div>

    <div class="hero-content">
        <h1>Minimal Jewellery, Maximum Elegance</h1>
        <p>Elegance That Lasts Forever</p>
        
        <a href="#" onclick="requireLogin()" class="hero-btn">Shop Now</a>
    </div>
</section>

<!-- PRODUCTS -->
<section class="products1" id="bg">
    <h2>New Arrivals</h2>
    <div class="product1-grid">

        <div class="card1">
            <img src="images/image19.jpg">
            <h3>Gold Bracelet</h3>
            <p>₹2,499</p>
            <button onclick="cart()">Add to Cart</button>
        </div>

        <div class="card1">
            <img src="images/image20.jpg">
            <h3>Earrings</h3>
            <p>₹4,999</p>
            <button onclick="cart()">Add to Cart</button>
        </div>

        <div class="card1">
            <img src="images/image21.jpg">
            <h3>Necklace</h3>
            <p>₹6,999</p>
            <button onclick="cart()">Add to Cart</button>
        </div>

        <div class="card1">
            <img src="images/image22.jpg">
            <h3>Pendant</h3>
            <p>₹1,999</p>
            <button onclick="cart()">Add to Cart</button>
        </div>

    </div>
</section>

<!-- OFFER -->
<section class="offer-section" id="bg">
    <div class="offer-box">

        <div class="offer-left">
            <span class="offer-tag">LIMITED TIME OFFER</span>
            <h2>Flat 30% Off</h2>
            <p>On Selected Gold & Diamond Collections</p>
            <a href="#" onclick="requireLogin()" class="offer-btn">Shop Now</a>
        </div>

        <div class="offer-right">
            <img src="images/image4.jpg" alt="Jewellery Offer">
        </div>

    </div>
</section>

<!-- FEATURES -->
<section class="features" id="bg">
    <div class="features-grid">
        <div class="feature-item">
            <div class="feature-icon">🚚</div>
            <h3 class="feature-title">Fast Delivery</h3>
            <p>Get your order within 2-3 days anywhere in India.</p>
        </div>
        <div class="feature-item">
            <div class="feature-icon">🔒</div>
            <h3 class="feature-title">Secure Payment</h3>
            <p>100% safe transactions with multiple payment options.</p>
        </div>
        <div class="feature-item">
            <div class="feature-icon">⭐</div>
            <h3 class="feature-title">Premium Quality</h3>
            <p>Handcrafted with authentic materials and certifications.</p>
        </div>
        <div class="feature-item">
            <div class="feature-icon">📞</div>
            <h3 class="feature-title">24/7 Support</h3>
            <p>Dedicated customer service always ready to assist you.</p>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer>
    <div class="footer-content">
        <div class="footer-section">
            <h3>Zivara</h3>
            <p>Elegant jewelry for every occasion. Timeless pieces that shine forever.</p>
        </div>
        <div class="footer-section">
            <h3>Quick Links</h3>
            <a href="#" onclick="requireLogin()">Shop</a>
            <a href="#" onclick="requireLogin()">Collections</a>
            <a href="About us.php">About Us</a>

        </div>
        <div class="footer-section">
            <h3>Follow Us</h3>
            <a href="#">Instagram</a>
            <a href="#">Facebook</a>
            <a href="#">Twitter</a>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; 2026 Zivara. All rights reserved.</p>
    </div>
</footer>

<!-- JAVASCRIPT -->
<script>

// ===== LOGIN REQUIRED FUNCTION =====
function requireLogin(){
    window.location.href = "login.php";
}

// ===== ADD TO CART FUNCTION =====
function cart(){
    window.location.href = "login.php";
}

// ===== IMAGE SLIDER =====
const slides = document.querySelectorAll(".slide");
let index = 0;

function showSlide() {
    slides.forEach(slide => slide.classList.remove("active"));
    slides[index].classList.add("active");

    index++;
    if(index >= slides.length){
        index = 0;
    }
}

setInterval(showSlide, 2000);

</script>
</body>
</html>