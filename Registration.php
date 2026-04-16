<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Zivara Jewellery - Register</title>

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
      <h2>Create Account</h2>
      <p>Register to start shopping</p>

      <form id="registerForm">

          <div class="input-group">
              <label>Full Name</label>
              <input type="text" id="name">
              <small class="error" id="nameError"></small>
          </div>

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

          <div class="input-group">
              <label>Confirm Password</label>
              <input type="password" id="confirmPassword">
              <small class="error" id="confirmError"></small>
          </div>

          <input type="submit" class="login-btn" value="Register">

      </form>

      <div class="extra-links">
          <p>Already have an account? <a href="login.php">Login</a></p>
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



<script>
document.getElementById("registerForm").addEventListener("submit", function(e){

  e.preventDefault();

  let name = document.getElementById("name").value.trim();
  let email = document.getElementById("email").value.trim();
  let password = document.getElementById("password").value.trim();
  let confirmPassword = document.getElementById("confirmPassword").value.trim();

  let nameError = document.getElementById("nameError");
  let emailError = document.getElementById("emailError");
  let passwordError = document.getElementById("passwordError");
  let confirmError = document.getElementById("confirmError");

  let valid = true;

  // Clear errors
  nameError.textContent = "";
  emailError.textContent = "";
  passwordError.textContent = "";
  confirmError.textContent = "";

  let emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;

  if(name === ""){
    nameError.textContent = "Name is required";
    valid = false;
  }

  if(email === ""){
    emailError.textContent = "Email is required";
    valid = false;
  }
  else if(!email.match(emailPattern)){
    emailError.textContent = "Enter valid email";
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

  if(confirmPassword === ""){
    confirmError.textContent = "Confirm your password";
    valid = false;
  }
  else if(confirmPassword !== password){
    confirmError.textContent = "Passwords do not match";
    valid = false;
  }

  if(valid){
    window.location.href = "login.php";
  }

});
</script>

</body>
</html>