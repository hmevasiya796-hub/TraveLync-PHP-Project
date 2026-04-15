<!DOCTYPE html>
<html lang="en">
<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";

    if (mysqli_query($conn, $sql)) {
        echo "Registration successful";
        header("Location: login.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TraveLync - Register</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Eagle+Lake&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="Style/Travelync.css">
</head>
<body class="auth_page">
    <div class="login_background">
        <form class="register_form" id="Register_form" novalidate method="POST">
            <div style="text-align:center; font-family:'Eagle Lake',cursive; font-size:26px; color:#0019e6; margin-bottom:8px;">TraveLync</div>
            <h2 class="login_heading">Create Account</h2>
            <input type="text" placeholder="Full Name" id="name" name="name" autocomplete="name">
            <div class="error" id="name_e"></div>
            <input type="email" placeholder="Email Address" id="email" name="email" autocomplete="email" style="margin-top:12px;">
            <div class="error" id="email_e"></div>
            <input type="password" placeholder="Password" id="pass" name="password" autocomplete="new-password" style="margin-top:12px;">
            <div class="error" id="pass_e"></div>
            <input type="password" placeholder="Confirm Password" id="c_pass" name="confirm_password" autocomplete="new-password" style="margin-top:12px;">
            <div class="error" id="cpass_e"></div>
            <input type="submit" value="Register" class="register_btn" style="margin-top:20px;" name="register_btn">
            <a href="login.php" style="display:block; text-align:center; margin-top:16px; color:#0019e6; font-size:14px; font-weight:600; font-family:'Poppins',sans-serif;">Already have an account? Login</a>
        </form>
    </div>
    <script>
        const r_form = document.getElementById('Register_form');
        r_form.addEventListener("submit", function(event) {
            event.preventDefault();
            var name=document.getElementById('name').value, email=document.getElementById('email').value;
            var pass=document.getElementById('pass').value, c_pass=document.getElementById('c_pass').value;
            var name_e=document.getElementById('name_e'), email_e=document.getElementById('email_e');
            var pass_e=document.getElementById('pass_e'), cpass_e=document.getElementById('cpass_e');
            const email_regex=/^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            const pass_regex=/^(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]).{8,}$/;
            let isvalid=true;
            if(name===""){name_e.style.display="block";name_e.innerHTML="Name is required!";isvalid=false;}else{name_e.style.display="none";}
            if(email===""){email_e.style.display="block";email_e.innerHTML="Email is required!";isvalid=false;}
            else if(!email_regex.test(email)){email_e.style.display="block";email_e.innerHTML="Invalid email format!";isvalid=false;}
            else{email_e.style.display="none";}
            if(pass===""){pass_e.style.display="block";pass_e.innerHTML="Password is required!";isvalid=false;}
            else if(!pass_regex.test(pass)){pass_e.style.display="block";pass_e.innerHTML="Password must be 8+ chars with Upper, Lower, Number & Special character!";isvalid=false;}
            else{pass_e.style.display="none";}
            if(c_pass===""){cpass_e.style.display="block";cpass_e.innerHTML="Please confirm your password!";isvalid=false;}
            else if(c_pass!==pass){cpass_e.style.display="block";cpass_e.innerHTML="Passwords do not match!";isvalid=false;}
            else{cpass_e.style.display="none";}
            if(isvalid===true){r_form.submit();}
        });
    </script>

</body>
</html>