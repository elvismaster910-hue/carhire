<?php
session_start();
include('../includes/db.php');

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}

// GET ALL BOOKINGS WITH USER + CAR DETAILS
$sql = "SELECT bookings.*, 
               users.fullname, users.email, 
               cars.car_name, cars.price_per_day
        FROM bookings
        JOIN users ON bookings.user_id = users.id
        JOIN cars ON bookings.car_id = cars.id
        ORDER BY bookings.id DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Bookings</title>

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

        .container{
            padding:20px;
        }

        table{
            width:100%;
            border-collapse:collapse;
            background:white;
        }

        th, td{
            padding:12px;
            border:1px solid #ddd;
            text-align:center;
        }

        th{
            background:#ff6600;
            color:white;
        }

        .pending{ color:orange; font-weight:bold; }
        .approved{ color:green; font-weight:bold; }
        .rejected{ color:red; font-weight:bold; }

        .paid{ color:green; font-weight:bold; }
        .unpaid{ color:red; font-weight:bold; }

        a{
            text-decoration:none;
            margin:0 5px;
            font-weight:bold;
        }

        .approve{ color:green; }
        .reject{ color:red; }
    </style>
</head>

<body>

<div class="header">
    <h1>All Bookings</h1>
</div>

<div class="container">

<table>

<tr>
    <th>User</th>
    <th>Email</th>
    <th>Car</th>
    <th>Price/Day</th>
    <th>Pickup Date</th>
    <th>Return Date</th>
    <th>Booking Status</th>
    <th>Payment Status</th>
    <th>Actions</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>

    <td><?php echo $row['fullname']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['car_name']; ?></td>
    <td>KES <?php echo number_format($row['price_per_day']); ?></td>
    <td><?php echo $row['pickup_date']; ?></td>
    <td><?php echo $row['return_date']; ?></td>

    <td class="<?php echo strtolower($row['status']); ?>">
        <?php echo $row['status']; ?>
    </td>

    <td class="<?php echo strtolower($row['payment_status']); ?>">
        <?php echo $row['payment_status']; ?>
    </td>

    <td>

        <!-- APPROVE -->
        <a class="approve"
           href="update_booking.php?id=<?php echo $row['id']; ?>&status=Approved">
           Approve
        </a>

        |

        <!-- REJECT -->
        <a class="reject"
           href="update_booking.php?id=<?php echo $row['id']; ?>&status=Rejected">
           Reject
        </a>

    </td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>