<?php
session_start();
if (!isset($_SESSION['isloggedin'])) {
    header("Location: login.php");
    exit();
}
?>
<?php
    include 'db.php';
    if(isset($_POST['contact_btn'])){
        $c_name = $_POST['name'];
        $c_email = $_POST['email'];
        $c_pnr = $_POST['pnr'];
        $c_message= $_POST['message'];

        $cont_query = "INSERT INTO contacts(name,email,pnr,message) VALUES ('$c_name','$c_email','$c_pnr','$c_message')";
        $check = mysqli_query($conn,$cont_query);
        if(!$check){
            echo"error";
        }
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TraveLync - Contact Us</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Eagle+Lake&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="Style/Travelync.css">
    <script src="nav.js" defer></script>
</head>
<body>
<?php include 'nav_include.php'; ?>
<main>
    <div class="contact_main">
        <div class="information">
            <h2>Get in Touch</h2>
            <p>&#128222; +91 98765 43210</p>
            <p>&#9993;&#65039; help@travelync.com</p>
            <p>&#128205; Rajkot, Gujarat, India</p>
            <p style="margin-top:24px; color:#1a1a2e; font-weight:600; font-family:'Poppins',sans-serif;">Support Hours</p>
            <p>Mon - Sat: 9:00 AM &ndash; 8:00 PM</p>
            <p>Sunday: 10:00 AM &ndash; 5:00 PM</p>
        </div>
        <form class="from_contact" id="contact_form" novalidate method="POST" action="contact.php">
            <h2>Send a Message</h2>
            <div>
                <label for="contact_name">Full Name</label>
                <input type="text" id="contact_name" name="name" placeholder="Enter your name">
            </div>
            <div>
                <label for="contact_email">Email Address</label>
                <input type="email" id="contact_email" name="email" placeholder="Enter your email">
            </div>
            <div>
                <label for="contact_pnr">Booking ID / PNR</label>
                <input type="text" id="contact_pnr" name="pnr" placeholder="Enter Booking ID">
            </div>
            <div>
                <label for="contact_msg">Message</label>
                <textarea id="contact_msg" name="message" placeholder="Write your message here..."></textarea>
            </div>
            <div class="error_div"></div>
            <button type="submit" class="send_btn" onclick="Send()" name="contact_btn">Send Message</button>
        </form>
    </div>
</main>
<script>
    function Send() {
        var name = document.getElementById('contact_name').value;
        if (name.trim() === "") { alert("Please enter your name!"); return; }
        alert(name + ", thank you for your message! We will get back to you within 24 hours.");
    }
</script>
</body>
<?php include 'footer_include.php'; ?>
</html>