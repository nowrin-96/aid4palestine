<?php
include 'includes/db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $name, $email, $password);

    if ($stmt->execute()) {
        echo "<h3 style='color:green;'>✅ Registration successful!</h3>";
        echo "<a href='login.php'>Click here to login</a>";
    } else {
        echo "<h3>❌ Error: " . $stmt->error . "</h3>";
    }

    $stmt->close();
    $conn->close();
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Register - Aid4Palestine</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #F8F8CB;
      text-align: center;
      padding: 60px;
    }
    form {
      background: #B8CBA3;
      padding: 30px;
      border-radius: 15px;
      display: inline-block;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    input {
      margin: 10px;
      padding: 10px;
      width: 80%;
      border-radius: 8px;
      border: 1px solid #ccc;
    }
    button {
      background-color: #5A827E;
      color: white;
      border: none;
      padding: 10px 25px;
      border-radius: 8px;
      cursor: pointer;
      transition: 0.3s;
    }
    button:hover {
      background-color: #84AE92;
    }
  </style>
</head>
<body>
  <h2>Create an Account</h2>
  <form action="register.php" method="POST">
    <input type="text" name="name" placeholder="Full Name" required><br>
    <input type="email" name="email" placeholder="Email Address" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button type="submit">Register</button>
  </form>
</body>
</html>