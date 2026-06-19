<?php
// Include Database
require_once '../config/db.php';

// Handle Multiple Image Upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_gallery'])) {
    
    $uploadDir = '../uploads/gallery/';
    
    // Create folder if it doesn't exist
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    if (!empty($_FILES['gallery_images']['name'][0])) {
        foreach ($_FILES['gallery_images']['name'] as $key => $imageName) {
            $tmpName = $_FILES['gallery_images']['tmp_name'][$key];
            $ext = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));
            
            // Generate unique name to prevent overwriting
            $newName = uniqid('gal_') . '.' . $ext;
            $targetFilePath = $uploadDir . $newName;

            // Allowed file types
            $allowedTypes = array('jpg', 'jpeg', 'png', 'gif', 'webp');
            if (in_array($ext, $allowedTypes)) {
                if (move_uploaded_file($tmpName, $targetFilePath)) {
                    // Store the relative path for frontend access
                    $dbPath = 'uploads/gallery/' . $newName;
                    $query = "INSERT INTO gallery_images (image_path) VALUES ('$dbPath')";
                    mysqli_query($conn, $query);
                }
            }
        }
    }
    
    header("Location: manage_gallery.php");
    exit();
}

// Fetch Gallery Images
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
    <title>Manage Gallery | Hotel Madhuvan</title>
    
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
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    
    <style>
        body { 
            font-family: 'Montserrat', sans-serif; 
            background-color: #E6E6E6; 
            overflow-x: hidden !important; 
        }
        * {
            font-style: normal !important;
        }
        .font-serif { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="antialiased text-hotel-dark pb-20">

    <div class="max-w-[1600px] mx-auto px-6 lg:px-10 mt-10">
        
        <div class="flex flex-col sm:flex-row justify-between items-center bg-white p-6 rounded shadow-sm border border-gray-200" data-aos="fade-down">
            <div>
                <h1 class="font-serif text-3xl font-bold text-hotel-dark">Manage Gallery</h1>
                <p class="text-sm text-gray-500 mt-1">Upload and organize your venue's photos.</p>
            </div>
            <button onclick="toggleModal('uploadModal')" class="mt-4 sm:mt-0 bg-hotel-red text-white px-6 py-3 rounded font-bold shadow-sm hover:bg-hotel-dark-red transition-all flex items-center gap-2">
                <span class="fa-solid fa-cloud-arrow-up"></span> Add New Gallery
            </button>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6 mt-10">
            <?php foreach($images as $index => $img): ?>
            <div class="bg-white rounded overflow-hidden shadow-sm border border-gray-200 group relative aspect-square" data-aos="fade-up" data-aos-delay="<?php echo ($index % 10) * 50; ?>">
                <img src="../<?php echo htmlspecialchars($img['image_path']); ?>" alt="Gallery Image" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                    <span class="text-white text-xs font-semibold px-3 py-1 bg-hotel-red rounded shadow-sm">
                        <?php echo date('M d, Y', strtotime($img['uploaded_at'])); ?>
                    </span>
                </div>
            </div>
            <?php endforeach; ?>
            
            <?php if(empty($images)): ?>
                <div class="col-span-full flex flex-col items-center justify-center py-20 text-gray-400">
                    <span class="fa-regular fa-images text-6xl mb-4 text-gray-300"></span>
                    <p class="text-lg font-bold">No images uploaded yet.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div id="uploadModal" class="fixed inset-0 z-50 hidden bg-black/60 backdrop-blur-sm flex items-center justify-center p-4 opacity-0 transition-opacity duration-300">
        <div class="bg-white w-full max-w-2xl rounded shadow-2xl overflow-hidden transform scale-95 transition-transform duration-300 flex flex-col">
            
            <div class="px-8 py-5 border-b border-gray-200 flex justify-between items-center bg-gray-50">
                <h2 class="font-serif text-2xl font-bold text-hotel-dark">Upload Gallery Images</h2>
                <button onclick="toggleModal('uploadModal')" class="text-gray-400 hover:text-hotel-red transition-colors text-xl">
                    <span class="fa-solid fa-xmark"></span>
                </button>
            </div>

            <div class="p-8">
                <form action="" method="POST" enctype="multipart/form-data" class="space-y-6">
                    
                    <div>
                        <label class="block text-sm font-bold text-hotel-dark mb-2">Select Images (Bulk Upload Enabled)</label>
                        <div class="relative border-2 border-dashed border-gray-300 rounded p-10 text-center hover:bg-gray-50 hover:border-hotel-red transition-colors group cursor-pointer">
                            <input type="file" name="gallery_images[]" multiple accept="image/*" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" onchange="updateFileCount(this)">
                            <span class="fa-solid fa-images text-5xl text-gray-300 group-hover:text-hotel-red transition-colors mb-4"></span>
                            <p class="text-hotel-dark font-bold text-sm">Drag & drop your images here, or click to browse</p>
                            <p class="text-xs text-gray-500 mt-2">You can select multiple images at once.</p>
                            <div id="file-count-badge" class="hidden mt-4 inline-block bg-hotel-red text-white px-4 py-2 rounded font-bold text-xs shadow-sm"></div>
                        </div>
                    </div>

                    <div class="pt-4 flex justify-end gap-3">
                        <button type="button" onclick="toggleModal('uploadModal')" class="px-6 py-2.5 rounded font-bold text-hotel-dark bg-gray-200 hover:bg-gray-300 transition-colors text-sm">Cancel</button>
                        <button type="submit" name="upload_gallery" class="bg-hotel-red text-white px-8 py-2.5 rounded font-bold shadow-sm hover:bg-hotel-dark-red transition-all text-sm">Upload Images</button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ once: true });

        function toggleModal(modalID) {
            const modal = document.getElementById(modalID);
            const modalBox = modal.querySelector('div');
            
            if (modal.classList.contains('hidden')) {
                modal.classList.remove('hidden');
                setTimeout(() => {
                    modal.classList.remove('opacity-0');
                    modalBox.classList.remove('scale-95');
                }, 10);
            } else {
                modal.classList.add('opacity-0');
                modalBox.classList.add('scale-95');
                setTimeout(() => {
                    modal.classList.add('hidden');
                }, 300);
            }
        }

        function updateFileCount(input) {
            const badge = document.getElementById('file-count-badge');
            if(input.files && input.files.length > 0) {
                badge.textContent = input.files.length + " files selected";
                badge.classList.remove('hidden');
            } else {
                badge.classList.add('hidden');
            }
        }
    </script>
</body>
</html>