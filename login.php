 <?php
include('includes/db_connect.php');
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];

            header("Location: dashboard.php");
            exit();
        } else {
            echo "<p style='color:red;'>❌ Invalid password.</p>";
        }
    } else {
        echo "<p style='color:red;'>❌ No user found with this email.</p>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Login - HalaAid</title>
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
  <h2>Login</h2>
  <form method="POST">
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button type="submit">Login</button>
  </form>
  <p>Don't have an account? <a href="register.php">Register here</a></p>
</body>
</html>