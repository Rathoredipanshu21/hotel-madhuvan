<?php
// Include Database connection if needed for dynamic properties later
// require_once 'config/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Policies & Guidelines | Hotel Madhuvan</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- AOS Animation CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- Fonts -->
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
        body {
            background: linear-gradient(135deg, #F8FAFC 0%, #FFF5F5 50%, #F1F5F9 100%);
            margin: 0;
            padding: 0;
            overflow-x: clip !important;
            -webkit-tap-highlight-color: transparent;
        }
        /* Strict Typography Enforcement - No Italics Allowed */
        * { font-style: normal !important; }

        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #EC3237; border-radius: 4px; }

        /* Elegant Background Pattern Overlay */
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

    <!-- Navbar Included -->

    <!-- Stylish Hero Header Section -->
    <section class="relative w-full py-16 lg:py-24 bg-slate-900 text-white overflow-hidden rounded-b-[2.5rem] md:rounded-b-[4rem]">
        <div class="absolute -top-20 -left-20 w-64 h-64 bg-hotel-red rounded-full opacity-20 blur-[80px] pointer-events-none"></div>
        <div class="absolute bottom-0 right-0 w-80 h-80 bg-hotel-red rounded-full opacity-10 blur-[100px] pointer-events-none"></div>
        
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10 text-center relative z-10" data-aos="zoom-in">
            <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md px-4 py-1.5 rounded-full text-white text-[10px] md:text-xs font-bold uppercase tracking-widest mb-4 border border-white/10">
                <i class="fa-solid fa-shield-halved text-hotel-red"></i> Hotel Guidelines
            </div>
            <h1 class="font-serif text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-extrabold leading-tight mb-4">
                Rules & <span class="text-hotel-red">Regulations</span>
            </h1>
            <p class="text-slate-400 text-xs md:text-base font-medium max-w-2xl mx-auto leading-relaxed px-4">
                Please review our property rules to guarantee a safe, comfortable, and seamless stay experience at Hotel Madhuvan, Dhanbad.
            </p>
        </div>
    </section>

    <!-- Main Content Section -->
    <section class="flex-grow max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10 py-12 lg:py-16 w-full">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
            
            <!-- Card 1: Guest Profile Requirements -->
            <div class="bg-white rounded-3xl p-6 shadow-xl shadow-slate-200/40 border border-slate-100 flex flex-col justify-between" data-aos="fade-up">
                <div>
                    <div class="flex items-center gap-3 border-b border-slate-100 pb-4 mb-4">
                        <div class="w-10 h-10 rounded-xl bg-red-50 flex items-center justify-center text-hotel-red text-lg shrink-0">
                            <i class="fa-solid fa-user-gear"></i>
                        </div>
                        <h3 class="font-serif text-lg md:text-xl font-bold text-slate-900">Guest Profile</h3>
                    </div>
                    <ul class="space-y-3 text-[13px] md:text-sm text-slate-600 font-medium leading-relaxed">
                        <li class="flex items-start gap-2.5">
                            <i class="fa-solid fa-circle-chevron-right text-hotel-red mt-1 text-xs"></i>
                            <span>The primary guest planning check-in must be <strong>at least 18 years of age</strong>.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <i class="fa-solid fa-circle-chevron-right text-hotel-red mt-1 text-xs"></i>
                            <span>Groups consisting of <strong>only male guests</strong> are completely welcome and allowed at the property.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <i class="fa-solid fa-ban text-hotel-red mt-1 text-xs"></i>
                            <span><strong>Unmarried couples are not allowed</strong> inside standard bookings.</span>
                        </li>
                    </ul>
                </div>
                <div class="mt-5 bg-slate-50 border border-slate-200 p-3.5 rounded-xl flex items-center gap-2.5">
                    <i class="fa-solid fa-clock-rotate-left text-blue-500 shrink-0"></i>
                    <p class="text-[11px] md:text-xs text-slate-500 font-semibold">
                        <strong>Hourly Stay Exception:</strong> Unmarried couples are permitted exclusively inside designated hourly stay rooms.
                    </p>
                </div>
            </div>

            <!-- Card 2: Identity Proof Guidelines -->
            <div class="bg-white rounded-3xl p-6 shadow-xl shadow-slate-200/40 border border-slate-100 flex flex-col justify-between" data-aos="fade-up" data-aos-delay="100">
                <div>
                    <div class="flex items-center gap-3 border-b border-slate-100 pb-4 mb-4">
                        <div class="w-10 h-10 rounded-xl bg-red-50 flex items-center justify-center text-hotel-red text-lg shrink-0">
                            <i class="fa-solid fa-id-card"></i>
                        </div>
                        <h3 class="font-serif text-lg md:text-xl font-bold text-slate-900">ID Verification</h3>
                    </div>
                    <ul class="space-y-3 text-[13px] md:text-sm text-slate-600 font-medium leading-relaxed">
                        <li class="flex items-start gap-2.5">
                            <i class="fa-solid fa-square-check text-emerald-500 mt-1"></i>
                            <span>Valid original physical documents must be produced during registration.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <i class="fa-solid fa-square-check text-emerald-500 mt-1"></i>
                            <span><strong>Passport, Aadhaar Card, Driving License</strong>, and other Government-issued photo IDs are gladly accepted.</span>
                        </li>
                    </ul>
                </div>
                <div class="mt-5 bg-rose-50 border border-rose-100 p-3.5 rounded-xl flex items-center gap-2.5">
                    <i class="fa-solid fa-triangle-exclamation text-hotel-red shrink-0"></i>
                    <p class="text-[11px] md:text-xs text-hotel-red font-bold">
                        <strong>Important Restriction:</strong> Local identification profiles and local IDs are strictly not allowed.
                    </p>
                </div>
            </div>

            <!-- Card 3: Prohibitions & Restrictions -->
            <div class="bg-white rounded-3xl p-6 shadow-xl shadow-slate-200/40 border border-slate-100" data-aos="fade-up" data-aos-delay="200">
                <div class="flex items-center gap-3 border-b border-slate-100 pb-4 mb-4">
                    <div class="w-10 h-10 rounded-xl bg-red-50 flex items-center justify-center text-hotel-red text-lg shrink-0">
                        <i class="fa-solid fa-ban-smoking"></i>
                    </div>
                    <h3 class="font-serif text-lg md:text-xl font-bold text-slate-900">Strict Prohibitions</h3>
                </div>
                <ul class="space-y-4 text-[13px] md:text-sm text-slate-600 font-medium leading-relaxed">
                    <li class="flex items-center gap-3 bg-slate-50 p-2.5 rounded-xl border border-slate-100">
                        <div class="w-7 h-7 rounded-full bg-red-100 text-hotel-red flex items-center justify-center shrink-0 text-xs"><i class="fa-solid fa-smoking"></i></div>
                        <span><strong>Smoking is completely prohibited</strong> inside the hotel premises.</span>
                    </li>
                    <li class="flex items-center gap-3 bg-slate-50 p-2.5 rounded-xl border border-slate-100">
                        <div class="w-7 h-7 rounded-full bg-red-100 text-hotel-red flex items-center justify-center shrink-0 text-xs"><i class="fa-solid fa-wine-glass-empty"></i></div>
                        <span><strong>Alcohol consumption is not allowed</strong> within the property limits.</span>
                    </li>
                    <li class="flex items-center gap-3 bg-slate-50 p-2.5 rounded-xl border border-slate-100">
                        <div class="w-7 h-7 rounded-full bg-red-100 text-hotel-red flex items-center justify-center shrink-0 text-xs"><i class="fa-solid fa-paw"></i></div>
                        <span><strong>Pets are strictly not allowed</strong>. There are no pets residing at the hotel.</span>
                    </li>
                </ul>
            </div>

            <!-- Card 4: Child & Extra Bedding Policies -->
            <div class="bg-white rounded-3xl p-6 shadow-xl shadow-slate-200/40 border border-slate-100 lg:col-span-2" data-aos="fade-up">
                <div class="flex items-center gap-3 border-b border-slate-100 pb-4 mb-4">
                    <div class="w-10 h-10 rounded-xl bg-red-50 flex items-center justify-center text-hotel-red text-lg shrink-0">
                        <i class="fa-solid fa-children"></i>
                    </div>
                    <h3 class="font-serif text-lg md:text-xl font-bold text-slate-900">Child, Infant & Extra Bed Policy</h3>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                        <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Infants Setup</h4>
                        <p class="text-[13px] md:text-sm text-slate-600 font-semibold leading-relaxed">
                            <strong>1 Infant (0-2 years old)</strong> per room is entirely included without counting towards the baseline total room capacity limit.
                        </p>
                    </div>
                    <div class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                        <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Extra Bed Allocation</h4>
                        <p class="text-[13px] md:text-sm text-slate-600 font-semibold leading-relaxed">
                            An extra mattress layout will be provided systematically to accommodate children or additional adults upon registration requests.
                        </p>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-4 pt-2 border-t border-slate-100">
                    <div class="flex justify-between items-center bg-red-50/50 px-4 py-3 rounded-xl border border-red-100/40">
                        <span class="text-xs md:text-sm text-slate-700 font-bold">Extra Mattress (Child)</span>
                        <span class="text-sm font-extrabold text-hotel-red">₹ 1,000 <span class="text-[9px] text-slate-400 font-medium uppercase block text-right">Paid at Property</span></span>
                    </div>
                    <div class="flex justify-between items-center bg-red-50/50 px-4 py-3 rounded-xl border border-red-100/40">
                        <span class="text-xs md:text-sm text-slate-700 font-bold">Extra Mattress (Guest)</span>
                        <span class="text-sm font-extrabold text-hotel-red">₹ 1,500 <span class="text-[9px] text-slate-400 font-medium uppercase block text-right">Paid at Property</span></span>
                    </div>
                </div>
            </div>

            <!-- Card 5: Property Accessibility & Events -->
            <div class="bg-white rounded-3xl p-6 shadow-xl shadow-slate-200/40 border border-slate-100" data-aos="fade-up" data-aos-delay="100">
                <div class="flex items-center gap-3 border-b border-slate-100 pb-4 mb-4">
                    <div class="w-10 h-10 rounded-xl bg-red-50 flex items-center justify-center text-hotel-red text-lg shrink-0">
                        <i class="fa-solid fa-house-laptop"></i>
                    </div>
                    <h3 class="font-serif text-lg md:text-xl font-bold text-slate-900">House Operations</h3>
                </div>
                <ul class="space-y-3.5 text-[13px] md:text-sm text-slate-600 font-medium leading-relaxed">
                    <li class="flex items-start gap-2.5">
                        <i class="fa-solid fa-circle-check text-emerald-500 mt-1"></i>
                        <span>The property happily <strong>allows private parties or events</strong> to be organized within dedicated zones.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <i class="fa-solid fa-user-shield text-amber-500 mt-1"></i>
                        <span>Guests are requested <strong>not to invite outside visitors</strong> inside the personal rooms during their stay duration.</span>
                    </li>
                    <li class="flex items-start gap-2.5 text-rose-600 font-semibold bg-rose-50/50 p-2.5 rounded-xl border border-rose-100/30">
                        <i class="fa-solid fa-wheelchair mt-0.5 shrink-0 text-base"></i>
                        <span>Kindly Note: This property is completely not accessible to guests utilizing a wheelchair. Please arrange transit operations accordingly.</span>
                    </li>
                </ul>
            </div>

        </div>
    </section>

    <!-- Footer Included -->

    <!-- AOS Animation JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            AOS.init({ 
                once: true,
                offset: 40,
                easing: 'ease-out-cubic'
            });
        });
    </script>
</body>
</html>