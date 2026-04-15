<?php
session_start();
if (!isset($_SESSION['isloggedin'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TraveLync - Booking</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Eagle+Lake&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="Style/Travelync.css">
    <script src="nav.js" defer></script>
</head>
<body>
<?php include 'nav_include.php'; ?>
<main>
    <div class="main_btp">
        <a href="bus.php"><div class="bus_select"><img src="imge/bus-station-sign-logo-png_seeklogo-254233.png" class="bus_bi" alt="Bus"><b class="bi_text">Bus</b></div></a>
        <a href="train.php"><div class="train_select"><img src="imge/aazxp92hb.png" class="train_bi" alt="Train"><b class="bi_text">Train</b></div></a>
        <a href="plane.php"><div class="plane_select"><img src="imge/download (2).png" class="plane_bi" alt="Flight"><b class="bi_text">Flight</b></div></a>
    </div>
    <div class="route_form">
        <div class="route_form_title">&#128269; Search Your Journey</div>
        <form method="get" action="availabe.php">
            <div class="from_to">
                <div class="from_location">
                    <label for="from_city">From Location</label>
                    <input type="text" id="from_city" name="from_city" placeholder="e.g. Mumbai" class="route_input">
                </div>
                <div class="to_location">
                    <label for="to_city">To Location</label>
                    <input type="text" id="to_city" name="to_city" placeholder="e.g. Pune" class="route_input">
                </div>
            </div>
            <div class="date">
                <label for="travel_date">Date of Booking</label>
                <input type="date" id="travel_date" name="travel_date">
            </div>
            <input type="submit" value="Search Tickets" class="input_search">
        </form>
    </div>
</main>
<?php include 'footer_include.php'; ?>
</body>
</html>