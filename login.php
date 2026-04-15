<?php
        session_start();
        include 'db.php';

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $email = $_POST['email'];
        $password = $_POST['password'];

        $sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
         $row = mysqli_fetch_assoc($result);
         $_SESSION['isloggedin'] = "true";
         $_SESSION['username'] = $row['name'];
         $_SESSION['user_id']    = $row['id'];
        
        header("Location: Booking.php");
        } 
        else {
         $login_error = "Invalid email or password!";
        }
        }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TraveLync - Login</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Eagle+Lake&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="Style/Travelync.css">
</head>
<body class="auth_page">
    <div class="login_background">
        <form class="login_form" novalidate id="login_form" method="POST">
            <div style="text-align:center; font-family:'Eagle Lake',cursive; font-size:26px; color:#0019e6; margin-bottom:8px;">TraveLync</div>
            <h2 class="login_heading">Welcome Back</h2>
            <input type="email" placeholder="Email address" class="login_input" id="email" name="email" autocomplete="email">
            <div class="error" id="email_e"></div>
            <input type="password" placeholder="Password" class="login_input" id="pass" name="password" autocomplete="current-password" style="margin-top:12px;">
            <div class="error" id="pass_e"></div>
            <div style="background:#fee2e2;color:#dc2626;padding:12px 18px;border-radius:10px;font-size:14px;font-family:'Poppins',sans-serif;margin-bottom:14px;text-align:center;border: 1px solid #fca5a5;" id="mis_error">
            </div>
            <input type="submit" value="Login" class="login_btn" style="margin-top:20px;">
            <a href="register.php"><b class="login_regi">Don't have an account? Register</b></a>
        </form>
    </div>
    <script>
        const login_form = document.getElementById('login_form');
        login_form.addEventListener("submit", function(event) {
            if (isvalid === true) {
                let username = email.split('@')[0];
                window.localStorage.setItem("isloggedin","true");
                window.localStorage.setItem("username",username);
                window.location.href = "Booking.php";
            }
        });
    </script>
    <?php
        if(isset($login_error)){
            echo"<script>document.getElementById('mis_error').display='block'; document.getElementById('mis_error').innerText='⚠️Invalid email or password'</script>";
        }
    ?>
</body>
</html>