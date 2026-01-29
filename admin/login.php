<?php

include '../config/db.php';
include '../header/header.php';


if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    
    if($username == 'admin' && $password == 'admin123'){
        $_SESSION['admin'] = true;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid Login";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h3>Admin Login</h3>

<?php if(isset($error)) echo "<p class='text-danger'>$error</p>"; ?>

<form method="post">
    <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>
    <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
    <button name="login" class="btn btn-primary">Login</button>
</form>

</body>
</html>
<?php
include '../footer/footer.php';
?>
