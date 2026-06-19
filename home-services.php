<?php
// Include Database
require_once 'config/db.php'; // Ensure path is correct relative to frontend

// Fetch Services (Changed to ASC so ID 1 shows first)
$fetchQuery = "SELECT * FROM hotel_services ORDER BY id ASC";
$result = mysqli_query($conn, $fetchQuery);
$services = [];
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $services[] = $row;
    }
}

// Helper function to trim description to 10 words
function trimWords($text, $limit = 10) {
    $words = explode(' ', trim($text));
    if (count($words) > $limit) {
        return implode(' ', array_slice($words, 0, $limit)) . '...';
    }
    return $text;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Services</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    
    <style>
        body { 
            background-color: #E6E6E6; 
            font-family: 'Montserrat', sans-serif; 
            overflow-x: hidden !important; 
        }
        * { font-style: normal !important; }

        /* Stylish Animated Dotted Background */
        .bg-dots {
            background-image: radial-gradient(rgba(236, 50, 55, 0.15) 2px, transparent 2px);
            background-size: 30px 30px;
        }
        
        @keyframes panDots {
            0% { background-position: 0px 0px; }
            100% { background-position: 30px 30px; }
        }
        
        .animate-dots {
            animation: panDots 4s linear infinite;
        }
    </style>
</head>
<body class="antialiased text-gray-900">

    <section class="relative w-full py-20 bg-white overflow-hidden">
        
        <!-- Animated Dotted Background -->
        <div class="absolute inset-0 bg-dots animate-dots z-0 pointer-events-none"></div>
        
        <!-- Gradient Overlay to make the dots blend smoothly -->
        <div class="absolute inset-0 bg-gradient-to-b from-white/40 via-transparent to-white/90 z-0 pointer-events-none"></div>

        <!-- Decorative Red Glow -->
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-[#EC3237] opacity-5 rounded-full blur-[100px] pointer-events-none -translate-y-1/2 translate-x-1/3 z-0"></div>

        <div class="max-w-[1600px] mx-auto px-6 lg:px-10 relative z-10">
            
            <!-- Section Header -->
            <div class="text-center max-w-3xl mx-auto mb-16" data-aos="fade-up">
                <div class="flex items-center justify-center gap-3 mb-4">
                    <span class="w-12 h-1 bg-[#EC3237] rounded-full"></span>
                    <h4 class="text-[#EC3237] font-bold tracking-widest uppercase text-sm">Experience Luxury</h4>
                    <span class="w-12 h-1 bg-[#EC3237] rounded-full"></span>
                </div>
                <h2 class="font-serif text-4xl lg:text-5xl font-extrabold text-gray-900 leading-tight">
                    Our <span class="text-[#EC3237]">Services</span>
                </h2>
                <p class="text-gray-600 mt-4 leading-relaxed font-medium">Discover a world of comfort, elegance, and top-tier hospitality designed specifically to make your stay unforgettable.</p>
            </div>

            <!-- Services Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 lg:gap-10">
                
                <?php foreach($services as $index => $srv): 
                    $images = json_decode($srv['images'], true);
                    $img1 = !empty($images[0]) ? $images[0] : 'https://placehold.co/800x600?text=No+Image';
                    $img2 = !empty($images[1]) ? $images[1] : $img1; // Fallback to img1 if no 2nd image exists
                ?>
                <!-- Service Card -->
                <div class="group cursor-pointer bg-white/80 backdrop-blur-sm rounded-3xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500 border border-gray-100 flex flex-col h-full" 
                     data-aos="fade-up" 
                     data-aos-delay="<?php echo ($index % 3) * 150; ?>"
                     onclick="window.location.href='service_details.php?id=<?php echo $srv['id']; ?>'">
                    
                    <!-- Image Container with Hover Animation -->
                    <div class="relative w-full h-64 sm:h-72 overflow-hidden bg-gray-100">
                        
                        <!-- Default Image (Fades out on hover) -->
                        <img src="<?php echo htmlspecialchars($img1); ?>" 
                             alt="<?php echo htmlspecialchars($srv['service_name']); ?>" 
                             class="absolute inset-0 w-full h-full object-cover transition-opacity duration-700 ease-in-out group-hover:opacity-0 z-10">
                        
                        <!-- Hover Image (Scales down slightly to reveal itself) -->
                        <img src="<?php echo htmlspecialchars($img2); ?>" 
                             alt="<?php echo htmlspecialchars($srv['service_name']); ?> Alternate" 
                             class="absolute inset-0 w-full h-full object-cover transform scale-110 transition-transform duration-700 ease-in-out group-hover:scale-100 z-0">
                        
                        <!-- Price Badge -->
                        <div class="absolute top-4 left-4 z-20 bg-black/60 backdrop-blur-md text-white text-xs font-bold px-4 py-2 rounded-xl shadow-md border border-white/10">
                            Starts at <?php echo htmlspecialchars($srv['price_start']); ?>
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="p-6 sm:p-8 flex flex-col flex-grow relative bg-transparent z-20">
                        
                        <h3 class="font-serif text-2xl font-bold text-gray-900 mb-3 group-hover:text-[#EC3237] transition-colors duration-300">
                            <?php echo htmlspecialchars($srv['service_name']); ?>
                        </h3>
                        
                        <p class="text-gray-500 text-[15px] leading-relaxed mb-6 flex-grow">
                            <?php echo htmlspecialchars(trimWords($srv['short_desc'], 10)); ?>
                        </p>

                        <!-- Footer / CTA -->
                        <div class="flex items-center justify-between border-t border-gray-100 pt-5 mt-auto">
                            <!-- Premium word removed here as requested -->
                            <span class="text-sm font-bold text-gray-400 group-hover:text-gray-900 transition-colors flex items-center gap-2">
                                View Details
                            </span>
                            <div class="w-10 h-10 rounded-full bg-gray-50 flex items-center justify-center group-hover:bg-[#EC3237] transition-colors duration-300 shadow-sm border border-gray-100 group-hover:border-[#EC3237]">
                                <i class="fa-solid fa-arrow-right text-gray-400 group-hover:text-white transition-colors duration-300 -rotate-45 group-hover:rotate-0"></i>
                            </div>
                        </div>

                    </div>
                </div>
                <?php endforeach; ?>

            </div>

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