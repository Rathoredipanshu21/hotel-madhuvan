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
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    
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
            background-image: radial-gradient(rgba(236, 50, 55, 0.1) 2px, transparent 2px);
            background-size: 30px 30px;
        }
    </style>
</head>
<body class="antialiased text-slate-800 flex flex-col min-h-screen relative">

    
    <!-- Main Content Section -->
    <section class="relative w-full py-16 lg:py-24 overflow-hidden flex-grow bg-pattern">
        
        <!-- Decorative Red Glow -->
        <div class="absolute top-10 left-0 w-[500px] h-[500px] bg-[#EC3237] opacity-5 rounded-full blur-[120px] pointer-events-none -translate-x-1/2 z-0"></div>

        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10 relative z-10">
            
            <!-- Section Header -->
            <div class="text-center max-w-3xl mx-auto mb-16 lg:mb-20" data-aos="fade-down">
                <div class="flex items-center justify-center gap-3 mb-4">
                    <span class="w-12 h-1 bg-[#EC3237] rounded-full"></span>
                    <h4 class="text-[#EC3237] font-bold tracking-[0.2em] uppercase text-[12px] sm:text-sm">Accommodation</h4>
                    <span class="w-12 h-1 bg-[#EC3237] rounded-full"></span>
                </div>
                <h1 class="font-serif text-4xl sm:text-5xl lg:text-6xl font-extrabold text-slate-900 leading-tight mb-4">
                    Our <span class="text-[#EC3237]">Rooms & Suites</span>
                </h1>
                <p class="text-slate-600 mt-4 leading-relaxed font-medium text-[15px] sm:text-lg">
                    Experience unparalleled comfort and elegance. Each room is meticulously designed to provide you with a tranquil retreat from the outside world.
                </p>
            </div>

            <!-- Rooms Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 lg:gap-12">
                
                <?php foreach($rooms as $index => $room): 
                    $images = json_decode($room['images'], true);
                    $img1 = !empty($images[0]) ? $images[0] : 'https://placehold.co/800x600?text=No+Image';
                    $statusColor = ($room['status'] === 'Free') ? 'bg-emerald-500' : 'bg-rose-500';
                    
                    // Limit amenities to first 3 for card display
                    $allAmenities = explode(',', $room['amenities']);
                    $cardAmenities = array_slice(array_map('trim', $allAmenities), 0, 3);
                ?>
                <!-- Room Card -->
                <div class="group cursor-pointer bg-white rounded-[2rem] overflow-hidden shadow-xl shadow-slate-200/50 hover:shadow-2xl hover:shadow-red-500/10 transition-all duration-500 border border-slate-100 flex flex-col h-full transform hover:-translate-y-1" 
                     data-aos="fade-up" 
                     data-aos-delay="<?php echo ($index % 3) * 150; ?>"
                     onclick="window.location.href='room_details.php?id=<?php echo $room['id']; ?>'">
                    
                    <!-- Image Container -->
                    <div class="relative w-full h-64 sm:h-72 overflow-hidden bg-slate-100">
                        <img src="<?php echo htmlspecialchars($img1); ?>" 
                             alt="<?php echo htmlspecialchars($room['room_name']); ?>" 
                             class="absolute inset-0 w-full h-full object-cover transform scale-105 transition-transform duration-[10s] ease-out group-hover:scale-110">
                        
                        <!-- Top Badges -->
                        <div class="absolute top-4 left-4 right-4 flex justify-between z-20">
                            <!-- Price Tag -->
                            <div class="bg-white/95 backdrop-blur-md text-slate-900 text-sm font-extrabold px-4 py-2.5 rounded-xl shadow-md border border-white">
                                <?php echo htmlspecialchars($room['price_per_day']); ?> <span class="text-[10px] text-slate-500 uppercase tracking-widest font-semibold ml-1">/ Night</span>
                            </div>
                            
                            <!-- Status -->
                            <div class="bg-slate-900/80 backdrop-blur-md text-white text-[11px] font-bold px-3 py-2 rounded-xl shadow-md border border-white/10 flex items-center gap-2 tracking-wider uppercase">
                                <span class="w-2 h-2 rounded-full <?php echo $statusColor; ?> <?php echo ($room['status'] === 'Free') ? 'animate-pulse' : ''; ?>"></span>
                                <?php echo htmlspecialchars($room['status']); ?>
                            </div>
                        </div>
                    </div>

                    <!-- Card Content -->
                    <div class="p-6 sm:p-8 flex flex-col flex-grow bg-white z-20 relative">
                        
                        <h3 class="font-serif text-2xl lg:text-[26px] font-extrabold text-slate-900 mb-3 group-hover:text-[#EC3237] transition-colors duration-300">
                            <?php echo htmlspecialchars($room['room_name']); ?>
                        </h3>
                        
                        <p class="text-slate-500 text-[15px] leading-relaxed mb-6 flex-grow border-b border-slate-100 pb-6">
                            <?php echo htmlspecialchars($room['short_desc']); ?>
                        </p>

                        <!-- Highlights (Amenities) -->
                        <div class="flex flex-wrap gap-2 mb-6">
                            <?php foreach($cardAmenities as $amenity): ?>
                                <?php if(!empty($amenity)): ?>
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 bg-slate-100 px-3 py-1.5 rounded-lg">
                                        <?php echo htmlspecialchars($amenity); ?>
                                    </span>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>

                        <!-- Footer Action -->
                        <div class="flex items-center justify-between pt-2 mt-auto">
                            <span class="text-sm font-bold text-[#EC3237] group-hover:tracking-wide transition-all duration-300">
                                View Room Details
                            </span>
                            <div class="w-10 h-10 rounded-full bg-red-50 flex items-center justify-center group-hover:bg-[#EC3237] transition-colors duration-300">
                                <i class="fa-solid fa-arrow-right text-[#EC3237] group-hover:text-white transition-colors duration-300 -rotate-45 group-hover:rotate-0"></i>
                            </div>
                        </div>

                    </div>
                </div>
                <?php endforeach; ?>

            </div>
            
            <?php if(empty($rooms)): ?>
                <div class="flex justify-center mt-10">
                    <p class="text-slate-400 font-medium text-lg">No rooms currently available.</p>
                </div>
            <?php endif; ?>

        </div>
    </section>


    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ 
            once: true,
            offset: 50,
            easing: 'ease-out-cubic'
        });
    </script>
</body>
</html>