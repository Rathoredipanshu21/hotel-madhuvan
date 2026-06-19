<?php
// Include Database connection
require_once '../config/db.php';

// --- 1. FETCH OVERALL STATISTICS ---

// Total Revenue (Only counting 'Paid' status)
$revQuery = mysqli_query($conn, "SELECT SUM(total_price) as total_revenue FROM hotel_bookings WHERE payment_status = 'Paid'");
$revenue = mysqli_fetch_assoc($revQuery)['total_revenue'] ?? 0;

// Total Bookings
$bookingsQuery = mysqli_query($conn, "SELECT COUNT(id) as total_bookings FROM hotel_bookings");
$totalBookings = mysqli_fetch_assoc($bookingsQuery)['total_bookings'] ?? 0;

// Total Rooms
$roomsQuery = mysqli_query($conn, "SELECT COUNT(id) as total_rooms FROM hotel_rooms");
$totalRooms = mysqli_fetch_assoc($roomsQuery)['total_rooms'] ?? 0;

// Pending Inquiries/Contacts
$inquiryQuery = mysqli_query($conn, "SELECT COUNT(id) as pending_inquiries FROM hotel_contacts WHERE status = 'Pending'");
$pendingInquiries = mysqli_fetch_assoc($inquiryQuery)['pending_inquiries'] ?? 0;

// --- 2. FETCH CHART DATA ---

// Bar Chart Data: Revenue over the last 6 months
$monthlyRevenueQuery = mysqli_query($conn, "
    SELECT DATE_FORMAT(created_at, '%b %Y') as month_name, SUM(total_price) as monthly_total 
    FROM hotel_bookings 
    WHERE payment_status = 'Paid'
    GROUP BY DATE_FORMAT(created_at, '%Y-%m') 
    ORDER BY created_at DESC 
    LIMIT 6
");
$barMonths = [];
$barRevenues = [];
if ($monthlyRevenueQuery) {
    while($row = mysqli_fetch_assoc($monthlyRevenueQuery)) {
        array_unshift($barMonths, $row['month_name']);
        array_unshift($barRevenues, $row['monthly_total']);
    }
}

// Doughnut Chart Data: Contact Inquiries by Subject
$subjectQuery = mysqli_query($conn, "
    SELECT subject, COUNT(id) as count 
    FROM hotel_contacts 
    GROUP BY subject
");
$pieSubjects = [];
$pieCounts = [];
if ($subjectQuery) {
    while($row = mysqli_fetch_assoc($subjectQuery)) {
        $pieSubjects[] = $row['subject'];
        $pieCounts[] = $row['count'];
    }
}

// --- 3. FETCH RECENT BOOKINGS FOR TABLE ---
$recentBookingsQuery = mysqli_query($conn, "
    SELECT booking_id, guest_name, room_name, check_in, total_price, payment_status 
    FROM hotel_bookings 
    ORDER BY created_at DESC 
    LIMIT 6
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium Admin Dashboard</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'hotel-red': '#ED3237',
                        'hotel-dark-red': '#D32B31',
                        'hotel-dark': '#1A1A1A',
                        'dash-bg': '#F8FAFC',
                    }
                }
            }
        }
    </script>

    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- AOS Animation CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            font-family: 'Montserrat', sans-serif;
            background-color: #F8FAFC; /* Clean, modern SaaS background */
            margin: 0;
            padding: 0;
        }
        /* Strict enforcement against italics to maintain a sharp, professional look */
        * { font-style: normal !important; }
        
        /* Custom Table Scrollbar */
        .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background-color: #CBD5E1; border-radius: 10px; }
        
        /* Premium Card Hover Effect */
        .stat-card {
            transition: all 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px -10px rgba(237, 50, 55, 0.15);
        }
        
        /* Icon Glow Effects */
        .icon-glow-red { box-shadow: 0 0 20px rgba(237, 50, 55, 0.3); }
        .icon-glow-blue { box-shadow: 0 0 20px rgba(59, 130, 246, 0.3); }
        .icon-glow-green { box-shadow: 0 0 20px rgba(16, 185, 129, 0.3); }
        .icon-glow-purple { box-shadow: 0 0 20px rgba(139, 92, 246, 0.3); }
    </style>
