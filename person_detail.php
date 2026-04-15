<?php
session_start();
include 'db.php';

if(isset($_POST['person_d'])){
    $_SESSION['p_name']   = $_POST['passenger_name'];
    $_SESSION['p_age']    = $_POST['passenger_age'];
    $_SESSION['p_gender'] = $_POST['passenger_gender'];
    $_SESSION['seat_no']  = $_POST['seat_no'];

    header("Location: contact._detail.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TraveLync - Passenger Detail</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Eagle+Lake&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="Style/Travelync.css">
    <script src="nav.js" defer></script>
</head>
<body>
<?php include 'nav_include.php'; ?>
<main>
    <div class="person_detail">
        <div class="person_detail_heading">Passenger Detail</div>
        <form method="POST" action="person_detail.php">
            <div class="Person_name">
                <label for="p_name">Full Name</label><br>
                <input type="text" id="p_name" name="passenger_name" placeholder="Enter Full Name">
            </div>
            <div class="Person_age">
                <label for="p_age">Age</label><br>
                <input type="number" id="p_age" name="passenger_age" placeholder="Enter Your Age">
            </div>
            <div class="person_gender">
                <label for="p_gender">Gender</label><br>
                <input type="text" id="p_gender" name="passenger_gender" placeholder="Male / Female">
            </div>
            <div class="seat">
                <label for="p_seat">Seat No.</label><br>
                <input type="text" id="p_seat" name="seat_no" placeholder="Enter Seat No.">
            </div>
            <br>
            <a href="journey_detail.php"><input type="button" value="Previous" class="person_btn"></a>
            &nbsp;&nbsp;&nbsp;
            <input type="submit" value="Next" class="person_btn" name="person_d">
        </form>
    </div>
</main>
<?php include 'footer_include.php'; ?>
</body>
</html>