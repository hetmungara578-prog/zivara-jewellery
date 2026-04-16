<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Zivara Jewellery</title>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="style1.css">
</head>
<style>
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
</style>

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

<a href="Cart.php" class="cart-icon">
<i class="fas fa-shopping-bag"></i>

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

  <!-- NAVIGATION -->
  <nav>
    <a href="home.php" >Home</a>
    <a href="Categories.php" id="border">Categories</a>
    <a href="About us.php">About Us</a>
  </nav>
</header>



<!-- CATEGORY GRID -->
<div class="page-title" id="bg">
  <h1>Shop By Category</h1>
</div>

<section class="categories" id="bg">

<a href="rings.php">
  <div class="category-card">
    <img src="images/image5.png">
    <div class="category-name">Rings</div>
  </div>
  </a>

  <div class="category-card">
    <img src="images/image15.png">
    <div class="category-name">Pendants</div>
  </div>

  <div class="category-card">
    <img src="images/image6.jpg">
    <div class="category-name">Bracelet</div>
  </div>

  <div class="category-card">
    <img src="images/image17.png">
    <div class="category-name">Chains</div>
  </div>

  <div class="category-card">
    <img src="images/image18.png">
    <div class="category-name">Necklaces</div>
  </div>

  <div class="category-card">
    <img src="images/image16.png">
    <div class="category-name">Earrings</div>
  </div>

</section>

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



    </script>

</body>
</html>

