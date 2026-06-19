<?php
// Include Database (Adjust path if needed)
require_once '../config/db.php';

// Fetch all bookings
$fetchQuery = "SELECT * FROM hotel_bookings ORDER BY id DESC";
$result = mysqli_query($conn, $fetchQuery);
$bookings = [];
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $bookings[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Bookings | Admin Dashboard</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    
    <style>
        body { 
            font-family: 'Montserrat', sans-serif; 
            background-color: #F8FAFC; 
            overflow-x: clip !important; 
        }
        .modal-scrollbar::-webkit-scrollbar { width: 6px; }
        .modal-scrollbar::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 10px; }
        
        /* Subtle Background Pattern */
        .bg-pattern {
            background-image: radial-gradient(rgba(236, 50, 55, 0.05) 2px, transparent 2px);
            background-size: 30px 30px;
        }
    </style>
</head>
<body class="antialiased text-slate-800 pb-20 bg-pattern">

    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10 mt-10">
        
        <div class="flex flex-col sm:flex-row justify-between items-center bg-white p-6 md:p-8 rounded-[2rem] shadow-xl shadow-slate-200/40 border border-slate-100" data-aos="fade-down">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-full bg-red-50 flex items-center justify-center text-[#EC3237] text-xl shrink-0">
                    <i class="fa-solid fa-calendar-check"></i>
                </div>
                <div>
                    <h1 class="font-serif text-2xl md:text-3xl font-extrabold text-slate-900">Manage Reservations</h1>
                    <p class="text-sm text-slate-500 mt-1 font-medium">Overview of all guest bookings and payment statuses.</p>
                </div>
            </div>
            <div class="mt-4 sm:mt-0 bg-slate-50 border border-slate-200 px-5 py-2.5 rounded-xl font-bold text-slate-600 text-sm flex items-center gap-2 shadow-sm">
                <i class="fa-solid fa-chart-simple text-[#EC3237]"></i> Total: <?php echo count($bookings); ?> Bookings
            </div>
        </div>

        <div class="mt-8 bg-white rounded-[2rem] shadow-xl shadow-slate-200/40 border border-slate-100 overflow-hidden" data-aos="fade-up" data-aos-delay="100">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse whitespace-nowrap">
                    <thead>
                        <tr class="bg-slate-900 text-white text-[11px] md:text-xs uppercase tracking-wider">
                            <th class="px-6 py-5 font-bold rounded-tl-3xl">Booking ID</th>
                            <th class="px-6 py-5 font-bold">Guest Name</th>
                            <th class="px-6 py-5 font-bold">Room</th>
                            <th class="px-6 py-5 font-bold">Stay Dates</th>
                            <th class="px-6 py-5 font-bold">Amount</th>
                            <th class="px-6 py-5 font-bold">Status</th>
                            <th class="px-6 py-5 font-bold text-center rounded-tr-3xl">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        <?php foreach($bookings as $booking): 
                            // Determine Status Color
                            $status = $booking['payment_status'];
                            if (strpos($status, 'Success') !== false) {
                                $badgeClass = 'bg-emerald-100 text-emerald-700 border-emerald-200';
                                $icon = '<i class="fa-solid fa-circle-check"></i>';
                            } else {
                                $badgeClass = 'bg-amber-100 text-amber-700 border-amber-200';
                                $icon = '<i class="fa-solid fa-clock"></i>';
                            }
                        ?>
                        <tr class="hover:bg-slate-50 transition-colors group">
                            <td class="px-6 py-4 font-bold text-slate-800">
                                <?php echo htmlspecialchars($booking['booking_id']); ?>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-semibold text-slate-800"><?php echo htmlspecialchars($booking['guest_name']); ?></div>
                                <div class="text-xs text-slate-500 mt-0.5"><?php echo htmlspecialchars($booking['guest_phone']); ?></div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-semibold text-slate-700"><?php echo htmlspecialchars($booking['room_name']); ?></span>
                            </td>
                            <td class="px-6 py-4 text-xs font-medium text-slate-600">
                                <span class="text-emerald-600">In:</span> <?php echo date('d M Y', strtotime($booking['check_in'])); ?><br>
                                <span class="text-rose-600">Out:</span> <?php echo date('d M Y', strtotime($booking['check_out'])); ?>
                            </td>
                            <td class="px-6 py-4 font-extrabold text-[#EC3237]">
                                ₹ <?php echo number_format((int)$booking['total_price']); ?>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-bold border <?php echo $badgeClass; ?>">
                                    <?php echo $icon . ' ' . htmlspecialchars($status); ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <button onclick='openBookingModal(<?php echo json_encode($booking); ?>)' class="bg-white border border-slate-200 text-slate-600 hover:text-white hover:bg-[#EC3237] hover:border-[#EC3237] px-4 py-2 rounded-xl text-xs font-bold transition-all shadow-sm transform group-hover:-translate-y-0.5">
                                    <i class="fa-regular fa-eye"></i> View
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>

                        <?php if(empty($bookings)): ?>
                        <tr>
                            <td colspan="7" class="px-6 py-16 text-center text-slate-400">
                                <i class="fa-solid fa-folder-open text-4xl mb-3 text-slate-300 block"></i>
                                <p class="font-medium text-sm">No reservations found.</p>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="bookingModal" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4 opacity-0 transition-opacity duration-300">
        <div class="bg-white w-full max-w-3xl rounded-[2rem] shadow-2xl overflow-hidden transform scale-95 transition-transform duration-300 flex flex-col max-h-[90vh]">
            
            <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-900 text-white">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center text-[#EC3237]"><i class="fa-solid fa-receipt"></i></div>
                    <div>
                        <h2 class="font-serif text-lg md:text-xl font-bold">Booking Details</h2>
                        <p class="text-[10px] text-slate-400 uppercase tracking-widest font-semibold" id="m_booking_id">HM-XXXXXX</p>
                    </div>
                </div>
                <button onclick="closeModal()" class="w-8 h-8 flex items-center justify-center rounded-full bg-white/10 text-white hover:bg-[#EC3237] transition-colors">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="p-6 md:p-8 overflow-y-auto modal-scrollbar bg-[#F8FAFC]">
                
                <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm mb-6">
                    <h3 class="text-xs font-bold text-[#EC3237] uppercase tracking-wider mb-4 border-b border-slate-50 pb-2"><i class="fa-solid fa-bed mr-1"></i> Stay Information</h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="col-span-2">
                            <p class="text-[10px] text-slate-400 font-bold uppercase">Room</p>
                            <p class="font-bold text-slate-800 text-sm" id="m_room_name">-</p>
                        </div>
                        <div>
                            <p class="text-[10px] text-slate-400 font-bold uppercase">Check-in</p>
                            <p class="font-bold text-slate-800 text-sm" id="m_check_in">-</p>
                        </div>
                        <div>
                            <p class="text-[10px] text-slate-400 font-bold uppercase">Check-out</p>
                            <p class="font-bold text-slate-800 text-sm" id="m_check_out">-</p>
                        </div>
                        <div>
                            <p class="text-[10px] text-slate-400 font-bold uppercase">Adults</p>
                            <p class="font-bold text-slate-800 text-sm" id="m_adults">-</p>
                        </div>
                        <div>
                            <p class="text-[10px] text-slate-400 font-bold uppercase">Children</p>
                            <p class="font-bold text-slate-800 text-sm" id="m_children">-</p>
                        </div>
                        <div class="col-span-2">
                            <p class="text-[10px] text-slate-400 font-bold uppercase">Total Duration</p>
                            <p class="font-bold text-slate-800 text-sm bg-slate-100 px-2 py-0.5 rounded inline-block" id="m_total_days">- Nights</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm mb-6">
                    <h3 class="text-xs font-bold text-[#EC3237] uppercase tracking-wider mb-4 border-b border-slate-50 pb-2"><i class="fa-solid fa-user mr-1"></i> Guest Details</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <p class="text-[10px] text-slate-400 font-bold uppercase">Name</p>
                            <p class="font-bold text-slate-800 text-sm" id="m_guest_name">-</p>
                        </div>
                        <div>
                            <p class="text-[10px] text-slate-400 font-bold uppercase">Phone Number</p>
                            <p class="font-bold text-slate-800 text-sm" id="m_guest_phone">-</p>
                        </div>
                        <div class="sm:col-span-2">
                            <p class="text-[10px] text-slate-400 font-bold uppercase">Address</p>
                            <p class="font-semibold text-slate-600 text-sm" id="m_guest_address">-</p>
                        </div>
                        <div class="sm:col-span-2">
                            <p class="text-[10px] text-slate-400 font-bold uppercase">Purpose of Visit</p>
                            <p class="font-semibold text-slate-600 text-sm italic" id="m_visit_purpose">-</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">
                    <h3 class="text-xs font-bold text-[#EC3237] uppercase tracking-wider mb-4 border-b border-slate-50 pb-2"><i class="fa-solid fa-wallet mr-1"></i> Payment Summary</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-center">
                        <div>
                            <p class="text-[10px] text-slate-400 font-bold uppercase">Total Amount</p>
                            <p class="font-extrabold text-[#EC3237] text-xl" id="m_total_price">-</p>
                        </div>
                        <div>
                            <p class="text-[10px] text-slate-400 font-bold uppercase">Method</p>
                            <p class="font-bold text-slate-800 text-sm" id="m_payment_method">-</p>
                        </div>
                        <div>
                            <p class="text-[10px] text-slate-400 font-bold uppercase">Status</p>
                            <span class="inline-block px-2 py-1 rounded text-xs font-bold mt-1" id="m_payment_status">-</span>
                        </div>
                        <div class="sm:col-span-3 pt-3 border-t border-slate-50 mt-2" id="m_razorpay_box">
                            <p class="text-[10px] text-slate-400 font-bold uppercase">Razorpay Transaction ID</p>
                            <p class="font-mono text-slate-600 text-sm font-bold bg-slate-100 px-3 py-1 rounded mt-1 inline-block" id="m_razorpay_id">-</p>
                        </div>
                        <div class="sm:col-span-3">
                            <p class="text-[10px] text-slate-400 font-bold uppercase mt-2">Booked On</p>
                            <p class="font-semibold text-slate-500 text-xs" id="m_created_at">-</p>
                        </div>
                    </div>
                </div>

            </div>
            
            <div class="px-6 py-4 border-t border-slate-100 bg-white flex justify-end">
                <button onclick="closeModal()" class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-6 py-2.5 rounded-xl text-sm font-bold transition-colors">
                    Close Window
                </button>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ once: true, offset: 50 });

        const modal = document.getElementById('bookingModal');
        const modalBox = modal.querySelector('div');

        function formatDate(dateString) {
            const options = { day: '2-digit', month: 'short', year: 'numeric' };
            return new Date(dateString).toLocaleDateString('en-GB', options);
        }

        function formatCurrency(amount) {
            return '₹ ' + new Intl.NumberFormat('en-IN').format(amount);
        }

        function openBookingModal(data) {
            // Populate Data
            document.getElementById('m_booking_id').innerText = data.booking_id;
            document.getElementById('m_room_name').innerText = data.room_name;
            document.getElementById('m_check_in').innerText = formatDate(data.check_in);
            document.getElementById('m_check_out').innerText = formatDate(data.check_out);
            document.getElementById('m_adults').innerText = data.adults;
            document.getElementById('m_children').innerText = data.children;
            document.getElementById('m_total_days').innerText = data.total_days + (data.total_days > 1 ? " Nights" : " Night");
            
            document.getElementById('m_guest_name').innerText = data.guest_name;
            document.getElementById('m_guest_phone').innerText = data.guest_phone;
            document.getElementById('m_guest_address').innerText = data.guest_address || 'Not Provided';
            document.getElementById('m_visit_purpose').innerText = data.visit_purpose || 'Not Provided';

            document.getElementById('m_total_price').innerText = formatCurrency(data.total_price);
            document.getElementById('m_payment_method').innerText = data.payment_method;
            
            // Handle Status styling
            const statusEl = document.getElementById('m_payment_status');
            statusEl.innerText = data.payment_status;
            if (data.payment_status.includes('Success')) {
                statusEl.className = "inline-block px-2 py-1 rounded text-xs font-bold mt-1 bg-emerald-100 text-emerald-700 border border-emerald-200";
            } else {
                statusEl.className = "inline-block px-2 py-1 rounded text-xs font-bold mt-1 bg-amber-100 text-amber-700 border border-amber-200";
            }

            // Handle Razorpay ID visibility
            const rzpBox = document.getElementById('m_razorpay_box');
            if (data.razorpay_payment_id && data.razorpay_payment_id.trim() !== '') {
                rzpBox.style.display = 'block';
                document.getElementById('m_razorpay_id').innerText = data.razorpay_payment_id;
            } else {
                rzpBox.style.display = 'none';
            }

            document.getElementById('m_created_at').innerText = new Date(data.created_at).toLocaleString('en-GB');

            // Show Modal with Animation
            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                modalBox.classList.remove('scale-95');
            }, 10);
        }

        function closeModal() {
            modal.classList.add('opacity-0');
            modalBox.classList.add('scale-95');
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }
    </script>
</body>
</html>