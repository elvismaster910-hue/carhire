<?php
session_start();
include('includes/db.php');
if(isset($_POST['register']))
{
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
   $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    if(isset($_POST['register']))
{
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // CHECK IF EMAIL EXISTS
    $check = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $check);

    if(mysqli_num_rows($result) > 0)
    {
        echo "<script>alert('Email already exists! Try logging in.');</script>";
    }
    else
    {
        $sql = "INSERT INTO users(fullname,email,phone,password)
                VALUES('$fullname','$email','$phone','$password')";

        if(mysqli_query($conn,$sql))
        {
            echo "<script>alert('Registration Successful');</script>";
        }
        else
        {
            echo "<script>alert('Registration Failed');</script>";
        }
    }
}
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="register-container">

    <h2>Create Account</h2>

    <form method="POST">

        <input type="text"
               name="fullname"
               placeholder="Full Name"
               required>

        <input type="email"
               name="email"
               placeholder="Email Address"
               required>

        <input type="text"
               name="phone"
               placeholder="Phone Number"
               required>

        <input type="password"
               name="password"
               placeholder="Password"
               required>

        <button type="submit"
                name="register">
            Register
        </button>

    </form>

</div>

</body>
</html>