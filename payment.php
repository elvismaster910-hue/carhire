<?php
session_start();
include('includes/db.php');

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$booking_id = $_GET['booking_id'];

// GET BOOKING INFO
$sql = "SELECT bookings.*, cars.price_per_day 
        FROM bookings 
        JOIN cars ON bookings.car_id = cars.id 
        WHERE bookings.id='$booking_id'";
$result = mysqli_query($conn, $sql);
$booking = mysqli_fetch_assoc($result);

if(isset($_POST['pay']))
{
    $phone = $_POST['phone'];
    $amount = $_POST['amount'];
    $transaction = "MPESA".rand(10000,99999);

   $insert = "INSERT INTO payments(booking_id,phone,amount,transaction_id,status)
           VALUES('$booking_id','$phone','$amount','$transaction','Completed')";

mysqli_query($conn, $insert);

// AUTO UPDATE BOOKING AFTER PAYMENT
$update = "UPDATE bookings 
           SET payment_status='Paid', status='Approved'
           WHERE id='$booking_id'";

mysqli_query($conn, $update);

    mysqli_query($conn,$sql);

    echo "<script>alert('Payment Successful. Transaction ID: $transaction'); window.location='user_dashboard.php';</script>";
}
?>

<h2>Make Payment</h2>

<form method="POST" action="mpesa/stkpush.php">

    <input type="text" name="phone" placeholder="2547XXXXXXXX" required>

    <input type="hidden" name="amount" value="<?php echo $amount; ?>">

    <button type="submit">Pay with M-Pesa</button>

</form>