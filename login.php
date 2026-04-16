<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Zivara Jewellery - Login</title>


<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<link rel="stylesheet" href="style1.css">

<style>

.error{
  color:red;
  font-size:13px;
}
</style>

</head>

<body id="bg">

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
      <a href="#"><i class="fas fa-shopping-bag"></i></a>
      <a href="login.php"><i class="fas fa-user"></i></a>
    </div>
  </div>

  <nav>
    <a href="index.php">Home</a>
    <a href="#">Categories</a>   
    <a href="About us.php">About Us</a>
  </nav>
</header>


<div class="login-wrapper">
  <div class="login-box">
      <h2>Welcome Back</h2>
      <p>Login to your account</p>

      <!-- FORM (NO DATABASE) -->
      <form id="loginForm">

          <div class="input-group">
              <label>Email Address</label>
              <input type="email" id="email">
              <small class="error" id="emailError"></small>
          </div>

          <div class="input-group">
              <label>Password</label>
              <input type="password" id="password">
              <small class="error" id="passwordError"></small>
          </div>
            
          <input type="submit" class="login-btn" value="Login">

      </form>

      <div class="extra-links">
          <p>Don't have an account? <a href="Registration.php">Register</a></p>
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


<!-- JAVASCRIPT VALIDATION -->
<script>
document.getElementById("loginForm").addEventListener("submit", function(e){

  e.preventDefault(); // stop default submit

  let email = document.getElementById("email").value.trim();
  let password = document.getElementById("password").value.trim();

  let emailError = document.getElementById("emailError");
  let passwordError = document.getElementById("passwordError");

  let valid = true;

  // Clear previous errors
  emailError.textContent = "";
  passwordError.textContent = "";

  let emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;

  if(email === ""){
    emailError.textContent = "Email is required";
    valid = false;
  }
  else if(!email.match(emailPattern)){
    emailError.textContent = "Enter a valid email address";
    valid = false;
  }

  if(password === ""){
    passwordError.textContent = "Password is required";
    valid = false;
  }
  else if(password.length < 6){
    passwordError.textContent = "Password must be at least 6 characters";
    valid = false;
  }

  if(valid){
    alert("Login Successful!");
    window.location.href = "home.php";  // redirect after login
  }

});
</script>

</body>
</html>