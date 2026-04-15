<?php
session_start();

if(isset($_POST['contact_d'])){
    $_SESSION['cd_email']  = $_POST['cd_email'];
    $_SESSION['cd_mobile'] = $_POST['cd_mobile'];

    header("Location: payment.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TraveLync - Contact Detail</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Eagle+Lake&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="Style/Travelync.css">
    <script src="nav.js" defer></script>
</head>
<body>
<?php include 'nav_include.php'; ?>
<main>
    <form class="contact_detail_form" method="POST" action="payment.php">
        <h2>Contact Detail</h2>
        <label for="cd_email">Email:</label><br>
        <input type="email" id="cd_email" name="email" placeholder="Enter your Email"><br>
        <label for="cd_mobile">Mobile Number:</label><br>
        <input type="tel" id="cd_mobile" name="mobile" placeholder="Enter Mobile Number"><br><br>
        <a href="person_detail.php"><input type="button" value="Previous" class="btn"></a>
        &nbsp;&nbsp;
        <a href="payment.php"><input type="button" value="Proceed to Pay" class="btn"></a>
    </form>
</main>
<?php include 'footer_include.php'; ?>
</body>
</html>