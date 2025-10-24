<?php
session_start();

// Redirect to login if user not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Include database connection
include('includes/db_connect.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Our Products | HalaAid</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background-color: #F8F8CB;
      color: #333;
    }

    header {
      background-color: #5A827E;
      color: white;
      text-align: center;
      padding: 20px;
      font-size: 1.5rem;
    }

    .container {
      max-width: 1000px;
      margin: 40px auto;
      background-color: #B8CBA3;
      padding: 25px;
      border-radius: 15px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    h2 {
      color: #5A827E;
      text-align: center;
      margin-bottom: 30px;
    }

    .products {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
    }

    .product-card {
      background-color: #84AE92;
      border-radius: 12px;
      padding: 15px;
      color: white;
      text-align: center;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      transition: transform 0.3s;
    }

    .product-card:hover {
      transform: scale(1.05);
    }

    .product-card img {
      width: 100%;
      height: 180px;
      object-fit: cover;
      border-radius: 10px;
    }

    .product-card h3 {
      margin-top: 10px;
      font-size: 1.1rem;
    }

    .product-card p {
      font-size: 0.9rem;
      margin: 8px 0;
    }

    .price {
      background-color: #5A827E;
      display: inline-block;
      padding: 5px 10px;
      border-radius: 5px;
      font-weight: 600;
      margin-bottom: 10px;
    }

    .btn {
      background-color: #5A827E;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      text-decoration: none;
      display: inline-block;
      transition: 0.3s;
    }

    .btn:hover {
      background-color: #84AE92;
    }

    footer {
      text-align: center;
      margin-top: 40px;
      font-size: 0.9rem;
      color: #5A827E;
    }
  </style>
</head>
<body>
  <header>🛒 HalaAid Products</header>

  <div class="container">
    <h2>Stand for Humanity with Every Purchase</h2>

    <div class="products">
      <?php
      $query = "SELECT * FROM products";
      $result = mysqli_query($conn, $query);

      if(mysqli_num_rows($result) > 0) {
        while($row = mysqli_fetch_assoc($result)) {
          echo "
            <div class='product-card'>
              <img src='images/{$row['image']}' alt='{$row['name']}'>
              <h3>{$row['name']}</h3>
              <p>{$row['description']}</p>
              <span class='price'>₹{$row['price']}</span><br>
              <a href='donate.php' class='btn'>Donate Now</a>
            </div>
          ";
        }
      } else {
        echo "<p style='text-align:center;color:#5A827E;'>No products available yet.</p>";
      }
      ?>
    </div>
  </div>

  <footer>© 2025 HalaAid. All rights reserved.</footer>
</body>
</html>