<!DOCTYPE html>
<html>
<head>
<title>Checkout | Zivara</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet">

<style>
body{
  margin:0;
  font-family:'Segoe UI', sans-serif;
  background:#f4f1eb;
}

/* MAIN */
.checkout-wrapper{
  max-width:1100px;
  margin:50px auto;
  background:#fff;
  padding:40px;
  border-radius:12px;
  box-shadow:0 10px 30px rgba(0,0,0,0.08);
}

/* PRODUCT SUMMARY */
.product-summary{
  display:flex;
  align-items:center;
  gap:20px;
  border-bottom:1px solid #eee;
  padding-bottom:20px;
  margin-bottom:30px;
}

.product-summary img{
  width:100px;
  height:100px;
  object-fit:cover;
  border-radius:10px;
}

.product-info h3{
  font-family:'Playfair Display', serif;
  margin:0;
  font-size:20px;
}

.product-info p{
  margin:5px 0 0;
  color:#b8860b;
  font-weight:600;
}

/* FORM */
.checkout-form{
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:20px;
}

.checkout-form input,
.checkout-form textarea{
  padding:10px;
  border:1px solid #ddd;
  border-radius:6px;
  font-size:14px;
}

.checkout-form textarea{
  grid-column:1/3;
}

/* PAYMENT */
.payment-method{
  grid-column:1/3;
  margin-top:20px;
}

.payment-method h4{
  margin-bottom:10px;
  font-family:'Playfair Display', serif;
}

.payment-option{
  display:flex;
  align-items:center;
  gap:10px;
  margin-bottom:8px;
}

/* TOTAL + BUTTON */
.checkout-footer{
  margin-top:30px;
  display:flex;
  justify-content:space-between;
  align-items:center;
  border-top:1px solid #eee;
  padding-top:20px;
}

.total{
  font-size:18px;
  font-weight:600;
}

.place-order{
  background:#b8860b;
  color:white;
  border:none;
  padding:12px 30px;
  cursor:pointer;
  border-radius:6px;
  transition:0.3s;
}

.place-order:hover{
  background:#000;
}

/* RESPONSIVE */
@media(max-width:800px){
  .checkout-form{
    grid-template-columns:1fr;
  }
  .checkout-form textarea,
  .payment-method{
    grid-column:1;
  }
}
</style>
</head>

<body>

<div class="checkout-wrapper">

  <!-- PRODUCT SMALL IMAGE -->
  <div class="product-summary">
    <img src="images/image5.png" alt="Ring">
    <div class="product-info">
      <h3>Elegant Shine Ring</h3>
      <p>₹5,199</p>
    </div>
  </div>

  <!-- FORM -->
  <form action="order-success.php">

    <div class="checkout-form">
      <input type="text" placeholder="Full Name" required>
      <input type="email" placeholder="Email Address" required>
      <input type="text" placeholder="Phone Number" required>
      <input type="number" value="1" min="1">
      <textarea rows="3" placeholder="Delivery Address" required></textarea>

      <!-- PAYMENT METHOD -->
      <div class="payment-method">
  <h4>Select Payment Method</h4>

  <div class="payment-option">
    <input type="radio" name="payment" value="cod" required onclick="togglePayment()">
    <label>Cash on Delivery</label>
  </div>

  <div class="payment-option">
    <input type="radio" name="payment" value="upi" onclick="togglePayment()">
    <label>UPI</label>
  </div>

  

  <!-- UPI FIELD (Hidden by default) -->
  <div id="upiField" style="display:none; margin-top:10px;">
    <input type="text" placeholder="Enter UPI ID (example@upi)" 
           style="width:100%; padding:10px; border:1px solid #ddd; border-radius:6px;">
  </div>
</div>
    <div class="checkout-footer">
      <div class="total">Total: ₹5,199</div>
      <button class="place-order">Place Order</button>
    </div>

  </form>

</div>
<script>
function togglePayment(){
  const paymentMethods = document.getElementsByName("payment");
  const upiField = document.getElementById("upiField");

  let selectedValue = "";

  for(let i = 0; i < paymentMethods.length; i++){
    if(paymentMethods[i].checked){
      selectedValue = paymentMethods[i].value;
    }
  }

  if(selectedValue === "upi"){
    upiField.style.display = "block";
  } else {
    upiField.style.display = "none";
  }
}
</script>

</body>
</html>