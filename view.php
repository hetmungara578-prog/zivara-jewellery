<!DOCTYPE html>
<html>
<head>
<title>View Products - Zivara Admin</title>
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

    <div class="page-title">All Products</div>

    <div class="table-container">
      <table>

        <tr>
          <th>Image</th>
          <th>Product Name</th>
          <th>Category</th>
          <th>Price</th>
          <th>Description</th>
          <th>Action</th>
        </tr>

        <tr>
          <td><img src="../images/image1.jpg" class="product-img"></td>
          <td>Gold Ring</td>
          <td>Rings</td>
          <td>₹5,000</td>
          <td>Elegant gold ring with fine detailing.</td>
          <td>
            <a href="#" class="edit-btn">Edit</a>
            <a href="#" class="delete-btn">Delete</a>
          </td>
        </tr>

        <tr>
          <td><img src="../images/image2.jpg" class="product-img"></td>
          <td>Diamond Necklace</td>
          <td>Necklace</td>
          <td>₹15,000</td>
          <td>Premium diamond necklace for special occasions.</td>
          <td>
            <a href="#" class="edit-btn">Edit</a>
            <a href="#" class="delete-btn">Delete</a>
          </td>
        </tr>

        <tr>
          <td><img src="../images/image11.jpg" class="product-img"></td>
          <td>Diamond Bracelet</td>
          <td>Bracelet</td>
          <td>₹20,000</td>
          <td>Elegant diamond bracelet for daily wear.</td>
          <td>
            <a href="#" class="edit-btn">Edit</a>
            <a href="#" class="delete-btn">Delete</a>
          </td>
        </tr>

      </table>
    </div>

  </div>

</div>

</body>
</html>