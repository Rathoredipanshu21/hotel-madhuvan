<?php
// Include Database
require_once 'config/db.php'; 

// Fetch Services (Ordered by ASC so ID 1 shows first)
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
    <title>Our Services | Hotel Madhuvan</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" href="Assets/icon.png" type="image/x-icon">
    <!-- AOS Animation CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- Fonts -->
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
            margin: 0;
            padding: 0;
            overflow-x: hidden !important; /* Enforced hidden overflow on X-axis */
            -webkit-tap-highlight-color: transparent;
        }
        * { font-style: normal !important; }

        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #EC3237; border-radius: 4px; }

        /* Stylish Animated Dotted Background */
        .bg-dots {
            background-image: radial-gradient(rgba(236, 50, 55, 0.10) 2px, transparent 2px);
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
<body class="font-sans text-slate-800 antialiased flex flex-col min-h-screen">

    <!-- Navbar Included -->
    <?php include 'navbar.php'; ?>
    <?php include 'CTA.php'; ?>
    <!-- 1. Beautiful Hero Section -->
    <section class="relative w-full h-[60vh] min-h-[450px] flex items-center justify-center overflow-hidden">
        
        <!-- Background Image -->
        <div class="absolute inset-0 w-full h-full z-0">
            <img src="Assets/lobby.webp" alt="Hotel Services Hero" class="w-full h-full object-cover transform scale-100 transition-transform duration-[20s] ease-out hover:scale-110">
        </div>
        
        <!-- Gradient Overlay -->
        <div class="absolute inset-0 bg-gradient-to-b from-[#0F172A]/90 via-[#0F172A]/70 to-[#0F172A]/95 z-10"></div>

        <div class="relative z-20 text-center max-w-4xl w-[90%] px-4 mt-16" data-aos="zoom-in" data-aos-duration="1000">
            
            <!-- Breadcrumbs -->
            <div class="flex items-center justify-center gap-3 text-white/80 text-[10px] md:text-xs font-bold mb-6 tracking-[0.2em] uppercase">
                <a href="index.php" class="hover:text-hotel-red transition-colors">Home</a>
                <span class="w-1 h-1 rounded-full bg-hotel-red"></span>
                <span class="text-hotel-red">Our Services</span>
            </div>
            
            <h1 class="font-serif text-4xl sm:text-5xl md:text-6xl font-extrabold text-white leading-tight mb-6 drop-shadow-2xl">
                Unparalleled <span class="text-hotel-red">Experiences</span>
            </h1>
            
            <p class="text-white/90 text-[14px] md:text-base font-medium max-w-2xl mx-auto leading-relaxed drop-shadow">
                Immerse yourself in a world of bespoke luxury. From exquisite dining to wellness retreats, explore the exceptional amenities crafted for your absolute comfort.
            </p>
        </div>
    </section>

    <!-- 2. Introduction to Services -->
    <section class="py-16 bg-white relative">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-10 text-center" data-aos="fade-up">
            <div class="w-16 h-16 rounded-full bg-red-50 flex items-center justify-center text-hotel-red text-2xl mx-auto mb-6 shadow-sm border border-red-100">
                <i class="fa-solid fa-bell-concierge"></i>
            </div>
            <h2 class="font-serif text-3xl md:text-4xl font-extrabold text-slate-900 mb-6">Elevating Your Stay to Perfection</h2>
            <p class="text-slate-600 font-medium leading-relaxed max-w-3xl mx-auto text-sm md:text-base">
                At Hotel Madhuvan, hospitality is not just a service—it's an art form. We are deeply committed to ensuring that every moment you spend with us is enriched by attentive care, sophisticated environments, and state-of-the-art facilities tailored to your every need.
            </p>
        </div>
    </section>

    <!-- 3. The Services Grid (Integrated logic from home-services.php) -->
    <section class="relative w-full pb-20 bg-slate-50 overflow-hidden">
        
        <!-- Animated Dotted Background -->
        <div class="absolute inset-0 bg-dots animate-dots z-0 pointer-events-none"></div>
        <div class="absolute inset-0 bg-gradient-to-b from-white via-transparent to-slate-50 z-0 pointer-events-none"></div>

        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10 relative z-10 pt-10">
            
            <!-- Grid Container -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 lg:gap-10">
                
                <?php foreach($services as $index => $srv): 
                    $images = json_decode($srv['images'], true);
                    $img1 = !empty($images[0]) ? $images[0] : 'https://placehold.co/800x600?text=No+Image';
                    $img2 = !empty($images[1]) ? $images[1] : $img1; // Fallback to img1 if no 2nd image exists
                ?>
                <!-- Service Card -->
                <div class="group cursor-pointer bg-white/90 backdrop-blur-md rounded-3xl overflow-hidden shadow-xl shadow-slate-200/50 hover:shadow-2xl hover:shadow-slate-300/60 transition-all duration-500 border border-white flex flex-col h-full transform hover:-translate-y-1" 
                     data-aos="fade-up" 
                     data-aos-delay="<?php echo ($index % 3) * 150; ?>"
                     onclick="window.location.href='service_details.php?id=<?php echo $srv['id']; ?>'">
                    
                    <!-- Image Container with Hover Animation -->
                    <div class="relative w-full h-64 sm:h-72 overflow-hidden bg-slate-100">
                        
                        <!-- Default Image -->
                        <img src="<?php echo htmlspecialchars($img1); ?>" 
                             alt="<?php echo htmlspecialchars($srv['service_name']); ?>" 
                             class="absolute inset-0 w-full h-full object-cover transition-opacity duration-700 ease-in-out group-hover:opacity-0 z-10">
                        
                        <!-- Hover Image -->
                        <img src="<?php echo htmlspecialchars($img2); ?>" 
                             alt="<?php echo htmlspecialchars($srv['service_name']); ?> Alternate" 
                             class="absolute inset-0 w-full h-full object-cover transform scale-110 transition-transform duration-700 ease-in-out group-hover:scale-100 z-0">
                        
                        <!-- Price Badge -->
                        <div class="absolute top-4 left-4 z-20 bg-slate-900/80 backdrop-blur-md text-white text-[11px] uppercase tracking-wider font-bold px-4 py-2 rounded-xl shadow-md border border-white/10">
                            Starts at <?php echo htmlspecialchars($srv['price_start']); ?>
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="p-6 sm:p-8 flex flex-col flex-grow relative z-20">
                        <h3 class="font-serif text-2xl font-bold text-slate-900 mb-3 group-hover:text-hotel-red transition-colors duration-300">
                            <?php echo htmlspecialchars($srv['service_name']); ?>
                        </h3>
                        
                        <p class="text-slate-500 text-[14px] leading-relaxed mb-6 flex-grow font-medium">
                            <?php echo htmlspecialchars(trimWords($srv['short_desc'], 15)); ?>
                        </p>

                        <!-- Footer / CTA -->
                        <div class="flex items-center justify-between border-t border-slate-100 pt-5 mt-auto">
                            <span class="text-[13px] font-bold text-slate-400 group-hover:text-slate-900 uppercase tracking-widest transition-colors flex items-center gap-2">
                                View Details
                            </span>
                            <div class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center group-hover:bg-hotel-red transition-colors duration-300 shadow-sm border border-slate-100 group-hover:border-hotel-red">
                                <i class="fa-solid fa-arrow-right text-slate-400 group-hover:text-white transition-colors duration-300 -rotate-45 group-hover:rotate-0"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>

            </div>

        </div>
    </section>

    <!-- 4. Conclusion / Service Highlights -->
    <section class="py-20 lg:py-28 bg-slate-900 text-white relative overflow-hidden">
        <!-- Ambient Glow -->
        <div class="absolute top-0 right-0 w-[400px] h-[400px] bg-hotel-red opacity-10 rounded-full blur-[100px] pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-hotel-red opacity-10 rounded-full blur-[100px] pointer-events-none"></div>

        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10 relative z-10">
            
            <div class="text-center max-w-2xl mx-auto mb-16" data-aos="zoom-in">
                <h2 class="font-serif text-3xl md:text-4xl font-extrabold mb-4">The Madhuvan Standard</h2>
                <p class="text-slate-400 font-medium text-sm md:text-base">Going above and beyond to ensure your comfort is our absolute priority.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                <!-- Highlight 1 -->
                <div class="bg-white/5 backdrop-blur-sm border border-white/10 p-8 rounded-3xl text-center hover:border-hotel-red/50 transition-colors duration-300" data-aos="fade-up" data-aos-delay="0">
                    <div class="w-16 h-16 rounded-2xl bg-hotel-red flex items-center justify-center text-white text-2xl mx-auto mb-6 shadow-lg shadow-red-500/30">
                        <i class="fa-solid fa-clock"></i>
                    </div>
                    <h3 class="font-serif text-xl font-bold mb-3">24/7 Availability</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">Our dedicated concierge and room service teams are available around the clock to cater to your requests instantly.</p>
                </div>

                <!-- Highlight 2 -->
                <div class="bg-white/5 backdrop-blur-sm border border-white/10 p-8 rounded-3xl text-center hover:border-hotel-red/50 transition-colors duration-300" data-aos="fade-up" data-aos-delay="150">
                    <div class="w-16 h-16 rounded-2xl bg-hotel-red flex items-center justify-center text-white text-2xl mx-auto mb-6 shadow-lg shadow-red-500/30">
                        <i class="fa-solid fa-users-gear"></i>
                    </div>
                    <h3 class="font-serif text-xl font-bold mb-3">Expert Staff</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">Highly trained, multilingual professionals who anticipate your needs and provide warm, personalized hospitality.</p>
                </div>

                <!-- Highlight 3 -->
                <div class="bg-white/5 backdrop-blur-sm border border-white/10 p-8 rounded-3xl text-center hover:border-hotel-red/50 transition-colors duration-300" data-aos="fade-up" data-aos-delay="300">
                    <div class="w-16 h-16 rounded-2xl bg-hotel-red flex items-center justify-center text-white text-2xl mx-auto mb-6 shadow-lg shadow-red-500/30">
                        <i class="fa-solid fa-gem"></i>
                    </div>
                    <h3 class="font-serif text-xl font-bold mb-3">Uncompromised Quality</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">From the finest linens to premium culinary ingredients, we maintain rigorous standards of excellence in every detail.</p>
                </div>

            </div>
        </div>
    </section>

    <!-- Footer Included -->
    <?php include 'footer.php'; ?>

    <!-- AOS Animation JS -->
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