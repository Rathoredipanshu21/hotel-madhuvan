<?php
// Include Database
require_once 'config/db.php';

// Fetch the specific service based on ID
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    
    $query = "SELECT `id`, `service_name`, `short_desc`, `details`, `key_specialities`, `price_start`, `images`, `created_at` FROM `hotel_services` WHERE `id` = '$id'";
    $result = mysqli_query($conn, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $service = mysqli_fetch_assoc($result);
        
        // Decode images JSON array
        $images = json_decode($service['images'], true);
        $mainImage = !empty($images[0]) ? $images[0] : 'https://placehold.co/1920x1080?text=Image+Not+Available';
        
        // Prepare key specialities into an array
        $specialities = array_map('trim', explode(',', $service['key_specialities']));
    } else {
        header("Location: index.php");
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($service['service_name']); ?> | Hotel Madhuvan</title>
    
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
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'hotel-red': '#EC3237',
                        'hotel-dark-red': '#D32B31',
                        'hotel-bg': '#F8FAFC', /* Ultra-clean soft background */
                        'hotel-dark': '#0F172A'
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
        /* Strict Typography & Layout Enforcement */
        body {
            background-color: #F8FAFC;
            margin: 0;
            padding: 0;
            overflow-x: clip !important; /* Preserves sticky behavior */
            -webkit-tap-highlight-color: transparent;
        }
        * { font-style: normal !important; }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #EC3237; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #D32B31; }

        /* Subtle Background Pattern for the page body */
        .bg-pattern {
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23cbd5e1' fill-opacity='0.15'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
    </style>
</head>
<body class="font-sans text-slate-800 antialiased flex flex-col min-h-screen bg-pattern">

    <!-- Navbar Included -->
    <?php include 'navbar.php'; ?>

    <!-- Ultra-Premium Hero Section -->
    <section class="relative w-full h-[65vh] min-h-[500px] flex items-center justify-center overflow-hidden">
        
        <!-- Slow Zooming Background Image -->
        <div class="absolute inset-0 w-full h-full">
            <img src="<?php echo htmlspecialchars($mainImage); ?>" alt="<?php echo htmlspecialchars($service['service_name']); ?>" class="w-full h-full object-cover transform scale-100 transition-transform duration-[15s] ease-out hover:scale-110">
        </div>

        <!-- Sophisticated Gradient Overlays -->
        <div class="absolute inset-0 bg-gradient-to-b from-hotel-dark/80 via-hotel-dark/40 to-hotel-dark/90 z-10"></div>

        <!-- Glassmorphism Hero Content Box -->
        <div class="relative z-20 text-center max-w-4xl w-[90%] md:w-full px-6 py-10 md:py-14 rounded-3xl backdrop-blur-md bg-white/10 border border-white/20 shadow-2xl -mt-16" data-aos="zoom-in" data-aos-duration="1000">
            
            <!-- Breadcrumbs -->
            <div class="flex items-center justify-center gap-3 text-white/80 text-[11px] sm:text-xs font-bold mb-6 tracking-[0.2em] uppercase">
                <a href="index.php" class="hover:text-hotel-red transition-colors">Home</a>
                <span class="w-1 h-1 rounded-full bg-hotel-red"></span>
                <span class="text-hotel-red">Services</span>
            </div>
            
            <!-- Main Heading -->
            <h1 class="font-serif text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white leading-tight mb-6 drop-shadow-md">
                <?php echo htmlspecialchars($service['service_name']); ?>
            </h1>
            
            <!-- Subheading / Short Desc -->
            <p class="text-white/90 text-sm sm:text-base lg:text-lg font-medium max-w-2xl mx-auto leading-relaxed drop-shadow">
                <?php echo htmlspecialchars($service['short_desc']); ?>
            </p>
        </div>
    </section>

    <!-- Main Content Section (Overlapping the Hero) -->
    <section class="flex-grow max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10 pb-20 w-full relative z-30 -mt-24 lg:-mt-32">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 lg:gap-12">
            
            <!-- Left Column: Details & Images -->
            <div class="lg:col-span-2 space-y-10">
                
                <!-- Service Description Card -->
                <div class="bg-white p-8 lg:p-12 rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100" data-aos="fade-up">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-12 h-12 rounded-full bg-red-50 flex items-center justify-center">
                            <i class="fa-solid fa-book-open text-hotel-red text-xl"></i>
                        </div>
                        <h2 class="font-serif text-3xl font-bold text-hotel-dark">Service Details</h2>
                    </div>
                    <div class="prose max-w-none text-slate-600 leading-loose text-[16px] lg:text-[17px]">
                        <p><?php echo nl2br(htmlspecialchars($service['details'])); ?></p>
                    </div>
                </div>

                <!-- Key Specialities Grid -->
                <div data-aos="fade-up">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-12 h-12 rounded-full bg-red-50 flex items-center justify-center">
                            <i class="fa-solid fa-star text-hotel-red text-xl"></i>
                        </div>
                        <h3 class="font-serif text-2xl font-bold text-hotel-dark">Highlights & Specialities</h3>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <?php foreach($specialities as $index => $spec): ?>
                            <?php if(!empty($spec)): ?>
                            <div class="group flex items-start gap-4 bg-white p-5 rounded-2xl shadow-sm border border-slate-100 hover:shadow-lg hover:border-red-100 transition-all duration-300">
                                <div class="w-10 h-10 shrink-0 rounded-xl bg-slate-50 group-hover:bg-hotel-red flex items-center justify-center text-slate-400 group-hover:text-white transition-colors duration-300 mt-0.5">
                                    <i class="fa-solid fa-check"></i>
                                </div>
                                <span class="font-semibold text-slate-700 pt-2"><?php echo htmlspecialchars($spec); ?></span>
                            </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Image Gallery -->
                <?php if(!empty($images) && count($images) > 1): ?>
                <div data-aos="fade-up">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-12 h-12 rounded-full bg-red-50 flex items-center justify-center">
                            <i class="fa-solid fa-images text-hotel-red text-xl"></i>
                        </div>
                        <h3 class="font-serif text-2xl font-bold text-hotel-dark">Visual Gallery</h3>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <?php foreach($images as $index => $img): ?>
                            <div class="relative w-full h-72 rounded-3xl overflow-hidden group shadow-md border border-slate-100">
                                <img src="<?php echo htmlspecialchars($img); ?>" alt="Gallery Image" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700 ease-in-out">
                                <div class="absolute inset-0 bg-gradient-to-t from-hotel-dark/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                <div class="absolute bottom-4 right-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300 transform translate-y-4 group-hover:translate-y-0">
                                    <div class="w-10 h-10 bg-white/30 backdrop-blur-md rounded-full flex items-center justify-center text-white">
                                        <i class="fa-solid fa-expand"></i>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

            </div>

            <!-- Right Column: Sidebar (Sticky Booking Card) -->
            <div class="lg:col-span-1">
                <!-- Using top-32 so it doesn't collide with the sticky navbar when scrolling -->
                <div class="sticky top-32 bg-white rounded-3xl shadow-2xl shadow-slate-200/60 border border-slate-100 overflow-hidden" data-aos="fade-up" data-aos-delay="200">
                    
                    <!-- Card Header -->
                    <div class="bg-slate-900 p-8 text-center relative overflow-hidden">
                        <!-- Abstract glowing orb effect -->
                        <div class="absolute -top-10 -right-10 w-32 h-32 bg-hotel-red rounded-full opacity-20 blur-2xl"></div>
                        <h4 class="text-white font-sans font-bold text-[13px] tracking-[0.2em] uppercase relative z-10 opacity-80 mb-2">Reserve Now</h4>
                        <h2 class="text-white font-serif text-2xl font-bold relative z-10">Secure Your Booking</h2>
                    </div>

                    <!-- Card Body -->
                    <div class="p-8">
                        <div class="mb-8 p-6 bg-slate-50 rounded-2xl border border-slate-100 text-center">
                            <p class="text-[13px] text-slate-500 font-bold uppercase tracking-wider mb-2">Price Starts From</p>
                            <div class="text-4xl font-serif font-extrabold text-hotel-red">
                                <?php echo htmlspecialchars($service['price_start']); ?>
                            </div>
                        </div>

                        <ul class="space-y-5 mb-8">
                            <li class="flex items-center gap-4 text-slate-600 font-medium">
                                <div class="w-8 h-8 rounded-full bg-red-50 flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-headset text-hotel-red text-sm"></i>
                                </div>
                                24/7 Customer Support
                            </li>
                            <li class="flex items-center gap-4 text-slate-600 font-medium">
                                <div class="w-8 h-8 rounded-full bg-red-50 flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-shield-halved text-hotel-red text-sm"></i>
                                </div>
                                Secure & Verified Booking
                            </li>
                            <li class="flex items-center gap-4 text-slate-600 font-medium">
                                <div class="w-8 h-8 rounded-full bg-red-50 flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-star text-hotel-red text-sm"></i>
                                </div>
                                Premium Quality Guaranteed
                            </li>
                        </ul>

                        <!-- CTA Buttons -->
                        <div class="flex flex-col gap-4">
                            <a href="tel:+918873009933" class="group relative w-full flex justify-center py-4 px-4 border border-transparent text-[15px] font-bold rounded-2xl text-white bg-hotel-red hover:bg-hotel-dark-red focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-hotel-red shadow-lg shadow-red-500/30 transition-all duration-300 hover:-translate-y-0.5">
                                <span class="absolute left-0 inset-y-0 flex items-center pl-5">
                                    <i class="fa-solid fa-phone group-hover:scale-110 transition-transform"></i>
                                </span>
                                Book Now
                            </a>
                            <a href="mailto:hotelmadhuvan678@gmail.com" class="group relative w-full flex justify-center py-4 px-4 border border-slate-200 text-[15px] font-bold rounded-2xl text-slate-700 bg-white hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-200 transition-all duration-300 hover:-translate-y-0.5">
                                <span class="absolute left-0 inset-y-0 flex items-center pl-5">
                                    <i class="fa-solid fa-envelope text-slate-400 group-hover:text-hotel-red transition-colors"></i>
                                </span>
                                Send Enquiry
                            </a>
                        </div>
                    </div>
                    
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
                easing: 'ease-out-cubic'
            });
        });
    </script>
</body>
</html>