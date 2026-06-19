<?php
// Include MySQLi database connection
require_once 'config/db.php';

// Fetch Banners
$query = "SELECT * FROM hero_banners ORDER BY id DESC";
$result = mysqli_query($conn, $query);

$banners = [];
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $banners[] = $row;
    }
}

// Helper function to colorize the last word of the heading
function formatHeading($headingText) {
    $words = explode(' ', trim($headingText));
    if (count($words) > 1) {
        $last_word = array_pop($words);
        return implode(' ', $words) . ' <span class="text-hotel-red">' . htmlspecialchars($last_word) . '</span>';
    }
    return '<span class="text-hotel-red">' . htmlspecialchars($headingText) . '</span>';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hero Banner</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700;800&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'hotel-red': '#ED3237',
                        'hotel-dark-red': '#D32B31',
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
        body, html {
            margin: 0;
            padding: 0;
            width: 100%;
            overflow-x: hidden !important;
        }
        
        /* Strict Typography Enforcement */
        * { font-style: normal !important; }
        
        /* Base Carousel Transitions */
        .carousel-item {
            opacity: 0;
            transition: opacity 1s ease-in-out;
            z-index: 0;
            pointer-events: none;
        }
        .carousel-item.active {
            opacity: 1;
            z-index: 10;
            pointer-events: auto;
        }

        /* Image Slow Zoom Animation (Ken Burns Effect) */
        .bg-zoom {
            transform: scale(1.1);
            transition: transform 6s ease-out;
        }
        .carousel-item.active .bg-zoom {
            transform: scale(1);
        }

        /* Text Smooth Fade Up Animation */
        .content-fade-up {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.8s ease-out, transform 0.8s ease-out;
            transition-delay: 0.3s;
        }
        .carousel-item.active .content-fade-up {
            opacity: 1;
            transform: translateY(0);
        }

        /* Gradient overlay to ensure text is always readable */
        .overlay {
            background: linear-gradient(to right, rgba(26,26,26,0.9) 0%, rgba(26,26,26,0.6) 60%, rgba(26,26,26,0.2) 100%);
        }
        
        /* Enforce Two Lines */
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;  
            overflow: hidden;
        }
    </style>
</head>
<body class="font-sans antialiased">

    <section class="relative w-full h-[70vh] lg:h-[80vh] bg-hotel-dark overflow-hidden flex items-center">
        
        <?php if (!empty($banners)): ?>
            <div id="hero-carousel" class="absolute inset-0 w-full h-full">
                <?php foreach ($banners as $index => $banner): ?>
                    <div class="carousel-item absolute inset-0 w-full h-full <?php echo $index === 0 ? 'active' : ''; ?>">
                        
                        <div class="absolute inset-0 w-full h-full overflow-hidden">
                            <img src="<?php echo htmlspecialchars($banner['image_path']); ?>" alt="Hero Banner" class="w-full h-full object-cover bg-zoom">
                        </div>
                        
                        <div class="absolute inset-0 overlay"></div>

                        <div class="absolute inset-0 z-20 flex flex-col justify-end lg:justify-center max-w-[1600px] mx-auto px-5 sm:px-6 lg:px-10 w-full pb-10 lg:pb-0 pt-20 lg:pt-0">
                            
                            <div class="max-w-4xl content-fade-up w-full">
                                
                                <h1 class="text-white font-serif font-extrabold text-3xl md:text-5xl lg:text-7xl leading-[1.2] lg:leading-[1.1] mb-3 lg:mb-5 tracking-wide drop-shadow-md line-clamp-2 w-full">
                                    <?php echo formatHeading($banner['heading']); ?>
                                </h1>
                                
                                <p class="text-gray-200 font-semibold text-sm md:text-lg lg:text-2xl mb-6 lg:mb-8 leading-relaxed max-w-3xl drop-shadow line-clamp-2">
                                    <?php echo htmlspecialchars($banner['sub_heading']); ?>
                                </p>

                                <div class="flex flex-col sm:flex-row items-center w-full sm:w-max gap-3 lg:gap-4">
                                    <a href="#" class="w-full sm:w-auto text-center bg-hotel-red text-white text-[14px] lg:text-[15px] font-bold px-6 py-3.5 lg:px-8 rounded shadow hover:bg-hotel-dark-red transition duration-300">
                                        Enquire Now
                                    </a>
                                    <a href="#" class="w-full sm:w-auto text-center bg-white text-hotel-dark text-[14px] lg:text-[15px] font-bold px-6 py-3.5 lg:px-8 rounded shadow hover:bg-gray-100 transition duration-300">
                                        Book Now
                                    </a>
                                </div>

                            </div>
                        </div>

                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="absolute inset-0 z-20 flex flex-col justify-center items-center text-center px-6">
                <h1 class="text-white font-serif font-extrabold text-3xl md:text-4xl mb-4">Welcome to <span class="text-hotel-red">Hotel Madhuvan</span></h1>
                <p class="text-white font-semibold mb-6 text-sm md:text-base">Please add banners from the admin panel.</p>
            </div>
        <?php endif; ?>

    </section>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const items = document.querySelectorAll('.carousel-item');
            if(items.length <= 1) return; 

            let currentIndex = 0;

            setInterval(() => {
                // Remove active class from current item
                items[currentIndex].classList.remove('active');
                
                // Move to next index
                currentIndex = (currentIndex + 1) % items.length;
                
                // Add active class to new item
                items[currentIndex].classList.add('active');
            }, 5000); 
        });
    </script>
</body>
</html>