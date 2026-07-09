<?php
// Include Database connection
require_once 'config/db.php';

$success = false;
$error = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_booking'])) {
    
    // Sanitize user inputs using MySQLi
    $name = mysqli_real_escape_string($conn, $_POST['name'] ?? '');
    $phone = mysqli_real_escape_string($conn, $_POST['phone'] ?? '');
    $email = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
    $subject = mysqli_real_escape_string($conn, $_POST['subject'] ?? 'Room Booking');
    
    // Handle Date (Auto-appends current running year)
    $day = mysqli_real_escape_string($conn, $_POST['day'] ?? '');
    $month = mysqli_real_escape_string($conn, $_POST['month'] ?? '');
    $currentYear = date('Y');
    
    $user_message = mysqli_real_escape_string($conn, $_POST['message'] ?? '');
    
    // Format the final message to include the date since there is no separate date column
    $final_message = "Preferred Booking Date: " . $day . " " . $month . " " . $currentYear . "\n\nAdditional Message: " . $user_message;
    
    // Insert into hotel_contacts using exact table structure
    $query = "INSERT INTO `hotel_contacts` (`name`, `phone`, `email`, `subject`, `message`, `status`) 
              VALUES ('$name', '$phone', '$email', '$subject', '$final_message', 'Pending')";
              
    if (mysqli_query($conn, $query)) {
        $success = true;
    } else {
        $error = true;
    }
}
?>

<script>
    if (tailwind && tailwind.config && tailwind.config.theme) {
        tailwind.config.theme.extend.colors['hotel-red'] = '#ED3237';
        tailwind.config.theme.extend.colors['hotel-dark-red'] = '#D32B31';
        tailwind.config.theme.extend.colors['hotel-dark'] = '#1A1A1A';
    }
</script>

<style>
    /* Enforcing clean SaaS-style typography */
    body {
        font-family: 'Montserrat', sans-serif;
    }
</style>

