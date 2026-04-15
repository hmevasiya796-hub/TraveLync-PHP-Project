<?php
session_start();
include 'db.php';
$from_cities = mysqli_query($conn, "SELECT DISTINCT from_city FROM routes ORDER BY from_city ASC");
$to_cities   = mysqli_query($conn, "SELECT DISTINCT to_city FROM routes ORDER BY to_city ASC");

if(isset($_POST['journey_d'])){
    $_SESSION['j_from']  = $_POST['from_city'];
    $_SESSION['j_to']    = $_POST['to_city'];
    $_SESSION['j_date']  = $_POST['journey_date'];
    $_SESSION['j_class'] = $_POST['class_type'];

    header("Location: person_detail.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TraveLync - Journey Detail</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Eagle+Lake&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="Style/Travelync.css">
    <script src="nav.js" defer></script>
</head>
<body>
<?php include 'nav_include.php'; ?>
<main>
    <form class="Journey_detail_form" method="POST" action="journey_detail.php">
        <h2>Journey Detail</h2>
        <label for="from_sel">From:</label>
        <select id="from_sel" name="j_from">
            <option value="">-- Select --</option>
                <?php while($city = mysqli_fetch_assoc($from_cities)): ?>
            <option value="<?= $city['from_city'] ?>"><?= $city['from_city'] ?></option>
                <?php endwhile; ?>
        </select>
        &nbsp;&nbsp;
        <label for="to_sel">To:</label>
        <select id="to_sel" name="j_to">
            <option value="">-- Select --</option>
                <?php while($city = mysqli_fetch_assoc($to_cities)): ?>
            <option value="<?= $city['to_city'] ?>"><?= $city['to_city'] ?></option>
                <?php endwhile; ?>
        </select>
        <br><br>
        <label for="journey_date">Date of Journey:</label>
        <input type="date" id="journey_date" name="journey_date" style="width:200px;">
        <br><br>
        <label for="class_type">Class / Type:</label>
        <select id="class_type" name="class_type">
            <option value="sleeper">Sleeper</option>
            <option value="seater">Seater</option>
            <option value="economic">Economic</option>
            <option value="business">Business</option>
        </select>
        <br><br>
        <a href="availabe.php"><input type="button" value="Previous" class="btn"></a>
        &nbsp;&nbsp;
        <input type="submit" value="Next" class="btn" name="journey_d">
    </form>
</main>
<?php include 'footer_include.php'; ?>
</body>
</html>