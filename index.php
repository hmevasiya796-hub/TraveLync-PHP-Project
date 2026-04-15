<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TraveLync - Travel Smart. Arrive Faster.</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Eagle+Lake&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="Style/Travelync.css">
    <script src="nav.js" defer></script>
</head>
<body>
<?php include 'nav_include.php'; ?>
<main>
    <div class="hero_wrapper">
        <img src="imge/thailand-wallpaper-3840x2160-beach-4k-6487.jpg" class="main_img" alt="Travel">
        <div class="hero_overlay"></div>
        <div class="main_content">
            <div class="heading_text">Travel Smart.<br>Arrive Faster.</div>
            <div class="sub_text">India's smartest travel platform. Book Bus, Train, and Flight tickets instantly and track your ride in real-time.</div>
            <button class="main_btn" onclick="window.location.href='Booking.php'">Explore Now</button>
        </div>
    </div>
    <section>
        <div class="section_title">Popular Destinations</div>
        <div class="section_sub">Handpicked spots starting at unbeatable prices</div>
        <div class="card_grid">
            <div class="card">
                <div class="card_badge">Trending</div>
                <img src="imge/goa.jpg" class="card_image" alt="Goa">
                <div class="card_body"><h3>Goa</h3><b>Starting at ₹899</b></div>
            </div>
            <div class="card">
                <div class="card_badge">Popular</div>
                <img src="imge/mountain.jpg" class="card_image" alt="Hills">
                <div class="card_body"><h3>Hills</h3><b>Starting at ₹1,199</b></div>
            </div>
            <div class="card">
                <div class="card_badge">New</div>
                <img src="imge/maldives.jpg" class="card_image" alt="Maldives">
                <div class="card_body"><h3>Maldives</h3><b>Starting at ₹4,999</b></div>
            </div>
        </div>
    </section>
    <div class="icon_btp">
        <a href="bus.php"><div class="bus"><img src="imge/download.png" class="bus_img" alt="Bus"><span class="icon_label">Bus</span></div></a>
        <a href="train.php"><div class="train"><img src="imge/download (1).png" class="train_img" alt="Train"><span class="icon_label">Train</span></div></a>
        <a href="plane.php"><div class="plane"><img src="imge/download (2).png" class="plane_img" alt="Flight"><span class="icon_label">Flight</span></div></a>
    </div>
</main>
<?php include 'footer_include.php'; ?>
</body>
</html>
