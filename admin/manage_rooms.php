<?php
// Include Database (Adjust path if needed)
require_once '../config/db.php';

// Handle Form Submission for Adding Room
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_room'])) {
    $room_name = mysqli_real_escape_string($conn, $_POST['room_name']);
    $short_desc = mysqli_real_escape_string($conn, $_POST['short_desc']);
    $long_desc = mysqli_real_escape_string($conn, $_POST['long_desc']);
    $details = mysqli_real_escape_string($conn, $_POST['details']);
    $amenities = mysqli_real_escape_string($conn, $_POST['amenities']);
    $price_per_day = mysqli_real_escape_string($conn, $_POST['price_per_day']);
    
    // Image Upload Logic
    $uploadDir = '../uploads/rooms/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $uploadedImages = [];
    if (!empty($_FILES['room_images']['name'][0])) {
        foreach ($_FILES['room_images']['name'] as $key => $imageName) {
            $tmpName = $_FILES['room_images']['tmp_name'][$key];
            $ext = pathinfo($imageName, PATHINFO_EXTENSION);
            $newName = uniqid('room_') . '.' . $ext;
            $targetFilePath = $uploadDir . $newName;

            if (move_uploaded_file($tmpName, $targetFilePath)) {
                // Store path relative to root directory for easy frontend access
                $uploadedImages[] = 'uploads/rooms/' . $newName; 
            }
        }
    }

    $images_json = json_encode($uploadedImages);

    // Insert into DB
    $query = "INSERT INTO hotel_rooms (room_name, short_desc, long_desc, details, amenities, price_per_day, images) 
              VALUES ('$room_name', '$short_desc', '$long_desc', '$details', '$amenities', '$price_per_day', '$images_json')";
    
    mysqli_query($conn, $query);
    header("Location: manage_rooms.php");
    exit();
}

// Handle Form Submission for Editing Room
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_room'])) {
    $room_id = mysqli_real_escape_string($conn, $_POST['room_id']);
    $room_name = mysqli_real_escape_string($conn, $_POST['room_name']);
    $short_desc = mysqli_real_escape_string($conn, $_POST['short_desc']);
    $long_desc = mysqli_real_escape_string($conn, $_POST['long_desc']);
    $details = mysqli_real_escape_string($conn, $_POST['details']);
    $amenities = mysqli_real_escape_string($conn, $_POST['amenities']);
    $price_per_day = mysqli_real_escape_string($conn, $_POST['price_per_day']);
    
    $updateImageQuery = "";
    
    // Check if new images are uploaded
    if (!empty($_FILES['edit_room_images']['name'][0])) {
        // Delete old images from folder first
        $imgQuery = "SELECT images FROM hotel_rooms WHERE id = '$room_id'";
        $imgResult = mysqli_query($conn, $imgQuery);
        if ($imgRow = mysqli_fetch_assoc($imgResult)) {
            $oldImages = json_decode($imgRow['images'], true);
            if (!empty($oldImages)) {
                foreach ($oldImages as $oldImg) {
                    $oldImgPath = '../' . $oldImg;
                    if (file_exists($oldImgPath)) {
                        unlink($oldImgPath);
                    }
                }
            }
        }

        // Upload new images
        $uploadDir = '../uploads/rooms/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $uploadedImages = [];
        foreach ($_FILES['edit_room_images']['name'] as $key => $imageName) {
            $tmpName = $_FILES['edit_room_images']['tmp_name'][$key];
            $ext = pathinfo($imageName, PATHINFO_EXTENSION);
            $newName = uniqid('room_') . '.' . $ext;
            $targetFilePath = $uploadDir . $newName;

            if (move_uploaded_file($tmpName, $targetFilePath)) {
                $uploadedImages[] = 'uploads/rooms/' . $newName; 
            }
        }
        $images_json = json_encode($uploadedImages);
        $updateImageQuery = ", images = '$images_json'";
    }

    // Update DB
    $query = "UPDATE hotel_rooms SET 
                room_name = '$room_name', 
                short_desc = '$short_desc', 
                long_desc = '$long_desc', 
                details = '$details', 
                amenities = '$amenities', 
                price_per_day = '$price_per_day'
                $updateImageQuery 
              WHERE id = '$room_id'";
    
    mysqli_query($conn, $query);
    header("Location: manage_rooms.php");
    exit();
}

