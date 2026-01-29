<?php
include 'config/db.php'; // connect to DB

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = mysqli_real_escape_string($conne, $_POST['name']);
    $phone = mysqli_real_escape_string($conne, $_POST['phone']);
    $email = mysqli_real_escape_string($conne, $_POST['email']);
    $address = mysqli_real_escape_string($conne, $_POST['address']);
    
    
    if(isset($_POST['car_types'])){
        $car_types = implode(",", $_POST['car_types']);
    } else {
        $car_types = '';
    }

    $sql = "INSERT INTO users_registration (name, phone, email, address, car_types) 
            VALUES ('$name','$phone','$email','$address','$car_types')";

    if(mysqli_query($conne, $sql)){
        echo "<h3 style='text-align:center; margin-top:50px;'>Form submitted successfully!</h3>";
        echo "<p style='text-align:center;'><a href='form.php'>Go Back</a></p>";
    } else {
        echo "Error: " . mysqli_error($conne);
    }
}
?>
