<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "car_hiring_db"
);

if(!$conn){
    die("Database Connection Failed");
}

?>