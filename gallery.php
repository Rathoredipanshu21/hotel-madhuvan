<?php
// Include Database from frontend structure
require_once 'config/db.php';

// Fetch all gallery images
$fetchQuery = "SELECT * FROM gallery_images ORDER BY uploaded_at DESC";
$result = mysqli_query($conn, $fetchQuery);
$images = [];
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $images[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Gallery | Hotel Madhuvan</title>
    
    <!-- Browser Tab Icon (Favicon) -->
    <link rel="icon" type="image/png" href="Assets/icon.png">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'hotel-red': '#ED3237',
                        'hotel-dark-red': '#D32B31',
                        'hotel-bg': '#E6E6E6',
                        'hotel-dark': '#1A1A1A'
                    }
                }
            }
        }
    </script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    
    <style>
        body { 
            font-family: 'Montserrat', sans-serif; 
            background-color: #E6E6E6;
            overflow-x: hidden !important; 
        }
        * {
            font-style: normal !important;
        }
        .font-serif { 
            font-family: 'Playfair Display', serif; 
        }
        
        /* Custom Masonry layout simulation */
        .gallery-grid {
            column-count: 1;
            column-gap: 1.5rem;
        }
        @media (min-width: 640px) { .gallery-grid { column-count: 2; } }
        @media (min-width: 1024px) { .gallery-grid { column-count: 3; } }
        @media (min-width: 1280px) { .gallery-grid { column-count: 4; } }
        
        .gallery-item {
            break-inside: avoid;
            margin-bottom: 1.5rem;
        }
    </style>
</head>
<body class="antialiased text-hotel-dark">
    
    <!-- Navbar Included Here -->
    <?php include 'navbar.php'; ?>

    <section class="relative w-full h-[40vh] md:h-[50vh] flex items-center justify-center overflow-hidden bg-hotel-dark">
        <div class="absolute inset-0 bg-gradient-to-br from-hotel-dark to-black z-0"></div>
        <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1542838132-92c53300491e?q=80&w=2000')] bg-cover bg-center opacity-30 mix-blend-overlay z-0"></div>
        
        <div class="relative z-10 text-center px-4" data-aos="fade-up" data-aos-duration="1000">
            <div class="flex justify-center items-center gap-2 text-xs uppercase tracking-[0.3em] mb-4 text-gray-300 font-bold">
                <span>HOME /</span>
                <span class="text-hotel-red">GALLERY</span>
            </div>
            <h1 class="font-serif text-4xl md:text-6xl font-extrabold text-white mb-4 drop-shadow-lg tracking-wide uppercase">
                Our <span class="text-hotel-red">Gallery</span>
            </h1>
            <p class="text-gray-300 max-w-xl mx-auto text-sm font-semibold leading-relaxed">
                Take a visual tour of our luxurious spaces, amenities, and unforgettable moments captured in time.
            </p>
        </div>
    </section>

    <section class="max-w-[1600px] mx-auto px-6 lg:px-10 py-20">
        
        <?php if(empty($images)): ?>
            <div class="flex flex-col items-center justify-center py-20 text-gray-400">
                <span class="fa-regular fa-image text-7xl mb-6 text-gray-400"></span>
                <h3 class="text-2xl font-serif font-bold text-hotel-dark mb-2 uppercase tracking-wide">No Images Yet</h3>
                <p class="text-gray-500 font-bold text-sm">Check back soon for beautiful moments from our venue.</p>
            </div>
        <?php else: ?>
            
            <div class="gallery-grid">
                <?php foreach($images as $index => $img): ?>
                <!-- Added onclick event and cursor-pointer to trigger the lightbox -->
                <div onclick="openLightbox('<?php echo htmlspecialchars($img['image_path']); ?>')" class="gallery-item group relative rounded overflow-hidden shadow-sm hover:shadow-lg transition-all duration-500 border border-gray-200 cursor-pointer" data-aos="fade-up" data-aos-delay="<?php echo ($index % 8) * 50; ?>">
                    
                    <img src="<?php echo htmlspecialchars($img['image_path']); ?>" alt="Venue Gallery" class="w-full h-auto object-cover transform group-hover:scale-105 transition-transform duration-700 ease-in-out">
                    
                    <div class="absolute inset-0 bg-gradient-to-t from-hotel-dark/90 via-hotel-dark/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-6">
                        <div class="transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                            <div class="w-10 h-10 bg-hotel-red rounded flex items-center justify-center text-white mb-3 shadow-sm">
                                <span class="fa-solid fa-expand"></span>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

        <?php endif; ?>
    </section>

    <!-- Footer Included Here -->
    <?php include 'footer.php'; ?>

    <!-- Fullscreen Lightbox Modal -->
    <div id="lightbox-modal" class="fixed inset-0 z-[100] bg-black/95 hidden flex items-center justify-center opacity-0 transition-opacity duration-300 backdrop-blur-sm">
        <button onclick="closeLightbox()" class="absolute top-6 right-6 md:top-8 md:right-10 text-white hover:text-hotel-red transition-colors text-4xl focus:outline-none z-10">
            <span class="fa-solid fa-xmark"></span>
        </button>
        <img id="lightbox-image" src="" alt="Enlarged View" class="max-w-[95%] max-h-[90vh] object-contain rounded shadow-2xl transform scale-95 transition-transform duration-300">
    </div>

    <!-- Scripts -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Initialize AOS animations
        AOS.init({
            once: true,
            offset: 50
        });

        // Lightbox Logic
        function openLightbox(imageSrc) {
            const modal = document.getElementById('lightbox-modal');
            const img = document.getElementById('lightbox-image');
            
            // Set the image source
            img.src = imageSrc;
            
            // Show modal
            modal.classList.remove('hidden');
            
            // Trigger transition effects
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                img.classList.remove('scale-95');
                img.classList.add('scale-100');
            }, 10);
            
            // Prevent background scrolling
            document.body.style.overflow = 'hidden';
        }

        function closeLightbox() {
            const modal = document.getElementById('lightbox-modal');
            const img = document.getElementById('lightbox-image');
            
            // Hide transition effects
            modal.classList.add('opacity-0');
            img.classList.remove('scale-100');
            img.classList.add('scale-95');
            
            // Hide modal after transition
            setTimeout(() => {
                modal.classList.add('hidden');
                img.src = ''; // Clear image source
                
                // Restore background scrolling
                document.body.style.overflow = '';
            }, 300);
        }

        // Close lightbox when clicking anywhere outside the image
        document.getElementById('lightbox-modal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeLightbox();
            }
        });
        
        // Close lightbox with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === "Escape" && !document.getElementById('lightbox-modal').classList.contains('hidden')) {
                closeLightbox();
            }
        });
    </script>
</body>
</html>