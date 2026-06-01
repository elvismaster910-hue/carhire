<?php
session_start();
include('../includes/db.php');

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}

// GET CAR ID
$id = $_GET['id'];

// FETCH CAR DATA
$sql = "SELECT * FROM cars WHERE id='$id'";
$result = mysqli_query($conn, $sql);
$car = mysqli_fetch_assoc($result);

// UPDATE CAR
if(isset($_POST['update']))
{
    $name = $_POST['car_name'];
    $type = $_POST['car_type'];
    $price = $_POST['price'];

    // IF NEW IMAGE UPLOADED
    if($_FILES['image']['name'] != "")
    {
        $image = $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../images/".$image);

        $update = "UPDATE cars SET
                    car_name='$name',
                    car_type='$type',
                    price_per_day='$price',
                    image='$image'
                    WHERE id='$id'";
    }
    else
    {
        $update = "UPDATE cars SET
                    car_name='$name',
                    car_type='$type',
                    price_per_day='$price'
                    WHERE id='$id'";
    }

    mysqli_query($conn, $update);

    echo "<script>alert('Car Updated Successfully'); window.location='view_cars.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Car</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="register-container">

    <h2>Edit Car</h2>

    <form method="POST" enctype="multipart/form-data">

        <input type="text" name="car_name"
               value="<?php echo $car['car_name']; ?>"
               required>

        <input type="text" name="car_type"
               value="<?php echo $car['car_type']; ?>"
               required>

        <input type="number" name="price"
               value="<?php echo $car['price_per_day']; ?>"
               required>

        <p>Current Image:</p>
        <img src="../images/<?php echo $car['image']; ?>" width="120">

        <input type="file" name="image">

        <button type="submit" name="update">Update Car</button>

    </form>

</div>

</body>
</html>