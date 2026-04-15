<?php
session_start();
include 'db.php';

if(isset($_POST['pay_btn'])){
    $p_name   = isset($_SESSION['p_name'])    ? $_SESSION['p_name']    : '';
    $p_age    = isset($_SESSION['p_age'])     ? $_SESSION['p_age']     : '';
    $p_gender = isset($_SESSION['p_gender'])  ? $_SESSION['p_gender']  : '';
    $seat_no  = isset($_SESSION['seat_no'])   ? $_SESSION['seat_no']   : '';
    $j_from   = isset($_SESSION['j_from'])    ? $_SESSION['j_from']    : '';
    $j_to     = isset($_SESSION['j_to'])      ? $_SESSION['j_to']      : '';
    $j_date   = isset($_SESSION['j_date'])    ? $_SESSION['j_date']    : '';
    $j_class  = isset($_SESSION['j_class'])   ? $_SESSION['j_class']   : '';
    $cd_email = isset($_SESSION['cd_email'])  ? $_SESSION['cd_email']  : '';
    $cd_mobile= isset($_SESSION['cd_mobile']) ? $_SESSION['cd_mobile'] : '';
    $user_id  = isset($_SESSION['user_id'])   ? $_SESSION['user_id']   : 0;
    $pnr = 'TL' . rand(10000000, 99999999);

    $query = "INSERT INTO bookings 
              (user_id, from_city, to_city, journey_date, class_type, p_name, p_age, p_gender, seat_no, amount, pnr, status) 
              VALUES 
              ('$user_id','$j_from','$j_to','$j_date','$j_class','$p_name','$p_age','$p_gender','$seat_no', 850, '$pnr', 'upcoming')";

    if(mysqli_query($conn, $query)){
        session_destroy();
        header("Location: mybooking_upcoming.php");
        exit();
    } else {
        $pay_error = mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TraveLync - Payment</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Eagle+Lake&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="Style/Travelync.css">
    <script src="nav.js" defer></script>
</head>
<body>
<?php include 'nav_include.php'; ?>

<main>
    <div class="summory_parent">
        <div class="summory">
            <div class="ticket_detail">
                <h2>Ticket Details</h2>
                <div><span class="blue_book">Passenger:</span> &nbsp;<?= isset($_SESSION['p_name']) ? $_SESSION['p_name'] : 'N/A' ?></div>
                <div><span class="blue_book">Seat No:</span> &nbsp;<?= isset($_SESSION['seat_no']) ? $_SESSION['seat_no'] : 'N/A' ?></div>
                <div><span class="blue_book">Gender:</span> &nbsp;<?= isset($_SESSION['p_gender']) ? $_SESSION['p_gender'] : 'N/A' ?></div>
                <div><span class="blue_book">Age:</span> &nbsp;<?= isset($_SESSION['p_age']) ? $_SESSION['p_age'] : 'N/A' ?></div>
            </div>
            <div class="price">
                <li>
                    <ul><span class="blue_book">Base Fare:</span> &nbsp;&#8377;800</ul>
                    <ul><span class="blue_book">GST / Taxes (5%):</span> &nbsp;&#8377;40</ul>
                    <ul><span class="blue_book">Platform Fee:</span> &nbsp;&#8377;10</ul>
                    <ul style="border-top:1px solid #e2e8f0; padding-top:10px; font-size:17px; font-weight:700; color:#1a1a2e;">
                        <span class="blue_book">Total Amount:</span> &nbsp;&#8377;850
                    </ul>
                </li>
            </div>
        </div>

        <?php if(isset($pay_error)): ?>
            <div style="background:#fee2e2; color:#dc2626; padding:12px 16px; border-radius:10px; font-size:14px; font-family:'Poppins',sans-serif; margin-bottom:14px; text-align:center;">
                ⚠️ <?= $pay_error ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="payment.php">
            <div class="card_detail">
                <label for="card_name">Cardholder Name</label>
                <input type="text" id="card_name" name="card_name" placeholder="Name on card" class="card_detail_input">

                <label for="card_number">Card Number (16 Digit)</label>
                <input type="number" id="card_number" name="card_number" placeholder="0000 0000 0000 0000" class="card_detail_input">

                <div class="e_cvv">
                    <div>
                        <label>Expiry Date</label>
                        <div style="display:flex; gap:8px; margin-top:6px;">
                            <select id="expMonth" name="exp_month">
                                <option value="" disabled selected>MM</option>
                                <option>01</option><option>02</option><option>03</option><option>04</option>
                                <option>05</option><option>06</option><option>07</option><option>08</option>
                                <option>09</option><option>10</option><option>11</option><option>12</option>
                            </select>
                            <span style="font-size:20px; align-self:center;">/</span>
                            <select id="expYear" name="exp_year">
                                <option value="" disabled selected>YY</option>
                                <option>26</option><option>27</option><option>28</option>
                                <option>29</option><option>30</option><option>31</option>
                            </select>
                        </div>
                    </div>
                    <div style="flex:1; min-width:120px;">
                        <label for="cvv">CVV</label>
                        <input type="password" id="cvv" name="cvv" placeholder="***" class="card_detail_input" style="margin-top:6px;">
                    </div>
                </div>
            </div>

            <div style="text-align:center; margin-top:32px;">
                <button type="submit" name="pay_btn" class="pay-btn">
                    Pay &#8377;850 &amp; Confirm Ticket
                </button>
            </div>
        </form>
    </div>
</main>

<div class="payment_modal_overlay" id="payment_success_overlay">
    <div class="payment_modal">
        <div class="success_icon">&#9989;</div>
        <h2>Payment Successful!</h2>
        <p>Your ticket has been confirmed!</p>
        <button class="modal_btn" onclick="closeModal()">View My Booking</button>
    </div>
</div>

<?php include 'footer_include.php'; ?>
</body>
</html>