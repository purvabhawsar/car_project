<?php
include '../config/db.php';


include '../header/header.php';
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h2>Admin Dashboard</h2>

<a href="add_banner.php" class="btn btn-primary btn-sm">Add Banner</a>
<a href="add_car.php" class="btn btn-success btn-sm">Add Car</a>

<hr>

<h4>Banners</h4>
<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Image</th>
        <th>Action</th>
    </tr>
<?php
$banners = mysqli_query($conne, "SELECT * FROM cars_banner");
while($row = mysqli_fetch_assoc($banners)){
?>
<tr>
    <td><?= $row['id']; ?></td>
    <td><?= $row['title']; ?></td>
    <td><img src="../banner_images/<?= $row['image']; ?>" width="80"></td>
    <td>
        

<a href="edit_banner.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="delete.php?type=banner&id=<?= $row['id']; ?>" class="btn btn-danger btn-sm">Delete</a>



    </td>
</tr>
<?php } ?>
</table>

<hr>

<h4>Cars</h4>
<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Type</th>
        <th>Image</th>
        <th>Action</th>
    </tr>
<?php
$cars = mysqli_query($conne, "SELECT * FROM cars");
while($row = mysqli_fetch_assoc($cars)){
?>
<tr>
    <td><?= $row['id']; ?></td>
    <td><?= $row['name']; ?></td>
    <td><?= $row['type']; ?></td>
    <td><img src="../car_images/<?= $row['image']; ?>" width="80"></td>
    <td>


           <a href="edit_car.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="delete.php?type=car&id=<?= $row['id']; ?>" class="btn btn-danger btn-sm">Delete</a>

    </td>
</tr>
<?php } ?>
</table>

</body>
</html>
