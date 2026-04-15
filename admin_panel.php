<?php
session_start();
include 'db.php';

// if(!isset($_SESSION['admin_loggedin'])){
//     header("Location: admin_login.php");
//     exit();
// }

if(isset($_GET['confirm'])){
    $id = (int)$_GET['confirm'];
    mysqli_query($conn, "UPDATE bookings SET status='upcoming' WHERE id='$id'");
    header("Location: admin_panel.php?tab=bookings"); exit();
}


if(isset($_GET['cancel'])){
    $id = (int)$_GET['cancel'];
    mysqli_query($conn, "UPDATE bookings SET status='cancelled' WHERE id='$id'");
    header("Location: admin_panel.php?tab=bookings"); exit();
}

if(isset($_POST['add_route_btn'])){
    $type      = $_POST['type'];
    $operator  = mysqli_real_escape_string($conn, $_POST['operator']);
    $from_city = mysqli_real_escape_string($conn, $_POST['from_city']);
    $to_city   = mysqli_real_escape_string($conn, $_POST['to_city']);
    $depart    = mysqli_real_escape_string($conn, $_POST['depart_time']);
    $arrive    = mysqli_real_escape_string($conn, $_POST['arrive_time']);
    $duration  = mysqli_real_escape_string($conn, $_POST['duration']);
    $price     = $_POST['price'];
    $rating    = $_POST['rating'];
    $seats     = $_POST['seats_left'];
    mysqli_query($conn, "INSERT INTO routes (type,operator,from_city,to_city,depart_time,arrive_time,duration,price,rating,seats_left) VALUES ('$type','$operator','$from_city','$to_city','$depart','$arrive','$duration','$price','$rating','$seats')");
    header("Location: admin_panel.php?tab=routes"); exit();
}


if(isset($_GET['remove'])){
    $id = (int)$_GET['remove'];
    mysqli_query($conn, "DELETE FROM routes WHERE id='$id'");
    header("Location: admin_panel.php?tab=routes"); exit();
}

if(isset($_GET['mark_read'])){
    $id = (int)$_GET['mark_read'];
    mysqli_query($conn, "UPDATE contacts SET status='read' WHERE id='$id'");
    header("Location: admin_panel.php?tab=feedback"); exit();
}


if(isset($_POST['reply_btn'])){
    $id    = (int)$_POST['contact_id'];
    $reply = mysqli_real_escape_string($conn, $_POST['reply_msg']);
    $res = mysqli_query($conn, "SELECT email, name FROM contacts WHERE id='$id'");
    $user = mysqli_fetch_assoc($res);
    $to_email = $user['email'];

   
    mysqli_query($conn, "UPDATE contacts SET status='replied', reply_msg='$reply', replied_at=NOW() WHERE id='$id'");

    $subject = "TraveLync Support - Reply to your Query";
    $headers = "From: support@travelync.com\r\nContent-type: text/html";
    $message = "Hi " . $user['name'] . ",<br><br>Admin says: " . $reply . "<br><br>Team TraveLync";
    
    mail($to_email, $subject, $message, $headers); // Ye line mail bhejti hai

    header("Location: admin_panel.php?tab=feedback"); 
    exit();
}


$total_bookings    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM bookings"))['t'];
$active_routes     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM routes"))['t'];
$pending_feedbacks = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM contacts WHERE status='unread'"))['t'];


$bookings  = mysqli_query($conn, "SELECT b.*, u.name as uname FROM bookings b LEFT JOIN users u ON b.user_id = u.id ORDER BY b.booked_at DESC");
$routes    = mysqli_query($conn, "SELECT * FROM routes ORDER BY type, from_city");
$feedbacks = mysqli_query($conn, "SELECT * FROM contacts ORDER BY sent_at DESC");
$recent    = mysqli_query($conn, "SELECT b.*, u.name as uname FROM bookings b LEFT JOIN users u ON b.user_id = u.id ORDER BY b.booked_at DESC LIMIT 5");

