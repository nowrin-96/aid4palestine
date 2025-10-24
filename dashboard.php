
<?php
session_start();
if(!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}
$user_name = $_SESSION['user_name'];
$user_email = $_SESSION['user_email'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Dashboard - Aid4Palestine</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body { background-color: #F8F8CB; font-family: 'Poppins', sans-serif; margin: 0; }
    header { background-color: #5A827E; color: white; text-align: center; padding: 20px; }
    .container { max-width: 800px; margin: 40px auto; background-color: #B8CBA3; padding: 25px; border-radius: 15px; }
    h2 { color: #5A827E; }
    .user-info { background-color: #84AE92; color: white; padding: 20px; border-radius: 10px; margin-bottom: 30px; }
    .buttons { display: flex; justify-content: space-around; }
    .btn { background-color: #5A827E; color: white; padding: 12px 20px; border-radius: 8px; text-decoration: none; transition: 0.3s; }
    .btn:hover { background-color: #84AE92; }
    footer { text-align: center; margin-top: 40px; color: #5A827E; }
  </style>
</head>
<body>
  <header>🌿 HalaAid</header>
  <div class="container">
    <h2>Welcome, <?php echo htmlspecialchars($user_name); ?>!</h2>
    <div class="user-info">
      <p><strong>Name:</strong> <?php echo htmlspecialchars($user_name); ?></p>
      <p><strong>Email:</strong> <?php echo htmlspecialchars($user_email); ?></p>
    </div>
    <div class="buttons">
  <a href="products.php" class="btn">🛒 View Products</a>
  <a href="donate.php" class="btn">💖 Donate Now</a>
  <a href="donation_history.php" class="btn">📜 My Donations</a>
</div>

  </div>
  <footer>© 2025 Aid4Palestine. All rights reserved.</footer>
</body>
</html>