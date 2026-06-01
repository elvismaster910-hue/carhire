<?php
session_start();
include('../includes/db.php');

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}

$sql = "SELECT * FROM cars";
$result = mysqli_query($conn,$sql);
?>

<h2>Manage Cars</h2>

<a href="add_car.php">Add New Car</a>

<table border="1" width="100%">
<tr>
    <th>Image</th>
    <th>Name</th>
    <th>Type</th>
    <th>Price</th>
    <th>Actions</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>
    <td><img src="../images/<?php echo $row['image']; ?>" width="100"></td>
    <td><?php echo $row['car_name']; ?></td>
    <td><?php echo $row['car_type']; ?></td>
    <td><?php echo $row['price_per_day']; ?></td>

    <td>
        <a href="edit_car.php?id=<?php echo $row['id']; ?>">Edit</a> |
        <a href="delete_car.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this car?')">Delete</a>
    </td>
</tr>

<?php } ?>

</table>