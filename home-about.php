<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Hotel Madhuvan</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'hotel-red': '#EC3237',
                        'hotel-dark-red': '#D32B31',
                        'hotel-bg': '#E6E6E6',
                        'hotel-dark': '#1A1A1A'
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
            background-color: #E6E6E6;
            margin: 0;
            padding: 0;
            overflow-x: clip !important; /* Changed from hidden to clip so it doesn't break your sticky navbar */
        }
        * { font-style: normal !important; }

        /* Custom Animated Dotted Background */
        .bg-pattern-dots {
            background-image: radial-gradient(#EC3237 1.5px, transparent 1.5px);
            background-size: 24px 24px;
        }
        
        @keyframes pan-dots {
            0% { background-position: 0px 0px; }
            100% { background-position: 24px 24px; }
        }
        
        .animate-dots {
            animation: pan-dots 4s linear infinite;
        }
    </style>
</head>
<body class="font-sans text-hotel-dark antialiased">

    <section id="about-hotel-madhuvan" class="relative w-full min-h-[80vh] py-8 lg:py-10 bg-white flex items-center overflow-hidden">
        
        <div class="absolute inset-0 bg-pattern-dots animate-dots opacity-[0.12] z-0 pointer-events-none"></div>

        <div class="absolute inset-0 bg-gradient-to-b from-white/40 via-transparent to-white/40 z-0 pointer-events-none"></div>

        <div class="absolute top-0 right-0 w-64 h-64 bg-hotel-red opacity-5 rounded-full blur-3xl transform translate-x-1/2 -translate-y-1/2 z-0 pointer-events-none"></div>

        <div class="max-w-[1600px] mx-auto px-6 lg:px-10 w-full relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-20 items-center">
                
                <div class="relative w-full h-[400px] sm:h-[500px] lg:h-[600px] flex justify-center items-center" data-aos="fade-right" data-aos-duration="1000">
                    
                    <img src="Assets/home-about2.png" 
                         alt="Hotel Madhuvan Exterior" 
                         class="absolute top-4 left-0 w-[75%] h-[80%] object-cover rounded-2xl shadow-xl z-10">
                    
                    <img src="Assets/home-about.jpeg" 
                         alt="Hotel Madhuvan Premium Room" 
                         class="absolute bottom-4 right-0 w-[60%] h-[60%] object-cover rounded-2xl shadow-2xl z-20 border-8 border-white" 
                         data-aos="fade-up" data-aos-delay="300" data-aos-duration="1000">
                    
                    <div class="absolute top-10 right-4 lg:-right-6 bg-hotel-red text-white py-4 px-6 rounded-xl shadow-lg z-30 flex flex-col items-center justify-center transform rotate-3" data-aos="zoom-in" data-aos-delay="600">
                        <span class="font-serif font-extrabold text-3xl">Top</span>
                        <span class="font-sans font-bold text-sm tracking-wider uppercase">Hospitality</span>
                    </div>
                </div>

                <div class="flex flex-col gap-6 bg-white/80 backdrop-blur-sm p-4 rounded-xl" data-aos="fade-left" data-aos-duration="1000">
                    
                    <div class="flex items-center gap-3">
                        <span class="w-12 h-1 bg-hotel-red rounded-full"></span>
                        <h4 class="text-hotel-red font-sans font-bold tracking-widest uppercase text-sm">Discover Our World</h4>
                    </div>
                    
                    <h2 class="font-serif text-4xl lg:text-5xl font-extrabold text-hotel-dark leading-tight">
                        Welcome to <br> <span class="text-hotel-red">Hotel Madhuvan</span>
                    </h2>
                    
                    <p class="font-sans text-gray-600 text-[15px] sm:text-base leading-relaxed">
                        Situated in the heart of <strong class="text-hotel-dark">Govindpur, Dhanbad, Jharkhand</strong>, Hotel Madhuvan is your ultimate destination for luxury and comfort. We pride ourselves on delivering a seamless blend of modern elegance and traditional hospitality, making every stay an unforgettable experience.
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-6 gap-x-4 mt-2">
                        
                        <div class="flex items-start gap-4" data-aos="fade-up" data-aos-delay="100">
                            <div class="w-14 h-14 rounded-xl bg-red-50 flex items-center justify-center shrink-0 text-hotel-red shadow-sm border border-red-100 transition-transform duration-300 hover:scale-110">
                                <span class="fa-solid fa-bed text-2xl"></span>
                            </div>
                            <div>
                                <h5 class="font-sans font-bold text-hotel-dark text-lg mb-1">Premium Rooms</h5>
                                <p class="text-sm text-gray-500 leading-snug">Luxurious & cozy spaces designed for your utmost relaxation.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4" data-aos="fade-up" data-aos-delay="200">
                            <div class="w-14 h-14 rounded-xl bg-red-50 flex items-center justify-center shrink-0 text-hotel-red shadow-sm border border-red-100 transition-transform duration-300 hover:scale-110">
                                <span class="fa-solid fa-utensils text-2xl"></span>
                            </div>
                            <div>
                                <h5 class="font-sans font-bold text-hotel-dark text-lg mb-1">Fine Restaurant</h5>
                                <p class="text-sm text-gray-500 leading-snug">Savor multi-cuisine delights crafted by expert chefs.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4" data-aos="fade-up" data-aos-delay="300">
                            <div class="w-14 h-14 rounded-xl bg-red-50 flex items-center justify-center shrink-0 text-hotel-red shadow-sm border border-red-100 transition-transform duration-300 hover:scale-110">
                                <span class="fa-solid fa-champagne-glasses text-2xl"></span>
                            </div>
                            <div>
                                <h5 class="font-sans font-bold text-hotel-dark text-lg mb-1">Banquet Halls</h5>
                                <p class="text-sm text-gray-500 leading-snug">Elegant venues perfect for weddings and grand celebrations.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4" data-aos="fade-up" data-aos-delay="400">
                            <div class="w-14 h-14 rounded-xl bg-red-50 flex items-center justify-center shrink-0 text-hotel-red shadow-sm border border-red-100 transition-transform duration-300 hover:scale-110">
                                <span class="fa-solid fa-microphone-lines text-2xl"></span>
                            </div>
                            <div>
                                <h5 class="font-sans font-bold text-hotel-dark text-lg mb-1">Conference Hall</h5>
                                <p class="text-sm text-gray-500 leading-snug">Fully equipped modern spaces for your corporate meetings.</p>
                            </div>
                        </div>

                    </div>

                    <div class="mt-6 pt-4 border-t border-gray-100" data-aos="fade-up" data-aos-delay="500">
                        <a href="#" class="inline-flex items-center gap-2 bg-hotel-red text-white text-[15px] font-bold px-8 py-3.5 rounded shadow-md hover:bg-hotel-dark-red hover:shadow-lg transition-all duration-300 group">
                            Explore More About Us 
                            <span class="fa-solid fa-arrow-right transform group-hover:translate-x-1 transition-transform"></span>
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            AOS.init({
                once: true, // Animation happens only once while scrolling down
                offset: 50, // Offset (in px) from the original trigger point
                easing: 'ease-in-out-cubic', // Smooth easing
            });
        });
    </script>
</body>
</html>