<?php
// Ensure form was submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['room_id'])) {
    header("Location: rooms.php");
    exit();
}

// -------------------------------------------------------------
// RAZORPAY CONFIGURATION
// Using your provided Test API Key
$razorpay_api_key = "rzp_test_Suj5oe4MZJazQy"; 
// -------------------------------------------------------------

// Collect Data safely
$room_id = htmlspecialchars($_POST['room_id']);
$room_name = htmlspecialchars($_POST['room_name'] ?? 'Luxury Room');
$check_in = htmlspecialchars($_POST['check_in']);
$check_out = htmlspecialchars($_POST['check_out']);
$adults = htmlspecialchars($_POST['adults']);
$children = htmlspecialchars($_POST['children']);
$total_days = htmlspecialchars($_POST['total_days'] ?? 1);
$total_price = htmlspecialchars($_POST['total_price'] ?? 0);

// Client Details
$guest_name = htmlspecialchars($_POST['guest_name']);
$guest_phone = htmlspecialchars($_POST['guest_phone']);
$guest_address = htmlspecialchars($_POST['guest_address']);
$visit_purpose = htmlspecialchars($_POST['visit_purpose']);

// Format Price for Display
$formatted_price = '₹ ' . number_format((int)$total_price);

// Convert price to paise for Razorpay (Multiply by 100)
// Razorpay ONLY accepts amounts in the smallest currency unit (paise)
$razorpay_amount = (int)$total_price * 100;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complete Payment | Hotel Madhuvan</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>

    <style>
        body {
            background-color: #F8FAFC;
            font-family: 'Montserrat', sans-serif;
            overflow-x: clip !important;
            -webkit-tap-highlight-color: transparent;
        }
        * { font-style: normal !important; }
        .bg-pattern {
            background-image: radial-gradient(rgba(236, 50, 55, 0.05) 2px, transparent 2px);
            background-size: 30px 30px;
        }
    </style>
