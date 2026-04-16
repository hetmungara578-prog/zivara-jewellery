<!DOCTYPE html>
<html>
<head>
<title>Orders - Zivara Admin</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500&display=swap" rel="stylesheet">

<style>
*{
  margin:0;
  padding:0;
  box-sizing:border-box;
}

body{
  font-family:'Segoe UI', sans-serif;
  background:#f4f1eb;
}

/* LAYOUT */
.admin-container{
  display:flex;
  min-height:100vh;
}

/* SIDEBAR */
.sidebar{
  width:250px;
  background:#111;
  color:#fff;
  padding:30px 20px;
}

.sidebar h2{
  font-family:'Playfair Display', serif;
  color:#b8860b;
  margin-bottom:40px;
  text-align:center;
}

.sidebar a{
  display:block;
  color:#ccc;
  text-decoration:none;
  padding:12px 15px;
  border-radius:6px;
  margin-bottom:10px;
  transition:0.3s;
}

.sidebar a:hover{
  background:#b8860b;
  color:#fff;
}

/* MAIN */
.main{
  flex:1;
  padding:40px;
}

/* PAGE TITLE */
.page-title{
  font-family:'Playfair Display', serif;
  font-size:26px;
  margin-bottom:30px;
}

/* TABLE CONTAINER */
.table-container{
  background:#fff;
  padding:25px;
  border-radius:10px;
  box-shadow:0 5px 20px rgba(0,0,0,0.05);
  overflow-x:auto;
}

table{
  width:100%;
  border-collapse:collapse;
  min-width:900px;
}

table th, table td{
  padding:14px;
  text-align:left;
  border-bottom:1px solid #eee;
  font-size:14px;
}

table th{
  background:#fafafa;
  font-weight:600;
}

/* STATUS BADGES */
.status{
  padding:6px 12px;
  border-radius:20px;
  font-size:12px;
  font-weight:600;
}

.completed{
  background:#d4edda;
  color:#155724;
}

.pending{
  background:#fff3cd;
  color:#856404;
}

.cancelled{
  background:#f8d7da;
  color:#721c24;
}

/* ACTION BUTTON */
.view-btn{
  background:#b8860b;
  color:#fff;
  padding:6px 12px;
  border-radius:5px;
  text-decoration:none;
  font-size:13px;
  transition:0.3s;
}

.view-btn:hover{
  background:#000;
}

/* RESPONSIVE */
@media(max-width:768px){

  .admin-container{
    flex-direction:column;
  }

  .sidebar{
    width:100%;
    text-align:center;
  }

  .sidebar a{
    display:inline-block;
    margin:5px;
  }

  .main{
    padding:20px;
  }

}
</style>
</head>

<body>

<div class="admin-container">

  <!-- SIDEBAR -->
  <div class="sidebar">
    <h2>Zivara Admin</h2>

    <a href="Dashboard.php">Dashboard</a>
    <a href="add.php">Add Product</a>
    <a href="view.php">View Products</a>
    <a href="orders.php">Orders</a>
    <a href="customer.php">Customers</a>
  </div>

  <!-- MAIN -->
  <div class="main">

    <div class="page-title">All Orders</div>

    <div class="table-container">
      <table>

        <tr>
          <th>Order ID</th>
          <th>Customer</th>
          <th>Product</th>
          <th>Amount</th>
          <th>Payment</th>
          <th>Status</th>
          <th>Action</th>
        </tr>

        <tr>
          <td>#1001</td>
          <td>Rahul Sharma</td>
          <td>Gold Ring</td>
          <td>₹5,000</td>
          <td>UPI</td>
          <td><span class="status completed">Completed</span></td>
          <td><a href="#" class="view-btn">View</a></td>
        </tr>

        <tr>
          <td>#1002</td>
          <td>Priya Mehta</td>
          <td>Diamond Necklace</td>
          <td>₹15,000</td>
          <td>Card</td>
          <td><span class="status pending">Pending</span></td>
          <td><a href="#" class="view-btn">View</a></td>
        </tr>

        <tr>
          <td>#1003</td>
          <td>Amit Verma</td>
          <td>Bracelet</td>
          <td>₹3,500</td>
          <td>Cash on Delivery</td>
          <td><span class="status cancelled">Cancelled</span></td>
          <td><a href="#" class="view-btn">View</a></td>
        </tr>

      </table>
    </div>

  </div>

</div>

</body>
</html>