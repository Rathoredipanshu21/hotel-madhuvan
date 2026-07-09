<?php
// terms-and-conditions.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms & Conditions | Hotel Madhuvan</title>
    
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
                Terms & Conditions
            </h1>
            
            <p class="text-slate-500 text-[13px] md:text-[14px] font-medium max-w-xl mx-auto leading-relaxed">
                Please read these terms and conditions carefully. They govern your use of our services and your stay at Hotel Madhuvan.
            </p>
        </div>
    </section>

    <!-- Main Content Area with Clean SaaS-Like Layout -->
    <section class="flex-grow max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-10 pb-20 w-full relative z-30">
        <div class="bg-white/90 backdrop-blur-md rounded-[2rem] shadow-premium border border-slate-100 p-6 md:p-10 lg:p-12" data-aos="fade-up" data-aos-duration="1000">
            
            <!-- Last Updated Badge -->
            <div class="flex items-center gap-2 mb-8 border-b border-slate-100 pb-6">
                <div class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 border border-slate-100">
                    <i class="fa-solid fa-file-contract"></i>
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
                                <i class="fa-solid fa-bookmark"></i>
                            </div>
                            <h2 class="font-serif font-bold text-lg text-slate-900">1. Reservations & Payments</h2>
                        </div>
                    </div>
                    <div class="md:w-3/4">
                        <p class="text-[13px] md:text-[14px] text-slate-600 font-medium leading-relaxed mb-4">
                            By completing a booking, you agree to accept our professional hospitality standards and pricing structure:
                        </p>
                        <ul class="space-y-2 text-[13px] md:text-[14px] text-slate-600 font-medium border-l-2 border-hotel-red/20 pl-4">
                            <li class="flex items-center gap-2"><i class="fa-solid fa-circle text-[6px] text-hotel-red"></i> All displayed room rates are strictly exclusive of applicable GST.</li>
                            <li class="flex items-center gap-2"><i class="fa-solid fa-circle text-[6px] text-hotel-red"></i> Booking confirmation is subject to the realization of advance payment.</li>
                            <li class="flex items-center gap-2"><i class="fa-solid fa-circle text-[6px] text-hotel-red"></i> Valid government-issued photo ID is mandatory for all guests at the time of check-in.</li>
                        </ul>
                    </div>
                </div>

                <!-- Section 2 -->
                <div class="flex flex-col md:flex-row gap-4 md:gap-8">
                    <div class="md:w-1/4 shrink-0">
                        <div class="flex items-center gap-3 md:block">
                            <div class="w-10 h-10 md:w-12 md:h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center mb-0 md:mb-4 border border-blue-100">
                                <i class="fa-solid fa-clock"></i>
                            </div>
                            <h2 class="font-serif font-bold text-lg text-slate-900">2. Check-In & Check-Out</h2>
                        </div>
                    </div>
                    <div class="md:w-3/4">
                        <ul class="space-y-2 text-[13px] md:text-[14px] text-slate-600 font-medium border-l-2 border-blue-500/20 pl-4">
                            <li class="flex items-center gap-2"><i class="fa-solid fa-circle text-[6px] text-blue-500"></i> Standard Check-In time is 12:00 PM.</li>
                            <li class="flex items-center gap-2"><i class="fa-solid fa-circle text-[6px] text-blue-500"></i> Standard Check-Out time is 11:00 AM.</li>
                            <li class="flex items-center gap-2"><i class="fa-solid fa-circle text-[6px] text-blue-500"></i> We offer Express Check-in & Check-out facilities.</li>
                            <li class="flex items-center gap-2"><i class="fa-solid fa-circle text-[6px] text-blue-500"></i> Early check-in and late check-out are subject to availability and may incur additional charges.</li>
                        </ul>
                    </div>
                </div>

                <!-- Section 3 -->
                <div class="flex flex-col md:flex-row gap-4 md:gap-8">
                    <div class="md:w-1/4 shrink-0">
                        <div class="flex items-center gap-3 md:block">
                            <div class="w-10 h-10 md:w-12 md:h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center mb-0 md:mb-4 border border-amber-100">
                                <i class="fa-solid fa-circle-exclamation"></i>
                            </div>
                            <h2 class="font-serif font-bold text-lg text-slate-900">3. Important Information & Limitations</h2>
                        </div>
                    </div>
                    <div class="md:w-3/4">
                        <p class="text-[13px] md:text-[14px] text-slate-600 font-medium leading-relaxed mb-4">
                            To ensure transparency, guests must acknowledge the specific features and limitations of our facilities:
                        </p>
                        <ul class="space-y-2 text-[13px] md:text-[14px] text-slate-600 font-medium border-l-2 border-amber-500/20 pl-4">
                            <li class="flex items-center gap-2"><i class="fa-solid fa-xmark text-amber-500 text-[10px]"></i> Split Air-Conditioned Rooms do not feature climate control.</li>
                            <li class="flex items-center gap-2"><i class="fa-solid fa-xmark text-amber-500 text-[10px]"></i> A Gymnasium is not available on the property.</li>
                            <li class="flex items-center gap-2"><i class="fa-solid fa-xmark text-amber-500 text-[10px]"></i> Orthopedic Mattresses are not available.</li>
                        </ul>
                    </div>
                </div>

                <!-- Section 4 -->
                <div class="flex flex-col md:flex-row gap-4 md:gap-8">
                    <div class="md:w-1/4 shrink-0">
                        <div class="flex items-center gap-3 md:block">
                            <div class="w-10 h-10 md:w-12 md:h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-0 md:mb-4 border border-emerald-100">
                                <i class="fa-solid fa-person-swimming"></i>
                            </div>
                            <h2 class="font-serif font-bold text-lg text-slate-900">4. Facility Usage Rules</h2>
                        </div>
                    </div>
                    <div class="md:w-3/4">
                        <p class="text-[13px] md:text-[14px] text-slate-600 font-medium leading-relaxed mb-4">
                            Guests are expected to use hotel amenities responsibly:
                        </p>
                        <ul class="space-y-2 text-[13px] md:text-[14px] text-slate-600 font-medium border-l-2 border-emerald-500/20 pl-4">
                            <li class="flex items-center gap-2"><i class="fa-solid fa-circle text-[6px] text-emerald-500"></i> The Swimming Pool is strictly reserved only for private parties and pre-booked events. It is not available for general guest use.</li>
                            <li class="flex items-center gap-2"><i class="fa-solid fa-circle text-[6px] text-emerald-500"></i> We provide complimentary high-speed Wi-Fi, ample parking space, and a 24x7 front desk for assistance.</li>
                            <li class="flex items-center gap-2"><i class="fa-solid fa-circle text-[6px] text-emerald-500"></i> Damage to hotel property, including room furnishings or electronics, will result in penalty charges billed to the guest.</li>
                        </ul>
                    </div>
                </div>

                <!-- Section 5 -->
                <div class="flex flex-col md:flex-row gap-4 md:gap-8">
                    <div class="md:w-1/4 shrink-0">
                        <div class="flex items-center gap-3 md:block">
                            <div class="w-10 h-10 md:w-12 md:h-12 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center mb-0 md:mb-4 border border-slate-200">
                                <i class="fa-solid fa-address-book"></i>
                            </div>
                            <h2 class="font-serif font-bold text-lg text-slate-900">5. Contact Information</h2>
                        </div>
                    </div>
                    <div class="md:w-3/4">
                        <p class="text-[13px] md:text-[14px] text-slate-600 font-medium leading-relaxed mb-4">
                            For any disputes, modifications, or inquiries regarding your stay, please refer to the official contact channels below:
                        </p>
                        
                        <div class="bg-slate-50 p-4 md:p-5 rounded-xl border border-slate-200 inline-block w-full">
                            <div class="space-y-3 text-[13px] font-bold text-slate-700">
                                <div class="flex items-start gap-3">
                                    <i class="fa-solid fa-location-dot text-hotel-red w-4 mt-0.5"></i> 
                                    <div class="flex flex-col">
                                        <span>GT Road (NH-2), Govindpur, Dhanbad, Jharkhand – 828109.</span>
                                        <span class="text-slate-500 font-medium mt-1">Or: Shiv Sambhu Plaza, GT Road (NH-2), Govindpur, Dhanbad-828109, Jharkhand.</span>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3 pt-2 border-t border-slate-200">
                                    <i class="fa-solid fa-envelope text-hotel-red w-4"></i> 
                                    <div class="flex gap-4">
                                        <a href="mailto:hotelmadhuvan678@gmail.com" class="hover:text-hotel-red transition-colors">hotelmadhuvan678@gmail.com</a>
                                        <span class="text-slate-300">|</span>
                                        <a href="mailto:info@themadhuvan.com" class="hover:text-hotel-red transition-colors">info@themadhuvan.com</a>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3 pt-2 border-t border-slate-200">
                                    <i class="fa-solid fa-phone text-hotel-red w-4"></i> 
                                    <span>8873009933 / 8873009944</span>
                                </div>
                                <div class="flex items-center gap-3 pt-2 border-t border-slate-200">
                                    <i class="fa-solid fa-globe text-hotel-red w-4"></i> 
                                    <a href="http://www.themadhuvan.com" target="_blank" class="hover:text-hotel-red transition-colors">www.themadhuvan.com</a>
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