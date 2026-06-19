<?php
// Include Database
require_once 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['room_id'])) {
    header("Location: index.php");
    exit();
}

// Generate Random Booking ID (e.g., HM-A1B2C3D4)
$booking_id = 'HM-' . strtoupper(substr(md5(uniqid(rand(), true)), 0, 8));

// Collect Data safely
$room_id = mysqli_real_escape_string($conn, $_POST['room_id']);
$room_name = mysqli_real_escape_string($conn, $_POST['room_name']);
$check_in = mysqli_real_escape_string($conn, $_POST['check_in']);
$check_out = mysqli_real_escape_string($conn, $_POST['check_out']);
$adults = mysqli_real_escape_string($conn, $_POST['adults']);
$children = mysqli_real_escape_string($conn, $_POST['children']);
$total_days = mysqli_real_escape_string($conn, $_POST['total_days']);
$total_price = mysqli_real_escape_string($conn, $_POST['total_price']);

$guest_name = mysqli_real_escape_string($conn, $_POST['guest_name']);
$guest_phone = mysqli_real_escape_string($conn, $_POST['guest_phone']);
$guest_address = mysqli_real_escape_string($conn, $_POST['guest_address']);
$visit_purpose = mysqli_real_escape_string($conn, $_POST['visit_purpose']);

$payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);
$razorpay_payment_id = isset($_POST['razorpay_payment_id']) ? mysqli_real_escape_string($conn, $_POST['razorpay_payment_id']) : '';

// Determine Payment Status
$payment_status = ($payment_method === 'Online' && !empty($razorpay_payment_id)) ? 'Success' : 'Pending (Pay at Hotel)';

// Insert into Database
$query = "INSERT INTO hotel_bookings 
          (booking_id, room_id, room_name, guest_name, guest_phone, guest_address, visit_purpose, check_in, check_out, adults, children, total_days, total_price, payment_method, payment_status, razorpay_payment_id) 
          VALUES 
          ('$booking_id', '$room_id', '$room_name', '$guest_name', '$guest_phone', '$guest_address', '$visit_purpose', '$check_in', '$check_out', '$adults', '$children', '$total_days', '$total_price', '$payment_method', '$payment_status', '$razorpay_payment_id')";

$insert_success = mysqli_query($conn, $query);