// Handle Room Deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_room'])) {
    $room_id = mysqli_real_escape_string($conn, $_POST['room_id']);
    
    // Fetch images to delete from folder
    $imgQuery = "SELECT images FROM hotel_rooms WHERE id = '$room_id'";
    $imgResult = mysqli_query($conn, $imgQuery);
    if ($imgRow = mysqli_fetch_assoc($imgResult)) {
        $images = json_decode($imgRow['images'], true);
        if (!empty($images)) {
            foreach ($images as $imgPath) {
                $fullPath = '../' . $imgPath;
                if (file_exists($fullPath)) {
                    unlink($fullPath); // Delete actual file
                }
            }
        }
    }

    // Delete record from DB
    $deleteQuery = "DELETE FROM hotel_rooms WHERE id = '$room_id'";
    mysqli_query($conn, $deleteQuery);
    
    header("Location: manage_rooms.php");
    exit();
}

// Fetch Rooms
$fetchQuery = "SELECT * FROM hotel_rooms ORDER BY id DESC";
$result = mysqli_query($conn, $fetchQuery);
$rooms = [];
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $rooms[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Hotel Rooms | Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Montserrat', sans-serif; background-color: #F8FAFC; overflow-x: clip !important; }
        .modal-scrollbar::-webkit-scrollbar { width: 6px; }
        .modal-scrollbar::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 10px; }
    </style>
