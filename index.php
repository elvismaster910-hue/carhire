<?php
session_start();
include('includes/db.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Hiring System</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<!-- HEADER -->
<header>
    <div class="logo">
        Vialuxy company limited
    </div>

    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            
            <li><a href="#cars">Cars</a></li>

            <?php if(isset($_SESSION['user_id'])) { ?>
                <li><a href="user_dashboard.php">My Bookings</a></li>
                <li>Welcome, <?php echo $_SESSION['fullname']; ?></li>
                <li><a href="logout.php">Logout</a></li>

            <?php } else { ?>

                <li><a href="register.php">Register</a></li>
                <li><a href="login.php">Login</a></li>

            <?php } ?>

        </ul>
    </nav>
</header>

<!-- HERO SECTION -->
<section class="hero">

    <div class="hero-content">

        <h1>Find Your Perfect Car</h1>

        <p>
            Rent affordable and luxury vehicles
            for business and personal travel.
        </p>

        <a href="#cars">
            <button class="btn">Hire Now</button>
        </a>

    </div>

</section>

<!-- BOOKING SECTION -->
<section class="booking-section">

    <h2>Book Your Car</h2>

    <form class="booking-form">

        <input type="text" placeholder="Pick-up Location">

        <input type="date">

        <input type="date">

        <select>
            <option>Select Car Type</option>
            <option>Sedan</option>
            <option>SUV</option>
            <option>Luxury</option>
            <option>Van</option>
        </select>

        <button type="submit">Search Cars</button>

    </form>

</section>

<!-- CARS SECTION -->
<section class="cars-section" id="cars">

    <h2>Featured Cars</h2>

    <div class="car-container">

        <?php
        $query = "SELECT * FROM cars";
        $result = mysqli_query($conn, $query);

        while($row = mysqli_fetch_assoc($result))
        {
        ?>

        <div class="car-card">

            <img src="images/<?php echo $row['image']; ?>">

            <h3><?php echo $row['car_name']; ?></h3>

            <p>KES <?php echo number_format($row['price_per_day']); ?> / Day</p>

            <a href="book.php?car_id=<?php echo $row['id']; ?>">
                <button class="btn">Hire Now</button>
            </a>

        </div>

        <?php } ?>

    </div>

</section>

</body>
</html>