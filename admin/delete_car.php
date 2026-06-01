<?php
session_start();
include('../includes/db.php');

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

// STEP 1: DELETE RELATED BOOKINGS FIRST
$deleteBookings = "DELETE FROM bookings WHERE car_id='$id'";
mysqli_query($conn, $deleteBookings);

// STEP 2: DELETE CAR
$sql = "DELETE FROM cars WHERE id='$id'";
mysqli_query($conn, $sql);

header("Location: view_cars.php");
exit();
?>