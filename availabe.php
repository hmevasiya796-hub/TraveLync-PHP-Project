<?php
session_start();
require 'db.php';

$from  = isset($_GET['from_city'])   ? mysqli_real_escape_string($conn, $_GET['from_city'])   : '';
$to    = isset($_GET['to_city'])     ? mysqli_real_escape_string($conn, $_GET['to_city'])     : '';
$date  = isset($_GET['travel_date']) ? $_GET['travel_date'] : '';

$query = "SELECT * FROM routes 
          WHERE LOWER(from_city) = LOWER('$from') 
          AND   LOWER(to_city)   = LOWER('$to')
          ORDER BY price ASC";

$result = mysqli_query($conn, $query);
$count  = mysqli_num_rows($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TraveLync - Available Tickets</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Eagle+Lake&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="Style/Travelync.css">
    <script src="nav.js" defer></script>
</head>
<body>

<nav class="nav_bar">
    <div class="nav_menu">
        <div class="logo">TraveLync</div>
        <ul>
            <a href="Booking.php"><li>Booking</li></a>
            <a href="mybooking_upcoming.php"><li>My Booking</li></a>
            <a href="contact.php"><li>Contact Us</li></a>
            <a href="about.php"><li>About Us</li></a>
            <div id="guste_nav" style="display:flex; gap:12px; align-items:center;">
                <a href="login.php"><button class="nav-btn login-btn">Login</button></a>
                <a href="register.php"><button class="nav-btn register-btn">Register</button></a>
            </div>
            <div id="logout" style="display:none; align-items:center; gap:12px;">
                <span id="nav_username" style="color:#ccc; font-size:14px;"></span>
                <button class="logout-btn" onclick="logout()">Logout</button>
            </div>
        </ul>
    </div>
</nav>

<main>
    <div class="page_header">
        <h2>Available Options</h2>
        <?php if ($from && $to) { ?>
            <p style="color:#6b7280; font-size:15px; font-family:'Poppins',sans-serif; margin-top:6px;">
                <?= htmlspecialchars($from) ?> → <?= htmlspecialchars($to) ?>
                <?php if ($date) echo " &nbsp;|&nbsp; " . date("d M Y", strtotime($date)); ?>
                &nbsp;|&nbsp; <b><?= $count ?> result<?= $count != 1 ? 's' : '' ?> found</b>
            </p>
        <?php } ?>
    </div>

    <div class="tickets">
        <?php if ($count > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <div class="ticket_format">

                    <?php
                        if ($row['type'] == 'bus')    echo '<h4>🚌 ' . $row['operator'] . '</h4>';
                        if ($row['type'] == 'train')  echo '<h4>🚂 ' . $row['operator'] . '</h4>';
                        if ($row['type'] == 'flight') echo '<h4>✈️ ' . $row['operator'] . '</h4>';
                    ?>

                    <b class="rating">⭐ <?= $row['rating'] ?></b>

                    <p><span class="label">Departs:</span> <?= $row['depart_time'] ?> (<?= $row['from_city'] ?>)</p>
                    <p><span class="label">Arrives:</span> <?= $row['arrive_time'] ?> (<?= $row['to_city'] ?>)</p>
                    <p><span class="label">Duration:</span> <?= $row['duration'] ?></p>

                    <?php if ($row['live_track']): ?>
                        <p class="right_live">✅ Live Track Available</p>
                    <?php else: ?>
                        <p style="color:#9ca3af; font-size:13px;">❌ No Live Track</p>
                    <?php endif; ?>

                    <div>
                        <span class="p_label">Price:</span>
                        <span class="p-value">₹<?= number_format($row['price']) ?></span>
                    </div>

                    <div>
                        <span style="font-size:13px; color:#6b7280;">
                            <?= $row['seats_left'] ?> seats left
                        </span>
                    </div>

                    <div>
                        <a href="journey_detail.php?route_id=<?= $row['id'] ?>&date=<?= $date ?>">
                            <button class="book-btn">Book Now</button>
                        </a>
                    </div>

                </div>
            <?php endwhile; ?>

        <?php else: ?>
            <div style="text-align:center; padding:60px 20px; font-family:'Poppins',sans-serif;">
                <div style="font-size:48px; margin-bottom:16px;">🔍</div>
                <h3 style="color:#1a1a2e; margin-bottom:8px;">No routes found</h3>
                <p style="color:#6b7280; margin-bottom:24px;">
                    No tickets available for 
                    <b><?= htmlspecialchars($from) ?></b> → 
                    <b><?= htmlspecialchars($to) ?></b>
                </p>
                <a href="Booking.php">
                    <button class="book-btn">Try Another Search</button>
                </a>
            </div>
        <?php endif; ?>
    </div>
</main>

<footer>
    <div class="Footer_grid">
        <div class="Logo_footer"><h3 class="logo">TraveLync</h3><p class="sub">Travel Smart. Arrive Faster.</p></div>
        <div class="footer_booking"><span class="footer_col_title">Services</span><span>Bus Ticket</span><span>Train Ticket</span><span>Flight Ticket</span><span>Live Tracking</span></div>
        <div class="footer_help"><span class="footer_col_title">Support</span><span>Pre-Sale FAQs</span><span>Cancel Ticket</span><span>Refund Policy</span><span>Submit Ticket</span></div>
        <div class="footer_compony"><span class="footer_col_title">Company</span><span>About Us</span><span>Contact Us</span><span>Privacy Policy</span><span>Terms of Service</span></div>
    </div>
    <hr>
    <p class="Copyright">©Copyright 2026 TraveLync. All rights reserved.</p>
</footer>

</body>
</html>