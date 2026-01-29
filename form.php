<?php
include 'header/header.php'; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Selection Form</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f4f4;
        }
        .form-container {
            max-width: 600px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px #aaa;
        }
        .checkbox-group label {
            margin-right: 15px;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2 class="text-center mb-4">Select Your Car</h2>
    <form action="save_form.php" method="post">
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Address</label>
            <textarea name="address" class="form-control" rows="3"></textarea>
        </div>

        <div class="mb-3 checkbox-group">
            <label>Select Car Types:</label><br>
            <label><input type="checkbox" name="car_types[]" value="Hatchback"> Hatchback</label>
            <label><input type="checkbox" name="car_types[]" value="Sedan"> Sedan</label>
            <label><input type="checkbox" name="car_types[]" value="SUV"> SUV</label>
        </div>

        <button type="submit" class="btn btn-primary w-100">Submit</button>
    </form>
</div>
<footer>
    <?php
    include 'footer/footer.php'; 

    ?>
</footer>

</body>
</html>
