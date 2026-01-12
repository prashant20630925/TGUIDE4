<!-- <?php
include "config.php";

$id = $_GET["id"];

$sql = "SELECT * FROM destinations WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i",$id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
?>

<h2><?php echo $data["name"]; ?></h2>
<p><?php echo $data["description"]; ?></p>
<p>Location: <?php echo $data["location"]; ?></p>

<img src="images/<?php echo $data["image"]; ?>" width="300"> -->


<?php
include "config.php";

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM destinations WHERE id=$id");
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title><?php echo $row['name']; ?></title>
</head>
<body>

<h1><?php echo $row['name']; ?></h1>
<img src="./images/destination/<?php echo $row['image']; ?>" width="400">

<p><b>Location:</b> <?php echo $row['location']; ?></p>
<p><?php echo $row['description']; ?></p>

<a href="mainPage.php">← Back</a>

</body>
</html>

