<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Swimming Pool Experience</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.ripples/0.5.3/jquery.ripples.min.js"></script>

    <style>
        body { 
            font-family: 'Montserrat', sans-serif; 
            background-color: #f8fafc;
            overflow-x: hidden !important; 
        }
        .font-serif { 
            font-family: 'Playfair Display', serif; 
        }
    </style>
</head>
<body class="antialiased text-gray-800">

    <section class="w-full relative overflow-x-hidden mb-0">
        
        <div id="pool-hero" class="relative w-full h-[65vh] lg:h-[60vh] overflow-hidden bg-cover bg-center" style="background-image: url('Assets/pool.jpg');" data-aos="fade-down" data-aos-duration="1000">
            
            <div class="absolute bottom-0 left-0 w-full p-5 bg-white/40 backdrop-blur-md border-t border-white/30 shadow-lg flex justify-center z-10">
                <h2 class="font-serif text-2xl md:text-3xl font-bold text-gray-900 tracking-wide uppercase text-center">
                    Premium Poolside Escape
                </h2>
            </div>
        </div>

    </section>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Ensure scripts run after document is ready
        $(document).ready(function() {
            // Initialize AOS
            AOS.init({
                once: true,
                offset: 50
            });

            // Initialize Interactive Water Ripples on Hero
            try {
                $('#pool-hero').ripples({
                    resolution: 512,
                    dropRadius: 20,
                    perturbance: 0.04,
                    interactive: true
                });
            } catch (e) {
                // Catch error if WebGL is not supported on user's browser
                console.log("Ripples effect could not be initialized:", e);
            }
        });
    </script>
</body>
</html>