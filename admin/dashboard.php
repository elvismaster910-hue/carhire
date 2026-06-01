<?php
session_start();
include('../includes/db.php');

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>

    <style>
        body{
            font-family: Arial;
            background:#f4f4f4;
            margin:0;
        }

        .header{
            background:#111;
            color:white;
            padding:15px;
            text-align:center;
        }

        .nav{
            background:#ff6600;
            padding:10px;
            text-align:center;
        }

        .nav a{
            color:white;
            margin:10px;
            text-decoration:none;
            font-weight:bold;
        }

        .container{
            padding:30px;
            text-align:center;
        }

        .card{
            display:inline-block;
            background:white;
            padding:20px;
            margin:10px;
            width:200px;
            box-shadow:0 0 10px rgba(0,0,0,0.1);
            border-radius:10px;
        }
    </style>
</head>

<body>

<div class="header">
    <h1>Car Hire Admin Panel</h1>
</div>

<div class="nav">
    <a href="dashboard.php">Dashboard</a>
    <a href="view_cars.php">Manage Cars</a>
    <a href="add_car.php">Add Cars</a>
    <a href="bookings.php">Bookings</a>
    <a href="logout.php">Logout</a>
</div>

<div class="container">

    <?php
    $cars = mysqli_query($conn, "SELECT COUNT(*) AS total FROM cars");
    $users = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users");
    $bookings = mysqli_query($conn, "SELECT COUNT(*) AS total FROM bookings");
    $pending = mysqli_query($conn, "SELECT COUNT(*) AS total FROM bookings WHERE status='Pending'");

    $c = mysqli_fetch_assoc($cars);
    $u = mysqli_fetch_assoc($users);
    $b = mysqli_fetch_assoc($bookings);
    $p = mysqli_fetch_assoc($pending);
    ?>

    <h2>Welcome Admin 👋</h2>

    <div class="card">
        <h3>Total Cars</h3>
        <p><?php echo $c['total']; ?></p>
    </div>

    <div class="card">
        <h3>Total Users</h3>
        <p><?php echo $u['total']; ?></p>
    </div>

    <div class="card">
        <h3>Total Bookings</h3>
        <p><?php echo $b['total']; ?></p>
    </div>

    <div class="card">
        <h3>Pending Bookings</h3>
        <p><?php echo $p['total']; ?></p>
    </div>

</div>

</body>
</html>