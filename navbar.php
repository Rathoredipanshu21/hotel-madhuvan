<?php
$current_page = basename($_SERVER['PHP_SELF']);
// Removes .php for easy comparison, allowing it to match your hrefs
$page_name = str_replace('.php', '', $current_page);
if ($page_name == '' || $page_name == 'index') {
    $page_name = 'index';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    
    <meta name="theme-color" content="#EC3237">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    
    <title>Hotel Madhuvan | Premium Stay & Events</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'navbar-hotel-madhuvan-red': '#EC3237',
                        'navbar-hotel-madhuvan-dark-red': '#D32B31',
                        'navbar-hotel-madhuvan-bg': '#E6E6E6',
                        'navbar-hotel-madhuvan-dark': '#1A1A1A'
                    },
                    fontFamily: {
                        sans: ['Montserrat', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                    }
                }
            }
        }
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* Strict Typography & Layout Enforcement */
        html, body {
            background-color: #E6E6E6;
            margin: 0;
            padding: 0;
            width: 100%;
            -webkit-tap-highlight-color: transparent;
        }

        /* Strict enforcement against italics globally */
        * {
            font-style: normal !important;
        }

        /* Active Navigation Link Styling */
        .navbar-hotel-madhuvan-nav-active {
            color: #EC3237 !important;
            border-bottom: 2px solid #EC3237;
            padding-bottom: 4px;
        }
    </style>
