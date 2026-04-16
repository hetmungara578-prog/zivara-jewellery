<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zivara Jewellery - Checkout</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600&family=Segoe+UI&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <style>
   


/* BODY */
body{
    margin:0;
    font-family:'Segoe UI', sans-serif;
    background:var(--bg);
    color:var(--black);
}


#bg{
 background: linear-gradient(to right, #f8f6f2, #ffffff, #f8f6f2);
}

/* HEADER */
header{
    background:#fff;
    padding:15px 70px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    border-bottom:1px solid #ddd;
}

.logo{
    font-size:29px;
    font-weight:bold;
    font-family:'Playfair Display', serif;
}

.logo i{
    color:var(--gold);
    margin-right:10px;
    color:#C9A227;
}

/* WRAPPER */
.checkout-wrapper{
    padding:50px 80px;
    display:grid;
    grid-template-columns:1fr 400px;
    gap:40px;
    max-width:1300px;
    margin:auto;
}

/* CARD SECTION */
.card-section{
    background:#fff;
    padding:30px;
    border-radius:12px;
    box-shadow:0 10px 30px rgba(0,0,0,0.05);
    margin-bottom:30px;
}

/* HEADINGS */
h2{
    font-family:'Playfair Display', serif;
    font-size:28px;
    margin-bottom:20px;
    border-bottom:1px solid #eee;
    padding-bottom:10px;
}

/* INPUT GROUP */
.grid-2{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
}

.form-group{
    margin-bottom:15px;
}

.form-group label{
    display:block;
    margin-bottom:5px;
    font-size:14px;
    font-weight:600;
}

input{
    width:100%;
    padding:12px;
    border:1px solid #ddd;
    border-radius:6px;
    font-size:14px;
    box-sizing:border-box;
}

input:focus{
    border-color:var(--gold);
    outline:none;
}

/* PAYMENT OPTIONS */
.payment-options{
    display:flex;
    gap:10px;
    margin-bottom:20px;
}

.pay-method{
    flex:1;
    border:1px solid #ddd;
    padding:15px;
    text-align:center;
    border-radius:8px;
    cursor:pointer;
    transition:0.3s;
}

.pay-method i{
    display:block;
    font-size:20px;
    margin-bottom:8px;
    color:var(--gold);
}

.pay-method.active{
    border-color:var(--gold);
    background:#fffcf5;
    font-weight:bold;
}

/* SUMMARY */
.summary-box{
    position:sticky;
    top:20px;
}

.summary-item{
    display:flex;
    justify-content:space-between;
    margin-bottom:12px;
    font-size:15px;
}

.total-row{
    border-top:2px solid var(--bg);
    margin-top:15px;
    padding-top:15px;
    font-size:20px;
    font-weight:bold;
    font-family:'Playfair Display', serif;
}

/* BUTTON */
.btn-finish {
    width:100%;
    padding:16px;
    margin-top:20px;
    background:#C9A227;
    border:none;
    color:#fff;
    font-size:16px;
    font-weight:600;
    border-radius:6px;
    cursor:pointer;
    letter-spacing:1px;
    transition:0.3s;

}

.btn-finish:hover{
    background: #111;
}
.error{
color:red;
font-size:13px;
margin-top:4px;
display:block;
}

/* RESPONSIVE */
@media(max-width:900px){

.checkout-wrapper{
    grid-template-columns:1fr;
    padding:20px;
}

.summary-box{
    order:-1;
    position:static;
}

}
  </style>
</head>
<body>

<header id="bg">
    <div class="logo"><i class="fas fa-gem"></i><span>Zivara</span></div>
    <a href="Cart.php" style="color:var(--black); text-decoration:none;">
        <i class="fas fa-arrow-left"></i> Back to Cart</a>
</header>

<div class="checkout-wrapper" id="bg">
    <div class="checkout-main">
        <div class="card-section">
            <h2>Shipping Information</h2>
            <div class="grid-2">
              <div class="form-group">
<label>Full Name</label>
<input type="text" id="name">
<span class="error" id="nameError"></span>
</div>
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="tel" id="phone" placeholder="+91 00000 00000">
                    <span class="error" id="phoneError"></span>
                </div>
            </div>
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" id="email" placeholder="john@example.com">
                <span class="error" id="emailError"></span>
            </div>
            <div class="form-group">
                <label>Street Address</label>
                <input type="text" id="address" placeholder="House No, Building, Area">
                <span class="error" id="addressError"></span>
            </div>
            <div class="form-group">
                <label>City</label>
                <input type="text" id="city" placeholder="e.g. Mumbai">
                <span class="error" id="cityError"></span>
            </div>
            <div class="form-group">
                <label>State</label>
                <input type="text" id="state" placeholder="e.g. Maharashtra">
                <span class="error" id="stateError"></span>
            </div>
        </div>

        <div class="card-section">
            <h2>Payment Method</h2>
            <div class="payment-options">
                <div class="pay-method active" onclick="setPayment('card', this)"><i class="fas fa-credit-card"></i>Card</div>
                <div class="pay-method" onclick="setPayment('upi', this)"><i class="fas fa-mobile-alt"></i>UPI</div>
                <div class="pay-method" onclick="setPayment('cod', this)"><i class="fas fa-truck"></i>COD</div>
            </div>
            
            <div id="payment-fields">
                <input type="text" placeholder="Card Number (0000 0000 0000 0000)">
                <div class="grid-2" style="margin-top:10px;">
                    <input type="text" placeholder="MM/YY">
                    <input type="password" placeholder="CVV">
                </div>
            </div>
        </div>
    </div>

    <aside class="summary-box" >
        <div class="card-section">
            <h2>Order Summary</h2>
            <div id="checkout-items">
                </div>
            <div class="summary-item"><span>Shipping</span><span style="color:green;">FREE</span></div>
            <div class="summary-item total-row">
                <span>Total Amount</span>
                <span id="total-price">₹0</span>
            </div>
            <button class="btn-finish" onclick="completeOrder()">Place Order</button>
        </div>
    </aside>
