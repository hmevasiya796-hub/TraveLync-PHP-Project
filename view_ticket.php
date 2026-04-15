<?php
session_start();
include 'db.php'; 
if (!isset($_GET['pnr'])) {
    die("PNR number is missing!");
}

$pnr = mysqli_real_escape_string($conn, $_GET['pnr']);


$query = "SELECT * FROM bookings WHERE pnr = '$pnr'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
    $ticket = mysqli_fetch_assoc($result);
} else {
    die("No ticket found for PNR: " . htmlspecialchars($pnr));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket | TraveLync</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background-color: #f0f2f5; display: flex; flex-direction: column; align-items: center; padding-top: 50px; }

    
        .ticket-card {
            background: white;
            width: 90%;
            max-width: 750px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        
        .ticket-header {
            background-color: #f8faff;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #edf2f7;
        }
        .brand { font-weight: 700; color: #0A192F; font-size: 18px; }
        .brand span { color: #0019e6; }
        .status-badge {
            background: #dcfce7;
            color: #16a34a;
            padding: 5px 15px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
        }

        
        .ticket-body { padding: 30px; }
        .pnr-text { color: #0019e6; font-weight: 700; margin-bottom: 5px; font-size: 18px; }
        .date-text { color: #718096; font-size: 15px; margin-bottom: 25px; }

        
        .route-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 30px;
            position: relative;
        }
        .city-name { font-size: 20px; font-weight: 700; color: #0A192F; }
        .route-line {
            flex-grow: 1;
            height: 2px;
            background: linear-gradient(to right, #0019e6, #f56565);
            margin: 0 15px;
            position: relative;
        }

        
        .details-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .detail-item { margin-bottom: 15px; }
        .label { color: #0019e6; font-weight: 700; font-size: 18px; display: block; }
        .value { color: #4a5568; font-size: 18px; font-weight: 500; }

       
        .actions { margin-top: 30px; display: flex; gap: 15px; }
        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }
        .btn-print { background: #0019e6; color: white; }
        .btn-print:hover { background: #0014b3; }
        .btn-back { background: #e2e8f0; color: #4a5568; }

        
        @media print {
            body { background: white; padding: 0; }
            .actions, .nav_bar { display: none !important; }
            .ticket-card { box-shadow: none; border: 1px solid #ddd; width: 100%; max-width: 100%; }
        }
    </style>
</head>
<body>

    <div class="ticket-card">
        <div class="ticket-header">
            <div class="brand">🎫 TICKET | <span>TraveLync</span></div>
            <div class="status-badge"><?php echo strtoupper($ticket['status']); ?></div>
        </div>

        <div class="ticket-body">
            <div class="pnr-text">PNR: <?php echo $ticket['pnr']; ?></div>
            <div class="date-text"><?php echo date("d M Y", strtotime($ticket['journey_date'])); ?></div>

            <div class="route-container">
                <div class="city-name"><?php echo $ticket['from_city']; ?></div>
                <div class="route-line"></div>
                <div class="city-name"><?php echo $ticket['to_city']; ?></div>
            </div>

            <div class="details-grid">
                <div class="detail-item">
                    <span class="label">Passenger:</span>
                    <span class="value"><?php echo $ticket['p_name']; ?> (Seat: <?php echo $ticket['seat_no']; ?>)</span>
                </div>
                <div class="detail-item">
                    <span class="label">Class:</span>
                    <span class="value"><?php echo $ticket['class_type']; ?></span>
                </div>
                <div class="detail-item">
                    <span class="label">Amount Paid:</span>
                    <span class="value">₹<?php echo number_format($ticket['amount'], 2); ?></span>
                </div>
            </div>
        </div>
    </div>

    <div class="actions">
        <button class="btn btn-back" onclick="window.location= 'mybooking_completed.php'">Go Back</button>
        <button class="btn btn-print" onclick="window.print()">Download Ticket</button>
    </div>

</body>
</html>