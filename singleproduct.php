<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Zivara Jewellery</title>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="style1.css">

</head>

<body id="bg">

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
      
      <a href="Cart.php"><i class="fas fa-shopping-bag"></i></a>
      <a href="login.php"><i class="fas fa-user"></i></a>
    </div>
  </div>

  <!-- NAVIGATION -->
  <nav>
    <a href="home.php">Home</a>
    <a href="Categories.php">Categories</a>
    <a href="About us.php">About Us</a>
  </nav>
</header>


<div class="product-detail-container">

  <!-- LEFT IMAGE -->
  <div class="product-detail-image">
    <img src="images/image7.jpg" alt="Hamsa Bracelet">
  </div>

  <!-- RIGHT DETAILS -->
  <div class="product-detail-info">

    <h1>Gold Solitaire Ring</h1>
    <div class="product-detail-price">₹ 1,299</div>

   <div class="product-buttons">
  <button class="buy-now-btn" onclick="buyNow()">Buy Now</button>
  <button class="add-cart-btn" onclick="addToCart()">Add to Cart</button>
</div>

<p id="cartMessage" style="color:green; margin-top:10px; display:none;">
   Item added to cart ✔
</p>

    <div class="detail-section">
      <h3>Description</h3>
      <p>
        This beautiful Gold Solitaire Ring is plated with gold for a 
        sophisticated shine. Durable brass construction allows you to wear it for years to come.
      </p>
      <ul>
        <li>Plating: Gold</li>
        <li>Closure: Drawstring</li>
        <li>Colour: Gold</li>
        <li>Segment: Contemporary</li>
        <li>Model No: JA015</li>
      </ul>
    </div>

    <div class="detail-section">
      <h3>Care Instructions</h3>
      <ul>
        <li>Keep in a cool, dry place.</li>
        <li>Store in ziplock pouch when not in use.</li>
        <li>Avoid contact with sweat & perfume.</li>
        <li>Remove before bathing or swimming.</li>
        <li>Clean with soft dry cloth.</li>
      </ul>
    </div>

  </div>

</div>

<div class="back-section">
  <a href="rings.php" class="back-btn">← Back to Collection</a>
</div>
<footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>Zivara</h3>
                <p>Elegant jewelry for every occasion. Timeless pieces that shine forever.</p>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <a href="#">Shop</a>
                <a href="#">Collections</a>
                <a href="#">About Us</a>
               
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

    <!-- <script>

const product = {
    name: "Gold Solitaire Ring",
    price: "₹ 1,299",
    image: "images/image7.jpg"
};

function addToCart() {

    let cart = JSON.parse(localStorage.getItem("cart")) || [];

    cart.push(product);

    localStorage.setItem("cart", JSON.stringify(cart));

    
}
function addToCart() {

    let cart = JSON.parse(localStorage.getItem("cart")) || [];

    cart.push(product);

    localStorage.setItem("cart", JSON.stringify(cart));

    // Show success message
    let message = document.getElementById("cartMessage");
    message.style.display = "block";

    setTimeout(() => {
        message.style.display = "none";
    }, 2000);
}
function buyNow() {

    localStorage.setItem("buyNowProduct", JSON.stringify(product));

    window.location.href = "checkout.html";
}

</script> -->

<script>
const product = {
    name: "Gold Solitaire Ring",
    price: "₹ 1,299",
    image: "images/image7.jpg"
};

function addToCart() {
    // 1. Get existing cart or empty array
    let cart = JSON.parse(localStorage.getItem("cart")) || [];

    // 2. Check if product already in cart
    let exists = cart.some(item => item.name === product.name);

    if(exists){
        alert("This item is already in your cart! 💎");
        return;
    }

    // 3. Add product to cart
    cart.push(product);
    localStorage.setItem("cart", JSON.stringify(cart));

    // 4. Show success message
    let message = document.getElementById("cartMessage");
    message.style.display = "block";
    message.innerText = "Item added to cart ✔";

    setTimeout(() => {
        message.style.display = "none";
    }, 2000);

    
}


function buyNow() {
    localStorage.setItem("buyNowProduct", JSON.stringify(product));
    window.location.href = "checkout.php";
}
</script>

</body>
</html>