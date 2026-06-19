<?php
// Include MySQLi database connection
require_once '../config/db.php';

// Directory for uploads
$upload_dir = '../uploads/hero-banner/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// 1. Handle Add Banner Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_banner'])) {
    $heading = mysqli_real_escape_string($conn, $_POST['heading']);
    $sub_heading = mysqli_real_escape_string($conn, $_POST['sub_heading']);
    
    if (isset($_FILES['banner_image']) && $_FILES['banner_image']['error'] == 0) {
        $image_name = time() . '_' . preg_replace("/[^a-zA-Z0-9.]/", "_", $_FILES['banner_image']['name']);
        $target_file = $upload_dir . $image_name;
        
        if (move_uploaded_file($_FILES['banner_image']['tmp_name'], $target_file)) {
            $db_path = 'uploads/hero-banner/' . $image_name;
            $insert_query = "INSERT INTO hero_banners (image_path, heading, sub_heading) VALUES ('$db_path', '$heading', '$sub_heading')";
            mysqli_query($conn, $insert_query);
            
            header("Location: manage_hero.php");
            exit();
        }
    }
}

// 2. Handle Edit Banner Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_banner'])) {
    $id = (int)$_POST['edit_id'];
    $heading = mysqli_real_escape_string($conn, $_POST['heading']);
    $sub_heading = mysqli_real_escape_string($conn, $_POST['sub_heading']);
    
    // Check if a new image was uploaded
    if (isset($_FILES['banner_image']) && $_FILES['banner_image']['error'] == 0) {
        $image_name = time() . '_edit_' . preg_replace("/[^a-zA-Z0-9.]/", "_", $_FILES['banner_image']['name']);
        $target_file = $upload_dir . $image_name;
        
        if (move_uploaded_file($_FILES['banner_image']['tmp_name'], $target_file)) {
            $db_path = 'uploads/hero-banner/' . $image_name;
            
            // Delete old image file
            $old_query = "SELECT image_path FROM hero_banners WHERE id = $id";
            $old_res = mysqli_query($conn, $old_query);
            if ($old_row = mysqli_fetch_assoc($old_res)) {
                $old_file = '../' . $old_row['image_path'];
                if (file_exists($old_file) && is_file($old_file)) {
                    unlink($old_file);
                }
            }
            
            // Update with new image
            $update_query = "UPDATE hero_banners SET heading='$heading', sub_heading='$sub_heading', image_path='$db_path' WHERE id=$id";
            mysqli_query($conn, $update_query);
        }
    } else {
        // Update text only, keep existing image
        $update_query = "UPDATE hero_banners SET heading='$heading', sub_heading='$sub_heading' WHERE id=$id";
        mysqli_query($conn, $update_query);
    }
    
    header("Location: manage_hero.php");
    exit();
}

// 3. Handle Delete Request
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    // Fetch image path to delete the physical file
    $fetch_query = "SELECT image_path FROM hero_banners WHERE id = $id";
    $fetch_res = mysqli_query($conn, $fetch_query);
    if ($row = mysqli_fetch_assoc($fetch_res)) {
        $file_to_delete = '../' . $row['image_path'];
        if (file_exists($file_to_delete) && is_file($file_to_delete)) {
            unlink($file_to_delete);
        }
        
        // Delete from database
        $delete_query = "DELETE FROM hero_banners WHERE id = $id";
        mysqli_query($conn, $delete_query);
    }
    
    header("Location: manage_hero.php");
    exit();
}

// Fetch All Banners
$query = "SELECT * FROM hero_banners ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Hero Banners</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        body { background-color: #F3F4F6; font-family: 'Montserrat', sans-serif; overflow-x: hidden !important; }
        * { font-style: normal !important; }
    </style>
