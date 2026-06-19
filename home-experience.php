<?php
// Include Database connection if needed for dynamic scaling later
// require_once 'config/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Madhuvan Experience | Luxury Reimagined</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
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
                        'hotel-gray': '#F8FAFC'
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
            background: linear-gradient(180deg, #FFFFFF 0%, #FFF5F5 30%, #F8FAFC 70%, #0F172A 100%);
            margin: 0;
            padding: 0;
            overflow-x: clip !important;
            -webkit-tap-highlight-color: transparent;
        }
        /* Strict Typography Enforcement - No Italics Allowed */
        * { font-style: normal !important; }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #EC3237; border-radius: 4px; }

        /* Premium Aesthetic Dot Grid Pattern Overlay */
        .bg-dots {
            background-image: radial-gradient(rgba(236, 50, 55, 0.04) 2px, transparent 2px);
            background-size: 32px 32px;
        }
    </style>
</head>
<body class="font-sans text-slate-800 antialiased flex flex-col min-h-screen bg-dots">

    <section class="relative w-full py-20 lg:py-32 overflow-hidden">
        
        <div class="absolute top-10 right-0 w-[400px] h-[400px] bg-hotel-red opacity-5 rounded-full blur-[120px] pointer-events-none translate-x-1/4"></div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-slate-900 opacity-5 rounded-full blur-[150px] pointer-events-none -translate-x-1/4"></div>

        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10 relative z-10">
            
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-5 space-y-6 text-center lg:text-left" data-aos="fade-right">
                    <div class="flex items-center justify-center lg:justify-start gap-3">
                        <span class="w-10 h-1 bg-hotel-red rounded-full"></span>
                        <h4 class="text-hotel-red font-bold tracking-[0.2em] uppercase text-[11px] md:text-xs">Aesthetic Ambiance</h4>
                    </div>
                    <h1 class="font-serif text-3xl sm:text-4xl md:text-5xl font-extrabold text-slate-900 leading-tight">
                        A Sanctuary Of <br><span class="text-hotel-red">Pure Visual Beauty</span>
                    </h1>
                    <p class="text-slate-600 font-medium text-[13px] md:text-[15px] leading-relaxed max-w-xl mx-auto lg:mx-0">
                        Every single corner of Hotel Madhuvan is a masterpiece of design. We seamlessly blend grand, contemporary architecture with sophisticated, cozy interiors to present an environment that captivates your senses from the moment you cross our threshold.
                    </p>
                    <div class="pt-4 flex justify-center lg:justify-start gap-4">
                        <div class="flex items-center gap-2 font-bold text-xs text-slate-500 uppercase tracking-wider bg-white px-4 py-2 rounded-xl border border-slate-100 shadow-sm">
                            <i class="fa-solid fa-wand-magic-sparkles text-hotel-red"></i> Premium Interior
                        </div>
                        <div class="flex items-center gap-2 font-bold text-xs text-slate-500 uppercase tracking-wider bg-white px-4 py-2 rounded-xl border border-slate-100 shadow-sm">
                            <i class="fa-solid fa-camera text-hotel-red"></i> Photogenic Spots
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-7 relative grid grid-cols-12 gap-4 items-center" data-aos="fade-left">
                    <div class="col-span-7 relative z-10">
                        <div class="rounded-3xl overflow-hidden shadow-2xl border-4 border-white transform hover:scale-[1.02] transition-transform duration-500">
                            <img src="Assets/bh.jpeg" alt="Luxury Lounge Area" class="w-full h-64 md:h-80 object-cover">
                        </div>
                    </div>
                    <div class="col-span-5 -ml-12 pt-16 relative z-20">
                        <div class="rounded-3xl overflow-hidden shadow-2xl border-4 border-white transform hover:scale-[1.04] transition-transform duration-500">
                            <img src="Assets/ter6.jpeg" alt="Luxury Detail" class="w-full h-48 md:h-64 object-cover">
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <section class="relative w-full py-16 bg-white/60 backdrop-blur-sm border-y border-slate-100">
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10">
            
            <div class="text-center max-w-2xl mx-auto mb-16" data-aos="zoom-in">
                <h2 class="font-serif text-3xl md:text-4xl font-extrabold text-slate-900 mb-4">Our Visual Album Portfolio</h2>
                <p class="text-slate-500 font-semibold text-xs md:text-sm uppercase tracking-widest">Explore the spaces curated with premium taste</p>
                <div class="w-16 h-1 bg-hotel-red mx-auto mt-4 rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
                
                <div class="md:row-span-2 relative rounded-[2rem] overflow-hidden group shadow-lg h-[400px] md:h-auto" data-aos="fade-up">
                    <img src="Assets/front.webp" alt="Hotel Exterior Front" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700 ease-in-out">
                    <div class="absolute inset-0 bg-gradient-to-t from-hotel-dark via-transparent to-transparent opacity-80 z-10"></div>
                    <div class="absolute bottom-6 left-6 right-6 z-20">
                        <span class="text-[10px] bg-hotel-red text-white font-bold px-3 py-1 rounded-md uppercase tracking-wider">Architecture</span>
                        <h3 class="font-serif text-xl font-bold text-white mt-2">The Regal Facade</h3>
                    </div>
                </div>

                <div class="md:col-span-2 relative rounded-[2rem] overflow-hidden group shadow-lg h-64 md:h-72" data-aos="fade-up" data-aos-delay="100">
                    <img src="Assets/pool2.webp" alt="Poolside View" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700 ease-in-out">
                    <div class="absolute inset-0 bg-gradient-to-t from-hotel-dark via-transparent to-transparent opacity-80 z-10"></div>
                    <div class="absolute bottom-6 left-6 right-6 z-20">
                        <span class="text-[10px] bg-hotel-red text-white font-bold px-3 py-1 rounded-md uppercase tracking-wider">Leisure</span>
                        <h3 class="font-serif text-xl font-bold text-white mt-2">Pristine Swimming Pool Pooldeck</h3>
                    </div>
                </div>

                <div class="relative rounded-[2rem] overflow-hidden group shadow-lg h-64 md:h-72" data-aos="fade-up" data-aos-delay="200">
                    <img src="Assets/res.webp" alt="Fine Dining setup" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700 ease-in-out">
                    <div class="absolute inset-0 bg-gradient-to-t from-hotel-dark via-transparent to-transparent opacity-80 z-10"></div>
                    <div class="absolute bottom-6 left-6 right-6 z-20">
                        <span class="text-[10px] bg-hotel-red text-white font-bold px-3 py-1 rounded-md uppercase tracking-wider">Culinary</span>
                        <h3 class="font-serif text-lg font-bold text-white mt-1">Annapurna Fine Dining</h3>
                    </div>
                </div>

                <div class="relative rounded-[2rem] overflow-hidden group shadow-lg h-64" data-aos="fade-up" data-aos-delay="100">
                    <img src="Assets/restu3.jpeg" alt="Suites Interiors" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700 ease-in-out">
                    <div class="absolute inset-0 bg-gradient-to-t from-hotel-dark via-transparent to-transparent opacity-80 z-10"></div>
                    <div class="absolute bottom-6 left-6 right-6 z-20">
                        <span class="text-[10px] bg-hotel-red text-white font-bold px-3 py-1 rounded-md uppercase tracking-wider">Comfort</span>
                        <h3 class="font-serif text-lg font-bold text-white mt-1">Luxury Suite Details</h3>
                    </div>
                </div>

                <div class="md:col-span-2 relative rounded-[2rem] overflow-hidden group shadow-lg h-64 md:h-72" data-aos="fade-up" data-aos-delay="200">
                    <img src="Assets/lobby.webp" alt="Lobby Lounge Sitting" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700 ease-in-out">
                    <div class="absolute inset-0 bg-gradient-to-t from-hotel-dark via-transparent to-transparent opacity-80 z-10"></div>
                    <div class="absolute bottom-6 left-6 right-6 z-20">
                        <span class="text-[10px] bg-hotel-red text-white font-bold px-3 py-1 rounded-md uppercase tracking-wider">Premium Space</span>
                        <h3 class="font-serif text-xl font-bold text-white mt-2">The Premium Lobby Lounge</h3>
                    </div>
                </div>

               

            </div>

        </div>
    </section>

    <section class="relative w-full py-20 bg-transparent">
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10">
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                <div class="bg-white p-8 rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100/80 text-center space-y-4" data-aos="fade-up">
                    <div class="w-16 h-16 rounded-2xl bg-red-50 text-hotel-red flex items-center justify-center text-2xl mx-auto shadow-inner">
                        <i class="fa-solid fa-lightbulb"></i>
                    </div>
                    <h3 class="font-serif text-xl font-bold text-slate-900">Magical Illumination</h3>
                    <p class="text-slate-500 text-[13px] leading-relaxed">
                        As the evening sets, our warm, meticulously placed ambient accent lighting configurations bring the entire structure to life, setting up a fairytale mood.
                    </p>
                </div>

                <div class="bg-white p-8 rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100/80 text-center space-y-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-16 h-16 rounded-2xl bg-red-50 text-hotel-red flex items-center justify-center text-2xl mx-auto shadow-inner">
                        <i class="fa-solid fa-gem"></i>
                    </div>
                    <h3 class="font-serif text-xl font-bold text-slate-900">Premium Materials</h3>
                    <p class="text-slate-500 text-[13px] leading-relaxed">
                        From pristine premium marble floor arrangements to elite Italian curtains, we have selected only the finest components to fill our structural spaces.
                    </p>
                </div>

                <div class="bg-white p-8 rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100/80 text-center space-y-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-16 h-16 rounded-2xl bg-red-50 text-hotel-red flex items-center justify-center text-2xl mx-auto shadow-inner">
                        <i class="fa-solid fa-compass-drafting"></i>
                    </div>
                    <h3 class="font-serif text-xl font-bold text-slate-900">Flawless Geometry</h3>
                    <p class="text-slate-500 text-[13px] leading-relaxed">
                        Symmetry meets functionality. The building flow ensures complete ease of accessibility while maintaining perfect modern luxury hotel visual standards.
                    </p>
                </div>

            </div>

        </div>
    </section>

    <section class="relative w-full py-28 bg-[#0F172A] text-white overflow-hidden rounded-t-[3rem] lg:rounded-t-[4rem]">
        <div class="absolute bottom-0 right-0 w-[600px] h-[600px] bg-hotel-red opacity-10 rounded-full blur-[160px] pointer-events-none translate-x-1/3 translate-y-1/3"></div>
        
        <div class="max-w-4xl mx-auto px-6 text-center space-y-6 relative z-10" data-aos="zoom-in-up">
            <i class="fa-solid fa-quote-left text-4xl md:text-5xl text-hotel-red"></i>
            <h2 class="font-serif text-2xl sm:text-3xl md:text-4xl font-bold leading-relaxed text-slate-100">
                "Design is not just what it looks like and feels like. Design is how it works. At Madhuvan, we ensure beauty is woven perfectly with world-class hospitality comfort."
            </h2>
            <div class="flex items-center justify-center gap-3 pt-4">
                <span class="w-8 h-0.5 bg-hotel-red"></span>
                <p class="text-xs font-bold uppercase tracking-[0.25em] text-hotel-red">The Hospitality Mandate</p>
                <span class="w-8 h-0.5 bg-hotel-red"></span>
            </div>
        </div>
    </section>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            AOS.init({ 
                once: true,
                offset: 60,
                duration: 900,
                easing: 'ease-out-cubic'
            });
        });
    </script>
</body>
</html>