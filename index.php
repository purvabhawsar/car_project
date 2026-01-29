<?php
include 'config/db.php';
 include 'header/header.php'; 



?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cars</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5f5f5;
        }
        header {
            background: #0d6efd;
            color: white;
        }
        .section-title {
            font-weight: bold;
            margin-bottom: 15px;
        }
        .car-card {
            background: white;
            padding: 10px;
            border-radius: 8px;
            box-shadow: 0 0 8px rgba(0,0,0,0.1);
            transition: transform 0.2s;
        }
        .car-card:hover {
            transform: scale(1.03);
        }
        .car-card img {
            border-radius: 6px;
        }
       
    </style>
</head>
<body>




<div class="container my-4">
    <div class="row g-3">
        <?php
        $banners = mysqli_query($conne, "SELECT * FROM cars_banner");
        while($banner = mysqli_fetch_assoc($banners)){
        ?>
            <div class="col-12 col-md-4">
                <div class="car-card text-center">
                    <img src="banner_images/<?php echo $banner['image']; ?>" class="img-fluid">
                    <h6 class="mt-2"><?php echo $banner['title']; ?></h6>
                </div>
            </div>
        <?php } ?>
    </div>
</div>


<div class="container my-4">
    <h4 class="section-title">Most Searched Cars</h4>
    <div class="row g-3">
        <?php
        $cars = mysqli_query($conne, "SELECT * FROM cars WHERE type='most_searched'");
        while($car = mysqli_fetch_assoc($cars)){
        ?>
            <div class="col-6 col-md-3">
                <div class="car-card text-center">
                    <img src="car_images/<?php echo $car['image']; ?>" class="img-fluid">
                    <p class="mt-2 mb-0"><?php echo $car['name']; ?></p>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

<div class="container my-4">
    <h4 class="section-title">Latest Cars</h4>
    <div class="row g-3">
        <?php
        $cars = mysqli_query($conne, "SELECT * FROM cars WHERE type='latest'");
        while($car = mysqli_fetch_assoc($cars)){
        ?>
            <div class="col-6 col-md-3">
                <div class="car-card text-center">
                    <img src="car_images/<?php echo $car['image']; ?>" class="img-fluid">
                    <p class="mt-2 mb-0"><?php echo $car['name']; ?></p>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

<?php
include 'footer/footer.php'; 
?>

</body>
</html>
