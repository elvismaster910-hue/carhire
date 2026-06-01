<?php
session_start();
include('includes/db.php');

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// GET USER BOOKINGS
$sql = "SELECT bookings.*, cars.car_name, cars.image, cars.price_per_day
        FROM bookings
        JOIN cars ON bookings.car_id = cars.id
        WHERE bookings.user_id = '$user_id'";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard</title>

    <link rel="stylesheet" href="css/style.css">

    <style>
        body{
            font-family: Arial;
            background:#f5f5f5;
            margin:0;
        }

        h1{
            text-align:center;
            padding:20px;
        }

        .dashboard{
            text-align:center;
            padding:20px;
        }

        .booking-card{
            display:inline-block;
            width:300px;
            margin:15px;
            background:white;
            box-shadow:0 0 10px rgba(0,0,0,0.1);
            border-radius:10px;
            overflow:hidden;
        }

        .booking-card img{
            width:100%;
            height:180px;
            object-fit:cover;
        }

        .content{
            padding:10px;
        }

        .status{
            font-weight:bold;
            margin-top:5px;
        }

        .Pending{ color:orange; }
        .Approved{ color:green; }
        .Rejected{ color:red; }

        button{
            background:#ff6600;
            color:white;
            border:none;
            padding:10px 15px;
            margin-top:10px;
            cursor:pointer;
            border-radius:5px;
        }

        button:hover{
            background:#e65c00;
        }
    </style>
</head>

<body>

<h1>My Dashboard</h1>

<div class="dashboard">

    <?php while($row = mysqli_fetch_assoc($result)) { ?>

        <div class="booking-card">

            <img src="images/<?php echo $row['image']; ?>">

            <div class="content">

                <h3><?php echo $row['car_name']; ?></h3>

                <p>KES <?php echo number_format($row['price_per_day']); ?> / Day</p>

                <p>Pickup: <?php echo $row['pickup_date']; ?></p>
                <p>Return: <?php echo $row['return_date']; ?></p>

               <p class="status">
                    Booking: <?php echo $row['status']; ?><br>
                    Payment: <?php echo $row['payment_status']; ?>
                </p>

                <!-- PAY NOW BUTTON (ONLY IF APPROVED OR ALWAYS OPTIONAL) -->
                <a href="payment.php?booking_id=<?php echo $row['id']; ?>">
                    <button>Pay Now</button>
                </a>

            </div>

        </div>

    <?php } ?>

</div>

</body>
</html>