</div>

<!-- <script>
    // 1. Fetch Cart Data
    let cart = JSON.parse(localStorage.getItem("cart")) || [];
    let itemContainer = document.getElementById("checkout-items");
    let priceDisplay = document.getElementById("total-price");
    let total = 0;

    if(cart.length === 0) {
        alert("Your cart is empty!");
        window.location.href = "index.php";
    }

    cart.forEach(item => {
        let priceNum = parseInt(item.price.replace(/[^0-9]/g,""));
        total += priceNum;
        itemContainer.innerHTML += `
            <div class="summary-item">
                <span>${item.name}</span>
                <span>${item.price}</span>
            </div>
        `;
    });
    priceDisplay.innerText = "₹" + total;

    // 2. Toggle Payment Logic
    function setPayment(type, element) {
        document.querySelectorAll('.pay-method').forEach(m => m.classList.remove('active'));
        element.classList.add('active');
        
        let fieldArea = document.getElementById('payment-fields');
        if(type === 'upi') {
            fieldArea.innerHTML = '<input type="text" placeholder="Enter UPI ID (username@upi)">';
        } else if(type === 'cod') {
            fieldArea.innerHTML = '<p style="font-size:14px; color:#666; background:#f9f9f9; padding:10px; border-left:3px solid var(--gold);">Cash on Delivery selected. Please pay at the time of delivery.</p>';
        } else {
            fieldArea.innerHTML = '<input type="text" placeholder="Card Number"><div class="grid-2" style="margin-top:10px;"><input type="text" placeholder="MM/YY"><input type="password" placeholder="CVV"></div>';
        }
    }

    // 3. Complete Order Logic
    function completeOrder() {
        const name = document.getElementById('name').value;
        if(!name) { alert("Please enter your name!"); return; }

        alert("Order Successful! Thank you for choosing Zivara.");
        localStorage.removeItem("cart"); // Clear cart only now
        window.location.href = "home.php";
    }
</script> -->

<script>

/* ==============================
   LOAD PRODUCT FROM CART OR BUY NOW
============================== */

let cart = JSON.parse(localStorage.getItem("cart")) || [];

let buyProduct = JSON.parse(localStorage.getItem("buyNowProduct"));

/* If Buy Now is clicked */
if(buyProduct){
    cart = [buyProduct];
    localStorage.setItem("cart", JSON.stringify(cart));
    localStorage.removeItem("buyNowProduct");
}

/* If cart is empty */
if(cart.length === 0){
    window.location.href = "Cart.php";
}

/* ==============================
   SHOW ORDER SUMMARY
============================== */

let itemContainer = document.getElementById("checkout-items");
let priceDisplay = document.getElementById("total-price");

let total = 0;

cart.forEach(item => {

let priceNum = parseInt(item.price.replace(/[^0-9]/g,""));
total += priceNum;

itemContainer.innerHTML += `
<div class="summary-item">
<span>${item.name}</span>
<span>${item.price}</span>
</div>
`;

});

priceDisplay.innerText = "₹" + total;

/* ==============================
   PAYMENT METHOD SWITCH
============================== */

function setPayment(type, element){

document.querySelectorAll(".pay-method")
.forEach(m => m.classList.remove("active"));

element.classList.add("active");

let fieldArea = document.getElementById("payment-fields");

if(type === "upi"){
fieldArea.innerHTML =
'<input type="text" placeholder="Enter UPI ID">';
}

else if(type === "cod"){
fieldArea.innerHTML =
'<p style="font-size:14px;background:#f9f9f9;padding:10px;border-left:3px solid #C9A227;">Cash on Delivery selected. Pay on delivery.</p>';
}

else{
fieldArea.innerHTML =
`<input type="text" placeholder="Card Number">
<div class="grid-2" style="margin-top:10px;">
<input type="text" placeholder="MM/YY">
<input type="password" placeholder="CVV">
</div>`;
}

}

/* ==============================
   COMPLETE ORDER
============================== */

function showError(id,message){
document.getElementById(id).innerText = message;
}

function clearErrors(){
document.querySelectorAll(".error").forEach(e=>{
e.innerText="";
});
}

function completeOrder(){

clearErrors();

let name = document.getElementById("name").value.trim();
let phone = document.getElementById("phone").value.trim();
let email = document.getElementById("email").value.trim();
let address = document.getElementById("address").value.trim();
let city = document.getElementById("city").value.trim();
let state = document.getElementById("state").value.trim();

let paymentInputs = document.querySelectorAll("#payment-fields input");

// ⭐ Shipping Validation
let valid = true;

if(name === ""){
showError("nameError","Name is required");
valid = false;
}

if(phone === ""){
showError("phoneError","Phone is required");
valid = false;
}

if(email === ""){
showError("emailError","Email is required");
valid = false;
}

if(address === ""){
showError("addressError","Address is required");
valid = false;
}

if(city === ""){
showError("cityError","City is required");
valid = false;
}

if(state === ""){
showError("stateError","State is required");
valid = false;
}

// ⭐ Payment Validation
paymentInputs.forEach((input,index)=>{
if(input.value.trim() === ""){
input.style.border = "1px solid red";
valid = false;
}
else{
input.style.border = "1px solid #ddd";
}
});

if(!valid) return;

// ⭐ Success Order
alert("Order placed successfully 💎");

localStorage.removeItem("cart");

window.location.href = "home.php";
}
</script>

</body>
</html>