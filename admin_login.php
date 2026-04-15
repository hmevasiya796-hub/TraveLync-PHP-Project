<?php
session_start();
include 'db.php';

if(isset($_POST['admin_login_btn'])){
    $email    = $_POST['email'];
    $password = $_POST['password'];

    $query  = "SELECT * FROM admins WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn, $query);
    
    if(mysqli_num_rows($result)>0){
        $admin  = mysqli_fetch_assoc($result);
        $_SESSION['admin_id']       = $admin['id'];
        $_SESSION['admin_name']     = $admin['name'];
        $_SESSION['admin_loggedin'] = true;
        header("Location: admin_panel.php");
        exit();
    } else {
        $error = "Invalid email or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | TraveLync</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Poppins',sans-serif; background:linear-gradient(135deg,#0A192F,#0019e6); min-height:100vh; display:flex; align-items:center; justify-content:center; }
        .box { background:white; padding:40px 36px; border-radius:24px; width:400px; box-shadow:0 24px 64px rgba(0,0,0,0.3); }
        .box h2 { text-align:center; color:#0A192F; margin-bottom:6px; font-size:22px; }
        .box p  { text-align:center; color:#6b7280; font-size:13px; margin-bottom:28px; }
        .box input { width:100%; height:48px; padding:0 16px; border:1.5px solid #e2e8f0; border-radius:50px; font-size:14px; font-family:'Poppins',sans-serif; margin-bottom:14px; background:#f8faff; }
        .box input:focus { outline:none; border-color:#0019e6; }
        .login_btn { width:100%; height:48px; background:#0019e6; color:white; border:none; border-radius:50px; font-size:15px; font-weight:700; cursor:pointer; margin-top:6px; font-family:'Poppins',sans-serif; }
        .error_box { background:#fee2e2; color:#dc2626; padding:10px 16px; border-radius:10px; font-size:13px; margin-bottom:14px; text-align:center; }
    </style>
</head>
<body>
<div class="box">
    <h2>🔐 Admin Login</h2>
    <p>TraveLync Control Panel</p>

    <?php if(isset($error)): ?>
        <div class="error_box">⚠️ <?= $error ?></div>
    <?php endif; ?>

    <form method="POST" action="admin_login.php">
        <input type="email"    name="email"    placeholder="Admin Email">
        <input type="password" name="password" placeholder="Password">
        <button type="submit" class="login_btn" name="admin_login_btn">Login to Dashboard</button>
    </form>
</div>
</body>
</html>
