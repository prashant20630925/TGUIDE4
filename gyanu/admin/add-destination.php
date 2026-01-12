<?php
session_start();
include "admin-config.php";

if(isset($_POST['add'])) {

    $name = $_POST['name'];
    $location = $_POST['location'];
    $description = $_POST['description'];

    // image upload
    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmp, "../images/destination/".$image);

    $sql = "INSERT INTO destinations (name, location, image, description)
            VALUES ('$name', '$location', '$image', '$description')";

    if($conn->query($sql)) {
        header("Location: destination-crud.php");
        exit();
    } else {
        echo "Error adding destination";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Destination</title>
</head>
<body>

<h2>Add New Destination</h2>

<form method="POST" enctype="multipart/form-data">

    <input type="text" name="name" placeholder="Destination Name" required><br><br>

    <input type="text" name="location" placeholder="Location" required><br><br>

    <textarea name="description" placeholder="Description" required></textarea><br><br>

    <input type="file" name="image" required><br><br>

    <button type="submit" name="add">Add Destination</button>

</form>

</body>
</html>