</head>
<body class="antialiased text-slate-800 pb-20">

    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10 mt-10">
        
        <div class="flex flex-col sm:flex-row justify-between items-center bg-white p-6 rounded-3xl shadow-sm border border-slate-100" data-aos="fade-down">
            <div>
                <h1 class="font-serif text-3xl font-extrabold text-slate-900">Manage Rooms</h1>
                <p class="text-sm text-slate-500 mt-1">Add and organize your hotel accommodations.</p>
            </div>
            <button onclick="toggleModal('addRoomModal')" class="mt-4 sm:mt-0 bg-[#EC3237] text-white px-6 py-3.5 rounded-2xl font-bold shadow-lg shadow-red-500/30 hover:bg-[#D32B31] transition-all flex items-center gap-2 transform hover:-translate-y-0.5">
                <i class="fa-solid fa-plus"></i> Add New Room
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8 mt-10">
            <?php foreach($rooms as $index => $room): 
                $images = json_decode($room['images'], true);
                $coverImage = !empty($images) ? '../' . $images[0] : 'https://placehold.co/600x400?text=No+Image';
            ?>
            <div class="bg-white rounded-3xl overflow-hidden shadow-md border border-slate-100 hover:shadow-2xl transition-shadow duration-300 group flex flex-col" data-aos="fade-up" data-aos-delay="<?php echo ($index % 3) * 100; ?>">
                <div class="relative w-full h-56 overflow-hidden flex-shrink-0">
                    <img src="<?php echo htmlspecialchars($coverImage); ?>" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500">
                </div>
                <div class="p-6 flex flex-col flex-grow">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="font-serif text-xl font-bold text-slate-900"><?php echo htmlspecialchars($room['room_name']); ?></h3>
                        <span class="text-[#EC3237] font-bold text-lg whitespace-nowrap ml-2"><?php echo htmlspecialchars($room['price_per_day']); ?></span>
                    </div>
                    <p class="text-slate-500 text-sm line-clamp-2 mb-4 leading-relaxed flex-grow"><?php echo htmlspecialchars($room['short_desc']); ?></p>
                    
                    <div class="flex items-center justify-between border-t pt-4 border-slate-100">
                        <div class="flex items-center gap-2 text-xs font-semibold text-slate-600">
                            <i class="fa-solid fa-image text-slate-400"></i> <?php echo count($images ?? []); ?> Images
                        </div>
                        
                        <div class="flex items-center gap-2">
                            <button onclick="openEditModal(this)" data-room="<?php echo htmlspecialchars(json_encode($room), ENT_QUOTES, 'UTF-8'); ?>" class="bg-slate-100 text-slate-600 hover:bg-blue-100 hover:text-blue-600 px-3 py-1.5 rounded-lg text-sm font-bold transition-colors">
                                <i class="fa-solid fa-pen-to-square"></i> Edit
                            </button>
                            
                            <form action="" method="POST" class="inline-block m-0 p-0" onsubmit="return confirm('Are you sure you want to completely delete this room? This will also remove the images permanently.');">
                                <input type="hidden" name="room_id" value="<?php echo $room['id']; ?>">
                                <button type="submit" name="delete_room" class="bg-slate-100 text-slate-600 hover:bg-rose-100 hover:text-rose-600 px-3 py-1.5 rounded-lg text-sm font-bold transition-colors">
                                    <i class="fa-solid fa-trash-can"></i> Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            
            <?php if(empty($rooms)): ?>
                <div class="col-span-full flex flex-col items-center justify-center py-20 text-slate-400 bg-white rounded-3xl border border-dashed border-slate-200">
                    <i class="fa-solid fa-bed text-6xl mb-4 text-slate-300"></i>
                    <p class="text-lg font-medium">No rooms added yet. Click 'Add New Room' to begin.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div id="addRoomModal" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4 opacity-0 transition-opacity duration-300">
        <div class="bg-white w-full max-w-4xl rounded-[2rem] shadow-2xl overflow-hidden transform scale-95 transition-transform duration-300 flex flex-col max-h-[90vh]">
            
            <div class="px-8 py-6 border-b border-slate-100 flex justify-between items-center bg-slate-50">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-red-50 flex items-center justify-center text-[#EC3237]"><i class="fa-solid fa-bed"></i></div>
                    <h2 class="font-serif text-2xl font-bold text-slate-900">Add New Room</h2>
                </div>
                <button type="button" onclick="toggleModal('addRoomModal')" class="w-8 h-8 flex items-center justify-center rounded-full bg-slate-200 text-slate-500 hover:bg-rose-100 hover:text-rose-600 transition-colors">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="p-8 overflow-y-auto modal-scrollbar">
                <form action="" method="POST" enctype="multipart/form-data" class="space-y-6">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Room Name</label>
                            <input type="text" name="room_name" required class="w-full bg-slate-50 border border-slate-200 text-slate-900 rounded-xl px-4 py-3 focus:ring-2 focus:ring-[#EC3237] focus:border-transparent outline-none transition-all" placeholder="e.g. Presidential Suite">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Price Per Day</label>
                            <input type="text" name="price_per_day" required class="w-full bg-slate-50 border border-slate-200 text-slate-900 rounded-xl px-4 py-3 focus:ring-2 focus:ring-[#EC3237] focus:border-transparent outline-none transition-all" placeholder="e.g. ₹ 4,500">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Short Description</label>
                        <input type="text" name="short_desc" required class="w-full bg-slate-50 border border-slate-200 text-slate-900 rounded-xl px-4 py-3 focus:ring-2 focus:ring-[#EC3237] focus:border-transparent outline-none transition-all" placeholder="A brief 1 line summary...">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Long Description</label>
                        <textarea name="long_desc" required rows="3" class="w-full bg-slate-50 border border-slate-200 text-slate-900 rounded-xl px-4 py-3 focus:ring-2 focus:ring-[#EC3237] focus:border-transparent outline-none transition-all" placeholder="Detailed marketing copy for the room..."></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Room Specific Details (Size, Bed Type, etc.)</label>
                        <textarea name="details" required rows="2" class="w-full bg-slate-50 border border-slate-200 text-slate-900 rounded-xl px-4 py-3 focus:ring-2 focus:ring-[#EC3237] focus:border-transparent outline-none transition-all" placeholder="e.g. 400 sq.ft | King Size Bed | City View"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Amenities (Comma Separated)</label>
                        <input type="text" name="amenities" required class="w-full bg-slate-50 border border-slate-200 text-slate-900 rounded-xl px-4 py-3 focus:ring-2 focus:ring-[#EC3237] focus:border-transparent outline-none transition-all" placeholder="e.g. Free Wi-Fi, Mini Bar, AC, TV">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Upload Multiple Images</label>
                        <div class="relative border-2 border-dashed border-slate-300 rounded-2xl p-8 text-center hover:bg-slate-50 hover:border-[#EC3237] transition-all cursor-pointer">
                            <input type="file" name="room_images[]" multiple accept="image/*" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                            <i class="fa-solid fa-cloud-arrow-up text-4xl text-slate-400 mb-3"></i>
                            <p class="text-sm text-slate-600 font-bold">Click or drag images here to upload</p>
                            <p class="text-xs text-slate-400 mt-1">PNG, JPG up to 5MB</p>
                        </div>
                    </div>

                    <div class="pt-6 mt-4 border-t border-slate-100 flex justify-end gap-3">
                        <button type="button" onclick="toggleModal('addRoomModal')" class="px-6 py-3.5 rounded-xl font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors">Cancel</button>
                        <button type="submit" name="add_room" class="bg-[#EC3237] text-white px-8 py-3.5 rounded-xl font-bold shadow-lg shadow-red-500/30 hover:bg-[#D32B31] transition-all transform hover:-translate-y-0.5">Publish Room</button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <div id="editRoomModal" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4 opacity-0 transition-opacity duration-300">
        <div class="bg-white w-full max-w-4xl rounded-[2rem] shadow-2xl overflow-hidden transform scale-95 transition-transform duration-300 flex flex-col max-h-[90vh]">
            
            <div class="px-8 py-6 border-b border-slate-100 flex justify-between items-center bg-slate-50">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-blue-600"><i class="fa-solid fa-pen-to-square"></i></div>
                    <h2 class="font-serif text-2xl font-bold text-slate-900">Edit Room</h2>
                </div>
                <button type="button" onclick="toggleModal('editRoomModal')" class="w-8 h-8 flex items-center justify-center rounded-full bg-slate-200 text-slate-500 hover:bg-rose-100 hover:text-rose-600 transition-colors">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="p-8 overflow-y-auto modal-scrollbar">
                <form action="" method="POST" enctype="multipart/form-data" class="space-y-6">
                    <input type="hidden" name="room_id" id="edit_room_id">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Room Name</label>
                            <input type="text" name="room_name" id="edit_room_name" required class="w-full bg-slate-50 border border-slate-200 text-slate-900 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Price Per Day</label>
                            <input type="text" name="price_per_day" id="edit_price_per_day" required class="w-full bg-slate-50 border border-slate-200 text-slate-900 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none transition-all">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Short Description</label>
                        <input type="text" name="short_desc" id="edit_short_desc" required class="w-full bg-slate-50 border border-slate-200 text-slate-900 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none transition-all">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Long Description</label>
                        <textarea name="long_desc" id="edit_long_desc" required rows="3" class="w-full bg-slate-50 border border-slate-200 text-slate-900 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none transition-all"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Room Specific Details</label>
                        <textarea name="details" id="edit_details" required rows="2" class="w-full bg-slate-50 border border-slate-200 text-slate-900 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none transition-all"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Amenities (Comma Separated)</label>
                        <input type="text" name="amenities" id="edit_amenities" required class="w-full bg-slate-50 border border-slate-200 text-slate-900 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none transition-all">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Update Images (Leave blank to keep existing)</label>
                        <div class="relative border-2 border-dashed border-slate-300 rounded-2xl p-8 text-center hover:bg-slate-50 hover:border-blue-600 transition-all cursor-pointer">
                            <input type="file" name="edit_room_images[]" multiple accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                            <i class="fa-solid fa-images text-4xl text-slate-400 mb-3"></i>
                            <p class="text-sm text-slate-600 font-bold">Select new images to replace current ones</p>
                            <p class="text-xs text-slate-400 mt-1">PNG, JPG up to 5MB</p>
                        </div>
                    </div>

                    <div class="pt-6 mt-4 border-t border-slate-100 flex justify-end gap-3">
                        <button type="button" onclick="toggleModal('editRoomModal')" class="px-6 py-3.5 rounded-xl font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors">Cancel</button>
                        <button type="submit" name="edit_room" class="bg-blue-600 text-white px-8 py-3.5 rounded-xl font-bold shadow-lg shadow-blue-500/30 hover:bg-blue-700 transition-all transform hover:-translate-y-0.5">Save Changes</button>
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

        // Function to populate and open Edit Modal
        function openEditModal(buttonElement) {
            // Retrieve JSON string from data attribute and parse it back to a JS Object
            const roomData = JSON.parse(buttonElement.getAttribute('data-room'));
            
            // Populate inputs
            document.getElementById('edit_room_id').value = roomData.id;
            document.getElementById('edit_room_name').value = roomData.room_name;
            document.getElementById('edit_price_per_day').value = roomData.price_per_day;
            document.getElementById('edit_short_desc').value = roomData.short_desc;
            document.getElementById('edit_long_desc').value = roomData.long_desc;
            document.getElementById('edit_details').value = roomData.details;
            document.getElementById('edit_amenities').value = roomData.amenities;
            
            // Open Modal
            toggleModal('editRoomModal');
        }
    </script>
</body>
</html>