<?php
// Include Database
require_once 'config/db.php';

// Fetch all rooms (Ascending order)
$fetchQuery = "SELECT * FROM hotel_rooms ORDER BY id ASC";
$result = mysqli_query($conn, $fetchQuery);
$rooms = [];
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $rooms[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luxury Rooms & Suites | Hotel Madhuvan</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="icon" href="Assets/icon.png" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'hotel-red': '#EC3237',
                        'hotel-dark-red': '#D32B31',
                        'hotel-dark': '#0F172A',
                        'hotel-light': '#F8FAFC'
                    },
                    fontFamily: {
                        sans: ['Montserrat', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                    }
                }
            }
        }
    </script>
    
    <style>
        body { 
            background-color: #F8FAFC; 
            font-family: 'Montserrat', sans-serif; 
            overflow-x: clip !important; 
            -webkit-tap-highlight-color: transparent;
        }
        * { font-style: normal !important; }
        
        /* Subtle Background Pattern */
        .bg-pattern {
            background-image: radial-gradient(rgba(236, 50, 55, 0.05) 2px, transparent 2px);
            background-size: 30px 30px;
        }
    </style>
</head>
<body class="antialiased text-slate-800 flex flex-col min-h-screen">

    <?php include 'navbar.php'; ?>
    <?php include 'CTA.php'; ?>
    
    <section class="relative w-full h-[60vh] min-h-[450px] flex items-center justify-center overflow-hidden">
        
        <div class="absolute inset-0 w-full h-full z-0">
            <img src="Assets/home-about.jpeg" alt="Hotel Rooms Hero" class="w-full h-full object-cover transform scale-100 transition-transform duration-[20s] ease-out hover:scale-110">
        </div>
        
        <div class="absolute inset-0 bg-gradient-to-b from-[#0F172A]/90 via-[#0F172A]/70 to-[#0F172A]/95 z-10"></div>

        <div class="relative z-20 text-center max-w-4xl w-[90%] px-4 mt-16" data-aos="zoom-in" data-aos-duration="1000">
            
            <div class="flex items-center justify-center gap-3 text-white/80 text-[10px] md:text-xs font-bold mb-6 tracking-[0.2em] uppercase">
                <a href="index.php" class="hover:text-hotel-red transition-colors">Home</a>
                <span class="w-1 h-1 rounded-full bg-hotel-red"></span>
                <span class="text-hotel-red">Accommodation</span>
            </div>
            
            <h1 class="font-serif text-4xl sm:text-5xl md:text-6xl font-extrabold text-white leading-tight mb-6 drop-shadow-2xl">
                Rooms & <span class="text-hotel-red">Suites</span>
            </h1>
            
            <p class="text-white/90 text-[14px] md:text-base font-medium max-w-2xl mx-auto leading-relaxed drop-shadow">
                Retreat into spaces thoughtfully designed with refined aesthetics, plush comforts, and an atmosphere of total tranquility.
            </p>
        </div>
    </section>

    <section class="py-16 lg:py-20 bg-white relative border-b border-slate-100">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-10 text-center" data-aos="fade-up">
            <div class="w-16 h-16 rounded-full bg-red-50 flex items-center justify-center text-hotel-red text-2xl mx-auto mb-6 shadow-sm border border-red-100">
                <i class="fa-solid fa-key"></i>
            </div>
            <h2 class="font-serif text-3xl md:text-4xl font-extrabold text-slate-900 mb-6">Find Your Perfect Sanctuary</h2>
            <p class="text-slate-600 font-medium leading-relaxed max-w-3xl mx-auto text-sm md:text-base">
                Whether you are traveling for a quick business meeting or an extended family vacation, Hotel Madhuvan offers a spectacular variety of rooms. Enjoy premium orthopedic mattresses, high-speed Wi-Fi, modern climate control, and impeccable 24-hour room service.
            </p>
        </div>
    </section>
    
    <section class="relative w-full py-16 lg:py-24 overflow-hidden flex-grow bg-pattern">
        
        <div class="absolute top-10 left-0 w-[500px] h-[500px] bg-[#EC3237] opacity-5 rounded-full blur-[120px] pointer-events-none -translate-x-1/2 z-0"></div>

        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10 relative z-10">
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 lg:gap-12">
                
                <?php foreach($rooms as $index => $room): 
                    $images = json_decode($room['images'], true);
                    $img1 = !empty($images[0]) ? $images[0] : 'https://placehold.co/800x600?text=No+Image';
                    $statusColor = ($room['status'] === 'Available' || $room['status'] === 'Available') ? 'bg-emerald-500' : 'bg-rose-500';
                    
                    // Limit amenities to first 3 for card display
                    $allAmenities = explode(',', $room['amenities']);
                    $cardAmenities = array_slice(array_map('trim', $allAmenities), 0, 3);
                ?>
                <div class="group cursor-pointer bg-white rounded-[2rem] overflow-hidden shadow-xl shadow-slate-200/50 hover:shadow-2xl hover:shadow-red-500/10 transition-all duration-500 border border-slate-100 flex flex-col h-full transform hover:-translate-y-1" 
                     data-aos="fade-up" 
                     data-aos-delay="<?php echo ($index % 3) * 150; ?>"
                     onclick="window.location.href='room_details.php?id=<?php echo $room['id']; ?>'">
                    
                    <div class="relative w-full h-64 sm:h-72 overflow-hidden bg-slate-100">
                        <img src="<?php echo htmlspecialchars($img1); ?>" 
                             alt="<?php echo htmlspecialchars($room['room_name']); ?>" 
                             class="absolute inset-0 w-full h-full object-cover transform scale-105 transition-transform duration-[10s] ease-out group-hover:scale-110">
                        
                        <div class="absolute top-4 left-4 right-4 flex justify-between z-20">
                            <div class="bg-white/95 backdrop-blur-md text-slate-900 text-sm font-extrabold px-4 py-2.5 rounded-xl shadow-md border border-white">
                                <?php echo htmlspecialchars($room['price_per_day']); ?> <span class="text-[10px] text-slate-500 uppercase tracking-widest font-semibold ml-1">/ Night</span>
                            </div>
                            
                            <div class="bg-slate-900/80 backdrop-blur-md text-white text-[11px] font-bold px-3 py-2 rounded-xl shadow-md border border-white/10 flex items-center gap-2 tracking-wider uppercase">
                                <span class="w-2 h-2 rounded-full <?php echo $statusColor; ?> <?php echo ($room['status'] === 'Available' || $room['status'] === 'Available') ? 'animate-pulse' : ''; ?>"></span>
                                <?php echo htmlspecialchars($room['status']); ?>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 sm:p-8 flex flex-col flex-grow bg-white z-20 relative overflow-hidden">
                        
                        <h3 class="font-serif text-[clamp(1.1rem,2.5vw,1.625rem)] font-extrabold text-slate-900 mb-3 group-hover:text-hotel-red transition-colors duration-300 truncate" title="<?php echo htmlspecialchars($room['room_name']); ?>">
                            <?php echo htmlspecialchars($room['room_name']); ?>
                        </h3>
                        
                        <p class="text-slate-500 text-[14px] leading-relaxed mb-6 flex-grow border-b border-slate-100 pb-6">
                            <?php echo htmlspecialchars($room['short_desc']); ?>
                        </p>

                        <div class="flex flex-wrap gap-2 mb-6">
                            <?php foreach($cardAmenities as $amenity): ?>
                                <?php if(!empty($amenity)): ?>
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 bg-slate-50 border border-slate-200 px-3 py-1.5 rounded-lg">
                                        <?php echo htmlspecialchars($amenity); ?>
                                    </span>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>

                        <div class="flex items-center justify-between pt-2 mt-auto">
                            <span class="text-[13px] uppercase tracking-widest font-bold text-hotel-red group-hover:tracking-wide transition-all duration-300">
                                View Room Details
                            </span>
                            <div class="w-10 h-10 rounded-full bg-red-50 flex items-center justify-center group-hover:bg-hotel-red transition-colors duration-300 shadow-sm border border-red-100 group-hover:border-hotel-red">
                                <i class="fa-solid fa-arrow-right text-hotel-red group-hover:text-white transition-colors duration-300 -rotate-45 group-hover:rotate-0"></i>
                            </div>
                        </div>

                    </div>
                </div>
                <?php endforeach; ?>

            </div>
            
            <?php if(empty($rooms)): ?>
                <div class="flex justify-center mt-10">
                    <div class="bg-white px-8 py-6 rounded-2xl shadow-sm border border-slate-100 text-center">
                        <i class="fa-solid fa-bed text-4xl text-slate-300 mb-3"></i>
                        <p class="text-slate-500 font-bold text-lg">No rooms currently available.</p>
                        <p class="text-slate-400 text-sm mt-1">Please check back later or contact support.</p>
                    </div>
                </div>
            <?php endif; ?>

        </div>
    </section>

    <section class="py-20 bg-slate-900 text-white relative overflow-hidden">
        <div class="absolute bottom-0 right-0 w-[400px] h-[400px] bg-hotel-red opacity-10 rounded-full blur-[100px] pointer-events-none"></div>

        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                <div class="bg-white/5 backdrop-blur-sm border border-white/10 p-8 rounded-3xl text-center hover:border-hotel-red/50 transition-colors duration-300" data-aos="fade-up" data-aos-delay="0">
                    <div class="w-16 h-16 rounded-2xl bg-hotel-red flex items-center justify-center text-white text-2xl mx-auto mb-6 shadow-lg shadow-red-500/30">
                        <i class="fa-solid fa-spray-can-sparkles"></i>
                    </div>
                    <h3 class="font-serif text-xl font-bold mb-3">Pristine Hygiene</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">Our dedicated housekeeping staff ensures every room undergoes a meticulous multi-point sanitization process before you step in.</p>
                </div>

                <div class="bg-white/5 backdrop-blur-sm border border-white/10 p-8 rounded-3xl text-center hover:border-hotel-red/50 transition-colors duration-300" data-aos="fade-up" data-aos-delay="150">
                    <div class="w-16 h-16 rounded-2xl bg-hotel-red flex items-center justify-center text-white text-2xl mx-auto mb-6 shadow-lg shadow-red-500/30">
                        <i class="fa-solid fa-mug-hot"></i>
                    </div>
                    <h3 class="font-serif text-xl font-bold mb-3">In-Room Dining</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">Enjoy our pure vegetarian delicacies from Annapurna Restaurant delivered piping hot straight to your room 24/7.</p>
                </div>

                <div class="bg-white/5 backdrop-blur-sm border border-white/10 p-8 rounded-3xl text-center hover:border-hotel-red/50 transition-colors duration-300" data-aos="fade-up" data-aos-delay="300">
                    <div class="w-16 h-16 rounded-2xl bg-hotel-red flex items-center justify-center text-white text-2xl mx-auto mb-6 shadow-lg shadow-red-500/30">
                        <i class="fa-solid fa-bath"></i>
                    </div>
                    <h3 class="font-serif text-xl font-bold mb-3">Premium Bath Setup</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">Attached modern bathrooms equipped with running hot/cold water, premium sanitary fixtures, and complimentary toiletries.</p>
                </div>

            </div>
        </div>
    </section>

    <section class="py-16 bg-white relative border-t border-slate-200">
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10">
            
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="font-serif text-3xl md:text-4xl font-extrabold text-slate-900 mb-4">Complete Hotel Information</h2>
                <p class="text-slate-500 max-w-4xl mx-auto leading-relaxed">
                    Hotel Madhuvan offers an exclusive blend of traditional hospitality with modern amenities. Select from well-appointed rooms that will make your stay worth a memory. Each of the rooms features a twin/king bed, exclusive privileges, a work table, tea-coffee maker, electronic safe & complimentary wireless high-speed internet.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                
                <div class="bg-slate-50 p-8 rounded-3xl shadow-sm border border-slate-100" data-aos="fade-up" data-aos-delay="0">
                    <h3 class="font-bold text-xl text-hotel-red mb-6 flex items-center gap-3">
                        <i class="fa-solid fa-bed bg-red-100 p-2.5 rounded-xl"></i> Accommodation
                    </h3>
                    <ul class="space-y-4 text-sm text-slate-600 font-medium">
                        <li class="flex items-start gap-2"><i class="fa-solid fa-circle text-[6px] text-slate-400 mt-1.5"></i>55 Well-Appointed Rooms</li>
                        <li class="flex items-start gap-2"><i class="fa-solid fa-circle text-[6px] text-slate-400 mt-1.5"></i>Standard, Deluxe & Executive Rooms</li>
                        <li class="flex items-start gap-2"><i class="fa-solid fa-circle text-[6px] text-slate-400 mt-1.5"></i>Split Air-Conditioned Rooms</li>
                        <li class="flex items-start gap-2"><i class="fa-solid fa-circle text-[6px] text-slate-400 mt-1.5"></i>LED Television with Cable Connection</li>
                        <li class="flex items-start gap-2"><i class="fa-solid fa-circle text-[6px] text-slate-400 mt-1.5"></i>Complimentary High-Speed Wi-Fi</li>
                        <li class="flex items-start gap-2"><i class="fa-solid fa-circle text-[6px] text-slate-400 mt-1.5"></i>Attached Bathrooms & Working Desk</li>
                        <li class="flex items-start gap-2"><i class="fa-solid fa-circle text-[6px] text-slate-400 mt-1.5"></i>Tea/Coffee Maker in Executive Rooms</li>
                        <li class="flex items-start gap-2"><i class="fa-solid fa-circle text-[6px] text-slate-400 mt-1.5"></i>24-Hour Room Service</li>
                    </ul>
                </div>

                <div class="bg-slate-50 p-8 rounded-3xl shadow-sm border border-slate-100" data-aos="fade-up" data-aos-delay="100">
                    <h3 class="font-bold text-xl text-hotel-red mb-6 flex items-center gap-3">
                        <i class="fa-solid fa-star bg-red-100 p-2.5 rounded-xl"></i> Facilities
                    </h3>
                    <ul class="space-y-4 text-sm text-slate-600 font-medium">
                        <li class="flex items-start gap-3">
                            <i class="fa-solid fa-person-swimming text-hotel-red mt-1"></i>
                            <div>
                                Swimming Pool
                                <span class="text-xs text-slate-400 block mt-1">(Only for Private Parties & Pre-Booked Events)</span>
                            </div>
                        </li>
                        <li class="flex items-center gap-3"><i class="fa-solid fa-clock text-hotel-red w-4"></i>Express Check-In & Check-Out</li>
                        <li class="flex items-center gap-3"><i class="fa-solid fa-car text-hotel-red w-4"></i>Ample Parking Space</li>
                        <li class="flex items-center gap-3"><i class="fa-solid fa-elevator text-hotel-red w-4"></i>Elevator Access</li>
                        <li class="flex items-center gap-3"><i class="fa-solid fa-jug-detergent text-hotel-red w-4"></i>Laundry Service</li>
                        <li class="flex items-center gap-3"><i class="fa-solid fa-bolt text-hotel-red w-4"></i>Power Backup</li>
                        <li class="flex items-center gap-3"><i class="fa-solid fa-bell-concierge text-hotel-red w-4"></i>24x7 Front Desk Assistance</li>
                        <li class="flex items-center gap-3"><i class="fa-solid fa-briefcase-medical text-hotel-red w-4"></i>First Aid Facility</li>
                    </ul>
                </div>

                <div class="bg-slate-50 p-8 rounded-3xl shadow-sm border border-slate-100" data-aos="fade-up" data-aos-delay="200">
                    <h3 class="font-bold text-xl text-hotel-red mb-6 flex items-center gap-3">
                        <i class="fa-solid fa-thumbs-up bg-red-100 p-2.5 rounded-xl"></i> Why Choose Us?
                    </h3>
                    <ul class="space-y-4 text-sm text-slate-600 font-medium">
                        <li class="flex items-start gap-3"><i class="fa-solid fa-check-circle text-emerald-500 mt-0.5"></i>Prime Location on NH-2, Govindpur</li>
                        <li class="flex items-start gap-3"><i class="fa-solid fa-check-circle text-emerald-500 mt-0.5"></i>55 Comfortable Guest Rooms</li>
                        <li class="flex items-start gap-3"><i class="fa-solid fa-check-circle text-emerald-500 mt-0.5"></i>Spacious Banquet Facility for up to 500 Guests</li>
                        <li class="flex items-start gap-3"><i class="fa-solid fa-check-circle text-emerald-500 mt-0.5"></i>Quality Food & Catering Services</li>
                        <li class="flex items-start gap-3"><i class="fa-solid fa-check-circle text-emerald-500 mt-0.5"></i>Ample Parking & Modern Facilities</li>
                        <li class="flex items-start gap-3"><i class="fa-solid fa-check-circle text-emerald-500 mt-0.5"></i>Professional Hospitality & Personalized Service</li>
                    </ul>
                </div>

                <div class="flex flex-col gap-6" data-aos="fade-up" data-aos-delay="300">
                    
                    <div class="bg-rose-50 border border-rose-200 p-8 rounded-3xl shadow-sm">
                        <h3 class="font-bold text-lg text-rose-700 mb-5 flex items-center gap-2">
                            <i class="fa-solid fa-circle-info"></i> Important Info
                        </h3>
                        <ul class="space-y-3 text-sm text-rose-900 font-medium">
                            <li class="flex items-start gap-2"><i class="fa-solid fa-xmark text-rose-600 mt-1"></i>Split Air-Conditioned Rooms (Not Climate Control)</li>
                            <li class="flex items-start gap-2"><i class="fa-solid fa-xmark text-rose-600 mt-1"></i>Gymnasium - Not Available</li>
                            <li class="flex items-start gap-2"><i class="fa-solid fa-xmark text-rose-600 mt-1"></i>Orthopedic Mattresses - Not Available</li>
                        </ul>
                    </div>

                    <div class="bg-slate-50 border border-slate-100 p-8 rounded-3xl shadow-sm">
                        <h3 class="font-bold text-lg text-slate-800 mb-5 flex items-center gap-2">
                            <i class="fa-solid fa-receipt text-hotel-red"></i> Extra Charges
                        </h3>
                        <ul class="space-y-3 text-sm text-slate-600 font-medium">
                            <li class="flex items-center justify-between border-b border-slate-200 pb-2">
                                <span>Extra bed charges</span>
                                <span class="font-bold text-slate-800">₹ 500</span>
                            </li>
                            <li class="flex items-center justify-between pt-1">
                                <span>Taxes</span>
                                <span class="font-bold text-slate-800 text-xs">Extra as applicable</span>
                            </li>
                        </ul>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <?php include 'footer.php'; ?>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            AOS.init({ 
                once: true,
                offset: 50,
                duration: 800,
                easing: 'ease-out-cubic'
            });
        });
    </script>
</body>
</html>