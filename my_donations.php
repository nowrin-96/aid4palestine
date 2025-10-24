<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}
include('includes/db_connect.php');

$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM donations WHERE user_id = ? ORDER BY id DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Donations | HalaAid</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
body{font-family:'Poppins',sans-serif;background:#F8F8CB;margin:0;}
header{background:#5A827E;color:white;text-align:center;padding:15px;}
table{width:80%;margin:40px auto;border-collapse:collapse;background:#B8CBA3;border-radius:10px;overflow:hidden;}
th,td{padding:12px;text-align:center;border-bottom:1px solid #84AE92;}
th{background:#5A827E;color:white;}
a{color:#5A827E;text-decoration:none;}
</style>
</head>
<body>
<header>📜 My Donation History</header>
<table>
<tr><th>ID</th><th>Amount (₹)</th><th>Message</th><th>Date</th></tr>
<?php while($row=$result->fetch_assoc()){ ?>
<tr>
<td><?= $row['id']; ?></td>
<td><?= $row['amount']; ?></td>
<td><?= htmlspecialchars($row['message']); ?></td>
<td><?= $row['created_at'] ?? ''; ?></td>
</tr>
<?php } ?>
</table>
<center><a href="dashboard.php">⬅ Back to Dashboard</a></center>
</body>
</html>
\