</head>
<body class="antialiased text-slate-800 bg-pattern flex items-center justify-center min-h-screen p-4 md:p-6 lg:p-10">

    <div class="max-w-5xl w-full bg-white rounded-[2rem] shadow-2xl overflow-hidden border border-slate-100 flex flex-col lg:flex-row">
        
        <div class="w-full lg:w-5/12 bg-slate-900 text-white p-8 md:p-10 flex flex-col justify-between relative overflow-hidden">
            <div class="absolute -top-20 -left-20 w-64 h-64 bg-[#EC3237] rounded-full opacity-20 blur-[80px] pointer-events-none"></div>
            
            <div class="relative z-10">
                <a href="index.php" class="text-xl font-serif font-extrabold tracking-widest uppercase mb-10 block">
                    Hotel <span class="text-[#EC3237]">Madhuvan</span>
                </a>
                
                <h3 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-2">Booking Summary</h3>
                <h2 class="text-2xl md:text-3xl font-serif font-bold mb-8 text-white"><?php echo $room_name; ?></h2>
                
                <div class="space-y-4 mb-8">
                    <div class="flex justify-between border-b border-slate-700 pb-3">
                        <span class="text-slate-400 text-sm">Check-in</span>
                        <span class="font-bold text-sm"><?php echo date('d M, Y', strtotime($check_in)); ?></span>
                    </div>
                    <div class="flex justify-between border-b border-slate-700 pb-3">
                        <span class="text-slate-400 text-sm">Check-out</span>
                        <span class="font-bold text-sm"><?php echo date('d M, Y', strtotime($check_out)); ?></span>
                    </div>
                    <div class="flex justify-between border-b border-slate-700 pb-3">
                        <span class="text-slate-400 text-sm">Guests</span>
                        <span class="font-bold text-sm"><?php echo $adults; ?> Adults, <?php echo $children; ?> Child</span>
                    </div>
                    <div class="flex justify-between pb-3">
                        <span class="text-slate-400 text-sm">Total Duration</span>
                        <span class="font-bold text-sm bg-[#EC3237] px-2 py-1 rounded text-[11px]"><?php echo $total_days; ?> Nights</span>
                    </div>
                </div>
            </div>

            <div class="relative z-10 pt-6 border-t border-slate-700">
                <p class="text-slate-400 text-sm mb-1">Total Amount Payable</p>
                <div class="text-3xl md:text-4xl font-extrabold text-[#EC3237]"><?php echo $formatted_price; ?></div>
            </div>
        </div>

        <div class="w-full lg:w-7/12 p-6 md:p-10 bg-white">
            <h2 class="font-serif text-2xl font-bold text-slate-900 mb-6 flex items-center gap-3">
                <i class="fa-regular fa-circle-check text-emerald-500"></i> Review Details
            </h2>

            <div class="bg-slate-50 border border-slate-200 rounded-2xl p-5 mb-8">
                <h3 class="text-[11px] md:text-xs font-bold text-slate-400 uppercase tracking-wider mb-4">Guest Information</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-4 gap-x-6">
                    <div>
                        <p class="text-[11px] text-slate-500">Name</p>
                        <p class="font-bold text-slate-800 text-[13px] md:text-sm"><?php echo $guest_name; ?></p>
                    </div>
                    <div>
                        <p class="text-[11px] text-slate-500">Phone</p>
                        <p class="font-bold text-slate-800 text-[13px] md:text-sm"><?php echo $guest_phone; ?></p>
                    </div>
                    <?php if(!empty($guest_address)): ?>
                    <div class="sm:col-span-2">
                        <p class="text-[11px] text-slate-500">Address</p>
                        <p class="font-bold text-slate-800 text-[13px] md:text-sm"><?php echo $guest_address; ?></p>
                    </div>
                    <?php endif; ?>
                    <?php if(!empty($visit_purpose)): ?>
                    <div class="sm:col-span-2">
                        <p class="text-[11px] text-slate-500">Purpose</p>
                        <p class="font-bold text-slate-800 text-[13px] md:text-sm"><?php echo $visit_purpose; ?></p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <h3 class="text-[11px] md:text-xs font-bold text-slate-400 uppercase tracking-wider mb-4">Select Payment Method</h3>
            
            <form id="paymentForm" action="order.php" method="POST">
                <input type="hidden" name="room_id" value="<?php echo $room_id; ?>">
                <input type="hidden" name="room_name" value="<?php echo $room_name; ?>">
                <input type="hidden" name="check_in" value="<?php echo $check_in; ?>">
                <input type="hidden" name="check_out" value="<?php echo $check_out; ?>">
                <input type="hidden" name="adults" value="<?php echo $adults; ?>">
                <input type="hidden" name="children" value="<?php echo $children; ?>">
                <input type="hidden" name="total_days" value="<?php echo $total_days; ?>">
                <input type="hidden" name="total_price" value="<?php echo $total_price; ?>">
                <input type="hidden" name="guest_name" value="<?php echo $guest_name; ?>">
                <input type="hidden" name="guest_phone" value="<?php echo $guest_phone; ?>">
                <input type="hidden" name="guest_address" value="<?php echo $guest_address; ?>">
                <input type="hidden" name="visit_purpose" value="<?php echo $visit_purpose; ?>">
                
                <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">

                <div class="space-y-3 mb-8">
                    <label class="flex items-center justify-between p-4 border border-[#EC3237] bg-red-50 rounded-xl cursor-pointer transition-colors" id="label-online" onclick="selectPayment('online')">
                        <div class="flex items-center gap-3">
                            <input type="radio" name="payment_method" value="Online" checked class="w-4 h-4 text-[#EC3237] focus:ring-[#EC3237]">
                            <span class="font-bold text-slate-800 text-[13px] md:text-sm">Pay Online (UPI, Card, NetBanking)</span>
                        </div>
                        <i class="fa-brands fa-google-pay text-2xl text-[#EC3237]"></i>
                    </label>
                    
                    <label class="flex items-center justify-between p-4 border border-slate-200 hover:border-slate-300 rounded-xl cursor-pointer transition-colors" id="label-hotel" onclick="selectPayment('hotel')">
                        <div class="flex items-center gap-3">
                            <input type="radio" name="payment_method" value="Pay at Check-in" class="w-4 h-4 text-[#EC3237] focus:ring-[#EC3237]">
                            <span class="font-bold text-slate-800 text-[13px] md:text-sm">Pay at Check-in</span>
                        </div>
                        <i class="fa-solid fa-building-circle-check text-xl text-slate-500"></i>
                    </label>
                </div>

                <button type="button" id="mainActionButton" class="w-full bg-[#EC3237] text-white px-6 py-4 rounded-xl font-extrabold shadow-lg shadow-red-500/30 hover:bg-[#D32B31] transition-all transform hover:-translate-y-0.5 flex justify-center items-center gap-2 text-[14px] md:text-base">
                    Pay <?php echo $formatted_price; ?> Securely <i class="fa-solid fa-lock text-sm"></i>
                </button>
                
                <button type="button" onclick="window.history.back();" class="w-full mt-3 bg-transparent text-slate-500 px-6 py-3 rounded-xl font-bold hover:text-slate-800 transition-colors text-[13px] md:text-sm">
                    Go Back & Edit
                </button>
            </form>
        </div>
    </div>

    <script>
        const btn = document.getElementById('mainActionButton');
        const labelOnline = document.getElementById('label-online');
        const labelHotel = document.getElementById('label-hotel');
        const form = document.getElementById('paymentForm');

        // Function to handle UI changes based on selected payment method
        function selectPayment(method) {
            if (method === 'online') {
                labelOnline.classList.add('border-[#EC3237]', 'bg-red-50');
                labelOnline.classList.remove('border-slate-200');
                labelHotel.classList.remove('border-[#EC3237]', 'bg-red-50');
                labelHotel.classList.add('border-slate-200');
                
                btn.innerHTML = 'Pay <?php echo $formatted_price; ?> Securely <i class="fa-solid fa-lock text-sm"></i>';
                btn.onclick = openRazorpay;
            } else {
                labelHotel.classList.add('border-[#EC3237]', 'bg-red-50');
                labelHotel.classList.remove('border-slate-200');
                labelOnline.classList.remove('border-[#EC3237]', 'bg-red-50');
                labelOnline.classList.add('border-slate-200');
                
                btn.innerHTML = 'Confirm Booking <i class="fa-solid fa-circle-check text-sm"></i>';
                btn.onclick = submitFormDirectly;
            }
        }

        // Razorpay Options Setup
        var options = {
            "key": "<?php echo $razorpay_api_key; ?>", // The API Key you provided
            "amount": "<?php echo $razorpay_amount; ?>", // Amount in paise
            "currency": "INR",
            "name": "Hotel Madhuvan",
            "description": "Booking for <?php echo addslashes($room_name); ?>",
            "image": "https://cdn-icons-png.flaticon.com/512/3009/3009485.png", // Generic hotel icon for the popup
            "handler": function (response){
                // On successful payment, store the Razorpay ID and submit the form to order.php
                document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id;
                form.submit();
            },
            "prefill": {
                "name": "<?php echo addslashes($guest_name); ?>",
                "contact": "<?php echo addslashes($guest_phone); ?>"
            },
            "theme": {
                "color": "#EC3237"
            }
        };

        var rzp1 = new Razorpay(options);
        
        rzp1.on('payment.failed', function (response){
            alert("Payment Failed! Reason: " + response.error.description);
        });

        // Trigger Razorpay Window
        function openRazorpay() {
            rzp1.open();
        }

        // Trigger Direct Submit (For Pay at Check-in)
        function submitFormDirectly() {
            form.submit();
        }

        // Set default button action on page load to open Razorpay
        window.onload = function() {
            btn.onclick = openRazorpay;
        };
    </script>
</body>
</html>