<div id="global-booking-modal" class="fixed inset-0 bg-black/70 backdrop-blur-md z-[10000] hidden items-center justify-center p-4 w-full h-full">
    
    <div class="bg-white w-full max-w-lg rounded shadow-lg z-20 relative transform transition-all duration-300 max-h-[95vh] overflow-y-auto">
        
        <button type="button" onclick="closeBookingModal()" class="absolute top-4 right-5 text-gray-400 hover:text-hotel-red transition-colors text-xl focus:outline-none">
            <span class="fa-solid fa-xmark"></span>
        </button>

        <div class="px-8 py-5 border-b border-gray-100 text-center">
            <h2 class="font-sans text-xl font-bold text-hotel-dark uppercase tracking-wide">Book <span class="text-hotel-red">Now</span></h2>
            <p class="text-sm font-semibold text-gray-500 mt-1">Plan your stay or event with us.</p>
        </div>

        <div class="p-8">
            <?php if($success): ?>
                <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6 rounded">
                    <div class="flex items-center">
                        <span class="fa-solid fa-circle-check text-green-500 text-lg mr-3"></span>
                        <p class="text-sm font-bold text-green-700">Thank you! Your request has been submitted successfully.</p>
                    </div>
                    <div class="mt-4 text-center">
                        <button type="button" onclick="closeBookingModal()" class="inline-block bg-hotel-dark text-white px-6 py-2 rounded text-sm font-bold hover:bg-black transition-colors">Close</button>
                    </div>
                </div>
            <?php else: ?>
                
                <?php if($error): ?>
                    <div class="bg-red-50 border-l-4 border-hotel-red p-4 mb-6 rounded text-sm font-bold text-hotel-red">
                        Something went wrong. Please try again.
                    </div>
                <?php endif; ?>

                <form action="" method="POST" class="space-y-4">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1 uppercase tracking-wide">Full Name <span class="text-hotel-red">*</span></label>
                            <input type="text" name="name" required class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:border-hotel-red focus:ring-1 focus:ring-hotel-red transition-colors" placeholder="John Doe">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1 uppercase tracking-wide">Phone No. <span class="text-hotel-red">*</span></label>
                            <input type="tel" name="phone" required class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:border-hotel-red focus:ring-1 focus:ring-hotel-red transition-colors" placeholder="e.g. 8873009933">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1 uppercase tracking-wide">Email Address <span class="text-gray-400 normal-case">(Optional)</span></label>
                        <input type="email" name="email" class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:border-hotel-red focus:ring-1 focus:ring-hotel-red transition-colors" placeholder="john@example.com">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1 uppercase tracking-wide">Purpose of Visit <span class="text-hotel-red">*</span></label>
                        <select name="subject" required class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:border-hotel-red focus:ring-1 focus:ring-hotel-red transition-colors bg-white">
                            <option value="" disabled selected>Select an option</option>
                            <option value="Room Booking">Room Booking</option>
                            <option value="Banquet Hall Booking">Banquet Hall Booking</option>
                            <option value="Conference Meeting">Conference / Corporate Meeting</option>
                            <option value="Restaurant / Dining">Restaurant / Dining</option>
                            <option value="Other">Other Enquiry</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1 uppercase tracking-wide">Preferred Date <span class="text-hotel-red">*</span></label>
                        <div class="flex gap-4">
                            <select name="day" required class="w-1/2 border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:border-hotel-red bg-white">
                                <option value="" disabled selected>Day</option>
                                <script>
                                    for(let i=1; i<=31; i++) {
                                        document.write(`<option value="${i}">${i}</option>`);
                                    }
                                </script>
                            </select>
                            
                            <select name="month" required class="w-1/2 border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:border-hotel-red bg-white">
                                <option value="" disabled selected>Month</option>
                                <option value="January">January</option>
                                <option value="February">February</option>
                                <option value="March">March</option>
                                <option value="April">April</option>
                                <option value="May">May</option>
                                <option value="June">June</option>
                                <option value="July">July</option>
                                <option value="August">August</option>
                                <option value="September">September</option>
                                <option value="October">October</option>
                                <option value="November">November</option>
                                <option value="December">December</option>
                            </select>
                        </div>
                        <p class="text-[10px] text-gray-500 mt-1 font-bold">Year will be auto-set to <?php echo date('Y'); ?></p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1 uppercase tracking-wide">Message <span class="text-gray-400 normal-case">(Optional)</span></label>
                        <textarea name="message" rows="2" class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:border-hotel-red focus:ring-1 focus:ring-hotel-red transition-colors resize-none" placeholder="Any special requests?"></textarea>
                    </div>

                    <div class="pt-2">
                        <button type="submit" name="submit_booking" class="w-full bg-hotel-red text-white font-bold py-2.5 rounded shadow-sm hover:bg-hotel-dark-red transition duration-300 uppercase tracking-wider text-sm">
                            Submit Request
                        </button>
                    </div>

                </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    function openBookingModal(e) {
        if(e) e.preventDefault();
        const modal = document.getElementById('global-booking-modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        
        // Hide mobile dropdown if it is open
        const mobileDropdown = document.getElementById('navbar-hotel-madhuvan-mobile-dropdown');
        if(mobileDropdown && !mobileDropdown.classList.contains('hidden')) {
            mobileDropdown.classList.add('hidden');
            const menuIcon = document.getElementById('navbar-hotel-madhuvan-menu-icon');
            if(menuIcon) {
                menuIcon.classList.remove('fa-xmark');
                menuIcon.classList.add('fa-bars');
            }
        }
    }

    function closeBookingModal() {
        const modal = document.getElementById('global-booking-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.addEventListener('DOMContentLoaded', () => {
        let shouldOpen = false;
        let autoClose = false;
        let autoCloseTimer = null;

        // Fetch PHP statuses
        const isSuccess = <?php echo $success ? 'true' : 'false'; ?>;
        const isError = <?php echo $error ? 'true' : 'false'; ?>;
        
        // Check current page
        const currentPage = "<?php echo str_replace('.php', '', basename($_SERVER['PHP_SELF'])); ?>";

        if (isSuccess || isError) {
            shouldOpen = true; // Always show to display success/error message
        } else if (currentPage === 'index' || currentPage === 'rooms' || currentPage === '') {
            shouldOpen = true; // Auto-show on these pages
            autoClose = true;  // Enable 5-second auto close
        }

        // Function to abort the auto-closing if user interacts
        function cancelAutoClose() {
            if (autoCloseTimer) {
                clearTimeout(autoCloseTimer);
                autoCloseTimer = null;
            }
        }

        if (shouldOpen) {
            openBookingModal();
            
            // Apply logic: Close in 5 seconds only if it's not a success/error state
            if (autoClose && !isSuccess && !isError) {
                autoCloseTimer = setTimeout(() => {
                    closeBookingModal();
                }, 5000); 

                // Attach event listeners to stop the timer when the user clicks or types in the form
                const bookingForm = document.querySelector('#global-booking-modal form');
                if (bookingForm) {
                    bookingForm.addEventListener('click', cancelAutoClose);
                    bookingForm.addEventListener('input', cancelAutoClose);
                    bookingForm.addEventListener('focusin', cancelAutoClose);
                }
            }
        }
    });
</script>