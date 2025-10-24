
<?php
session_start();
include('includes/db_connect.php');

// Redirect to login if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $amount = $_POST['amount'];
    $note = $_POST['note'];
    $user_id = $_SESSION['user_id'];

    // Insert into donations table
    $sql = "INSERT INTO donations (user_id, amount, note, donation_date) VALUES (?, ?, ?, NOW())";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ids", $user_id, $amount, $note);

    if ($stmt->execute()) {
        $message = "✅ Thank you for your donation!";
    } else {
        $message = "❌ Error: Could not process your donation.";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Donate - Aid4Palestine</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f8f4;
            text-align: center;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 450px;
            margin: 80px auto;
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 10px rgba(0,0,0,0.15);
        }
        h1 {
            color: #145a32;
            margin-bottom: 20px;
        }
        input, textarea {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #aaa;
            border-radius: 8px;
            font-size: 15px;
        }
        button {
            background-color: #2ecc71;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #27ae60;
        }
        a {
            display: block;
            margin-top: 15px;
            text-decoration: none;
            color: #145a32;
        }
        .message {
            color: #1e8449;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>💚 Donate to Aid4Palestine</h1>

    <?php if($message != "") echo "<p class='message'>$message</p>"; ?>

    <form method="POST" action="">
        <input type="number" name="amount" step="0.01" min="1" required placeholder="Enter amount (₹)">
        <textarea name="note" rows="3" placeholder="Add a message (optional)"></textarea>
        <button type="submit">Donate Now</button>
    </form>

    <a href="dashboard.php">⬅ Back to Dashboard</a>
</div>

</body>
</html>