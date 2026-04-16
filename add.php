<!DOCTYPE html>
<html>
<head>
<title>Add Product - Zivara Admin</title>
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

    <div class="page-title">Add New Product</div>

    <div class="form-container">
      <form action="" method="POST" enctype="multipart/form-data">

        <div class="form-group">
          <label>Product Name</label>
          <input type="text" name="product_name" required>
        </div>

        <div class="form-group">
          <label>Category</label>
          <select name="category" required>
            <option value="">Select Category</option>
            <option>Rings</option>
            <option>Necklace</option>
            <option>Bracelet</option>
            <option>Earrings</option>
          </select>
        </div>

        <div class="form-group">
          <label>Price (₹)</label>
          <input type="number" name="price" required>
        </div>

        <div class="form-group">
          <label>Description</label>
          <textarea name="description" required></textarea>
        </div>

        <div class="form-group">
          <label>Care Instructions</label>
          <textarea name="care"></textarea>
        </div>

        <div class="form-group">
          <label>Product Image</label>
          <input type="file" name="image" required>
        </div>

        <button type="submit" class="submit-btn">Add Product</button>

      </form>
    </div>

  </div>

</div>

</body>
</html>