if (!$insert_success) {
    // Fallback if query fails
    echo "<script>alert('Error processing booking. Please contact support.'); window.location.href='index.php';</script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmed | Hotel Madhuvan</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    
    <style>
        body {
            background-color: #F8FAFC;
            font-family: 'Montserrat', sans-serif;
            overflow-x: clip !important;
            -webkit-tap-highlight-color: transparent;
        }
        * { font-style: normal !important; }
        .bg-pattern {
            background-image: radial-gradient(rgba(16, 185, 129, 0.05) 2px, transparent 2px);
            background-size: 30px 30px;
        }
        
        /* Circle Check Animation */
        .success-checkmark {
            width: 80px;
            height: 80px;
            margin: 0 auto;
        }
        .success-checkmark .check-icon {
            width: 80px;
            height: 80px;
            position: relative;
            border-radius: 50%;
            box-sizing: content-box;
            border: 4px solid #10B981;
        }
        .success-checkmark .check-icon::before {
            top: 3px;
            left: -2px;
            width: 30px;
            transform-origin: 100% 50%;
            border-radius: 100px 0 0 100px;
        }
        .success-checkmark .check-icon::after {
            top: 0;
            left: 30px;
            width: 60px;
            transform-origin: 0 50%;
            border-radius: 0 100px 100px 0;
            animation: rotate-circle 4.25s ease-in;
        }
        .success-checkmark .check-icon::before, .success-checkmark .check-icon::after {
            content: '';
            height: 100px;
            position: absolute;
            background: #FFFFFF;
            transform: rotate(-45deg);
        }
        .success-checkmark .check-icon .icon-line {
            height: 5px;
            background-color: #10B981;
            display: block;
            border-radius: 2px;
            position: absolute;
            z-index: 10;
        }
        .success-checkmark .check-icon .icon-line.line-tip {
            top: 46px;
            left: 14px;
            width: 25px;
            transform: rotate(45deg);
            animation: icon-line-tip 0.75s;
        }
        .success-checkmark .check-icon .icon-line.line-long {
            top: 38px;
            right: 8px;
            width: 47px;
            transform: rotate(-45deg);
            animation: icon-line-long 0.75s;
        }
        .success-checkmark .check-icon .icon-circle {
            top: -4px;
            left: -4px;
            z-index: 10;
            width: 80px;
            height: 80px;
            border-radius: 50%;
            position: absolute;
            box-sizing: content-box;
            border: 4px solid rgba(16, 185, 129, 0.5);
        }
        .success-checkmark .check-icon .icon-fix {
            top: 8px;
            width: 5px;
            left: 26px;
            z-index: 1;
            height: 85px;
            position: absolute;
            transform: rotate(-45deg);
            background-color: #FFFFFF;
        }

        @keyframes icon-line-tip {
            0% { width: 0; left: 1px; top: 19px; }
            54% { width: 0; left: 1px; top: 19px; }
            70% { width: 50px; left: -8px; top: 37px; }
            84% { width: 17px; left: 21px; top: 48px; }
            100% { width: 25px; left: 14px; top: 46px; }
        }
        @keyframes icon-line-long {
            0% { width: 0; right: 46px; top: 54px; }
            65% { width: 0; right: 46px; top: 54px; }
            84% { width: 55px; right: 0px; top: 35px; }
            100% { width: 47px; right: 8px; top: 38px; }
        }
    </style>
</head>
<body class="antialiased text-slate-800 bg-pattern flex items-center justify-center min-h-screen p-4 md:p-6">

    <div class="max-w-xl w-full bg-white rounded-[2rem] shadow-2xl overflow-hidden border border-slate-100 text-center relative p-8 md:p-12">
        
        <div class="success-checkmark mb-6">
            <div class="check-icon">
                <span class="icon-line line-tip"></span>
                <span class="icon-line line-long"></span>
                <div class="icon-circle"></div>
                <div class="icon-fix"></div>
            </div>
        </div>

        <h1 class="font-serif text-3xl md:text-4xl font-extrabold text-slate-900 mb-2">Booking Confirmed!</h1>
        <p class="text-slate-500 text-[13px] md:text-sm mb-8 font-medium">Thank you for choosing Hotel Madhuvan. Your reservation has been successfully processed.</p>

        <div class="bg-emerald-50 border border-emerald-100 rounded-2xl p-6 mb-8">
            <p class="text-[10px] md:text-xs font-bold text-emerald-600 uppercase tracking-wider mb-2">Your Booking ID</p>
            <div class="text-2xl md:text-3xl font-extrabold text-slate-900 tracking-wider">
                <?php echo $booking_id; ?>
            </div>
            <p class="text-xs text-slate-500 mt-2 font-medium">Please save this ID for future reference.</p>
        </div>

        <div class="grid grid-cols-2 gap-4 text-left border-t border-slate-100 pt-6 mb-8">
            <div>
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Guest Name</p>
                <p class="font-semibold text-slate-800 text-[13px] md:text-sm truncate"><?php echo $guest_name; ?></p>
            </div>
            <div>
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Room Details</p>
                <p class="font-semibold text-slate-800 text-[13px] md:text-sm truncate"><?php echo $room_name; ?></p>
            </div>
            <div>
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Check-in</p>
                <p class="font-semibold text-slate-800 text-[13px] md:text-sm"><?php echo date('d M, Y', strtotime($check_in)); ?></p>
            </div>
            <div>
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Total Amount</p>
                <p class="font-semibold text-[#EC3237] text-[13px] md:text-sm">₹ <?php echo number_format((int)$total_price); ?> <span class="text-[10px] text-slate-400">(<?php echo $payment_status; ?>)</span></p>
            </div>
        </div>

        <div class="flex flex-col items-center justify-center gap-3">
            <div class="w-12 h-12 rounded-full border-4 border-slate-100 flex items-center justify-center text-slate-400 font-bold text-lg relative">
                <svg class="absolute inset-0 w-full h-full text-[#EC3237] transform -rotate-90" viewBox="0 0 100 100">
                    <circle cx="50" cy="50" r="46" fill="none" stroke="currentColor" stroke-width="8" stroke-dasharray="289" stroke-dashoffset="0" style="transition: stroke-dashoffset 1s linear;" id="progressCircle"></circle>
                </svg>
                <span id="countdown">5</span>
            </div>
            <p class="text-[11px] md:text-xs font-bold text-slate-400 uppercase tracking-wider">Redirecting to Home Page</p>
        </div>

    </div>

    <script>
        // Countdown and Redirect Logic
        let timeLeft = 5;
        const countdownEl = document.getElementById('countdown');
        const circleEl = document.getElementById('progressCircle');
        const totalDash = 289; // Circumference of circle

        const timer = setInterval(() => {
            timeLeft--;
            countdownEl.innerText = timeLeft;
            
            // Update circular progress
            const offset = totalDash - ((5 - timeLeft) / 5) * totalDash;
            circleEl.style.strokeDashoffset = offset;

            if (timeLeft <= 0) {
                clearInterval(timer);
                window.location.href = 'index.php'; // Redirect to home
            }
        }, 1000);
    </script>
</body>
</html>