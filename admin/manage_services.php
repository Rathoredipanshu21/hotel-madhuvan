<?php
// Include Database
require_once '../config/db.php';

// Handle Form Submission - ADD SERVICE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_service'])) {
    $service_name = mysqli_real_escape_string($conn, $_POST['service_name']);
    $short_desc = mysqli_real_escape_string($conn, $_POST['short_desc']);
    $details = mysqli_real_escape_string($conn, $_POST['details']);
    $key_specialities = mysqli_real_escape_string($conn, $_POST['key_specialities']);
    $price_start = mysqli_real_escape_string($conn, $_POST['price_start']);
    
    // Image Upload Logic
    $uploadDir = '../uploads/services/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $uploadedImages = [];
    if (!empty($_FILES['service_images']['name'][0])) {
        foreach ($_FILES['service_images']['name'] as $key => $imageName) {
            $tmpName = $_FILES['service_images']['tmp_name'][$key];
            $ext = pathinfo($imageName, PATHINFO_EXTENSION);
            $newName = uniqid('srv_') . '.' . $ext;
            $targetFilePath = $uploadDir . $newName;

            if (move_uploaded_file($tmpName, $targetFilePath)) {
                // Store path relative to frontend/backend structure as needed
                $uploadedImages[] = 'uploads/services/' . $newName; 
            }
        }
    }

    $images_json = json_encode($uploadedImages);

    // Insert into DB
    $query = "INSERT INTO hotel_services (service_name, short_desc, details, key_specialities, price_start, images) 
              VALUES ('$service_name', '$short_desc', '$details', '$key_specialities', '$price_start', '$images_json')";
    
    mysqli_query($conn, $query);
    header("Location: manage_services.php");
    exit();
}

// Handle Form Submission - UPDATE SERVICE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_service'])) {
    $id = (int)$_POST['service_id'];
    $service_name = mysqli_real_escape_string($conn, $_POST['service_name']);
    $short_desc = mysqli_real_escape_string($conn, $_POST['short_desc']);
    $details = mysqli_real_escape_string($conn, $_POST['details']);
    $key_specialities = mysqli_real_escape_string($conn, $_POST['key_specialities']);
    $price_start = mysqli_real_escape_string($conn, $_POST['price_start']);
    
    // Get the images the user decided to keep
    $kept_images = isset($_POST['kept_images']) ? $_POST['kept_images'] : [];
    
    // Handle newly uploaded images
    $uploadDir = '../uploads/services/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $newlyUploaded = [];
    if (!empty($_FILES['new_images']['name'][0])) {
        foreach ($_FILES['new_images']['name'] as $key => $imageName) {
            $tmpName = $_FILES['new_images']['tmp_name'][$key];
            $ext = pathinfo($imageName, PATHINFO_EXTENSION);
            $newName = uniqid('srv_') . '.' . $ext;
            $targetFilePath = $uploadDir . $newName;

            if (move_uploaded_file($tmpName, $targetFilePath)) {
                $newlyUploaded[] = 'uploads/services/' . $newName; 
            }
        }
    }

    // Merge kept images with newly uploaded images
    $final_images = array_merge($kept_images, $newlyUploaded);
    $images_json = json_encode($final_images);

    // Update DB
    $query = "UPDATE hotel_services 
              SET service_name='$service_name', 
                  short_desc='$short_desc', 
                  details='$details', 
                  key_specialities='$key_specialities', 
                  price_start='$price_start', 
                  images='$images_json' 
              WHERE id=$id";
    
    mysqli_query($conn, $query);
    header("Location: manage_services.php");
    exit();
}

// Fetch Services
$fetchQuery = "SELECT * FROM hotel_services ORDER BY id DESC";
$result = mysqli_query($conn, $fetchQuery);
$services = [];
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $services[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Services</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Montserrat', sans-serif; background-color: #f4f7f6; overflow-x: hidden !important; }
        .modal-scrollbar::-webkit-scrollbar { width: 6px; }
        .modal-scrollbar::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 10px; }
    </style>
