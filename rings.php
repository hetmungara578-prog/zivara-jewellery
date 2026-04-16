<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Zivara Jewellery</title>

<!-- Font Awesome -->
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
     
      <a href="Cart.php"><i class="fas fa-shopping-bag"></i></a>
      <a href="login.php"><i class="fas fa-user"></i></a>
    </div>
  </div>

  <!-- NAVIGATION -->
  <nav>
    <a href="home.php">Home</a>
    <a href="Categories.php" id="border">Categories</a>   
    <a href="About us.php">About Us</a>
  </nav>
</header>


<div class="page-header" id="bg">
    <h1>RINGS COLLECTION</h1>
</div>

<div class="products" id="bg">

    <div class="product-card">
        <img src="images/image7.jpg" alt="">
        <div class="product-info">
            <h3>Gold Solitaire Ring</h3>
            <p class="price">₹1,290</p>
            <div class="buttons">
                <a href="singleproduct.php" class="view-btn">View More</a>
              <button class="cart-btn">Add to Cart</button>
            </div>
        </div>
    </div>

    <div class="product-card">
        <img src="images/image8.jpg" alt="">
        <div class="product-info">
            <h3>Minimal Band</h3>
            <p class="price">₹3,499</p>
            <div class="buttons">
                <a href="#" class="view-btn">View More</a>
                <button class="cart-btn">Add to Cart</button>
            </div>
        </div>
    </div>

    <div class="product-card">
        <img src="images/image12.jpg" alt="">
        <div class="product-info">
            <h3>Diamond Touch</h3>
            <p class="price">₹6,299</p>
            <div class="buttons">
                <a href="#" class="view-btn">View More</a>
                <button class="cart-btn">Add to Cart</button>
            </div>
        </div>
    </div>

    <div class="product-card">
        <img src="images/image10.jpg" alt="">
        <div class="product-info">
            <h3>Classic Gold Ring</h3>
            <p class="price">₹2,999</p>
            <div class="buttons">
                <a href="#" class="view-btn">View More</a>
                <button class="cart-btn">Add to Cart</button>
            </div>
        </div>
    </div>

    <div class="product-card">
        <img src="images/image11.jpg" alt="">
        <div class="product-info">
            <h3>Elegant Shine</h3>
            <p class="price">₹5,199</p>
            <div class="buttons">
                <a href="#" class="view-btn">View More</a>
                <button class="cart-btn" >Add to Cart</button>
            </div>
        </div>
    </div>

    <div class="product-card">
        <img src="images/image9.jpg" alt="">
        <div class="product-info">
            <h3>Thin Gold Band</h3>
            <p class="price">₹2,499</p>
            <div class="buttons">
                <a href="#" class="view-btn">View More</a>
                <button class="cart-btn">Add to Cart</button>
            </div>
        </div>
    </div>

    <div class="product-card">
        <img src="images/image13.jpg" alt="">
        <div class="product-info">
            <h3>Modern Ring</h3>
            <p class="price">₹4,299</p>
            <div class="buttons">
                <a href="#" class="view-btn">View More</a>
                <button class="cart-btn">Add to Cart</button>
            </div>
        </div>
    </div>

    <div class="product-card">
        <img src="images/image14.jpg" alt="">
        <div class="product-info">
            <h3>Luxury Gold Ring</h3>
            <p class="price">₹7,499</p>
            <div class="buttons">
                <a href="#" class="view-btn">View More</a>
                <button class="cart-btn">Add to Cart</button>
            </div>
        </div>
    </div>

    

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
<script>
document.querySelectorAll(".cart-btn").forEach(btn => {

btn.addEventListener("click", function(){

const card = this.closest(".product-card");

const product = {
name : card.querySelector("h3").innerText,
price : card.querySelector(".price").innerText,
image : card.querySelector("img").src
};

/* Get cart */
let cart = JSON.parse(localStorage.getItem("cart")) || [];

/* Duplicate check */
if(cart.some(item => item.name === product.name)){
alert("Product already in cart 💎");
return;
}

/* Add product */
cart.push(product);
localStorage.setItem("cart", JSON.stringify(cart));



});

});
</script>
</body>
</html>