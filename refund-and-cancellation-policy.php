<?php
// refund-and-cancellation-policy.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Refund & Cancellation Policy | Hotel Madhuvan</title>
    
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
                Refund & Cancellation Policy
            </h1>
            
            <p class="text-slate-500 text-[13px] md:text-[14px] font-medium max-w-xl mx-auto leading-relaxed">
                We strive to provide a seamless booking experience. Below are the guidelines regarding booking modifications, cancellations, and the refund process.
            </p>
        </div>
    </section>

    <!-- Main Content Area with Clean SaaS-Like Layout -->
    <section class="flex-grow max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-10 pb-20 w-full relative z-30">
        <div class="bg-white/90 backdrop-blur-md rounded-[2rem] shadow-premium border border-slate-100 p-6 md:p-10 lg:p-12" data-aos="fade-up" data-aos-duration="1000">
            
            <!-- Last Updated Badge -->
            <div class="flex items-center gap-2 mb-8 border-b border-slate-100 pb-6">
                <div class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 border border-slate-100">
                    <i class="fa-solid fa-money-bill-transfer"></i>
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
                                <i class="fa-solid fa-ban"></i>
                            </div>
                            <h2 class="font-serif font-bold text-lg text-slate-900">1. Cancellation Terms</h2>
                        </div>
                    </div>
                    <div class="md:w-3/4">
                        <p class="text-[13px] md:text-[14px] text-slate-600 font-medium leading-relaxed mb-4">
                            We understand that plans can change. To ensure fairness to all guests, we operate under the following cancellation timelines:
                        </p>
                        <ul class="space-y-2 text-[13px] md:text-[14px] text-slate-600 font-medium border-l-2 border-hotel-red/20 pl-4">
                            <li class="flex items-start gap-2">
                                <i class="fa-solid fa-circle text-[6px] text-hotel-red mt-1.5"></i> 
                                <span><strong>Free Cancellation:</strong> Bookings canceled up to 48 hours prior to the standard check-in time (12:00 PM) will not incur any cancellation fees.</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <i class="fa-solid fa-circle text-[6px] text-hotel-red mt-1.5"></i> 
                                <span><strong>Late Cancellation:</strong> Cancellations made within 48 hours of the check-in time will be subject to a one-night room charge (exclusive of applicable GST) as a retention fee.</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <i class="fa-solid fa-circle text-[6px] text-hotel-red mt-1.5"></i> 
                                <span><strong>Non-Refundable Rates:</strong> Certain promotional or discounted rates may be marked as non-refundable. Cancellations for these specific bookings will not be eligible for a refund.</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Section 2 -->
                <div class="flex flex-col md:flex-row gap-4 md:gap-8">
                    <div class="md:w-1/4 shrink-0">
                        <div class="flex items-center gap-3 md:block">
                            <div class="w-10 h-10 md:w-12 md:h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-0 md:mb-4 border border-emerald-100">
                                <i class="fa-solid fa-wallet"></i>
                            </div>
                            <h2 class="font-serif font-bold text-lg text-slate-900">2. Refund Process</h2>
                        </div>
                    </div>
                    <div class="md:w-3/4">
                        <p class="text-[13px] md:text-[14px] text-slate-600 font-medium leading-relaxed mb-4">
                            Approved refunds will be processed adhering to standard banking timelines:
                        </p>
                        <ul class="space-y-2 text-[13px] md:text-[14px] text-slate-600 font-medium border-l-2 border-emerald-500/20 pl-4">
                            <li class="flex items-center gap-2"><i class="fa-solid fa-circle text-[6px] text-emerald-500"></i> Refunds will be credited back to the original payment method used during the booking (Credit Card, Debit Card, Net Banking, or UPI).</li>
                            <li class="flex items-center gap-2"><i class="fa-solid fa-circle text-[6px] text-emerald-500"></i> Please allow 5 to 7 business days for the refunded amount to reflect in your bank account, depending on your financial institution.</li>
                            <li class="flex items-center gap-2"><i class="fa-solid fa-circle text-[6px] text-emerald-500"></i> Any convenience fees charged by third-party payment gateways during the initial transaction are non-refundable.</li>
                        </ul>
                    </div>
                </div>

                <!-- Section 3 -->
                <div class="flex flex-col md:flex-row gap-4 md:gap-8">
                    <div class="md:w-1/4 shrink-0">
                        <div class="flex items-center gap-3 md:block">
                            <div class="w-10 h-10 md:w-12 md:h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center mb-0 md:mb-4 border border-amber-100">
                                <i class="fa-solid fa-user-slash"></i>
                            </div>
                            <h2 class="font-serif font-bold text-lg text-slate-900">3. No-Show Policy</h2>
                        </div>
                    </div>
                    <div class="md:w-3/4">
                        <p class="text-[13px] md:text-[14px] text-slate-600 font-medium leading-relaxed mb-4">
                            In the event that a guest fails to arrive on the scheduled check-in date without prior notification:
                        </p>
                        <ul class="space-y-2 text-[13px] md:text-[14px] text-slate-600 font-medium border-l-2 border-amber-500/20 pl-4">
                            <li class="flex items-center gap-2"><i class="fa-solid fa-circle text-[6px] text-amber-500"></i> The reservation will be declared a "No-Show."</li>
                            <li class="flex items-center gap-2"><i class="fa-solid fa-circle text-[6px] text-amber-500"></i> The entire booking amount will be forfeited as a penalty.</li>
                            <li class="flex items-center gap-2"><i class="fa-solid fa-circle text-[6px] text-amber-500"></i> The room will be released for other guests after 12 hours from the standard check-in time.</li>
                        </ul>
                    </div>
                </div>

                <!-- Section 4 -->
                <div class="flex flex-col md:flex-row gap-4 md:gap-8">
                    <div class="md:w-1/4 shrink-0">
                        <div class="flex items-center gap-3 md:block">
                            <div class="w-10 h-10 md:w-12 md:h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center mb-0 md:mb-4 border border-blue-100">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </div>
                            <h2 class="font-serif font-bold text-lg text-slate-900">4. Booking Modifications</h2>
                        </div>
                    </div>
                    <div class="md:w-3/4">
                        <p class="text-[13px] md:text-[14px] text-slate-600 font-medium leading-relaxed">
                            If you wish to modify your stay dates or upgrade your room category, please contact the front desk at least 48 hours prior to your check-in. Modifications are strictly subject to room availability and may result in a change in the applicable tariff. Rate differences must be settled upon confirmation of the modification.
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
                            <h2 class="font-serif font-bold text-lg text-slate-900">5. Contact Support</h2>
                        </div>
                    </div>
                    <div class="md:w-3/4">
                        <p class="text-[13px] md:text-[14px] text-slate-600 font-medium leading-relaxed mb-4">
                            To initiate a cancellation or request a refund status update, please reach out to our team using the details provided below. Please quote your booking reference ID in all correspondence.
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