<?php
session_start();
include('includes/db.php');

// CHECK LOGIN
if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

// GET CAR ID
$car_id = $_GET['car_id'];

// FETCH CAR DETAILS
$car_query = "SELECT * FROM cars WHERE id='$car_id'";
$car_result = mysqli_query($conn, $car_query);
$car = mysqli_fetch_assoc($car_result);

// BOOK CAR
if(isset($_POST['book']))
{
    $user_id = $_SESSION['user_id'];
    $pickup_location = $_POST['pickup_location'];
    $pickup_date = $_POST['pickup_date'];
    $return_date = $_POST['return_date'];

    $sql = "INSERT INTO bookings(user_id,car_id,pickup_location,pickup_date,return_date)
            VALUES('$user_id','$car_id','$pickup_location','$pickup_date','$return_date')";

    if(mysqli_query($conn,$sql))
    {
        echo "<script>alert('Booking Successful!'); window.location='index.php';</script>";
    }
    else
    {
        echo "<script>alert('Booking Failed');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book Car</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="register-container">

    <h2>Book Car: <?php echo $car['car_name']; ?></h2>

    <form method="POST">

        <input type="text" name="pickup_location" placeholder="Pickup Location" required>

        <input type="date" name="pickup_date" required>

        <input type="date" name="return_date" required>

        <button type="submit" name="book">Confirm Booking</button>

    </form>

</div>

</body>
</html>