<?php
// Include Database
require_once 'config/db.php';

// Fetch the specific room based on ID
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    
    // Fetch all columns: id, room_name, short_desc, long_desc, details, amenities, check_in_time, check_out_time, price_per_day, status, images, created_at
    $query = "SELECT * FROM `hotel_rooms` WHERE `id` = '$id'";
    $result = mysqli_query($conn, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $room = mysqli_fetch_assoc($result);
        
        // Decode images JSON array
        $images = json_decode($room['images'], true);
        $mainImage = !empty($images[0]) ? $images[0] : 'https://placehold.co/1920x1080?text=Image+Not+Available';
        
        // Check room type for conditional rendering
        $roomNameStr = strtolower($room['room_name']);
        $isStandard = (strpos($roomNameStr, 'standard') !== false);
        $isDeluxe = (strpos($roomNameStr, 'deluxe') !== false);
        $isSingle = (strpos($roomNameStr, 'single') !== false);

        // Prepare amenities into an array and filter based on room type
        $raw_amenities = explode(',', $room['amenities']);
        $room_amenities = [];
        
        // Add specific feature for Deluxe Rooms
        if ($isDeluxe) {
            $room_amenities[] = 'King Bed / Twin Bed Option';
        }

        foreach ($raw_amenities as $amenity) {
            $trimmed = trim($amenity);
            $lower = strtolower($trimmed);
            
            if ($isStandard && in_array($lower, ['electronic safe', 'dinning place', 'dining place', 'balconies', 'balcony', 'lockers', 'locker'])) {
                continue;
            }
            if ($isDeluxe && $lower === 'electronic safe') {
                continue;
            }
            if (!empty($trimmed)) {
                $room_amenities[] = $trimmed;
            }
        }
        
        // Extract raw number from price (e.g., "₹ 1,800" becomes 1800)
        $raw_price = (int) preg_replace('/[^0-9]/', '', $room['price_per_day']);
        $original_price = null;
        
        // Standard Room Single Occupancy Price Override
        if ($isStandard && $isSingle) {
            $original_price = 1999;
            $raw_price = 999;
        }
        
        // Calculate 5% GST and Total Price with GST for initial display (1 Night)
        $gst_amount = $raw_price * 0.05;
        $total_price_with_gst = $raw_price + $gst_amount;
        
        // Handle potentially missing fields gracefully
        $check_in_time = !empty($room['check_in_time']) ? $room['check_in_time'] : '12:00 PM';
        $check_out_time = !empty($room['check_out_time']) ? $room['check_out_time'] : '11:00 AM';
        
        // Convert "Free" status to "Available"
        $raw_status = !empty($room['status']) ? $room['status'] : 'Available';
        $status = (strtolower($raw_status) === 'free') ? 'Available' : $raw_status;
        
        $created_at = !empty($room['created_at']) ? date('d M Y, h:i A', strtotime($room['created_at'])) : 'Recently Added';
        
    } else {
        header("Location: rooms.php");
        exit();
    }
} else {
    header("Location: rooms.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($room['room_name']); ?> | Hotel Madhuvan</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" href="Assets/icon.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'hotel-red': '#EC3237',
                        'hotel-dark-red': '#D32B31',
                        'hotel-dark': '#0F172A',
                        'hotel-gold': '#C5A880'
                    },
                    fontFamily: {
                        sans: ['Montserrat', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                    },
                    boxShadow: {
                        'premium': '0 10px 40px -10px rgba(0,0,0,0.08)',
                    }
                }
            }
        }
    </script>

    <style>
        body {
            background: linear-gradient(135deg, #F8FAFC 0%, #FFF5F5 50%, #F1F5F9 100%);
            margin: 0;
            padding: 0;
            overflow-x: clip !important;
            -webkit-tap-highlight-color: transparent;
        }
        * { font-style: normal !important; }

        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #EC3237; border-radius: 4px; }

        .bg-pattern {
            background-image: 
                radial-gradient(rgba(236, 50, 55, 0.04) 2px, transparent 2px),
                radial-gradient(rgba(15, 23, 42, 0.02) 1px, transparent 1px);
            background-size: 30px 30px, 15px 15px;
            background-position: 0 0, 15px 15px;
        }
        
        input[type="date"]::-webkit-calendar-picker-indicator { cursor: pointer; opacity: 0.6; transition: 0.2s; }
        input[type="date"]::-webkit-calendar-picker-indicator:hover { opacity: 1; }

        /* Custom scrollbar for the internal form area */
        .form-scroll-area::-webkit-scrollbar { width: 4px; }
        .form-scroll-area::-webkit-scrollbar-track { background: transparent; }
        .form-scroll-area::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        .form-scroll-area::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
</head>
<body class="font-sans text-slate-800 antialiased flex flex-col min-h-screen bg-pattern">

    <?php include 'navbar.php'; ?>
    <?php include 'CTA.php'; ?>

    <section class="relative w-full h-[55vh] min-h-[400px] flex items-center justify-center overflow-hidden">
        <div class="absolute inset-0 w-full h-full">
            <img src="<?php echo htmlspecialchars($mainImage); ?>" alt="<?php echo htmlspecialchars($room['room_name']); ?>" class="w-full h-full object-cover transform scale-100 transition-transform duration-[15s] ease-out hover:scale-110">
        </div>
        <div class="absolute inset-0 bg-gradient-to-b from-[#0F172A]/90 via-[#0F172A]/60 to-[#0F172A]/95 z-10"></div>

        <div class="relative z-20 text-center max-w-4xl w-[90%] px-4 py-8 rounded-[2rem] backdrop-blur-md bg-white/5 border border-white/10 shadow-2xl mt-12 overflow-hidden" data-aos="zoom-in" data-aos-duration="1000">
            <div class="flex items-center justify-center gap-2 text-white/70 text-[9px] md:text-xs font-bold mb-4 tracking-[0.2em] uppercase">
                <a href="index.php" class="hover:text-hotel-red transition-colors">Home</a>
                <span class="w-1 h-1 rounded-full bg-hotel-red"></span>
                <span class="text-hotel-red">Room Details</span>
            </div>
            
            <h1 class="font-serif font-extrabold text-white leading-tight mb-4 drop-shadow-lg flex flex-col md:flex-row items-center justify-center gap-3 w-full">
                <span class="whitespace-nowrap text-[clamp(18px,3vw,42px)] tracking-wide">
                    <?php echo htmlspecialchars($room['room_name']); ?>
                </span>
                <?php $statusColor = (strtolower($status) === 'available') ? 'bg-emerald-500' : 'bg-amber-500'; ?>
                <span class="<?php echo $statusColor; ?> shrink-0 text-white text-[10px] md:text-xs font-bold px-3 py-1.5 rounded-full uppercase tracking-widest font-sans flex items-center gap-1.5 shadow-lg">
                    <i class="fa-solid fa-bed"></i> <?php echo htmlspecialchars($status); ?>
                </span>
            </h1>
            
            <p class="text-white/90 text-[13px] md:text-[15px] font-medium max-w-2xl mx-auto leading-relaxed mb-6 px-2">
                <?php echo htmlspecialchars($room['short_desc']); ?>
            </p>

            <div class="inline-flex flex-col sm:flex-row items-center gap-2 bg-hotel-red text-white px-5 py-2.5 rounded-2xl md:rounded-full font-bold shadow-lg shadow-red-500/30">
                <div class="flex items-center gap-2">
                    <?php if($original_price): ?>
                        <span class="text-[13px] md:text-sm line-through text-white/70">₹ <?php echo number_format($original_price); ?></span>
                    <?php endif; ?>
                    <span class="text-xl md:text-2xl">₹ <?php echo number_format($raw_price); ?></span>
                </div>
                <span class="text-[10px] uppercase tracking-widest text-red-100 bg-black/20 px-3 py-1 rounded-full">Base Per Night</span>
            </div>
            <div class="mt-3 text-[11px] text-white/80 font-medium tracking-wide">
                * All room rates are exclusive of applicable GST
            </div>
        </div>
    </section>

    <section class="flex-grow max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10 pb-20 w-full relative z-30 -mt-8 lg:-mt-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-10">
            
            <div class="lg:col-span-4 order-1 lg:order-2 mb-6 lg:mb-0">
                <div class="sticky top-28 space-y-6" data-aos="fade-left" data-aos-delay="200">
                    
                    <div class="bg-white rounded-[2rem] shadow-2xl shadow-slate-200/60 border border-slate-100 overflow-hidden flex flex-col max-h-[75vh]">
                        
                        <div class="bg-slate-900 p-6 md:p-8 text-center relative shrink-0">
                            <div class="absolute -top-10 -right-10 w-32 h-32 bg-hotel-red rounded-full opacity-20 blur-2xl"></div>
                            <h4 class="text-white font-sans font-bold text-[10px] md:text-[12px] tracking-[0.2em] uppercase relative z-10 opacity-80 mb-2">Reserve Your Stay</h4>
                            <div class="text-2xl md:text-3xl font-serif font-extrabold text-hotel-red relative z-10 flex items-center justify-center gap-2">
                                <?php if($original_price): ?>
                                    <span class="text-sm line-through text-white/50">₹ <?php echo number_format($original_price); ?></span>
                                <?php endif; ?>
                                <span>₹ <?php echo number_format($raw_price); ?></span>
                                <span class="text-[10px] md:text-[12px] text-white/70 font-sans tracking-wide uppercase mt-1">/ Night</span>
                            </div>
                            <div class="text-[9px] md:text-[10px] text-white/70 font-sans mt-1 relative z-10 uppercase tracking-widest">
                                * Exclusive of applicable GST
                            </div>
                        </div>

                        <div class="p-5 md:p-8 overflow-y-auto flex-grow form-scroll-area overscroll-contain">
                            <form id="booking-form" action="order.php" method="POST" class="space-y-4" onsubmit="return handlePayment(event)">
                                <input type="hidden" name="room_id" value="<?php echo htmlspecialchars($room['id']); ?>">
                                <input type="hidden" name="room_name" value="<?php echo htmlspecialchars($room['room_name']); ?>">
                                <input type="hidden" name="base_price" id="base_price" value="<?php echo $raw_price; ?>">
                                <input type="hidden" name="total_price" id="total_price" value="<?php echo $total_price_with_gst; ?>">
                                <input type="hidden" name="total_days" id="total_days" value="1">
                                <input type="hidden" name="payment_method" value="Online">

                                <div class="space-y-3 md:space-y-4">
                                    <div>
                                        <label class="block text-[10px] md:text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1.5 md:mb-2">Check-in Date *</label>
                                        <input type="date" name="check_in" id="check_in" required class="w-full px-3 md:px-4 py-2.5 md:py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-700 text-[13px] md:text-sm font-medium focus:ring-2 focus:ring-hotel-red outline-none transition-all">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] md:text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1.5 md:mb-2">Check-out Date *</label>
                                        <input type="date" name="check_out" id="check_out" required class="w-full px-3 md:px-4 py-2.5 md:py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-700 text-[13px] md:text-sm font-medium focus:ring-2 focus:ring-hotel-red outline-none transition-all">
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-[10px] md:text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1.5 md:mb-2">Adults *</label>
                                        <select name="adults" class="w-full px-3 md:px-4 py-2.5 md:py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-700 text-[13px] md:text-sm font-medium outline-none">
                                            <option value="1">1 Adult</option>
                                            <option value="2" selected>2 Adults</option>
                                            <option value="3">3 Adults</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-[10px] md:text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1.5 md:mb-2">Children *</label>
                                        <select name="children" class="w-full px-3 md:px-4 py-2.5 md:py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-700 text-[13px] md:text-sm font-medium outline-none">
                                            <option value="0" selected>0 Children</option>
                                            <option value="1">1 Child</option>
                                            <option value="2">2 Children</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="pt-4 border-t border-slate-100 mt-4">
                                    <h5 class="text-[13px] md:text-[14px] font-bold text-slate-800 mb-3 md:mb-4">Guest Information</h5>
                                    <div class="space-y-3">
                                        <input type="text" name="guest_name" required placeholder="Full Name *" class="w-full px-3 md:px-4 py-2.5 md:py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-700 text-[13px] md:text-sm font-medium focus:ring-2 focus:ring-hotel-red outline-none">
                                        <input type="tel" name="guest_phone" required placeholder="Phone Number *" class="w-full px-3 md:px-4 py-2.5 md:py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-700 text-[13px] md:text-sm font-medium focus:ring-2 focus:ring-hotel-red outline-none">
                                        <input type="text" name="guest_address" placeholder="Address (Optional)" class="w-full px-3 md:px-4 py-2.5 md:py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-700 text-[13px] md:text-sm font-medium focus:ring-2 focus:ring-hotel-red outline-none">
                                        <input type="text" name="visit_purpose" placeholder="Purpose of Visit (Optional)" class="w-full px-3 md:px-4 py-2.5 md:py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-700 text-[13px] md:text-sm font-medium focus:ring-2 focus:ring-hotel-red outline-none">
                                    </div>
                                </div>

                                <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 mt-6">
                                    <h5 class="text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-3">Price Summary</h5>
                                    <div class="space-y-2.5">
                                        <div class="flex justify-between items-center text-[13px] text-slate-600 font-semibold">
                                            <span>Room Cost (<span id="calc-days">1</span> Night)</span>
                                            <span id="calc-base-price">₹ <?php echo number_format($raw_price); ?></span>
                                        </div>
                                        <div class="flex justify-between items-center text-[13px] text-slate-600 font-semibold">
                                            <span>Taxes (5% GST)</span>
                                            <span id="calc-tax">₹ <?php echo number_format($gst_amount); ?></span>
                                        </div>
                                        <div class="flex justify-between items-center text-[15px] text-slate-900 font-extrabold border-t border-slate-200 pt-3 mt-1">
                                            <span>Total Amount</span>
                                            <span id="calc-total">₹ <?php echo number_format($total_price_with_gst); ?></span>
                                        </div>
                                    </div>
                                </div>
                                
                                <button type="submit" class="w-full bg-hotel-red text-white py-3 md:py-4 mt-6 rounded-xl font-bold shadow-lg shadow-red-500/30 hover:bg-hotel-dark-red transition-colors text-[14px]">
                                    Book Now
                                </button>
                            </form>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-[2rem] p-5 border border-slate-100 shadow-xl shadow-slate-200/50 flex items-center gap-4">
                        <div class="w-10 h-10 md:w-12 md:h-12 rounded-full bg-red-50 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-phone-volume text-hotel-red text-lg md:text-xl"></i>
                        </div>
                        <div>
                            <p class="text-[9px] md:text-[10px] font-bold text-slate-400 uppercase tracking-wider">Need Help Booking?</p>
                            <a href="tel:+918873009933" class="text-[15px] md:text-[16px] font-bold text-slate-800 hover:text-hotel-red transition-colors">+91 88730 09933</a>
                        </div>
                    </div>

                </div>
            </div>

            <div class="lg:col-span-8 space-y-6 md:space-y-10 order-2 lg:order-1">
                
                <div class="bg-white/90 backdrop-blur p-6 md:p-10 rounded-[2rem] shadow-xl shadow-slate-200/40 border border-slate-100" data-aos="fade-up">
                    <div class="flex items-center gap-3 md:gap-4 mb-4 md:mb-6">
                        <div class="w-10 h-10 md:w-12 md:h-12 rounded-full bg-red-50 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-bed text-hotel-red text-lg md:text-xl"></i>
                        </div>
                        <h2 class="font-serif text-2xl md:text-3xl font-bold text-slate-900">About The Room</h2>
                    </div>
                    
                    <p class="text-slate-600 leading-relaxed text-[13px] md:text-[15px] mb-6 md:mb-8">
                        <?php echo nl2br(htmlspecialchars($room['long_desc'])); ?>
                    </p>
                    
                    <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4 md:p-6 mb-4">
                        <div class="flex flex-col sm:flex-row gap-4 items-start sm:items-center mb-5 pb-5 border-b border-slate-200/80">
                            <div class="w-10 h-10 md:w-12 md:h-12 rounded-full bg-white shadow-sm flex items-center justify-center shrink-0 border border-slate-100 text-hotel-red text-lg md:text-xl">
                                <i class="fa-solid fa-circle-info"></i>
                            </div>
                            <div>
                                <h4 class="text-[10px] md:text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Key Specifications</h4>
                                <p class="text-slate-800 font-semibold text-[13px] md:text-[15px]"><?php echo htmlspecialchars($room['details']); ?></p>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-[10px] md:text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Check-in Time</p>
                                <p class="text-slate-800 font-semibold text-[13px] md:text-[15px]"><i class="fa-regular fa-clock text-emerald-500 mr-1.5"></i> <?php echo htmlspecialchars($check_in_time); ?></p>
                            </div>
                            <div>
                                <p class="text-[10px] md:text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Check-out Time</p>
                                <p class="text-slate-800 font-semibold text-[13px] md:text-[15px]"><i class="fa-regular fa-clock text-rose-500 mr-1.5"></i> <?php echo htmlspecialchars($check_out_time); ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="text-right">
                        <span class="inline-block bg-slate-100 text-slate-400 text-[9px] md:text-[10px] font-bold px-2 py-1 rounded uppercase tracking-widest">
                            Listing Created: <?php echo htmlspecialchars($created_at); ?>
                        </span>
                    </div>
                </div>

                <?php if(!empty($images) && count($images) > 0): ?>
                <div data-aos="fade-up">
                    <h3 class="font-serif text-2xl md:text-3xl font-bold text-slate-900 mb-4 md:mb-6 flex items-center gap-3">
                        <i class="fa-solid fa-images text-hotel-red text-xl md:text-2xl"></i> Visual Gallery
                    </h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 md:gap-5">
                        <?php foreach($images as $img): ?>
                            <div class="relative w-full h-48 md:h-64 rounded-2xl md:rounded-3xl overflow-hidden group shadow-md border border-slate-100">
                                <img src="<?php echo htmlspecialchars($img); ?>" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700 ease-in-out">
                                <div class="absolute inset-0 bg-black/10 group-hover:bg-transparent transition-colors"></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <div class="bg-white p-6 md:p-10 rounded-[2rem] shadow-xl shadow-slate-200/40 border border-slate-100" data-aos="fade-up">
                    <h3 class="font-serif text-2xl md:text-3xl font-bold text-slate-900 mb-2">Hotel Madhuvan Highlights</h3>
                    <p class="text-slate-500 text-[13px] md:text-[15px] mb-6 md:mb-8 font-medium">Close to the airport & the railway station, this hotel in Dhanbad offers amenities like a restaurant & well-appointed rooms.</p>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 md:gap-4">
                        <div class="flex items-start gap-3"><i class="fa-solid fa-circle-check text-hotel-red mt-1"></i><span class="text-[13px] md:text-sm text-slate-600 font-medium leading-relaxed">Free parking with vehicle hire/rental facilities.</span></div>
                        <div class="flex items-start gap-3"><i class="fa-solid fa-circle-check text-hotel-red mt-1"></i><span class="text-[13px] md:text-sm text-slate-600 font-medium leading-relaxed">Free high-speed internet access in every corner.</span></div>
                        <div class="flex items-start gap-3"><i class="fa-solid fa-circle-check text-hotel-red mt-1"></i><span class="text-[13px] md:text-sm text-slate-600 font-medium leading-relaxed">Business/meeting rooms & banquet hall for events.</span></div>
                        <div class="flex items-start gap-3"><i class="fa-solid fa-circle-check text-hotel-red mt-1"></i><span class="text-[13px] md:text-sm text-slate-600 font-medium leading-relaxed">24-hour front desk, spacious seating & fireplace.</span></div>
                        <div class="flex items-start gap-3"><i class="fa-solid fa-circle-check text-hotel-red mt-1"></i><span class="text-[13px] md:text-sm text-slate-600 font-medium leading-relaxed">Luggage assistance & 24-hour housekeeping.</span></div>
                        <div class="flex items-start gap-3"><i class="fa-solid fa-circle-check text-hotel-red mt-1"></i><span class="text-[13px] md:text-sm text-slate-600 font-medium leading-relaxed">24/7 CCTV surveillance and security guards.</span></div>
                        <div class="flex items-start gap-3"><i class="fa-solid fa-circle-check text-hotel-red mt-1"></i><span class="text-[13px] md:text-sm text-slate-600 font-medium leading-relaxed">Power Backup, intercoms, bellboy & wake up calls.</span></div>
                        <div class="flex items-start gap-3"><i class="fa-solid fa-circle-check text-hotel-red mt-1"></i><span class="text-[13px] md:text-sm text-slate-600 font-medium leading-relaxed">Flat-screen TV<?php echo (!$isStandard) ? ', balconies' : ''; ?>, mini-fridge<?php echo (!$isStandard) ? ' & lockers' : ''; ?>.</span></div>
                    </div>
                </div>

                <div class="bg-[#FFF5F5] p-6 md:p-10 rounded-[2rem] border border-red-100 relative overflow-hidden shadow-sm" data-aos="fade-up">
                    <div class="absolute -right-5 -top-5 text-[100px] md:text-[150px] text-red-100 opacity-50 pointer-events-none">
                        <i class="fa-solid fa-utensils"></i>
                    </div>
                    
                    <div class="relative z-10">
                        <h3 class="font-serif text-2xl md:text-3xl font-bold text-slate-900 mb-6 flex items-center gap-3">
                            <span class="w-10 h-10 md:w-12 md:h-12 rounded-full bg-hotel-red text-white flex items-center justify-center text-lg md:text-xl shadow-md"><i class="fa-solid fa-bowl-food"></i></span>
                            Food and Dining
                        </h3>
                        
                        <div class="bg-white rounded-2xl p-5 md:p-6 shadow-sm border border-slate-100 mb-6">
                            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4 border-b border-slate-100 pb-5">
                                <div>
                                    <h4 class="text-xl md:text-2xl font-extrabold text-hotel-red">Annapurna</h4>
                                    <p class="text-[11px] md:text-xs text-slate-500 font-bold uppercase tracking-wider mt-1">Casual Dining • Pure Veg • Paneer Specialties</p>
                                </div>
                                <div class="bg-emerald-50 border border-emerald-100 text-emerald-700 px-4 py-2 rounded-xl text-center w-full md:w-auto">
                                    <div class="text-[16px] md:text-lg font-bold">₹500</div>
                                    <div class="text-[9px] md:text-[10px] uppercase tracking-widest font-bold">Avg Cost / Person</div>
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
                                <div>
                                    <h5 class="text-[10px] md:text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Cuisines Offered</h5>
                                    <p class="text-[13px] md:text-sm text-slate-700 font-semibold leading-relaxed">North Indian, South Indian, Chinese, Continental, Other Local Cuisines</p>
                                </div>
                                <div>
                                    <h5 class="text-[10px] md:text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Meal Timings</h5>
                                    <ul class="text-[13px] md:text-sm text-slate-700 font-semibold space-y-1.5">
                                        <li class="flex justify-between"><span>Breakfast:</span> <span>7:30 AM - 10:30 AM</span></li>
                                        <li class="flex justify-between"><span>Lunch:</span> <span>12:00 PM - 4:00 PM</span></li>
                                        <li class="flex justify-between"><span>Dinner:</span> <span>7:00 PM - 11:00 PM</span></li>
                                    </ul>
                                </div>
                                <div>
                                    <h5 class="text-[10px] md:text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Features</h5>
                                    <ul class="text-[13px] md:text-sm text-slate-700 font-semibold space-y-2">
                                        <li class="flex items-center gap-2"><i class="fa-solid fa-leaf text-emerald-500 w-4"></i> Pure Vegetarian</li>
                                        <li class="flex items-center gap-2"><i class="fa-solid fa-motorcycle text-hotel-red w-4"></i> Location Deliverable</li>
                                        <li class="flex items-center gap-2"><i class="fa-regular fa-clock text-blue-500 w-4"></i> Open: 7:30 AM - 11 PM</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white/90 backdrop-blur rounded-2xl p-5 md:p-6 border-l-[6px] border-hotel-red shadow-sm">
                            <div class="flex flex-col sm:flex-row sm:items-center gap-2 mb-3">
                                <div class="flex text-yellow-400 text-[13px] md:text-[15px]"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star-half-stroke"></i><i class="fa-regular fa-star"></i></div>
                                <span class="font-extrabold text-slate-800 text-[12px] md:text-[13px] bg-yellow-100 px-2 py-0.5 rounded">4.3 / 5 Guests Rating</span>
                            </div>
                            <p class="text-[13px] md:text-sm text-slate-600 leading-relaxed">"Guests rave about the excellent food quality and variety, highlighting dishes that are both tasty and satisfying. Many mention the cleanliness and hygiene of food preparation, with staff being prompt and cooperative. Although limited to vegetarian options, most reviews reflect a positive dining experience, with guests appreciating the value for money."</p>
                        </div>
                    </div>
                </div>

                <div data-aos="fade-up">
                    <h3 class="font-serif text-2xl md:text-3xl font-bold text-slate-900 mb-4 flex items-center gap-3">
                        <i class="fa-solid fa-star text-hotel-red text-xl md:text-2xl"></i> Extensive Facilities
                    </h3>
                    
                    <div class="flex flex-col sm:flex-row sm:items-center gap-3 mb-6 md:mb-8 bg-slate-50 p-4 rounded-xl border border-slate-200">
                        <span class="font-bold text-slate-800 text-[13px] md:text-sm bg-emerald-100 text-emerald-800 px-3 py-1 rounded-md inline-block">Amenities Rated 4.1</span>
                        <p class="text-[12px] md:text-[13px] text-slate-600 font-medium">"Clean rooms, cooperative staff, secure basement parking, and excellent Wi-Fi."</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">
                        
                        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-100">
                            <h4 class="text-[11px] md:text-xs font-bold text-hotel-red uppercase tracking-wider mb-4 border-b border-slate-50 pb-2">Room Features</h4>
                            <ul class="space-y-3 text-[13px] md:text-sm text-slate-600 font-medium">
                                <?php foreach($room_amenities as $ra): if(!empty($ra)): ?>
                                    <li class="flex items-start gap-2"><i class="fa-solid fa-check text-emerald-500 mt-1"></i> <span><?php echo htmlspecialchars($ra); ?></span></li>
                                <?php endif; endforeach; ?>
                                <li class="flex items-start gap-2"><i class="fa-solid fa-check text-emerald-500 mt-1"></i> Mineral Water (Free)</li>
                                <li class="flex items-start gap-2"><i class="fa-solid fa-check text-emerald-500 mt-1"></i> AC (Room Controlled)</li>
                                <li class="flex items-start gap-2"><i class="fa-solid fa-check text-emerald-500 mt-1"></i> Premium Toiletries</li>
                            </ul>
                        </div>

                        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-100">
                            <h4 class="text-[11px] md:text-xs font-bold text-hotel-red uppercase tracking-wider mb-4 border-b border-slate-50 pb-2">Basic & General</h4>
                            <ul class="space-y-3 text-[13px] md:text-sm text-slate-600 font-medium">
                                <li class="flex items-center gap-3"><div class="w-5 text-center"><i class="fa-solid fa-wifi text-slate-400"></i></div> Free Wi-Fi</li>
                                <li class="flex items-center gap-3"><div class="w-5 text-center"><i class="fa-solid fa-bolt text-slate-400"></i></div> Power Backup</li>
                                <li class="flex items-center gap-3"><div class="w-5 text-center"><i class="fa-solid fa-elevator text-slate-400"></i></div> Elevator/Lift</li>
                                <li class="flex items-center gap-3"><div class="w-5 text-center"><i class="fa-solid fa-broom text-slate-400"></i></div> Housekeeping</li>
                                <li class="flex items-center gap-3"><div class="w-5 text-center"><i class="fa-solid fa-suitcase-rolling text-slate-400"></i></div> Luggage Assistance</li>
                                <li class="flex items-center gap-3"><div class="w-5 text-center"><i class="fa-solid fa-user-doctor text-slate-400"></i></div> Doctor on Call</li>
                            </ul>
                        </div>

                        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-100">
                            <h4 class="text-[11px] md:text-xs font-bold text-hotel-red uppercase tracking-wider mb-4 border-b border-slate-50 pb-2">Safety & Transfers</h4>
                            <ul class="space-y-3 text-[13px] md:text-sm text-slate-600 font-medium">
                                <li class="flex items-center gap-3"><div class="w-5 text-center"><i class="fa-solid fa-shield-halved text-slate-400"></i></div> 24/7 Security & CCTV</li>
                                <li class="flex items-center gap-3"><div class="w-5 text-center"><i class="fa-solid fa-fire-extinguisher text-slate-400"></i></div> Fire Extinguishers</li>
                                <li class="flex items-center gap-3"><div class="w-5 text-center"><i class="fa-kit-medical text-slate-400"></i></div> First-aid Services</li>
                            </ul>
                        </div>

                        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-100 md:col-span-2 lg:col-span-3">
                            <h4 class="text-[11px] md:text-xs font-bold text-hotel-red uppercase tracking-wider mb-4 border-b border-slate-50 pb-2">Business, Shopping & Extras</h4>
                            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4 text-[13px] md:text-sm text-slate-600 font-medium">
                                <div class="flex items-center gap-2"><i class="fa-solid fa-print text-slate-400"></i> Photocopying</div>
                                <div class="flex items-center gap-2"><i class="fa-solid fa-users-viewfinder text-slate-400"></i> Banquet Hall</div>
                                <div class="flex items-center gap-2"><i class="fa-solid fa-tv text-slate-400"></i> Media TV Area</div>
                                <div class="flex items-center gap-2"><i class="fa-solid fa-shop text-slate-400"></i> Supermarket</div>
                                <div class="flex items-center gap-2"><i class="fa-solid fa-gem text-slate-400"></i> Jewellery Shop</div>
                                <div class="flex items-center gap-2"><i class="fa-solid fa-archway text-slate-400"></i> Balcony/Terrace</div>
                                <div class="flex items-center gap-2"><i class="fa-solid fa-bell-concierge text-slate-400"></i> Reception</div>
                                <div class="flex items-center gap-2"><i class="fa-solid fa-bag-shopping text-slate-400"></i> Cloak Room</div>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="bg-white p-6 md:p-10 rounded-[2rem] shadow-xl shadow-slate-200/40 border border-slate-100" data-aos="fade-up">
                    <h3 class="font-serif text-2xl md:text-3xl font-bold text-slate-900 mb-6 flex items-center gap-3">
                        <div class="w-10 h-10 md:w-12 md:h-12 rounded-full bg-red-50 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-map-location-dot text-hotel-red text-lg md:text-xl"></i>
                        </div>
                        Location & Attractions
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-10">
                        <div>
                            <h4 class="text-[11px] md:text-xs font-bold text-slate-400 uppercase tracking-wider mb-5">Tourist Attractions</h4>
                            <div class="space-y-4 relative before:absolute before:inset-0 before:ml-2.5 before:-translate-x-px md:before:mx-auto md:before:translate-x-0 before:h-full before:w-0.5 before:bg-gradient-to-b before:from-transparent before:via-slate-200 before:to-transparent">
                                
                                <div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active">
                                    <div class="flex items-center justify-center w-6 h-6 rounded-full border-4 border-white bg-hotel-red shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2"></div>
                                    <div class="w-[calc(100%-2.5rem)] md:w-[calc(50%-1.5rem)] bg-slate-50 p-4 rounded-xl border border-slate-100 hover:border-red-200 transition-colors">
                                        <div class="font-bold text-slate-800 text-[13px] md:text-sm">Petrified Wood & IIT Gardens</div>
                                        <div class="text-[11px] md:text-xs text-hotel-red font-semibold mt-1">10 km away</div>
                                    </div>
                                </div>
                                
                                <div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active">
                                    <div class="flex items-center justify-center w-6 h-6 rounded-full border-4 border-white bg-slate-400 shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2"></div>
                                    <div class="w-[calc(100%-2.5rem)] md:w-[calc(50%-1.5rem)] bg-slate-50 p-4 rounded-xl border border-slate-100">
                                        <div class="font-bold text-slate-800 text-[13px] md:text-sm">Birsa Munda Park</div>
                                        <div class="text-[11px] md:text-xs text-slate-500 font-semibold mt-1">13 km away</div>
                                    </div>
                                </div>
                                
                                <div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active">
                                    <div class="flex items-center justify-center w-6 h-6 rounded-full border-4 border-white bg-slate-400 shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2"></div>
                                    <div class="w-[calc(100%-2.5rem)] md:w-[calc(50%-1.5rem)] bg-slate-50 p-4 rounded-xl border border-slate-100">
                                        <div class="font-bold text-slate-800 text-[13px] md:text-sm">JN Biological Park</div>
                                        <div class="text-[11px] md:text-xs text-slate-500 font-semibold mt-1">45 km away</div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div>
                            <h4 class="text-[11px] md:text-xs font-bold text-slate-400 uppercase tracking-wider mb-5">Transit Points</h4>
                            <ul class="space-y-4">
                                <li class="bg-slate-50 p-4 rounded-xl border border-slate-100 flex items-center gap-4 hover:shadow-md transition-shadow">
                                    <div class="w-10 h-10 md:w-12 md:h-12 rounded-full bg-white shadow-sm flex items-center justify-center text-hotel-red shrink-0 text-lg"><i class="fa-solid fa-plane-departure"></i></div>
                                    <div>
                                        <p class="font-bold text-slate-800 text-[13px] md:text-sm">Dhanbad Airport</p>
                                        <p class="text-[11px] md:text-[12px] text-slate-500 font-medium mt-0.5">Approx. 12.8 km away</p>
                                    </div>
                                </li>
                                <li class="bg-slate-50 p-4 rounded-xl border border-slate-100 flex items-center gap-4 hover:shadow-md transition-shadow">
                                    <div class="w-10 h-10 md:w-12 md:h-12 rounded-full bg-white shadow-sm flex items-center justify-center text-hotel-red shrink-0 text-lg"><i class="fa-solid fa-train"></i></div>
                                    <div>
                                        <p class="font-bold text-slate-800 text-[13px] md:text-sm">Dhanbad Junction</p>
                                        <p class="text-[11px] md:text-[12px] text-slate-500 font-medium mt-0.5">Approx. 8.4 km away</p>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <section class="py-20 bg-white relative z-10 border-t border-slate-200 pb-32">
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10">
            
            <div class="text-center mb-16" data-aos="fade-up">
                <h2 class="font-serif text-2xl md:text-4xl font-extrabold text-slate-900 mb-6">The Madhuvan <span class="text-hotel-gold">Experience</span></h2>
                <p class="text-slate-500 max-w-4xl mx-auto leading-relaxed text-[13px] md:text-[15px]">
                    Hotel Madhuvan offers an exclusive blend of traditional hospitality with modern amenities. Select from 41 well-appointed rooms that will make your stay worth a memory. Each room features a twin/king bed, exclusive privileges, a work table, tea-coffee maker<?php echo (!$isStandard && !$isDeluxe) ? ', electronic safe' : ''; ?> & complimentary wireless high-speed internet.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <div class="lg:col-span-1 bg-slate-50/50 p-8 sm:p-10 rounded-[2.5rem] shadow-sm border border-slate-100 hover:shadow-premium transition-shadow duration-300 group" data-aos="fade-up" data-aos-delay="0">
                    <div class="w-16 h-16 rounded-2xl bg-white shadow-sm border border-slate-100 flex items-center justify-center mb-8 group-hover:bg-hotel-red transition-colors duration-300">
                        <i class="fa-solid fa-bed text-2xl text-hotel-red group-hover:text-white transition-colors duration-300"></i>
                    </div>
                    <h3 class="font-serif font-extrabold text-xl md:text-2xl text-slate-900 mb-6">Accommodation</h3>
                    <ul class="space-y-4 text-[13px] md:text-[14px] text-slate-600 font-medium">
                        <li class="flex items-start gap-3"><span class="w-1.5 h-1.5 rounded-full bg-hotel-red mt-2 shadow-[0_0_5px_rgba(236,50,55,0.5)]"></span> 55 Well-Appointed Rooms</li>
                        <li class="flex items-start gap-3"><span class="w-1.5 h-1.5 rounded-full bg-hotel-red mt-2 shadow-[0_0_5px_rgba(236,50,55,0.5)]"></span> Standard, Deluxe & Executive Rooms</li>
                        <li class="flex items-start gap-3"><span class="w-1.5 h-1.5 rounded-full bg-hotel-red mt-2 shadow-[0_0_5px_rgba(236,50,55,0.5)]"></span> Split Air-Conditioned Rooms</li>
                        <li class="flex items-start gap-3"><span class="w-1.5 h-1.5 rounded-full bg-hotel-red mt-2 shadow-[0_0_5px_rgba(236,50,55,0.5)]"></span> LED Television with Cable Connection</li>
                        <li class="flex items-start gap-3"><span class="w-1.5 h-1.5 rounded-full bg-hotel-red mt-2 shadow-[0_0_5px_rgba(236,50,55,0.5)]"></span> Complimentary High-Speed Wi-Fi</li>
                        <li class="flex items-start gap-3"><span class="w-1.5 h-1.5 rounded-full bg-hotel-red mt-2 shadow-[0_0_5px_rgba(236,50,55,0.5)]"></span> Attached Bathrooms & Working Desk</li>
                        <li class="flex items-start gap-3"><span class="w-1.5 h-1.5 rounded-full bg-hotel-red mt-2 shadow-[0_0_5px_rgba(236,50,55,0.5)]"></span> Tea/Coffee Maker in Executive Rooms</li>
                        <li class="flex items-start gap-3"><span class="w-1.5 h-1.5 rounded-full bg-hotel-red mt-2 shadow-[0_0_5px_rgba(236,50,55,0.5)]"></span> 24-Hour Room Service</li>
                    </ul>
                </div>

                <div class="lg:col-span-1 flex flex-col gap-8" data-aos="fade-up" data-aos-delay="150">
                    
                    <div class="bg-white p-8 sm:p-10 rounded-[2.5rem] shadow-premium border border-slate-50 flex-1 group relative overflow-hidden">
                        <div class="absolute -right-10 -top-10 w-40 h-40 bg-hotel-gold/5 rounded-full blur-2xl"></div>
                        
                        <h3 class="font-serif font-extrabold text-xl md:text-2xl text-slate-900 mb-6 flex items-center gap-4 relative z-10">
                            <div class="w-12 h-12 rounded-xl bg-amber-50 text-hotel-gold flex items-center justify-center border border-amber-100">
                                <i class="fa-solid fa-star"></i>
                            </div>
                            Core Facilities
                        </h3>
                        <ul class="space-y-4 text-[13px] md:text-[14px] text-slate-600 font-medium relative z-10">
                            <li class="flex items-start gap-3">
                                <div class="w-6 flex justify-center mt-0.5"><i class="fa-solid fa-person-swimming text-slate-400"></i></div>
                                <div>Swimming Pool <span class="text-[11px] text-slate-400 block mt-0.5">(Available only for private parties)</span></div>
                            </li>
                            <li class="flex items-center gap-3"><div class="w-6 flex justify-center"><i class="fa-solid fa-clock text-slate-400"></i></div> Express Check-In & Check-Out</li>
                            <li class="flex items-center gap-3"><div class="w-6 flex justify-center"><i class="fa-solid fa-car text-slate-400"></i></div> Ample Parking Space</li>
                            <li class="flex items-center gap-3"><div class="w-6 flex justify-center"><i class="fa-solid fa-elevator text-slate-400"></i></div> Elevator Access</li>
                            <li class="flex items-center gap-3"><div class="w-6 flex justify-center"><i class="fa-solid fa-jug-detergent text-slate-400"></i></div> Laundry Service</li>
                            <li class="flex items-center gap-3"><div class="w-6 flex justify-center"><i class="fa-solid fa-bolt text-slate-400"></i></div> Power Backup</li>
                            <li class="flex items-center gap-3"><div class="w-6 flex justify-center"><i class="fa-solid fa-bell-concierge text-slate-400"></i></div> 24x7 Front Desk Assistance</li>
                            <li class="flex items-center gap-3"><div class="w-6 flex justify-center"><i class="fa-solid fa-briefcase-medical text-slate-400"></i></div> First Aid Facility</li>
                        </ul>
                    </div>

                </div>

                <div class="lg:col-span-1 flex flex-col gap-8" data-aos="fade-up" data-aos-delay="300">
                    
                    <div class="bg-slate-900 p-8 sm:p-10 rounded-[2.5rem] shadow-premium text-white relative overflow-hidden group">
                        <div class="absolute inset-0 bg-white opacity-[0.02] mix-blend-overlay"></div>
                        <h3 class="font-serif font-extrabold text-xl md:text-2xl text-white mb-6 relative z-10 flex items-center gap-4">
                            <div class="w-12 h-12 rounded-xl bg-white/10 backdrop-blur-sm text-white flex items-center justify-center border border-white/20">
                                <i class="fa-solid fa-thumbs-up"></i>
                            </div>
                            Why Choose Us
                        </h3>
                        <ul class="space-y-4 text-[13px] text-white/80 font-medium relative z-10">
                            <li class="flex items-start gap-3"><i class="fa-solid fa-check text-emerald-400 mt-1"></i> Prime Location on NH-2, Govindpur</li>
                            <li class="flex items-start gap-3"><i class="fa-solid fa-check text-emerald-400 mt-1"></i> Spacious Banquet Facility for up to 500 Guests</li>
                            <li class="flex items-start gap-3"><i class="fa-solid fa-check text-emerald-400 mt-1"></i> Quality Food & Catering Services</li>
                            <li class="flex items-start gap-3"><i class="fa-solid fa-check text-emerald-400 mt-1"></i> Professional Hospitality & Personalized Service</li>
                        </ul>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-rose-50/50 border border-rose-100 p-6 rounded-[2rem] hover:bg-rose-50 transition-colors">
                            <div class="w-10 h-10 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center mb-4">
                                <i class="fa-solid fa-circle-info"></i>
                            </div>
                            <h4 class="font-bold text-[13px] text-slate-900 mb-3">Important Info</h4>
                            <ul class="space-y-2 text-[11px] text-slate-600 font-medium leading-tight">
                                <li class="flex items-start gap-2"><i class="fa-solid fa-xmark text-rose-500 mt-0.5"></i> Split ACs (No Climate Control)</li>
                                <li class="flex items-start gap-2"><i class="fa-solid fa-xmark text-rose-500 mt-0.5"></i> No Gymnasium</li>
                                <li class="flex items-start gap-2"><i class="fa-solid fa-xmark text-rose-500 mt-0.5"></i> No Orthopedic Mattresses</li>
                            </ul>
                        </div>

                        <div class="bg-white border border-slate-200 p-6 rounded-[2rem] shadow-sm hover:shadow-md transition-shadow">
                            <div class="w-10 h-10 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center mb-4">
                                <i class="fa-solid fa-receipt"></i>
                            </div>
                            <h4 class="font-bold text-[13px] text-slate-900 mb-3">Extra Charges</h4>
                            <div class="space-y-3">
                                <div>
                                    <span class="block text-[10px] text-slate-500 uppercase tracking-widest font-bold mb-1">Extra Bed</span>
                                    <span class="text-lg font-extrabold text-hotel-red">₹ 500</span>
                                </div>
                                <div class="pt-2 border-t border-slate-100">
                                    <span class="block text-[10px] text-slate-500 uppercase tracking-widest font-bold mb-1">Taxes</span>
                                    <span class="text-[12px] font-bold text-slate-700">Extra as applicable</span>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <div id="bottom-cart" class="fixed bottom-0 left-0 w-full bg-white/95 backdrop-blur-xl shadow-[0_-10px_40px_rgba(0,0,0,0.1)] border-t border-slate-200 z-50 transform translate-y-full transition-transform duration-500">
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10 py-3 md:py-4 flex flex-col sm:flex-row justify-between items-center gap-3 md:gap-4">
            
            <div class="flex items-center gap-3 md:gap-4 w-full sm:w-auto text-center sm:text-left justify-center sm:justify-start">
                <div class="hidden sm:flex w-10 h-10 md:w-12 md:h-12 rounded-full bg-red-50 items-center justify-center text-hotel-red">
                    <i class="fa-solid fa-cart-shopping text-sm md:text-base"></i>
                </div>
                <div>
                    <p class="text-[10px] md:text-xs font-bold text-slate-400 uppercase tracking-wider" id="cart-days-text">Booking Amount</p>
                    <div class="text-xl md:text-2xl font-serif font-extrabold text-slate-900" id="cart-total-price">
                        ₹ <?php echo number_format($total_price_with_gst); ?>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-2 md:gap-3 w-full sm:w-auto">
                <a href="tel:+918873009933" class="w-1/2 sm:w-auto bg-slate-100 hover:bg-slate-200 text-slate-700 px-4 md:px-6 py-3 md:py-3.5 rounded-xl font-bold flex items-center justify-center gap-2 transition-colors text-[13px] md:text-sm">
                    <i class="fa-solid fa-phone"></i> Call
                </a>
                <button onclick="document.getElementById('booking-form').requestSubmit();" class="w-1/2 sm:w-auto bg-hotel-red hover:bg-hotel-dark-red text-white px-4 md:px-8 py-3 md:py-3.5 rounded-xl font-bold flex items-center justify-center gap-2 shadow-lg shadow-red-500/30 transition-colors text-[13px] md:text-sm">
                    Book Now <i class="fa-solid fa-arrow-right"></i>
                </button>
            </div>

        </div>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Razorpay Payment Handler
        function handlePayment(e) {
            // Prevent the form from submitting immediately
            e.preventDefault();
            
            const form = document.getElementById('booking-form');
            const totalAmount = document.getElementById('total_price').value;
            const guestName = form.elements['guest_name'].value;
            const guestPhone = form.elements['guest_phone'].value;
            
            // Razorpay configuration options
            const options = {
                "key": "rzp_test_Suj5oe4MZJazQy", // Test API Key provided
                "amount": Math.round(totalAmount * 100), // Amount in paise
                "currency": "INR",
                "name": "Hotel Madhuvan",
                "description": "Room Booking Payment",
                "image": "Assets/icon.png", 
                "handler": function (response) {
                    // On successful payment, add Razorpay Payment ID to form and submit it to order.php
                    const paymentInput = document.createElement('input');
                    paymentInput.type = 'hidden';
                    paymentInput.name = 'razorpay_payment_id';
                    paymentInput.value = response.razorpay_payment_id;
                    form.appendChild(paymentInput);
                    
                    form.submit();
                },
                "prefill": {
                    "name": guestName,
                    "contact": guestPhone
                },
                "theme": {
                    "color": "#EC3237"
                }
            };
            
            const rzp1 = new Razorpay(options);
            
            rzp1.on('payment.failed', function (response){
                alert("Payment Failed. Reason: " + response.error.description);
            });
            
            // Open the Razorpay modal
            rzp1.open();
        }

        document.addEventListener('DOMContentLoaded', function() {
            AOS.init({ once: true, offset: 50, easing: 'ease-out-cubic' });
            
            const basePrice = <?php echo $raw_price; ?>;
            const checkInInput = document.getElementById('check_in');
            const checkOutInput = document.getElementById('check_out');
            
            const totalDaysInput = document.getElementById('total_days');
            const totalPriceInput = document.getElementById('total_price');
            
            const bottomCart = document.getElementById('bottom-cart');
            const cartTotalPrice = document.getElementById('cart-total-price');
            const cartDaysText = document.getElementById('cart-days-text');

            function formatCurrency(amount) {
                return '₹ ' + new Intl.NumberFormat('en-IN').format(amount);
            }

            function calculatePricing() {
                if (checkInInput.value && checkOutInput.value) {
                    const checkIn = new Date(checkInInput.value);
                    const checkOut = new Date(checkOutInput.value);
                    
                    const diffTime = Math.abs(checkOut - checkIn);
                    let diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                    
                    if (diffDays < 1) diffDays = 1;

                    // Calculate base amount, GST, and Total Amount
                    const baseTotalAmount = basePrice * diffDays;
                    const gstAmount = baseTotalAmount * 0.05;
                    const totalAmount = baseTotalAmount + gstAmount;

                    totalDaysInput.value = diffDays;
                    totalPriceInput.value = totalAmount;

                    // Update the calculation breakdown box
                    document.getElementById('calc-days').innerText = diffDays;
                    document.getElementById('calc-base-price').innerText = formatCurrency(baseTotalAmount);
                    document.getElementById('calc-tax').innerText = formatCurrency(gstAmount);
                    document.getElementById('calc-total').innerText = formatCurrency(totalAmount);
                    
                    cartTotalPrice.innerText = formatCurrency(totalAmount);
                    cartDaysText.innerText = `Total for ${diffDays} ${diffDays > 1 ? 'Nights' : 'Night'} (Incl. 5% GST)`;

                    bottomCart.classList.remove('translate-y-full');
                }
            }

            const today = new Date().toISOString().split('T')[0];
            if(checkInInput && checkOutInput) {
                checkInInput.min = today;
                
                checkInInput.addEventListener('change', function() {
                    const checkInDate = new Date(this.value);
                    const nextDay = new Date(checkInDate);
                    nextDay.setDate(checkInDate.getDate() + 1);
                    const minCheckOut = nextDay.toISOString().split('T')[0];
                    checkOutInput.min = minCheckOut;
                    
                    if(checkOutInput.value && checkOutInput.value < minCheckOut) {
                        checkOutInput.value = minCheckOut;
                    }
                    calculatePricing();
                });

                checkOutInput.addEventListener('change', calculatePricing);
            }
        });
    </script>
</body>
</html>