</head>
<body class="text-hotel-dark antialiased">

    <!-- MAIN DASHBOARD WRAPPER (Assumes your sidebar wraps around this) -->
    <div class="w-full max-w-[1600px] mx-auto p-4 sm:p-6 lg:p-8">
        
        <!-- DASHBOARD HEADER -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4" data-aos="fade-down">
            <div>
                <h1 class="text-2xl lg:text-3xl font-extrabold tracking-tight text-hotel-dark">
                    Overview <span class="text-hotel-red">Dashboard</span>
                </h1>
                <p class="text-sm font-semibold text-gray-500 mt-1 uppercase tracking-wider">Welcome back, here is what's happening today.</p>
            </div>
            
            <div class="flex items-center gap-4 bg-white px-5 py-2.5 rounded-full shadow-sm border border-gray-100">
                <span class="fa-solid fa-calendar-day text-hotel-red"></span>
                <span class="text-sm font-bold text-gray-600"><?php echo date('l, F j, Y'); ?></span>
            </div>
        </div>

        <!-- STATS CARDS GRID -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
            
            <!-- Stat 1: Revenue -->
            <div class="stat-card bg-white rounded-2xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100 relative overflow-hidden" data-aos="fade-up" data-aos-delay="0">
                <!-- Decorative Blur Blob -->
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-green-50 rounded-full blur-2xl"></div>
                <div class="relative z-10 flex justify-between items-start">
                    <div>
                        <p class="text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-2">Total Revenue</p>
                        <h3 class="text-3xl font-extrabold text-hotel-dark tracking-tight">₹<?php echo number_format($revenue, 2); ?></h3>
                        <p class="text-xs font-bold text-green-500 mt-2 flex items-center gap-1">
                            <span class="fa-solid fa-arrow-trend-up"></span> Paid Bookings
                        </p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-green-400 to-green-600 text-white flex items-center justify-center text-xl icon-glow-green shrink-0">
                        <span class="fa-solid fa-indian-rupee-sign"></span>
                    </div>
                </div>
            </div>

            <!-- Stat 2: Bookings -->
            <div class="stat-card bg-white rounded-2xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100 relative overflow-hidden" data-aos="fade-up" data-aos-delay="100">
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-blue-50 rounded-full blur-2xl"></div>
                <div class="relative z-10 flex justify-between items-start">
                    <div>
                        <p class="text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-2">Total Bookings</p>
                        <h3 class="text-3xl font-extrabold text-hotel-dark tracking-tight"><?php echo $totalBookings; ?></h3>
                        <p class="text-xs font-bold text-blue-500 mt-2 flex items-center gap-1">
                            <span class="fa-solid fa-calendar-check"></span> All Time
                        </p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-blue-400 to-blue-600 text-white flex items-center justify-center text-xl icon-glow-blue shrink-0">
                        <span class="fa-solid fa-bed"></span>
                    </div>
                </div>
            </div>

            <!-- Stat 3: Total Rooms -->
            <div class="stat-card bg-white rounded-2xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100 relative overflow-hidden" data-aos="fade-up" data-aos-delay="200">
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-purple-50 rounded-full blur-2xl"></div>
                <div class="relative z-10 flex justify-between items-start">
                    <div>
                        <p class="text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-2">Listed Rooms</p>
                        <h3 class="text-3xl font-extrabold text-hotel-dark tracking-tight"><?php echo $totalRooms; ?></h3>
                        <p class="text-xs font-bold text-purple-500 mt-2 flex items-center gap-1">
                            <span class="fa-solid fa-door-open"></span> Active Inventory
                        </p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-purple-400 to-purple-600 text-white flex items-center justify-center text-xl icon-glow-purple shrink-0">
                        <span class="fa-solid fa-key"></span>
                    </div>
                </div>
            </div>

            <!-- Stat 4: Pending Inquiries -->
            <div class="stat-card bg-white rounded-2xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100 relative overflow-hidden" data-aos="fade-up" data-aos-delay="300">
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-red-50 rounded-full blur-2xl"></div>
                <div class="relative z-10 flex justify-between items-start">
                    <div>
                        <p class="text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-2">Pending Inquiries</p>
                        <h3 class="text-3xl font-extrabold text-hotel-dark tracking-tight"><?php echo $pendingInquiries; ?></h3>
                        <p class="text-xs font-bold text-hotel-red mt-2 flex items-center gap-1">
                            <span class="fa-solid fa-clock"></span> Action Required
                        </p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-red-400 to-red-600 text-white flex items-center justify-center text-xl icon-glow-red shrink-0">
                        <span class="fa-solid fa-envelope-open-text"></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- CHARTS SECTION -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-10">
            
            <!-- Bar Chart: Revenue Trends -->
            <div class="bg-white rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100 p-6 lg:col-span-2" data-aos="fade-up">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-sm font-bold text-hotel-dark uppercase tracking-wider">Revenue Trends <span class="text-gray-400">(Last 6 Months)</span></h3>
                    <button class="text-gray-400 hover:text-hotel-red transition-colors"><span class="fa-solid fa-ellipsis-vertical text-lg"></span></button>
                </div>
                <div class="relative h-72 w-full">
                    <canvas id="revenueBarChart"></canvas>
                </div>
            </div>

            <!-- Doughnut Chart: Inquiry Breakdown -->
            <div class="bg-white rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100 p-6" data-aos="fade-up" data-aos-delay="100">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-sm font-bold text-hotel-dark uppercase tracking-wider">Inquiries Breakdown</h3>
                    <button class="text-gray-400 hover:text-hotel-red transition-colors"><span class="fa-solid fa-ellipsis-vertical text-lg"></span></button>
                </div>
                <div class="relative h-64 w-full flex justify-center">
                    <canvas id="inquiryPieChart"></canvas>
                </div>
            </div>
        </div>

        <!-- RECENT BOOKINGS TABLE (Excel/SaaS style) -->
        <div class="bg-white rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100 overflow-hidden" data-aos="fade-up">
            <div class="px-8 py-6 border-b border-gray-100 flex justify-between items-center bg-white">
                <h3 class="text-sm font-bold text-hotel-dark uppercase tracking-wider">Recent Bookings</h3>
                <a href="#" class="bg-hotel-red text-white text-xs font-bold px-4 py-2 rounded shadow-sm hover:bg-hotel-dark-red transition-colors uppercase tracking-wide">View All Bookings</a>
            </div>
            
            <div class="overflow-x-auto custom-scrollbar">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50/50 text-gray-400 text-[11px] uppercase tracking-widest border-b border-gray-100">
                            <th class="px-8 py-4 font-bold">Booking ID</th>
                            <th class="px-8 py-4 font-bold">Guest Details</th>
                            <th class="px-8 py-4 font-bold">Room Booked</th>
                            <th class="px-8 py-4 font-bold">Check-In Date</th>
                            <th class="px-8 py-4 font-bold">Total Amount</th>
                            <th class="px-8 py-4 font-bold">Payment Status</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <?php if($recentBookingsQuery && mysqli_num_rows($recentBookingsQuery) > 0): ?>
                            <?php while($booking = mysqli_fetch_assoc($recentBookingsQuery)): ?>
                            <tr class="border-b border-gray-50 hover:bg-gray-50/50 transition-colors group">
                                <td class="px-8 py-5 font-bold text-hotel-dark">
                                    #<?php echo htmlspecialchars($booking['booking_id']); ?>
                                </td>
                                <td class="px-8 py-5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-gray-200 text-gray-600 flex items-center justify-center font-bold text-xs uppercase shrink-0">
                                            <?php echo substr(htmlspecialchars($booking['guest_name']), 0, 1); ?>
                                        </div>
                                        <span class="font-bold text-hotel-dark"><?php echo htmlspecialchars($booking['guest_name']); ?></span>
                                    </div>
                                </td>
                                <td class="px-8 py-5 font-bold text-gray-600">
                                    <?php echo htmlspecialchars($booking['room_name']); ?>
                                </td>
                                <td class="px-8 py-5 text-gray-500 font-semibold">
                                    <span class="fa-regular fa-calendar text-gray-400 mr-2"></span>
                                    <?php echo date('M d, Y', strtotime($booking['check_in'])); ?>
                                </td>
                                <td class="px-8 py-5 font-extrabold text-hotel-dark">
                                    ₹<?php echo number_format($booking['total_price'], 2); ?>
                                </td>
                                <td class="px-8 py-5">
                                    <?php if($booking['payment_status'] == 'Paid'): ?>
                                        <span class="bg-green-100 text-green-700 px-3 py-1.5 rounded-full font-bold text-[10px] uppercase tracking-wider shadow-sm flex items-center gap-1.5 w-max">
                                            <div class="w-1.5 h-1.5 rounded-full bg-green-500"></div> Paid
                                        </span>
                                    <?php else: ?>
                                        <span class="bg-orange-100 text-orange-700 px-3 py-1.5 rounded-full font-bold text-[10px] uppercase tracking-wider shadow-sm flex items-center gap-1.5 w-max">
                                            <div class="w-1.5 h-1.5 rounded-full bg-orange-500"></div> <?php echo htmlspecialchars($booking['payment_status']); ?>
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="px-8 py-10 text-center text-gray-400 font-bold">
                                    <div class="flex flex-col items-center justify-center gap-3">
                                        <span class="fa-solid fa-folder-open text-4xl text-gray-300"></span>
                                        <p>No recent bookings found.</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- AOS & Chart.js Initialization Scripts -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Initialize AOS Animations
        AOS.init({
            once: true,
            duration: 700,
            offset: 40
        });

        // Setup Chart.js Defaults for Clean Typography
        Chart.defaults.font.family = "'Montserrat', sans-serif";
        Chart.defaults.color = '#94a3b8'; // Slate 400

        // 1. Bar Chart Initialization (Revenue)
        const barCtx = document.getElementById('revenueBarChart').getContext('2d');
        
        const barLabels = <?php echo json_encode($barMonths); ?>;
        const barData = <?php echo json_encode($barRevenues); ?>;

        // Create gradient for bars
        let barGradient = barCtx.createLinearGradient(0, 0, 0, 400);
        barGradient.addColorStop(0, '#ED3237'); // Hotel Red
        barGradient.addColorStop(1, '#ff8a8e'); // Lighter Red

        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: barLabels.length ? barLabels : ['No Data'],
                datasets: [{
                    label: 'Revenue (₹)',
                    data: barData.length ? barData : [0],
                    backgroundColor: barGradient,
                    borderRadius: 6,
                    borderSkipped: false,
                    barThickness: 35
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1A1A1A',
                        padding: 12,
                        titleFont: { size: 13, weight: 'bold' },
                        bodyFont: { size: 14, weight: 'bold' },
                        displayColors: false,
                        cornerRadius: 8,
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: '#f1f5f9', drawBorder: false, borderDash: [5, 5] },
                        ticks: { font: { weight: 'bold' } }
                    },
                    x: {
                        grid: { display: false, drawBorder: false },
                        ticks: { font: { weight: 'bold' } }
                    }
                }
            }
        });

        // 2. Doughnut Chart Initialization (Inquiries by Subject)
        const pieCtx = document.getElementById('inquiryPieChart').getContext('2d');
        
        const pieLabels = <?php echo json_encode($pieSubjects); ?>;
        const pieData = <?php echo json_encode($pieCounts); ?>;

        new Chart(pieCtx, {
            type: 'doughnut',
            data: {
                labels: pieLabels.length ? pieLabels : ['No Data'],
                datasets: [{
                    data: pieData.length ? pieData : [1],
                    backgroundColor: [
                        '#ED3237', // Hotel Red
                        '#1A1A1A', // Dark
                        '#3B82F6', // Blue
                        '#10B981', // Green
                        '#F59E0B'  // Yellow
                    ],
                    borderWidth: 0,
                    hoverOffset: 8,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '75%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true,
                            pointStyle: 'circle',
                            font: { weight: 'bold', size: 12 }
                        }
                    },
                    tooltip: {
                        backgroundColor: '#1A1A1A',
                        padding: 12,
                        bodyFont: { size: 14, weight: 'bold' },
                        cornerRadius: 8,
                    }
                }
            }
        });
    </script>
</body>
</html>