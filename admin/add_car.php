<?php
include '../config/db.php';
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $type = $_POST['type'];
    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmp, "../car_images/".$image);

    mysqli_query($conne, "INSERT INTO cars(name,type,image) VALUES('$name','$type','$image')");
    echo "Car Added Successfully!";
}
?>

<h2>Add Car</h2>
<form method="post" enctype="multipart/form-data">
    <input type="text" name="name" placeholder="Car Name" required><br><br>
    
    <select name="type" required>
        <option value="">Select Type</option>
        <option value="most_searched">Most Searched</option>
        <option value="latest">Latest</option>
    </select><br><br>

    <input type="file" name="image" required><br><br>
    <button type="submit" name="submit">Add Car</button>
    <a href="dashboard.php" class="btn btn-secondary mb-3"> Back to Dashboard</a>
</form>
