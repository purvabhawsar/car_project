<?php
include '../config/db.php';
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

if(isset($_POST['submit'])){
    $title = $_POST['title'];
    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmp, "../banner_images/".$image);

    mysqli_query($conne, "INSERT INTO cars_banner(title,image) VALUES('$title','$image')");
    echo "Banner Added Successfully!";
}
?>

<h2>Add Banner</h2>
<form method="post" enctype="multipart/form-data">
    <input type="text" name="title" placeholder="Banner Title" required><br><br>
    <input type="file" name="image" required><br><br>
    <button type="submit" name="submit">Add Banner</button>
    <a href="dashboard.php" class="btn btn-secondary mb-3">← Back to Dashboard</a>

</form>
