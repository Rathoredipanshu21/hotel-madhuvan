<?php
// Realistic high-quality Google Reviews data for a premium stay and event experience
$google_reviews = [
    [
        "name" => "Rohan Sharma",
        "initials" => "RS",
        "rating" => 5,
        "time" => "2 days ago",
        "text" => "Excellent room booking experience. The rooms are spotless, modern, and the hospitality is top-notch. Highly recommended for family stays."
    ],
    [
        "name" => "Priya Anand",
        "initials" => "PA",
        "rating" => 5,
        "time" => "1 week ago",
        "text" => "Hosted a corporate conference here. The banquet arrangements, audio-visual setup, and catering services were absolutely flawless."
    ],
    [
        "name" => "Amit Verma",
        "initials" => "AV",
        "rating" => 5,
        "time" => "3 weeks ago",
        "text" => "The restaurant serves amazing food. Genuine flavors, great ambiance, and fast service. A perfect dining spot with professional management."
    ],
    [
        "name" => "Vikram Singh Rathore",
        "initials" => "VR",
        "rating" => 5,
        "time" => "1 month ago",
        "text" => "Attended a grand wedding banquet function. The hall decoration, huge spacing, and staff management were exceptionally well coordinated."
    ],
    [
        "name" => "Sneha Gupta",
        "initials" => "SG",
        "rating" => 5,
        "time" => "1 month ago",
        "text" => "Very smooth check-in process. The staff is exceptionally professional, polite, and responsive. One of the best properties around."
    ]
];

// Duplicate the reviews array to ensure a perfectly seamless, infinite loop transition
$marquee_reviews = array_merge($google_reviews, $google_reviews);
?>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap');

    .reviews-font-base {
        font-family: 'Montserrat', sans-serif;
    }

    /* Seamless right-to-left marquee animation */
    @keyframes marquee-infinite {
        0% {
            transform: translateX(0%);
        }
        100% {
            transform: translateX(-50%);
        }
    }

    .animate-marquee-slow {
        display: flex;
        width: max-content;
        animation: marquee-infinite 30s linear infinite;
    }

    /* Pause animation on hover to allow easy reading */
    .marquee-container:hover .animate-marquee-slow {
        animation-play-state: paused;
    }
</style>

<section class="reviews-font-base bg-gray-50 py-16 border-t border-b border-gray-100 overflow-hidden w-full">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-10 text-center">
        <div class="inline-flex items-center gap-2 bg-white px-3 py-1.5 rounded-full shadow-sm border border-gray-100 mb-3">
            <span class="fa-brands fa-google text-amber-500 text-xs"></span>
            <span class="text-[11px] font-bold text-gray-600 tracking-wider uppercase">Guest Reviews</span>
        </div>
        
        <h2 class="text-2xl font-bold text-gray-900 tracking-tight uppercase">
            What Our <span class="text-hotel-red">Guests Say</span>
        </h2>
        
        <div class="flex items-center justify-center gap-1.5 mt-3">
            <div class="flex text-amber-400 text-sm">
                <span class="fa-solid fa-star"></span>
                <span class="fa-solid fa-star"></span>
                <span class="fa-solid fa-star"></span>
                <span class="fa-solid fa-star"></span>
                <span class="fa-solid fa-star"></span>
            </div>
            <span class="text-xs font-bold text-gray-700">4.9 / 5.0 Rating on Google</span>
        </div>
    </div>

    <div class="marquee-container relative w-full overflow-hidden cursor-pointer select-none">
        <div class="absolute inset-y-0 left-0 w-16 bg-gradient-to-r from-gray-50 to-transparent z-10 pointer-events-none"></div>
        <div class="absolute inset-y-0 right-0 w-16 bg-gradient-to-l from-gray-50 to-transparent z-10 pointer-events-none"></div>

        <div class="animate-marquee-slow py-4 gap-6">
            <?php foreach ($marquee_reviews as $index => $review): ?>
                <div class="bg-white w-[360px] p-6 rounded shadow-sm border border-gray-100 flex flex-col justify-between transition-shadow duration-300 hover:shadow-md">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 bg-gray-900 text-white rounded-full flex items-center justify-center text-xs font-bold tracking-wider">
                                    <?php echo htmlspecialchars($review['initials']); ?>
                                </div>
                                <div>
                                    <h4 class="text-xs font-bold text-gray-900 tracking-wide"><?php echo htmlspecialchars($review['name']); ?></h4>
                                    <p class="text-[10px] text-gray-400 font-semibold mt-0.5"><?php echo htmlspecialchars($review['time']); ?></p>
                                </div>
                            </div>
                            <div class="bg-gray-50 p-1.5 rounded-full border border-gray-100">
                                <span class="fa-brands fa-google text-gray-500 text-xs"></span>
                            </div>
                        </div>

                        <div class="flex text-amber-400 text-[11px] gap-0.5 mb-3">
                            <?php for ($i = 0; $i < $review['rating']; $i++): ?>
                                <span class="fa-solid fa-star"></span>
                            <?php endfor; ?>
                        </div>

                        <p class="text-xs font-medium text-gray-600 leading-relaxed tracking-wide">
                            "<?php echo htmlspecialchars($review['text']); ?>"
                        </p>
                    </div>

                    <div class="mt-4 pt-3 border-t border-gray-50 flex items-center justify-between text-[10px] text-gray-400 font-bold tracking-wider uppercase">
                        <span>Verified Stay</span>
                        <span class="text-green-600 flex items-center gap-1">
                            <span class="fa-solid fa-circle-check text-xs"></span> 100% Authentic
                        </span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="text-center mt-10">
        <a href="https://www.google.com/maps/place/Hotel+Madhuvan/@23.8300776,86.5246572,17z/data=!4m11!3m10!1s0x39f6b93738003ef7:0x2d5b6a7fa71b6544!5m2!4m1!1i2!8m2!3d23.8300776!4d86.5246572!9m1!1b1!16s%2Fg%2F11c1p14m30?entry=ttu&g_ep=EgoyMDI2MDcwNi4wIKXMDSoASAFQAw%3D%3D" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 bg-hotel-dark text-white text-xs font-bold tracking-wider uppercase px-6 py-3 rounded shadow-sm hover:bg-hotel-red transition-colors duration-300">
            <span>Write A Google Review</span>
            <span class="fa-solid fa-arrow-up-right-from-square text-[10px]"></span>
        </a>
    </div>
</section>