</head>
<body class="antialiased text-gray-800 pb-20">

    <div class="max-w-[1600px] mx-auto px-6 lg:px-10 mt-10">
        
        <div class="flex flex-col sm:flex-row justify-between items-center bg-white p-6 rounded-2xl shadow-sm border border-gray-100" data-aos="fade-down">
            <div>
                <h1 class="font-serif text-3xl font-extrabold text-gray-900">Manage Services</h1>
                <p class="text-sm text-gray-500 mt-1">Add and organize your hotel amenities and offerings.</p>
            </div>
            <button onclick="toggleModal('addServiceModal')" class="mt-4 sm:mt-0 bg-[#EC3237] text-white px-6 py-3 rounded-xl font-bold shadow-lg shadow-red-500/30 hover:bg-[#D32B31] transition-all flex items-center gap-2">
                <i class="fa-solid fa-plus"></i> Add Service
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8 mt-10">
            <?php foreach($services as $index => $srv): 
                $images = json_decode($srv['images'], true);
                $coverImage = !empty($images) ? '../' . $images[0] : 'https://placehold.co/600x400?text=No+Image';
            ?>
            <div class="bg-white rounded-2xl overflow-hidden shadow-md border border-gray-100 hover:shadow-xl transition-shadow duration-300 group relative" data-aos="fade-up" data-aos-delay="<?php echo ($index * 100); ?>">
                
                <button onclick="openEditModal(<?php echo $srv['id']; ?>)" class="absolute z-10 top-4 left-4 bg-white/90 backdrop-blur text-blue-600 p-2 rounded-lg shadow hover:bg-blue-600 hover:text-white transition-colors duration-300">
                    <i class="fa-solid fa-pen-to-square"></i>
                </button>

                <div class="relative w-full h-56 overflow-hidden">
                    <img src="<?php echo htmlspecialchars($coverImage); ?>" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute top-4 right-4 bg-white/90 backdrop-blur text-gray-900 text-xs font-bold px-3 py-1.5 rounded-lg shadow">
                        <i class="fa-solid fa-tag text-[#EC3237] mr-1"></i> Starts at <?php echo htmlspecialchars($srv['price_start']); ?>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="font-serif text-xl font-bold text-gray-900 mb-2"><?php echo htmlspecialchars($srv['service_name']); ?></h3>
                    <p class="text-gray-500 text-sm line-clamp-2 mb-4 leading-relaxed"><?php echo htmlspecialchars($srv['short_desc']); ?></p>
                    <div class="flex items-center justify-between text-sm text-gray-600 border-t pt-4 border-gray-100">
                        <span><i class="fa-solid fa-image text-gray-400"></i> <?php echo count($images); ?> Images Uploaded</span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            
            <?php if(empty($services)): ?>
                <div class="col-span-full flex flex-col items-center justify-center py-20 text-gray-400">
                    <i class="fa-solid fa-box-open text-6xl mb-4 text-gray-300"></i>
                    <p class="text-lg font-medium">No services added yet.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div id="addServiceModal" class="fixed inset-0 z-50 hidden bg-gray-900/60 backdrop-blur-sm flex items-center justify-center p-4 opacity-0 transition-opacity duration-300">
        <div class="bg-white w-full max-w-3xl rounded-3xl shadow-2xl overflow-hidden transform scale-95 transition-transform duration-300 flex flex-col max-h-[90vh]">
            
            <div class="px-8 py-5 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <h2 class="font-serif text-2xl font-bold text-gray-900">Add New Service</h2>
                <button onclick="toggleModal('addServiceModal')" class="text-gray-400 hover:text-red-500 transition-colors text-xl">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="p-8 overflow-y-auto modal-scrollbar">
                <form action="" method="POST" enctype="multipart/form-data" class="space-y-6">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Service Name</label>
                            <input type="text" name="service_name" required class="w-full bg-gray-50 border border-gray-200 text-gray-900 rounded-xl px-4 py-3 focus:ring-2 focus:ring-[#EC3237] focus:border-transparent outline-none transition-all" placeholder="e.g. Premium Rooms">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Price Starts From</label>
                            <input type="text" name="price_start" required class="w-full bg-gray-50 border border-gray-200 text-gray-900 rounded-xl px-4 py-3 focus:ring-2 focus:ring-[#EC3237] focus:border-transparent outline-none transition-all" placeholder="e.g. ₹ 2,500 / Night">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Short Description</label>
                        <textarea name="short_desc" required rows="2" class="w-full bg-gray-50 border border-gray-200 text-gray-900 rounded-xl px-4 py-3 focus:ring-2 focus:ring-[#EC3237] focus:border-transparent outline-none transition-all" placeholder="A brief 1-2 line summary..."></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Service Details</label>
                        <textarea name="details" required rows="4" class="w-full bg-gray-50 border border-gray-200 text-gray-900 rounded-xl px-4 py-3 focus:ring-2 focus:ring-[#EC3237] focus:border-transparent outline-none transition-all" placeholder="Detailed description of the service..."></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Key Specialities (Comma Separated)</label>
                        <input type="text" name="key_specialities" required class="w-full bg-gray-50 border border-gray-200 text-gray-900 rounded-xl px-4 py-3 focus:ring-2 focus:ring-[#EC3237] focus:border-transparent outline-none transition-all" placeholder="e.g. Free Wi-Fi, AC, Room Service, 24/7 Support">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Upload Multiple Images</label>
                        <div class="relative border-2 border-dashed border-gray-300 rounded-2xl p-8 text-center hover:bg-gray-50 transition-colors">
                            <input type="file" name="service_images[]" multiple accept="image/*" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                            <i class="fa-solid fa-cloud-arrow-up text-4xl text-gray-400 mb-3"></i>
                            <p class="text-sm text-gray-500 font-medium">Click or drag images here to upload</p>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-gray-100 flex justify-end gap-3">
                        <button type="button" onclick="toggleModal('addServiceModal')" class="px-6 py-3 rounded-xl font-bold text-gray-600 bg-gray-100 hover:bg-gray-200 transition-colors">Cancel</button>
                        <button type="submit" name="add_service" class="bg-[#EC3237] text-white px-8 py-3 rounded-xl font-bold shadow-lg shadow-red-500/30 hover:bg-[#D32B31] transition-all">Save Service</button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <div id="editServiceModal" class="fixed inset-0 z-50 hidden bg-gray-900/60 backdrop-blur-sm flex items-center justify-center p-4 opacity-0 transition-opacity duration-300">
        <div class="bg-white w-full max-w-3xl rounded-3xl shadow-2xl overflow-hidden transform scale-95 transition-transform duration-300 flex flex-col max-h-[90vh]">
            
            <div class="px-8 py-5 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <h2 class="font-serif text-2xl font-bold text-gray-900">Edit Service</h2>
                <button onclick="toggleModal('editServiceModal')" class="text-gray-400 hover:text-red-500 transition-colors text-xl">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="p-8 overflow-y-auto modal-scrollbar">
                <form action="" method="POST" enctype="multipart/form-data" class="space-y-6">
                    <input type="hidden" name="service_id" id="edit_service_id">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Service Name</label>
                            <input type="text" name="service_name" id="edit_service_name" required class="w-full bg-gray-50 border border-gray-200 text-gray-900 rounded-xl px-4 py-3 focus:ring-2 focus:ring-[#EC3237] focus:border-transparent outline-none transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Price Starts From</label>
                            <input type="text" name="price_start" id="edit_price_start" required class="w-full bg-gray-50 border border-gray-200 text-gray-900 rounded-xl px-4 py-3 focus:ring-2 focus:ring-[#EC3237] focus:border-transparent outline-none transition-all">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Short Description</label>
                        <textarea name="short_desc" id="edit_short_desc" required rows="2" class="w-full bg-gray-50 border border-gray-200 text-gray-900 rounded-xl px-4 py-3 focus:ring-2 focus:ring-[#EC3237] focus:border-transparent outline-none transition-all"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Service Details</label>
                        <textarea name="details" id="edit_details" required rows="4" class="w-full bg-gray-50 border border-gray-200 text-gray-900 rounded-xl px-4 py-3 focus:ring-2 focus:ring-[#EC3237] focus:border-transparent outline-none transition-all"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Key Specialities (Comma Separated)</label>
                        <input type="text" name="key_specialities" id="edit_key_specialities" required class="w-full bg-gray-50 border border-gray-200 text-gray-900 rounded-xl px-4 py-3 focus:ring-2 focus:ring-[#EC3237] focus:border-transparent outline-none transition-all">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Existing Images (Click 'X' to remove)</label>
                        <div id="existing_images_container" class="flex flex-wrap gap-4 bg-gray-50 p-4 border border-gray-200 rounded-xl">
                            </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Add More Images</label>
                        <div class="relative border-2 border-dashed border-gray-300 rounded-2xl p-6 text-center hover:bg-gray-50 transition-colors">
                            <input type="file" name="new_images[]" multiple accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                            <i class="fa-solid fa-cloud-arrow-up text-3xl text-gray-400 mb-2"></i>
                            <p class="text-sm text-gray-500 font-medium">Click or drag new images to add</p>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-gray-100 flex justify-end gap-3">
                        <button type="button" onclick="toggleModal('editServiceModal')" class="px-6 py-3 rounded-xl font-bold text-gray-600 bg-gray-100 hover:bg-gray-200 transition-colors">Cancel</button>
                        <button type="submit" name="update_service" class="bg-blue-600 text-white px-8 py-3 rounded-xl font-bold shadow-lg shadow-blue-500/30 hover:bg-blue-700 transition-all">Update Service</button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <script>
        const servicesData = <?php echo json_encode($services); ?>;
    </script>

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

        function openEditModal(id) {
            // Find the service from the injected data array
            const service = servicesData.find(s => s.id == id);
            if(!service) return;

            // Populate Text Fields
            document.getElementById('edit_service_id').value = service.id;
            document.getElementById('edit_service_name').value = service.service_name;
            document.getElementById('edit_price_start').value = service.price_start;
            document.getElementById('edit_short_desc').value = service.short_desc;
            document.getElementById('edit_details').value = service.details;
            document.getElementById('edit_key_specialities').value = service.key_specialities;

            // Populate Existing Images & Handle Removals
            const imagesContainer = document.getElementById('existing_images_container');
            imagesContainer.innerHTML = ''; // clear previous
            
            let imagesArray = [];
            try {
                imagesArray = JSON.parse(service.images) || [];
            } catch(e) {}

            if(imagesArray.length === 0) {
                imagesContainer.innerHTML = '<p class="text-sm text-gray-400 italic">No images currently uploaded.</p>';
            } else {
                imagesArray.forEach((imgPath, index) => {
                    // Create wrapper
                    const imgDiv = document.createElement('div');
                    imgDiv.className = 'relative group w-24 h-24 rounded-lg overflow-hidden shadow-sm border border-gray-200';
                    
                    // Create image element
                    imgDiv.innerHTML = `
                        <img src="../${imgPath}" alt="Service Image" class="w-full h-full object-cover">
                        <input type="hidden" name="kept_images[]" value="${imgPath}">
                        
                        <button type="button" 
                                class="absolute inset-0 bg-red-500/80 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity text-white" 
                                onclick="this.parentElement.remove(); checkEmptyImages();">
                            <i class="fa-solid fa-trash-can text-lg"></i>
                        </button>
                    `;
                    imagesContainer.appendChild(imgDiv);
                });
            }

            // Show Modal
            toggleModal('editServiceModal');
        }

        // Helper function in case user deletes all images from UI
        function checkEmptyImages() {
            const container = document.getElementById('existing_images_container');
            if(container.children.length === 0) {
                container.innerHTML = '<p class="text-sm text-gray-400 italic">All existing images removed. Please upload new ones below.</p>';
            }
        }
    </script>
</body>
</html>