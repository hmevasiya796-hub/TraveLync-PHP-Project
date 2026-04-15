<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); } 
?>
<nav class="nav_bar">
    <div class="nav_menu">
        <div class="logo" onclick="window.location.href='index.php'">TraveLync</div>
        <ul>
            <a href="Booking.php"><li>Booking</li></a>
            <a href="mybooking_upcoming.php"><li>My Booking</li></a>
            <a href="contact.php"><li>Contact Us</li></a>
            <a href="about.php"><li>About Us</li></a>
            
            <?php if(isset($_SESSION['isloggedin']) && $_SESSION['isloggedin'] == true): ?>
                <div style="display:flex; align-items:center; gap:12px;">
                    <span style="color:#ccc; font-size:14px; font-family:'Poppins',sans-serif;">
                        Hi, <?php echo $_SESSION['username']; ?>
                    </span>
                    <a href="logout.php"><button class="logout-btn">Logout</button></a>
                </div>
            <?php else: ?>
                <div id="guste_nav" style="display:flex; gap:12px; align-items:center;">
                    <a href="login.php"><button class="nav-btn login-btn">Login</button></a>
                    <a href="register.php"><button class="nav-btn register-btn">Register</button></a>
                </div>
            <?php endif; ?>
        </ul>
    </div>
</nav>