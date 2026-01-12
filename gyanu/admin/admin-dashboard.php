<?php
session_start();

// block access if admin not logged in
if(!isset($_SESSION["admin"])) {
    header("Location: admin-login.php");
    exit;
}

// DB Connection
include "admin-config.php";

// get some counts for dashboard cards
$users = $conn->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc();
$dest = $conn->query("SELECT COUNT(*) AS total FROM destinations")->fetch_assoc();
// $feedback = $conn->query("SELECT COUNT(*) AS total FROM feedback")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

<style>
body{
  font-family: Arial;
  margin:0;
  background:#f4f6f9;
}
.topbar{
  background:#1e73be;
  color:white;
  padding:12px 20px;
  font-size:18px;
}
.sidebar{
  width:220px;
  height:100vh;
  background:#ffffff;
  border-right:1px solid #ddd;
  position:fixed;
  top:48px;
  left:0;
}
.sidebar a{
  display:block;
  padding:12px 15px;
  color:#333;
  text-decoration:none;
  border-bottom:1px solid #eee;
}
.sidebar a:hover{
  background:#1e73be;
  color:white;
}
.content{
  margin-left:240px;
  padding:20px;
}
.cardbox{
  display:grid;
  grid-template-columns:repeat(3,1fr);
  gap:15px;
}
.card{
  background:white;
  padding:20px;
  border-radius:10px;
  box-shadow:0 0 10px rgba(0,0,0,.1);
}
.card h2{margin:0;}
.value{font-size:28px;font-weight:bold;}
.btn{
  display:inline-block;
  padding:8px 12px;
  margin-top:10px;
  border-radius:6px;
  text-decoration:none;
  color:white;
}
.green{background:#2ecc71;}
.blue{background:#3498db;}
.orange{background:#f39c12;}
</style>

</head>
<body>

<div class="topbar">
  Admin Dashboard — Welcome <?php echo $_SESSION["admin"]; ?>
</div>

<div class="sidebar">
  <a href="admin-dashboard.php">🏠 Dashboard</a>
  <a href="destination-crud.php">🗺 Manage Destinations</a>
  <a href="users-crud.php">👥 Manage Users</a>
  <a href="feedback-crud.php">💬 Manage Feedback</a>
  <a href="admin-logout.php">🚪 Logout</a>
</div>

<div class="content">

<h2>System Overview</h2>

<div class="cardbox">

<div class="card">
  <h2>Users</h2>
  <div class="value"><?php echo $users["total"]; ?></div>
  <a class="btn blue" href="users-crud.php">View Users</a>
</div>

<div class="card">
  <h2>Destinations</h2>
  <div class="value"><?php echo $dest["total"]; ?></div>
  <a class="btn green" href="destination-crud.php">Manage Destinations</a>
</div>

<!-- <div class="card">
  <h2>Feedback</h2>
  <div class="value"><?php echo $feedback["total"]; ?></div>
  <a class="btn orange" href="feedback-crud.php">View Feedback</a>
</div> -->

</div>

</div>

</body>
</html>


