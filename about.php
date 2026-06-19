<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | Hotel Madhuvan</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" href="Assets/icon.png" type="image/x-icon">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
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
            overflow-x: clip !important;
            -webkit-tap-highlight-color: transparent;
        }
        * { font-style: normal !important; }

        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #EC3237; border-radius: 4px; }

        .bg-pattern-subtle {
            background-image: radial-gradient(rgba(236, 50, 55, 0.05) 2px, transparent 2px);
            background-size: 30px 30px;
        }
    </style>
</head>
<body class="font-sans text-slate-800 antialiased flex flex-col min-h-screen">

    <!-- Navbar Included -->
    <?php include 'navbar.php'; ?>
<?php include 'CTA.php'; ?>
    <!-- 80vh Stylish Hero Section -->
    <section class="relative w-full h-[80vh] min-h-[500px] flex items-center justify-center overflow-hidden">
        
        <!-- High-Quality Background Image -->
        <div class="absolute inset-0 w-full h-full z-0">
            <img src="Assets/aboutbc.png" alt="Hotel Madhuvan Exterior" class="w-full h-full object-cover transform scale-100 transition-transform duration-[20s] ease-out hover:scale-110">
        </div>
        
        <!-- Premium Gradient Overlay -->
        <div class="absolute inset-0 bg-gradient-to-b from-[#0F172A]/90 via-[#0F172A]/60 to-[#0F172A]/95 z-10"></div>

        <div class="relative z-20 text-center max-w-4xl w-[90%] px-4 mt-16" data-aos="fade-up" data-aos-duration="1000">
            
            <!-- Breadcrumbs -->
            <div class="flex items-center justify-center gap-3 text-white/80 text-[10px] md:text-xs font-bold mb-6 tracking-[0.2em] uppercase">
                <a href="index.php" class="hover:text-hotel-red transition-colors">Home</a>
                <span class="w-1 h-1 rounded-full bg-hotel-red"></span>
                <span class="text-hotel-red">About Us</span>
            </div>
            
            <h1 class="font-serif text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-extrabold text-white leading-tight mb-6 drop-shadow-2xl">
                The Heritage of <br><span class="text-hotel-red">True Hospitality</span>
            </h1>
            
            <p class="text-white/90 text-[14px] md:text-lg font-medium max-w-2xl mx-auto leading-relaxed drop-shadow">
                Discover a seamless blend of modern elegance, premium comforts, and unparalleled service in the heart of Dhanbad. 
            </p>
            
            <div class="mt-8 flex justify-center gap-4">
                <a href="#our-story" class="w-12 h-12 rounded-full border-2 border-white/30 text-white flex items-center justify-center hover:bg-hotel-red hover:border-hotel-red transition-all duration-300 animate-bounce">
                    <i class="fa-solid fa-arrow-down"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Our Story / About Section -->
    <section id="our-story" class="relative py-20 lg:py-32 bg-white overflow-hidden">
        <div class="absolute right-0 top-0 w-1/3 h-full bg-slate-50 rounded-l-[5rem] -z-10 hidden lg:block"></div>
        
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                
                <!-- Collage Images -->
                <div class="relative h-[500px] sm:h-[600px] w-full" data-aos="fade-right">
                    <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=800&q=80" alt="Luxury Hotel" class="absolute top-0 left-0 w-3/4 h-[75%] object-cover rounded-[2rem] shadow-2xl z-10 border-8 border-white">
                    <img src="assets/lobby.webp" alt="Hotel Interior" class="absolute bottom-0 right-0 w-2/3 h-[60%] object-cover rounded-[2rem] shadow-2xl z-20 border-8 border-white transform hover:scale-105 transition-transform duration-500">
                    
                    <div class="absolute top-1/2 -left-6 bg-hotel-red text-white p-6 rounded-2xl shadow-xl z-30 transform -translate-y-1/2 rotate-[-5deg]" data-aos="zoom-in" data-aos-delay="300">
                        <p class="font-serif text-3xl font-extrabold">100%</p>
                        <p class="text-[10px] uppercase tracking-widest font-bold">Guest Satisfaction</p>
                    </div>
                </div>

                <!-- Text Content -->
                <div class="space-y-8" data-aos="fade-left">
                    <div class="flex items-center gap-3">
                        <span class="w-12 h-1 bg-hotel-red rounded-full"></span>
                        <h4 class="text-hotel-red font-sans font-bold tracking-widest uppercase text-[11px] md:text-xs">Who We Are</h4>
                    </div>
                    
                    <h2 class="font-serif text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 leading-tight">
                        A Masterpiece of Comfort & <span class="text-hotel-red">Elegance</span>
                    </h2>
                    
                    <p class="text-slate-600 text-[14px] md:text-[16px] leading-relaxed font-medium">
                        Situated strategically close to the airport and the railway station in Govindpur, Dhanbad, Hotel Madhuvan stands as a beacon of world-class hospitality. We offer a highly secure, meticulously clean, and family-friendly environment designed to cater to both leisure and business travelers.
                    </p>
                    <p class="text-slate-600 text-[14px] md:text-[16px] leading-relaxed font-medium">
                        From our brilliantly appointed Standard and Deluxe rooms to our exquisite Annapurna pure veg restaurant, every corner of our property is crafted to make your stay effortless. Our highly cooperative staff and ample premium amenities guarantee an experience that exceeds all expectations.
                    </p>

                    <div class="grid grid-cols-2 gap-6 pt-4">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full bg-red-50 flex items-center justify-center text-hotel-red text-xl shrink-0"><i class="fa-solid fa-location-dot"></i></div>
                            <p class="font-bold text-slate-800 text-sm">Prime City Location</p>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full bg-red-50 flex items-center justify-center text-hotel-red text-xl shrink-0"><i class="fa-solid fa-car-side"></i></div>
                            <p class="font-bold text-slate-800 text-sm">Free Secure Parking</p>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full bg-red-50 flex items-center justify-center text-hotel-red text-xl shrink-0"><i class="fa-solid fa-wifi"></i></div>
                            <p class="font-bold text-slate-800 text-sm">High-Speed Wi-Fi</p>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full bg-red-50 flex items-center justify-center text-hotel-red text-xl shrink-0"><i class="fa-solid fa-shield-halved"></i></div>
                            <p class="font-bold text-slate-800 text-sm">24/7 Security</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Mission, Vision, Scope (Dark Premium Section) -->
    <section class="py-20 lg:py-28 bg-slate-900 text-white relative overflow-hidden">
        <div class="absolute inset-0 bg-pattern-subtle opacity-10"></div>
        <div class="absolute top-0 right-0 w-96 h-96 bg-hotel-red rounded-full opacity-20 blur-[120px] pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-blue-500 rounded-full opacity-10 blur-[120px] pointer-events-none"></div>

        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10 relative z-10">
            
            <div class="text-center max-w-2xl mx-auto mb-16" data-aos="zoom-in">
                <h2 class="font-serif text-3xl md:text-4xl font-extrabold mb-4">Our Driving Philosophy</h2>
                <p class="text-slate-400 font-medium text-sm md:text-base">The principles that make Hotel Madhuvan the most preferred destination.</p>
                <div class="w-16 h-1 bg-hotel-red mx-auto mt-6 rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                <!-- Mission -->
                <div class="bg-white/5 backdrop-blur-md p-8 md:p-10 rounded-[2rem] border border-white/10 hover:border-hotel-red/50 transition-colors duration-300 group" data-aos="fade-up" data-aos-delay="0">
                    <div class="w-16 h-16 rounded-2xl bg-hotel-red flex items-center justify-center text-white text-2xl mb-6 shadow-lg shadow-red-500/40 group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-bullseye"></i>
                    </div>
                    <h3 class="font-serif text-2xl font-bold mb-4">Our Mission</h3>
                    <p class="text-slate-300 text-[14px] leading-relaxed font-medium">
                        To consistently deliver unparalleled comfort, unmatched hygiene, and personalized services to every guest. We aim to create a secure, welcoming "home away from home" that transforms every visit into a cherished memory.
                    </p>
                </div>

                <!-- Vision -->
                <div class="bg-white/5 backdrop-blur-md p-8 md:p-10 rounded-[2rem] border border-white/10 hover:border-hotel-red/50 transition-colors duration-300 group" data-aos="fade-up" data-aos-delay="150">
                    <div class="w-16 h-16 rounded-2xl bg-hotel-red flex items-center justify-center text-white text-2xl mb-6 shadow-lg shadow-red-500/40 group-hover:scale-110 transition-transform">
                        <i class="fa-regular fa-eye"></i>
                    </div>
                    <h3 class="font-serif text-2xl font-bold mb-4">Our Vision</h3>
                    <p class="text-slate-300 text-[14px] leading-relaxed font-medium">
                        To be globally recognized as the benchmark of premium hospitality in Jharkhand. We envision leading the industry through sustainable practices, continuous innovation, and setting the highest standards for guest satisfaction.
                    </p>
                </div>

                <!-- Scope -->
                <div class="bg-white/5 backdrop-blur-md p-8 md:p-10 rounded-[2rem] border border-white/10 hover:border-hotel-red/50 transition-colors duration-300 group" data-aos="fade-up" data-aos-delay="300">
                    <div class="w-16 h-16 rounded-2xl bg-hotel-red flex items-center justify-center text-white text-2xl mb-6 shadow-lg shadow-red-500/40 group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-globe"></i>
                    </div>
                    <h3 class="font-serif text-2xl font-bold mb-4">Our Scope</h3>
                    <p class="text-slate-300 text-[14px] leading-relaxed font-medium">
                        Catering to diverse needs—from opulent luxury suites for families to fully equipped corporate conference halls for professionals. Our scope covers comprehensive hospitality, fine dining, and grand event management.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- Extravagant Services Section -->
    <section class="py-20 lg:py-32 bg-slate-50">
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10">
            
            <div class="text-center max-w-3xl mx-auto mb-16" data-aos="fade-up">
                <h2 class="font-serif text-3xl md:text-4xl lg:text-5xl font-extrabold text-slate-900 mb-4">World-Class Facilities</h2>
                <p class="text-slate-500 font-medium text-sm md:text-base">We go beyond just accommodation. Discover spaces designed for ultimate leisure, grand celebrations, and highly productive business setups.</p>
            </div>

            <!-- Service Alternating Grid -->
            <div class="space-y-12 lg:space-y-20">
                
                <!-- Service 1: Swimming Pool -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center bg-white p-6 md:p-8 rounded-[3rem] shadow-xl shadow-slate-200/50 border border-slate-100" data-aos="fade-up">
                    <div class="h-64 md:h-96 rounded-[2rem] overflow-hidden">
                        <img src="Assets/pool.jpg" alt="Swimming Pool" class="w-full h-full object-cover transform hover:scale-110 transition-transform duration-700">
                    </div>
                    <div class="lg:pl-8 space-y-4">
                        <div class="w-12 h-12 rounded-full bg-blue-50 text-blue-500 flex items-center justify-center text-xl mb-2"><i class="fa-solid fa-water-ladder"></i></div>
                        <h3 class="font-serif text-3xl font-extrabold text-slate-900">Crystal Clear Swimming Pool</h3>
                        <p class="text-slate-600 leading-relaxed font-medium">Dive into sheer relaxation. Our pristine, temperature-controlled swimming pool provides the perfect escape after a long day. Surrounded by a beautiful lounging deck, it is ideal for family fun or a peaceful evening swim.</p>
                    </div>
                </div>

                <!-- Service 2: Banquet Hall (Reversed) -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center bg-white p-6 md:p-8 rounded-[3rem] shadow-xl shadow-slate-200/50 border border-slate-100" data-aos="fade-up">
                    <div class="order-2 lg:order-1 lg:pr-8 space-y-4">
                        <div class="w-12 h-12 rounded-full bg-amber-50 text-amber-500 flex items-center justify-center text-xl mb-2"><i class="fa-solid fa-champagne-glasses"></i></div>
                        <h3 class="font-serif text-3xl font-extrabold text-slate-900">Grand Banquet Halls</h3>
                        <p class="text-slate-600 leading-relaxed font-medium">Celebrate your grandest moments with us. Our expansive, elegantly designed banquet halls are perfectly suited for weddings, large-scale event hosting, and majestic receptions. Backed by our expert catering and management teams.</p>
                    </div>
                    <div class="order-1 lg:order-2 h-64 md:h-96 rounded-[2rem] overflow-hidden">
                        <img src="Assets/banquet.jpeg" alt="Banquet Hall" class="w-full h-full object-cover transform hover:scale-110 transition-transform duration-700">
                    </div>
                </div>

                <!-- Service 3: Terrace Party -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center bg-white p-6 md:p-8 rounded-[3rem] shadow-xl shadow-slate-200/50 border border-slate-100" data-aos="fade-up">
                    <div class="h-64 md:h-96 rounded-[2rem] overflow-hidden">
                        <img src="Assets/ter6.jpeg" alt="Terrace Party" class="w-full h-full object-cover transform hover:scale-110 transition-transform duration-700">
                    </div>
                    <div class="lg:pl-8 space-y-4">
                        <div class="w-12 h-12 rounded-full bg-purple-50 text-purple-500 flex items-center justify-center text-xl mb-2"><i class="fa-solid fa-moon"></i></div>
                        <h3 class="font-serif text-3xl font-extrabold text-slate-900">Open Terrace for Private Parties</h3>
                        <p class="text-slate-600 leading-relaxed font-medium">Experience the magic of the night sky. Our beautifully illuminated open terrace provides an enchanting setting for private parties, romantic dinners, and exclusive social gatherings with breathtaking views.</p>
                    </div>
                </div>

                <!-- Service 4: Conference Hall (Reversed) -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center bg-white p-6 md:p-8 rounded-[3rem] shadow-xl shadow-slate-200/50 border border-slate-100" data-aos="fade-up">
                    <div class="order-2 lg:order-1 lg:pr-8 space-y-4">
                        <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-700 flex items-center justify-center text-xl mb-2"><i class="fa-solid fa-briefcase"></i></div>
                        <h3 class="font-serif text-3xl font-extrabold text-slate-900">Corporate Conference Rooms</h3>
                        <p class="text-slate-600 leading-relaxed font-medium">Empower your business. Our fully equipped meeting and conference rooms feature high-speed internet, premium audio-visual media technology, and a professional environment ideal for highly productive corporate summits.</p>
                    </div>
                    <div class="order-1 lg:order-2 h-64 md:h-96 rounded-[2rem] overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1505373877841-8d25f7d46678?auto=format&fit=crop&w=1000&q=80" alt="Conference Hall" class="w-full h-full object-cover transform hover:scale-110 transition-transform duration-700">
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Food & Dining Review Highlight -->
    <section class="py-20 bg-hotel-red relative overflow-hidden">
        <div class="absolute inset-0 bg-pattern-subtle opacity-20"></div>
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                <div class="lg:col-span-5 text-white" data-aos="fade-right">
                    <h4 class="font-bold tracking-[0.2em] uppercase text-xs mb-4 text-red-200">Culinary Excellence</h4>
                    <h2 class="font-serif text-4xl lg:text-5xl font-extrabold mb-6 leading-tight">Annapurna <br>Fine Dining</h2>
                    <ul class="space-y-4 mb-8 font-medium">
                        <li class="flex items-center gap-3"><i class="fa-solid fa-leaf text-green-300 text-xl"></i> Pure Vegetarian & Paneer Specialties</li>
                        <li class="flex items-center gap-3"><i class="fa-solid fa-utensils text-red-200 text-xl"></i> North Indian, South Indian, Chinese, Continental</li>
                        <li class="flex items-center gap-3"><i class="fa-solid fa-wallet text-yellow-300 text-xl"></i> Average Meal Cost: Highly Affordable (₹500)</li>
                        <li class="flex items-center gap-3"><i class="fa-solid fa-clock text-blue-200 text-xl"></i> 7:30 AM to 11:00 PM</li>
                    </ul>
                </div>

                <div class="lg:col-span-7 bg-white p-8 md:p-12 rounded-[3rem] shadow-2xl" data-aos="fade-left">
                    <div class="flex flex-col sm:flex-row justify-between sm:items-center mb-6 gap-4">
                        <h3 class="font-serif text-2xl font-bold text-slate-900">What Our Guests Say</h3>
                        <div class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-xl font-extrabold flex items-center gap-2">
                            <i class="fa-solid fa-star"></i> 3.8 / 5 Food Rating
                        </div>
                    </div>
                    <i class="fa-solid fa-quote-left text-4xl text-hotel-red/20 mb-4"></i>
                    <p class="text-slate-600 italic text-lg leading-relaxed font-medium mb-6">
                        "Guests rave about the excellent food quality and variety, highlighting dishes that are both tasty and satisfying. Many mention the cleanliness and hygiene of food preparation, with staff being prompt and cooperative. A highly positive dining experience appreciating the great value for money."
                    </p>
                    <div class="flex items-center gap-4 border-t border-slate-100 pt-6">
                        <div class="w-12 h-12 rounded-full bg-slate-200 flex items-center justify-center text-slate-500 font-bold"><i class="fa-solid fa-user"></i></div>
                        <div>
                            <p class="font-bold text-slate-800">Verified Diners</p>
                            <p class="text-xs text-slate-500">Collected from genuine guest reviews</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Amenities Highlight Grid -->
    <section class="py-20 lg:py-28 bg-white">
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10">
            
            <div class="text-center max-w-3xl mx-auto mb-16" data-aos="fade-up">
                <div class="inline-flex items-center gap-2 bg-emerald-50 text-emerald-600 px-4 py-1.5 rounded-full font-bold text-xs uppercase tracking-wider mb-4 border border-emerald-100">
                    <i class="fa-solid fa-star text-emerald-500"></i> Amenities Rated 4.0 by Guests
                </div>
                <h2 class="font-serif text-3xl md:text-4xl font-extrabold text-slate-900 mb-4">Everything You Need. Always.</h2>
                <p class="text-slate-500 font-medium text-sm md:text-base">Guests consistently praise our ample amenities, exceptionally clean rooms, cooperative staff, and top-tier security making it ideal for families and professionals alike.</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4 md:gap-6" data-aos="fade-up" data-aos-delay="200">
                
                <div class="bg-slate-50 p-6 rounded-2xl text-center hover:bg-red-50 hover:shadow-md transition-all group border border-slate-100">
                    <i class="fa-solid fa-wifi text-3xl text-slate-400 group-hover:text-hotel-red transition-colors mb-3"></i>
                    <p class="font-bold text-slate-800 text-sm">Free Wi-Fi</p>
                </div>
                
                <div class="bg-slate-50 p-6 rounded-2xl text-center hover:bg-red-50 hover:shadow-md transition-all group border border-slate-100">
                    <i class="fa-solid fa-bolt text-3xl text-slate-400 group-hover:text-hotel-red transition-colors mb-3"></i>
                    <p class="font-bold text-slate-800 text-sm">Power Backup</p>
                </div>
                
                <div class="bg-slate-50 p-6 rounded-2xl text-center hover:bg-red-50 hover:shadow-md transition-all group border border-slate-100">
                    <i class="fa-solid fa-elevator text-3xl text-slate-400 group-hover:text-hotel-red transition-colors mb-3"></i>
                    <p class="font-bold text-slate-800 text-sm">Elevator/Lift</p>
                </div>
                
                <div class="bg-slate-50 p-6 rounded-2xl text-center hover:bg-red-50 hover:shadow-md transition-all group border border-slate-100">
                    <i class="fa-solid fa-shield-halved text-3xl text-slate-400 group-hover:text-hotel-red transition-colors mb-3"></i>
                    <p class="font-bold text-slate-800 text-sm">CCTV & Security</p>
                </div>
                
                <div class="bg-slate-50 p-6 rounded-2xl text-center hover:bg-red-50 hover:shadow-md transition-all group border border-slate-100">
                    <i class="fa-solid fa-broom text-3xl text-slate-400 group-hover:text-hotel-red transition-colors mb-3"></i>
                    <p class="font-bold text-slate-800 text-sm">Housekeeping</p>
                </div>
                
                <div class="bg-slate-50 p-6 rounded-2xl text-center hover:bg-red-50 hover:shadow-md transition-all group border border-slate-100">
                    <i class="fa-solid fa-user-doctor text-3xl text-slate-400 group-hover:text-hotel-red transition-colors mb-3"></i>
                    <p class="font-bold text-slate-800 text-sm">Doctor on Call</p>
                </div>
                
                <div class="bg-slate-50 p-6 rounded-2xl text-center hover:bg-red-50 hover:shadow-md transition-all group border border-slate-100">
                    <i class="fa-solid fa-car text-3xl text-slate-400 group-hover:text-hotel-red transition-colors mb-3"></i>
                    <p class="font-bold text-slate-800 text-sm">Pickup / Drop</p>
                </div>

                <div class="bg-slate-50 p-6 rounded-2xl text-center hover:bg-red-50 hover:shadow-md transition-all group border border-slate-100">
                    <i class="fa-solid fa-language text-3xl text-slate-400 group-hover:text-hotel-red transition-colors mb-3"></i>
                    <p class="font-bold text-slate-800 text-sm">Multilingual Staff</p>
                </div>

                <div class="bg-slate-50 p-6 rounded-2xl text-center hover:bg-red-50 hover:shadow-md transition-all group border border-slate-100">
                    <i class="fa-solid fa-shop text-3xl text-slate-400 group-hover:text-hotel-red transition-colors mb-3"></i>
                    <p class="font-bold text-slate-800 text-sm">In-house Shopping</p>
                </div>

                <div class="bg-slate-50 p-6 rounded-2xl text-center hover:bg-red-50 hover:shadow-md transition-all group border border-slate-100">
                    <i class="fa-solid fa-suitcase-rolling text-3xl text-slate-400 group-hover:text-hotel-red transition-colors mb-3"></i>
                    <p class="font-bold text-slate-800 text-sm">Luggage Assistance</p>
                </div>

                <div class="bg-slate-50 p-6 rounded-2xl text-center hover:bg-red-50 hover:shadow-md transition-all group border border-slate-100 col-span-2 sm:col-span-1 lg:col-span-2 flex items-center justify-center flex-col">
                    <i class="fa-solid fa-plus text-3xl text-hotel-red mb-3"></i>
                    <p class="font-bold text-slate-800 text-sm">And Much More...</p>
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