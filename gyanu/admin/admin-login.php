<?php
session_start();
include "admin-config.php";

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $username = $_POST["username"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM admins WHERE username=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s",$username);
    $stmt->execute();
    $result = $stmt->get_result();

    if($row = $result->fetch_assoc()){
        if(hash("sha256",$password) == $row["password"]){

            $_SESSION["admin"] = $row["username"];
            header("Location: admin-dashboard.php");
            exit;
        }
    }

    $error = "Invalid username or password";
}
?>

<!DOCTYPE html>
<html>
<head>
    <style>
body{
  font-family:Arial;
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
.card{
  background:white;
  padding:20px;
  border-radius:10px;
  box-shadow:0 0 10px rgba(0,0,0,.1);
  margin-bottom:20px;
}
table{
  width:100%;
  border-collapse:collapse;
  background:white;
}
th,td{
  padding:10px;
  border:1px solid #ddd;
}
th{
  background:#1e73be;
  color:white;
}
.action a{
  margin-right:8px;
}
.btn{
  padding:6px 10px;
  border-radius:5px;
  text-decoration:none;
  color:white;
}
.btn-add{background:#2ecc71;}
.btn-edit{background:#f1c40f;}
.btn-del{background:#e74c3c;}
</style>

<title>Admin Login</title>

<style>
body{
  font-family: Arial;
  background:#f2f2f2;
}
.container{
  width:360px;
  margin:100px auto;
  padding:25px;
  background:white;
  border-radius:10px;
  box-shadow:0 0 10px rgba(0,0,0,.2);
}
input{
  width:100%;
  padding:10px;
  margin:10px 0;
}
button{
  width:100%;
  padding:10px;
  background:#1e73be;
  border:none;
  color:white;
  font-size:16px;
  cursor:pointer;
}
button:hover{
  background:#125a94;
}
.error{color:red;}
</style>
</head>

<body>

<div class="container">
<h2>Admin Login</h2>

<?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

<form method="POST">
  <input type="text" name="username" placeholder="Enter Username" required>
  <input type="password" name="password" placeholder="Enter Password" required>
  <button type="submit">Login</button>
</form>
</div>

</body>
</html>




