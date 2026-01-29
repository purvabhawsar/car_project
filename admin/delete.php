<?php
include '../config/db.php';
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

$type = $_GET['type'];
$id = $_GET['id'];

if($type == 'banner'){
    mysqli_query($conne, "DELETE FROM cars_banner WHERE id=$id");
}
elseif($type == 'car'){
    mysqli_query($conne, "DELETE FROM cars WHERE id=$id");
}

header("Location: dashboard.php");
exit;