</head>
<body class="font-sans text-navbar-hotel-madhuvan-dark antialiased">

    <header id="navbar-hotel-madhuvan-header-wrapper" class="w-full flex flex-col relative z-[998]">
        
        <div id="navbar-hotel-madhuvan-mobile-statusbar" class="block lg:hidden w-full bg-navbar-hotel-madhuvan-red" style="padding-top: env(safe-area-inset-top);"></div>

        <div id="navbar-hotel-madhuvan-topbar-container" class="hidden lg:flex bg-navbar-hotel-madhuvan-red text-white py-2 w-full relative z-[998]">
            <div class="max-w-[1600px] mx-auto px-6 lg:px-10 w-full flex justify-between items-center text-[13px] font-semibold tracking-wide">
                
                <div id="navbar-hotel-madhuvan-topbar-contact" class="flex items-center gap-8">
                    <a href="tel:+918873009933" class="hover:text-gray-200 transition duration-300 flex items-center gap-2.5">
                        <span class="fa-solid fa-phone text-sm"></span> +91 8873009933
                    </a>
                    <a href="mailto:hotelmadhuvan678@gmail.com" class="hover:text-gray-200 transition duration-300 flex items-center gap-2.5">
                        <span class="fa-solid fa-envelope text-sm"></span> hotelmadhuvan678@gmail.com
                    </a>
                </div>

                <div id="navbar-hotel-madhuvan-topbar-socials" class="flex items-center gap-6">
                    <span class="flex items-center gap-2.5">
                        <span class="fa-solid fa-location-dot text-sm"></span> GT road, Govindpur, Dhanbad, Jharkhand
                    </span>
                    <div class="flex items-center gap-5 border-l border-white/50 pl-6">
                        <a href="https://www.facebook.com/hotelmadhuvan.dhn" class="hover:text-gray-200 transition duration-300 text-sm"><span class="fa-brands fa-facebook-f"></span></a>
                        <a href="https://www.instagram.com/hotelmadhuvan.dhn/" class="hover:text-gray-200 transition duration-300 text-sm"><span class="fa-brands fa-instagram"></span></a>
                        <a href="#" class="hover:text-gray-200 transition duration-300 text-sm"><span class="fa-brands fa-twitter"></span></a>
                    </div>
                </div>

            </div>
        </div>

        <div id="navbar-hotel-madhuvan-nav-placeholder" class="w-full" style="height: 0px; display: none;"></div>

        <nav id="navbar-hotel-madhuvan-main-navbar" class="w-full transition-all duration-300 bg-white shadow-md relative z-[9999]">
            <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10">
                <div class="flex justify-between items-center h-16 lg:h-20">
                    
                    <div id="navbar-hotel-madhuvan-logo-container" class="flex items-center shrink-0 gap-2 sm:gap-4 overflow-hidden">
                        <a href="index" class="flex-shrink-0">
                            <img src="Assets/logo.png" alt="Hotel Madhuvan Logo" id="navbar-hotel-madhuvan-brand-logo" class="h-9 sm:h-10 lg:h-12 w-auto object-contain">
                        </a>
                        <div class="flex items-center">
                            <a href="index" class="font-serif font-extrabold text-lg sm:text-xl lg:text-2xl tracking-widest uppercase leading-none whitespace-nowrap">
                                <span class="text-navbar-hotel-madhuvan-dark">Hotel</span> <span class="text-navbar-hotel-madhuvan-red">Madhuvan</span>
                            </a>
                        </div>
                    </div>

                    <div id="navbar-hotel-madhuvan-desktop-menu" class="hidden lg:flex space-x-6 xl:space-x-8 items-center">
                        <a href="index" class="<?php echo ($page_name == 'index') ? 'navbar-hotel-madhuvan-nav-active' : 'text-navbar-hotel-madhuvan-dark hover:text-navbar-hotel-madhuvan-red'; ?> text-[15px] font-bold transition duration-300">Home</a>
                        <a href="about" class="<?php echo ($page_name == 'about') ? 'navbar-hotel-madhuvan-nav-active' : 'text-navbar-hotel-madhuvan-dark hover:text-navbar-hotel-madhuvan-red'; ?> text-[15px] font-bold transition duration-300">About</a>
                        <a href="services" class="<?php echo ($page_name == 'services') ? 'navbar-hotel-madhuvan-nav-active' : 'text-navbar-hotel-madhuvan-dark hover:text-navbar-hotel-madhuvan-red'; ?> text-[15px] font-bold transition duration-300">Services</a>
                        <a href="rooms" class="<?php echo ($page_name == 'rooms') ? 'navbar-hotel-madhuvan-nav-active' : 'text-navbar-hotel-madhuvan-dark hover:text-navbar-hotel-madhuvan-red'; ?> text-[15px] font-bold transition duration-300">Rooms</a>
                        <a href="gallery" class="<?php echo ($page_name == 'gallery') ? 'navbar-hotel-madhuvan-nav-active' : 'text-navbar-hotel-madhuvan-dark hover:text-navbar-hotel-madhuvan-red'; ?> text-[15px] font-bold transition duration-300">Gallery</a>
                        <a href="contact" class="<?php echo ($page_name == 'contact') ? 'navbar-hotel-madhuvan-nav-active' : 'text-navbar-hotel-madhuvan-dark hover:text-navbar-hotel-madhuvan-red'; ?> text-[15px] font-bold transition duration-300">Contact</a>
                    </div>

                    <div id="navbar-hotel-madhuvan-buttons-container" class="hidden lg:flex items-center gap-3 pl-4">
                        <a href="contact" class="bg-navbar-hotel-madhuvan-red text-white text-[14px] font-bold px-5 py-2.5 rounded shadow-sm hover:bg-navbar-hotel-madhuvan-dark-red hover:shadow-md transition duration-300">Enquire Now</a>
                        <a href="#" onclick="openBookingModal(event)" class="bg-navbar-hotel-madhuvan-red text-white text-[14px] font-bold px-5 py-2.5 rounded shadow-sm hover:bg-navbar-hotel-madhuvan-dark-red hover:shadow-md transition duration-300">Book Now</a>
                    </div>

                    <div class="lg:hidden flex items-center shrink-0">
                        <button id="navbar-hotel-madhuvan-mobile-menu-btn" class="text-navbar-hotel-madhuvan-dark hover:text-navbar-hotel-madhuvan-red focus:outline-none p-1.5 transition duration-300 relative z-[1000]">
                            <span id="navbar-hotel-madhuvan-menu-icon" class="fa-solid fa-bars text-2xl"></span>
                        </button>
                    </div>

                </div>
            </div>

            <div id="navbar-hotel-madhuvan-mobile-dropdown" class="hidden lg:hidden w-full bg-white border-t border-gray-100 shadow-xl absolute top-full left-0 z-[998]">
                <div class="px-4 pt-2 pb-6 space-y-1.5 bg-white">
                    <a href="index" class="block px-4 py-3 rounded-md text-[15px] font-bold transition duration-300 <?php echo ($page_name == 'index') ? 'text-navbar-hotel-madhuvan-red bg-red-50 border-l-4 border-navbar-hotel-madhuvan-red' : 'text-navbar-hotel-madhuvan-dark hover:text-navbar-hotel-madhuvan-red hover:bg-gray-50'; ?>">Home</a>
                    <a href="about" class="block px-4 py-3 rounded-md text-[15px] font-bold transition duration-300 <?php echo ($page_name == 'about') ? 'text-navbar-hotel-madhuvan-red bg-red-50 border-l-4 border-navbar-hotel-madhuvan-red' : 'text-navbar-hotel-madhuvan-dark hover:text-navbar-hotel-madhuvan-red hover:bg-gray-50'; ?>">About</a>
                    <a href="services" class="block px-4 py-3 rounded-md text-[15px] font-bold transition duration-300 <?php echo ($page_name == 'services') ? 'text-navbar-hotel-madhuvan-red bg-red-50 border-l-4 border-navbar-hotel-madhuvan-red' : 'text-navbar-hotel-madhuvan-dark hover:text-navbar-hotel-madhuvan-red hover:bg-gray-50'; ?>">Services</a>
                    <a href="rooms" class="block px-4 py-3 rounded-md text-[15px] font-bold transition duration-300 <?php echo ($page_name == 'rooms') ? 'text-navbar-hotel-madhuvan-red bg-red-50 border-l-4 border-navbar-hotel-madhuvan-red' : 'text-navbar-hotel-madhuvan-dark hover:text-navbar-hotel-madhuvan-red hover:bg-gray-50'; ?>">Rooms</a>
                    <a href="gallery" class="block px-4 py-3 rounded-md text-[15px] font-bold transition duration-300 <?php echo ($page_name == 'gallery') ? 'text-navbar-hotel-madhuvan-red bg-red-50 border-l-4 border-navbar-hotel-madhuvan-red' : 'text-navbar-hotel-madhuvan-dark hover:text-navbar-hotel-madhuvan-red hover:bg-gray-50'; ?>">Gallery</a>
                    <a href="contact" class="block px-4 py-3 rounded-md text-[15px] font-bold transition duration-300 <?php echo ($page_name == 'contact') ? 'text-navbar-hotel-madhuvan-red bg-red-50 border-l-4 border-navbar-hotel-madhuvan-red' : 'text-navbar-hotel-madhuvan-dark hover:text-navbar-hotel-madhuvan-red hover:bg-gray-50'; ?>">Contact</a>

                    <div class="mt-4 pt-4 border-t border-gray-100 flex flex-col gap-3">
                        <a href="contact" class="block w-full text-center bg-navbar-hotel-madhuvan-red text-white text-[15px] font-bold px-5 py-3.5 rounded shadow hover:bg-navbar-hotel-madhuvan-dark-red transition duration-300">Enquire Now</a>
                        <a href="#" onclick="openBookingModal(event)" class="block w-full text-center bg-navbar-hotel-madhuvan-red text-white text-[15px] font-bold px-5 py-3.5 rounded shadow hover:bg-navbar-hotel-madhuvan-dark-red transition duration-300">Book Now</a>
                    </div>
                </div>
            </div>
        </nav>

    </header>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            
            // Hamburger Menu Logic
            const mobileBtn = document.getElementById('navbar-hotel-madhuvan-mobile-menu-btn');
            const mobileDropdown = document.getElementById('navbar-hotel-madhuvan-mobile-dropdown');
            const menuIcon = document.getElementById('navbar-hotel-madhuvan-menu-icon');

            mobileBtn.addEventListener('click', () => {
                mobileDropdown.classList.toggle('hidden');
                
                if(mobileDropdown.classList.contains('hidden')){
                    menuIcon.classList.remove('fa-xmark');
                    menuIcon.classList.add('fa-bars');
                } else {
                    menuIcon.classList.remove('fa-bars');
                    menuIcon.classList.add('fa-xmark');
                }
            });

            // Bulletproof Sticky Navbar Logic bypassing CSS limitations
            const topbar = document.getElementById('navbar-hotel-madhuvan-topbar-container');
            const navbar = document.getElementById('navbar-hotel-madhuvan-main-navbar');
            const placeholder = document.getElementById('navbar-hotel-madhuvan-nav-placeholder');
            const mobileStatusBar = document.getElementById('navbar-hotel-madhuvan-mobile-statusbar');

            function handleScroll() {
                // Calculate the height of the elements that should scroll out of view
                let offsetHeight = 0;
                
                if (topbar && getComputedStyle(topbar).display !== 'none') {
                    offsetHeight += topbar.offsetHeight;
                }
                if (mobileStatusBar && getComputedStyle(mobileStatusBar).display !== 'none') {
                    offsetHeight += mobileStatusBar.offsetHeight;
                }

                if (window.scrollY > offsetHeight) {
                    // Turn on Fixed Positioning
                    navbar.style.position = 'fixed';
                    navbar.style.top = '0';
                    navbar.style.left = '0';
                    
                    // Display placeholder so the Hero section doesn't jump up abruptly
                    placeholder.style.display = 'block';
                    placeholder.style.height = navbar.offsetHeight + 'px';
                } else {
                    // Reset to original positioning
                    navbar.style.position = 'relative';
                    navbar.style.top = 'auto';
                    navbar.style.left = 'auto';
                    
                    // Hide placeholder
                    placeholder.style.display = 'none';
                    placeholder.style.height = '0px';
                }
            }

            // Listen for scroll and resize events
            window.addEventListener('scroll', handleScroll);
            window.addEventListener('resize', handleScroll);
        });
    </script>
    
    <?php include_once 'booking.php'; ?>
    
</body>
</html>