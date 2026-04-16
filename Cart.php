<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Zivara Jewellery - Cart</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style1.css">
<style>
  /*Cart*/
.empty-cart-wrapper{
  min-height:70vh;
  display:flex;
  justify-content:center;
  align-items:center;
}

.empty-cart-box{
  text-align:center;
  padding:60px 50px;
  background:#fff;
  border-radius:12px;
  box-shadow:0 10px 30px rgba(0,0,0,0.05);
  max-width:500px;
  width:100%;
}

.empty-cart-box h2{
  font-size:34px;
  margin-bottom:15px;
  font-family:'Playfair Display', serif;
}

.empty-cart-box p{
  color:#777;
  font-size:16px;
  margin-bottom:35px;
}

.shop-btn{
  display:inline-block;
  padding:14px 40px;
  background:#b8860b;
  color:#fff;
  text-decoration:none;
  border-radius:6px;
  font-size:15px;
  letter-spacing:1px;
  transition:0.3s;
}

.shop-btn:hover{
  background:#000;
}



.cart-wrapper{
  padding:60px 80px;
  min-height:70vh;
}

.cart-container{
  max-width:1100px;
  margin:auto;
}

.cart-item{
  display:flex;
  align-items:center;
  gap:30px;
  background:#fff;
  padding:25px;
  border-radius:12px;
  box-shadow:0 10px 30px rgba(0,0,0,0.05);
  margin-bottom:25px;
}

.cart-item img{
  width:130px;
  border-radius:10px;
}

.cart-details h2{
  margin:0;
  font-family:'Playfair Display', serif;
}

.cart-details p{
  margin:8px 0;
  color:#777;
}

.remove-btn{
  padding:8px 18px;
  background:#000;
  color:#fff;
  border:none;
  border-radius:4px;
  cursor:pointer;
  font-size:13px;
  transition:0.3s;
}

.remove-btn:hover{
  background:#b8860b;
}

.cart-total-box{
  margin-top:40px;
  background:#fff;
  padding:35px;
  border-radius:12px;
  box-shadow:0 10px 30px rgba(0,0,0,0.05);
  text-align:right;
}

.cart-total-box h2{
  font-family:'Playfair Display', serif;
  margin-bottom:20px;
}

.checkout-btn{
  padding:14px 40px;
  background:#b8860b;
  color:#fff;
  border:none;
  border-radius:6px;
  font-size:15px;
  letter-spacing:1px;
  cursor:pointer;
  transition:0.3s;
}

.checkout-btn:hover{
  background:#000;
}

</style>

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
    <a href="Categories.php">Categories</a>
    <a href="About us.php">About Us</a>
  </nav>
</header>


<!-- EMPTY CART -->
<div class="empty-cart-wrapper" id="emptyCart">
  <div class="empty-cart-box">
      <h2>Your Cart is Empty</h2>
      <p>Discover our beautiful collection and add your favorite pieces to the cart.</p>
      <a href="home.php" class="shop-btn">Continue Shopping</a>
  </div>
</div>

<!-- FILLED CART -->
<div class="cart-wrapper" id="cartSection" style="display:none;">
  <div class="cart-container" id="cartItems"></div>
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

let cart = JSON.parse(localStorage.getItem("cart")) || [];

let emptyCart = document.getElementById("emptyCart");
let cartSection = document.getElementById("cartSection");
let cartItems = document.getElementById("cartItems");

if(cart.length > 0){

  emptyCart.style.display = "none";
  cartSection.style.display = "block";

  let total = 0;
  cartItems.innerHTML = "";

  cart.forEach((item,index)=>{

    let priceNumber = parseInt(item.price.replace(/[^0-9]/g,""));
    total += priceNumber;

    cartItems.innerHTML += `
      <div class="cart-item">
        <img src="${item.image}">
        <div class="cart-details">
          <h2>${item.name}</h2>
          <p>${item.price}</p>
          <button class="remove-btn" onclick="removeItem(${index})">
            Remove
          </button>
        </div>
      </div>
    `;
  });

  cartItems.innerHTML += `
    <div class="cart-total-box">
      <h2>Total: ₹${total}</h2>
      <button class="checkout-btn" onclick="placeOrder()">
        Buy Now
      </button>
    </div>
  `;
}

function removeItem(index){
  cart.splice(index,1);
  localStorage.setItem("cart", JSON.stringify(cart));
  location.reload();
}

function placeOrder(){
  localStorage.removeItem("cart");
  location.reload();
}

</script> -->

<script>
let cart = JSON.parse(localStorage.getItem("cart")) || [];
let emptyCart = document.getElementById("emptyCart");
let cartSection = document.getElementById("cartSection");
let cartItems = document.getElementById("cartItems");

if(cart.length > 0){
  emptyCart.style.display = "none";
  cartSection.style.display = "block";

  let total = 0;
  cartItems.innerHTML = "";

  cart.forEach((item, index) => {
    let priceNumber = parseInt(item.price.replace(/[^0-9]/g,""));
    total += priceNumber;

    cartItems.innerHTML += `
      <div class="cart-item">
        <img src="${item.image}">
        <div class="cart-details">
          <h2>${item.name}</h2>
          <p>${item.price}</p>
          <button class="remove-btn" onclick="removeItem(${index})">Remove</button>
        </div>
      </div>
    `;
  });

  cartItems.innerHTML += `
    <div class="cart-total-box">
      <h2>Total: ₹${total}</h2>
      <button class="checkout-btn" onclick="goToCheckout()">Proceed to Checkout</button>
    </div>
  `;
}

function removeItem(index){
  cart.splice(index,1);
  localStorage.setItem("cart", JSON.stringify(cart));
  location.reload();
}

function goToCheckout(){
  // Move to checkout page without clearing the cart yet
  window.location.href = "checkout.php"; 
}
</script>

</body>
</html>