<?php
session_start();
include('../includes/db.php');

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}

if(isset($_POST['add']))
{
    $name = $_POST['car_name'];
    $type = $_POST['car_type'];
    $price = $_POST['price'];
    $image = $_FILES['image']['name'];

    move_uploaded_file($_FILES['image']['tmp_name'], "../images/".$image);

    $sql = "INSERT INTO cars(car_name,car_type,price_per_day,image)
            VALUES('$name','$type','$price','$image')";

    mysqli_query($conn,$sql);

    echo "<script>alert('Car Added Successfully');</script>";
}
?>

<h2>Add Car</h2>

<form method="POST" enctype="multipart/form-data">

    <input type="text" name="car_name" placeholder="Car Name" required>

    <input type="text" name="car_type" placeholder="Car Type" required>

    <input type="number" name="price" placeholder="Price Per Day" required>

    <input type="file" name="image" required>

    <button type="submit" name="add">Add Car</button>

</form>