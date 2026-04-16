<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Zivara Jewellery</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="style1.css">

<style>

/* USER DROPDOWN */
.user-menu{
position:relative;
display:inline-block;
}

.dropdown{
position:absolute;
right:0;
top:35px;
background:white;
min-width:150px;
box-shadow:0 8px 20px rgba(0,0,0,0.1);
border-radius:6px;
display:none;
flex-direction:column;
z-index:1000;
}

.dropdown a{
padding:10px 15px;
text-decoration:none;
color:black;
display:block;
}

.dropdown a:hover{
background:#eee;
}

/* CART BADGE */

.cart-icon{
position:relative;
}

#cartCount{
position:absolute;
top:-8px;
right:-10px;
background:#b8860b;
color:white;
font-size:12px;
padding:3px 6px;
border-radius:50%;
}

</style>

</head>

<body>

<header>

<div class="top-bar">

<div class="logo">
<i class="fas fa-gem"></i>
<span>Zivara</span>
</div>

<div class="search-bar">
<input type="text" placeholder="Search jewellery...">
<i class="fas fa-search"></i>
</div>

<div class="icons">

<a href="Cart.php" class="cart-icon">
<i class="fas fa-shopping-bag"></i>
<span id="cartCount">0</span>
</a>

<div class="user-menu">

<a href="javascript:void(0)" id="userIcon">
<i class="fas fa-user"></i>
</a>

<div class="dropdown" id="dropdownMenu">
<a href="#">Profile</a>
<a href="#" id="logoutBtn">Logout</a>
</div>

</div>

</div>

</div>

<nav>
<a href="home.php" id="border">Home</a>
<a href="#">Categories</a>
<a href="#">About Us</a>
</nav>

</header>

<!-- HERO -->

<section class="hero">

<div class="slides">
<img src="images/image1.jpg" class="slide active">
<img src="images/image2.jpg" class="slide">
<img src="images/image15.jpg" class="slide">
</div>

<div class="hero-content">

<h4 id="welcomeText"></h4>

<h1>Minimal Jewellery, Maximum Elegance</h1>

<p>Elegance That Lasts Forever</p>

<a href="Categories.php" class="hero-btn">Shop Now</a>

</div>

</section>

<!-- PRODUCTS -->

<section class="products1">

<h2>New Arrivals</h2>

<div class="product1-grid">

<div class="card1">
<img src="images/image19.jpg">
<h3>Gold Bracelet</h3>
<p>₹2,499</p>
<button onclick="addToCart()">Add to Cart</button>
</div>

<div class="card1">
<img src="images/image20.jpg">
<h3>Earrings</h3>
<p>₹4,999</p>
<button onclick="addToCart()">Add to Cart</button>
</div>

<div class="card1">
<img src="images/image21.jpg">
<h3>Necklace</h3>
<p>₹6,999</p>
<button onclick="addToCart()">Add to Cart</button>
</div>

<div class="card1">
<img src="images/image22.jpg">
<h3>Pendant</h3>
<p>₹1,999</p>
<button onclick="addToCart()">Add to Cart</button>
</div>

</div>

</section>

<!-- OFFER -->

<section class="offer-section">

<div class="offer-box">

<div class="offer-left">
<span class="offer-tag">LIMITED TIME OFFER</span>
<h2>Flat 30% Off</h2>
<p>On Selected Gold & Diamond Collections</p>
<a href="#" class="offer-btn">Shop Now</a>
</div>

<div class="offer-right">
<img src="images/image4.jpg">
</div>

</div>

</section>

<!-- FEATURES -->

<section class="features">

<div class="features-grid">

<div class="feature-item">
<div class="feature-icon">🚚</div>
<h3>Fast Delivery</h3>
<p>Get your order within 2-3 days.</p>
</div>

<div class="feature-item">
<div class="feature-icon">🔒</div>
<h3>Secure Payment</h3>
<p>Safe transactions.</p>
</div>

<div class="feature-item">
<div class="feature-icon">⭐</div>
<h3>Premium Quality</h3>
<p>Certified materials.</p>
</div>

<div class="feature-item">
<div class="feature-icon">📞</div>
<h3>24/7 Support</h3>
<p>Customer support available.</p>
</div>

</div>

</section>

<!-- FOOTER -->

<footer>

<div class="footer-bottom">
<p>© 2026 Zivara. All rights reserved.</p>
</div>

</footer>

<!-- SCRIPT -->

<script>

/* SLIDER */

const slides = document.querySelectorAll(".slide");

let index = 0;

function showSlide(){
slides.forEach(s=>s.classList.remove("active"));
slides[index].classList.add("active");

index++;
if(index >= slides.length){
index = 0;
}
}

setInterval(showSlide,3000);


/* USER PERSONALIZATION */

let user = localStorage.getItem("zivaraUser");

if(user){
document.getElementById("welcomeText").innerText =
"Welcome back, " + user + " ✨";

document.getElementById("userIcon").innerHTML = user;
}


/* DROPDOWN */

const userIcon = document.getElementById("userIcon");
const dropdown = document.getElementById("dropdownMenu");

userIcon.addEventListener("click", function(){
dropdown.style.display =
dropdown.style.display === "flex" ? "none" : "flex";
});


/* LOGOUT */

document.getElementById("logoutBtn").addEventListener("click", function(){

localStorage.removeItem("zivaraUser");

alert("Logged out");

window.location.href = "login.php";

});


/* ADD TO CART */

let count = localStorage.getItem("cartCount") || 0;
document.getElementById("cartCount").innerText = count;

function addToCart(){
count++;
localStorage.setItem("cartCount",count);
window.location.href="Cart.php";
}

</script>

</body>
</html>