</head>
<body class="text-gray-800 antialiased">

    <div class="max-w-[1400px] mx-auto px-6 py-10">
        
        <div class="flex justify-between items-center bg-white p-5 rounded shadow-sm border border-gray-200 mb-6">
            <div>
                <h1 class="text-xl font-bold text-gray-900">Hero Section Management</h1>
            </div>
            <button onclick="toggleModal('addBannerModal')" class="bg-[#ED3237] text-white px-5 py-2.5 rounded font-semibold text-[14px] hover:bg-[#D32B31] transition duration-300 shadow-sm">
                + Add New Banner
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <div class="bg-white rounded shadow-sm border border-gray-200 overflow-hidden flex flex-col">
                        <img src="../<?php echo htmlspecialchars($row['image_path']); ?>" alt="Banner" class="w-full h-48 object-cover border-b border-gray-100">
                        <div class="p-4 flex-grow">
                            <h3 class="font-bold text-[16px] text-gray-900 mb-1"><?php echo htmlspecialchars($row['heading']); ?></h3>
                            <p class="text-[14px] text-gray-600 mb-4"><?php echo htmlspecialchars($row['sub_heading']); ?></p>
                        </div>
                        <div class="p-4 pt-0 flex gap-3 border-t border-gray-100 mt-auto pt-4">
                            <button onclick="openEditModal(<?php echo $row['id']; ?>, '<?php echo htmlspecialchars(addslashes($row['heading'])); ?>', '<?php echo htmlspecialchars(addslashes($row['sub_heading'])); ?>')" class="flex-1 bg-gray-100 text-gray-800 px-3 py-2 rounded font-bold text-[13px] hover:bg-gray-200 transition text-center">
                                Edit / Replace
                            </button>
                            <a href="manage_hero.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this banner?');" class="flex-1 bg-red-50 text-[#ED3237] border border-red-100 px-3 py-2 rounded font-bold text-[13px] hover:bg-red-100 transition text-center">
                                Delete
                            </a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-span-full bg-white p-10 text-center rounded border border-gray-200">
                    <p class="text-gray-500 font-semibold text-[15px]">No banners added yet.</p>
                </div>
            <?php endif; ?>
        </div>

    </div>

    <div id="addBannerModal" class="fixed inset-0 bg-black/60 z-50 hidden flex justify-center items-center backdrop-blur-sm">
        <div class="bg-white rounded-md shadow-lg w-full max-w-lg p-6 relative">
            <div class="flex justify-between items-center mb-5 border-b pb-3">
                <h2 class="text-lg font-bold text-gray-900">Add New Banner</h2>
                <button onclick="toggleModal('addBannerModal')" class="text-gray-400 hover:text-gray-800 text-2xl leading-none">&times;</button>
            </div>
            <form action="manage_hero.php" method="POST" enctype="multipart/form-data" class="space-y-4">
                <div>
                    <label class="block text-[14px] font-semibold text-gray-700 mb-1">Banner Image</label>
                    <input type="file" name="banner_image" required accept="image/*" class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:border-[#ED3237] text-[14px]">
                    <p class="text-[12px] text-[#ED3237] mt-1 font-semibold">Recommended image size: 1920x1080 pixels</p>
                </div>
                <div>
                    <label class="block text-[14px] font-semibold text-gray-700 mb-1">Heading</label>
                    <input type="text" name="heading" required class="w-full border border-gray-300 p-2.5 rounded focus:outline-none focus:border-[#ED3237] text-[14px]" placeholder="Enter main heading">
                </div>
                <div>
                    <label class="block text-[14px] font-semibold text-gray-700 mb-1">Sub Heading</label>
                    <input type="text" name="sub_heading" required class="w-full border border-gray-300 p-2.5 rounded focus:outline-none focus:border-[#ED3237] text-[14px]" placeholder="Enter sub heading">
                </div>
                <div class="pt-4 flex justify-end gap-3 border-t">
                    <button type="button" onclick="toggleModal('addBannerModal')" class="bg-gray-100 text-gray-800 px-5 py-2.5 rounded font-bold text-[14px] hover:bg-gray-200 transition">Cancel</button>
                    <button type="submit" name="add_banner" class="bg-[#ED3237] text-white px-5 py-2.5 rounded font-bold text-[14px] hover:bg-[#D32B31] transition shadow-sm">Save Banner</button>
                </div>
            </form>
        </div>
    </div>

    <div id="editBannerModal" class="fixed inset-0 bg-black/60 z-50 hidden flex justify-center items-center backdrop-blur-sm">
        <div class="bg-white rounded-md shadow-lg w-full max-w-lg p-6 relative">
            <div class="flex justify-between items-center mb-5 border-b pb-3">
                <h2 class="text-lg font-bold text-gray-900">Edit / Replace Banner</h2>
                <button onclick="toggleModal('editBannerModal')" class="text-gray-400 hover:text-gray-800 text-2xl leading-none">&times;</button>
            </div>
            <form action="manage_hero.php" method="POST" enctype="multipart/form-data" class="space-y-4">
                <input type="hidden" name="edit_id" id="edit_id">
                
                <div>
                    <label class="block text-[14px] font-semibold text-gray-700 mb-1">Replace Image (Optional)</label>
                    <input type="file" name="banner_image" accept="image/*" class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:border-[#ED3237] text-[14px]">
                    <p class="text-[12px] text-gray-500 mt-1 font-semibold">Leave empty to keep the current image.</p>
                </div>
                <div>
                    <label class="block text-[14px] font-semibold text-gray-700 mb-1">Heading</label>
                    <input type="text" name="heading" id="edit_heading" required class="w-full border border-gray-300 p-2.5 rounded focus:outline-none focus:border-[#ED3237] text-[14px]">
                </div>
                <div>
                    <label class="block text-[14px] font-semibold text-gray-700 mb-1">Sub Heading</label>
                    <input type="text" name="sub_heading" id="edit_sub_heading" required class="w-full border border-gray-300 p-2.5 rounded focus:outline-none focus:border-[#ED3237] text-[14px]">
                </div>
                <div class="pt-4 flex justify-end gap-3 border-t">
                    <button type="button" onclick="toggleModal('editBannerModal')" class="bg-gray-100 text-gray-800 px-5 py-2.5 rounded font-bold text-[14px] hover:bg-gray-200 transition">Cancel</button>
                    <button type="submit" name="edit_banner" class="bg-[#1A1A1A] text-white px-5 py-2.5 rounded font-bold text-[14px] hover:bg-black transition shadow-sm">Update Banner</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleModal(modalID) {
            const modal = document.getElementById(modalID);
            modal.classList.toggle('hidden');
        }

        function openEditModal(id, heading, subHeading) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_heading').value = heading;
            document.getElementById('edit_sub_heading').value = subHeading;
            toggleModal('editBannerModal');
        }
    </script>
</body>
</html>