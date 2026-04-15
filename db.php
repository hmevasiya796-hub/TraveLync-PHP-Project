<?php
$host = "127.0.0.1:3309"; 
$user = "root";
$pass = "";
$dbname = "travelync";

$conn = mysqli_connect($host, $user, $pass, $dbname);
if (!$conn) {
    die("Database not connect: " . mysqli_connect_error());
}
?>