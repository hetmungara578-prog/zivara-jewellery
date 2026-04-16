<!DOCTYPE html>
<html>
<head>
<title>Zivara Admin Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500&display=swap" rel="stylesheet">
<link href="style.css" rel="stylesheet">



</head>

<body id="bg">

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

    <div class="topbar">
      <h1>Dashboard Overview</h1>
      <a href="admin-login.php" class="logout-btn">Logout</a>
    </div>

    <!-- PRODUCTS SECTION -->
    <div class="section">
      <div class="section-header">
        <h2>Total Products (12)</h2>
        <a href="add-product.php" class="add-btn">+ Add Product</a>
      </div>

      <table>
        <tr>
          <th>Product Name</th>
          <th>Category</th>
          <th>Price</th>
          <th>Action</th>
        </tr>

        <tr>
          <td>Gold Ring</td>
          <td>Rings</td>
          <td>₹5,000</td>
          <td>
            <a href="#" class="action-btn">Edit</a>
            <a href="#" class="action-btn">Delete</a>
          </td>
        </tr>

        <tr>
          <td>Diamond Necklace</td>
          <td>Necklace</td>
          <td>₹15,000</td>
          <td>
            <a href="#" class="action-btn">Edit</a>
            <a href="#" class="action-btn">Delete</a>
          </td>
        </tr>

      </table>
    </div>

    <!-- ORDERS SECTION -->
    <div class="section">
      <div class="section-header">
        <h2>Total Orders (8)</h2>
        <a href="#" class="add-btn">View All Orders</a>
      </div>

      <table>
        <tr>
          <th>Order ID</th>
          <th>Customer</th>
          <th>Amount</th>
          <th>Status</th>
        </tr>

        <tr>
          <td>#1001</td>
          <td>Rahul</td>
          <td>₹5,000</td>
          <td>Completed</td>
        </tr>

        <tr>
          <td>#1002</td>
          <td>Priya</td>
          <td>₹15,000</td>
          <td>Pending</td>
        </tr>
      </table>
    </div>

  </div>

</div>

</body>
</html>