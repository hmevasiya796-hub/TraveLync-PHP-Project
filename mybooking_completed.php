<?php
session_start();
include 'db.php';

$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;
$today   = date('Y-m-d');

// Date chali gayi to completed mein dikhao
$query  = "SELECT * FROM bookings WHERE user_id = '$user_id' AND journey_date < '$today' ORDER BY journey_date DESC";
$result = mysqli_query($conn, $query);
$count  = mysqli_num_rows($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TraveLync - Completed Bookings</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Eagle+Lake&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="Style/Travelync.css">
    <script src="nav.js" defer></script>
</head>
<body>
<?php include 'nav_include.php'; ?>

<main>
    <div class="mybooking_tabs">
        <a href="mybooking_upcoming.php"><button class="mybooking_btn">Upcoming</button></a>
        <a href="mybooking_completed.php"><button class="mybooking_btn active">Completed</button></a>
    </div>

    <?php if($count > 0): ?>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
            <div class="booking_show">
                <div class="booking_header">
                    <span class="title_row">
                        <?php
                            if($row['type'] == 'bus')    echo '🚌 BUS';
                            elseif($row['type'] == 'train')  echo '🚂 TRAIN';
                            elseif($row['type'] == 'flight') echo '✈️ FLIGHT';
                            else echo '🎫 TICKET';
                        ?>
                        &nbsp;|&nbsp; <?= $row['operator'] ? $row['operator'] : 'TraveLync' ?>
                    </span>
                    <span class="status_badge" style="background:#f0f9ff; color:#0369a1;">COMPLETED</span>
                </div>
                <div class="booking_body">
                    <div class="second_row">
                        <span class="blue_book">PNR:</span> <?= $row['pnr'] ?>
                    </div>
                    <div class="date_row">
                        <?= date("d M Y", strtotime($row['journey_date'])) ?>
                    </div>
                    <div class="time_row">
                        <span><?= $row['from_city'] ?></span>
                        <div class="time_arrow"></div>
                        <span><?= $row['to_city'] ?></span>
                    </div>
                    <div>
                        <span class="blue_book">Passenger:</span>
                        <?= $row['p_name'] ?> &nbsp;(Seat: <?= $row['seat_no'] ?>)
                    </div>
                    <div>
                        <span class="blue_book">Class:</span> <?= $row['class_type'] ?>
                    </div>
                    <div>
                        <span class="blue_book">Amount Paid:</span> ₹<?= $row['amount'] ?>
                    </div>
                </div>
                <div class="button_booking">
                    <button onclick="let rating = prompt('Rate your journey (1 to 5 stars):'); if(rating) alert('Thank you for rating us ' + rating + ' stars!');">
                    ⭐ Rate Journey
                    </button>

                <a href="view_ticket.php?pnr=<?= $row['pnr'] ?>" target="_blank" style="text-decoration: none;">
                    <button type="button">📥 Download Ticket</button>
                </a>
                </div>
            </div>
        <?php endwhile; ?>

    <?php else: ?>
        <div style="text-align:center; padding:60px 20px; font-family:'Poppins',sans-serif;">
            <div style="font-size:48px; margin-bottom:16px;">✅</div>
            <h3 style="color:#1a1a2e; margin-bottom:8px;">No Completed Bookings</h3>
            <p style="color:#6b7280; margin-bottom:24px;">Your completed trips will appear here.</p>
            <a href="Booking.php"><button class="book-btn">Book Now</button></a>
        </div>
    <?php endif; ?>
</main>

<?php include 'footer_include.php'; ?>
</body>
</html>