$active_tab = isset($_GET['tab']) ? $_GET['tab'] : 'dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | TraveLync</title>
    <link href="https://fonts.googleapis.com/css2?family=Eagle+Lake&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Poppins',sans-serif; }
        body { display:flex; background-color:#f4f7f6; color:#3f3f3f; min-height:100vh; }

        .sidebar { width:260px; background-color:#0A192F; color:white; display:flex; flex-direction:column; position:fixed; height:100vh; }
        .sidebar-header { padding:25px; font-size:28px; font-weight:bold; color:#0019e6; text-align:center; border-bottom:1px solid rgba(255,255,255,0.1); font-family:"Eagle Lake",cursive; }
        .sidebar-header span { font-size:14px; color:white; font-family:'Poppins'; display:block; margin-top:4px; }
        .nav-links { list-style:none; padding:20px 0; flex-grow:1; }
        .nav-links li { padding:15px 25px; cursor:pointer; font-size:16px; transition:0.3s; color:#cccccc; }
        .nav-links li:hover, .nav-links li.active { background-color:#0019e6; color:white; border-left:5px solid #ffffff; }
        .logout-btn { padding:20px; text-align:center; background-color:#e60000; cursor:pointer; color:white; font-weight:bold; }
        .logout-btn:hover { background-color:#b30000; }

        .main-content { margin-left:260px; padding:30px; flex:1; min-height:100vh; }
        .header { display:flex; justify-content:space-between; align-items:center; margin-bottom:30px; }
        .header h1 { color:#0A192F; font-size:28px; }
        .admin-profile { background:white; padding:10px 20px; border-radius:25px; box-shadow:0 5px 15px rgba(0,0,0,0.05); color:#0019e6; font-weight:bold; }

        .section { display:none; animation:fadeIn 0.4s; }
        .section.active { display:block; }
        @keyframes fadeIn { from { opacity:0; transform:translateY(10px); } to { opacity:1; transform:translateY(0); } }

        .stats-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:20px; margin-bottom:30px; }
        .stat-card { background:white; padding:25px; border-radius:15px; box-shadow:0 5px 20px rgba(0,0,0,0.08); text-align:center; }
        .stat-card h3 { color:#555; font-size:18px; margin-bottom:10px; }
        .stat-card h2 { color:#0019e6; font-size:36px; }

        .table-container { background:white; padding:25px; border-radius:15px; box-shadow:0 5px 20px rgba(0,0,0,0.08); margin-bottom:24px; }
        .table-container h2 { color:#0A192F; margin-bottom:20px; font-size:20px; }
        table { width:100%; border-collapse:collapse; }
        th, td { padding:15px; text-align:left; border-bottom:1px solid #eaeaea; }
        th { background-color:#f8f9fa; color:#0019e6; font-weight:600; }
        .btn-action { padding:8px 15px; border:none; border-radius:5px; cursor:pointer; font-weight:bold; color:white; font-family:'Poppins'; font-size:13px; }
        .btn-confirm  { background-color:#28a745; }
        .btn-delete   { background-color:#dc3545; }
        .btn-blue     { background-color:#0019e6; }
        .btn-orange   { background-color:#e6a800; }

        .badge { padding:4px 12px; border-radius:50px; font-size:12px; font-weight:600; }
        .badge-upcoming  { background:#dcfce7; color:#16a34a; }
        .badge-cancelled { background:#fee2e2; color:#dc2626; }
        .badge-pending   { background:#fef9c3; color:#ca8a04; }
        .badge-unread    { background:#fef9c3; color:#ca8a04; }
        .badge-read      { background:#e0f2fe; color:#0369a1; }
        .badge-replied   { background:#dcfce7; color:#16a34a; }

        .upload-form { display:flex; gap:12px; margin-bottom:20px; flex-wrap:wrap; align-items:center; }
        .upload-form input, .upload-form select { padding:10px 14px; border:1.5px solid #e2e8f0; border-radius:8px; font-family:'Poppins'; font-size:13px; background:#f8faff; }
        .upload-form input:focus, .upload-form select:focus { outline:none; border-color:#0019e6; }
        .upload-form button { padding:10px 22px; background:#0019e6; color:white; border:none; border-radius:8px; cursor:pointer; font-weight:bold; font-family:'Poppins'; }

        .reply-form { display:flex; gap:10px; align-items:center; margin-top:8px; }
        .reply-form input { padding:8px 14px; border:1.5px solid #e2e8f0; border-radius:8px; font-family:'Poppins'; font-size:13px; width:280px; }
        .reply-form button { padding:8px 18px; background:#0019e6; color:white; border:none; border-radius:8px; cursor:pointer; font-weight:600; font-family:'Poppins'; font-size:13px; }

        .replied-msg { background:#f0fdf4; border:1px solid #86efac; padding:8px 14px; border-radius:8px; font-size:13px; color:#16a34a; margin-top:6px; }

        @media(max-width:768px){
            body { flex-direction:column; }
            .sidebar { width:100%; height:auto; position:relative; }
            .main-content { margin-left:0; }
            .stats-grid { grid-template-columns:1fr; }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-header">TraveLync<span>Admin Panel</span></div>
    <ul class="nav-links">
        <li class="<?= $active_tab=='dashboard' ? 'active' : '' ?>" onclick="window.location.href='admin_panel.php?tab=dashboard'">📊 Dashboard</li>
        <li class="<?= $active_tab=='bookings'  ? 'active' : '' ?>" onclick="window.location.href='admin_panel.php?tab=bookings'">🎫 Manage Bookings</li>
        <li class="<?= $active_tab=='routes'    ? 'active' : '' ?>" onclick="window.location.href='admin_panel.php?tab=routes'">🛣️ Upload Routes</li>
        <li class="<?= $active_tab=='feedback'  ? 'active' : '' ?>" onclick="window.location.href='admin_panel.php?tab=feedback'">📩 User Feedback</li>
    </ul>
    <div class="logout-btn" onclick="window.location.href='admin_logout.php'">Log Out</div>
</div>

<div class="main-content">
    <div class="header">
        <h1>
            <?php
                if($active_tab == 'dashboard') echo 'Dashboard Overview';
                elseif($active_tab == 'bookings') echo 'Manage Bookings';
                elseif($active_tab == 'routes')   echo 'Route Management';
                elseif($active_tab == 'feedback') echo 'User Feedback & Support';
            ?>
        </h1>
        <div class="admin-profile">Hi, <?= $_SESSION['admin_name'] ?></div>
    </div>

    <?php if($active_tab == 'dashboard'): ?>
    <div class="section active">
        <div class="stats-grid">
            <div class="stat-card"><h3>Total Bookings</h3><h2><?= $total_bookings ?></h2></div>
            <div class="stat-card"><h3>Active Routes</h3><h2><?= $active_routes ?></h2></div>
            <div class="stat-card"><h3>Pending Feedbacks</h3><h2><?= $pending_feedbacks ?></h2></div>
        </div>
        <div class="table-container">
            <h2>Recent Bookings</h2>
            <table>
                <tr>
                    <th>PNR</th><th>Passenger</th><th>Route</th>
                    <th>Date</th><th>Amount</th><th>Status</th>
                </tr>
                <?php while($row = mysqli_fetch_assoc($recent)): ?>
                <tr>
                    <td><?= $row['pnr'] ?></td>
                    <td><?= $row['p_name'] ?></td>
                    <td><?= $row['from_city'] ?> → <?= $row['to_city'] ?></td>
                    <td><?= $row['journey_date'] ? date("d M Y", strtotime($row['journey_date'])) : 'N/A' ?></td>
                    <td>₹<?= $row['amount'] ?></td>
                    <td><span class="badge badge-<?= $row['status'] ?>"><?= strtoupper($row['status']) ?></span></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>

    <?php elseif($active_tab == 'bookings'): ?>
    <div class="section active">
        <div class="table-container">
            <h2>Ticket Confirmation Queue</h2>
            <table>
                <tr>
                    <th>PNR</th><th>Passenger</th><th>Route</th>
                    <th>Date</th><th>Amount</th><th>Status</th><th>Action</th>
                </tr>
                <?php while($row = mysqli_fetch_assoc($bookings)): ?>
                <tr>
                    <td><?= $row['pnr'] ?></td>
                    <td><?= $row['p_name'] ?></td>
                    <td><?= $row['from_city'] ?> → <?= $row['to_city'] ?></td>
                    <td><?= $row['journey_date'] ? date("d M Y", strtotime($row['journey_date'])) : 'N/A' ?></td>
                    <td>₹<?= $row['amount'] ?></td>
                    <td><span class="badge badge-<?= $row['status'] ?>"><?= strtoupper($row['status']) ?></span></td>
                    <td>
                        <a href="admin_panel.php?tab=bookings&confirm=<?= $row['id'] ?>">
                            <button class="btn-action btn-confirm">Confirm</button>
                        </a>
                        &nbsp;
                        <a href="admin_panel.php?tab=bookings&cancel=<?= $row['id'] ?>">
                            <button class="btn-action btn-delete">Cancel</button>
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>

    <?php elseif($active_tab == 'routes'): ?>
    <div class="section active">
        <div class="table-container">
            <h2>Add New Route</h2>
            <form method="POST" action="admin_panel.php?tab=routes">
                <div class="upload-form">
                    <select name="type">
                        <option value="bus">Bus</option>
                        <option value="train">Train</option>
                        <option value="flight">Flight</option>
                    </select>
                    <input type="text"   name="operator"    placeholder="Operator Name"      style="width:160px;">
                    <input type="text"   name="from_city"   placeholder="From City"          style="width:120px;">
                    <input type="text"   name="to_city"     placeholder="To City"            style="width:120px;">
                    <input type="text"   name="depart_time" placeholder="Depart (10:00 AM)"  style="width:140px;">
                    <input type="text"   name="arrive_time" placeholder="Arrive (02:00 PM)"  style="width:140px;">
                    <input type="text"   name="duration"    placeholder="Duration (4h 30m)"  style="width:130px;">
                    <input type="number" name="price"       placeholder="Price ₹"            style="width:100px;">
                    <input type="text"   name="rating"      placeholder="Rating (4.5)"       style="width:100px;">
                    <input type="number" name="seats_left"  placeholder="Seats"              style="width:80px;">
                    <button type="submit" name="add_route_btn">Upload Route</button>
                </div>
            </form>
        </div>

        <div class="table-container">
            <h2>Active Routes</h2>
            <table>
                <tr>
                    <th>Type</th><th>Operator</th><th>From</th>
                    <th>To</th><th>Depart</th><th>Price</th><th>Seats</th><th>Action</th>
                </tr>
                <?php while($row = mysqli_fetch_assoc($routes)): ?>
                <tr>
                    <td>
                        <?php
                            if($row['type']=='bus')    echo '🚌 Bus';
                            elseif($row['type']=='train')  echo '🚂 Train';
                            elseif($row['type']=='flight') echo '✈️ Flight';
                        ?>
                    </td>
                    <td><?= $row['operator'] ?></td>
                    <td><?= $row['from_city'] ?></td>
                    <td><?= $row['to_city'] ?></td>
                    <td><?= $row['depart_time'] ?></td>
                    <td>₹<?= $row['price'] ?></td>
                    <td><?= $row['seats_left'] ?></td>
                    <td>
                        <a href="admin_panel.php?tab=routes&remove=<?= $row['id'] ?>"
                           onclick="return confirm('Remove this route?')">
                            <button class="btn-action btn-delete">Remove</button>
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>

    <?php elseif($active_tab == 'feedback'): ?>
    <div class="section active">
        <div class="table-container">
            <h2>Customer Messages</h2>
            <table>
                <tr>
                    <th>Name</th><th>Email</th><th>PNR</th>
                    <th>Message</th><th>Status</th><th>Action</th>
                </tr>
                <?php while($row = mysqli_fetch_assoc($feedbacks)): ?>
                <tr>
                    <td><?= $row['name'] ?></td>
                    <td><?= $row['email'] ?></td>
                    <td><?= $row['pnr'] ? $row['pnr'] : '-' ?></td>
                    <td>
                        <?= $row['message'] ?>
                        <?php if($row['reply_msg']): ?>
                            <div class="replied-msg">✅ Reply: <?= $row['reply_msg'] ?></div>
                        <?php endif; ?>
                    </td>
                    <td><span class="badge badge-<?= $row['status'] ?>"><?= strtoupper($row['status']) ?></span></td>
                    <td>
                        <?php if($row['status'] == 'unread'): ?>
                            <a href="admin_panel.php?tab=feedback&mark_read=<?= $row['id'] ?>">
                                <button class="btn-action btn-confirm">Mark Read</button>
                            </a>
                        <?php endif; ?>

                        <?php if($row['status'] != 'replied'): ?>
                            <form method="POST" action="admin_panel.php?tab=feedback" style="margin-top:8px;">
                                <input type="hidden" name="contact_id" value="<?= $row['id'] ?>">
                                <div class="reply-form">
                                    <input type="text" name="reply_msg" placeholder="Type reply...">
                                    <button type="submit" name="reply_btn">Reply</button>
                                </div>
                            </form>
                        <?php else: ?>
                            <span style="color:#16a34a; font-size:13px;">✅ Replied</span>

                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
    <?php endif; ?>

</div>

</body>
</html>
