<?php
// privacy-policy.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Privacy Policy | Hotel Madhuvan</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" href="Assets/icon.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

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
        
        /* Strictly enforcing professional typography without italics */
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
    </style>
</head>
<body class="font-sans text-slate-800 antialiased flex flex-col min-h-screen bg-pattern">

    <?php include 'navbar.php'; ?>

    <!-- Minimal, Professional Header Area -->
    <section class="relative w-full pt-32 pb-12 flex items-center justify-center overflow-hidden">
        <div class="relative z-20 text-center max-w-3xl w-[90%] px-4" data-aos="fade-down" data-aos-duration="800">
            <div class="flex items-center justify-center gap-2 text-slate-500 text-[10px] md:text-xs font-bold mb-4 tracking-[0.2em] uppercase">
                <a href="index.php" class="hover:text-hotel-red transition-colors">Home</a>
                <span class="w-1 h-1 rounded-full bg-hotel-red"></span>
                <span class="text-hotel-red">Legal</span>
            </div>
            
            <h1 class="font-serif font-extrabold text-slate-900 leading-tight mb-4 text-2xl md:text-3xl">
                Privacy Policy
            </h1>
            
            <p class="text-slate-500 text-[13px] md:text-[14px] font-medium max-w-xl mx-auto leading-relaxed">
                We value your trust. This document outlines how Hotel Madhuvan handles your personal information with the utmost security and professional care.
            </p>
        </div>
    </section>

    <!-- Main Content Area with Clean SaaS-Like Layout -->
    <section class="flex-grow max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-10 pb-20 w-full relative z-30">
        <div class="bg-white/90 backdrop-blur-md rounded-[2rem] shadow-premium border border-slate-100 p-6 md:p-10 lg:p-12" data-aos="fade-up" data-aos-duration="1000">
            
            <!-- Last Updated Badge -->
            <div class="flex items-center gap-2 mb-8 border-b border-slate-100 pb-6">
                <div class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 border border-slate-100">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>
                <div>
                    <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest">Effective Date</span>
                    <span class="text-[13px] font-bold text-slate-800">July 2026</span>
                </div>
            </div>

            <!-- Content Grid -->
            <div class="space-y-10">
                
                <!-- Section 1 -->
                <div class="flex flex-col md:flex-row gap-4 md:gap-8">
                    <div class="md:w-1/4 shrink-0">
                        <div class="flex items-center gap-3 md:block">
                            <div class="w-10 h-10 md:w-12 md:h-12 rounded-xl bg-red-50 text-hotel-red flex items-center justify-center mb-0 md:mb-4 border border-red-100">
                                <i class="fa-solid fa-database"></i>
                            </div>
                            <h2 class="font-serif font-bold text-lg text-slate-900">1. Data Collection</h2>
                        </div>
                    </div>
                    <div class="md:w-3/4">
                        <p class="text-[13px] md:text-[14px] text-slate-600 font-medium leading-relaxed mb-4">
                            We collect specific personal information required to facilitate your reservation and provide a premium hospitality experience. This includes, but is not limited to:
                        </p>
                        <ul class="space-y-2 text-[13px] md:text-[14px] text-slate-600 font-medium border-l-2 border-hotel-red/20 pl-4">
                            <li class="flex items-center gap-2"><i class="fa-solid fa-circle text-[6px] text-hotel-red"></i> Full Name and Contact Details (Email, Phone Number, Address)</li>
                            <li class="flex items-center gap-2"><i class="fa-solid fa-circle text-[6px] text-hotel-red"></i> Payment and Billing Information</li>
                            <li class="flex items-center gap-2"><i class="fa-solid fa-circle text-[6px] text-hotel-red"></i> Check-in/Check-out Dates and Stay Preferences</li>
                            <li class="flex items-center gap-2"><i class="fa-solid fa-circle text-[6px] text-hotel-red"></i> Identification documents required by local authorities</li>
                        </ul>
                    </div>
                </div>

                <!-- Section 2 -->
                <div class="flex flex-col md:flex-row gap-4 md:gap-8">
                    <div class="md:w-1/4 shrink-0">
                        <div class="flex items-center gap-3 md:block">
                            <div class="w-10 h-10 md:w-12 md:h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-0 md:mb-4 border border-emerald-100">
                                <i class="fa-solid fa-gears"></i>
                            </div>
                            <h2 class="font-serif font-bold text-lg text-slate-900">2. Usage of Data</h2>
                        </div>
                    </div>
                    <div class="md:w-3/4">
                        <p class="text-[13px] md:text-[14px] text-slate-600 font-medium leading-relaxed mb-4">
                            The collected information is utilized strictly for professional operational purposes. We do not sell or rent your personal information to third parties. We use your data to:
                        </p>
                        <ul class="space-y-2 text-[13px] md:text-[14px] text-slate-600 font-medium border-l-2 border-emerald-500/20 pl-4">
                            <li class="flex items-center gap-2"><i class="fa-solid fa-circle text-[6px] text-emerald-500"></i> Process room reservations and payments securely.</li>
                            <li class="flex items-center gap-2"><i class="fa-solid fa-circle text-[6px] text-emerald-500"></i> Send booking confirmations, updates, and modifications.</li>
                            <li class="flex items-center gap-2"><i class="fa-solid fa-circle text-[6px] text-emerald-500"></i> Enhance customer service and respond to inquiries.</li>
                            <li class="flex items-center gap-2"><i class="fa-solid fa-circle text-[6px] text-emerald-500"></i> Comply with legal obligations and government regulations.</li>
                        </ul>
                    </div>
                </div>

                <!-- Section 3 -->
                <div class="flex flex-col md:flex-row gap-4 md:gap-8">
                    <div class="md:w-1/4 shrink-0">
                        <div class="flex items-center gap-3 md:block">
                            <div class="w-10 h-10 md:w-12 md:h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center mb-0 md:mb-4 border border-blue-100">
                                <i class="fa-solid fa-shield-halved"></i>
                            </div>
                            <h2 class="font-serif font-bold text-lg text-slate-900">3. Data Security</h2>
                        </div>
                    </div>
                    <div class="md:w-3/4">
                        <p class="text-[13px] md:text-[14px] text-slate-600 font-medium leading-relaxed mb-4">
                            Hotel Madhuvan employs industry-standard security protocols to protect your personal information. Our digital infrastructure uses secure socket layer technology (SSL) to ensure all financial transactions and personal details are encrypted and maintained in a secure environment. Access to personal data is restricted strictly to authorized personnel only.
                        </p>
                    </div>
                </div>

                <!-- Section 4 -->
                <div class="flex flex-col md:flex-row gap-4 md:gap-8">
                    <div class="md:w-1/4 shrink-0">
                        <div class="flex items-center gap-3 md:block">
                            <div class="w-10 h-10 md:w-12 md:h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center mb-0 md:mb-4 border border-amber-100">
                                <i class="fa-solid fa-cookie-bite"></i>
                            </div>
                            <h2 class="font-serif font-bold text-lg text-slate-900">4. Cookies Policy</h2>
                        </div>
                    </div>
                    <div class="md:w-3/4">
                        <p class="text-[13px] md:text-[14px] text-slate-600 font-medium leading-relaxed">
                            Our platform utilizes cookies to enhance user experience and analyze website traffic. Cookies are small data files stored on your device. These cookies do not contain personal identification data and are primarily used to remember your browsing preferences and facilitate a seamless booking process. You may configure your browser settings to decline cookies, though this may limit some functionalities of our platform.
                        </p>
                    </div>
                </div>

                <!-- Section 5 -->
                <div class="flex flex-col md:flex-row gap-4 md:gap-8">
                    <div class="md:w-1/4 shrink-0">
                        <div class="flex items-center gap-3 md:block">
                            <div class="w-10 h-10 md:w-12 md:h-12 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center mb-0 md:mb-4 border border-slate-200">
                                <i class="fa-solid fa-headset"></i>
                            </div>
                            <h2 class="font-serif font-bold text-lg text-slate-900">5. Contact Us</h2>
                        </div>
                    </div>
                    <div class="md:w-3/4">
                        <p class="text-[13px] md:text-[14px] text-slate-600 font-medium leading-relaxed mb-4">
                            If you have any questions or require further clarification regarding our Privacy Policy or data handling practices, please connect with our administrative team.
                        </p>
                        
                        <div class="bg-slate-50 p-4 md:p-5 rounded-xl border border-slate-200 inline-block">
                            <div class="space-y-2 text-[13px] font-bold text-slate-700">
                                <div class="flex items-center gap-3">
                                    <i class="fa-solid fa-location-dot text-hotel-red w-4"></i> 
                                    <span>NH-2, Govindpur, Dhanbad, Jharkhand</span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <i class="fa-solid fa-envelope text-hotel-red w-4"></i> 
                                    <a href="mailto:info@hotelmadhuvan.com" class="hover:text-hotel-red transition-colors">info@hotelmadhuvan.com</a>
                                </div>
                                <div class="flex items-center gap-3">
                                    <i class="fa-solid fa-phone text-hotel-red w-4"></i> 
                                    <a href="tel:+918873009933" class="hover:text-hotel-red transition-colors">+91 88730 09933</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            
            <div class="mt-12 pt-6 border-t border-slate-100 text-center">
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest">
                    Hotel Madhuvan &copy; <?php echo date('Y'); ?>. All Rights Reserved.
                </p>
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
                easing: 'ease-out-cubic'
            });
        });
    </script>
</body>
</html>