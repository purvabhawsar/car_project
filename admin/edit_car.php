<?php
include '../config/db.php';
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];
$data = mysqli_fetch_assoc(
    mysqli_query($conne, "SELECT * FROM cars WHERE id=$id")
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Car</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h3>Edit Car</h3>

<form method="post" enctype="multipart/form-data">
    <input type="text" name="name" class="form-control mb-2"
           value="<?= $data['name']; ?>" required>

    <select name="type" class="form-control mb-2">
        <option value="most_searched" <?= $data['type']=='most_searched'?'selected':''; ?>>Most Searched</option>
        <option value="latest" <?= $data['type']=='latest'?'selected':''; ?>>Latest</option>
    </select>

    <p>Current Image:</p>
    <img src="../car_images/<?= $data['image']; ?>" width="120"><br><br>

    <input type="file" name="image" class="form-control mb-2">

    <button name="update" class="btn btn-success">Update</button>
</form>

<?php
if(isset($_POST['update'])){
    $name = $_POST['name'];
    $type = $_POST['type'];

    if($_FILES['image']['name'] != ''){
        $image = $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../car_images/".$image);
    } else {
        $image = $data['image'];
    }

    mysqli_query($conne, "UPDATE cars SET name='$name', type='$type', image='$image' WHERE id=$id");

    header("Location: dashboard.php");
}
?>

</body>
</html>
